<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Actions;

use Filament\Actions\Action as FilamentAction;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Filament\Actions\Concerns\HasRecordActionPlacement;

/**
 * Base class for Filament actions.
 *
 * Nelle tabelle XotBase un'azione puo' dichiarare la sua posizione nella riga (`primaryRecordAction()`,
 * `inRecordActionsMenu()`): vedi HasRecordActionPlacement.
 *
 * @property ?Model $record The associated record for this action
 *
 * @method static static make(?string $name = null) Create a new instance of the action
 */
abstract class XotBaseAction extends FilamentAction
{
    use HasRecordActionPlacement;
}
