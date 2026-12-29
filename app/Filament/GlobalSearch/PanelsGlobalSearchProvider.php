<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\GlobalSearch;

use Filament\Facades\Filament;
use Filament\GlobalSearch\GlobalSearchResults;
use Filament\GlobalSearch\Providers\Contracts\GlobalSearchProvider;
use Filament\GlobalSearch\Providers\DefaultGlobalSearchProvider;
use Filament\Panel;
use Illuminate\Contracts\Support\Arrayable;
use Modules\Xot\Actions\Filament\GetAccessibleModulePanelsAction;
use Modules\Xot\Datas\FilamentFeaturesData;

/**
 * Ricerca globale che guarda anche negli altri pannelli di modulo del progetto, non solo in quello aperto.
 *
 * Con un pannello per modulo, la ricerca di Filament trova solo le risorse del pannello corrente: chi lavora nel
 * pannello dei conferimenti e cerca un numero di formulario non trova niente, perché i formulari stanno nel pannello di
 * un altro modulo. Il progetto elenca in `xra.filament.global_search_panels` i pannelli che formano un unico prodotto;
 * da uno di quei pannelli la ricerca scorre il pannello corrente e poi gli altri della lista che l'utente può aprire
 * ({@see GetAccessibleModulePanelsAction}: ruolo, pannello attivo, `canAccessPanel()`).
 *
 * Ogni pannello si cerca con il provider di Filament, a pannello corrente impostato: valgono le stesse regole
 * (`canGloballySearch()`, policy, URL del pannello giusto). I risultati degli altri pannelli hanno il nome del pannello
 * accanto a quello della categoria, perché il link porta in un'altra area.
 *
 * Da un pannello fuori dalla lista (area clienti, pannelli di sistema) resta la ricerca di Filament, solo lì.
 *
 * @see FilamentFeaturesData::$global_search_panels
 * @see Modules/Xot/docs/wiki/filament-panel-features.md
 */
final class PanelsGlobalSearchProvider implements GlobalSearchProvider
{
    public function getResults(string $query): GlobalSearchResults
    {
        $current = Filament::getCurrentPanel();
        $default = new DefaultGlobalSearchProvider;
        $results = $default->getResults($query) ?? GlobalSearchResults::make();

        if (! $current instanceof Panel) {
            return $results;
        }

        foreach ($this->otherPanels($current) as $panelId => $panelName) {
            Filament::setCurrentPanel($panelId);
            try {
                $panelResults = $default->getResults($query);
            } finally {
                Filament::setCurrentPanel($current);
            }

            foreach ($panelResults?->getCategories() ?? [] as $category => $items) {
                if ($items instanceof Arrayable) {
                    $results->category($this->categoryName((string) $category, $panelName), $items);
                }
            }
        }

        return $results;
    }

    /**
     * Pannelli della lista del progetto, diversi da quello corrente, che l'utente può aprire, nell'ordine del menu.
     *
     * @return array<string, string> id del pannello => nome mostrato
     */
    private function otherPanels(Panel $current): array
    {
        $listed = FilamentFeaturesData::make()->global_search_panels;
        if (! \in_array($current->getId(), $listed, true)) {
            return [];
        }

        $panels = [];
        foreach (app(GetAccessibleModulePanelsAction::class)->execute() as $panel) {
            if ($panel->panelId !== $current->getId() && \in_array($panel->panelId, $listed, true)) {
                $panels[$panel->panelId] = $panel->name;
            }
        }

        return $panels;
    }

    private function categoryName(string $category, string $panelName): string
    {
        $name = trans('xot::global_search.category_in_panel', ['category' => $category, 'panel' => $panelName]);

        return \is_string($name) && $name !== 'xot::global_search.category_in_panel' ? $name : $category.' · '.$panelName;
    }
}
