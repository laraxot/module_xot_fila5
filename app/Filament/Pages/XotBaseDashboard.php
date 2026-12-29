<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

use Filament\Pages\Dashboard as FilamentDashboard;
use Filament\Widgets\Widget;
use Filament\Widgets\WidgetConfiguration;
use Illuminate\Support\Facades\Lang;
use Modules\Xot\Actions\File\SvgExistsAction;
use Modules\Xot\Actions\GetTransKeyAction;
use Modules\Xot\Adapters\Filament\PanelModuleAdapter;
use Modules\Xot\Filament\Traits\GetViewByClass;
use Modules\Xot\Filament\Widgets\PanelOverviewWidget;

abstract class XotBaseDashboard extends FilamentDashboard
{
    use GetViewByClass;

    /**
     * Icona di navigazione dalle traduzioni (`{modulo}::dashboard.navigation.icon`),
     * stessa regola di Resource e Pagine (#1315 lotto icone): la foglia non
     * dichiara `$navigationIcon`. Ordine: icona lang valida, poi la proprieta'
     * legacy se una foglia la dichiara ancora, poi l'icona del modulo dal
     * registro unico. Mai il punto interrogativo, anche se dichiarato.
     */
    public static function getNavigationIcon(): \BackedEnum|string|null
    {
        if (str_starts_with(static::class, 'Modules\\')) {
            $key = app(GetTransKeyAction::class)->execute(static::class).'.navigation.icon';
            if (Lang::has($key)) {
                $icon = trans($key);
                if (is_string($icon) && ! str_contains($icon, 'question-mark')
                    && app(SvgExistsAction::class)->execute($icon)) {
                    return $icon;
                }
            }
        }

        $declared = static::$navigationIcon;
        if ($declared instanceof \BackedEnum) {
            return str_contains((string) $declared->value, 'question-mark')
                ? PanelModuleAdapter::fallbackIconForClass(static::class)
                : $declared;
        }
        if (is_string($declared) && ! str_contains($declared, 'question-mark')
            && app(SvgExistsAction::class)->execute($declared)) {
            return $declared;
        }

        return PanelModuleAdapter::fallbackIconForClass(static::class);
    }

    /**
     * Contenuto di difetto: le sezioni reali del pannello (#1315 lotto A).
     * Prima era una lista vuota e le dashboard modulo senza widget propri
     * erano pagine bianche. Chi ha widget propri li dichiara e sostituisce.
     *
     * @return array<array-key, class-string<Widget>|WidgetConfiguration>
     */
    public function getWidgets(): array
    {
        return [
            PanelOverviewWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
