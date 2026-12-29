<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Modules\Xot\Filament\Resources\CacheLockResource;
use Modules\Xot\Filament\Resources\CacheResource;
use Modules\Xot\Filament\Resources\SessionResource;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

use function Pest\Laravel\actingAs;

uses(TestCase::class);

// #1315: con una riga di sessione scritta a mano `xot::admin` entrava come super-admin.
test('nessuno scrive a mano sessioni e cache, nemmeno il super-admin', function (string $resource, string $role): void {
    Assert::subclassOf($resource, XotBaseResource::class);
    Filament::setCurrentPanel(Filament::getPanel('xot::admin'));
    actingAs(UserFactory::new()->createOne()->assignRole(Role::findOrCreate($role, 'web')));
    $model = $resource::getModel();

    expect(array_keys($resource::getPages()))->toBe(['index'])
        ->and($resource::canCreate())->toBeFalse()
        ->and($resource::canEdit(new $model))->toBeFalse()
        ->and(Gate::allows('delete', new $model))->toBeTrue();
})->with([
    'cache' => CacheResource::class,
    'blocchi di cache' => CacheLockResource::class,
    'sessioni' => SessionResource::class,
])->with(['xot::admin', 'super-admin']);

test('senza la tabella la risorsa si nasconde invece di dare errore 500', function (string $resource): void {
    Assert::subclassOf($resource, XotBaseResource::class);
    Filament::setCurrentPanel(Filament::getPanel('xot::admin'));
    actingAs(UserFactory::new()->createOne()->assignRole(Role::findOrCreate('super-admin', 'web')));
    $model = new ($resource::getModel());

    expect($resource::canAccess())->toBe(Schema::connection($model->getConnectionName())->hasTable($model->getTable()));
})->with([CacheResource::class, CacheLockResource::class, SessionResource::class]);
