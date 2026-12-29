---
created: 2026-12-24
title: "Xot in breve: decisioni, regole e contratti"
document_type: synthesis
module: Xot
status: active
updated: 2026-12-24
qmd: "xot sintesi decisioni regole contratti classi base provider filament migrazioni action comandi"
issues:
  - "https://github.com/quaeris-tv/base_quaeris_fila5/issues/1290"
---

# Xot in breve

Da leggere per prima. Riassume ciò che vale oggi, controllato sul codice il 24 dicembre 2026.
I dettagli stanno nei contratti e negli ADR collegati. Se questa pagina e il codice divergono, vale il codice.

## Che cosa fa

Xot è la base comune: contiene le classi da cui gli altri moduli derivano provider, modelli, migrazioni e pannelli
Filament, più le Action e i contratti condivisi. Circa 2300 file fuori da Xot lo citano.
Una modifica a una classe base ha quindi effetto su quasi tutto il progetto.

| Serve | Punto di ingresso | File che lo usano fuori da Xot |
|---|---|---|
| Provider di un modulo | `XotBaseServiceProvider`, `XotBaseRouteServiceProvider`, `XotBasePanelProvider` | 17-19 ciascuno |
| Modello | `XotBaseModel`, di solito tramite il `BaseModel` del modulo; trait `Updater`, `HasXotFactory` | 33 diretti |
| Migrazione | `XotBaseMigration` | 320 |
| Risorsa Filament | `XotBaseResource` con `XotBaseResourceForm`, `…Table`, `…Infolist` | 82-94 ciascuna |
| Pagine della risorsa | `XotBaseListRecords`, `XotBaseCreateRecord`, `XotBaseEditRecord`, `XotBaseViewRecord` | 46-84 ciascuna |
| Pagine e widget | `XotBasePage`, `XotBaseWidget`, `XotBaseChartWidget`, `BaseSettingPage` | 79, 39, 38, 12 |
| Utente e profilo | `UserContract`, `ProfileContract`, `XotData::make()` | 423, 116, 140 |
| Conversioni sicure | `SafeStringCastAction`, `SafeIntCastAction`, `SafeFloatCastAction` | 205, 56, 27 |
| Etichette degli enum | `EnumTrait` | 148 |
| Record visibili a chi guarda | `ScopeRecordsToViewerAction` | 37 |

Le basi Filament sono descritte in [xotbase-classes](../contracts/xotbase-classes.md).

## Che cosa succede da sé

- `XotBaseServiceProvider` carica traduzioni, configurazione, viste, migrazioni, componenti e comandi del modulo.
  Il provider figlio dichiara `$name`, `$module_dir = __DIR__` e `$module_ns = __NAMESPACE__`.
- `XotBaseResource` cerca form, tabella e infolist nelle classi `Schemas` e `Tables` della risorsa, dal nome del modello.
  `form()`, `infolist()` e `getFormSchema()` sono `final`.
- `XotBasePanelProvider` dà al pannello id `{modulo}::admin`, percorso `{modulo}/admin`, accesso e secondo fattore.
- `XotBasePolicy::before()` fa passare il super-admin e chi ha il ruolo `{modulo}::admin`. La policy quindi non limita
  i record che questi vedono: per quello serve `ScopeRecordsToViewerAction` sulla query.
- `Updater` compila `created_by`, `updated_by` e `deleted_by`.
- In produzione `XotServiceProvider` blocca i comandi distruttivi di Laravel, come `migrate:fresh` e `migrate:rollback`.

## Regole

1. I moduli estendono le basi Xot, non le classi del framework ([ADR 0006](../adr/0006-xot-base-extension-points.md)).
2. La logica sta in Action, non in Service ([ADR 0001](../adr/0001-actions-over-services.md)); per la coda si usano
   Action accodabili, non Job, salvo quelli infrastrutturali ([ADR 0002](../adr/0002-queueable-actions-over-framework-jobs.md)).
