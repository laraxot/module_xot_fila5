<?php

declare(strict_types=1);

namespace Modules\Xot\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

/**
 * Contesto ditta per i ruoli Spatie (teams attivo): senza questo
 * i ruoli per-ditta non si risolvono mai e gli utenti applicativi
 * restano fuori dai pannelli. La ditta e' current_team_id
 * dell'utente; senza utente o senza ditta il contesto resta
 * vuoto (fail-closed: nessun ruolo di nessuna ditta).
 * Va dopo StartSession e prima di Authenticate Filament, che
 * chiama canAccessPanel() -> hasRole() nel contesto team.
 */
final class SetPermissionsTeamIdMiddleware
{
    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $teamId = $user !== null && method_exists($user, 'getAttribute')
            ? $user->getAttribute('current_team_id')
            : null;

        app(PermissionRegistrar::class)->setPermissionsTeamId(
            is_numeric($teamId) && (int) $teamId > 0 ? (int) $teamId : null
        );

        return $next($request);
    }
}
