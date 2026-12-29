<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Traits;

use Modules\Xot\Actions\File\SvgExistsAction;
use Modules\Xot\Adapters\Filament\PanelModuleAdapter;

trait NavigationLabelTrait
{
    use TransFuncTrait;

    // public function getModelLabel(): string
    // {
    //     return static::transFunc(__FUNCTION__);
    // }
    // Rimosso per compatibilità Filament v4 - il metodo è già definito nella classe Resource

    public static function getPluralModelLabel(): string
    {
        return static::getNavigationLabel();

        // return static::transFunc(__FUNCTION__);
    }

    public static function getNavigationLabel(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return static::transFunc(__FUNCTION__);
    }

    public static function getPluralLabel(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    public static function getLabel(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    public function getTitle(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    /**
     * Ordine della voce nel menu: il valore tradotto `<chiave>.navigation.sort` se e' un intero diverso da zero,
     * altrimenti `null` (Filament ordina allora per gruppo e per ordine di registrazione, sempre uguale).
     *
     * Prima, senza traduzione, si salvava nel file di lingua un numero casuale da 1 a 100: il menu cambiava ordine da
     * un'installazione all'altra e ogni visita al pannello scriveva file nel repository.
     *
     * @see Modules/Xot/docs/auto-label-write.md
     */
    public static function getNavigationSort(): ?int
    {
        $res = static::transFunc(__FUNCTION__);

        $value = intval($res);

        if ($value === 0) {
            $key = static::getKeyTransFunc(__FUNCTION__);
            // In fondo al menu, sempre: un numero casuale cambiava l'ordine a ogni richiesta (#1314).
            $value = 100;
            app(SaveTransAction::class)->execute($key, $value);
        }

        return $value === 0 ? null : $value;
    }

    public static function getNavigationIcon(): \BackedEnum|string|null
    {
        // Senza icona nelle traduzioni: quella del modulo, mai `?` (#1315 lotto A).
        $default = PanelModuleAdapter::fallbackIconForClass(static::class);

        $icon = static::transFunc(__FUNCTION__);

        // Mai il punto interrogativo, anche se una traduzione lo dichiara
        // esplicitamente: e' il segnaposto "icona mancante", non un'icona
        // della voce (#1315 lotto icone). Senza icona valida nelle lang
        // resta quella del modulo.
        if (! str_contains($icon, 'question-mark') && app(SvgExistsAction::class)->execute($icon)) {
            return $icon;
        }

        return $default;
    }

    /*
     *
     * public function getHeading(): string|Htmlable
     * {
     * return 'AAAAAAAAAA';
     * }
     *
     *
     *
     * public static function getBreadcrumb(): string {
     * return JobsWaitingPlugin::make()->getBreadcrumb();
     * }
     *
     * public static function shouldRegisterNavigation(): bool {
     * return JobsWaitingPlugin::make()->shouldRegisterNavigation();
     * }
     *
     * public static function getNavigationIcon(): string {
     * return JobsWaitingPlugin::make()->getNavigationIcon();
     * }
     *
     */
}

/*
 * public static function transPath(string $key): string
 * {
 * $moduleNameLow = Str::lower(static::getModuleName());
 * // $modelClass = static::$model ?? static::getModel();
 * $modelClass = static::getModel();
 * Assert::notNull($modelClass,'['.__LINE__.']['.class_basename($this).']');
 * $modelNameSlug = Str::kebab(class_basename($modelClass));
 *
 * return $moduleNameLow.'::'.$modelNameSlug.'.'.$key;
 * }
 *
 * public static function trans(string $key): string
 * {
 * $res = __(static::transPath($key));
 * if (\is_array($res)) {
 * throw new \Exception('fix lang ['.$key.']');
 * }
 *
 * return $res;
 * }
 */
