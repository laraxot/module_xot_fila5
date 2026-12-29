<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

use function Safe\preg_replace;

uses(TestCase::class);

/*
 * Ogni upload del back office dichiara tetto di dimensione e tipi accettati nella
 * stessa catena (audit BO 2026-12-26, #1315): senza maxSize il limite diventa quello
 * del server e un file enorme blocca la richiesta o riempie il disco; senza tipi,
 * un allegato generico accetta anche eseguibili e HTML/SVG attivi. ->image() non
 * basta come dichiarazione dei tipi: accetta image/*, SVG compreso.
 * Allowlist: le pagine Appearance di User sono ritirate (canAccess falso, lotto B)
 * e restano fuori finche' non vengono cancellate fisicamente; S3Test e' una pagina
 * diagnostica solo locale (canAccess isLocal) e prova l'upload generico su S3.
 */

/**
 * Catene FileUpload/SpatieMediaLibraryFileUpload attive in app/Filament, commenti esclusi.
 *
 * @param  list<string>  $allowlist  prefissi percorso esclusi
 * @return list<array{file: string, chain: string}>
 */
function boUploadChains(array $allowlist): array
{
    $chains = [];

    $directories = File::glob(base_path('Modules/*/app/Filament'));
    Assert::allString($directories);
    foreach ($directories as $directory) {
        foreach (File::allFiles($directory) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $relative = str_replace(base_path().'/', '', $file->getPathname());
            foreach ($allowlist as $allowed) {
                if (str_starts_with($relative, $allowed)) {
                    continue 2;
                }
            }
            // Via i commenti col tokenizer: un ->maxSize() commentato non conta.
            $source = '';
            foreach (token_get_all($file->getContents()) as $token) {
                if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                    continue;
                }
                $source .= is_array($token) ? $token[1] : $token;
            }
            $offset = 0;
            // Scansione con strpos: Safe preg_match non tipizza PREG_OFFSET_CAPTURE.
            while (true) {
                $positions = array_filter([
                    strpos($source, 'FileUpload::make(', $offset),
                    strpos($source, 'SpatieMediaLibraryFileUpload::make(', $offset),
                ], static fn (int|false $pos): bool => $pos !== false);
                if ($positions === []) {
                    break;
                }
                $start = min($positions);
                $cursor = strpos($source, '(', $start);
                Assert::integer($cursor);
                $chain = '';
                // Catena: parentesi bilanciate di make() e di ogni ->metodo() successivo.
                while (true) {
                    $depth = 0;
                    $end = $cursor;
                    for ($i = $cursor; $i < strlen($source); $i++) {
                        if ($source[$i] === '(') {
                            $depth++;
                        } elseif ($source[$i] === ')') {
                            $depth--;
                            if ($depth === 0) {
                                $end = $i;
                                break;
                            }
                        }
                    }
                    $chain .= substr($source, $start, $end - $start + 1);
                    $rest = ltrim(substr($source, $end + 1));
                    $paren = str_starts_with($rest, '->') ? strpos($rest, '(') : false;
                    // Solo ->metodo(: fra freccia e parentesi niente altro.
                    if ($paren !== false && ! ctype_alnum(str_replace('_', '', substr($rest, 2, $paren - 2)))) {
                        $paren = false;
                    }
                    if ($paren === false) {
                        $offset = $end + 1;
                        break;
                    }
                    $start = $end + 1;
                    $cursor = strlen($source) - strlen($rest) + $paren;
                }
                $chains[] = ['file' => $relative, 'chain' => $chain];
            }
        }
    }

    return $chains;
}

test('ogni upload Filament attivo dichiara maxSize nella catena', function (): void {
    $chains = boUploadChains([
        'Modules/User/app/Filament/Clusters/Appearance/',
        // Mette lui limite e tipi, in apply(): la catena parte dal suo make().
        'Modules/UI/app/Filament/Components/SafeImageUpload.php',
    ]);
    $violations = [];
    foreach ($chains as $upload) {
        if (! str_contains($upload['chain'], '->maxSize(')) {
            $violations[] = $upload['file'].': '.preg_replace('/\s+/', ' ', substr($upload['chain'], 0, 120));
        }
    }

    expect($violations)->toBe([])
        ->and(count($chains))->toBeGreaterThan(20);
});

test('ogni upload Filament attivo dichiara i tipi accettati nella catena', function (): void {
    $chains = boUploadChains([
        'Modules/User/app/Filament/Clusters/Appearance/',
        // Mette lui limite e tipi, in apply(): la catena parte dal suo make().
        'Modules/UI/app/Filament/Components/SafeImageUpload.php',
        'Modules/Media/app/Filament/Clusters/Test/Pages/S3Test.php',
    ]);
    $violations = [];
    foreach ($chains as $upload) {
        if (! str_contains($upload['chain'], '->acceptedFileTypes(')) {
            $violations[] = $upload['file'].': '.preg_replace('/\s+/', ' ', substr($upload['chain'], 0, 120));
        }
    }

    expect($violations)->toBe([])
        ->and(count($chains))->toBeGreaterThan(20);
});
