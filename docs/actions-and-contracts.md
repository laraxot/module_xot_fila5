---
created: 2026-11-25
title: "Actions, Data objects e Behavioral Contract"
type: rule
status: active
module: Xot
qmd: "queueable action spatie execute contract behavioral @contract Get Resolve Datas MetatagData getFilamentColors filament_primary GetViewByModelClassAction DiffAssocRecursiveAction cast actions no services"
updated: 2026-11-25
---

# Actions, Data objects e Behavioral Contract

## Regola

La logica di business nuova sta in **Spatie Queueable Actions** (`Modules/<M>/app/Actions/**`, `use Spatie\QueueableAction\QueueableAction`, metodo `execute()`), non in
`app/Services`, non in classi `*Service`, non nei controller, non in Blade/Livewire ([ADR 0001](adr/0001-actions-over-services.md); i job di framework non si
duplicano: [ADR 0002](adr/0002-queueable-actions-over-framework-jobs.md)). Un'Action = un'operazione = un file: contratto, test e docblock `@contract` hanno un solo bersaglio.
Non si crea un'Action che fa solo da proxy a una relazione Eloquent gia' presente sul modello.

Guardie: `tests/Unit/Architecture/NoServicesTest.php`, `NoJobsTest.php` e la regola `services` di `tests/Arch/ArchitectureTest.php`.

## Nomi

Le Action di lettura/derivazione si chiamano `Get*` (`GetViewByModelClassAction`, `GetTransKeyAction`, `GetModelByModelTypeAction`), **mai `Resolve*`**
([ADR 0016](adr/0016-action-names-get-not-resolve.md)). Quelle di conversione sicura stanno in `Actions/Cast`: `SafeStringCastAction`, `SafeNullableStringCastAction`,
`SafeIntCastAction`, `SafeFloatCastAction`, `SafeBooleanCastAction`, `SafeArrayCastAction`, `SafeArrayByModelCastAction`, `SafeObjectCastAction`,
`SafeEloquentCastAction`, `SafeAttributeCastAction`: sostituiscono i cast nudi da `mixed`.
In Xot restano solo Action trasversali al framework: l'Action di dominio sta nel modulo del dominio.

## Data object

Gli oggetti dati estendono `Spatie\LaravelData\Data`, si chiamano `*Data` e vivono in **`app/Datas`** (plurale, come `Actions`, `Models`, `Enums`); vietate le cartelle
`Data`, `DTO`, `DTOs`, `Dto`, `DataObjects`, `DataTransferObjects`. Esempio: `Modules\Xot\Datas\MetatagData` (titolo, sitename, descrizioni, keywords, ... della pagina).
Guardia: `tests/Unit/Architecture/DatasFolderConventionTest.php`.

## Behavioral Contract

Le Action che trattano dati personali o chiamano servizi esterni hanno un **contratto comportamentale** in `docs/contracts/<nome-action-kebab>.md` del proprio modulo o tema.

