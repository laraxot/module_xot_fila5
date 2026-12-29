<?php

declare(strict_types=1);

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Modules\Xot\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\json_decode;

uses(TestCase::class);

/*
 * Ogni comando dei moduli attivi esiste per Artisan.
 *
 * Alcuni moduli registrano i comandi da `app/Console/Commands/_components.json`, una cache
 * versionata (`GetComponentsAction`): un comando aggiunto senza aggiornarla non esiste.
 * `quaeris:prune-contact-payloads` era schedulato ogni notte e ogni notte falliva con «command
 * does not exist» (module_quaeris_fila5#175).
 */
test('ogni comando dei moduli attivi e\' registrato in Artisan', function (): void {
    $statuses = json_decode(file_get_contents(base_path('modules_statuses.json')), true);
    $enabled = is_array($statuses) ? array_keys(array_filter($statuses)) : [];

    $registered = [];
    foreach (Artisan::all() as $command) {
        $registered[$command::class] = true;
    }

    $missing = [];
    foreach (array_filter($enabled, is_string(...)) as $module) {
        foreach (array_filter(glob(base_path('Modules/'.$module.'/app/Console/Commands/*.php')), is_string(...)) as $file) {
            $class = 'Modules\\'.$module.'\\Console\\Commands\\'.basename($file, '.php');
            if (! class_exists($class) || ! is_subclass_of($class, Command::class)) {
                continue;
            }
            if ((new ReflectionClass($class))->isAbstract()) {
                continue;
            }
            if (! isset($registered[$class])) {
                $missing[] = $class;
            }
        }
    }

    expect($missing)->toBe([]);
});
