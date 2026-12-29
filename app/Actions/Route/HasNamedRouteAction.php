<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Route;

use Illuminate\Support\Facades\Route;
use Laravel\Folio\FolioRoutes;
use Spatie\QueueableAction\QueueableAction;

/**
 * Dice se `route($name)` trova una destinazione, pagine Folio comprese.
 *
 * `Route::has()` non vede i nomi delle pagine Folio, che stanno in un registro a parte: chi lo usava per `login` mandava
 * al pannello amministrativo un ospite che non riusciva a entrare dal sito (#1310). Nei progetti senza Folio montato
 * conta solo il router.
 */
final class HasNamedRouteAction
{
    use QueueableAction;

    public function execute(string $name): bool
    {
        return Route::has($name)
            || (app()->bound(FolioRoutes::class) && app(FolioRoutes::class)->has($name));
    }
}
