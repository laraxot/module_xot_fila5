---
title: "Pannelli Filament per tenant: hub /admin, pannelli disattivati, componenti nascosti, marchio, badge"
type: reference
module: Xot
updated: 2026-12-29
qmd: "XotPanel hiddenComponents disabled_panels hidden_panel_components MainDashboard GetAccessibleModulePanelsAction canOpenModulePanel super-admin module.name module.panels sidebar titolo panel_logo favicon badge groupSecondaryRecordActions"
related:
  - ./README.md
  - ./back-office-internal-pages.md
issues:
  - "https://github.com/laraxot/laravelpizza.com/issues/617"
---
# Pannelli Filament per tenant

I moduli sono repository condivisi: ogni modulo porta il suo pannello (`{modulo}::admin`), con pagine di prova e
integrazioni pensate per altri progetti. Un sito decide **dalla config del tenant** cosa esporre, senza cancellare codice
condiviso. Le chiavi sono in `config/local/<tenant>/xra.php` (lette da `XotData`); senza chiavi il comportamento è quello
di prima. Nato dall'audit del back office di LaravelPizza (laraxot/laravelpizza.com#617).

## Chiavi del tenant

| Chiave | Default | Effetto |
|---|---|---|
| `disabled_panels` | `[]` | Id dei pannelli da non registrare (`rating::admin`). Il modulo resta installato: niente rotte, voce di menu, scheda nell'hub o link. |
| `hidden_panel_components` | `[]` | `id pannello => [pattern]`: pagine, resource e widget da togliere. Pattern `Str::is()` sul nome corto (`*Map*`) o completo della classe. Una pagina nascosta risponde 404. |

