<?php

declare(strict_types=1);

namespace Modules\Xot\Actions;

use Filament\Support\Colors\Color;
use Modules\Xot\Enums\PaDesignColorEnum;
use Spatie\QueueableAction\QueueableAction;

/**
 * Colori del design system PA (verde istituzionale, blu istituzionale) e
 * palette Filament corrispondente.
 *
 * @example
 * $palette = app(PaDesignColorsAction::class)->execute();
 * $filamentColors = app(PaDesignColorsAction::class)->filamentPalette();
 */
final class PaDesignColorsAction
{
    use QueueableAction;

    public const string PRIMARY_HEX = PaDesignColorEnum::Primary->value;

    public const string INSTITUTIONAL_BLUE_HEX = PaDesignColorEnum::InstitutionalBlue->value;

    /**
     * @return array{primary: string, institutional_blue: string, danger: string, gray: string, info: string, success: string, warning: string}
     */
    public function execute(): array
    {
        return [
            'primary' => PaDesignColorEnum::Primary->value,
            'institutional_blue' => PaDesignColorEnum::InstitutionalBlue->value,
            'danger' => 'red',
            'gray' => 'zinc',
            'info' => 'blue',
            'success' => 'green',
            'warning' => 'orange',
        ];
    }

    /**
     * Colori Filament per il panel UI.
     *
     * `Color::hex()` tiene solo la tinta e ricalcola luminosita' e saturazione: #007A52 diventava rgb(0,157,95),
     * sotto 4,5:1 col testo bianco, e Filament ripiegava su un verde menta con testo scuro. `generateV3Palette()`
     * tiene l'hex del marchio alla tonalita' 500 e i pulsanti primari lo usano davvero.
     *
     * @return array<string, array<int, string>>
     */
    public function filamentPalette(): array
    {
        return [
            'danger' => Color::Red,
            'gray' => Color::Zinc,
            'info' => Color::generateV3Palette(self::INSTITUTIONAL_BLUE_HEX),
            'primary' => Color::generateV3Palette(self::PRIMARY_HEX),
            'success' => Color::Green,
            'warning' => Color::Orange,
        ];
    }
}
