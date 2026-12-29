<?php

declare(strict_types=1);

use Filament\Panel;
use Modules\Xot\Datas\FilamentFeaturesData;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\GlobalSearch\PanelsGlobalSearchProvider;
use Modules\Xot\Providers\Filament\AdminPanelProvider;
use Modules\Xot\Tests\XotBaseTestCase;

uses(XotBaseTestCase::class)->group('no-db');

/*
 * Funzioni di Filament come impostazioni di XotBasePanelProvider, scelte dal progetto in `xra.php` (FilamentFeaturesData).
 * Default = comportamento di prima. Vedi Modules/Xot/docs/wiki/filament-panel-features.md
 */

afterEach(function (): void {
    XotData::make()->update(['disable_database_notifications' => true]);
});

function xotFeaturesPanel(): Panel
{
    return (new AdminPanelProvider(app()))->panel(Panel::make());
}

it('keeps the panel defaults when the project chooses nothing', function (): void {
    config(['xra.filament' => []]);
    XotData::make()->update(['disable_database_notifications' => true]);

    $panel = xotFeaturesPanel();

    expect($panel->hasDatabaseNotifications())->toBeFalse()
        // Accese dal pannello base (`$unsavedChangesAlerts`, `$spa`): il progetto puo' solo aggiungere.
        ->and($panel->hasUnsavedChangesAlerts())->toBeTrue()
        ->and($panel->hasSpaMode())->toBeTrue()
        ->and($panel->getGlobalSearchProvider())->toBeNull();
});

it('turns on the features the project picks in xra.php', function (): void {
    config(['xra.filament' => [
        'database_notifications_polling' => '30s',
        'unsaved_changes_alerts' => true,
        'spa' => true,
        'spa_url_exceptions' => ['*/scanner*'],
        'global_search' => true,
        'global_search_key_bindings' => ['mod+k'],
    ]]);
    XotData::make()->update(['disable_database_notifications' => false]);

    $panel = xotFeaturesPanel();

    expect($panel->hasDatabaseNotifications())->toBeTrue()
        ->and($panel->getDatabaseNotificationsPollingInterval())->toBe('30s')
        ->and($panel->hasUnsavedChangesAlerts())->toBeTrue()
        ->and($panel->hasSpaMode())->toBeTrue()
        ->and($panel->getSpaUrlExceptions())->toBe(['*/scanner*'])
        ->and($panel->getGlobalSearchProvider())->not->toBeNull()
        ->and($panel->getGlobalSearchKeyBindings())->toBe(['mod+k']);
});

it('reads the table filters layout with a safe fallback', function (): void {
    expect(FilamentFeaturesData::from([])->tableFiltersLayout()->value)->toBe('dropdown')
        ->and(FilamentFeaturesData::from(['table_filters_layout' => 'modal'])->tableFiltersLayout()->value)->toBe('modal')
        ->and(FilamentFeaturesData::from(['table_filters_layout' => 'boh'])->tableFiltersLayout()->value)->toBe('dropdown');
});

it('searches the listed panels together only when the project lists them', function (): void {
    config(['xra.filament' => ['global_search' => true]]);
    expect(xotFeaturesPanel()->getGlobalSearchProvider())->not->toBeInstanceOf(PanelsGlobalSearchProvider::class);

    config(['xra.filament' => ['global_search' => true, 'global_search_panels' => ['xot::admin', 'user::admin']]]);
    expect(xotFeaturesPanel()->getGlobalSearchProvider())->toBeInstanceOf(PanelsGlobalSearchProvider::class)
        ->and(FilamentFeaturesData::make()->global_search_panels)->toBe(['xot::admin', 'user::admin']);
});
