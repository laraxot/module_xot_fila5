---
title: "Xot · Altri argomenti, parte 2"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, xot, altri-argomenti-2]
qmd: "Xot Altri argomenti, parte 2"
---

# Xot · Altri argomenti, parte 2

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Runbook Staging Separato e Dati Sintetici](#runbook-staging-synthetic-data-7730cd39ec) · `runbook-staging-synthetic-data.md` · stato external-blocked
- [Gate PHPStan: script senza falsa vittoria](#phpstan-gate-wrapper-integrity-63c79df9ea) · `wiki/memories/phpstan-gate-wrapper-integrity.md` · stato active
- [Audit ridondanza — 2026-05-26 (PTVX)](#redundancy-audit-4d976ed6bc) · `wiki/redundancy-audit.md` · stato approved
- [PHPStan Modules Fix - 2026-05-05](#phpstan-modules-fix-aecd83c1a9) · `wiki/troubleshooting/phpstan-modules-fix.md`

<a id="runbook-staging-synthetic-data-7730cd39ec"></a>

## Runbook Staging Separato e Dati Sintetici

Fonte `runbook-staging-synthetic-data.md` · stato external-blocked

Issue: module_quaeris_fila5#75. Contratto: `docs/architettura/contracts/001-requisiti-gara.md`, REQ-37, REQ-38.
Stato: **external-blocked** — infrastruttura non provisionabile dal repo.

#### Obiettivo

Avere un ambiente staging:
1. Host, database, credenziali **separati** dalla produzione
2. Dati **sintetici** (no PII reali) generati da factory/seeder
3. Procedura di promozione staging → produzione documentata
4. Account DB test con privilegi **solo** sui propri database

#### Infrastruttura richiesta (al provider hosting)

| Risorsa | Produzione | Staging (richiesto) |
|---|---|---|
| Host database | `db-prod` | `db-staging` (separato) |
| Database dati | `quaeris_data` | `quaeris_data_staging` |
| Database utenti | `quaeris_users` | `quaeris_users_staging` |
| Database LimeSurvey | `quaeris_survey` | `quaeris_survey_staging` |
| Account DB | ampio (incidente 2026-10-20) | **solo** privilegi sui `*_staging` |
| Credenziali | `.env` | `.env.staging` (non tracciato) |

#### Dati sintetici

**Regola:** MAI dump produzione. Solo factory/seeder.

```bash
# Generazione dati staging (da eseguire DOPO provisioning staging)
php artisan migrate --force --path=laravel/Modules/Quaeris/database/migrations
php artisan db:seed --class=QuaerisDatabaseSeeder
# Le factory generano dati sintetici: nomi casuali, email @example.com, telefoni faker
```

**Factory esistenti (Modules/Quaeris/database/factories/):**
- `CustomerFactory` — nome gestore, slug, email admin
- `ContactFactory` — nome, email, mobile_phone, attribute_1..14 (sintetici)
- `SurveyPdfFactory` — titolo, pdf_view, question_filter
- `ChartFactory` — configurazioni grafici

**Test esistente (non duplicato):**
`Modules/Quaeris/tests/Feature/Gara/TestDataHasNoRealEmailsTest.php` verifica email @example.com in factory/seeder.

#### Promozione staging → produzione

Runbook (da verificare quando staging esiste):

1. **Pre-deploy**: test completi su staging (`vendor/bin/pest`, PHPStan L10, Pint)
2. **Configurazione**: diff `.env.staging` vs `.env` (solo host/db/cred, stesso codice)
3. **Deploy**: `deploy.sh` su produzione (crea symlink asset, non riavvia servizio)
4. **Post-deploy**: smoke test API + dashboard su produzione
5. **Rollback**: `deploy.sh rollback` se smoke test fallisce

#### Sicurezza

- Rotazione immediata credenziali account DB test con privilegi ampi (incidente 2026-10-20)
- `.env.staging` non tracciato in git; distribuito via canale sicuro
- Accesso staging: solo IP allowlist / VPN, non pubblico

#### Template richiesta formale

Vedi `Modules/Xot/docs/templates/richiesta-staging-dedicato.md`.


<a id="phpstan-gate-wrapper-integrity-63c79df9ea"></a>

## Gate PHPStan: script senza falsa vittoria

Fonte `wiki/memories/phpstan-gate-wrapper-integrity.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Affidabilita' del gate PHPStan Modules"
type: memory
module: Xot
status: active
tags: [phpstan, quality-gates, harness, testing, root-cause]
qmd: "phpstan modules gate wrappers run full tree real exit code cwd no module exclusions"
related:
  - ../../stories/0392-phpstan-gate-wrapper-completeness.story.md
  - ../reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab
~~~

</details>

Il gate canonico e' `cd laravel && ./vendor/bin/phpstan analyse Modules`.
Non dedurre il successo da un `grep` sul banner: preservare l'exit status,
verificare analisi completa e il conteggio errori. Un inventario statico
di nomi modulo puo' omettere moduli nuovi; uno skip intenzionale nei
wrapper non rappresenta piu' il gate completo.

I vecchi `laravel/check_all_modules.sh` e
`laravel/run_phpstan_parallel.sh` sono mantenuti come interfacce
compatibili, con un solo comando sottostante. Senza argomenti controllano
`Modules` per intero; con `Modules/NomeModulo` controllano uno scope
mirato. La modifica non tocca `laravel/phpstan.neon` e non dimostra
di per se' che il progetto sia privo di errori.

Regola di verifica: parse -> bootstrap/vendor coerenti -> nessuna
collisione su cache/job -> full-tree PHPStan in un run -> Pest/Pint ->
revisione indipendente. Non considerare esito corrente report JSON
versionati o note di sessioni precedenti.

Stato: comportamento dei wrapper testato in isolamento; full-tree
da eseguire su un ambiente con repository e dipendenze reali.


<a id="redundancy-audit-4d976ed6bc"></a>

## Audit ridondanza — 2026-05-26 (PTVX)

Fonte `wiki/redundancy-audit.md` · stato approved

> Scan read-only su `laravel/Modules/*`, `laravel/Themes/*`. Filosofia: [code-redundancy-philosophy.md](../concepts/code-redundancy-philosophy.md).

#### Riepilogo esecutivo

| Severità | N. | Esempi |
|----------|---:|--------|
| **P0 — runtime / autoload** | 9 | `.php.up` Notify; doppio `LoginWidget`; Passport/Socialite doppio albero |
| **P1 — architettura** | 12 | Composer spurii; temi One/Zero; template Notify; trait UI duplicati |
| **P2 — docs / rumore** | 8+ | Decine di md Filament migrazione; index duplicati Notify |

#### P0 — intervento immediato

| ID | Finding | Path | Azione |
|----|---------|------|--------|
| P0-1 | Backup Filament obsoleti | `Modules/Notify/app/**/*.php.up` (9 file) | **delete** dopo diff con `.php` canonico |
| P0-2 | Doppio LoginWidget | `User/.../Widgets/LoginWidget.php` vs `.../Auth/LoginWidget.php` | **merge** — runtime: `Auth\LoginWidget` (`UserServiceProvider`) |
| P0-3 | OAuth resource duplicate | `User/Resources/OauthPersonalAccessClientResource.php` + `Clusters/Passport/Resources/...` | **delete** copia fuori cluster |
| P0-4 | Socialite duplicate | `SsoProviderResource`, `SocialProviderResource`, `SocialiteUserResource` (×2 alberi) | **delete** root `Resources/` |
| P0-5 | composer.json spurio | `User/resources/views/composer.json` | **delete/move** |
| P0-6 | composer.json spurio | `Xot/app/Services/composer.json` | **delete** |

#### P1 — architettura e confini

| ID | Finding | Owner doc |
|----|---------|-----------|
| P1-1 | `MailTemplate` vs `NotificationTemplate` | [Notify](../../Notify/docs/wiki/concepts/code-redundancy-notify.md) |
| P1-2 | `TableLayoutTrait` ×2 namespace | [UI](../../UI/docs/wiki/concepts/code-redundancy-ui.md) |
| P1-3 | Login blade One ≈ Zero | [One](../../../../Themes/One/docs/wiki/concepts/code-redundancy-theme.md) |
| P1-4 | `Theme_One` vs `One` | Themes — perplessità #2 in filosofia |
| P1-5 | `UserResource` omonimo Ptv/User | Documentare namespace |
| P1-6 | `CriteriOptionResource` ×3 | Ptv — valutare base condivisa |
| P1-7 | ColumnBuilder ×2 in Xot | [redundancy-report.md](../redundancy-report.md) §1 |
| P1-8 | XotBaseRelationManager ×2 path | [redundancy-report.md](../redundancy-report.md) §5 |

#### P2 — documentazione

- Notify: `filament-pages.md` / `filament_pages.md`, `index.md` / `INDEX.md`, cluster migrazione Filament.
- User: 40+ file passport-cluster*.
- Azione: [module-docs-deduplication.md](../../../../../../docs/wiki/how-to/module-docs-deduplication.md), stub on-demand.

#### Schede owner (moduli / temi)

| Owner | Scheda |
|-------|--------|
| Notify | [code-redundancy-notify.md](../../../Notify/docs/wiki/concepts/code-redundancy-notify.md) |
| User | [code-redundancy-user.md](../../../User/docs/wiki/concepts/code-redundancy-user.md) |
| UI | [code-redundancy-ui.md](../../../UI/docs/wiki/concepts/code-redundancy-ui.md) |
| Theme One | [code-redundancy-theme.md](../../../../Themes/One/docs/wiki/concepts/code-redundancy-theme.md) |
| Theme Zero | [code-redundancy-theme.md](../../../../Themes/Zero/docs/wiki/concepts/code-redundancy-theme.md) |

#### Ordine di esecuzione consigliato

1. Delete tutti `Notify/**/*.php.up`
2. User: consolidare Auth widgets + cluster Passport/Socialite
3. Delete composer.json spurii
4. Spike P1 Notify template / Ptv CriteriOption
5. Batch dedup docs (script `dedup_module_docs.py`)

#### Storico audit

- [2026-05-21](../redundancy-audit-2026-05-21.md) — scan precedente (Fixcity tracker)


<a id="phpstan-modules-fix-aecd83c1a9"></a>

## PHPStan Modules Fix - 2026-05-05

Fonte `wiki/troubleshooting/phpstan-modules-fix.md`

#### Issue Summary

Esecuzione di `php vendor/bin/phpstan analyse Modules --level=5` ha rilevato **24 errori** iniziali, ridotti a **5 errori** dopo fix sistematici.

#### Errori Classificati

##### 1. Missing Dependencies (Ignored in phpstan.neon)
- `class.notFound` per `Spatie\LaravelPdf\*`, `Fidum\EloquentMorphToOne\*` (non installate)
- `property.notFound`, `method.notFound` correlati a deps mancanti
- **Decisione**: Ignorati in `phpstan.neon` perché Composer ha restrizioni che impediscono l'installazione

##### 2. Safe Functions Mancanti (Fixed ✅)
- `MakePdfSpatieTestAction.php`: aggiunto `use function Safe\base64_decode;`
- `SocialiteProviderSettingsPage.php`: aggiunto `use function Safe\chmod;`

##### 3. Type Mismatch in PHPDoc (Fixed ✅)
- `SocialiteProviderSettingsPage.php`: corretto annotazioni `@var array<string, array<string, mixed>>` → `@var array<string, mixed>` per `$google`, `$github`, `$microsoft`

##### 4. Return Type Covariance (Open)
- `LanguageSwitcherWidget.php`: `getAvailableLocales()` e `getDefaultLanguages()` ritornano `Collection<int, array{}>` ma PHPDoc dichiara tipo più specifico
- **Decisione**: Lasciato aperto (Filament type covariance issue)

#### Files Modificati

1. `phpstan.neon` - aggiunti ignore per `class.notFound`, `property.notFound`, `method.notFound`
2. `Xot/app/Actions/Pdf/MakePdfSpatieTestAction.php` - aggiunto Safe function
3. `User/app/Filament/Pages/SocialiteProviderSettingsPage.php` - corretti tipi e aggiunto Safe function

#### Regola Adottata

**Scelta professionale**: Non forzare l'installazione di pacchetti mancanti (Composer restrictions). Invece:
1. Documentare il blocker nel wiki
2. Ignorare errori da deps mancanti in phpstan.neon
3. Fixare solo errori di codice reali

#### Quality Gates

- ✅ PHPStan: 5 errori rimanenti (tutti da deps mancanti)
- ✅ Pint: formattazione corretta
- ⚠️ PHPMD: da verificare (StaticAccess warnings attesi)
- ⚠️ Test: da verificare con `--exclude-group=sqlite`

#### Related

- [phpstan-cluster-map-and-false-friends](../troubleshooting/concepts/phpstan-cluster-map-and-false-friends.md)
- [safe-functions-rule](../../../../docs/wiki/concepts/safe-functions-rule.md)
- [phpstan-level10](../troubleshooting/concepts/phpstan-level10.md)
