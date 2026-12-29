<?php

declare(strict_types=1);

namespace Modules\Xot\Enums;

/**
 * Dove va un'azione di riga nelle tabelle XotBase (HasXotTable::normalizeTableRecordActions()).
 *
 * Un'azione senza posizione dichiarata resta dove la scrive la tabella, tra l'icona primaria e il menu "⋮".
 * Enum puro, senza valori ne' etichette: e' una scelta di codice, non si salva e non si mostra a nessuno.
 *
 * @see Modules/Xot/docs/wiki/filament-table-vocabulary.md
 */
enum RecordActionPlacementEnum
{
    /** L'azione di tutti i giorni di quella lista: icona con tooltip al posto di «vedi»/«modifica», sulle righe dove e' visibile. */
    case PRIMARY;

    /** Voce del menu "⋮": azioni occasionali, irreversibili o distruttive (sempre con conferma). */
    case MENU;
}
