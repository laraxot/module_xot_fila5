<?php

declare(strict_types=1);

namespace Modules\Xot\Adapters\Filament;

use Filament\Panel;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Nwidart\Modules\Facades\Module;
use Nwidart\Modules\Module as NwidartModule;
use Webmozart\Assert\Assert;

/**
 * Adapter Filament Panel ↔ modulo nwidart (multi-metodo, non QueueableAction).
 *
 * Registro canonico della navigazione moduli (#1315 lotto A): icona, ordine e
 * gruppo di ogni modulo stanno QUI, in un posto solo. Prima ogni config modulo
 * dichiarava (o non dichiarava) `icon`/`navigation_sort` per conto suo: Geo e
 * Job non avevano ne' nome ne' icona, AI (`ui-brain`) e Xot (`xot-icon`)
 * puntavano a SVG inesistenti, cinque moduli avevano `navigation_sort = 1` e
 * gli altri usavano `navigation.sort`, che nessun consumatore leggeva: menu
 * con icone punto interrogativo e ordine non governato. I config modulo
 * restano allineati a questo registro (stessi valori), ma la UI legge qui.
 */
final class PanelModuleAdapter
{
    private function __construct()
    {
    }

    /**
     * Registro navigazione moduli: modulo => [icona, ordine, gruppo].
     * Ordine unico crescente, gruppi in ordine di lettura del menu principale.
     *
     * @var array<string, array{icon: string, sort: int, group: string}>
     */
    public const MODULE_NAVIGATION = [
        'Quaeris' => ['icon' => 'heroicon-o-chart-bar', 'sort' => 10, 'group' => 'operations'],
        'Limesurvey' => ['icon' => 'heroicon-o-clipboard-document-list', 'sort' => 20, 'group' => 'operations'],
        'Notify' => ['icon' => 'heroicon-o-bell', 'sort' => 30, 'group' => 'operations'],
        'Job' => ['icon' => 'heroicon-o-briefcase', 'sort' => 40, 'group' => 'operations'],
        'Activity' => ['icon' => 'heroicon-o-clock', 'sort' => 50, 'group' => 'operations'],
        'Cms' => ['icon' => 'heroicon-o-newspaper', 'sort' => 60, 'group' => 'content'],
        'Media' => ['icon' => 'heroicon-o-photo', 'sort' => 70, 'group' => 'content'],
        'Chart' => ['icon' => 'heroicon-o-presentation-chart-line', 'sort' => 80, 'group' => 'content'],
        'AI' => ['icon' => 'heroicon-o-sparkles', 'sort' => 90, 'group' => 'content'],
        'Lang' => ['icon' => 'heroicon-o-language', 'sort' => 100, 'group' => 'content'],
        'Geo' => ['icon' => 'heroicon-o-map-pin', 'sort' => 110, 'group' => 'content'],
        'CloudStorage' => ['icon' => 'heroicon-o-cloud', 'sort' => 120, 'group' => 'content'],
        'User' => ['icon' => 'heroicon-o-users', 'sort' => 130, 'group' => 'system'],
        'Tenant' => ['icon' => 'heroicon-o-building-office', 'sort' => 140, 'group' => 'system'],
        'Gdpr' => ['icon' => 'heroicon-o-shield-check', 'sort' => 150, 'group' => 'system'],
        'Setting' => ['icon' => 'heroicon-o-cog-6-tooth', 'sort' => 160, 'group' => 'system'],
        'UI' => ['icon' => 'heroicon-o-squares-2x2', 'sort' => 170, 'group' => 'system'],
        'DbForge' => ['icon' => 'heroicon-o-circle-stack', 'sort' => 180, 'group' => 'system'],
        'Xot' => ['icon' => 'heroicon-o-cube', 'sort' => 190, 'group' => 'system'],
    ];

    /** @var list<string> gruppi del menu moduli, in ordine di visualizzazione */
    public const NAVIGATION_GROUPS = ['operations', 'content', 'system'];

    public static function iconForModule(string $module): string
    {
        return self::MODULE_NAVIGATION[$module]['icon'] ?? 'heroicon-o-cube';
    }

    public static function sortForModule(string $module): int
    {
        // Modulo fuori registro: in fondo, mai in testa per difetto.
        return self::MODULE_NAVIGATION[$module]['sort'] ?? 999;
    }

    public static function groupKeyForModule(string $module): string
    {
        return self::MODULE_NAVIGATION[$module]['group'] ?? 'system';
    }

    public static function groupLabel(string $groupKey): string
    {
        $label = __('xot::navigation_groups.'.$groupKey);

        return is_string($label) && $label !== '' ? $label : $groupKey;
    }

    public static function groupForModule(string $module): string
    {
        return self::groupLabel(self::groupKeyForModule($module));
    }

    /**
     * Icona di ripiego per una classe Filament di un modulo (Resource/Pagina
     * senza icona nelle traduzioni): quella del modulo, mai il punto
     * interrogativo (#1315 lotto A).
     */
    public static function fallbackIconForClass(string $class): string
    {
        $parts = explode('\\', $class);
        $module = ($parts[0] ?? '') === 'Modules' ? ($parts[1] ?? '') : '';

        return self::iconForModule($module);
    }

    public static function moduleName(Panel $panel): string
    {
        $name = Str::before($panel->getId(), '::');
        Assert::stringNotEmpty($name);

        return $name;
    }

    public static function module(Panel $panel): NwidartModule
    {
        $module = Module::find(self::moduleName($panel));
        Assert::isInstanceOf($module, NwidartModule::class, sprintf('Module not found for panel [%s]', $panel->getId()));

        return $module;
    }

    /**
     * @return array<string, mixed>
     */
    public static function config(Panel $panel): array
    {
        $raw = Config::array(self::moduleName($panel));
        $config = [];

        foreach ($raw as $key => $value) {
            if (is_string($key)) {
                $config[$key] = $value;
            }
        }

        return $config;
    }

    /**
     * @return array<string, mixed>
     */
    public static function moduleConfig(Panel $panel): array
    {
        $configFilePath = self::module($panel)->getPath().'/config/config.php';

        /** @var array<string, mixed> $config */
        $config = File::getRequire($configFilePath);

        return $config;
    }

    public static function navigationLabel(Panel $panel): string
    {
        // Geo e Job non dichiarano `name` nel config: il nome del modulo e'
        // l'etichetta, non un Assert che rompe il menu (#1315 lotto A).
        try {
            $name = Arr::get(self::moduleConfig($panel), 'name');
        } catch (\Throwable) {
            $name = null;
        }

        return is_string($name) && $name !== '' ? $name : self::moduleName($panel);
    }

    public static function navigationIcon(Panel $panel): string
    {
        return self::iconForModule(self::moduleName($panel));
    }

    public static function navigationSort(Panel $panel): int
    {
        return self::sortForModule(self::moduleName($panel));
    }

    public static function navigationGroup(Panel $panel): string
    {
        return self::groupForModule(self::moduleName($panel));
    }
}
