<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Enums\RecordActionPlacementEnum;
use Modules\Xot\Filament\Actions\XotBaseAction;
use Modules\Xot\Filament\Traits\HasXotTable;
use Modules\Xot\Tests\XotBaseTestCase;

uses(XotBaseTestCase::class)->group('no-db');

/*
 * Posizione dichiarata dalle azioni di riga (HasRecordActionPlacement) e colonne da telefono
 * (getTableMobileColumns()). Vedi Modules/Xot/docs/wiki/filament-table-vocabulary.md
 */

final class XotPlacementProbeAction extends XotBaseAction
{
    // ...
}

/**
 * @param  array<int|string, Action|ActionGroup>  $actions
 * @return array<int|string, Action|ActionGroup>
 */
function xotPlacementNormalize(array $actions): array
{
    $host = new class
    {
        use HasXotTable;

        public string $tableSearch = '';

        /** @return array<string, Column> */
        public function getTableColumns(): array
        {
            return [];
        }
    };

    /** @var array<int|string, Action|ActionGroup> */
    return (new ReflectionMethod($host, 'normalizeTableRecordActions'))->invoke($host, $actions);
}

/**
 * @param  array<int|string, Action|ActionGroup>  $result
 * @return list<Action|ActionGroup>
 */
function xotPlacementMenu(array $result): array
{
    $group = $result['xot_record_actions'] ?? null;
    expect($group)->toBeInstanceOf(ActionGroup::class);
    assert($group instanceof ActionGroup);

    return array_values($group->getActions());
}

it('lets an action declare its placement, with no placement by default', function (): void {
    $action = XotPlacementProbeAction::make('probe');
    expect($action->getRecordActionPlacement())->toBeNull()
        ->and($action->inRecordActionsMenu()->getRecordActionPlacement())->toBe(RecordActionPlacementEnum::MENU)
        ->and($action->primaryRecordAction()->getRecordActionPlacement())->toBe(RecordActionPlacementEnum::PRIMARY)
        ->and($action->recordActionPlacement(null)->getRecordActionPlacement())->toBeNull();
});

it('puts menu actions in a section above edit/delete and keeps view as the primary icon', function (): void {
    $revoke = XotPlacementProbeAction::make('revoke')->inRecordActionsMenu();
    $result = xotPlacementNormalize([
        'view' => ViewAction::make(),
        'revoke' => $revoke,
        'delete' => DeleteAction::make(),
    ]);

    expect(array_keys($result))->toBe(['view', 'xot_record_actions']);
    $sections = xotPlacementMenu($result);
    expect($sections)->toHaveCount(2);
    [$domain, $crud] = $sections;
    assert($domain instanceof ActionGroup && $crud instanceof ActionGroup);
    expect($domain->hasDropdown())->toBeFalse()
        ->and(array_values($domain->getActions()))->toBe([$revoke])
        ->and($revoke->getView())->toBe(Action::GROUPED_VIEW)
        ->and(array_values($crud->getActions())[0])->toBeInstanceOf(DeleteAction::class);
});

it('keeps a flat menu when only domain actions go into it', function (): void {
    $remove = XotPlacementProbeAction::make('remove')->inRecordActionsMenu();
    $result = xotPlacementNormalize(['remove' => $remove]);

    expect(array_keys($result))->toBe(['xot_record_actions'])
        ->and(xotPlacementMenu($result))->toBe([$remove]);
});

it('leaves actions without a placement inline, as the table wrote them', function (): void {
    $custom = XotPlacementProbeAction::make('custom');
    $result = xotPlacementNormalize(['view' => ViewAction::make(), 'custom' => $custom]);

    expect(array_keys($result))->toBe(['view', 'custom'])
        ->and($result['custom'])->toBe($custom);
});

it('makes a primary domain action the row icon and shows view only where that action is hidden', function (): void {
    $retry = XotPlacementProbeAction::make('retry')
        ->primaryRecordAction()
        ->visible(static fn (Model $record): bool => $record->getAttribute('status') === 'failed');
    $result = xotPlacementNormalize([
        'view' => ViewAction::make(),
        'retry' => $retry,
        'edit' => EditAction::make(),
    ]);

    // L'icona di dominio viene prima, poi «vedi» di riserva, poi il menu.
    expect(array_keys($result))->toBe(['retry', 'view', 'xot_record_actions']);
    $icon = $result['retry'];
    assert($icon instanceof Action);
    expect($icon->isIconButton())->toBeTrue()
        ->and($icon->getTooltip())->not->toBeNull();

    $viewIcon = $result['view'];
    assert($viewIcon instanceof ViewAction);
    $viewInMenu = xotPlacementMenu($result)[0];
    assert($viewInMenu instanceof ViewAction);
    expect($viewInMenu)->not->toBe($viewIcon);

    $failed = new class extends Model
    {
        protected $guarded = [];
    };
    $failed->setAttribute('status', 'failed');
    $done = new class extends Model
    {
        protected $guarded = [];
    };
    $done->setAttribute('status', 'succeeded');

    // Riga fallita: «Riprova» e' l'icona, «vedi» sta nel menu.
    expect($viewIcon->getClone()->record($failed)->isHidden())->toBeTrue()
        ->and($viewInMenu->getClone()->record($failed)->isHidden())->toBeFalse();
    // Altre righe: «vedi» resta l'icona e non si ripete nel menu.
    expect($viewIcon->getClone()->record($done)->isHidden())->toBeFalse()
        ->and($viewInMenu->getClone()->record($done)->isHidden())->toBeTrue();
});

it('hides on phones the columns a table does not keep for mobile, leaving the desktop order alone', function (): void {
    $code = TextColumn::make('code');
    $status = TextColumn::make('status');
    $notes = TextColumn::make('notes');
    $date = TextColumn::make('created_at')->visibleFrom('lg');

    $method = new ReflectionMethod(new class
    {
        use HasXotTable;

        public string $tableSearch = '';

        /** @return array<string, Column> */
        public function getTableColumns(): array
        {
            return [];
        }
    }, 'keepColumnsOnMobile');

    $columns = $method->invoke(null, [$code, $notes, $status, $date], ['code', 'status']);

    expect($columns)->toBe([$code, $notes, $status, $date])
        ->and($code->getVisibleFrom())->toBeNull()
        ->and($status->getVisibleFrom())->toBeNull()
        ->and($notes->getVisibleFrom())->toBe('sm')
        // Una colonna che ha gia' una regola responsive resta com'e'.
        ->and($date->getVisibleFrom())->toBe('lg');
});
