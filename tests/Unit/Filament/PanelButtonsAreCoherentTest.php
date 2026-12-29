<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Xot\Tests\TestCase;

use function Safe\glob;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * Pulsanti del back office tutti dello stesso stile (#1315, story 6273).
 * - `fi-btn-color-*` e `fi-btn-size-*` erano classi di Filament 3: nel CSS di Filament 5.12.7 non esistono, e un
 *   pulsante scritto cosi' esce senza colore. Si usa <x-filament::button>.
 * - `->color('secondary')`: la palette dei pannelli registra primary, danger, gray, info, success, warning
 *   (PaDesignColorsAction); 'secondary' non ha colore. Si usa 'gray'.
 * - Le azioni usano le icone outline (`heroicon-o-`); le solid (`heroicon-s-`) davano pesi diversi nella stessa riga.
 */

/**
 * @return list<string>
 */
function story6273PanelFiles(string $pattern, string $extension): array
{
    $files = [];
    foreach (glob(base_path($pattern)) as $dir) {
        foreach (File::allFiles($dir) as $file) {
            if (str_ends_with($file->getPathname(), $extension)) {
                $files[] = $file->getPathname();
            }
        }
    }

    return $files;
}

test('nessuna vista dei pannelli usa le classi di pulsante di Filament 3', function (): void {
    $offenders = [];
    foreach (story6273PanelFiles('Modules/*/resources/views/filament', '.blade.php') as $path) {
        if (preg_match_all('/\bfi-btn-(?:color|size)-[a-z]+/', File::get($path)) > 0) {
            $offenders[] = $path;
        }
    }

    expect($offenders)->toBe([]);
});

test('nessuna azione dei pannelli usa il colore secondary, che la palette non registra', function (): void {
    $offenders = [];
    foreach (story6273PanelFiles('Modules/*/app/Filament', '.php') as $path) {
        if (preg_match_all("/->color\\(\\s*'secondary'\\s*\\)/", File::get($path)) > 0) {
            $offenders[] = $path;
        }
    }

    expect($offenders)->toBe([]);
});

test('le azioni dei pannelli usano icone outline e non solid', function (): void {
    $offenders = [];
    foreach (story6273PanelFiles('Modules/*/app/Filament', '.php') as $path) {
        if (preg_match_all("/->icon\\(\\s*'heroicon-s-/", File::get($path)) > 0) {
            $offenders[] = $path;
        }
    }

    expect($offenders)->toBe([]);
});
