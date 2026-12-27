---
title: "Tabelle XotBase: filtri, azioni di riga, barra e stato vuoto"
type: reference
module: Xot
created: 2026-12-26
updated: 2026-12-27
qmd: "HasXotTable primaryRecordAction inRecordActionsMenu RecordActionPlacementEnum getTableMobileColumns riga compatta telefono filtri dropdown reimposta grigio azioni di riga ActionGroup icona primaria tooltip selettore lista griglia toolbar stato vuoto empty state traduzioni"
related:
  - ../../app/Filament/Traits/HasXotTable.php
  - ../../app/Datas/FilamentFeaturesData.php
  - ../../tests/Unit/Filament/XotTableVocabularyTest.php
  - ../../tests/Unit/Filament/XotTableRecordActionPlacementTest.php
  - ../../app/Filament/Actions/Concerns/HasRecordActionPlacement.php
  - ./filament-panel-features.md
issues:
  - "https://github.com/laraxot/base_roosko_fila5/issues/35"
---

# Tabelle XotBase: filtri, azioni di riga, barra e stato vuoto

Regole di `HasXotTable` per tutte le tabelle XotBase (pagine elenco, `*Table` delle risorse, relation manager, widget).
Nascono dall'audit UI/UX di Roosko (P1 «filtri sempre aperti», «stesse azioni disegnate in tre modi»), ma valgono per
ogni progetto: sono i default di Filament riallineati, non scelte di Roosko.

## Filtri

- **Disposizione:** menu a tendina nativo di Filament (`FiltersLayout::Dropdown`): imbuto accanto a ricerca e colonne,
  con il numero dei filtri attivi; i filtri applicati restano visibili come etichette sopra la tabella. Prima i filtri
  stavano sempre aperti sopra ogni lista e sul telefono riempivano la prima schermata.