- Frontmatter con `action: <FQCN>` (es. `Modules\Geo\Actions\Osm\X`).
- Sezioni H2 **in quest'ordine**: `Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`.
- Il docblock dell'Action contiene `@contract docs/contracts/<file>.md` (e, per il lettore, `@see` alla stessa pagina).
- Modulo o tema hanno `docs/contracts/README.md` (formato) e `docs/adr/README.md` (perche' delle scelte).
- Un contratto citato da un docblock o letto da un test resta un file al suo percorso: non si fonde ne' si sposta.

Guardie: `tests/Unit/Docs/ActionContractsAreCompleteTest.php` (sezioni, `action:`, riferimento nel docblock; `actionContractRequired()` e' il punto di estensione per il
progetto ospite), `tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php` (README in `contracts/` e `adr/` di ogni pacchetto). Governance:
[ADR 0012](adr/0012-behavioral-contract-governance.md), formato del riferimento: [ADR 0011](adr/0011-contract-docblock-reference.md).

## Risoluzione delle view per modello

`GetViewByModelClassAction::execute(string $model_class, string $suffix)` restituisce `{modulo}::{modello_snake}{suffisso}` (es. `progressioni::scheda.index.pdf`).
Se il modulo del modello non ha la view, la cerca nei moduli delle classi antenate con lo stesso nome di modello (una foglia eredita le view della piattaforma finche'
non le personalizza); se non ne trova nessuna lancia un'eccezione che elenca tutte le view provate. Il docblock cita `docs/contracts/get-view-by-model-class-action.md`: il contratto esiste nell'archivio
`git log --all -- "*get-view-by-model-class-action.md"`
(gli stub per-Action sono archiviati per il tetto di 100 file `.md` in `docs/`, issue #151).

Perche' ripiega sulle classi antenate: il modello di una foglia estende la Base della piattaforma (`Progressioni\Models\Scheda` => `Ptv\Models\BaseScheda`): quando mancava
la view nel modulo della foglia (`progressioni::scheda.index.pdf`) l'export andava in `Exception: view [...] not Exists`, costringendo ogni modulo a copiare il template.
Il resolver prova la view nel modulo del modello e poi in quelli degli antenati **con lo stesso nome di modello** (`ptv::scheda.index.pdf`): chi ha una view propria la usa
ancora (passo 1), gli altri ereditano finche' non personalizzano. Vale per tutti i chiamanti, cioe' `ExportPdfAction` (header di ogni lista) e `PdfByModelAction`. Scartata la
copia del template nella foglia: sarebbe l'ennesima copia dello stesso file.

## `MetatagData` e i colori dei pannelli Filament

`MetatagData::getFilamentColors()` e' la palette dei pannelli: parte da `PaDesignColorsAction::filamentPalette()` (verde PA come `primary`, blu istituzionale come `info`,
`danger`/`gray`/`success`/`warning` standard; i due hex stanno in `PaDesignColorEnum`). Un progetto con un proprio marchio cambia solo il colore primario con la chiave
`filament_primary` di `config/local/<tenant>/metatag.php`, senza toccare la palette PA: un nome di palette Tailwind (`'red'`, consigliato: tonalita' calibrate per il contrasto dei
pulsanti) oppure un esadecimale `'#dc2626'`; un valore che non e' ne' l'uno ne' l'altro viene ignorato e resta la palette PA. La usano `ApplyMetatagToPanelAction`, il
`FrontPanelProvider` di Cms e le opzioni di `MetatagPage`. Esempio in questo progetto: `config/local/laravelpizza/metatag.php` ha `'filament_primary' => 'red'` (il rosso del
marchio, come il sito).

## `DiffAssocRecursiveAction`: due classi con lo stesso nome

- `Modules\Xot\Actions\Utilities\DiffAssocRecursiveAction` e' la differenza ricorsiva chiave per chiave: le voci di `$array1` assenti o diverse (confronto stretto `!==`) in
  `$array2`, scendendo nei sotto-array.
- `Modules\Xot\Actions\Arr\DiffAssocRecursiveAction` fa un'altra cosa, nonostante il nome: confronta **righe**. `fixType()` richiede che ogni voce di primo livello sia un array (altrimenti
  lancia) e converte i valori numerici in numeri; `execute()` restituisce, con le chiavi di `$arr_1`, le righe di `$arr_1` che non compaiono come riga in `$arr_2` (`in_array` con
  confronto lasco, indipendente dalle chiavi di `$arr_2`), quindi `'1'` e `1` sono uguali. E' un calcolo puro, senza effetti collaterali: per la regola di questa pagina non ha
  bisogno di `@contract`. In `app/` non ha chiamanti (solo test: `tests/Unit/Actions/Arr/DiffAssocRecursiveActionTest.php`). Il modulo Sigma (assente da questo progetto)
  ha un contratto con lo stesso nome, ma descrive la classe di Sigma: non va usato come documentazione di questa.

## Decisioni collegate

- [adr/0001-actions-over-services.md](adr/0001-actions-over-services.md), [adr/0002-queueable-actions-over-framework-jobs.md](adr/0002-queueable-actions-over-framework-jobs.md)
- [adr/0016-action-names-get-not-resolve.md](adr/0016-action-names-get-not-resolve.md)
- [adr/0011-contract-docblock-reference.md](adr/0011-contract-docblock-reference.md), [adr/0012-behavioral-contract-governance.md](adr/0012-behavioral-contract-governance.md)

<a id="governance-baseline-967febe418"></a>

## Debito di governance dichiarato dal progetto ospite

I test di governance di Xot (`tests/Architecture`, `tests/Unit/Architecture`, `tests/Unit/Docs`,
`tests/Unit/Filament/*Test.php` sulle regole XotBase, `EveryModuleHasSettingPageTest`...) controllano **tutti** i moduli
del progetto in cui girano. I moduli sono repository condivisi (`module_*_fila5`): quando la copia di un progetto e'
indietro, le violazioni sono debito di quel progetto, non del modulo Xot.

Prima i test contenevano liste e soglie misurate in un progetto (cicli tra moduli, `TRAIT_SHADOWING_BASELINE`,
`DOCS_CHAT_MARKDOWN_CEILING`...) e fallivano negli altri: in un progetto ospite 110 fallimenti, quasi tutti per questo.

