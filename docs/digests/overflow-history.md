---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 23 file oltre target 100.

### `bmad/architecture.md` — Xot — architettura


# Xot — architettura

> **SUMMARY**: Indice e mappa reale dell'architettura del modulo Xot (679 file PHP in `app/`, 286 test). Gli shard specialistici sono in `architecture/`; qui si trova la visione d'insieme e i riferimenti verificati.

## Scopo del modulo

Modulo base con funzionalità core e strutture fondamentali. Tutti i 46 moduli della piattaforma Laraxot derivano da Xot: modelli, risorse Filament, Action, trait e provider. Le modifiche a Xot si propagano a tutti i consumatori. Verificabile in `module.json` (`laravel/Modules/Xot/module.json`) e in `app/Providers/XotBaseServiceProvider.php`.

## Inventario verificato

- PHP in `app/`: 679 file (verificato via `find app -name "*.php" | wc -l`).
- Test PHP in `tests/`: 286 file.
- Aree applicative principali: `Actions`, `Filament`, `Mo

### `bmad/audit.md` — Audit BMAD — Xot


# Audit BMAD — Xot

SSoT dettagliata: [audits/xot-audit.md](./audits/xot-audit.md)

## Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` | 602 |
| Test | 329 |
| Resources | 7 |
| Actions | 238 |
| Services | 2 |
| Policy `return true` | 2 |
| Marker | 0 |

## Lo scopo in una frase **Xot è il fondamento architetturale dell'intera piattaforma: fornisce classi base (`XotBaseModel`, `XotBaseResource`, `XotBasePage`), contract per la type-safety, e pattern riutilizzabili che tutti gli altri 17 moduli estendono.** Nessun modulo estende Filament direttamente. Si estende `XotBaseResource`, `XotBaseListRecords`, `XotBaseWidget`, `XotBaseServiceProvider`, `XotBaseMigration`. Questa è **la** regola fondamentale del progetto, e Xot è il posto dove vive.

## Gate

### `bmad/epic-code-quality-ratchet.md` — Epic: cricchetto di qualita' del codice


# Epic: cricchetto di qualita' del codice

Fase BMAD: planning (epic). Questo file e' solo un piano: nessun PHP toccato, nessun test eseguito. Tutte le cifre sono di una misura del **2026-10-20** e sono **volatili** (altre sessioni editano senza lock): si rileggono con i comandi della sezione 8 prima di usarle.

## 1. Richiesta

Ordine permanente dell'utente (2026-10-20): "migliora qualità codice , fa tutto con bmad + second brain + filament blueprint" (testo originale in [code-quality-wave.md](./code-quality-wave.md)). Lo leggo cosi':

- **BMAD**: ogni wave ha una story nel modulo owner (`laravel/Modules/<M>/docs/stories/`, [policy](../../../../../bashscripts/docs/governance/modular-bmad-story-policy.md)); questo epic e' trasversale e sta in Xot. Collegamenti: [docs-organization-xot](../

### `bmad/stories/5.262-docs-consolidation-modules.story.md` — BMAD Story 5.262: Consolidate docs/ structure in Modules

# BMAD Story 5.262: Consolidate docs/ structure in Modules

**Date**: 2026-10-06
**Epic**: PHPStan Fleet Remediation + Docs Quality Gates
**Status**: COMPLETED
**Owner**: Agent (Consolidation Parallel)

## Context

Parallel consolidation of orphan .md files across all 18 Laravel modules. 
Audit input: `/tmp/docs-audit-1791272257.json` showed 1,000+ orphan files total.

## Execution Summary

### Consolidation Completed

All 18 modules successfully consolidated with 0 orphan .md files remaining.

#### By Tier


### `bmad/stories/8.24-merge-conflict-resolution-fleet-swarm.story.md` — Story 8.24: Risolvi merge conflict marker residui fleet-wide


# Story 8.24: Risolvi merge conflict marker residui fleet-wide

## Stato: done

## Scopo
Risolvere i merge conflict marker <<<<<<< HEAD / ======= / >>>>>>> che rimangono nel codebase dopo il commit 06a6d272c2, causando errori di sintassi PHP durante il bootstrap di PHPStan.

## Sfondo
Il commit 06a6d272c2 "Resolve 38 merge conflict markers across modules" ha consolidato alcuni marker ma 19 rimangono irrisolti in heredoc, test, e definizioni di classi.

