<?php

declare(strict_types=1);

namespace Modules\Xot\Models\Policies\Concerns;

use Modules\Xot\Contracts\UserContract;

/**
 * Sessioni e cache le scrive solo il framework: una riga di sessione scritta a mano apre il pannello come un altro utente e
 * il valore di cache viene deserializzato. Nessuno le crea o le modifica dal pannello, nemmeno il super-admin (#1315).
 */
trait DeniesFrameworkRowWriting
{
    public function before(UserContract $user, string $_ability): ?bool
    {
        return in_array($_ability, ['create', 'update', 'replicate'], true) ? false : parent::before($user, $_ability);
    }
}