### Decisione

`Modules\Xot\Tests\Support\GovernanceBaseline` legge `docs/qualita/governance-baseline.json` alla radice del
repository ospite:

- `rules.<regola>.entries`: le violazioni ammesse, voce per voce, con `reason`.
  `GovernanceBaseline::assertWithin($regola, $trovate)` fallisce per ogni violazione **nuova** e per ogni voce
  **risolta** ancora elencata: il debito puo' solo scendere.
- `ceilings.<regola>.value`: soglie numeriche del progetto (tetti a conteggio, minimi di copertura delle guardie),
  lette con `GovernanceBaseline::number($regola, $default)`.
- Senza il file valgono i default scritti nei test (di solito zero): gli altri progetti non cambiano comportamento.

Il file sta nel progetto, non nel modulo: i moduli condivisi non nominano il progetto ospite e non portano il suo
debito.

### Regole

| Regola | Test |
|--------|------|
| `service-named-php`, `services-dirs`, `module-cycles` | `tests/Architecture/ModulesArchitectureTest.php` |
| `no-services-*`, `no-jobs-*`, `no-support-*`, `datas-dir-name` | `tests/Unit/Architecture/NoServicesTest.php`, `NoJobsTest.php` |
| `datas-folder` | `tests/Unit/Architecture/DatasFolderConventionTest.php` |
| `resolve-action-files`, `resolve-action-classes` | `tests/Unit/Actions/NoResolveActionNamingTest.php` |
| `livewire-dirs` | `tests/Unit/NoLivewireDirectoriesInModulesTest.php` |
| `module-code-host-names`, `module-code-sqlite-name` | `tests/Unit/Docs/ModuleCodeIsProjectAgnosticTest.php` |
| `contracts-*`, `adr-*`, `actor-manuals-*`, `bmad-stories-*`, `manual-screenshots-provenance` | `tests/Unit/Docs/*` |
| `filament-direct-extends`, `list-page-table-columns`, `form-schema-*`, `table-columns-keyed`, `one-table-per-resource` | `tests/Unit/Filament/*` |
| `migrations-not-create-owner`, `migrations-duplicate-create` | `tests/Unit/Architecture/MigrationsOnlyCreateOwnerTest.php` |
| `http-controllers`, `http-controller-routes` | `tests/Unit/Architecture/NoHttpControllersTest.php` |
| `contract-invariants-orphan`, `docs-ceiling:<cartella>` | `tests/Unit/Docs/ContractInvariantsAreProvenTest.php`, `DocsCeilingTest.php` |
| `story-filenames`, `story-numbers-reused` | `tests/Unit/Docs/StoryFilenamesAreNumberedTest.php` |
| `view-declared-in-leaf` | `tests/Unit/Filament/ViewIsResolvedByClassGuardTest.php` |
| `mcp-inline-values`, `mcp-unpinned-commands`, `mcp-remote-hosts`, `mcp-servers-missing` | `tests/Unit/Harness/McpConfigIsSafeTest.php` |
| `modules-without-manifest` | `tests/Unit/ModuleRootHygieneTest.php`, `ModulesDirContainsOnlyModulesTest.php` |
| `setting-page-missing`, `setting-page-empty`, `setting-readers` | `tests/Unit/Filament/Pages/EveryModuleHasSettingPageTest.php` |

Il debito di classe dei test `arch()` di Pest resta in `tests/Arch/debt.php` di ogni pacchetto (ADR 0020).

### Correzioni ai test fatte insieme (#621)

- La lista dei progetti ospite nei test "agnostici" conteneva il segnaposto `<nome progetto>` (residuo di una
  sostituzione di massa del nome di un progetto): segnalava il segnaposto stesso. Ripristinato il nome reale.
- `InstructionReferencesExistTest` salta i riferimenti dentro cartelle locali ignorate da git (`.cursor`, `.claude`,
  `bashscripts`), come dice il `CLAUDE.md`.
- `FilamentSchemasTablesStructureTest`: l'infolist e' richiesta solo se la Resource ha una pagina View; uno schema
  ereditato da una classe del modulo conta; le basi astratte delle tabelle non contano.
- `EveryModuleHasSettingPageTest`: ricerca dei lettori senza distinguere maiuscole (`indexnow_key` -> `indexNowKey()`).

<a id="no-debug-calls-in-app-code-43be4c88eb"></a>

## Niente chiamate di debug nel codice dei moduli

