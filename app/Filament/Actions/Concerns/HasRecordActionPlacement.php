<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Actions\Concerns;

use Modules\Xot\Enums\RecordActionPlacementEnum;
use Modules\Xot\Filament\Traits\HasXotTable;

/**
 * Un'azione dichiara da se' dove sta nella riga di una tabella XotBase: icona primaria o voce del menu "⋮".
 *
 * La classe dell'azione fissa il default (es. una revoca va sempre nel menu); la tabella lo cambia sull'istanza
 * quando l'azione e' quella di tutti i giorni di quella lista:
 *
 * ```php
 * 'print_label' => PrintLabelTableAction::make()->primaryRecordAction(),
 * ```
 *
 * Fuori dalle tabelle (azioni d'intestazione di una pagina) la posizione non conta.
 *
 * @see HasXotTable::normalizeTableRecordActions()
 * @see Modules/Xot/docs/back-office-internal-pages.md
 */
trait HasRecordActionPlacement
{
    protected ?RecordActionPlacementEnum $recordActionPlacement = null;

    public function recordActionPlacement(?RecordActionPlacementEnum $placement): static
    {
        $this->recordActionPlacement = $placement;

        return $this;
    }

    public function primaryRecordAction(): static
    {
        return $this->recordActionPlacement(RecordActionPlacementEnum::PRIMARY);
    }

    public function inRecordActionsMenu(): static
    {
        return $this->recordActionPlacement(RecordActionPlacementEnum::MENU);
    }

    public function getRecordActionPlacement(): ?RecordActionPlacementEnum
    {
        return $this->recordActionPlacement;
    }
}
