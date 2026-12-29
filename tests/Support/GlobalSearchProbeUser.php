<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Support;

use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Foundation\Auth\Access\Authorizable;

/**
 * Utente fittizio che implementa Authorizable, come chiede il Gate::before di spatie/permission ({@see GlobalSearchProbe}).
 */
final class GlobalSearchProbeUser extends GenericUser implements AuthorizableContract
{
    use Authorizable;
}
