<?php

declare(strict_types=1);

use Illuminate\Auth\GenericUser;
use Illuminate\Support\Carbon;
use Modules\Xot\Actions\Filament\GetModulesNavigationItems;
use Modules\Xot\Adapters\Filament\PanelModuleAdapter;
use Modules\Xot\Filament\Pages\XotBaseDashboard;
use Modules\Xot\Filament\Widgets\Clock;
use Modules\Xot\Filament\Widgets\PanelOverviewWidget;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * #1315 lotto A: menu moduli governato dal registro unico e dashboard
 * modulo con contenuto reale di difetto.
 */
test('ogni modulo del registro ha icona heroicon, ordine unico e gruppo noto', function (): void {
    $sorts = [];
    foreach (PanelModuleAdapter::MODULE_NAVIGATION as $module => $entry) {
        Assert::assertStringStartsWith('heroicon-o-', $entry['icon'], $module);
        Assert::assertNotContains($entry['sort'], $sorts, $module);
        Assert::assertContains($entry['group'], PanelModuleAdapter::NAVIGATION_GROUPS, $module);
        $sorts[] = $entry['sort'];
    }
});

test('modulo fuori registro e classe senza icona non danno il punto interrogativo', function (): void {
    Assert::assertSame('heroicon-o-cube', PanelModuleAdapter::iconForModule('ModuloIgnoto'));
    Assert::assertSame(999, PanelModuleAdapter::sortForModule('ModuloIgnoto'));
    Assert::assertSame('heroicon-o-users', PanelModuleAdapter::fallbackIconForClass('Modules\\User\\Filament\\Resources\\UserResource'));
    Assert::assertSame('heroicon-o-cube', PanelModuleAdapter::fallbackIconForClass('App\\Filament\\Pages\\Qualcosa'));
});

test('la dashboard base mostra le sezioni reali del pannello', function (): void {
    $dashboard = new class extends XotBaseDashboard
    {
    };
    Assert::assertSame([PanelOverviewWidget::class], $dashboard->getWidgets());
});

test('panoramica e menu negano utenti privi del ruolo del modulo', function (): void {
    Assert::assertFalse(GetModulesNavigationItems::canViewModule(null, 'cms'));
    Assert::assertFalse(GetModulesNavigationItems::canViewModule(new GenericUser(['id' => 1]), 'cms'));

    $user = new class(['id' => 1]) extends GenericUser
    {
        public function hasRole(string $role): bool
        {
            return $role === 'cms::admin';
        }
    };
    Assert::assertTrue(GetModulesNavigationItems::canViewModule($user, 'cms'));
    Assert::assertFalse(GetModulesNavigationItems::canViewModule($user, 'job'));

    $admin = new class(['id' => 2]) extends GenericUser
    {
        public function hasRole(string $role): bool
        {
            return $role === 'super-admin';
        }
    };
    Assert::assertTrue(GetModulesNavigationItems::canViewModule($admin, 'job'));
});

test('orologio inizializza e aggiorna senza streaming infinito', function (): void {
    try {
        Carbon::setTestNow('2026-01-01 10:00:00');
        $clock = new Clock;
        $clock->mount();
        Assert::assertSame('2026-01-01 10:00:00', $clock->start);

        Carbon::setTestNow('2026-01-01 10:01:00');
        $clock->begin();
        Assert::assertSame('2026-01-01 10:01:00', $clock->start);
    } finally {
        Carbon::setTestNow();
    }
});
