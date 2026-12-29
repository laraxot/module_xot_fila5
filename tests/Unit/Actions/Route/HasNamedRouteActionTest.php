<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Laravel\Folio\FolioRoutes;
use Modules\Xot\Actions\Route\HasNamedRouteAction;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class)->group('no-xot-db');

test('a Folio page counts as a named route', function (): void {
    $folio = Mockery::mock(FolioRoutes::class);
    $folio->allows('has')->andReturnUsing(static fn (string $name): bool => $name === 'pagina-folio-di-prova');
    app()->instance(FolioRoutes::class, $folio);

    expect(Route::has('pagina-folio-di-prova'))->toBeFalse()
        ->and(app(HasNamedRouteAction::class)->execute('pagina-folio-di-prova'))->toBeTrue()
        ->and(app(HasNamedRouteAction::class)->execute('pagina-che-non-esiste'))->toBeFalse();
});

test('a route of the router counts even where Folio is not mounted', function (): void {
    Route::get('/rotta-di-prova', static fn (): string => 'ok')->name('rotta-di-prova');
    Route::getRoutes()->refreshNameLookups();
    app()->offsetUnset(FolioRoutes::class);

    expect(app(HasNamedRouteAction::class)->execute('rotta-di-prova'))->toBeTrue()
        ->and(app(HasNamedRouteAction::class)->execute('pagina-che-non-esiste'))->toBeFalse();
});
