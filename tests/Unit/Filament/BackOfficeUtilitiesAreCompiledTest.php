<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

use function Safe\preg_match;
use function Safe\preg_match_all;
use function Safe\preg_replace;
use function Safe\preg_split;

uses(TestCase::class);

/*
 * Le viste dei pannelli possono usare solo classi che esistono in un foglio servito. 132 viste usavano utility mai
 * compilate: l'uscita dei comandi Passport era testo quasi bianco su bianco (#1315).
 * Se fallisce: bash bin/build-back-office-css.sh
 */
test('ogni utility usata nelle viste dei pannelli esiste nel foglio compilato', function (): void {
    $css = File::get(module_path('Xot', 'public/css/back-office-utilities.css'));
    preg_match_all('/\.((?:\\\\.|[\w-])+)/', $css, $matches);
    $compiled = array_flip(array_map(stripslashes(...), $matches[1]));
    $utility = '/^(?:[a-z-]+:)*(?:-?[mp][trblxy]?-[\d.]+|(?:bg|text|border|ring|divide)-(?:[a-z]+-)?\d+(?:\/\d+)?'
        .'|(?:gap|space|w|h|min-w|min-h|max-w|max-h|grid-cols|col-span|leading|duration|opacity|z|inset|top|left|right|bottom)-[a-z\d.-]*[a-z\d]'
        .'|text-(?:xs|sm|base|lg|xl|[2-9]xl)|rounded(?:-\w+)?|truncate|break-(?:all|words)|whitespace-[a-z-]+|overflow-[a-z-]+)$/';
    $missing = [];

    $directories = File::glob(base_path('Modules/*/resources/views/filament'));
    Assert::allString($directories);
    foreach ($directories as $directory) {
        foreach (File::allFiles($directory) as $view) {
            $source = preg_replace('/\{\{--.*?--\}\}/s', '', $view->getContents());
            preg_match_all('/\sclass="([^"{]*)"/', $source, $attributes);
            foreach (preg_split('/\s+/', implode(' ', $attributes[1])) as $class) {
                Assert::string($class);
                if (preg_match($utility, $class) === 1 && ! isset($compiled[$class])) {
                    $missing[$class][] = $view->getRelativePathname();
                }
            }
        }
    }

    expect($missing)->toBe([])
        ->and(count($compiled))->toBeGreaterThan(300);
});

test('il tema scuro segue la scelta fatta nel pannello, non la preferenza del sistema', function (): void {
    expect(File::get(module_path('Xot', 'public/css/back-office-utilities.css')))
        ->not->toContain('prefers-color-scheme')
        ->toContain(':where(.dark');
});
