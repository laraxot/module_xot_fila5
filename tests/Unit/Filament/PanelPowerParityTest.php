<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * Guardia statica parita' potenza panel (audit back 2026-12-26, #1315).
 * Pannello principale e pannelli modulo devono dichiarare le stesse
 * capacita' Filament: SPA, avviso modifiche non salvate, gruppi
 * collassabili, dark mode esplicita, ricerca globale spenta finche'
 * nessuna resource dichiara attributi ricercabili tenant-scoped (#361).
 */

function panelProviderSource(string $relative): string
{
    $path = dirname(__DIR__, 5).'/'.$relative;

    return file_get_contents($path);
}

it('keeps module panels at main panel power parity', function (): void {
    $base = panelProviderSource('Modules/Xot/app/Providers/Filament/XotBasePanelProvider.php');

    expect($base)
        ->toContain('->spa($this->spa)')
        ->toContain('->unsavedChangesAlerts($this->unsavedChangesAlerts)')
        ->toContain('->collapsibleNavigationGroups()')
        ->toContain('->darkMode()')
        ->toContain('protected bool $globalSearch = false;')
        ->toContain('protected bool $databaseNotifications = false;');
});

it('keeps the main panel explicit on search and notifications', function (): void {
    $main = panelProviderSource('Modules/Xot/app/Providers/Filament/XotBaseMainPanelProvider.php');

    expect($main)
        ->toContain('->globalSearch(false)')
        ->toContain('->unsavedChangesAlerts()')
        ->toContain('->databaseNotifications()');
});

it('declares the Quaeris notification bell once, as opt-in', function (): void {
    $quaeris = panelProviderSource('Modules/Quaeris/app/Providers/Filament/AdminPanelProvider.php');

    expect($quaeris)
        ->toContain('protected bool $databaseNotifications = true;')
        ->not->toContain('$panel->databaseNotifications');
});

it('uses the native notification bell in Notify, no render hook', function (): void {
    $notify = panelProviderSource('Modules/Notify/app/Providers/Filament/AdminPanelProvider.php');

    expect($notify)
        ->toContain('$panel->databaseNotifications()')
        ->not->toContain('DatabaseNotifications::trigger')
        ->not->toContain('registerRenderHook');
});
