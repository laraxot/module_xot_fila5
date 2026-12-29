<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages\Auth;

use Filament\Auth\Pages\EditProfile;
use Filament\Facades\Filament;

abstract class XotBaseEditProfile extends EditProfile
{
    /**
     * L'indirizzo del profilo sta fuori dal gestore. In un pannello con i gestori il menu non saprebbe dove portare e la
     * pagina andava in errore 500: senza gestore si usa la pagina semplice, senza menu.
     */
    #[\Override]
    public static function isSimple(): bool
    {
        return parent::isSimple() || (Filament::hasTenancy() && Filament::getTenant() === null);
    }
}
