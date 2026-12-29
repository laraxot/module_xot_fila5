<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Design top BO 2026-12-26: default globali tabella/pannello da XotServiceProvider e
 * XotBasePanelProvider. Righe alternate e stato tabella in sessione aiutano l'operatore
 * su elenchi larghi; l'avviso modifiche non salvate evita perdite accidentali.
 */
it('applies striped rows and session-persisted table state by default', function (): void {
    /** @var HasTable $livewire */
    $livewire = Mockery::mock(HasTable::class);

    $table = Table::make($livewire);

    expect($table->isStriped())->toBeTrue()
        ->and($table->persistsSortInSession())->toBeTrue()
        ->and($table->persistsSearchInSession())->toBeTrue()
        ->and($table->persistsColumnSearchesInSession())->toBeTrue()
        ->and($table->persistsFiltersInSession())->toBeTrue()
        ->and($table->persistsRecordsPerPageInSession())->toBeTrue();
});

it('warns about unsaved changes in panels', function (): void {
    // Fuori da una richiesta HTTP non c'e' un pannello corrente: la guardia
    // guarda i pannelli registrati (design R2 2026-12-27), anti-vuoto incluso.
    $panels = Filament::getPanels();

    expect($panels)->not->toBeEmpty();

    foreach ($panels as $panel) {
        expect($panel->hasUnsavedChangesAlerts())->toBeTrue(
            "pannello {$panel->getId()} senza avviso modifiche non salvate",
        );
    }
});