`dd()`, `dump()`, `dddx()`, `ray()` e simili in `Modules/*/app` fermano la richiesta in produzione e mostrano dati
interni a chi visita il sito. La guardia e' `Modules/Xot/tests/Unit/NoDebugCallsInModuleAppCodeTest.php`.

Cosa fare al loro posto:

| Caso | Sostituto |
|------|-----------|
| Risposta inattesa di un servizio esterno | `Log::warning(...)` con il contesto, poi il ritorno previsto dal contratto (es. `null`) |
| Componente demo/diagnostico che "arriva fin qui" | niente: il messaggio flash o l'evento gia' presenti bastano |
| Indagine locale | Xdebug, Telescope o un test, mai una riga lasciata nel codice |

### Bonifica #621

- `Modules/Geo/app/Services/HereService.php::getDurationAndLength()`: `dddx($json)` quando HERE non restituisce
  percorsi → `Log::warning` e `null` (la firma prevedeva gia' `null`).
- `Modules/Job/app/Http/Livewire/Broad.php::notifyEvent()`: `dd('fine')` dopo il flash → rimosso, il flash arriva
  alla pagina.

<a id="tcpdf-security-fb9af3fd05"></a>

## TCPDF 6 e l'advisory SSRF

`composer audit` segnala `tecnickcom/tcpdf` < 7.0.0: *TCPDF follows HTTP redirects to arbitrary hosts when loading
remote resources (SSRF)* (GHSA-w76r-cf73-c2vx).

### Chi lo richiede

`composer why tecnickcom/tcpdf` → `spipu/html2pdf` v5.4.0 (`^6.11`), richiesto da `Modules/Xot/composer.json`.
html2pdf e' l'unico motore PDF di Xot: `HtmlToPdfAction`, `GeneratePdfAction`, `Export\PdfByHtmlAction`,
`Pdf\ContentPdfAction`, `Pdf\StreamDownloadPdfAction`, `Pdf\GetPdfContentByRecordAction`, `Datas\PdfData`,
`Pdf\Engine\*PdfByHtmlAction` (export PDF delle liste Filament).

### Perche' TCPDF 7 non si puo' installare (verificato il 2026-12-27, #621)

- Ogni versione di html2pdf, compreso `dev-master`, dichiara `tecnickcom/tcpdf ^6.11`: Composer non risolve 7.x.
- TCPDF 7 e' una facciata su `tecnickcom/tc-lib-pdf` (pacchetto dichiarato "deprecated legacy", si consiglia
  tc-lib-pdf). Prova in una cartella di scarto con l'alias `"tecnickcom/tcpdf": "7.1.3 as 6.11.99"`:
  1. senza generare i font (`make -C vendor/tecnickcom/tc-lib-pdf-font deps fonts`, non eseguito da Composer per le
     dipendenze) `new Html2Pdf()` muore con `unable to read file: helvetica.json`;
  2. con i font generati muore con `Class "TCPDF_COLORS" not found` (`Spipu\Html2Pdf\CssConverter`): html2pdf usa le
     classi di supporto di TCPDF 6 (`TCPDF_COLORS`, `TCPDF_STATIC`...) che in 7 non esistono piu'.