## Soluzione implementata
1. Creato script Python per scan fleet-wide
2. Estrapolato versione corretta da commit 06a6d272c2 per ciascun file
3. Riscritto file con versione committata corretta
4. Verificato sintassi PHP con `php -l`

## Risultato
✓ 19 file risolti:
- Modules/Rating: 8 file (tests, datas, models, filament, actions, schemas)

### `bmad/stories/auditcoverage-guard-hardening-24.story.md` — auditcoverage-guard-hardening-2026-09-24

# auditcoverage-guard-hardening-2026-09-24

## Perché

Follow-up di `Rating/auditcoverage-reinjection-2026-09-24`, su richiesta dell'utente di
migliorare quello che si può migliorare. Due guasti in una sessione (scaffold reiniettato
dal merge, harness Xot cancellati) che la guardia esistente non vedeva.

## Fatto

1. `bashscripts/tools/ensure-audit-coverage-gitignore.sh` (e il wrapper `audit-no-audit-coverage-dir.sh`):
   - `REMOTE:`: cartella vietata tracciata su `@{upstream}` (ref locali, nessun fetch);
   - `HARNESS:`: mancano i 5 `Modules/Xot/tests/*Coverage.php` canonici (story 5.28);
   - `[ -d "$pkg" ] || continue`: il glob senza match dava un falso `GITIGNORE incompleto`.
   Test sandbox (repo bare + upstream con `tests/AuditCoverage`, Xot senza harness): entrambi rilevati, exit 1.

### `bmad/stories/fleet-blocking-merge-conflict-markers.story.md` — Marker di conflitto Git irrisolti — bloccavano tutta la fleet

---
title: "13 file con marker di conflitto Git irrisolti bloccavano PHPStan/bootstrap per l'intera fleet"
type: story
module: Xot
epic: quality
status: done
created: 2026-09-29
updated: 2026-09-29
tags: [quality, git, phpstan, bootstrap, fleet-blocking]
issues: []
discussions: []
related:
  - "./5.254-list-page-table-hooks.story.md"
  - "../../../Progressioni/docs/bmad/stories/ceddiffs-table-class-migration-pending-20260929.story.md"

# Marker di conflitto Git irrisolti — bloccavano tutta la fleet

## Contesto

Richiesta utente: `cd laravel && ./vendor/bin/phpstan analyse Modules` e sistemare le

### `bmad/stories/gettable-methods-cleanup-independent-verification-29.story.md` — Verifica indipendente — hook `getTable*` nelle List page


# Verifica indipendente — hook `getTable*` nelle List page

## Obiettivo del task ricevuto

Enumerare tutti i moduli/temi, trovare le `Pages/List*.php` con hook `getTable*`
residui non delegati a una `Tables/<Plurale>Table.php` (SSoT), correggerle dove sicuro,
documentare dove bloccato, scrivere/estendere la regola canonica.

## Cosa ho trovato lavorando in autonomia

Scansione `grep`-based (definizioni reali di funzione, non commenti) su
`laravel/Modules/*` + `laravel/Themes/*`, pattern `*/Pages/*List*.php` (intercetta sia
`List*.php` che `BaseList*.php`): **6 violazioni, tutte in `Ptv`** (dettaglio in
`docs/wiki/audits/getTable-methods-audit-2026-09-29.md`).

Prima di correggerle ho controllato lock/claim (`bashscripts/lock/`, `docs/chat/*.md`,
story esistenti per soggetto) e trovato la

### `bmad/stories/gettable-methods-cleanup-independent-verification.story.md` — Verifica indipendente — hook `getTable*` nelle List page


# Verifica indipendente — hook `getTable*` nelle List page

## Obiettivo del task ricevuto

Enumerare tutti i moduli/temi, trovare le `Pages/List*.php` con hook `getTable*`
residui non delegati a una `Tables/<Plurale>Table.php` (SSoT), correggerle dove sicuro,
documentare dove bloccato, scrivere/estendere la regola canonica.

## Cosa ho trovato lavorando in autonomia

Scansione `grep`-based (definizioni reali di funzione, non commenti) su
`laravel/Modules/*` + `laravel/Themes/*`, pattern `*/Pages/*List*.php` (intercetta sia
`List*.php` che `BaseList*.php`): **6 violazioni, tutte in `Ptv`** (dettaglio in
`docs/wiki/audits/getTable-methods-audit-2026-09-29.md`).

