---
title: "Pagine interne dei pannelli: etichette, tabelle, badge, segreti e proprietà bloccate"
type: guide
updated: 2026-12-29
issue: laraxot/laravelpizza.com#620
---
# Pagine interne dei pannelli

Correzioni generali nate dall'audit delle pagine interne dei pannelli tecnici di LaravelPizza (story 7-14). Azioni di
riga, filtri in tendina, un solo "Nuovo" e date del tenant erano già in questo modulo (vedi
[tabelle XotBase](#filament-table-vocabulary-afa4d6f37c), `HasXotTable`, `XotServiceProvider::registerTimezone()`); qui il resto.

## Etichette della risorsa (`XotBaseResource`)

Chiavi facoltative nel file di lingua della risorsa (es. `notify::contact`):

```php
'model' => [
    'label' => 'contatto',        // getModelLabel(): «Modifica contatto», conferme di eliminazione
    'plural' => 'Contatti',       // getPluralModelLabel(): titolo dell'elenco e briciole (prima: la voce di menu)
    'create' => 'Nuovo contatto', // createActionLabel(): pulsante "Nuovo" e titolo della pagina di creazione
],
```

- `model.label` con il valore di comodo «<risorsa>.model» (scritto dal vecchio salvataggio automatico) non vale.
- `createActionLabel()` prova `model.create` e poi `actions.create.label`, e scarta i valori grezzi (`create`, `Crea`,
  `New`, `Nuovo`). `XotBaseCreateRecord::getTitle()` usa la stessa etichetta: Filament direbbe «Nuovo Pagina».

## Pagine

- `XotBaseResource::getPages()`: `Create…` ed `Edit…` per convenzione si registrano solo se la classe esiste. Una risorsa
  in sola lettura (registri) toglie quelle classi; aggiunga `canEdit(): false`, altrimenti la modifica si apre in finestra.
- `XotBaseEditRecord`: "Visualizza" se c'è la scheda, "Elimina" nel menu "⋮" (prima pulsante rosso in cima).
- `XotBaseViewRecord`: "Indietro" (grigio) e "Modifica" se la risorsa ha la pagina di modifica.

## Enum

`EnumTrait::getIcon()` restituisce `null` se l'icona non è tradotta: il segnaposto `fix:<chiave>` veniva cercato come
SVG e mandava in 500 la pagina con il badge.

<a id="domain-04-127fb904b2"></a>

## Etichette e titoli di Filament dai file lingua

Nel PHP di Filament non si scrive `->label('...')`: le etichette arrivano dai file lingua del modulo, attraverso
`LangServiceProvider` (che registra `configureUsing` su campi, colonne, filtri, entry, sezioni, tab, step e azioni) e
`AutoLabelAction`.

### Quale file e quale chiave

La chiave parte dalla classe che crea il componente (`GetTransKeyAction`):

| Classe che crea il componente | File lingua |
|---|---|
| `TicketResource` | `fixcity::ticket` |
| `TicketResource\Tables\TicketsTable` | `fixcity::tickets` |
| `TicketResource\Schemas\TicketInfolist` | `fixcity::ticket_infolist` |
| `TicketResource\Schemas\TicketForm` | `fixcity::ticket_form` |

| Componente | Chiave nel file |
|---|---|
| Campo, colonna, filtro, entry | `fields.<nome>.label` (anche `placeholder`, `helper_text`, `description`) |
| Campo di una relazione (`owner.name`) | `fields.owner.name.label` (array annidato) |
| Sezione | `sections.<titolo>.heading` |
| Tab | `tabs.<nome>.label` |
| Step | `steps.<nome>.label` |
| Azione | `actions.<nome>.label` |

### Ripiego sul file della Resource

Tabella, form e infolist di una Resource hanno ognuno un file suo, ma le traduzioni stanno di solito in quello della
Resource. `AutoLabelAction` cerca prima nel file della classe; se la chiave manca, **o ha come valore il nome stesso del
campo**, cerca la stessa chiave nel file della Resource proprietaria (`TicketResource\...` → `fixcity::ticket`).

Perche' «o ha come valore il nome»: quando una traduzione manca, in locale `AutoLabelAction` la salva con il nome del
campo come valore (`'status' => ['label' => 'status']`). Quei segnaposto sembravano traduzioni e il pannello mostrava i
nomi tecnici: il 26/12/2026 erano 253 nel solo Fixcity in italiano. Un segnaposto ora conta come mancante.

Regola pratica: le traduzioni dei campi di una Resource si scrivono **una volta**, nel file della Resource.

### Titoli della Resource e delle relazioni

| Cosa | Chiave | Senza chiave |
|---|---|---|
| Nome del modello nei titoli («Visualizza segnalazione») | `<risorsa>.model.label` (`XotBaseResource::getModelLabel()`) | nome della classe (Filament) |
| Titolo di un relation manager | `<risorsa>.relations.<relazione>.title` (`XotBaseRelationManager::getTitle()`) | nome della relazione in inglese (Filament) |
| Voce di menu | `<risorsa>.navigation.label` | — |

### Asterischi

Non si scrive l'asterisco nel testo dell'etichetta («Titolo*»): Filament lo aggiunge ai campi `->required()`, e il
select nativo di Design Comuni (`fixcity::filament.forms.components.dc-select`) lo aggiunge da se'. Nel testo compariva
anche dove nulla e' obbligatorio (riepilogo, infolist).

### Un solo «Nuovo» per elenco

`XotBaseListRecords::getHeaderActions()` mette «Nuovo» in testata alla pagina; `HasXotTable::getTableHeaderActions()`
lo aggiungeva anche sopra la tabella, e ogni elenco aveva due pulsanti identici. Ora la tabella lo aggiunge solo se la
pagina non lo ha gia' (`pageHeaderHasCreateAction()`); i relation manager e le tabelle fuori da una pagina di elenco lo
tengono.

`relations.<relazione>.model_label` e `plural_model_label` danno il nome del record al relation manager (stato vuoto
«Crea un commento per iniziare», pulsante «Nuovo commento»): `XotBaseRelationManager::table()` li imposta con
`$table->modelLabel()`, perche' `getModelLabel()` statico del RelationManager e' deprecato in Filament 5.

<a id="filament-table-vocabulary-afa4d6f37c"></a>

## Tabelle XotBase: filtri, azioni di riga, barra e stato vuoto

Regole di `HasXotTable` per tutte le tabelle XotBase (pagine elenco, `*Table` delle risorse, relation manager, widget).
Nascono dall'audit UI/UX di Roosko (P1 «filtri sempre aperti», «stesse azioni disegnate in tre modi»), ma valgono per
ogni progetto: sono i default di Filament riallineati, non scelte di Roosko.

### Filtri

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

### Azioni di riga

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

#### Posizione dichiarata dall'azione (`HasRecordActionPlacement`)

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

### Righe compatte sul telefono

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

### Barra della tabella

Il selettore lista/griglia (`TableLayoutToggleTableAction`) e' in `getTableToolbarActions()`, cioe' nella barra con
ricerca, filtri e colonne. Tra le azioni d'intestazione era quasi sempre l'unica (il «Nuovo» sta nell'intestazione della
pagina) e Filament disegnava una card vuota sopra la lista. Sotto 640 px la barra resta su una riga
(`resources/css/panel-shell.css`).

### Stato vuoto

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

<a id="navigation-badge-counts-392bc9566d"></a>

## Conteggi dei badge di navigazione: cache, non un file versionato

`XotBaseResource::getNavigationBadge()` mostra il numero di record accanto a ogni voce di menu dei pannelli. Il
numero lo dà `Actions\ModelClass\CountAction` (e `UpdateCountAction` lo può impostare), tramite
`Models\Traits\InformationSchemaTableCounters` del modello `InformationSchemaTable`.

### Prima

`InformationSchemaTable` è un modello Sushi su `config/<tenant>/database/content/information_schema_tables.json`,
cioè un file **versionato** fra i contenuti del sito. `getModelCount()` faceva `firstOrCreate` + `update`: aprire il
pannello scriveva righe nel file (con `table_schema` = percorso o nome del database della macchina, nel repository
c'erano perfino i percorsi di un altro progetto) e lasciava git sporco. In più il numero, salvato la prima volta,
non veniva più aggiornato (nessuno chiamava `UpdateCountAction`): il badge restava fermo.

### Ora (#621)

- `getModelCount()` = `Cache::remember('xot:model-count:<connessione>:<database>:<tabella>', ttl, COUNT(*))`;
  `updateModelCount()` = `Cache::put` sulla stessa chiave. `ttl` = `xra.navigation_count_ttl` (300 secondi per
  difetto, 0 riconta sempre, come nel repository condiviso): il badge è indietro al massimo di tanto e ogni render del
  menu non fa una `COUNT(*)` per voce.
- Nessuna scrittura nel file del tenant. Nei progetti `information_schema_tables.json` va tolto dal repository e messo
  nel `.gitignore` di `config/<tenant>/database/content/`: il seeder demo di `InformationSchemaTable` (regola "un
  seeder per modello") può ancora crearlo, ma non entra in git.
- API invariata (`CountAction`, `UpdateCountAction`, `InformationSchemaTable::getModelCount/updateModelCount`).

Guardia: `Modules/Xot/tests/Unit/Actions/ModelClass/CountActionsTest.php`.

<a id="auto-label-write-2ffdf3ef36"></a>

## Scritture a runtime dei file di lingua e ordine del menu

### Il problema

Navigare un pannello Filament crea componenti senza traduzione; tre punti chiedevano allora di **scrivere** la chiave
mancante nel file di lingua del modulo:

- `Modules\Lang\Actions\Filament\AutoLabelAction` (etichette di campi, colonne, azioni, sezioni);
- `Modules\Xot\Filament\Traits\TransFuncTrait::persistGeneratedTransFuncLabel()` (etichette e gruppi di navigazione);
- `Modules\Xot\Filament\Traits\NavigationLabelTrait::getNavigationSort()`, che salvava un numero **casuale** da 1 a 100.

Effetti visti nell'audit del back office di LaravelPizza (laraxot/laravelpizza.com#617): file del repository modificati a
ogni visita (21 in un solo giro), etichette grezze (`cover_image`, `logo.navigation`) dalla seconda visita in poi, menu in
ordine diverso da un'installazione all'altra.

### La regola: un solo interruttore, quello di Lang

Le scritture delle chiavi mancanti passano tutte da `Modules\Lang\Actions\SaveTransAction::execute()`, che scrive solo se
`lang.save_missing_translations` è `true` (in `laravel/config/lang.php`, da `LANG_SAVE_MISSING_TRANSLATIONS`). Spento di
default in ogni ambiente, locale compreso: è la decisione del modulo Lang (ADR 0010, che supera l'ADR 0007 «solo in
locale»), in `Modules/Lang/docs/wiki/decisions-01.md`. `SaveTransAction::persist()` resta senza interruttore: lo usa il
pannello Lang quando il traduttore preme "Salva".

Xot non ha un secondo interruttore. Una prima versione del porting da LaravelPizza ne aggiungeva uno
(`ShouldWriteMissingTranslationsAction` con la chiave `xot.auto_label.write`): con la scrittura già spenta di default in
Lang era un doppione, ed è stato lasciato fuori.

### Ordine del menu

`getNavigationSort()` legge `<chiave>.navigation.sort` **senza scrivere** (`resolveTransFuncValue()`, non `transFunc()`):
un intero diverso da zero è l'ordine, altrimenti vale 100, cioè in fondo al menu e sempre nello stesso posto. Non
`null`: Filament lo tratta come -1 e la voce salirebbe in cima. Per fissare un ordine si aggiunge la chiave nel file di
lingua (`'navigation' => ['sort' => 10]`).

### Codice rimosso

`app/Actions/Filament/AutoLabelAction.php` (e i file `.to_lang`, `.to_lang1`): copia morta, marcata WIP, della action di
Lang, senza riferimenti nel codice. La sola action attiva è `Modules\Lang\Actions\Filament\AutoLabelAction`.

### Test

- `tests/Feature/Lang/AutoLabelWriteTest.php`: nessun file scritto in locale senza interruttore, ordine del menu
  deterministico, niente `rand()` nel trait.
- Modulo Lang: `tests/Feature/SaveTransActionDefaultTest.php` (default, ambienti, interruttore, `persist()`).

<a id="env-page-secrets-08c0fb3888"></a>

## Pagina Ambiente: segreti mai inviati al browser

`Filament/Widgets/EnvWidget.php` (pagina `EnvPage`, solo super-admin) modifica alcune variabili del `.env` dal pannello, per chi non ha accesso SSH al server.

### Regola sui segreti

`google_maps_api_key`, `telegram_bot_token`, `netfun_token` e `mail_password` (costante `SECRET_FIELDS`):

- **non vengono mai precompilati**: in `mount()` il valore letto da `EnvData` viene sostituito con una stringa vuota prima di riempire il modulo, quindi non compare né nell'HTML né nello stato Livewire (`$data`) che il browser riceve e può leggere;
- il campo è di tipo password; se un valore è già impostato mostra il segnaposto `••••••••` (`$configuredSecrets` contiene solo i nomi, mai i valori);
- **vuoto = invariato**: in `submit()` i segreti vuoti vengono tolti dallo stato prima di `EnvData::update()`, che aggiorna solo le chiavi ricevute. Per cambiare un segreto si scrive il valore nuovo.

Prima di questa correzione la pagina mostrava in chiaro token e password SMTP: chiunque avesse una sessione da super-admin aperta, o un'estensione del browser, poteva leggerli dal sorgente della pagina (laraxot/laravelpizza.com#617).

Test: `Modules/Xot/tests/Feature/EnvWidgetSecretsTest.php`.

<a id="locked-property-tampering-5b9c251b76"></a>

## Proprieta' Livewire `#[Locked]` manomesse: 403, non 500

Livewire lancia `CannotUpdateLockedPropertyException` quando un update prova a cambiare una proprieta' `#[Locked]`
(es. `pageSlug` delle pagine CMS). Il client legittimo non lo fa mai: arriva solo da un payload manomesso.

- **Prima**: risposta 500 e una riga `ERROR` in `laravel.log` per ogni tentativo (decine al giorno da scanner).
- **Ora**: `XotServiceProvider::mapLockedPropertyTampering()` mappa l'eccezione su
  `AccessDeniedHttpException` (risposta **403**) e la mette in `dontReport` (nessuna riga nel log).

Sta in Xot perche' vale per ogni progetto: prima la regola era attesa in `bootstrap/app.php` di ciascun host
(e in questo progetto mancava, quindi `LockedPropertyTamperingTest` falliva).

Guardia: `Modules/Xot/tests/Feature/LockedPropertyTamperingTest.php`.

<a id="design-token-e-naming-fe2e582b36"></a>

## Design token e naming — Xot (delta Lane C wave9)

- Panel Filament 5.12.7: viteTheme Tailwind v4 con token semantici condivisi
  col tema front (surface, ink, accent, success, warning, danger, focus,
  border, demo), font locale, darkMode/defaultThemeMode espliciti.
- Senza viteTheme le utility Tailwind nelle Blade widget non compilano:
  inline style è sintomo/debito, non standard.
- Enum di dominio: `enum XEnum: string implements HasColor, HasIcon, HasLabel
  { use EnumTrait; }`, lang `<snake_x_enum>.php` values.<case>.{label,color,
  icon,description} it/en/de. Legacy senza suffisso: census + guard, rinomina
  solo con caller censiti e alias deprecato.
- Docblock lunghi → docs/wiki/<nome-semantico>.md, residuo scopo+tipi+@see.
  Pagine da creare/consolidare: xot-resource-resolution,
  xot-widget-view-convention, panels-per-tenant (da docs/ a docs/wiki/).
- Global search: scope/policy per Resource prima di accenderla ovunque.
