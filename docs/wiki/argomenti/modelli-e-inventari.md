---
title: "Xot · Modelli e inventari"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, xot, modelli-e-inventari]
qmd: "Xot Modelli e inventari"
---

# Xot · Modelli e inventari

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [ — ](#behavioral-contract-template-dac10d568f) · `contracts/behavioral-contract-template.md` · stato active
- [Inventario documentazione dei moduli](#module-documentation-inventory-83b94dc891) · `manuals/module-documentation-inventory.md`
- [Richiesta formale: Ambiente Staging Dedicato](#richiesta-staging-dedicato-55319fe2de) · `templates/richiesta-staging-dedicato.md` · stato external-blocked
- [Git Conflict Inventory](#git-merge-conflict-inventory-eec30d92b1) · `wiki/troubleshooting/git-merge-conflict-inventory.md`

<a id="behavioral-contract-template-dac10d568f"></a>

## `<scope>` — `<operazione>`

Fonte `contracts/behavioral-contract-template.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Template per Behavioral Contract"
module: Xot
owner: Xot
status: active
updated: 2026-11-26
~~~

</details>

<!-- Copiare questo file per un contratto reale e rinominare in kebab-case.
     Non usare type: contract in questo template: il test documentale lo ignora. -->

```yaml
title: "Contratto — <operazione>"
type: <contract-type>
module: <Module>
action: "<FQCN>"
status: accepted
created: YYYY-MM-DD
updated: YYYY-MM-DD
```

Nel docblock dell'Action aggiungere il riferimento machine-readable:

```text
@see docs/contracts/<contract-file>.md
@contract docs/contracts/<contract-file>.md
```

Ogni riga della tabella `Invarianti` deve avere un ID stabile nel formato
`<SCOPE>-INV-<N>`. Il test Pest associato usa lo stesso valore:
`->group('<SCOPE>-INV-<N>')`.

### Input

- `<parametro>` — tipo, origine e validazione.

### Output

- Valore restituito o stato osservabile dopo l'operazione.

### Invarianti

| ID | Regola verificabile | Group Pest |
| --- | --- | --- |
| `<SCOPE>-INV-1` | `<invariante osservabile>` | `<SCOPE>-INV-1` |

### Effetti collaterali

Descrivere cosa cambia e in quale ordine: transazione, commit, eventi, notifiche,
queue, storage e servizi esterni. Indicare cosa non deve accadere se fallisce.

### Errori

- `<condizione>` — eccezione, risposta o errore osservabile.

### Non fa

- Elencare responsabilità escluse e il documento/codice che le possiede.

### Verifica

```bash
cd laravel
vendor/bin/pest --group=<SCOPE>-INV-1
```

Il contratto va registrato in `docs/contracts/index.md` e aggiornato insieme al
test quando cambia il comportamento.


<a id="module-documentation-inventory-83b94dc891"></a>

## Inventario documentazione dei moduli

Fonte `manuals/module-documentation-inventory.md`

Audit dell'albero Git del branch `dev` (commit `61b23a2`) eseguito il 2026-11-30.
Questo documento è un indice di evidenze, non una descrizione di funzionalità: le
capacità restano quelle indicate nei manuali owner e verificate dai riferimenti che
contengono. L'inventario precedente (2026-11-23) elencava 20 moduli, tra cui sette non
presenti in questa installazione, e ometteva Trade: è stato rifatto sull'albero reale.

#### Copertura rilevata

Tutti i 14 moduli in `laravel/Modules` e il tema `laravel/Themes/Four` hanno:

- `docs/manuale-uso-attori.md`;
- `docs/manuals/manuale-utente.md` e `docs/manuals/manuale-utente.pdf`;
- almeno un'immagine PNG in `docs/manuals/assets/`;
- `docs/adr/README.md` e almeno un ADR oltre al README;
- `docs/contracts/README.md`.

Dal 2026-12-28 l’ingresso dei manuali di ogni modulo è `docs/manuals/index.md`; `user-manual.md` resta solo dove non è ancora confluito lì.

| Pacchetto | Manuale attori | Manuale MD/PDF | Screenshot manuale | ADR (escluso README) | Contract (esclusi README, INDEX, template) |
| --- | --- | --- | --- | ---: | ---: |
| AI | sì | sì / sì | `front-office-home.png` | 3 | 1 |
| Activity | sì | sì / sì | `front-office-home.png` | 3 | 0 |
| Cms | sì | sì / sì | `front-office-home.png` | 3 | 5 |
| Gdpr | sì | sì / sì | `front-office-home.png` | 5 | 1 |
| Job | sì | sì / sì | `front-office-home.png` | 4 | 1 |
| Lang | sì | sì / sì | `front-office-home.png` | 5 | 3 |
| Media | sì | sì / sì | `front-office-home.png` | 4 | 1 |
| Notify | sì | sì / sì | `front-office-home.png` | 4 | 1 |
| Seo | sì | sì / sì | `front-office-home.png` | 4 | 1 |
| Tenant | sì | sì / sì | `front-office-home.png` | 4 | 0 |
| Trade | sì | sì / sì | `trade-login.png` | 5 | 0 |
| UI | sì | sì / sì | `front-office-home.png` | 4 | 0 |
| User | sì | sì / sì | `auth-login.png` | 4 | 3 |
| Xot | sì | sì / sì | `front-office-home.png` | 27 | 4 |
| Tema Four | sì | sì / sì | `front-office-home.png`, `home-live-2026-11-23.png`, `home-live-2026-11-23-header-fixed.png` | 4 | 2 |

#### Evidenza degli screenshot

Gli asset sono file PNG presenti nel repository. Confrontando gli SHA dei blob Git:

- i 12 `front-office-home.png` dei moduli sono tutti diversi tra loro (nessuna copia
  byte-identica), ma mostrano la stessa superficie: il front office condiviso, non
  una UI propria del modulo; i manuali lo dichiarano nella didascalia;
- `Trade/docs/manuals/assets/trade-login.png` è identico a
  `Trade/docs/manuale/img/login.png`, uno degli screenshot tracciati in
  `Trade/docs/manuale/img/manifest.json`;
- `Themes/Four/docs/manuals/assets/front-office-home.png` pesa 921 byte ed è un asset
  storico, non uno screenshot dell'header attuale.

Screenshot specifici di modulo, oltre a quelli di Trade, esistono in
`Activity/docs/screenshots/event-detail-page.png` e `Notify/docs/test-smtp-page.jpg`:
i rispettivi `user-manual.md` li usano.

#### Collegamenti nei manuali

I manuali in `docs/manuals/` puntano al codice con percorsi relativi: da
`docs/manuals/` il codice del modulo si raggiunge con `../../app/...`, `../../tests/...`
e `../../routes/...`, gli altri documenti del modulo con `../<file>.md`. Il controllo del
2026-11-30 ha corretto 43 link che usavano un solo `../` e immagini che puntavano a
percorsi inesistenti (`Themes/Sixteen`, `screenshots/` fuori da `docs/`).

#### Mancanze e debito documentale

Nessuna mancanza del contratto minimo per i 15 pacchetti. Non risultano file `.bak` o
`.old` sotto `docs/contracts/`. Restano da trattare:

- screenshot specifici di modulo per i 12 moduli che usano `front-office-home.png`,
  da sostituire solo dopo una cattura reale del percorso owner;
- la conferma su un'installazione in esecuzione delle capacità che i manuali marcano
  come non verificate.

#### Verifiche ripetibili

Comandi eseguiti dalla root del repository:

```bash
find laravel/Modules -mindepth 1 -maxdepth 1 -type d -printf '%f\n' | sort
find laravel/Modules/*/docs/manuals laravel/Themes/*/docs/manuals -maxdepth 1 -type f
find laravel/Modules/*/docs/adr -maxdepth 1 -type f
find laravel/Modules/*/docs/contracts -maxdepth 1 -type f
git ls-files -s laravel/Modules/*/docs/manuals/assets/*.png
```

Test owner da eseguire da `laravel/`:

```bash
./vendor/bin/pest --test-directory=Modules/Xot/tests \
  Modules/Xot/tests/Unit/Docs/ActorManualsTest.php \
  Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php \
  Modules/Xot/tests/Unit/Docs/ModuleDocsAreProjectAgnosticTest.php
```

`ActorManualsTest` verifica la presenza del Markdown, del PDF e di almeno un PNG per
ogni modulo e tema mantenuto; il test ADR/contracts verifica cartelle, README,
struttura minima degli ADR e almeno un ADR sostanziale per package;
`ModuleDocsAreProjectAgnosticTest` impedisce che i docs di modulo nominino
un'installazione specifica.


<a id="richiesta-staging-dedicato-55319fe2de"></a>

## Richiesta formale: Ambiente Staging Dedicato

Fonte `templates/richiesta-staging-dedicato.md` · stato external-blocked

Da inviare al provider di hosting / responsabile infrastruttura.

#### Oggetto

Provisioning ambiente staging dedicato per piattaforma Quaeris (REQ-37, REQ-38 capitolato Viveracqua).

#### Richiesta

Si richiede la creazione di un ambiente staging **separato** dalla produzione con:

1. **Host database separato** (non stesso server): `db-staging` vs `db-prod`
2. **Tre database dedicati** con nomi `*_staging`:
   - `quaeris_data_staging` (dati applicativi: customer, survey, contatti, risposte)
   - `quaeris_users_staging` (utenti, ruoli, permessi, tenant)
   - `quaeris_survey_staging` (LimeSurvey: sondaggi, domande, risposte)
3. **Account database con privilegi minimi**:
   - `GRANT ALL ON quaeris_*_staging.* TO 'quaeris_staging'@'%';`
   - **NESSUN** privilegio su database produzione
4. **File ambiente**: `.env.staging` (non tracciato in git) con:
   - `APP_ENV=staging`
   - `DB_HOST=db-staging`
   - `DB_DATABASE=quaeris_data_staging`
   - `DB_DATABASE_USERS=quaeris_users_staging`
   - `DB_DATABASE_SURVEY=quaeris_survey_staging`
   - `DB_USERNAME=quaeris_staging`
   - `DB_PASSWORD=<generata>`

#### Motivazione

- REQ-37: "ambiente di staging/test logicamente separato dalla produzione per configurazione, integrazione e collaudo"
- REQ-38: "niente dati personali reali in sviluppo e test, salvo autorizzazione del gestore"
- Incidente 2026-10-20: test ha ricreato `quaeris_data_test` su server condiviso
- CI attuale usa MySQL effimero nel job — non è staging persistente per integrazione end-to-end

#### Verifiche post-provisioning

1. Connessione da rete staging: `php artisan migrate --env=staging` OK
2. Seeder sintetico: `php artisan db:seed --env=staging` → dati @example.com, no PII reali
3. Test no-real-email: `vendor/bin/pest Modules/Quaeris/tests/Feature/Gara/TestDataHasNoRealEmailsTest.php` passa
4. Accesso negato a DB produzione dall'account staging

#### Contatto

Responsabile piattaforma Quaeris — canale operativo dedicato.


<a id="git-merge-conflict-inventory-eec30d92b1"></a>

## Git Conflict Inventory

Fonte `wiki/troubleshooting/git-merge-conflict-inventory.md`

- Date: 2026-04-28
- Owner: Modules/Xot
- Files with conflict markers: 66

#### Files

- docs/ai-prompt-fundamental.md
- docs/base-model.md
- docs/chartjs-datalabels-xot-integration.md
- docs/code-quality-improvements-summary-.md
- docs/common-filament-trait-conflicts-2-1.md
- docs/comprehensive-chart-pdf-guide.md
- docs/comprehensive-code.md
- docs/comprehensive-improvement-recommendations.md
- docs/consolidated/code-quality-2-1.md
- docs/consolidated/testing-best-practices-uppercase-1.md
- docs/contracts-and-interfaces.md
- docs/documentation-rules-1-1.md
- docs/dry-kiss-model-refactoring-.md
- docs/filament-4-laraxot-e5a872.md
- docs/filament-4-laraxot-rules-conflict-e5a872.md
- docs/filament-best-practices-1-1.md
- docs/filament-charts.md
- docs/filament-class-extension-rules-violations-sumy.md
- docs/filament-class-extension-rules.md
- docs/filament-installation-and-charts.md
- docs/filament-nesting-best-practices.md
- docs/filament/infinite-loop-getstepbyname-fix-1.md
- docs/filament/infinite-loop-getstepbyname-fix-2.md
- docs/file-structure-philosophy.md
- docs/file-structure.md
- docs/final-code-quality-summary.md
- docs/fixes/relationx-sqlite-cross-database-fix.md
- docs/gap-missings.md
- docs/hasxtable-visibility.md
- docs/laraxot-architecture.md
- docs/laraxot.md
- docs/lessons-learned-1-1.md
- docs/lessons-learnedmerge-conflicts-1.md
- docs/limesurveyatabase-commands.md
- docs/limesurveyatabaseeepive.md
- docs/magic-properties-summary-.md
- docs/mcp-claude-code-configuration.md
- docs/mcp-database-tools.md
- docs/mcp-for-architecture.md
- docs/mcpatabase-tools.md
- docs/merge-conflict-resolution-1-1.md
- docs/missing-traits-and-improvements-2-1.md
- docs/missing-traits-and-improvements.md
- docs/model-inheritance-audit-2-1.md
- docs/model-inheritance-audit.md
- docs/models/dry-kiss-analysis.md
- docs/models/model-architecture.md
- docs/module-architecture-analysis.md
- docs/moduleocumentation-standard.md
- docs/package-discovery-philosophy.md
- docs/performance/large-dataset-import-guidelines.md
- docs/phpstan-analysis-.md
- docs/phpstan-batch-nov.md
- docs/phpstan-final.md
- docs/phpstan-fixes-summary-2-1.md
- docs/phpstan-january-final-summary.md
- docs/phpstan-level-10-dry-kiss-analysis-.md
- docs/phpstan-sumy.md
- docs/project-best-practices-2.md
- docs/property-exists-elimination-philosophy.md
- docs/property-exists-elimination-report.md
- docs/property-exists-elimination.md
- docs/super-mucca-optimization.md
- docs/theme-vestito.md
- docs/widget-implementation-rules-2-1.md
- docs/widget-implementation-rules.md

#### Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.