SPA, avviso di modifiche non salvate e campanella delle notifiche **non** stanno qui: sono `xra.filament.*` e
`xra.disable_database_notifications` (`FilamentFeaturesData`, [funzioni dei pannelli](#filament-panel-features-34d5f09e96)).

Esempio:

```php
'disabled_panels' => ['ai::admin', 'rating::admin', 'seo::admin', 'tenant::admin', 'ui::admin'],
'hidden_panel_components' => [
    'geo::admin' => ['*Map*', 'LatLng*'],
    'notify::admin' => ['Test', 'Send*'],
],
```

## Come funziona

- `XotBasePanelProvider::register()` salta la registrazione se `getPanelId()` è in `disabled_panels`. L'id si calcola
  senza costruire il pannello (`$panelId` o `{modulo}::admin`).
- I pannelli dei moduli sono istanze di `Modules\Xot\Filament\Panels\XotPanel` (sottoclasse di `Filament\Panel`).
  `hiddenComponents()` memorizza i pattern; il filtro si applica in `register()`, dopo la discovery e dopo la cache dei
  componenti, prima che Filament crei rotte e navigazione.
- Le voci di menu dei pannelli di modulo (`GetModulesNavigationItems`) compaiono solo se il pannello è registrato: un
  pannello disattivato non lascia un link che porta a un 404.

## Hub di `/admin` e super-admin

L'hub è `MainDashboard` con `GetAccessibleModulePanelsAction` (descritto in [hub del pannello principale](#domain-04-127fb904b2),
sezione «Hub del pannello principale»): nessun pannello → home pubblica o spiegazione; uno → dritti lì; due o più → una
scheda per pannello. Testi dal modulo: `lang/<locale>/module.php`, chiavi `name` e `description` (`GetModuleLabelAction`);
icona e ordine da `config/config.php` del modulo (`icon`, `navigation_sort`).

Chi vede un pannello di modulo, nel menu e nell'hub, lo decide una regola sola,
`GetModulesNavigationItems::canOpenModulePanel()`: il ruolo `<modulo>::admin` **oppure `super-admin`**. Prima il
super-admin, che non ha ruoli di modulo ma entra in ogni pannello, non vedeva schede e finiva sulla home pubblica.

## Titolo della sidebar

`CoolModulesServiceProvider::sidebarTitle()`: `<modulo>::module.name` per il pannello `admin` (es. "Area organizzatori"),
`<modulo>::module.panels.<tipo>` per gli altri; senza traduzione "Modulo · Tipo" come prima. È la stessa traduzione
dell'hub e del sottotitolo del login: un solo posto per il nome del lavoro. Il link "Pannello principale" in fondo alla
sidebar compare solo a chi vede più di un pannello di modulo ed è reso come le altre voci della sidebar. Gli hook della
sidebar si registrano per istanza di pannello, non per id (con un'applicazione ricreata, come nei test, i pannelli nuovi
restavano senza titolo).

## Marchio dei pannelli (`config/local/<tenant>/metatag.php`)

- `panel_logo`, `panel_logo_dark`, `panel_logo_height`: logo dei pannelli se diverso da quello del sito (vuoti = come
  prima, `logo_header` e `logo_header_dark`). `ApplyMetatagToPanelAction` li passa a `brandLogo()` e
  `darkModeBrandLogo()`.
- `MetatagData::getFavicon()` restituisce sempre un URL assoluto: con un valore relativo il browser cercava la favicon
  sotto la pagina corrente (404 su ogni pagina interna dei pannelli).

## Badge, azioni di riga ed export

- `XotBaseResource::getNavigationBadge()`: il conteggio solo se c'è almeno un record (un "0" non segnala niente);
  `getNavigationBadgeColor()` grigio di default (il primario, rosso in molti marchi, sembrava un errore). Una resource
  che deve segnalare qualcosa da fare lo sovrascrive.
- `HasXotTable::groupSecondaryRecordActions($actions, ['edit'])`: per le tabelle con molte azioni di dominio; vedi
  [vocabolario delle tabelle](./back-office-internal-pages.md#filament-table-vocabulary-afa4d6f37c).
- `ExportXlsAction`: grigia, perché il colore primario spetta all'azione principale ("Nuovo").

## Test

- `tests/Feature/Panel/XotPanelHiddenComponentsTest.php`: pattern, filtro, nessun pannello disattivato di default.
- `tests/Feature/Filament/MainPanelHubTest.php`: hub, ruoli, super-admin.

<a id="domain-04-127fb904b2"></a>

## Hub del pannello principale `/admin`

`Filament/Pages/MainDashboard` è la home del pannello principale (`XotBaseMainPanelProvider`). Mostra **una scheda per ogni
pannello di modulo che l'utente può aprire**, con il nome del lavoro e una riga di descrizione, e un pulsante «Apri».

| Pannelli accessibili | Cosa succede |
|---|---|
| nessuno | home pubblica `/{lingua}` se il progetto la espone, altrimenti la dashboard con la spiegazione `sections.no_modules` |
| uno | si va diretti al pannello |
| due o più | l'hub con le schede |

Titolo, voce di menu e sottotitolo sono tradotti (`xot::main_dashboard.title`, `.navigation.label`, `.subheading`); il gruppo del
menu laterale con i pannelli è `xot::main_dashboard.navigation.modules_group` («Aree di lavoro»). Le voci del menu usano gli
stessi nomi delle schede.

### Quali pannelli

`Actions/Filament/GetAccessibleModulePanelsAction`: i moduli del tenant (`GetModulesNavigationItems::getCachedModuleConfigs()`,
ordinati per `navigation_sort`) con un pannello `<modulo>::admin` registrato, per cui l'utente ha il ruolo `<modulo>::admin`
(la stessa regola della voce di menu) e `canAccessPanel()` dice di sì (utente attivo, non cancellato). Restituisce
`Datas/ModulePanelData`. La usano l'hub, il redirect di `mount()` e `Widgets/ModulesOverviewWidget` (che prima aveva descrizioni
scritte nel codice e moduli finti di ripiego).

Il super-admin vede ogni pannello di modulo anche senza ruoli `<modulo>::admin` (dal 2026-12-27, regola unica
`GetModulesNavigationItems::canOpenModulePanel()` per menu e hub): prima finiva sulla home pubblica senza un punto
d'ingresso. I pannelli disattivati con `xra.disabled_panels` non sono registrati e non compaiono. Dettagli:
[pannelli per tenant](panels-per-tenant.md).

### Convenzione delle traduzioni del modulo

Ogni modulo che compare nell'hub traduce sé stesso in `lang/{lingua}/module.php`:

```php
return [
    'name' => 'Magazzino',                                              // il nome del lavoro, non quello tecnico
    'description' => 'Aree, posizioni, unità di stoccaggio, movimenti e mappa.', // una riga: cosa ci si fa
    'panels' => [                                                       // facoltativo: nome dell'area sul login
        'admin' => 'Personale dell\'impianto',
        'customer' => 'Area clienti',
    ],
];
```

`Actions/Module/GetModuleLabelAction`:
- `execute($module)` / `execute($module, GetModuleLabelAction::DESCRIPTION)`: traduzione, altrimenti `name`/`description` di
  `config/config.php` del modulo, altrimenti il nome tecnico (o stringa vuota per la descrizione). I progetti senza `module.php`
  vedono quindi quello che vedevano prima;
- `translation($module, $key)`: solo la traduzione, o `null`.

### Login: in quale area si entra

`Pages/Auth/XotBaseLogin::getSubheading()` mostra sotto «Accedi» `<modulo>::module.panels.<tipo>` del pannello corrente
(`roosko::customer` => «Area clienti»), altrimenti `<modulo>::module.name`. Senza traduzioni nessun sottotitolo, come prima;
durante il codice MFA e con la registrazione attiva resta il sottotitolo di Filament.

### Conteggi

Le schede non mostrano conteggi: non esiste un contratto comune che dia «il numero che conta» di un modulo senza logica di
dominio in Xot. I badge di navigazione restano dentro ogni pannello.

### Test

- `tests/Feature/Filament/MainPanelHubTest.php`: traduzione e ripieghi, solo i pannelli con il ruolo, schede nell'hub, redirect
  con un solo pannello, etichetta del menu in it/en.
- `tests/Feature/Filament/MainDashboardWithoutModulesTest.php`: senza pannelli, spiegazione o home pubblica.
- `tests/Feature/Filament/PanelLoginAreaSubheadingTest.php`: sottotitolo del login.

<a id="filament-panel-features-34d5f09e96"></a>

## Funzioni dei pannelli come impostazioni del progetto

`XotBasePanelProvider::applyFeatures()` accende in **tutti** i pannelli del progetto le funzioni di Filament scelte nel
file del tenant `config/{tenant}/xra.php`. Ogni default e' il comportamento di prima: un progetto che non scrive nulla
non cambia.

### Perché nel file del tenant e non nei provider dei moduli

I moduli di dominio servono piu' progetti: se ogni `AdminPanelProvider` accendesse SPA o notifiche, la scelta di un
progetto finirebbe negli altri. Nel file del tenant la decide il progetto, una volta, per tutti i suoi pannelli (anche
quelli dei moduli condivisi: User, Notify, Cms...). Un pannello cambia una scelta solo per motivi tecnici suoi,
sovrascrivendo l'hook (`hasDatabaseNotifications()`, `getSpaUrlExceptions()`).

### Chiavi

```php
// config/{tenant}/xra.php
'disable_database_notifications' => false, // campanella in ogni pannello (default true = spenta)
'filament' => [
    'database_notifications_polling' => '30s', // default '60s'; null = niente polling
    'unsaved_changes_alerts' => true,          // default false
    'spa' => true,                             // default false
    'spa_url_exceptions' => [],                // URL (con *) sempre a pagina intera, oltre a quelli dei pannelli
    'global_search' => false,                  // default false; i pannelli con $globalSearch = true la hanno comunque
    'global_search_key_bindings' => ['mod+k'], // valgono solo con la ricerca globale accesa
    'global_search_panels' => [],              // id dei pannelli che si cercano insieme (vedi sotto); vuoto = solo il pannello aperto
    'table_filters_layout' => 'dropdown',      // vedi back-office-internal-pages.md
],
```

### Note per funzione

- **Notifiche nel database:** tabella `notifications` della migrazione di Notify (connessione `user`). Fino al
  2026-12-26 la campanella la montava solo il pannello Notify con un render hook globale e un trigger copiato da
  Filament; ora ogni pannello la dichiara con `->databaseNotifications()` e quel hook e' stato tolto (altrimenti le
  campanelle sarebbero state due).
