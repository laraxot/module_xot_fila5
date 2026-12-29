<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Traits;

use Illuminate\Database\Eloquent\Model;

/**
 * Resource di sola consultazione: registri che non si riscrivono a mano e modelli letti da file di configurazione, dove
 * il salvataggio rispondeva "fatto" senza scrivere niente (#1315).
 */
trait ReadOnlyResourceTrait
{
    use NotCreatableResourceTrait;

    /** @SuppressWarnings("PHPMD.UnusedFormalParameter") */
    public static function canEdit(Model $record): bool
    {
        return false;
    }
}
