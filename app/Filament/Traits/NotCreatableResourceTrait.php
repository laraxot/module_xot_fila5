<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Traits;

/**
 * Resource le cui righe nascono solo dal sistema (sessioni, notifiche, file caricati, risposte importate): il modulo di
 * creazione salvava righe senza senso o finiva in un errore 500 (#1315). Vale anche per il super-admin, che salta le policy.
 */
trait NotCreatableResourceTrait
{
    public static function canCreate(): bool
    {
        return false;
    }
}