- **SPA:** le pagine che caricano script propri nel `<head>` o aspettano `load`/`alpine:init` vanno escluse:
  `wire:navigate` non rifa' quegli eventi. Esempio: la pagina operatore di Roosko (scanner e service worker),
  esclusa da `Roosko\Providers\Filament\AdminPanelProvider::getSpaUrlExceptions()`.
- **Ricerca globale:** vedi la sezione sotto.

### Ricerca globale

Filament mostra il campo solo nei pannelli con almeno una risorsa ricercabile (`canGloballySearch()`: attributi
ricercabili e `viewAny` concesso dalla policy), e un risultato solo se l'utente può aprirlo (`view` o `update`).

#### Cosa dichiara una risorsa

- **Titolo:** `$recordTitleAttribute` (un codice, un numero, un nome), oppure `getGlobalSearchResultTitle()` quando il
  record non ha una colonna sua che lo nomini (un lotto si chiama col codice della sua unità).
- **Dove cercare:** `getGloballySearchableAttributes()` su colonne vere e corte: codici, numeri, targhe, ragioni
  sociali. Niente note o descrizioni libere: troverebbero di tutto.
- **Dettagli:** `getGlobalSearchResultDetails()` con 1-3 valori, scritti con
  `XotBaseResource::globalSearchDetails(['campo' => $valore])`: l'etichetta viene da `fields.<campo>.label` della
  risorsa (la stessa della colonna), i valori vuoti si saltano, gli enum mostrano la loro etichetta.
