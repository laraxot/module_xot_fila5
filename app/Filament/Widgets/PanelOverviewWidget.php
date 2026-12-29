<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Widgets;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Modules\Xot\Adapters\Filament\PanelModuleAdapter;

/**
 * Contenuto reale delle dashboard modulo (#1315 lotto A).
 *
 * Le dashboard di AI, Activity, Cms, Gdpr, Media, Notify e Tenant erano
 * classi vuote su XotBaseDashboard, che di suo restituiva zero widget:
 * pagina bianca. Lang e Limesurvey dichiaravano una vista vuota. Questo
 * widget elenca le sezioni vere del pannello corrente (Resource e Pagine
 * registrate, visibili per l'utente, con gruppo, icona e link), cosi' ogni
 * dashboard modulo mostra subito dove si lavora, senza dati inventati.
 * I moduli con widget propri (Quaeris, Geo, Job, User) li tengono.
 */
class PanelOverviewWidget extends XotBaseWidget
{
    protected int|string|array $columnSpan = 'full';

    /**
     * @return list<array{label: string, icon: string, url: string, group: string}>
     */
    public function getEntries(): array
    {
        $panel = Filament::getCurrentPanel();
        if ($panel === null) {
            return [];
        }

        $entries = [];
        foreach ([...$panel->getResources(), ...$panel->getPages()] as $class) {
            if (str_ends_with($class, 'Dashboard')) {
                continue;
            }

            try {
                if (method_exists($class, 'shouldRegisterNavigation') && ! $class::shouldRegisterNavigation()) {
                    continue;
                }
                if (method_exists($class, 'canAccess') && ! $class::canAccess()) {
                    continue;
                }
                $url = $class::getUrl();
                $label = method_exists($class, 'getNavigationLabel') ? $class::getNavigationLabel() : class_basename($class);
                $icon = method_exists($class, 'getNavigationIcon') ? $class::getNavigationIcon() : null;
                $group = method_exists($class, 'getNavigationGroup') ? $class::getNavigationGroup() : null;
            } catch (\Throwable) {
                continue;
            }

            if (! is_string($url) || $url === '' || ! is_string($label) || $label === '') {
                continue;
            }

            $entries[] = [
                'label' => $label,
                'icon' => is_string($icon) && $icon !== '' ? $icon : PanelModuleAdapter::fallbackIconForClass($class),
                'url' => $url,
                'group' => is_string($group) ? $group : '',
            ];
        }

        usort($entries, static fn (array $a, array $b): int => [$a['group'], $a['label']] <=> [$b['group'], $b['label']]);

        return $entries;
    }

    public static function canView(): bool
    {
        return Auth::check();
    }
}
