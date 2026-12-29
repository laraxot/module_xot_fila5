<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Arch;

use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * L'URL della richiesta (percorso e query) la sceglie chi visita: stamparla con
 * {!! !!} e' un XSS riflesso (OWASP Top 10:2025 A05). Due viste la stampavano cosi'
 * nell'attributo action di un form (#1315, audit 26/12). Questo test impedisce che
 * il modello torni in una qualunque vista di moduli e temi.
 */
it('nessuna vista stampa l\'URL o l\'input della richiesta senza escape', function (): void {
    $finder = Finder::create()->files()->name('*.blade.php')
        ->in([base_path('Modules'), base_path('Themes')])
        ->exclude(['docs', 'node_modules', 'vendor', 'tests']);

    $pattern = '/\{!!\s*(\\\\?Request::|request\(\)|\$request->|url\(\)->(full|current)|URL::(full|current)|\$_(GET|POST|REQUEST|SERVER))/';
    $offenders = [];
    foreach ($finder as $file) {
        if (preg_match_all($pattern, file_get_contents($file->getPathname())) > 0) {
            $offenders[] = str_replace(base_path().'/', '', $file->getPathname());
        }
    }

    Assert::assertSame([], $offenders);
});
