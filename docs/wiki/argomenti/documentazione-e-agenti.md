---
title: "Xot · Documentazione, wiki e strumenti per agenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, xot, documentazione-e-agenti]
qmd: "Xot Documentazione, wiki e strumenti per agenti"
---

# Xot · Documentazione, wiki e strumenti per agenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Audit BMAD — Xot](#audit-47e20ca7c9) · `bmad/audit.md` · stato review
- [Xot Module — Documentation Index](#index-b02010ba68) · `bmad/index.md` · stato active
- [Harness per agenti AI](#agent-harness-guide-4d271193dc) · `concepts/agent-harness-guide.md`
- [ECC audit operativo — Xot](#xot-ecc-audit-8c84bdbe56) · `ecc/xot-ecc-audit.md` · stato review
- [links](#links-06e4748cd5) · `note-codice/DTOs/links.md`
- [links](#links-674b07af46) · `note-codice/Jobs/links.md`
- [Xot Module Architecture](#architecture-5e411d3374) · `wiki/architecture.md`
- [Best Practices](#readme-2950a60a88) · `wiki/best-practices/readme.md`
- [Asset di moduli e temi in public_html: symlink, non copie](#public-html-symlink-assets-0489736303) · `wiki/concepts/public-html-symlink-assets.md` · stato active

<a id="audit-47e20ca7c9"></a>

## Audit BMAD — Xot

Fonte `bmad/audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit BMAD — Xot"
type: audit
status: review
updated: 2026-11-16
module: Xot
qmd: "audit BMAD Xot sintesi source-first qualità finding P0 P1 PHPStan Pest"
~~~

</details>

SSoT dettagliata: [audits/xot-audit.md](../../bmad/audits/xot-audit.md) · scopo: [purpose.md](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4)

**In una frase:** Xot è il fondamento architetturale (kernel Laraxot): classi base (`XotBaseModel`, `XotBaseResource`, `XotBasePage`), Actions riusabili, contratti per la type-safety, guardie di test e pattern che tutti gli altri moduli estendono. Nessun modulo estende Filament direttamente: si estendono `XotBaseResource`, `XotBaseListRecords`, `XotBaseWidget`, `XotBaseServiceProvider`, `XotBaseMigration`. Questa è **la** regola fondamentale, e Xot è il posto dove vive.

#### Inventario misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 602 |
| Test PHP | 329 |
| Models | 51 |
| Policy | 15 |
| Resource | 7 |
| Widget | 16 |
| Actions | 238 in `app/Actions` (257 contando ogni cartella `Actions`) |
| Services | 2 |
| Migration | 10 |
| Lang IT | 149 |
| `->label('..')` letterali | 18 |
| `@phpstan-ignore` | 20 |
| Policy `return true` | 2 |
| Marker conflitto | 0 |

#### Top finding

- **P1-X1** Il core importa 33 classi da 7 moduli feature (55 `use`), `module.json` `requires: []` — `Xot/app (es. `Filament/Traits/HasXotTable.php`, `Datas/MetatagData.php`)`
- **P1-X2** `Services/RouteService.php` (354 righe, ~28 `dddx` commentati, 1 chiamante esterno) + `ModuleCommandHandler` — `Xot/app/Services`
- **P2-X1** `XotBasePolicy::before()` con `once()` senza beneficio (cache per istanza, hash `spl_object_id`) — `Xot/app/Models/Policies/XotBasePolicy.php:21`
- **P2-X3** `HandleArtisanActRequestAction` senza chiamanti, concatena `Request::input('module')` in un comando — `Xot/app/Actions/Artisan/HandleArtisanActRequestAction.php:48-71`

#### Gate

- PHPStan `Modules/Xot`: **0 errori (rerun; prima passata 6+ errori in `FeatureFlagsTest` mentre un altro agente lo editava)** (17:10 / rerun 17:21).
- Pest: skip documentato: DB di test `10.100.200.53:3306` irraggiungibile (TCP chiuso) e `Xot/tests/Support/TestDatabaseGuard.php:63` rifiuta DB non `*_test`; i test con DB restano appesi al connect MySQL (timeout 150 s osservato). Nessun test contro il MySQL locale (dati sacri). Pest va eseguito in ambiente testing non produttivo.
- Security/runtime: story figlie sui finding P1 dell'audit dettagliato.

#### Seguito

[epics.md](../../bmad/epics.md) · [decision-log.md](../reference/raccolta-strumenti.md#decision-log-bb8b5a454e) · [story](storie-aperte-0042-0275.md#0262-module-bmad-audit-c8f37da9a8) · [ECC](#xot-ecc-audit-8c84bdbe56)


<a id="index-b02010ba68"></a>

## Xot Module — Documentation Index

Fonte `bmad/index.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-01
updated: 2026-12-16
qmd: "xot bmad index md"
title: "Xot - indice BMAD"
module: Xot
bmad: true
status: active
~~~

</details>

#### Scopo

Xot fornisce fondazioni Laraxot, classi base, contratti e regole condivise.

#### Architettura e regole

- [purpose.md](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4) — responsabilità del modulo
- [architecture.md](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac) — architettura tecnica
- [wiki/rules/](../rules/) — regole e convenzioni
- [wiki/patterns/](../patterns/) — pattern riusabili, quando presenti

#### BMAD e conoscenza

- [stories/](../../stories/) — story BMAD del modulo
- [brainstorming.md](../reference/raccolta-storie-e-requisiti.md#brainstorming-7630b6d385) — esplorazione opportunità
- [wiki/](../) — knowledge base
- [raw/](../../raw/) — note grezze, se presenti

Questo è l'indice canonico BMAD del modulo Xot. I file con prefisso `legacy-`
presenti in `docs/stories/` sono riferimenti storici e non SSoT.


<a id="agent-harness-guide-4d271193dc"></a>

## Harness per agenti AI

Fonte `concepts/agent-harness-guide.md`

**Agente = modello + harness.** Il modello è lo stesso per tutti; l'harness è tutto quello che gli sta intorno e decide se
il risultato è *plausibile* (compila, i test che si è scritto da solo passano, il riassunto convince) o *corretto*
(rispetta invarianti scritte, con evidenza prodotta dal sistema). Se un'invariante non è scritta, la domanda «è corretto?»
non ha risposta: quel buco è il pezzo di harness che manca.

Fonti: workshop [laravelday-harness-workshop](https://github.com/robertogallea/laravelday-harness-workshop) (R. Gallea);
[OpenAI — Harness engineering](https://openai.com/index/harness-engineering/);
[B. Böckeler — Harness engineering](https://martinfowler.com/articles/harness-engineering.html);
[Anthropic — Effective harnesses for long-running agents](https://www.anthropic.com/engineering/effective-harnesses-for-long-running-agents).

#### Perché

1. **Un agente copia il codice più vicino, difetti compresi.** Nel workshop l'agente deve aggiungere i rimborsi parziali e
   copia `RefundService`: autorizzazione nel posto sbagliato, niente transazione, migrazione distruttiva, «fatto» senza test.
   Qui i vicini pericolosi sono i Services legacy di AI/Geo/Job, i pattern Filament non XotBase, le migrazioni vecchie.
2. **Quello che l'agente non vede nel contesto non esiste** (OpenAI). Una regola in una chat, in una memoria privata o in
   una wiki di 4.000 file non letta, per lui non c'è.
3. **Le guide da sole non verificano, i sensori da soli ripetono gli errori** (Böckeler): servono *guide* (ADR, contratti,
   AGENTS.md: prima di agire) e *sensori* (test, arch, PHPStan, guard: dopo o durante), e i sensori computazionali battono
   quelli inferenziali (un LLM che giudica).
4. **Ogni pezzo deve rispondere a «quale fallimento impedisce?»** e avere una condizione di rimozione, altrimenti
   l'harness diventa burocrazia ([lessons](../../../../../../.harness/memory/lessons.md)).
5. **Il lavoro dell'umano è governare l'harness**, non correggere a mano l'output: quando un errore si ripete, la
   correzione giusta è una regola eseguibile, non un altro prompt.

#### I pezzi, nella nostra struttura

| Livello | Domanda | Pezzo qui |
|---|---|---|
| L1 Task delimitato | cosa devo fare, cosa non devo toccare, come provo che è fatto? | story BMAD nel `docs/stories/` del modulo/tema owner (criteri, file, comandi di verifica) |
| L2 Ambiente leggibile | dove sta cosa, perché ha questa forma, cosa promette? | `AGENTS.md` (mappa) → `docs/adr/` + `docs/contracts/` del pacchetto → wiki via QMD |
| L3 Azioni controllate | cosa non devo poter fare mai? | `.harness/bin/guard` (segreti, migrazioni distruttive, DB azzerato, git all'indietro) |
| L4 Esecuzione durevole | dove riprendo dopo un riavvio? | story BMAD (stato, claim, write-back), lock `bashscripts/lock`, second brain |
| L5 Evidenza | come provo che è corretto? | Pest per group di invariante, `arch()`, PHPStan max, test-sensore dei docs |
| L6 Apprendimento | come non ripeto l'errore? | `.harness/memory/lessons.md` → regola del guard / test / ADR; `trace.jsonl` |

#### Come si usa (ogni task)

1. **Prima di toccare un pacchetto**: leggi `docs/adr/README.md` e `docs/contracts/README.md` del modulo o tema owner.
   Sono corti per costruzione e indicizzano tutto.
2. **Prima di chiamare, modificare o imitare un'Action con effetti collaterali**: leggi il suo contratto (`@contract` nel
   docblock). «Non fa» ti dice cosa non aggiungere; le invarianti ti dicono cosa non rompere.
3. **Se devi scegliere tra due forme di codice**: cerca l'ADR. Se non c'è e la scelta è difficile da invertire,
   sorprendente o un vero trade-off, scrivilo (stesso commit del codice).
4. **Se cambi un comportamento**: aggiorna il contratto nello stesso commit; se l'invariante ha un group, lancia
   `vendor/bin/pest Modules/<M>/tests --group=<ID>`; se è `—`, valuta di scrivere il test e dichiarare il group.
5. **Prima di dire «fatto»**: `cd laravel && composer harness:check` (sensori ADR/contratti/guard), i test del pacchetto, PHPStan sul pacchetto; scrivi esito ed exit code
   nella story BMAD (evidenza [D], non affermazione [A]).
6. **Se il guard ti blocca**: leggi il messaggio, fa' quello che dice invece; se pensi che serva davvero, fermati con
   `[ATTESA-UMANO]: <domanda>`. Non aggirarlo con un comando composto.
7. **Se scopri un fallimento nuovo e ricorrente**: aggiungi una lezione e il pezzo che la impedisce (regola del guard con
   `// lesson: L-NNN` e un caso in `GuardTest`, oppure un test, oppure un ADR).

#### Conflitti: dove il codice esistente non è il modello

Regola generale (dal workshop): **il codice nuovo segue la convenzione dichiarata anche se il legacy è in produzione.**
Divergenze misurate il 2026-11-24:

| ID | Dove | Divergenza | Per il codice nuovo |
|---|---|---|---|
| C1 | `Modules/AI/app/Services`, `Modules/Geo/app/Services`, `Modules/Job/app/Services` | logica in Services | Action QueueableAction ([ADR](../../adr/0001-actions-over-services.md)); debito in `tests/Arch/debt.php` |
| C2 | 113 file di codice in 14 moduli, soprattutto User (28), Notify (21), Xot (17) (`ModuleCodeIsProjectAgnosticTest`) | il codice di un modulo condiviso nomina il progetto ospite | niente nomi di progetto: config, tenant, `XotData` |
| C3 | docs dei moduli (4.094 occorrenze contro un tetto di 1.261, `ModuleDocsAreProjectAgnosticTest`) | i docs nominano il progetto ospite | descrivi il ruolo, non l'installazione |
| C4 | contratti con invarianti a group `—` | promessa scritta ma non provata | chi tocca l'Action scrive il test del group |

#### BMAD, ECC, second brain: chi fa cosa

- **BMAD** è il ciclo del lavoro: scopo → criteri verificabili → implementazione → verifica → write-back nella story.
  Le decisioni nate in una story che sono difficili da invertire diventano ADR del pacchetto; le promesse di un'Action
  diventano contratto. La story *rimanda* ad ADR e contratti, non li ricopia.
- **ECC** (Everything Claude Code) fornisce skill e hook generici: se ne usa una sola pertinente (es. `verification-loop`),
  mai quelle in conflitto con le regole del progetto (`laravel-patterns` prescrive Services: vietato qui).
- **Second brain** (wiki + QMD): la conoscenza trasversale e riusabile; ADR e contratti hanno `qmd:` nella frontmatter
  così una ricerca li trova. La wiki *rimanda* al canon nel pacchetto owner, non lo duplica.

#### Come si mantiene (anti-decadimento)

- Un contratto che non corrisponde più al codice è peggio di nessun contratto: si aggiorna nello stesso commit.
- Un ADR superato non si cancella: `status: superseded` + `superseded_by:` e un ADR nuovo.
- Ogni lezione ha una condizione di rimozione; ogni tanto si rilegge `trace.jsonl`: una regola che non scatta mai da mesi
  si discute.
- Gli indici README li controlla il test: un file non elencato fa fallire la suite.


<a id="xot-ecc-audit-8c84bdbe56"></a>

## ECC audit operativo — Xot

Fonte `ecc/xot-ecc-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC audit operativo — Xot"
type: ecc-audit
status: review
updated: 2026-11-16
module: Xot
qmd: "ECC audit Xot verification security testing laravel security-review clean-code laravel-verification verification-loop tdd-workflow"
~~~

</details>

#### Contratto PTVX

ECC non sostituisce `AGENTS.md`/BMAD: ogni finding diventa story in [epics.md](../../bmad/epics.md), con lock,
fix alla causa, PHPStan + Pest, aggiornamento docs/QMD. Le abilità ECC sono scelte on-demand
(`ecc-ptvx-workflow`); qui è registrato **l'esito**, non la checklist vuota.

#### Esito per skill (2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` (DRY/KISS, Actions-over-Services) | parziale | 2 Services, 9 trait `trait.unused` con ignore, ~40 `dddx` commentati |
| `security-review` (policy, accesso pannello, dati) | parziale | P2-X3 `HandleArtisanActRequestAction`; `--force` solo su SQLite di test e symlink opt-in |
| `laravel-verification` (route, policy, migration additive) | ok | `publicPath()` → `public_html`; `TestDatabaseGuard` attivo (verificato da Pest); migration additive |
| `verification-loop` (PHPStan max + Pest) | PHPStan ok, Pest skip | PHPStan 0 errori (rerun; prima passata 6+ errori in `FeatureFlagsTest` mentre un altro agente lo editava); Pest: skip documentato: DB di test `10.100.200.53:3306` irraggiungibile (TCP chiuso) e `Xot/tests/Support/TestDatabaseGuard.php:63` rifiuta DB non `*_test`; i test con DB restano appesi al connect MySQL (timeout 150 s osservato). Nessun test contro il MySQL locale (dati sacri). |
| `tdd-workflow` (regressione sui P0) | aperto | test comportamentale su `XotBasePolicy::before` (3 casi) prima di rimuovere `once()` |
| `documentation-sync` | fatto | pack aggiornato: [audit](../../bmad/audits/xot-audit.md), [epics](../../bmad/epics.md), [decision-log](../reference/raccolta-strumenti.md#decision-log-bb8b5a454e) |
| `context-engineering` | fatto | source-first; il perché in [purpose](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4) |

#### Input misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 602 |
| Test PHP | 329 |
| Models | 51 |
| Policy | 15 |
| Resource | 7 |
| Widget | 16 |
| Actions | 238 in `app/Actions` (257 contando ogni cartella `Actions`) |
| Services | 2 |
| Migration | 10 |
| Lang IT | 149 |
| `->label('..')` letterali | 18 |
| `@phpstan-ignore` | 20 |

#### Finding da trasformare in story

- **P1-X1** Il core importa 33 classi da 7 moduli feature (55 `use`), `module.json` `requires: []` — `Xot/app (es. `Filament/Traits/HasXotTable.php`, `Datas/MetatagData.php`)`
- **P1-X2** `Services/RouteService.php` (354 righe, ~28 `dddx` commentati, 1 chiamante esterno) + `ModuleCommandHandler` — `Xot/app/Services`
- **P2-X1** `XotBasePolicy::before()` con `once()` senza beneficio (cache per istanza, hash `spl_object_id`) — `Xot/app/Models/Policies/XotBasePolicy.php:21`
- **P2-X3** `HandleArtisanActRequestAction` senza chiamanti, concatena `Request::input('module')` in un comando — `Xot/app/Actions/Artisan/HandleArtisanActRequestAction.php:48-71`

#### Anti-pattern vietati

- baseline o `@phpstan-ignore` senza motivazione; test svuotati per silenziare errori;
- `migrate:fresh`, `RefreshDatabase`, `--force` su migrate; `laravel/public` al posto di `public_html`;
- nascondere la navigazione al posto di un controllo di accesso (`canAccess`/policy);
- docs con date nel nome file;
- comportamento, schermate o numeri inventati.

#### Riferimenti

- [00-index](../../bmad/ecc/00-index.md) · [BMAD audit](#audit-47e20ca7c9) · [audit dettagliato](../../bmad/audits/xot-audit.md)

#### Tassonomia portfolio (ECC)

PTVX senza Cms per dominio/confine: imparare pattern FO (layout Filament, FolioVolt)
senza importare il modulo. Memoria: [module-portfolio-taxonomy-ptvx.md](../../../../../../docs/wiki/memories/module-portfolio-taxonomy-ptvx.md).

#### Folio owner (ECC)

Nei FO: solo `Cms/FolioVoltServiceProvider`. Non registrare App `FolioServiceProvider`.
PTVX: stub App inerte; niente surrogato. Memoria: [folio-owner-foliovolt-only.md](../../../../../../docs/wiki/memories/folio-owner-foliovolt-only.md).


<a id="links-06e4748cd5"></a>

## links

Fonte `note-codice/DTOs/links.md`

https://martinjoo.dev/how-to-use-data-transfer-objects-and-actions-in-laravel

//---- collezioni a mano 
https://blog.programster.org/php-creating-strict-type-arrays      !!!!!!!!!!!!!

https://phpstan.org/r/813cc9a7-19d7-4127-ac1e-8275d38647d2

https://stitcher.io/blog/generics-in-php-1   !!

class Collection<Type> extends ArrayObject
{
    public function offsetGet(mixed $key): Type 
    { /* … */ }
    
    // …
}


<a id="links-674b07af46"></a>

## links

Fonte `note-codice/Jobs/links.md`

Testo uguale o quasi a [Note sui worker di coda](altri-argomenti-1.md#note-sui-worker-di-coda-af805f6f64). Originale: `git cat-file -p 79007c84197dd83f0ad2fc5c715ffb0441a227f6`.


<a id="architecture-5e411d3374"></a>

## Xot Module Architecture

Fonte `wiki/architecture.md`

The **Xot** module serves as the core foundation for the Laraxot ecosystem. It implements a multi-layered architectural pattern based on DRY, KISS, and SOLID principles.

#### 1. Core Layers

The system is organized into four distinct levels of abstraction:

- **Level 0: Laravel Framework**: The base engine (Eloquent, Service Container, Events).
- **Level 1: Xot Base Layer**: Provides universal base classes (`XotBaseModel`, `XotBaseResource`, `XotBaseServiceProvider`).
- **Level 2: Business Modules**: Domain-specific modules (e.g., `Incentivi`, `Rating`) that extend Level 1 components.
- **Level 3: Application Layer**: The final integration (Controllers, Routes, Views).

#### 2. Key Base Components

##### [[BaseModel]]
Abstract class that all domain models must extend.
- **Responsibilities**: Automatic `extra` field management, standard casts, and common traits.
- **Traits used**: `HasXotTable`, `HasExtra`.

##### [[XotBaseResource]]
Base class for Filament resources.
- **Responsibilities**: Automatic translation handling, standardized table/form patterns.
- **Contract**: Requires implementation of `getFormSchemaImplementation()`.

##### [[XotBaseServiceProvider]]
The bootstrap engine for every module.
- **Responsibilities**: Automatic discovery of Views, Translations, Migrations, and Routes.

#### 3. Dependency Management

Xot enforces strict dependency rules via `composer.json`:
- **Version Constraints**: Use `^` or `~`, never `*`.
- **Path Repositories**: Supports local module development within the monorepo.
- **Quality Scripts**: Standardized commands for `analyse`, `test`, and `format`.

#### 4. Execution Flow

1. **Laravel Boot**: Basic framework initialization.
2. **Xot Discovery**: Scanning `Modules/` directory and loading service providers.
3. **Resource Loading**: Dynamic loading of views and translations.
4. **Component Registration**: Final registration of Filament and Livewire components.

#### 5. Architectural Patterns

The module promotes several design patterns:
- **Repository Pattern**: Abstracting data access.
- **Service Layer**: Decoupling business logic from controllers (Note: PTVX prefers [[Actions]] over Services).
- **Observer Pattern**: Handling model events centrally.

#### 6. Verification

Architectural integrity is verified via:
- **PHPStan Level 10**: Strict static analysis.
- **Pest Architectural Tests**: Ensuring all models extend `BaseModel`.

---
**Related Pages:**
- [[Actions Over Services]]
- [[Filament Integration Guide]]
- [[BaseModel]]


<a id="readme-2950a60a88"></a>

## Best Practices

Fonte `wiki/best-practices/readme.md`

#### Laraxot Framework Standards

##### Models
- ALWAYS extend module's BaseModel
- NEVER extend Eloquent\Model directly
- Use `declare(strict_types=1);` in all files
- Implement `casts()` method, not `$casts` property

##### Filament Resources
- ALWAYS extend XotBaseResource
- NEVER use `->label()` method
- Return associative arrays from `getFormSchema()`
- Use enum classes instead of hardcoded options

##### Migrations
- Use anonymous classes extending XotBaseMigration
- NEVER implement `down()` method
- Always check existence with `hasTable()` and `hasColumn()`
- Copy original migration with new timestamp for column additions

##### Translations
- Use expanded structure ALWAYS
- NEVER remove existing keys
- Maintain consistency across all languages (IT/EN/DE)
- Use snake_case for all keys

#### Code Quality
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- PHPStan level 9+ for all new code
- Complete PHPDoc annotations
- Use Safe library for unsafe functions
- Follow PSR-12 coding standards

#### Documentation
- All files in docs/ must be lowercase (except README.md)
- Create bidirectional links between related documents
- Update both module and root documentation
- Include practical examples in all guides

---

<!-- Merged from readme.md, which collided with this file on case-insensitive filesystems. -->

<!-- Merged from README.md, which collided with this file on case-insensitive filesystems. -->

---
module: theme
topic: readme
canonical: ../../../../Themes/docs/shared-components/README-Modules.md
---

See canonical documentation: ../../../../Themes/docs/shared-components/README-Modules.md


<a id="public-html-symlink-assets-0489736303"></a>

## Asset di moduli e temi in `public_html`: symlink, non copie

Fonte `wiki/concepts/public-html-symlink-assets.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Asset di moduli e temi in public_html: symlink, non copie"
type: concept
module: Xot
status: active
created: 2026-11-12
updated: 2026-11-18
tags: [public_html, symlink, assets, temi, moduli, gitignore, deploy, AssetAction]
qmd: "public_html assets modulo symlink gitignore temi themes copia AssetAction deploy"
related:
  - ../../theme-assets-workflow.md
  - ../../console/commands/xot-asset-links.md
  - ../../../../../Themes/Two/docs/wiki/concepts/public-asset-deployment.md
  - ../../../../../../docs/audit/RELEASE.md
~~~

</details>

#### La regola

`public_html` è la document root e non si cancella. Gli asset di temi e moduli ci arrivano **solo con symlink
relativi**:

| In `public_html` | Comando (da dentro la cartella padre) | Comando artisan |
|---|---|---|
| `themes/<Tema>` | `ln -s ../../laravel/Themes/<Tema>/public <Tema>` | `php artisan xot:theme-link` |
| `assets/<modulo in minuscolo>` | `ln -s ../../laravel/Modules/<Modulo>/public <modulo>` | `php artisan xot:module-link` |

Accanto a ciascuna cartella c'è un `.gitignore` con due righe per nome, come le scrive
`EnsureGitignoreEntriesAction` (usata dai due comandi):

```gitignore
# public_html/assets/.gitignore
geo/
geo
# ... due righe per ogni modulo
```

#### Perché

- **Una sola copia.** Il file sta nel modulo (o nel tema) e solo lì. Prima si copiava (`npm run copy`,
  `vendor:publish`, `AssetAction`) e le copie si disallineavano: `laravel/public` aveva 50 file vecchi mai serviti,
  `public_html/themes/Two` era rimasta indietro rispetto alla build.
- **Versionato con il codice che lo usa.** Il modulo porta con sé i suoi asset: chi aggiorna il modulo aggiorna
  anche quelli, nello stesso commit.
- **Build visibile subito.** `npm run build` scrive in `<Modulo|Tema>/public` (per Geo: `outDir: './public'`); il sito
  la vede senza altri passi e l'URL resta `/assets/<modulo>/...` o `/themes/<Tema>/...`.
- **Relativo, quindi portabile.** `../../laravel/...` funziona in qualsiasi cartella venga clonato il progetto
  (locale, staging, produzione), senza percorsi assoluti.

##### Perché il `.gitignore` con la barra finale

Per git un symlink è un file, non una cartella. Il pattern `geo/` vale solo per le cartelle, quindi:

- una **cartella vera** con quel nome (copia lasciata da `vendor:publish`, `npm run copy`, una vecchia installazione)
  corrisponde al pattern ed è **ignorata**: non può finire nel repo per sbaglio e non sporca `git status`;
- il **symlink** `public_html/assets/geo` non corrisponde a `geo/`. In questo repository i link esistenti sono
  **tracciati** (`git add -f`): chi clona trova già i link e il sito funziona senza comandi. La seconda riga (`geo`,
  senza barra) non tocca i file già tracciati; serve a che `xot:module-link` / `xot:theme-link` trovino il
  `.gitignore` già completo e non lo modifichino sul server, dove una modifica locale bloccherebbe il `git pull`
  del rilascio.

#### Cosa fa il codice

- `XotBaseServiceProvider::registerPublicAssets()` non registra `vendor:publish` se `assets/<modulo>` è già un symlink
  (copiare ogni file su se stesso lo troncherebbe).
- `AssetAction` (`modulo::img/logo.png`) **non copia più nulla** (dal 2026-11-17): restituisce l'URL
  `/assets/<modulo minuscolo>/img/logo.png`, servito dal symlink. Il file deve quindi stare in
  `Modules/<Modulo>/public/`, non solo in `resources/`. Prima la copia a ogni richiesta scriveva attraverso il symlink:
  modificava file versionati del modulo e falliva («Failed to open stream») se il link mancava.
- `Modules/Xot/tests/Unit/PublicAssetsAreSymlinkedTest.php` controlla la regola senza avviare l'applicazione:
  symlink e voce nel `.gitignore` per ogni modulo con `public/` e per ogni tema con una build, voce nel `.gitignore`
  anche per i moduli senza `public/`.
- `deploy.sh`, passo «Symlink nella document root»: crea i symlink mancanti, corregge quelli che puntano altrove e
  sposta in `storage/backups` (non cancella) una vecchia cartella trovata al posto del link.

#### Aggiungere un modulo con asset pubblici

```bash
cd laravel && php artisan xot:module-link --module=NuovoModulo   # crea il link e le due righe nel .gitignore
cd ../public_html/assets && git add -f nuovomodulo .gitignore     # il link si versiona: un clone funziona subito
```

Verifica: `git ls-files -s public_html/assets/nuovomodulo` mostra modo `120000` (symlink).
