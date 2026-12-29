<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Modules\Xot\Actions\Filament\GetAccessibleModulePanelsAction;
use Modules\Xot\Actions\Filament\GetModulesNavigationItems;
use Modules\Xot\Actions\Module\GetModuleLabelAction;
use Modules\Xot\Filament\Pages\MainDashboard;
use Modules\Xot\Filament\Widgets\ModulesOverviewWidget;
use Modules\Xot\Tests\TestCase;

use function Pest\Laravel\actingAs;

uses(TestCase::class);

/*
 * Hub del pannello principale `/admin`: una scheda per pannello di modulo che l'utente può aprire,
 * con nome e descrizione dalle traduzioni del modulo (`<modulo>::module.name` / `.description`).
 * Nessun modulo di progetto nominato: i pannelli si prendono da quelli registrati.
 */

/**
 * Due moduli con un pannello `<modulo>::admin` registrato, nell'ordine del menu.
 *
 * @return list<string>
 */
function hubModulesWithPanel(): array
{
    $panels = Filament::getPanels();
    $modules = [];
    foreach (app(GetModulesNavigationItems::class)->getCachedModuleConfigs() as $config) {
        if (isset($panels[$config['module_low'].'::admin'])) {
            $modules[] = $config['module'];
        }
    }

    return array_slice($modules, 0, 2);
}

function hubUserWithModuleRoles(string ...$modules): User
{
    $user = UserFactory::new()->createOne();
    foreach ($modules as $module) {
        $role = Role::query()->firstOrCreate(['name' => strtolower($module).'::admin', 'guard_name' => 'web']);
        $user->assignRole($role);
    }

    return $user;
}

it('takes the module name and description from the module translations', function (): void {
    app('translator')->addLines(['module.name' => 'Magazzino di prova', 'module.description' => 'Aree e posizioni'], 'it', 'hubprobe');
    app()->setLocale('it');

    $labels = app(GetModuleLabelAction::class);

    expect($labels->execute('HubProbe'))->toBe('Magazzino di prova')
        ->and($labels->execute('HubProbe', GetModuleLabelAction::DESCRIPTION))->toBe('Aree e posizioni');
});

it('falls back to the module config, then to the technical name', function (): void {
    config(['hubconfigured.name' => 'Nome da configurazione', 'hubconfigured.description' => 'Descrizione da configurazione']);

    $labels = app(GetModuleLabelAction::class);

    expect($labels->execute('HubConfigured'))->toBe('Nome da configurazione')
        ->and($labels->execute('HubConfigured', GetModuleLabelAction::DESCRIPTION))->toBe('Descrizione da configurazione')
        ->and($labels->execute('HubNothing'))->toBe('HubNothing')
        ->and($labels->execute('HubNothing', GetModuleLabelAction::DESCRIPTION))->toBe('');
});

it('lists only the module panels the user holds the role for', function (): void {
    $modules = hubModulesWithPanel();
    if (count($modules) < 2) {
        $this->markTestSkipped('Servono due moduli con un pannello <modulo>::admin.');
    }

    $user = hubUserWithModuleRoles($modules[0]);
    $panels = app(GetAccessibleModulePanelsAction::class)->execute($user);

    expect(array_map(static fn ($panel): string => $panel->module, $panels))->toBe([$modules[0]])
        ->and($panels[0]->name)->toBe(app(GetModuleLabelAction::class)->execute($modules[0]))
        ->and($panels[0]->url)->toBe('/'.Filament::getPanels()[strtolower($modules[0]).'::admin']->getPath());
});

it('shows one card per accessible panel', function (): void {
    $modules = hubModulesWithPanel();
    if (count($modules) < 2) {
        $this->markTestSkipped('Servono due moduli con un pannello <modulo>::admin.');
    }
    app()->setLocale('it');
    actingAs(hubUserWithModuleRoles(...$modules));
    Filament::setCurrentPanel(Filament::getPanel('admin'));

    Livewire::test(MainDashboard::class)
        ->assertOk()
        ->assertSee(__('xot::main_dashboard.title'))
        ->assertDontSee('Main Dashboard');

    // Le schede stanno nel widget, che la pagina carica dopo.
    Livewire::test(ModulesOverviewWidget::class)
        ->assertOk()
        ->assertSee('/'.strtolower($modules[0]).'/admin')
        ->assertSee('/'.strtolower($modules[1]).'/admin');
});

it('labels the main panel page from the translations', function (): void {
    app()->setLocale('en');
    expect(MainDashboard::getNavigationLabel())->toBe('Dashboard');

    app()->setLocale('it');
    expect(MainDashboard::getNavigationLabel())->toBe('Dashboard');
});

it('goes straight to the only panel the user can open', function (): void {
    $modules = hubModulesWithPanel();
    if ($modules === []) {
        $this->markTestSkipped('Serve un modulo con un pannello <modulo>::admin.');
    }
    actingAs(hubUserWithModuleRoles($modules[0]));
    Filament::setCurrentPanel(Filament::getPanel('admin'));

    Livewire::test(MainDashboard::class)
        ->assertRedirect('/'.Filament::getPanels()[strtolower($modules[0]).'::admin']->getPath());
});

it('lists every module panel for the super-admin, who holds no module role', function (): void {
    // Modules/Xot/docs/panels-per-tenant.md: senza schede il super-admin finiva sulla home pubblica, senza punto d'ingresso.
    $modules = hubModulesWithPanel();
    if (count($modules) < 2) {
        $this->markTestSkipped('Servono due moduli con un pannello <modulo>::admin.');
    }

    $user = UserFactory::new()->createOne();
    $user->assignRole(Role::query()->firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']));

    $listed = array_map(static fn ($panel): string => $panel->module, app(GetAccessibleModulePanelsAction::class)->execute($user));

    expect($listed)->toContain($modules[0])
        ->and($listed)->toContain($modules[1]);
});
