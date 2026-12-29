---
title: "Funzioni dei pannelli come impostazioni del progetto"
type: reference
module: Xot
created: 2026-12-26
updated: 2026-12-27
qmd: "XotBasePanelProvider FilamentFeaturesData xra filament notifiche database campanella polling unsaved changes alerts spa url exceptions ricerca globale scorciatoia mod+k global_search_panels PanelsGlobalSearchProvider globalSearchDetails GlobalSearchProbe marchio telefono"
related:
  - ../../app/Providers/Filament/XotBasePanelProvider.php
  - ../../app/Datas/FilamentFeaturesData.php
  - ../../tests/Unit/Filament/PanelFeaturesTest.php
  - ../../app/Filament/GlobalSearch/PanelsGlobalSearchProvider.php
  - ../../tests/Support/GlobalSearchProbe.php
  - ./filament-table-vocabulary.md
issues:
  - "https://github.com/laraxot/base_roosko_fila5/issues/35"
---

# Funzioni dei pannelli come impostazioni del progetto

`XotBasePanelProvider::applyFeatures()` accende in **tutti** i pannelli del progetto le funzioni di Filament scelte nel
file del tenant `config/{tenant}/xra.php`. Ogni default e' il comportamento di prima: un progetto che non scrive nulla
non cambia.

## Perché nel file del tenant e non nei provider dei moduli

I moduli di dominio servono piu' progetti: se ogni `AdminPanelProvider` accendesse SPA o notifiche, la scelta di un
progetto finirebbe negli altri. Nel file del tenant la decide il progetto, una volta, per tutti i suoi pannelli (anche
quelli dei moduli condivisi: User, Notify, Cms...). Un pannello cambia una scelta solo per motivi tecnici suoi,
sovrascrivendo l'hook (`hasDatabaseNotifications()`, `getSpaUrlExceptions()`).

## Chiavi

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
    'table_filters_layout' => 'dropdown',      // vedi filament-table-vocabulary.md
],
```

## Note per funzione

- **Notifiche nel database:** tabella `notifications` della migrazione di Notify (connessione `user`). Fino al
  2026-12-26 la campanella la montava solo il pannello Notify con un render hook globale e un trigger copiato da
  Filament; ora ogni pannello la dichiara con `->databaseNotifications()` e quel hook e' stato tolto (altrimenti le
  campanelle sarebbero state due).
- **SPA:** le pagine che caricano script propri nel `<head>` o aspettano `load`/`alpine:init` vanno escluse:
  `wire:navigate` non rifa' quegli eventi. Esempio: la pagina operatore di Roosko (scanner e service worker),
  esclusa da `Roosko\Providers\Filament\AdminPanelProvider::getSpaUrlExceptions()`.
- **Ricerca globale:** vedi la sezione sotto.

## Ricerca globale

Filament mostra il campo solo nei pannelli con almeno una risorsa ricercabile (`canGloballySearch()`: attributi
ricercabili e `viewAny` concesso dalla policy), e un risultato solo se l'utente può aprirlo (`view` o `update`).

### Cosa dichiara una risorsa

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

### Pannelli di modulo cercati insieme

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

### Aspetto

`panel-shell.css` toglie il `capitalize` di Filament alle categorie (i nomi sono gia' scritti come vanno mostrati) e
nasconde la scorciatoia `CTRL+K` sotto 640 px, dove toglieva al campo lo spazio per il testo.

### Test

`Modules\Xot\Tests\Support\GlobalSearchProbe::search($resource, $panelId, $termine, $abilita)` restituisce i risultati
di una risorsa come li vede un utente con le sole abilità indicate (via `Gate::before`). Esempi:
`Modules/Waste/tests/Feature/WasteGlobalSearchTest.php`, `Modules/Roosko/tests/Feature/GlobalSearchTest.php`
(anche i pannelli cercati insieme).

## Marchio sul telefono

Filament nasconde logo e nome del pannello sotto 1024 px: la barra mostrava solo menu e avatar. `panel-shell.css`
(registrato da `Xot\Providers\Filament\AdminPanelProvider` come gli altri CSS globali) li rende visibili in ogni
pannello e tiene su una riga la barra delle tabelle sotto 640 px.