3. Ciò che è riutilizzabile nasce nel modulo proprietario ([ADR 0043](../adr/0043-design-for-reuse-owner-actions.md)).
4. Il nome di un'Action non inizia con `Resolve` ([ADR 0016](../adr/0016-action-names-get-not-resolve.md)).
5. Ogni tabella ha una sola migrazione, senza file `add_`, `update_` o `fix_`
   ([ADR 0004](../adr/0004-one-model-one-migration.md),
   [ADR 0075](argomenti/decisioni-adr.md#0075-niente-migrazioni-add-update-fix-solo-create-owner-33acc9d2dc)).
6. I dati sono sacri: niente `migrate:fresh`, `reset` o `rollback`, niente `RefreshDatabase`
   ([ADR 0013](../adr/0013-dati-sacri-migrazioni-e-test.md)). L'ADR vieta anche `migrate --force`, che il codice non blocca.
7. I test sono in Pest; un file che usa l'applicazione lega il proprio `TestCase` ([ADR 0003](../adr/0003-pest-as-test-runner.md),
   [ADR 0007](../adr/0007-module-local-pest-testcase-binding.md)).
8. Le relazioni molti a molti usano `belongsToManyX` e `morphToManyX`
   ([ADR 0052](argomenti/decisioni-adr.md#0052-many-to-many-solo-via-relation-x-d5e65f78d1)).
9. Una sottoclasse di `XotBase*` di norma non dichiara `$view`: la vista si ricava dal nome della classe
   ([ADR 0050](../adr/0050-view-per-convenzione-mai-dichiarata.md)).
10. Si scrivono widget Filament, non componenti Livewire isolati
    ([ADR 0008](../adr/0008-filament-widgets-over-standalone-livewire.md)).
11. Un contratto si chiama `…Contract`; le interfacce di capacità, come `HasTableFunctions`, fanno eccezione
    ([ADR 0046](../adr/0046-contracts-suffix-contract-not-interface.md)).
12. `mixed` e `const` sono l'ultima scelta ([ADR 0015](../adr/0015-mixed-solo-come-ultima-spiaggia.md),
    [ADR 0053](../adr/0053-const-solo-come-ultima-spiaggia.md)).
13. Il docblock di una classe ne dice lo scopo; quello di un'Action che scrive dati o chiama
    servizi esterni rimanda al contratto
    ([ADR 0054](../adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md),
    [ADR 0011](../adr/0011-contract-docblock-reference.md), [regola](../adr/rules/action-behavioral-contract.md)).
14. Il secondo fattore si configura per dominio e, se attivo, si chiede a ogni ingresso nei pannelli
    ([ADR 0047](../adr/0047-mfa-mode-per-domain.md), [ADR 0080](../adr/0080-mfa-challenge-on-every-panel-entry.md)).

## Dati e configurazione

- I modelli di Xot usano la connessione `xot`. Una connessione di modulo che il tenant non dichiara diventa un alias di
  quella predefinita; se ne occupa il modulo Tenant.
- Le migrazioni di Xot creano `cache`, `cache_locks`, `sessions`, `extra`, le tabelle `pulse_*` e lo storico dei
  controlli di salute. `Log` e `Module` sono modelli Sushi, senza tabella.
- `XotData` legge `config/{tenant}/xra.php` una sola volta per processo: un worker va riavviato per vedere le modifiche.
- `BaseSettingPage` salva di norma in `config/{tenant}/{modulo}.php` ed è riservata al super-admin.
- I file `config/*.php` di un modulo si leggono con il doppio nome, `<modulo>.<file>`. Xot fa eccezione: carica solo
  `config/config.php`, sotto `xot`; `config/xot.php` e `config/mcp.php` del modulo restano fuori.

## Trappole

- Livewire 4 risponde su `livewire-<hash di APP_KEY>/update`, non su `livewire/update`. Un middleware lo riconosce con
  `SecurityMiddleware::isLivewireUpdatePath()`; con il percorso scritto a mano i form grandi ricevevano 400 al salvataggio.
  I tetti su lunghezza e profondità sono più larghi solo per chi ha fatto l'accesso.
- I comandi di console li registra solo la classe base, leggendo `app/Console/Commands/_components.json`: un provider non
  li elenca a mano ([ADR 0048](argomenti/decisioni-adr.md#0048-console-commands-are-autoregistered-ed9b7fc301)).
- Un provider che estende la base deve dichiarare `$module_dir` e `$module_ns` con questi nomi esatti: con un altro nome
  lavora in silenzio sulla cartella di Xot. Lo controlla `CommandAutoregistrationTest`.
- `_components.json` è una cache: se è vuota o rotta si rigenera da sola, e se l'elenco non cambia il file resta com'è. Non
  va corretta a mano.
- Una relazione in `->with()` che il modello non ha non dà errore finché la tabella è vuota. Elenchi e schede si provano con
  almeno un record.
- Un campo in `$hidden` si apre vuoto nella pagina di modifica: senza `->dehydrated(fn ($state) => filled($state))` il
  salvataggio lo cancella.
- `tableUpdate()` crea la tabella se manca, con le sole colonne della closure di aggiornamento.
- `XotBaseMigration::down()` elimina la tabella: non lanciare un rollback «per provare».
- Un file di configurazione del tenant assente o rotto non dà errore: valgono in silenzio i valori predefiniti.
- Se la vista di una `XotBasePage` o di un `XotBaseWidget` non esiste, compare la vista generica di Xot, senza avvisi.
- Lo `scopes:` di un render hook di Filament si confronta con la classe esatta della pagina, non con le classi padre: per
  la pagina di login serve `PanelLogin::class`. Con `Login::class` lo script contro «This page has expired» non usciva più.
  Ogni `<script>` di un hook vuole anche il nonce (`GetCspNonceAction`), o la CSP lo blocca. Lo prova `LoginPageBfcacheReloadTest`.
- Se `navigation.sort` manca o vale 0, la voce di menu vale 100 e finisce in fondo al gruppo (`NavigationLabelTrait`).
- `routes/seo.php` e `routes/web_seo.php` non sono caricati e citano controller inesistenti. Esiste ancora
  `routes/empty.php`, che l'[ADR 0029](../adr/0029-no-shared-empty-route-file.md) vieta.
- Le etichette le assegna `AutoLabelAction` di Lang. La classe omonima di Xot non è quella attiva.
- Il codice non rispetta ancora tutte le regole: restano una cinquantina di migrazioni `add_`, `update_` o `fix_`, 11 Action `Resolve…`,
  una quarantina di sottoclassi con `$view`, due interfacce `…Interface` e un Job in Quaeris. Non sono esempi da seguire.
- L'[ADR 0009](../adr/0009-laravel-bootstrap-provider-registry.md) vuole un solo provider in `bootstrap/providers.php`;
  oggi sono quattro.

I conteggi vengono da ricerche nel testo, test esclusi, e sono ordini di grandezza; le invarianti dei contratti sono state lette, non provate con i test.

## Dove cercare il resto

- [Indice degli ADR](../adr/index.md), [altre decisioni](argomenti/decisioni-adr.md), [indice dei contratti](../contracts/index.md).
- [Scrittura di array e file PHP](../contracts/arr.md), [operazioni generali](../contracts/operazioni-generali.md).
- [Regole del progetto](../../../../../docs/agenti-e-operazioni/rules/README.md), [come eseguire i test](../../../../../docs/agenti-e-operazioni/rules/eseguire-i-test-rule.md).
- [Documenti di Lang](../../../Lang/docs/00-index.md) per etichette e traduzioni, [indice di Xot](../00-index.md).
- Le pagine `reference/raccolta-*` sono in gran parte storiche.
