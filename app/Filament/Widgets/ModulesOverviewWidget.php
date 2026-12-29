<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Widgets;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Modules\Xot\Actions\Filament\GetModulesNavigationItems;

/**
 * Widget per mostrare una panoramica dei moduli disponibili.
 * Utilizza l'action GetModulesNavigationItems per caricare dinamicamente i moduli.
 */
class ModulesOverviewWidget extends XotBaseWidget
{
    protected int|string|array $columnSpan = 'full';

    /**
     * Ottiene i moduli disponibili per l'utente corrente.
     * Dati ricavati in modo dinamico e cached da GetModulesNavigationItems.
     *
     * @return list<array{name: string, name_lower: string, url: string, icon: string, description: string}>
     */
    public function getModules(): array
    {
        $modules = [];

        try {
            /** @var array<int, array{module:string,module_low:string,icon:string,sort:int}> $configs */
            $configs = app(GetModulesNavigationItems::class)->getCachedModuleConfigs();

            // Ordina per sort
            usort($configs, static fn (array $a, array $b) => ($a['sort'] <=> $b['sort']));

            $user = Auth::user();
            foreach ($configs as $cfg) {
                if (! GetModulesNavigationItems::canViewModule($user, $cfg['module_low'])) {
                    continue;
                }

                $modules[] = [
                    'name' => $cfg['module'],
                    'name_lower' => $cfg['module_low'],
                    'url' => '/'.$cfg['module_low'].'/admin',
                    'icon' => $cfg['icon'] ?: 'heroicon-o-cube',
                    'description' => $this->getModuleDescription($cfg['module']),
                ];
            }

            return $modules;
        } catch (\Throwable $e) {
            Log::error('Errore nel caricamento moduli per widget: '.$e->getMessage());

            return [];
        }
    }

    /**
     * Determina se il widget deve essere visibile.
     */
    public static function canView(): bool
    {
        return Auth::check();
    }

    /**
     * Ottiene la descrizione per un modulo.
     *
     * @param  string  $module  Nome del modulo
     * @return string Descrizione del modulo
     */
    private function getModuleDescription(string $module): string
    {
        $key = 'xot::widgets.modules_overview.module_descriptions.'.$module;
        $description = Lang::get($key);

        return is_string($description) && $description !== $key ? $description : '';
    }
}
