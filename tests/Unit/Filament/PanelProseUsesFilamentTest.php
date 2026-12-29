<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Xot\Tests\TestCase;

use function Safe\preg_match_all;
use function Safe\preg_split;

uses(TestCase::class);

/*
 * `prose` e' del plugin Typography di Tailwind, che i pannelli non caricano: il testo restava senza titoli, elenchi
 * ne' spaziature. Filament 5 ha la sua classe, `fi-prose`, che segue anche il tema scuro (#1357).
 * Se fallisce: sostituire `prose dark:prose-invert` con `fi-prose`.
 */
test('i testi formattati dei pannelli usano fi-prose di Filament e non prose di Tailwind', function (): void {
    $offenders = [];

    foreach (File::glob(base_path('Modules/*/resources/views/filament')) ?: [] as $dir) {
        if (! is_string($dir)) {
            continue;
        }
        foreach (File::allFiles($dir) as $file) {
            $path = $file->getPathname();
            if (! str_ends_with($path, '.blade.php')) {
                continue;
            }
            preg_match_all('/class="([^"]*)"/', File::get($path), $matches);
            foreach ($matches[1] as $classes) {
                if (is_string($classes) && in_array('prose', preg_split('/\s+/', $classes), true)) {
                    $offenders[] = $path;
                }
            }
        }
    }

    expect($offenders)->toBe([]);
});

test('le viste corrette di Notify, Cms e User usano fi-prose', function (string $view): void {
    expect(File::get(base_path($view)))->toContain('fi-prose');
})->with([
    'Modules/Notify/resources/views/filament/pages/preview-notification-template.blade.php',
    'Modules/Cms/resources/views/filament/infolists/components/section-preview.blade.php',
    'Modules/Cms/resources/views/filament/infolists/entries/section-preview.blade.php',
    'Modules/User/resources/views/filament/widgets/privacy-policy.blade.php',
    'Modules/User/resources/views/filament/widgets/terms-of-service.blade.php',
]);