- **Perché non `AboveContentCollapsible`:** chiuso, Filament lascia una riga intera con il solo imbuto sopra la barra
  (un'altra fascia quasi vuota); aperto spinge giù la lista. Il dropdown non costa righe, sul telefono si apre a tutta
  larghezza sopra la lista e si chiude con «Applica filtri».
- **Colonne del form:** nel dropdown al massimo 3 (Filament sceglie la larghezza dal numero di colonne: 2 = 2XL,
  3 = 4XL, oltre ricade sulla piu' stretta). Sopra la tabella resta «filtri + 1», massimo 6.
- **Un progetto** sceglie un'altra disposizione in `xra.php`: `'filament' => ['table_filters_layout' => 'above_content']`
  (valori di `FiltersLayout`). **Una tabella** sovrascrive `getTableFiltersLayout()`.
- **`deferFilters`:** invariato (`shouldDeferTableFilters()`, default `true`): «Applica filtri» nel piede del menu,
  «Reimposta» nell'intestazione.
- **«Reimposta» non distruttivo:** Filament lo disegna come link `danger`. Il pulsante rosso pieno visto nell'audit
  veniva dal `configureUsing` di Lang che forzava `->button()` su ogni azione (vedi Lang
  `docs/contracts/auto-label-action.md`, INV-7); tolto quello resta il link, e qui diventa grigio
  (`filtersResetAction()`). Il badge del trigger e' grigio a riposo e primario solo con filtri attivi.

## Azioni di riga

`normalizeTableRecordActions()` applica un solo vocabolario a quello che restituisce `getTableActions()`, anche quando
una tabella lo ridefinisce con `EditAction::make()` / `DeleteAction::make()`:

| Azione | Come appare |
|---|---|
| primaria: la prima `ViewAction`, altrimenti la prima `EditAction` | icona con tooltip (`iconButton()`) |
| altre CRUD: modifica, elimina, elimina definitivamente, ripristina, duplica, scollega, dissocia | voci del menu "⋮" (`ActionGroup` grigio, icona a tre punti, etichetta e tooltip `xot::actions.more`) |
| azioni di dominio che dichiarano `inRecordActionsMenu()` | voci del menu "⋮", in una sezione sopra modifica/elimina |
| azione di dominio che dichiara `primaryRecordAction()` | l'icona primaria al posto di «vedi»/«modifica», sulle righe dove e' visibile |
| altre azioni di dominio (`Action::make()`, `*TableAction` senza posizione) | come le scrive la tabella, tra l'icona e il menu |

- L'eliminazione non e' mai un pulsante rosso pieno su ogni riga; la conferma resta quella di `DeleteAction`.
- L'eliminazione di gruppo resta tra le azioni di massa (`getTableBulkActions()`).
- Azioni allineate a sinistra (`getTableRecordActionsAlignment()`): l'icona primaria non si sposta nelle righe senza menu.
- **Opt-out:** `shouldNormalizeTableRecordActions(): bool` → `false` per una tabella che disegna da se' le azioni.
- **Tabelle con molte azioni di dominio:** `getTableActions()` restituisce
  `static::groupSecondaryRecordActions([...], primary: ['edit'])`. Restano in vista solo le azioni `primary` (matita
  grigia) e tutte le altre, di dominio comprese, vanno nello stesso menu "⋮" (`recordActionsMenu()`, unico per i due
  percorsi). La normalizzazione gira dopo e non cambia il menu: rende la matita un'icona con tooltip. Esempi: tabella
  utenti del modulo User (vedi, verifica email, password, disattiva nel menu), lista eventi del modulo Meetup. Prima
  la tabella utenti aveva cinque icone per riga.

### Posizione dichiarata dall'azione (`HasRecordActionPlacement`)

Ogni `XotBaseAction` ha `primaryRecordAction()`, `inRecordActionsMenu()` e `recordActionPlacement(?RecordActionPlacementEnum)`
(enum puro `PRIMARY` / `MENU`; `null` = come la scrive la tabella). Fuori dalle tabelle (azioni d'intestazione) non conta.

- **La classe fissa il default:** un'azione irreversibile o distruttiva (revoca, togli, rettifica, firma) chiama
  `inRecordActionsMenu()` nel suo `setUp()` e porta un modale di conferma con una descrizione tradotta delle
  conseguenze. Nessuna tabella deve ricordarselo.
- **La tabella sceglie l'azione di tutti i giorni:** `PrintLabelTableAction::make()->primaryRecordAction()`. Al massimo
  un'icona primaria per riga: dove l'azione di dominio e' visibile prende il posto di «vedi»/«modifica», che passa nel
  menu; dove e' nascosta (es. «Riprova» esiste solo sulle trasmissioni fallite) resta l'icona di «vedi» e il menu non la
  ripete. La visibilita' si valuta per riga su una copia dell'azione (`getClone()->record($record)`), come fa Filament.
- Si compone con `groupSecondaryRecordActions()` (stesso menu "⋮"); quella sceglie per chiave dalla tabella, questa
  lascia la scelta all'azione.
- Esempi Roosko: «Revoca» degli identificatori (Labeling), «Togli dall'uscita» (Roosko), «Rettifica» del registro
  (Waste), «Verifica esito» e «Firma FIR» (Rentri) nel menu; «Riprova» primaria sull'elenco delle trasmissioni.

Test: `tests/Unit/Filament/XotTableRecordActionPlacementTest.php`.

## Righe compatte sul telefono

`stackedOnMobile()` resta per tutte le tabelle: sotto 640 px ogni riga e' una scheda con etichetta e valore per cella.
Per le liste usate di piu' in mobilita' la tabella dichiara le colonne che restano sul telefono:

```php
/** @return list<string> */
protected function getTableMobileColumns(): array
{
    return ['code', 'status', 'accepted_kg'];
}
```

- Le altre colonne ricevono `visibleFrom('sm')` (Filament): da 640 px in su la tabella e' identica, ordine compreso.
  Una colonna con un suo `visibleFrom()`/`hiddenFrom()` resta com'e'. Solo nella vista elenco, non nella griglia.
- La tabella prende la classe `fi-ta-compact-on-mobile` e `resources/css/panel-shell.css` disegna la riga compatta:
  prima riga il titolo (la prima colonna rimasta che non e' un badge) con i badge accanto e le azioni a destra; seconda
  riga gli altri campi rimasti, con l'etichetta davanti al valore. Il resto si legge nella pagina di dettaglio.
- Default `[]`: nessun cambiamento per le tabelle che non dichiarano nulla.
- Il CSS esclude le celle `*:fi-visible`: il foglio non e' in un layer e vincerebbe sul `display: none` di Filament.
  `public/css/panel-shell.css` e' la copia servita di `resources/css/panel-shell.css`: vanno aggiornate insieme.

## Barra della tabella

Il selettore lista/griglia (`TableLayoutToggleTableAction`) e' in `getTableToolbarActions()`, cioe' nella barra con
ricerca, filtri e colonne. Tra le azioni d'intestazione era quasi sempre l'unica (il «Nuovo» sta nell'intestazione della
pagina) e Filament disegnava una card vuota sopra la lista. Sotto 640 px la barra resta su una riga
(`resources/css/panel-shell.css`).

## Stato vuoto

| Situazione | Titolo | Descrizione | Azione |
|---|---|---|---|
| lista vuota | `<tabella>.table.empty_state.heading`, altrimenti `xot::table.empty_state.heading` («Nessun elemento in «Etichetta»») | `<tabella>.table.empty_state.description`, altrimenti `xot::table.empty_state.description` | «Nuovo …» della risorsa (`XotBaseResource::createActionLabel()`), se c'e' la pagina `create` e `canCreate()` |
| ricerca o filtri attivi | `xot::table.empty_state.filtered.heading` | `xot::table.empty_state.filtered.description` | «Azzera filtri e ricerca» |

La spiegazione di dominio si scrive solo nel file di lingua della tabella, senza codice. Esempio (Waste, `lang/it/fir.php`):

```php
'table' => [
    'empty_state' => [
        'heading' => 'Nessun formulario registrato',
        'description' => 'Ogni trasporto di rifiuti viaggia con un formulario: registralo qui prima di accettare il carico in arrivo o di spedirlo.',
    ],
],
```

Hook per i casi che servono codice: `getTableEmptyStateHeading()`, `getTableEmptyStateDescription()`,
`getTableEmptyStateIcon()`, `getTableEmptyStateActions()`.
