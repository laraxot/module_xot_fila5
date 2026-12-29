<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file;
use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\scandir;

uses(TestCase::class);

/*
 * Regola: public_html/assets/<modulo in minuscolo> e' un symlink a ../../laravel/Modules/<Modulo>/public (lo crea deploy.sh).
 * Il contenuto appartiene al repository del modulo, quindi il repository radice non versiona il link: ogni modulo con una
 * cartella `public` deve avere la sua voce `<modulo>/` in public_html/assets/.gitignore.
 */
it('lists every module public folder in public_html/assets/.gitignore', function (): void {
    $gitignore = base_path('../public_html/assets/.gitignore');
    Assert::assertFileExists($gitignore);
    // Safe\file() e Safe\glob() dichiarano `array` generico: si tengono le sole stringhe, come in JobFilamentSchemaCoverageTest.
    $entries = array_map(trim(...), array_filter(file($gitignore), is_string(...)));

    foreach (array_filter(glob(base_path('Modules/*/public'), GLOB_ONLYDIR), is_string(...)) as $publicDir) {
        $module = mb_strtolower(basename(dirname($publicDir)));
        Assert::assertContains($module.'/', $entries, "Manca '{$module}/' in public_html/assets/.gitignore");
    }
});

it('creates the module asset links in deploy.sh instead of copying', function (): void {
    // Non ogni progetto ha deploy.sh (alcuni creano i link con `php artisan xot:module-link`).
    if (! is_file(base_path('../deploy.sh'))) {
        $this->markTestSkipped('deploy.sh non presente in questo progetto');
    }
    $deploy = file_get_contents(base_path('../deploy.sh'));
    // Contano i soli comandi: un commento che spiega «niente npm run copy» non e' una copia.
    $commands = implode("\n", array_filter(
        array_map(trim(...), explode("\n", $deploy)),
        static fn (string $line): bool => $line !== '' && ! str_starts_with($line, '#'),
    ));

    Assert::assertStringContainsString('for module_public in Modules/*/public; do', $commands);
    Assert::assertStringContainsString('"../../laravel/Modules/$module/public"', $commands);
    Assert::assertStringNotContainsString('npm run copy', $commands);
});

it('builds the Geo assets inside the module', function (): void {
    $vite = file_get_contents(base_path('Modules/Geo/vite.config.js'));

    // L'output resta in Modules/Geo/public: vale sia la forma letterale sia resolve(__dirname, 'public').
    Assert::assertMatchesRegularExpression(
        '/outDir:\s*(?:\'\.\/public\'|resolve\(__dirname,\s*\'public\'\))/',
        $vite,
    );
    Assert::assertFileExists(base_path('Modules/Geo/public/manifest.json'));
});

it('symlink:publish usa per i moduli lo stesso nome minuscolo degli URL', function (): void {
    // Installazione finta: il docroot si ricava dal percorso base (app/Application.php), i link veri non si toccano.
    $root = storage_path('framework/testing/symlink-publish-'.bin2hex(random_bytes(4)));
    File::ensureDirectoryExists($root.'/laravel/Modules/Demo/public');
    File::ensureDirectoryExists($root.'/public_html/assets');
    File::put($root.'/laravel/Modules/Demo/public/demo.css', '');
    $previous = base_path();
    app()->setBasePath($root.'/laravel');

    try {
        Assert::assertSame(0, Artisan::call('symlink:publish'));
        Assert::assertSame(['demo'], array_values(array_diff(scandir($root.'/public_html/assets'), ['.', '..'])));
        Assert::assertFileExists($root.'/public_html/assets/demo/demo.css');
    } finally {
        app()->setBasePath($previous);
        File::deleteDirectory($root);
    }
});
