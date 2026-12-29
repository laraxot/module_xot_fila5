<?php

declare(strict_types=1);

namespace Modules\Xot\Providers\Filament;

use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Modules\Xot\Actions\File\AssetAction;
use Modules\Xot\Filament\Pages\MainDashboard;

use function Safe\filemtime;

class AdminPanelProvider extends XotBasePanelProvider
{
    protected string $module = 'Xot';

    /**
     * Register pages for the Xot admin panel.
     */
    public function panel(Panel $panel): Panel
    {
        $panel = parent::panel($panel);

        // Ensure a dashboard page exists for this panel so the topbar home link works.
        $panel = $panel->pages([
            MainDashboard::class,
        ]);

        // Story xot-artisan-commands-manager-layout-and-composer-dump-autoload.md:
        // il pannello "xot" non ha un tema Vite proprio, quindi il contenitore
        // delle azioni header di Filament (.fi-ac) non va a capo di default —
        // con molte azioni su ArtisanCommandsManager, quelle in eccesso
        // escono dallo schermo invece di scendere su una riga successiva.
        // Il CSS appartiene al modulo Xot: pubblicarlo tramite AssetAction
        // rende disponibile il file prima che Filament emetta l'URL.
        // Gli asset Filament sono globali: valgono per tutti i pannelli, non solo per quello Xot.
        $sheets = [
            'header-actions-wrap',
            // Story UI mobile-ux-pass: bersaglio di tocco >= 44 px per le azioni di riga sotto 640 px.
            'mobile-touch-targets',
            // Riga di elenco raggiunta da un ritorno con ancora (#record-N): offset sotto la barra sticky + evidenziazione.
            'record-anchor-highlight',
            // Utility Tailwind delle nostre viste, che il CSS di Filament non contiene (#1315).
            'back-office-utilities',
            // Contrasto e bersagli che il CSS di Filament lascia sotto WCAG 2.2 AA (#1315).
            'accessibility',
        ];

        FilamentAsset::register(
            array_map(static function (string $sheet): Css {
                $url = asset(app(AssetAction::class)->execute("xot::css/{$sheet}.css"));

                // La versione cambia col file: dopo un rilascio il browser non resta sul foglio vecchio.
                return Css::make("xot-{$sheet}", $url.'?v='.filemtime(module_path('Xot', "public/css/{$sheet}.css")));
            }, $sheets),
            'xot::admin',
        );

        return $panel;
    }
}
