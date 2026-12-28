<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Support;

use Filament\Facades\Filament;
use Filament\GlobalSearch\GlobalSearchResult;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

/**
 * Ricerca globale di una risorsa Filament come la vede un utente che ha solo le abilità indicate, dal pannello indicato.
 *
 * Le abilità le decide un `Gate::before` (come nei test di autorizzazione dei moduli): il test non dipende da ruoli e
 * permessi del modulo User. Senza `viewAny` Filament non cerca nella risorsa (`canGloballySearch()`), senza `view` il
 * risultato non ha una pagina da aprire e sparisce.
 *
 * @see Modules/Xot/docs/wiki/filament-panel-features.md
 */
final class GlobalSearchProbe
{
    /**
     * @param  class-string<resource>  $resource
     * @param  list<string>  $abilities
     * @return list<GlobalSearchResult>
     */
    public static function search(string $resource, string $panelId, string $search, array $abilities = ['viewAny', 'view']): array
    {
        self::actingWith($abilities);
        Filament::setCurrentPanel($panelId);

        if (! $resource::canGloballySearch()) {
            return [];
        }

        $results = [];
        foreach ($resource::getGlobalSearchResults($search) as $result) {
            if ($result instanceof GlobalSearchResult) {
                $results[] = $result;
            }
        }

        return $results;
    }

    /**
     * @param  list<string>  $abilities
     */
    public static function actingWith(array $abilities): void
    {
        Auth::setUser(new GlobalSearchProbeUser(['id' => 1, 'current_team_id' => 1]));
        Gate::before(static fn (mixed $_user, string $ability): bool => \in_array($ability, $abilities, true));
    }
}
