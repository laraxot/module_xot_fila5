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
 *
 * Un progetto che assegna ruoli e permessi senza ditta lo spegne con
 * `permission.team_context` a false: altrimenti chi ha un team corrente
 * perderebbe i permessi diretti assegnati senza ditta
 * (quaeris-tv/base_quaeris_fila5#1283).
 */
final class SetPermissionsTeamIdMiddleware
{
    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        if (config('permission.team_context', true) !== true) {
            return $next($request);
        }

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
