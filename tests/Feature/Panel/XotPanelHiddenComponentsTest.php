<?php

declare(strict_types=1);

use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\Pages\MainDashboard;
use Modules\Xot\Filament\Panels\XotPanel;
use Modules\Xot\Filament\Widgets\ModulesOverviewWidget;
use Modules\Xot\Providers\Filament\XotBasePanelProvider;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Pannelli per tenant (Modules/Xot/docs/panels-per-tenant.md): XotPanel toglie le classi che corrispondono ai pattern,
 * senza pattern non cambia niente; senza config nessun pannello e' disattivato.
 */
it('matches hidden components by short or full class name', function (): void {
    $panel = XotPanel::make()->hiddenComponents(['*Overview*', 'Modules\\Xot\\Filament\\Pages\\Main*']);

    expect($panel->isHiddenComponent(ModulesOverviewWidget::class))->toBeTrue()
        ->and($panel->isHiddenComponent(MainDashboard::class))->toBeTrue()
        ->and($panel->isHiddenComponent(XotBasePanelProvider::class))->toBeFalse();
});

it('hides nothing without patterns', function (): void {
    $panel = XotPanel::make();

    expect($panel->getHiddenComponentPatterns())->toBe([])
        ->and($panel->isHiddenComponent(MainDashboard::class))->toBeFalse();
});

it('removes hidden pages and widgets when the panel registers', function (): void {
    $panel = XotPanel::make()->id('xot-test::hidden')->path('xot-test-hidden')
        ->pages([MainDashboard::class])
        ->widgets([ModulesOverviewWidget::class])
        ->hiddenComponents(['MainDashboard', 'ModulesOverview*']);

    $panel->register();

    expect($panel->getPages())->toBe([])
        ->and($panel->getWidgets())->toBe([]);
});

it('disables and hides nothing by default', function (): void {
    $reflection = new ReflectionClass(XotData::class);

    expect($reflection->getProperty('disabled_panels')->getDefaultValue())->toBe([])
        ->and($reflection->getProperty('hidden_panel_components')->getDefaultValue())->toBe([]);
});
