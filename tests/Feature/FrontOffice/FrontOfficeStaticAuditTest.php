<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\FrontOffice;

use Modules\Xot\Tests\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

use function Safe\file_get_contents;
use function Safe\preg_match;
use function Safe\preg_match_all;
use function Safe\preg_replace;

uses(TestCase::class);

/*
 * Audit front office (guest + loggato, Folio/Volt + temi): guardia statica
 * sulle viste Blade. Ogni regola e' un difetto di produzione, non stile:
 * debug residuo, immagini senza testo alternativo (WCAG 1.1.1), link
 * target=_blank senza rel=noopener (sicurezza), div cliccabili senza
 * ruolo/tastiera (WCAG 2.1.1/4.1.2). Se la guardia trova difetti, si
 * corregge la vista, non si allarga l'allowlist senza motivo scritto qui.
 */

/**
 * @return list<string> percorsi assoluti delle viste Blade front office
 */
function frontOfficeBladeFiles(): array
{
    $roots = [
        base_path('resources/views'),
        base_path('Themes'),
        base_path('Modules'),
    ];

    $files = [];
    foreach ($roots as $root) {
        if (! is_dir($root)) {
            continue;
        }
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS),
        );
        foreach ($iterator as $file) {
            if (! $file instanceof SplFileInfo || ! $file->isFile()) {
                continue;
            }
            $path = $file->getPathname();
            if (! str_ends_with($path, '.blade.php')) {
                continue;
            }
            // Solo viste: i moduli tengono le Blade sotto resources/views.
            if (str_contains($path, DIRECTORY_SEPARATOR.'Modules'.DIRECTORY_SEPARATOR)
                && ! str_contains($path, DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views'.DIRECTORY_SEPARATOR)) {
                continue;
            }
            $files[] = $path;
        }
    }

    sort($files);

    return $files;
}

/**
 * @return list<string> debug call prefixes in complete identifiers
 */
function frontOfficeDebugCalls(string $content): array
{
    // Match whole identifiers, including directives and whitespace before the call.
    // var_dump/debug_zval_dump are listed by name: the old substring check caught them
    // through "dump(", and the identifier boundary must not drop them (#1342).
    preg_match_all('/(?<![A-Za-z0-9_\x80-\xff])@?(?:dd|dump|ray|var_dump|debug_zval_dump)\s*\(/i', $content, $matches);

    return $matches[0];
}

/**
 * Contenuto Blade senza echo: `{{ $row->img }}` contiene `>` e troncherebbe
 * il tag alla prima freccia, facendo sembrare senza alt immagini che lo
 * hanno (misurato 26/12: 35 segnalazioni, 21 vere). Gli echo diventano `X`,
 * cosi' la scansione dei tag vede gli attributi veri.
 */
function frontOfficeTagContent(string $content): string
{
    $content = preg_replace('/\{\{.*?\}\}/s', 'X', $content);

    return preg_replace('/\{!!.*?!!\}/s', 'X', $content);
}

/**
 * Div/span cliccabili senza ruolo e tastiera. Non sono controlli:
 * `@click.away`/`@click.outside` (chiusura cliccando fuori, il controllo e'
 * dentro), i backdrop `aria-hidden` di modali/slide-over (chiusura anche con
 * Esc e pulsante dedicato) e i contenitori che avvolgono uno slot con il suo
 * pulsante (dropdown/slide-over: il click del pulsante risale, la tastiera
 * lo attiva gia'). Questi ultimi sono eccezioni dichiarate per file.
 *
 * @return list<string>
 */
function frontOfficeClickableViolations(string $path, string $content): array
{
    $exceptions = [
        'Modules/User/resources/views/components/dropdown.blade.php',
        'Modules/User/resources/views/components/profile/dropdown.blade.php',
        'Modules/UI/resources/views/components/ui/slide-over.blade.php',
        'Modules/User/resources/views/components/ui/slide-over.blade.php',
    ];
    foreach ($exceptions as $exception) {
        if (str_ends_with($path, $exception)) {
            return [];
        }
    }

    $errors = [];
    preg_match_all('/<(?:div|span)\b[^>]*(?:wire:click|@click|onclick)[^>]*>/i', frontOfficeTagContent($content), $matches);
    foreach ($matches[0] as $tag) {
        if (preg_match('/@click\.(?:away|outside)\b/i', $tag) === 1) {
            continue;
        }
        if (preg_match('/\baria-hidden\s*=\s*"true"/i', $tag) === 1) {
            continue;
        }
        $accessible = preg_match('/\brole\s*=\s*"(?:button|link|radio)"/i', $tag) === 1
            && preg_match('/\btabindex\s*=/i', $tag) === 1;
        if (! $accessible) {
            $errors[] = $path.': '.$tag;
        }
    }

    return $errors;
}

