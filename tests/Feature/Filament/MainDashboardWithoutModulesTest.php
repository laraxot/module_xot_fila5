<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Filament;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Modules\Xot\Filament\Pages\MainDashboard;
use Modules\Xot\Filament\Widgets\ModulesOverviewWidget;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(TestCase::class);

// Chi non ha ruoli riceve 403 dal pannello: senza moduli ci arriva chi ha solo `admin`.
beforeEach(function (): void {
    // Prima di entrare: chi e' solo `admin` non puo' creare il ruolo super-admin (#104).
    Role::findOrCreate('super-admin', 'web');
    $user = UserFactory::new()->createOne();
    $user->assignRole(Role::findOrCreate('admin', 'web'));
    actingAs($user);
});

test('senza moduli e senza home pubblica si resta sulla dashboard con una spiegazione', function (): void {
    try {
        Route::getRoutes()->match(Request::create('/'.app()->getLocale()));
        $this->markTestSkipped('Il progetto espone la home pubblica /{lingua}.');
    } catch (NotFoundHttpException) {
        // Nessuna home pubblica: e' il caso da provare.
    }

    $page = Livewire::test(MainDashboard::class);
    $page->assertOk();
    $page->assertSee(__('xot::main_dashboard.sections.no_modules.description'));
});

test('senza moduli si va alla home pubblica quando il progetto la espone', function (): void {
    Route::get('/{lang}', static fn (): string => 'home');

    get(route('filament.admin.pages.dashboard'))->assertRedirect('/'.app()->getLocale());
});

test('il super-admin resta sulla dashboard e vede i moduli anche senza ruoli di modulo', function (): void {
    Route::get('/{lang}', static fn (): string => 'home');
    $user = UserFactory::new()->createOne();
    $user->assignRole(Role::findOrCreate('super-admin', 'web'));
    actingAs($user);

    get(route('filament.admin.pages.dashboard'))->assertOk();
    expect(app(ModulesOverviewWidget::class)->getModules())->not->toBeEmpty()
        ->and($user->getModules())->toBeEmpty('i ruoli assegnati non cambiano: li legge `AssignModuleCommand`');
});