- **Niente N+1:** le relazioni dei dettagli si caricano in `getGlobalSearchEloquentQuery()` con `->with([...])`.

**Relazioni fra moduli:** un attributo `relazione.colonna` diventa una subquery `exists (...)`. Va bene dentro lo
stesso modulo; fra moduli diversi no, perché i moduli possono stare su database separati. Lì si cerca il record
nella risorsa del suo modulo (il numero del FIR nei formulari, non nei conferimenti). Caricare la relazione per i
dettagli invece va bene: l'eager loading fa una query a parte.

#### Pannelli di modulo cercati insieme

Con un pannello per modulo, la ricerca di Filament guarda solo nel pannello aperto: dal pannello dei conferimenti non
si trova un formulario. Un progetto i cui pannelli sono un solo prodotto li elenca:

```php
'filament' => [
    'global_search' => true,
    'global_search_panels' => ['roosko::admin', 'waste::admin', 'warehouse::admin'],
],
```

Da uno di quei pannelli `PanelsGlobalSearchProvider` cerca nel pannello aperto e poi negli altri della lista che
l'utente può aprire (`GetAccessibleModulePanelsAction`: ruolo del pannello, pannello attivo, `canAccessPanel()`).
Ogni pannello si cerca con il provider di Filament a pannello corrente impostato: valgono le stesse policy e gli URL
puntano al pannello giusto. Le categorie degli altri pannelli portano il nome del pannello
(`xot::global_search.category_in_panel`: «Formulari (FIR) · Rifiuti e registri»), perché il link porta in un'altra
area. Da un pannello fuori lista (area clienti, pannelli di sistema) resta la ricerca di Filament, solo lì.

Costo: una query per risorsa ricercabile, piu' una per relazione caricata, indipendente dal numero di risultati.

#### Aspetto

`panel-shell.css` toglie il `capitalize` di Filament alle categorie (i nomi sono gia' scritti come vanno mostrati) e
nasconde la scorciatoia `CTRL+K` sotto 640 px, dove toglieva al campo lo spazio per il testo.

#### Test

`Modules\Xot\Tests\Support\GlobalSearchProbe::search($resource, $panelId, $termine, $abilita)` restituisce i risultati
di una risorsa come li vede un utente con le sole abilità indicate (via `Gate::before`). Esempi:
`Modules/Waste/tests/Feature/WasteGlobalSearchTest.php`, `Modules/Roosko/tests/Feature/GlobalSearchTest.php`
(anche i pannelli cercati insieme).

### Marchio sul telefono

Filament nasconde logo e nome del pannello sotto 1024 px: la barra mostrava solo menu e avatar. `panel-shell.css`
(registrato da `Xot\Providers\Filament\AdminPanelProvider` come gli altri CSS globali) li rende visibili in ogni
pannello e tiene su una riga la barra delle tabelle sotto 640 px.
