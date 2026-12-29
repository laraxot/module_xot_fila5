<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Traits;

use Illuminate\Support\Facades\Schema;

/**
 * Risorsa su una tabella che esiste solo con certe configurazioni (cache o sessioni su database): senza la tabella
 * la voce non compare e la pagina e' 403, invece di un errore 500.
 */
trait RequiresExistingTableTrait
{
    public static function canAccess(): bool
    {
        $model = new (static::getModel());

        return parent::canAccess() && Schema::connection($model->getConnectionName())->hasTable($model->getTable());
    }
}