Prima di correggerle ho controllato lock/claim (`bashscripts/lock/`, `docs/chat/*.md`,
story esistenti per soggetto) e trovato la

### `bmad/stories/phpstan-ptv-incentivi-indennitaresponsabilita.story.md` — PHPStan L10 — Ptv, Incentivi, IndennitaResponsabilita swarm


# PHPStan L10 — Ptv, Incentivi, IndennitaResponsabilita swarm

## Contesto
Tre moduli dominio chiave richiedono PHPStan L10 validation:
- **Ptv**: tax/payroll, relazioni complex, policy authorization
- **Incentivi**: bonus/incentive logic, morphOne settlements, calculations
- **IndennitaResponsabilita**: benefits schema, hasMany messages, validators

## Findings finora

### Ptv (338 file)
Scansione PHPStan attiva. Primissimi 1000+ errori includono:
- Filament `Infolists\Schemas\Components\Section` class.notFound → namespace v2 legacy
- `Cannot call method default() on mixed` → TextEntry::make() return type issue
- Custom Infolist sections missing getRecord() → inheritance chain broken
- Sigma cross-module GgFilterData::from() unresolved

### Strategie di fix
1. **Filament namespace migrat

### `code-quality-2.md` — Qualita' del codice e PHPStan


# Qualita' del codice e PHPStan

Sintesi delle regole di qualita' dei moduli. Il gate e' uno solo e i fix si fanno alla radice: una soppressione non e' un fix.

## Standard di codice