Serve quindi una di queste:
- una release di spipu/html2pdf compatibile con TCPDF 7 (da seguire upstream: https://github.com/spipu/html2pdf);
- oppure cambiare motore PDF in Xot (es. `spatie/laravel-pdf`, gia' previsto da `MakePdfSpatieTestAction`, o
  tc-lib-pdf diretto): riscrive le Action elencate sopra e i template PDF, lavoro da story dedicata.

### Mitigazione attiva

`XotServiceProvider::hardenTcpdfRemoteFetch()` definisce `K_CURLOPTS` (punto di estensione di TCPDF 6, letto da
`TCPDF_STATIC::fileGetContents()` e `url_exists()`) prima del primo caricamento di TCPDF:
`CURLOPT_FOLLOWLOCATION => false`, `CURLOPT_MAXREDIRS => 0`, protocolli solo HTTP/HTTPS (niente FTP).
Il vettore dell'advisory (un URL esterno che rimbalza su un host interno) e' chiuso; restano scaricabili solo gli URL
scritti nell'HTML, che e' generato dalle viste del progetto. L'audit continuera' a segnalare la versione finche' non si
passa a TCPDF 7 o a un altro motore.

Guardia: `Modules/Xot/tests/Unit/Pdf/TcpdfRemoteFetchHardenedTest.php`.

<a id="gateway-adapters-e53cfa3e7f"></a>

## Adapter gateway dei moduli condivisi

Un **adapter gateway** e' una Action di un modulo condiviso (Warehouse, Media, ...) che un progetto ospite chiama con un
payload `array<string, mixed>` per leggere o scrivere dati del modulo, ad esempio
`WarehouseStockAvailabilityGatewayAction::execute(['team_id' => 1, 'user_id' => 7, 'role' => 'operaio', 'query' => 'vite'])`.
Il progetto ospite sceglie quale classe chiamare (nella base Fabrino: env `FABRINO_GATEWAY_*_ACTION`, spente di
default); il modulo non sa chi lo chiama.

Decisione di Marco (27/12/2026, warehouse#8): nei moduli condivisi **solo la lettura dello schema, fail-closed**. Ruoli
e regole di un progetto stanno nella configurazione di quel progetto.

### Cosa sta in Xot

| Pezzo | Ruolo |
| --- | --- |
| `Modules\Xot\Actions\Gateways\Concerns\ReadsGatewaySchema` | trait agnostico: colonne che esistono davvero (sulla connection del modello), colonna e filtro tenant (`team_id`, `tenant_id`, `company_id`), attributi tipizzati, lettura del payload, primo modello Eloquent esistente |
| `Modules\Xot\Datas\GatewayPolicyData` | regole del progetto lette da `xra.gateway`: ruoli riconosciuti (canonico => alias) e chiavi vietate nel payload |

Test: `Modules/Xot/tests/Unit/Actions/Gateways/ReadsGatewaySchemaTest.php`, `Modules/Xot/tests/Unit/Datas/GatewayPolicyDataTest.php`.

### Regole del trait

- Una colonna si legge solo se esiste nella tabella del modello (candidati in ordine). Mai colonne inventate.
- Tenant assente o non valido = nessun dato (`scopeTenant()` restituisce `false`, l'adapter risponde vuoto).
- Testo del payload oltre il limite = `null`, mai troncato in silenzio.
- Nessun ruolo e nessuna regola di progetto nel trait.

### Dove un progetto dichiara ruoli e chiavi vietate

Nel file tenant `config/local/{tenant}/xra.php` (letto come `config('xra')`), chiave `gateway`:

```php
'gateway' => [
    // ruolo canonico => alias accettati nel campo `role` del payload; il canonico vale anche da solo
    'roles' => [
        'owner' => ['titolare'],
    ],
    // una sola di queste chiavi nel payload nega tutta la richiesta
    'forbidden_payload_keys' => ['price'],
],
```

- **Default vuoto = fail-closed**: senza `roles` nessun ruolo e' riconosciuto e gli adapter che chiedono un ruolo
  rispondono vuoto. Un progetto che non usa gli adapter non scrive nulla.
- Confronto esatto (maiuscole comprese); voci di forma sbagliata scartate, mai un ruolo indovinato.
- Chi dichiara i ruoli dichiara anche le chiavi vietate: senza, nessuna chiave e' vietata.

Uso in un adapter:

```php
$policy = GatewayPolicyData::make();
if (! $policy->allowsRole($payload) || $policy->hasForbiddenKeys($payload)) {
    return [];
}
// $policy->allowsRole($payload, ['owner']) per ammettere solo alcuni ruoli canonici
```

### Valori di Fabrino (da incollare nel tenant di Fabrino)

Sono i valori che prima erano scritti nei trait `MapsGatewaySchema` di Warehouse e Media (ruoli front di
`config/fabrino.php`, regola prezzi ADR-008 di Fabrino). Vanno nel file tenant di Fabrino, `config/local/<tenant>/xra.php`
di base_fabrino_fila5, **non** in Roosko ne' in un modulo condiviso:

```php
'gateway' => [
    'roles' => [
        'owner' => ['titolare', 'admin', 'super_admin'],
        'team_lead' => ['capo_squadra', 'capo'],
        'worker' => ['operaio', 'tecnico'],
    ],
    'forbidden_payload_keys' => [
        'price', 'price_cents', 'unit_price', 'cost', 'cost_cents', 'margin',
        'total', 'total_cents', 'amount', 'amount_cents', 'hourly_cost', 'salary',
    ],
],
```

Con questi valori gli adapter rispondono come prima (prova: `Modules/Warehouse/tests/Feature/Gateways/GatewayRolesFromProjectConfigTest.php`,
che passa anche sul codice precedente); senza, rispondono vuoto.

### Adapter che usano questo schema

- Warehouse: `WarehouseMissingMaterialsGatewayAction`, `WarehouseStockAvailabilityGatewayAction` (ruolo + chiavi vietate).
- Media: `RecordDocumentSignatureGatewayAction`, `GetDocumentSignatureStatusGatewayAction` (solo schema e tenant, nessun ruolo).
