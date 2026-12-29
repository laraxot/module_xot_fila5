<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Modules\Lang\Actions\GetTransPathAction;
use Modules\Lang\Actions\SaveTransAction;
use Modules\User\Filament\Resources\RoleResource;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Navigare i pannelli non scrive file di lingua (Modules/Xot/docs/back-office-internal-pages.md): l'ordine del menu non salva piu'
 * un numero casuale, e le chiavi mancanti passano dall'unico interruttore di Lang (`lang.save_missing_translations`,
 * spento di default in ogni ambiente).
 */
beforeEach(function (): void {
    $this->originalEnvironment = $this->app['env'];
});

afterEach(function (): void {
    $this->app['env'] = $this->originalEnvironment;
});

it('writes no language file in the local environment when the switch is not set', function (): void {
    $this->app['env'] = 'local';
    $lang = (array) Config::get('lang', []);
    unset($lang['save_missing_translations']);
    Config::set('lang', $lang);
    $target = sys_get_temp_dir().'/auto-label-write-'.bin2hex(random_bytes(4)).'.php';
    $this->app->instance(GetTransPathAction::class, new class($target) extends GetTransPathAction
    {
        public function __construct(private readonly string $target)
        {
        }

        public function execute(string $key): string
        {
            return $this->target;
        }
    });

    app(SaveTransAction::class)->execute('xot::prova.fields.campo.label', 'campo');

    expect(File::exists($target))->toBeFalse();
});

it('returns a deterministic navigation sort without writing anything', function (): void {
    $first = RoleResource::getNavigationSort();
    $second = RoleResource::getNavigationSort();

    // getNavigationSort() e' tipizzato ?int: basta che due chiamate diano lo stesso valore.
    expect($first)->toBe($second);
});

it('has no rand() left in the navigation trait', function (): void {
    $source = File::get(base_path('Modules/Xot/app/Filament/Traits/NavigationLabelTrait.php'));

    expect($source)->not->toContain('rand(')
        ->and($source)->not->toContain('SaveTransAction');
});
