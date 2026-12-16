<?php

declare(strict_types=1);

namespace Modules\Xot\Models\Policies;

use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Models\Log;

class LogPolicy extends XotBasePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    #[\Override]
    public function viewAny(UserContract $user): bool
    {
        return $user->hasPermissionTo('log.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(UserContract $user, Log $_log): bool
    {
        return $user->hasPermissionTo('log.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(UserContract $_user): bool
    {
        return false; // Sola lettura (ADR Xot 0073): un log non si crea, modifica o cancella dal pannello.
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(UserContract $_user, Log $_log): bool
    {
        return false; // Sola lettura (ADR Xot 0073): un log non si crea, modifica o cancella dal pannello.
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(UserContract $_user, Log $_log): bool
    {
        return false; // Sola lettura (ADR Xot 0073): un log non si crea, modifica o cancella dal pannello.
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(UserContract $_user, Log $_log): bool
    {
        return false; // Sola lettura (ADR Xot 0073): un log non si crea, modifica o cancella dal pannello.
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(UserContract $_user, Log $_log): bool
    {
        return false; // Sola lettura (ADR Xot 0073): un log non si crea, modifica o cancella dal pannello.
    }
}