- `declare(strict_types=1);` in ogni file PHP (guardia: regola `strict` di `tests/Arch/ArchitectureTest.php`, con il debito in `tests/Arch/debt.php`).
- Tipi nativi su parametri, ritorni e proprieta'; array e collection con shape o generics nel docblock (`HasMany<TRelated, $this>`, `list<string>`, `array<string, mixed>`).
- **`mixed` solo come ultima spiaggia** ([ADR 0015](adr/0015-mixed-solo-come-ultima-spiaggia.md)): tipi veri, narrowing al confine (input esterni, JSON, config),
  motivazione scritta. Per i cast sicuri esistono le Action `Modules\Xot\Actions\Cast\Safe*CastAction` (`String`, `NullableString

### `code-quality.md` — Laraxot Code Quality Standards


# Laraxot Code Quality Standards

## Overview

This document defines the mandatory code quality standards for Laraxot projects. These rules ensure consistency, maintainability, and adherence to the Laraxot framework philosophy across all modules.

## Core Principles

### 1. Strict Typing and PHPStan Level 9+
- **ALWAYS** use `declare(strict_types=1);` at the beginning of every PHP file
- **MINIMUM** PHPStan level 9 for all new code
- **NEVER** use `mixed` types unless absolutely necessary
- **ALWAYS** provide explicit return types and parameter types

```php
<?php

declare(strict_types=1);


### `concepts/agent-harness-guide.md` — Harness per agenti AI


# Harness per agenti AI

**Agente = modello + harness.** Il modello è lo stesso per tutti; l'harness è tutto quello che gli sta intorno e decide se
il risultato è *plausibile* (compila, i test che si è scritto da solo passano, il riassunto convince) o *corretto*
(rispetta invarianti scritte, con evidenza prodotta dal sistema). Se un'invariante non è scritta, la domanda «è corretto?»
non ha risposta: quel buco è il pezzo di harness che manca.

Fonti: workshop [laravelday-harness-workshop](https://github.com/robertogallea/laravelday-harness-workshop) (R. Gallea);
[OpenAI — Harness engineering](https://openai.com/index/harness-engineering/);
[B. Böckeler — Harness engineering](https://martinfowler.com/articles/harness-engineering.html);
[Anthropic — Effective harnesses for long-running agent

### `console/commands/xot-asset-links.md` — `xot:module-link` e `xot:theme-link`


# `xot:module-link` e `xot:theme-link`

Creano i symlink relativi con cui la document root vede gli asset di moduli e temi. La regola e i motivi sono in
[public-html-symlink-assets.md](../../wiki/concepts/public-html-symlink-assets.md).

| Comando | Crea | Salta |
|---|---|---|
| `php artisan xot:module-link` | `public_html/assets/<modulo minuscolo>` → `../../laravel/Modules/<Modulo>/public` | moduli senza `public/` |
| `php artisan xot:theme-link` | `public_html/themes/<Tema>` → `../../laravel/Themes/<Tema>/public` | temi senza `public/` |

Opzioni comuni:

- `--module=<Nome>` / `--theme=<Nome>`: solo quel modulo o tema;
- `--dry-run`: mostra cosa farebbe, senza toccare nulla;
- `--force`: sostituisce un link che punta altrove o una cartella vera (spostata in `<nome>.bak-<data>`).

Compo

### `decision-log.md` — Decision Log — Xot

# Decision Log — Xot

## Decisions

### 2026-10-08: Riallineamento dell'intero modulo all'ultimo commit buono `cadb1578e`
- **Choose**: Confronto a tre vie dell'intero modulo (app, config, routes, resources, lang, database, tests) con `cadb1578e` (06/10 18:00, commit irraggiungibile: la linea buona di Xot e' stata sostituita dal re-import senza genitori `2dc9faf42` del 07/10 13:11). Tra il 06/10 18:00 e il re-import non ci sono altri commit su Xot.
- **Over**: Lo stato del monorepo al 06/10 (`51570adf3`), usato stamattina per i primi 8 file: coincide con `cadb1578e` su tutti i 1771 file in comune, ma non traccia 94 file (immagini, `.old`, `.bak`, alcuni `.php`).
- **Because**: Ogni contenuto sovrascritto o eliminato e' stato verificato come gia' esistente prima del 06/10 18:00, contando an

### `laraxot-migration-philosophy-summary.md` — Filosofia delle migrazioni Laraxot


# Filosofia delle migrazioni Laraxot

**Un modello, una tabella, una migrazione owner, un modulo.** Ogni modello Eloquent persistente ha una sola migrazione di creazione, nel modulo che possiede
il modello; l'evoluzione dello schema sono migrazioni additive successive. Mai due `create_<tabella>_table.php` per la stessa tabella.

## Perche'

- una sola fonte per lo schema: nessuna ambiguita' su quale migrazione definisce la tabella "vera", ordine di esecuzione identico in ogni ambiente;
- il modello si deduce dal nome del file: `XotBaseMigration::getModelClass()` ricava la classe da `{timestamp}_create_{modello_snake_plurale}_table.php`
  (namespace `Modules\<Modulo>\Models\<Modello>`), quindi il nome file segue il **modello**, non la tabella fisica;
- connessione e nome tabella arrivano d

### `module-structure.md` — Struttura dei moduli


# Struttura dei moduli

## Layout

```
laravel/Modules/<Modulo>/
  app/            tutto il PHP di produzione (Actions, Datas, Enums, Filament, Http, Models, Providers, ...)
  config/         config.php obbligatorio
  database/       migrations/ factories/ seeders/
  docs/           documentazione del modulo (vedi docs-conventions.md)
  lang/           traduzioni (i moduli traducono da lang/; i temi da resources/lang)
  public/         asset pubblici del modulo
  resources/      views/, svg/ (icone), assets/
  routes/         web.php e api.php, sempre presenti
  tests/          Unit/ Feature/ Arch/ (Pest)
  module.json  composer.json  README.md  CHANGELOG.md  _module_<nome>_fila5.code-workspace
```

- **Tutto il PHP sta sotto `app/`**: nessuna cartella di codice in root. nwidart mappa `ap

### `quality-analysis/phpstan-modules-snapshot.md` — PHPStan Analysis and Legacy Cleanup (2026-05-13)


# PHPStan Analysis and Legacy Cleanup (2026-05-13)

## Overview
As part of the continuous quality improvement process, a PHPStan analysis was performed on all modules. This led to the discovery of architectural violations and legacy misplaced directories that were interfering with the static analysis and potentially causing runtime confusion.

## Misplaced Directories Removed
The following directories were identified as misplaced/legacy (existing outside the standard `app/` structure) and were removed:
- `laravel/Modules/Activity/Filament/`
- `laravel/Modules/Xot/Filament/`

These directories contained files that were either duplicates of those in `app/Filament/` or legacy versions extending non-existent classes (e.g., `Filament\Schemas\ConfiguredSchema`).

## Core Principles Reaffirmed
-

### `serviceprovider-minimal-structure.md` — Struttura minima dei ServiceProvider di modulo


# Struttura minima dei ServiceProvider di modulo

**Un provider di modulo dichiara solo identita' e posizione; il resto lo fa la base.** Aggiungere `boot()` o `register()` e' ammesso solo se c'e' logica propria.

## Il provider principale

```php
namespace Modules\Meetup\Providers;

use Modules\Xot\Providers\XotBaseServiceProvider;

class MeetupServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'Meetup';            // PascalCase, obbligatorio (vuoto => eccezione)
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;
}
```


### `stories/8.1-phpstan-l10-error-categorization-207.story.md` — BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)


# BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)

**Status**: COMPLETE (Analysis Phase)  
**Date**: 2026-10-06  
**Owner**: Claude Haiku 4.5 (Agent)  
**Parent Epic**: PHPStan Level 10 Systematic Resolution  


## Problem Statement

After resolving 25 errors in Phase 7, 207 errors remain across the Laravel monorepo at PHPStan L10 strict level. These errors are unstructured in bulk; without categorization, prioritization is impossible.

**Goal**: Categorize all 207 errors by module, error type, and pattern to identify:
1. High-impact quick wins
2. Root-cause families (not per-file symptoms)
3. Rational resolution sequence


## Analysis Output

### `stories/coverage-artifacts-gitignore-all-modules.story.md` — Story — artefatti generati fuori dai repository dei pacchetti


# Story — artefatti generati fuori dai repository dei pacchetti

## Perché

I report `tests/coverage-*.*`, gli archivi legacy in `docs/archive/` e le immagini in `docs/screenshots/` non appartengono alla superficie mantenuta dei pacchetti. Se restano tracciati aumentano il rumore nei diff, diventano obsoleti e mescolano evidenze temporanee con sorgenti e documentazione canonica.

## GitHub (tracciamento)

- Canon: [module_xot_fila5#150](https://github.com/laraxot/module_xot_fila5/issues/150)
- Chiusura TwentyOne: [theme_twentyone_fila5#9](https://github.com/laraxot/theme_twentyone_fila5/issues/9)
- Chiusura Two: [theme_two_fila5#2](https://github.com/laraxot/theme_two_fila5/issues/2)

## Acceptance criteria

- [x] Ogni modulo con `module.json` ignora esattamente `tests/coverage-*.*` nel p

### `testing.md` — Test: Pest, difese del database, architettura


# Test: Pest, difese del database, architettura

## Regole

1. **Solo Pest**, mai PHPUnit diretto ([ADR 0003](adr/0003-pest-as-test-runner.md)). I test stanno nel modulo che possiede il codice: `laravel/Modules/<Modulo>/tests/{Unit,Feature,Arch}`;
   non si aggiungono test in `laravel/tests/`. I test dell'applicazione e del tema stanno in `Modules/Meetup/tests` (suite `Project`, quella che blocca la CI:
   `vendor/bin/pest --testsuite=Project`); la suite `Modules` copre `Modules/*/tests/Unit` e `Modules/*/tests/Feature` (`laravel/phpunit.xml`).
2. **TestCase legato nel file**: ogni file di test dichiara `uses(TestCase::class);` (e non un `uses()->in()` nel `Pest.php` del modulo, che il runner root non
   carica). Cosi' i runner di radice e di modulo si comportano allo stesso modo e PHPSta

### `theme-assets-workflow.md` — Asset dei temi: build nel tema, symlink verso la document root


# Asset dei temi: build nel tema, symlink verso la document root

CSS e JavaScript del front office si modificano in
`laravel/Themes/<Tema>/resources`, si compilano nella cartella del tema e
producono asset in `laravel/Themes/<Tema>/public`. `public_html` è la document
root e non va cancellata né usata come destinazione di copie.

## Struttura

```text
laravel/Themes/<Tema>/resources  -> sorgenti
laravel/Themes/<Tema>/public     -> output Vite versionato
public_html/themes/<Tema>        -> ../../laravel/Themes/<Tema>/public
public_html/assets/<modulo>      -> ../../laravel/Modules/<Modulo>/public
```

I link sono relativi e si creano con `deploy.sh`,
`php artisan xot:theme-link` o `php artisan xot:module-link` (`--dry-run` per
controllare prima). Una cartella vera al posto del link viene
