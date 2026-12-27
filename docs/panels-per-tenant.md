---
title: "Pannelli Filament per tenant: hub /admin, pannelli disattivati, componenti nascosti, marchio, badge"
type: reference
module: Xot
updated: 2026-12-27
qmd: "XotPanel hiddenComponents disabled_panels hidden_panel_components MainDashboard GetAccessibleModulePanelsAction canOpenModulePanel super-admin module.name module.panels sidebar titolo panel_logo favicon badge groupSecondaryRecordActions"
related:
  - ./README.md
  - ./auto-label-write.md
  - ./wiki/filament-panel-features.md
  - ./wiki/filament-table-vocabulary.md
  - ./wiki/domain-04.md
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
`xra.disable_database_notifications` (`FilamentFeaturesData`, [funzioni dei pannelli](wiki/filament-panel-features.md)).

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

L'hub è `MainDashboard` con `GetAccessibleModulePanelsAction` (descritto in [wiki/domain-04.md](wiki/domain-04.md),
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
  [vocabolario delle tabelle](wiki/filament-table-vocabulary.md).
- `ExportXlsAction`: grigia, perché il colore primario spetta all'azione principale ("Nuovo").

## Test

- `tests/Feature/Panel/XotPanelHiddenComponentsTest.php`: pattern, filtro, nessun pannello disattivato di default.
- `tests/Feature/Filament/MainPanelHubTest.php`: hub, ruoli, super-admin.
