<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Modules\Xot\Providers\Filament\XotBaseMainPanelProvider;
use Modules\Xot\Providers\Filament\XotBasePanelProvider;
use Modules\Xot\Providers\RouteServiceProvider;
use Modules\Xot\Providers\XotBaseRouteServiceProvider;

it('la base registrata dalla discovery resta inerte e non invia il toast Error', function (): void {
    $app = new Application;
    $booted = new ReflectionProperty(Application::class, 'bootedCallbacks');
    $before = count($booted->getValue($app));

    $provider = new XotBaseRouteServiceProvider($app);
    $provider->register();
    $provider->boot();
    // Prima della guard, map() sulla base (nome vuoto) inviava la
    // Notification Filament "add $name variable": toast Error su /admin/login.
    $provider->map();

    expect(count($booted->getValue($app)))->toBe($before);
});

it('la sottoclasse Xot dichiara il nome del modulo', function (): void {
    expect((new RouteServiceProvider(new Application))->name)->toBe('Xot');
});

it('la base panel registrata dalla discovery e istanziabile e inerte', function (): void {
    $provider = new XotBaseMainPanelProvider(new Application);
    $provider->register();

    expect((new ReflectionClass(XotBaseMainPanelProvider::class))->isAbstract())->toBeFalse()
        ->and((new ReflectionClass(XotBasePanelProvider::class))->isAbstract())->toBeFalse();
    (new XotBasePanelProvider(new Application))->register();
});

it('le basi panel non referenziano pagine Auth inesistenti', function (): void {
    foreach (['XotBasePanelProvider.php', 'XotBaseMainPanelProvider.php'] as $file) {
        $source = file_get_contents(__DIR__.'/../../../app/Providers/Filament/'.$file);
        expect($source)->not->toContain('ConfirmIdentity');
    }
});