test('il rilevatore debug Blade distingue identificatori completi e chiamate', function (): void {
    expect(frontOfficeDebugCalls('@php $n = is_array($x); $arr->add($n); $dump_value = 1; @endphp'))->toBe([]);
    expect(frontOfficeDebugCalls(<<<'BLADE'
@dd($x) @dump ($y) {{ ray ($z) }} @php dd
($x); DUMP($y); \dd($x); @endphp
BLADE))->toBe(['@dd(', '@dump (', 'ray (', "dd\n(", 'DUMP(', 'dd(']);
});

test('il rilevatore debug Blade non perde var_dump e debug_zval_dump (#1342)', function (): void {
    expect(frontOfficeDebugCalls('{{ var_dump($x) }} @php debug_zval_dump ($y); @endphp'))
        ->toBe(['var_dump(', 'debug_zval_dump ('])
        ->and(frontOfficeDebugCalls('{{ $dumpster->dumpConfig($address) }} my_var_dump($x)'))->toBe([]);
});

test('il censimento front office trova viste Blade reali', function (): void {
    expect(frontOfficeBladeFiles())->not->toBeEmpty();
});

test('nessun debug residuo nelle viste front office', function (): void {
    $errors = [];
    foreach (frontOfficeBladeFiles() as $path) {
        $content = file_get_contents($path);
        foreach (frontOfficeDebugCalls($content) as $call) {
            $errors[] = $path.' contiene '.$call;
        }
    }

    expect($errors)->toBe([]);
});

test('ogni immagine front office ha attributo alt', function (): void {
    $errors = [];
    foreach (frontOfficeBladeFiles() as $path) {
        $content = file_get_contents($path);
        preg_match_all('/<img\b[^>]*>/i', frontOfficeTagContent($content), $matches);
        foreach ($matches[0] as $tag) {
            if (preg_match('/\balt\s*=/i', $tag) !== 1) {
                $errors[] = $path.': '.$tag;
            }
        }
    }

    expect($errors)->toBe([]);
});

test('link target _blank sempre con rel noopener', function (): void {
    $errors = [];
    foreach (frontOfficeBladeFiles() as $path) {
        $content = file_get_contents($path);
        preg_match_all('/<a\b[^>]*target\s*=\s*"_blank"[^>]*>/i', frontOfficeTagContent($content), $matches);
        foreach ($matches[0] as $tag) {
            if (preg_match('/\brel\s*=\s*"[^"]*noopener/i', $tag) !== 1) {
                $errors[] = $path.': '.$tag;
            }
        }
    }

    expect($errors)->toBe([]);
});

test('nessun div o span cliccabile senza ruolo e tastiera', function (): void {
    $errors = [];
    foreach (frontOfficeBladeFiles() as $path) {
        $errors = [...$errors, ...frontOfficeClickableViolations($path, file_get_contents($path))];
    }

    expect($errors)->toBe([]);
});

test('il rilevatore cliccabili distingue controlli, contenitori e backdrop', function (): void {
    $path = '/x/Modules/UI/resources/views/components/esempio.blade.php';

    expect(frontOfficeClickableViolations($path, '<div @click="open = !open">x</div>'))->toHaveCount(1)
        ->and(frontOfficeClickableViolations($path, '<div @click.outside="open = false">x</div>'))->toBe([])
        ->and(frontOfficeClickableViolations($path, '<div @click="close" aria-hidden="true"></div>'))->toBe([])
        ->and(frontOfficeClickableViolations($path, '<div role="radio" tabindex="0" @click="select()">x</div>'))->toBe([])
        ->and(frontOfficeTagContent('<img src="{{ $row->img }}" alt="{{ $row->name }}">'))
        ->toBe('<img src="X" alt="X">');
});
