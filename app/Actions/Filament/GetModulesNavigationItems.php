<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Filament;

use Filament\Facades\Filament;
use Filament\Navigation\NavigationItem;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\Tenant\Actions\Modules\GetTenantModulesAction;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Actions\Module\GetModuleLabelAction;
use Modules\Xot\Actions\Module\GetModulePathByGeneratorAction;
use Modules\Xot\Adapters\Filament\PanelModuleAdapter;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

use function Safe\json_encode;

/**
 * Classe per gestire gli elementi di navigazione per i moduli.
 * Ottimizzata per ridurre memory usage.
 *
 * @see Modules/Xot/docs/panels-per-tenant.md
 */
class GetModulesNavigationItems
{
    use QueueableAction;

    /**
     * Ottiene gli elementi di navigazione per i moduli.
     *
     * @return array<int, NavigationItem> Array di elementi di navigazione
     *
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    public function execute(): array
    {
        $navs = [];

        $modules = app(GetTenantModulesAction::class)->execute();

        foreach ($modules as $module) {
            Assert::string($module, 'Il nome del modulo deve essere una stringa');

            $module_low = Str::lower($module);
            Assert::stringNotEmpty($module_low, 'Il nome del modulo convertito in minuscolo non può essere vuoto');

            // Tolleranza: durante comandi CLI alcuni moduli possono non avere ancora struttura completa
            try {
                $configPath = app(GetModulePathByGeneratorAction::class)->execute($module, 'config');
            } catch (\Throwable $e) {
                // Skip modulo non pronto/senza generator path config
                continue;
            }
            $configFilePath = $configPath.'/config.php';

            // Verifichiamo che il file esista
            if (! File::exists($configFilePath)) {
                continue;
            }

            // Carichiamo la configurazione
            try {
                /** @var array<string, mixed> $config */
                $config = File::getRequire($configFilePath);
                Assert::isArray($config, 'Il file di configurazione deve restituire un array');
            } catch (\Exception $e) {
                continue;
            }

            // Estraiamo i valori di configurazione con valori predefiniti
            // Icona/ordine/gruppo dal registro unico (#1315 lotto A), non
            // dal config modulo: `navigation.sort` non lo leggeva nessuno e
            // `navigation_sort` valeva 1 per cinque moduli.
            $icon = PanelModuleAdapter::iconForModule($module);

            $navigation_sort = PanelModuleAdapter::sortForModule($module);

            // Il ruolo viene verificato lazy in visible(), per utente corrente
            // Etichette risolte al render: al boot del provider la lingua dell'utente non e' ancora impostata.
            $nav = NavigationItem::make($module)
                ->label(static fn (): string => app(GetModuleLabelAction::class)->execute($module))
                ->url('/'.$module_low.'/admin')
                ->icon($icon)
                ->group(PanelModuleAdapter::groupForModule($module))
                ->sort($navigation_sort)
                // Un pannello disattivato per il tenant (`xra.disabled_panels`) non e' registrato: niente voce che porta a un 404.
                ->visible(static fn (): bool => isset(Filament::getPanels()[$module_low.'::admin']) && self::canViewModule(Auth::user(), $module_low));

            $navs[] = $nav;
        }

        return $navs;
    }

    /**
     * Stesso criterio di visibilità per menu e panoramica; il pannello mantiene i propri controlli.
     */
    public static function canViewModule(?Authenticatable $user, string $moduleLow): bool
    {
        return $user !== null
            && method_exists($user, 'hasRole')
            && ($user->hasRole('super-admin') || $user->hasRole($moduleLow.'::admin'));
    }

    /**
     * Stessa regola di {@see canViewModule()} a partire dall'id del pannello (`<modulo>::admin`), per l'hub di `/admin`.
     *
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    public static function canOpenModulePanel(Authenticatable $user, string $panelId): bool
    {
        return self::canViewModule($user, Str::beforeLast($panelId, '::admin'));
    }

    /**
     * Restituisce la versione cached e minimale dei moduli per UI rendering.
     * Questo evita di hardcodare i moduli nelle viste.
     *
     * @return array<int, array{module:string,module_low:string,icon:string,sort:int}>
     */
    public function getCachedModuleConfigs(): array
    {
        $modules = app(GetTenantModulesAction::class)->execute();

        $cacheKey = 'xot:navigation:modules:'.md5((string) json_encode($modules));

        $cached = Cache::get($cacheKey);
        /** @var array<int, array{module: string, module_low: string, icon: string, sort: int}> $cached */
        if (\is_array($cached)) {
            return $cached;
        }

        // Se non presente in cache, rigenera usando la stessa logica di execute()

        $result = Cache::remember($cacheKey, now()->addMinutes(10), static function () use ($modules): array {
            $out = [];
            foreach ($modules as $module) {
                Assert::string($module, 'Il nome del modulo deve essere una stringa');
                $module_low = Str::lower($module);
                Assert::stringNotEmpty($module_low, 'Il nome del modulo convertito in minuscolo non può essere vuoto');
                $configPath = app(GetModulePathByGeneratorAction::class)->execute($module, 'config');
                $configFilePath = $configPath.'/config.php';
                if (! File::exists($configFilePath)) {
                    continue;
                }
                try {
                    /** @var array<string, mixed> $config */
                    $config = File::getRequire($configFilePath);
                    Assert::isArray($config);
                } catch (\Exception $e) {
                    continue;
                }
                $icon = PanelModuleAdapter::iconForModule($module);
                $navigation_sort = PanelModuleAdapter::sortForModule($module);
                $out[] = [
                    'module' => $module,
                    'module_low' => $module_low,
                    'icon' => SafeStringCastAction::cast($icon),
                    'sort' => $navigation_sort,
                ];
            }

            return $out;
        });

        Assert::isArray($result);
        foreach ($result as $item) {
            Assert::isArray($item);
            Assert::keyExists($item, 'module');
            Assert::keyExists($item, 'module_low');
            Assert::keyExists($item, 'icon');
            Assert::keyExists($item, 'sort');
            Assert::string($item['module']);
            Assert::string($item['module_low']);
            Assert::string($item['icon']);
            Assert::integer($item['sort']);
        }

        /* @var array<int, array{module: string, module_low: string, icon: string, sort: int}> $result */
        return $result;
    }
}
