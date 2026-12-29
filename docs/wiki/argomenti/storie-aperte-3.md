---
title: "Xot · Story aperte, parte 3"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, xot, storie-aperte-3]
qmd: "Xot Story aperte, parte 3"
---

# Xot · Story aperte, parte 3

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [PHPStan Modules zero — swarm Quick Flow](#0438-phpstan-modules-zero-swarm-e849f1b7cb) · `stories/0438-phpstan-modules-zero-swarm.story.md` · stato done
- [prompts-standing-order-alignment-phpstan-wave](#0439-prompts-standing-order-alignment-phpstan-wave-05358ba9d5) · `stories/0439-prompts-standing-order-alignment-phpstan-wave.story.md` · stato review
- [Collisioni: riscrivere il file completo, non scegliere un lato](#0441-collision-rewrite-complete-files-fe27cd10bf) · `stories/0441-collision-rewrite-complete-files.story.md` · stato in-progress
- [Story — harness: ADR e contratti verificabili in ogni pacchetto](#0442-harness-adr-e-contratti-in-ogni-pacchetto-db49941125) · `stories/0442-harness-adr-e-contratti-in-ogni-pacchetto.story.md` · stato review
- [Gate Modules: PHPStan, Pint, revisione](#0445-gate-phpstan-pint-modules-zero-0b9feb78d5) · `stories/0445-gate-phpstan-pint-modules-zero.story.md` · stato review
- [Due check, un solo valore, due verdetti opposti](#0550-una-regola-sola-sui-destinatari-e-la-conservazione-misurata-dfd9d6e0c5) · `stories/0550-una-regola-sola-sui-destinatari-e-la-conservazione-misurata.story.md` · stato review
- [La disponibilita' si dichiara in percentuale, la penale si paga in giorni](#0551-i-giorni-di-fermo-sono-l-unita-della-penale-a2b3c2d49c) · `stories/0551-i-giorni-di-fermo-sono-l-unita-della-penale.story.md` · stato review
- [SLA e continuita': riconciliare le caselle con il codice](#0761-sla-continuita-riconciliare-le-caselle-con-il-codice-069c225a5e) · `stories/0761-sla-continuita-riconciliare-le-caselle-con-il-codice.story.md` · stato review
- [Il controllo di configurazione del backup si registra una volta sola](#0828-il-controllo-backup-si-registra-una-volta-sola-69d3564020) · `stories/0828-il-controllo-backup-si-registra-una-volta-sola.story.md`
- [Avvisi di continuita' in produzione: tre guasti che non hanno sintomo](#210-avvisi-di-continuita-tre-guasti-senza-sintomo-6ab39449ca) · `stories/210-avvisi-di-continuita-tre-guasti-senza-sintomo.story.md` · stato review
- [Pull del 17/12: la root ha la versione piu' recente, moduli e bashscripts riallineati senza merge](#4100-pull-del-17-12-root-piu-recente-moduli-e-bashscripts-riallineati-bfc5df16dd) · `stories/4100-pull-del-17-12-root-piu-recente-moduli-e-bashscripts-riallineati.story.md` · stato review
- [I gemelli Resolve tornati accanto ai Get: un solo nome per classe](#4105-gemelli-resolve-tornati-accanto-ai-get-cd9fa6ad2b) · `stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md` · stato review
- [Audit PHPStan Modules e correzione warning PHP e conflitti bashscripts](#6030-phpstan-modules-audit-e-conflitti-bashscripts-9596fa8a97) · `stories/6299-phpstan-modules-audit-e-conflitti-bashscripts.story.md` · stato in-progress
- [Docblock delle Action: lo scopo reale al posto dei rimandi morti](#6032-docblock-azioni-scopo-reale-al-posto-dei-rimandi-morti-6e9137c6e5) · `stories/6032-docblock-azioni-scopo-reale-al-posto-dei-rimandi-morti.story.md` · stato review
- [Il PHPDoc di id dichiara il tipo che il cast restituisce davvero](#6034-id-phpdoc-coerente-col-cast-0ed6ce4e6d) · `stories/6300-id-phpdoc-coerente-col-cast.story.md` · stato review
- [BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)](#8.1-phpstan-l10-error-categorization-207-3c534f8657) · `stories/8.1-phpstan-l10-error-categorization-207.story.md` · stato active
- [Manuali d'uso per attori di moduli e temi](#actor-user-manuals-1118b9513b) · `stories/actor-user-manuals.story.md` · stato complete
- [Story: No standalone Livewire, usare Filament widget](#adr-0008-no-standalone-livewire-widgets-10bdc8d195) · `stories/adr-0008-no-standalone-livewire-widgets.story.md` · stato accepted
- [Story: Bootstrap provider registry — composer.json driven](#adr-0009-bootstrap-provider-registry-756362ed2b) · `stories/adr-0009-bootstrap-provider-registry.story.md` · stato accepted
- [Story: @contract docblock reference on Actions — ADR 0011](#adr-0011-contract-docblock-reference-189967f3ab) · `stories/adr-0011-contract-docblock-reference.story.md` · stato accepted
- [Story — audit qualità del modulo Xot](#audit-qualita-44f15ee50e) · `stories/audit-qualita.story.md` · stato review
- [Collisioni: riscrivere il file completo, non scegliere un lato](#collision-rewrite-complete-files-898ad285f6) · `stories/collision-rewrite-complete-files.story.md` · stato in-progress
- [Epic: Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)](#docs-100-fleet-merge-45a023bc18) · `bmad/stories/docs-100-fleet-merge.story.md` · stato in-progress
- [Story — harness: ADR e contratti verificabili in ogni pacchetto](#harness-adr-e-contratti-in-ogni-pacchetto-ed07a3ab0c) · `stories/harness-adr-e-contratti-in-ogni-pacchetto.story.md` · stato review
- [Issue #118 — Pagina profilo e MFA](#issue-118-profilo-mfa-6f1f0e84a0) · `stories/issue-118-profilo-mfa.story.md` · stato in-progress
- [Issue #167 — Storico health e prova di disponibilità 99,5%](#issue-167-health-history-and-uptime-evidence-9cbd1080a0) · `stories/issue-167-health-history-and-uptime-evidence.story.md` · stato external-blocked
- [Issue #73 — Backup giornaliero con conservazione di 24 mesi (REQ-31/32)](#issue-73-backup-24-mesi-c15e47771d) · `stories/issue-73-backup-24-mesi.story.md` · stato external-blocked
- [Story — Staging separato: il check non dichiara isolato cio' che non ha verificato](#issue-75-staging-check-fail-closed-2137a84043) · `stories/issue-75-staging-check-fail-closed.story.md` · stato implemented-local
- [Issue #75 — Staging separato e dati sintetici](#issue-75-staging-synthetic-data-bdc1dc5d1c) · `stories/issue-75-staging-synthetic-data.story.md` · stato external-blocked
- [Issue #75 — Staging separato e dati di test senza dati personali](#issue-75-staging-e8d5baec37) · `stories/issue-75-staging.story.md` · stato external-blocked
- [Story — Security hardening e tracciabilità degli accessi](#issue-76-security-hardening-e490b365de) · `stories/issue-76-security-hardening.story.md` · stato in-progress
- [STORY PHPStan cleanup Xot/app (gruppo Xot_app)](#phpstan-cleanup-xot-app-0545af3c24) · `stories/phpstan-cleanup-xot-app.story.md` · stato done
- [PHPStan Modules a zero: lane Xot](#phpstan-modules-zero-remediation-37d6db3f4f) · `stories/phpstan-modules-zero-remediation.story.md` · stato review
- [bashscripts e .claude fuori dal versionamento del root, ADR conformi](#root-untrack-bashscripts-and-claude-f0acad2e0a) · `stories/root-untrack-bashscripts-and-claude.story.md` · stato in-progress
- [Sync del 2026-11-19: riparazione e prevenzione](#sync-unrelated-histories-repair-a4f22023a7) · `stories/sync-unrelated-histories-repair.story.md` · stato in-progress

<a id="0438-phpstan-modules-zero-swarm-e849f1b7cb"></a>

## PHPStan Modules zero — swarm Quick Flow

Fonte `stories/0438-phpstan-modules-zero-swarm.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "PHPStan Modules zero — swarm Quick Flow"
type: story
module: Xot
epic: quality/phpstan
story_id: phpstan-modules-zero-swarm
slug: phpstan-modules-zero-swarm
status: done
# supersedes: campagne phpstan-modules-swarm-session / remediation come SSoT attiva Quick Flow
# linked_from: docs/sprint-status.yaml Xot/phpstan-modules-zero-swarm; phpstan-zero-errors-modules.story.md
# user_verbatim: "esegui cd laravel && ./vendor/bin/phpstan analyse Modules e sistema tutte le segnalazioni" + swarm+BMAD+second brain+handoff 5 sezioni
track: quick-flow
qmd: "phpstan analyse Modules zero swarm source-first mixed last resort flock max-3 pest gate parallel bmad"
related:
  - ./phpstan-zero-errors-modules.story.md
  - ./phpstan-modules-remediation.story.md
  - ./phpstan-modules-swarm-session.story.md
  - ./5.260-phpstan-modules-current-remediation.story.md
  - ./phpstan-modules-swarm-random.story.md
  - ../00-index.md
  - ../../../../../../bashscripts/ai/wiki/memories/phpstan-modules-zero.md
  - ../../../../../../bashscripts/ai/wiki/memories/phpstan-host-saturation-max-three.md
  - ../../../../../docs/sprint-status.yaml
~~~

</details>

Testo uguale o quasi a [PHPStan Modules zero — swarm Quick Flow](storie-aperte-0042-0275.md#0259-phpstan-modules-zero-swarm-d057b6952a). Originale: `git cat-file -p 8a57bff57fa01f2fdf2f82a24795319a0dbe706d`.


<a id="0439-prompts-standing-order-alignment-phpstan-wave-05358ba9d5"></a>

## prompts-standing-order-alignment-phpstan-wave

Fonte `stories/0439-prompts-standing-order-alignment-phpstan-wave.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Prompt bashscripts — allineamento standing order (wave PHPStan)"
type: story
module: Xot
status: review
created: 2026-11-16
updated: 2026-11-23
tags: [bmad, prompts, standing-order, phpstan, pest, public_html, second-brain]
qmd: "prompts standing order alignment phpstan wave BMAD second brain swarm pest public_html mixed anti-thrashing"
related:
  - ./docs-prompts-reorganization.story.md
  - ./0431-docs-md-filename-date-debt.story.md
  - ./operational-prompts-standing-order-alignment.story.md
~~~

</details>

Testo uguale o quasi a [prompts-standing-order-alignment-phpstan-wave](storie-aperte-0042-0275.md#0249-prompts-standing-order-alignment-phpstan-wave-99ef88e75b). Originale: `git cat-file -p 3a4bbf9c0ed1d812ea9b00a77bfeed4ed901a0f4`.


<a id="0441-collision-rewrite-complete-files-fe27cd10bf"></a>

## Collisioni: riscrivere il file completo, non scegliere un lato

Fonte `stories/0441-collision-rewrite-complete-files.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Collisioni: riscrivere il file completo, non scegliere un lato"
type: story
module: Xot
status: in-progress
created: 2026-11-06
updated: 2026-11-06
owner: Xot (tooling e regole trasversali; i file toccati appartengono ai moduli indicati)
tags: [merge-collisions, rewrite, bmad, multi-agent, docs-organization]
related:
  - ../bmad/stories/merge-marker-fleet-residue.story.md
  - ../stories/0430-merge-conflict-resolution-fleet-swarm.story.md
  - ./dcp-201-nomi-dei-file-md-senza-date-e-senza-suffissi.story.md
  - ./phpstan-modules-zero-errors.story.md
  - ../../../../../docs/wiki/how-to/git-merge-marker-sweep.md
~~~

</details>

Testo uguale o quasi a [Collisioni: riscrivere il file completo, non scegliere un lato](storie-aperte-0042-0275.md#0181-collision-rewrite-complete-files-4a42b3e51a), [Collisioni: riscrivere il file completo, non scegliere un lato](storie-aperte-0276-0437.md#0376-collision-rewrite-complete-files-ff7fc938ed). Originale: `git cat-file -p 2b13ee286dde424a9f1f93ea451874851390716f`.


<a id="0442-harness-adr-e-contratti-in-ogni-pacchetto-db49941125"></a>

## Story — harness: ADR e contratti verificabili in ogni pacchetto

Fonte `stories/0442-harness-adr-e-contratti-in-ogni-pacchetto.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Harness: ADR e contratti verificabili in ogni modulo e tema"
type: story
module: Xot
status: review
created: 2026-11-24
updated: 2026-11-24
tags: [harness, adr, contracts, guard, bmad, second-brain, ecc]
qmd: "story harness adr contracts ogni modulo tema guard lessons invarianti group pest laravelday workshop"
related:
  - ../adr/agent-harness.md
  - ../concepts/agent-harness-guide.md
  - ../rules/action-behavioral-contract.md
~~~

</details>

Testo uguale o quasi a [Story — harness: ADR e contratti verificabili in ogni pacchetto](storie-aperte-0042-0275.md#0190-harness-adr-e-contratti-in-ogni-pacchetto-38d902fe00). Originale: `git cat-file -p 49c79841e939eec58eb41f04d59ff7b25cc84e9f`.

Righe presenti solo qui:


**GitHub (tracciamento)**

  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/0442-harness-adr-e-contratti-in-ogni-pacchetto.story.md`


<a id="0445-gate-phpstan-pint-modules-zero-0b9feb78d5"></a>

## Gate Modules: PHPStan, Pint, revisione

Fonte `stories/0445-gate-phpstan-pint-modules-zero.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Gate Modules: PHPStan 0 sul neon ufficiale, Pint 28 file, rischio cross-progetto in BaseUser"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
related:
  - ./0414-phpstan-modules-zero-safe-traits.md
  - ../../../../../bashscripts/docs/prompts/quality-gates.md
qmd: "story Xot 0445 gate phpstan analyse Modules zero neon ufficiale tmpDir svuotato internal error NotAnalysedTraitRule file rimosso pint 28 file single_line_empty_body classi anonime // ... BaseUser restaurant::admin SecurityCriticalPathsTest"
~~~

</details>

#### Context and Problem Statement

Marco: `phpstan analyse Modules` a zero alla radice, poi Pint, test e revisione critica. Primo run (9 errori in 3 test
architetturali nuovi) già chiuso dalle sessioni Xot 0413/0414/0415 mentre misuravo.

#### Decision Drivers

* Il gate vale solo sul neon di default con cache pulita (prompt `quality-gates.md`).
* Non toccare WIP altrui (file con mtime < 120 s o con lock).

#### Considered Options

* Rifare i fix già in corso altrove. Scartata.
* Misura ufficiale + chiusura dei gate rimasti (Pint) + revisione dei test toccati. **Scelta.**

#### Decision Outcome

- PHPStan: primo run interrotto da `Internal error: File …ResolvesPassportTokenUserRelation.php does not exist`
  (trait rimosso da 0414 a run in corso: conteggio nullo). Rilancio sul neon ufficiale, `/tmp/phpstan` svuotata con 0
  processi attivi: **`[OK] No errors`**, rc 0 (`laravel/storage/phpstan-runs/modules-official.txt`).
- Pint `--test Modules`: 28 file (braces/corpi vuoti, `single_quote`, righe vuote), tutti liberi e fermi da > 1,5 h.
  Applicato Pint + `// ...` nelle 21 classi anonime vuote (ADR Xot 0074). Nessun `php_unit_method_casing`.
  Diff ignorando gli spazi: solo struttura delle graffe. Commit in 10 moduli + root `6951a4715e`.
- Prompt migliorato: `quality-gates.md` documenta il caso «file rimosso a run in corso».

##### Consequences

* **Decisione per Marco:** `User/app/Models/BaseUser.php:296` (commit `d4ac1d5`, sync dal progetto ristorante)
  concede `canAccessPanel` a admin/super-admin sul pannello `restaurant::admin`. In PTVX è inerte (pannello
  inesistente) ma viola `SecurityCriticalPathsTest` («no foreign restaurant panel bypass»). Il modulo User è condiviso:
  toglierlo qui lo rompe nel progetto ristorante al prossimo sync. Proposta: regola nel progetto che la usa (override o
  config `user.panel_role_shortcuts`), non nel `BaseUser` condiviso.

##### Confirmation

- PHPStan Modules (neon ufficiale): `[OK] No errors`. Pint sui 28 file: passed. PHPStan sui 28 file: OK.
- Pest dei 22 test toccati su DB scratch (`pest-scratch-db.sh`): 141 passed, 15 failed, 4 skipped, 2 todo. Fallimenti
  non legati alla formattazione: 7 Ptv `SQLiteDatabaseDoesNotExist` (connessione sqlite nello scratch), Xot rate
  limit IP, Rating `BindingResolution`, Tenant `updated_at`, UI 4 (risoluzione URL blocchi), User 1 = il bypass sopra.

#### Secondo giro

- Primo run: `Application bootstrap failed` (`unexpected token "<<"`) da una Resource Progressioni durante un sync
  altrui; ricontrollato subito: nessun marker, lint pulito (stato transitorio). Rilancio sul neon ufficiale con cache
  svuotata: **0 errori**, rc 0.
- Pint `--test Modules`: **passed, 0 file**.
- Markdown con data nel nome: 6 → 0 (`docs-consolidation-2026-12.md` → `docs-consolidation.md` in Notify/User/Xot,
  ADR Xot 0045 aggiornato; story Ptv `0110-ripresa-compila1-pesi`, numero invariato; due analisi locali gitignored in
  `docs/wiki/analysis/`). Commit root `fdca4387a3`.
- Resta: `StoryFilenamesAreNumberedTest` rosso per numeri di story duplicati (Ptv 0119 e 0125, Notify), preesistente.


<a id="0550-una-regola-sola-sui-destinatari-e-la-conservazione-misurata-dfd9d6e0c5"></a>

## Due check, un solo valore, due verdetti opposti

Fonte `stories/0550-una-regola-sola-sui-destinatari-e-la-conservazione-misurata.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
title: "Due check, un solo valore, due verdetti opposti: e la conservazione a 24 mesi che nessuno misurava"
status: review
module: Xot
epic: gara-viveracqua-conformita
story_id: "550"
slug: una-regola-sola-sui-destinatari-e-la-conservazione-misurata
github_issue:
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/73'
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/167'
created: 2026-12-16
updated: 2026-12-16
repository: laraxot/module_quaeris_fila5
related:
  - ../../../app/Actions/Health/BackupConfigurationCheck.php
  - ../../../app/Actions/Health/GetContinuityAlertingProblemsAction.php
  - ../../../app/Checks/ContinuityAlertingCheck.php
  - ../../../tests/Unit/Health/BackupConfigurationCheckTest.php
  - ../../../../../../docs/qualita/audit/metodo-calcolo-disponibilita.md
qmd: "BACKUP_ALERT_EMAIL segnaposto dominio riservato localhost invalid conservazione 24 mesi keep_daily_backups_for_days delete_oldest_backups_when_using_more_megabytes_than MaximumAgeInDays RPO REQ-31 REQ-32 issue 73"
~~~

</details>

#### Context and Problem Statement

`backup.notifications.mail.to` e' l'indirizzo a cui arriva «il backup di stanotte e' fallito».
Lo guardavano **due** controlli di salute, con **due regole diverse**:

- `Modules/Xot/app/Checks/ContinuityAlertingCheck.php` lo passa a
  `GetContinuityAlertingProblemsAction`, che riconosce i domini riservati **per elenco** (RFC 2606 e
  6761): `example.com/.net/.org` con i loro sottodomini, piu' i TLD `.test`, `.example`, `.invalid`,
  `.localhost`, e anche il dominio nudo `localhost`;
- `Modules/Xot/app/Actions/Health/BackupConfigurationCheck.php` aveva una regola propria,
  `/@example\.(com|org|net)$/i`.

Misurato il 2026-12-16 sull'applicazione in esecuzione (ambiente `production`, check eseguito a
mano): sullo stesso valore `ops@ente.invalid` il primo diceva **errore** e il secondo **ok**. Idem
per `root@localhost`, per `ops@sub.example.com` e per qualunque indirizzo malformato, che la regex
non guardava affatto. La fixture «configurazione sana» del test usava proprio
`sistemi@enteprova.invalid`, cioe' un indirizzo che non recapita, per dire che la configurazione
andava bene.

Due verdetti opposti sono peggio di nessun verdetto: chi legge l'avviso del backup si ferma al piu'
indulgente, e il REQ-31 («RPO <= 24 ore») poggia su un allarme che nessuno riceve.

Accanto, due cose che il REQ-32 chiede e che **nessuno misurava**:

- la conservazione minima di **24 mesi** era solo un commento in `laravel/config/backup.php:166-174`.
  Abbassare `keep_daily_backups_for_days`, o mettere un tetto di spazio, viola il requisito in
  silenzio: il sintomo arriva il giorno in cui un gestore chiede un backup di venti mesi prima, e
  l'art. 11 delle Norme Tecniche da' **20 giorni** per produrre l'evidenza;
- `MaximumAgeInDays` di `monitor_backups` e' cio' che trasforma «il backup non gira piu'» in un
  allarme. A 1 sorveglia un RPO di 24 ore; a 7 il monitor dice «sano» per una settimana di backup
  mancati, cioe' per un RPO di sette giorni.

#### Decision Drivers

- Una regola, un proprietario: chi decide se un destinatario recapita e' una classe sola.
- Un requisito non misurato non e' un requisito: e' un commento.
- Il check legge **solo** la configurazione, come prima: nessun disco, nessun database, nessuna rete.
- Fuori produzione resta `ok`: in sviluppo il disco locale e l'indirizzo di esempio sono la scelta
  giusta, e un check che fallisse sempre terrebbe `/health` a 503 togliendo al monitor esterno la
  capacita' di distinguere un guasto da una configurazione che non lo riguarda.

#### Decision

1. `GetContinuityAlertingProblemsAction::problemiIndirizzi()` diventa **pubblica** ed e' l'unico
   posto in cui si decide se un destinatario di avviso recapita. `BackupConfigurationCheck` la
   chiama; la regex se ne va.
2. `BackupConfigurationCheck::retentionProblems()` misura la conservazione dalla strategia di
   pulizia. I periodi di `DefaultStrategy` sono **consecutivi**, non sovrapposti (verificato in
   `vendor/spatie/laravel-backup/src/Tasks/Cleanup/Strategies/DefaultStrategy.php`,
   `calculateDateRanges()`: `weekly` parte dalla fine di `daily`, `monthly` dalla fine di `weekly`, e
   `removeBackupsOlderThan($yearly->endDate())` cancella tutto cio' che e' piu' vecchio della somma).
   Oltre `keep_all` + `keep_daily` pero' resta **un backup a settimana**, poi uno al mese: siccome il
   REQ-32 chiede «backup almeno giornaliero … con conservazione minima di 24 mesi», la copertura che
   conta e' quella **giornaliera**, e la soglia e' 730 giorni.
3. Lo stesso metodo segnala il tetto di spazio
   (`delete_oldest_backups_when_using_more_megabytes_than`): con un valore positivo la pulizia
   cancella i piu' vecchi appena lo spazio si riempie, prima dei 24 mesi; con **0**
   `DefaultStrategy::shouldRemoveOldestBackup()` e' sempre vero e resta solo il backup piu' recente.
4. `BackupConfigurationCheck::recoveryPointProblems()` pretende `MaximumAgeInDays <= 1` su ogni
   monitor, e segnala sia la sua assenza sia l'assenza di `monitor_backups`.

#### Consequences

- Un indirizzo di avviso che non recapita fa fallire **entrambi** i check, con lo stesso motivo.
- La configurazione del repository continua a passare: 7 + 730 = 737 giorni di giornalieri, nessun
  tetto di spazio, `MaximumAgeInDays` a 1. Il check non cambia il verdetto di oggi; impedisce che
  cambi domani senza che nessuno se ne accorga.
- Il messaggio unito non esce piu' con il doppio punto: i problemi che arrivano dall'azione hanno
  gia' il punto finale, quelli del check no.
- Restano fuori dal codice, e vanno **ottenuti**, non implementati: bucket in UE con credenziali
  (oggi la destinazione e' locale), password dell'archivio custodita fuori dal bucket, indirizzo vero
  in `BACKUP_ALERT_EMAIL`, primo backup di produzione con evidenza.

#### Verifiche

- `./vendor/bin/phpstan analyse Modules/Xot/app/Actions/Health Modules/Xot/app/Checks
  Modules/Xot/tests/Unit/Health` → `[OK] No errors`.
- `php artisan about --only=environment` → l'applicazione si avvia (e' il controllo che il
  2026-12-15 ha scoperto il doppio `ContinuityAlertingCheck` che impediva il boot).
- `./vendor/bin/pint --dirty` sui file toccati.
- Le sette regole provate **eseguendo il check sull'applicazione avviata**, una configurazione per
  volta: indirizzo `.invalid`, `root@localhost`, indirizzo malformato, 37 giorni di giornalieri,
  tetto a 5000 MB, tetto a 0, strategia assente, `MaximumAgeInDays` a 7, `health_checks` vuoto,
  `monitor_backups` vuoto. Ciascuna produce il proprio messaggio.
- **Pest non e' eseguibile in questo ambiente**: esce 0 senza stampare nessun risultato (story 225).
  I test aggiunti a `BackupConfigurationCheckTest.php` non sono stati visti passare da un runner.


<a id="0551-i-giorni-di-fermo-sono-l-unita-della-penale-a2b3c2d49c"></a>

## La disponibilita' si dichiara in percentuale, la penale si paga in giorni

Fonte `stories/0551-i-giorni-di-fermo-sono-l-unita-della-penale.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
title: "La disponibilita' si dichiara in percentuale, la penale si paga in giorni"
status: review
module: Xot
epic: gara-viveracqua-conformita
story_id: "551"
slug: i-giorni-di-fermo-sono-l-unita-della-penale
github_issue:
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/167'
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/171'
created: 2026-12-16
updated: 2026-12-16
repository: laraxot/module_quaeris_fila5
related:
  - ../../../app/Actions/Health/GetAvailabilityByDowntimeIntervalsAction.php
  - ../../../tests/Unit/Health/GetAvailabilityByDowntimeIntervalsActionTest.php
  - ../../../../../../docs/qualita/audit/metodo-calcolo-disponibilita.md
  - ../../../../../../docs/qualita/audit/maintenance-log.md
qmd: "art 12 penale 30 euro giorno naturale consecutivo non fruibilita counted_downtime_days disponibilita 99,5% REQ-29 controdeduzioni 5 giorni evidenze 20 giorni issue 167"
~~~

</details>

#### Context and Problem Statement

Il metodo di calcolo del 99,5% era scritto e provato
(`docs/qualita/audit/metodo-calcolo-disponibilita.md`, `GetAvailabilityByDowntimeIntervalsAction`), e
restituiva percentuale, secondi di fermo contato, secondi esclusi. Manca il resto della frase del
contratto.

L'**art. 12 delle Norme Tecniche** (`docs/architettura/contracts/viveracqua/norme-tecniche.md:282-294`) prevede
«30 € per ogni giorno naturale e consecutivo» di non fruibilita' della piattaforma, applicabile dopo
contestazione scritta con **5 giorni** per le controdeduzioni. L'**art. 11** (`:272-280`) da' **20
giorni naturali e consecutivi** per rendere disponibili le evidenze del rispetto degli SLA.

La percentuale e il giorno sono **due conti diversi sugli stessi intervalli, e uno non si ricava
dall'altro**: due fermi da un'ora in due giorni diversi valgono due giorni di penale esattamente come
due fermi da dodici ore, e la stessa percentuale annua puo' corrispondere a un giorno o a trenta.
Finche' il calcolatore restituiva solo secondi, in contraddittorio il numero di giorni si sarebbe
contato a mano, sotto i cinque giorni di scadenza.

#### Decision Drivers

- Le due unita' hanno due fonti contrattuali diverse (art. 6 e art. 12): si calcolano entrambe, dagli
  stessi intervalli, nello stesso punto.
- «Giorno naturale e consecutivo» e' un **giorno di calendario**, non un blocco di 24 ore.
- La lettura piu' stretta resta quella gia' scelta: il fermo che si conta e' quello al netto delle
  sole finestre davvero escludibili.
- Niente dato inventato: il calcolo e' puro, i numeri entrano dal report del monitor esterno, che non
  esiste ancora.

#### Decision

`GetAvailabilityByDowntimeIntervalsAction` restituisce anche `counted_downtime_days`:

- giorni di **calendario** distinti toccati dal fermo contato, nel fuso del periodo dichiarato
  (quello di `$periodStart`): un fermo dalle 23:30 alle 00:30 tocca **due** giorni;
- la fine dell'intervallo e' esclusa: un fermo che finisce alle 00:00:00 in punto non tocca il
  giorno dopo;
- il passo e' `P1D` e non 86.400 secondi, perche' nel giorno del cambio dell'ora un giorno di
  calendario dura 23 o 25 ore.

Per ottenerli il fermo contato si ricava **togliendo** le finestre escluse dagli intervalli
(`subtract()`) invece di sottrarre due totali (`overlapSeconds()`, rimosso): dagli intervalli che
restano escono sia i secondi sia i giorni, e i due numeri non possono divergere. Una finestra esclusa
in mezzo a un fermo lo spezza in due tronconi, e se i tronconi stanno in due giorni i giorni sono
due.

Nei documenti:

- `docs/qualita/audit/metodo-calcolo-disponibilita.md` guadagna la sezione «Le due unita' di misura», la
  tabella dei termini (20 giorni dell'art. 11, 5 giorni dell'art. 12) e i tre obblighi che ne
  discendono: intervalli nel report del monitor, comunicazione registrata **prima** della finestra,
  evidenze gia' esistenti prima della contestazione;
- `docs/qualita/audit/maintenance-log.md` dichiara a quale parametro del calcolo corrisponde ogni colonna, e
  guadagna la colonna «Escludibile dal 99,5%», che e' il verdetto da scrivere quando la manutenzione
  finisce e non dopo.

#### Consequences

- Dagli stessi intervalli escono ora il verdetto del REQ-29 (percentuale) e l'esposizione dell'art. 12
  (giorni). Il metodo non cambia: cambia che cosa si conserva e con che tempi lo si sa tirare fuori.
- `excluded_downtime_seconds` ora si ricava per differenza dai nuovi intervalli: i valori dei test
  gia' esistenti restano identici (verificato: 19 asserzioni su 19, comprese le sette precedenti).
- **Residuo di codice, fuori da questo perimetro**: il calcolatore non ha ancora un punto di
  ingresso. Misurato il 2026-12-16,
  `grep -rn GetAvailabilityByDowntimeIntervalsAction laravel --include=*.php` trova solo la classe e
  il suo test. Serve un comando in `Modules/Xot/app/Console/Commands/` che prenda il report del
  monitor e il registro delle manutenzioni e stampi percentuale, giorni e i due totali: senza, i
  cinque giorni delle controdeduzioni si spendono a scrivere il codice. Annotato anche nel documento
  di metodo.

#### Verifiche

- `./vendor/bin/phpstan analyse Modules/Xot/app/Actions/Health Modules/Xot/tests/Unit/Health` →
  `[OK] No errors`.
- Calcolo eseguito davvero, su 19 scenari (i 7 gia' nel test piu' i 12 nuovi), compresi il fermo a
  cavallo della mezzanotte, quello che finisce alle 00:00 in punto, il fermo spezzato da una finestra
  esclusa e il fermo che attraversa il passaggio all'ora legale del 28 marzo 2027 (3 giorni, 25 ore).
  Tutti attesi, nessuno divergente.
- `./vendor/bin/pint --dirty` sui file toccati.
- **Pest non e' eseguibile in questo ambiente** (story 225): i test aggiunti non sono stati visti
  passare da un runner.


<a id="0761-sla-continuita-riconciliare-le-caselle-con-il-codice-069c225a5e"></a>

## SLA e continuita': riconciliare le caselle con il codice

Fonte `stories/0761-sla-continuita-riconciliare-le-caselle-con-il-codice.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "SLA e continuita': riconciliare le caselle con il codice, e scrivere le richieste che non si implementano"
document_type: story
status: review
date: 2026-12-17
updated: 2026-12-17
module: Xot
issues:
  - laraxot/module_quaeris_fila5#167
  - laraxot/module_quaeris_fila5#168
  - laraxot/module_quaeris_fila5#169
  - laraxot/module_quaeris_fila5#170
  - laraxot/module_quaeris_fila5#171
  - laraxot/module_quaeris_fila5#172
  - laraxot/module_quaeris_fila5#190
  - laraxot/module_quaeris_fila5#62
  - laraxot/module_quaeris_fila5#73
  - laraxot/module_quaeris_fila5#75
related:
  - ../../../../docs/audit/richiesta-monitor-esterno-disponibilita.md
  - ../../../../docs/audit/canale-segnalazione-viveracqua.md
  - ../../../../docs/audit/metodo-calcolo-disponibilita.md
qmd: "sla continuita 167 168 169 170 171 172 190 62 73 75 monitor esterno disponibilita 99,5% richiesta preventivo canale segnalazione viveracqua ore lavorative scadenza incidente preflight blocked fatturazione actions"
~~~

</details>

#### Context and Problem Statement

Nove corsie notturne hanno corretto il codice; la mattina dopo il divario misurato era un
altro: **il codice e' spesso avanti rispetto al corpo delle issue**. Su questa corsia la
domanda vera era quante delle caselle aperte di SLA e continuita' fossero in realta' gia'
soddisfatte, e quante invece non siano implementabili per natura — perche' si ottengono per
iscritto da un fornitore o da una persona, non con un commit.

Il rischio da evitare era il contrario di quello di ieri: ieri sera sette chiusure proposte,
cinque sbagliate. Quindi: leggere tutte le caselle prima di dire qualunque cosa sullo stato,
e non proporre chiusure.

#### Decision Drivers

* Una casella gia' vera lasciata vuota fa leggere male la percentuale, e una casella spuntata
  senza evidenza e' peggio: in gara vale come una dichiarazione.
* «Non fattibile da qui, serve il preventivo X» e' un risultato, ma solo se scritto con
  precisione: a chi si manda, che cosa deve tornare, che cosa si rifiuta.
* Un calcolatore senza punto d'ingresso e' lavoro perso nel momento in cui serve (cinque
  giorni per le controdeduzioni, art. 12).
* Il perimetro della corsia: `Xot/app/Actions/{Backup,Health}`, `Xot/app/Checks`, `docs/audit`,
  `Geo`, `Quaeris/app/Actions/Territory`. Altre quattro corsie lavorano sullo stesso albero.

#### Considered Options

* Spuntare le caselle plausibili e aggiornare le percentuali dichiarate.
* Verificare ogni casella sul codice, spuntare solo quelle con evidenza riproducibile, e
  scrivere le richieste esterne come documenti pronti da inviare.
* Implementare i pezzi mancanti anche fuori perimetro, visto che il codice e' li'.

#### Decision Outcome

Chosen option: "verificare, spuntare solo con evidenza, e trasformare in documenti le voci che
si ottengono per iscritto", because su questo blocco la terza categoria pesa piu' delle altre:
delle 27 caselle aperte fra #167, #168, #169, #170, #171, #172, #73, #75 e #62, **una sola**
si e' rivelata gia' vera (il titolo di #62, gia' corretto da tempo), e tutte le altre sono
evidenze esterne o lavoro fuori perimetro.

- **#167**: nessuna casella spuntata. Il residuo di codice noto — il calcolatore di
  disponibilita' senza punto d'ingresso — **era gia' stato chiuso** da un'altra corsia
  (`xot:availability:calculate`, registrato: verificato in `php artisan list`), quindi non e'
  stato rifatto. Verificata invece la premessa della tabella 1: `/health` tocca davvero il
  database, perche' il result store configurato e' `EloquentHealthResultStore`
  (`config/health.php:24-32`); con uno store su file la stessa rotta non lo toccherebbe.
  Scritto `docs/qualita/audit/richiesta-monitor-esterno-disponibilita.md`: la tabella 1 diventa una
  richiesta di preventivo pronta da inviare, con la dichiarazione da far firmare, la tabella
  «cosa si rifiuta e perche'» e le quattro date da registrare. Dentro c'e' un dettaglio
  operativo che nessuno aveva scritto: `/health` ha `throttle:60,1`, quindi un monitor troppo
  frequente da un solo IP prende **429** e lo conterebbe come fermo del servizio.
- **#168**: nessuna casella spuntata. Scritto `docs/qualita/audit/canale-segnalazione-viveracqua.md`
  con le quattro domande da concordare, il modulo da allegare all'offerta e la mappa dei
  valori concordati sulle variabili `DR_*`. Misurato un residuo di codice **fuori perimetro**:
  `GetRestoreDeadlineByWorkingCalendarAction` sa calcolare la scadenza di una segnalazione
  datata, ma l'unico chiamante di produzione le passa `null, null`
  (`DisasterRecoveryReadinessCommand.php:86`), quindi durante un guasto la scadenza si calcola
  a mano. E' lo stesso difetto di #167 un livello piu' in la'.
- **#169, #170, #73, #75, #171, #172**: nessuna casella spuntata, tutte evidenze esterne.
  `bash bin/dr-preflight.sh` le nomina una per una e misura `FAIL=0 BLOCKED=8`: il repository
  prova tutto cio' che poteva provare.
- **#190**: il corpo non ha caselle, quindi non e' stato toccato; i quattro criteri sono stati
  misurati in commento e tre su quattro hanno gia' un comando (`quaeris:customer:retention`,
  `:anonymize`, `:attestation`), spenti di difetto per decisione del DPO. Poi, su segnalazione
  del coordinamento, i riferimenti normativi sono stati **riletti sul PDF** delle Norme
  Tecniche invece che sul riassunto in `docs/contracts/`, e una mia frase e' risultata
  imprecisa abbastanza da cambiare una conclusione: i 30 giorni dell'attestazione non partono
  dalla comunicazione di fine contratto ma «dalla conclusione delle operazioni di
  cancellazione» (art. 6.1), cioe' da un evento che la piattaforma produce lei stessa e di cui
  tiene l'evidenza — ed e' esattamente quello che
  `GenerateCustomerExitAttestationAction:154-168` fa gia'. Rettifica pubblicata nel thread.
  Dalla stessa rilettura: la cancellazione dell'art. 6.1 comprende «gli ambienti di produzione
  **e test** e le relative copie», quindi #172 e #75 non sono vicini di casa dell'exit, sono
  una sua precondizione.
- **#62**: spuntata la casella del titolo, gia' corretto. Rimisurato il blocco di
  fatturazione: ultima corsa 2026-12-16T21:49Z, job con `steps: []` in due secondi e
  l'annotazione sul pagamento. Segnalata una casella che non e' spuntabile come scritta
  (PHPStan e Pint su un modulo che da solo non ha `vendor/`): e' una decisione da scrivere,
  non una voce da implementare.

##### Consequences

* Good, because le due richieste esterne non sono piu' una frase in una issue ma due documenti
  che si mandano cosi' come sono, e che dicono anche che cosa **non** si accetta in risposta.
* Good, because l'unica casella spuntata lo e' con una prova ripetibile, e non sposta nessuna
  percentuale per simpatia.
* Bad, because su questo blocco il lavoro di codice possibile era gia' stato fatto da altre
  corsie: il valore di questo giro e' quasi tutto in documenti e misure, e un documento non
  rende disponibile una piattaforma.
* Neutral, because il residuo di #168 (comando per la scadenza di un incidente) resta aperto
  per chi avra' in perimetro i comandi di Quaeris: e' scritto nel documento e nel commento.

##### Confirmation

PHPStan sui file del perimetro (`Modules/Geo`, `Modules/Quaeris/app/Actions/Territory`,
`Modules/Xot/app/Actions/Health`, `Modules/Xot/app/Checks`, `Modules/Xot/app/Actions/Backup`,
`AvailabilityCalculateCommand.php`): sette errori trovati e chiusi in tre test di Geo, poi
`[OK] No errors` sui file toccati. Pint sui file espliciti: `passed`. L'applicazione fa il
boot: `php artisan list` elenca i comandi citati, quindi la registrazione dei check non e'
stata rotta. **Pest non e' eseguibile in questa corsia** (story 225): nessun esito di test e'
dichiarato qui, ne' nei commenti pubblicati.


<a id="0828-il-controllo-backup-si-registra-una-volta-sola-69d3564020"></a>

## Il controllo di configurazione del backup si registra una volta sola

Fonte `stories/0828-il-controllo-backup-si-registra-una-volta-sola.story.md`

Riferimento: laraxot/module_quaeris_fila5#73.

#### Context and Problem Statement

Il 17/12 `dev` non si avviava: Spatie Health lancia `DuplicateCheckNamesFound` su `BackupConfiguration`.
`GetHealthChecksAction` lo registrava in `execute()` (45e45eb4dd) e di nuovo in `continuityChecks()`
(22bb81d1dc): un merge ha unito due soluzioni alla stessa mancanza. L'errore capita nel boot, quindi ferma
pagine, comandi e code.

#### Decision Drivers

- Il commento nel file dice gia' che il controllo del backup sta in `continuityChecks()`.
- Deve restare registrato dove il backup e' configurato.

#### Considered Options

1. Togliere la registrazione in `execute()`.
2. Togliere quella in `continuityChecks()`.
3. Dare due nomi diversi.

#### Decision Outcome

Opzione 1: resta quella oraria, insieme agli altri controlli di sola configurazione.

#### Consequences

- Il controllo gira ogni ora e non a ogni giro.

#### Confirmation

PHPStan, che avvia l'applicazione, passa dopo la modifica e falliva prima. Pest non eseguito.


<a id="210-avvisi-di-continuita-tre-guasti-senza-sintomo-6ab39449ca"></a>

## Avvisi di continuita' in produzione: tre guasti che non hanno sintomo

Fonte `stories/210-avvisi-di-continuita-tre-guasti-senza-sintomo.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Avvisi di continuita' in produzione: tre guasti che non hanno sintomo"
type: story
status: review
module: Xot
epic: gara-viveracqua-conformita
story_id: "210"
slug: avvisi-di-continuita-tre-guasti-senza-sintomo
github_issue:
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/167'
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/73'
created: 2026-12-15
updated: 2026-12-15
repository: laraxot/module_quaeris_fila5
related:
  - ../../../app/Actions/Health/GetContinuityAlertingProblemsAction.php
  - ../../../app/Checks/ContinuityAlertingCheck.php
  - ../../../app/Actions/Health/GetHealthChecksAction.php
  - ../../../tests/Unit/Health/GetContinuityAlertingProblemsActionTest.php
  - ../../../../../../docs/qualita/audit/metodo-calcolo-disponibilita.md
qmd: "HEALTH_ALERT_EMAIL BACKUP_ALERT_EMAIL ops@example.com BACKUP_DISK_DRIVER local health check produzione destinatario avvisi REQ-29 REQ-31 issue 167 73"
~~~

</details>

#### Context and Problem Statement

REQ-29 (disponibilita' 99,5%) e REQ-31/32 (backup giornaliero, 24 mesi) poggiano entrambi su una catena
di avviso: un controllo fallisce, qualcuno lo viene a sapere, qualcuno interviene. Misurato oggi sul
codice di `dev`, la catena ha tre anelli ancora al valore di esempio:

- `laravel/config/health.php:79` → `env('HEALTH_ALERT_EMAIL', 'ops@example.com')`
- `laravel/config/backup.php:120` → `env('BACKUP_ALERT_EMAIL', 'ops@example.com')`
- `laravel/config/filesystems.php:77` → il disco `backup` e' `local` finche' `BACKUP_DISK_DRIVER` non
  vale `s3`

I tre valori **stanno fuori dal repository**: sono variabili d'ambiente del server. Nessun test del
codice puo' accorgersi che in produzione sono rimasti quelli di esempio, e nessuno dei tre guasti ha un
sintomo: un avviso che non recapita non produce niente da guardare, e un backup sul disco del server si
perde esattamente insieme al server che doveva coprire. Finora erano tre caselle non spuntate in due
issue, cioe' una cosa che qualcuno deve ricordarsi.

Dove si vedono quei valori? Solo nell'applicazione in esecuzione.

#### Decision Drivers

- un difetto che non ha sintomo va reso rumoroso, o non viene trovato mai
- il verdetto deve essere provabile senza applicazione e senza database (la CI dei due repository e'
  ferma per fatturazione, #62: un test che richiede l'ambiente oggi non gira da nessuna parte)
- in sviluppo `local` e `ops@example.com` sono la configurazione **giusta**: un controllo che fallisse
  sempre terrebbe `/health` a 503 e toglierebbe al monitor esterno la capacita' di distinguere un
  guasto da una configurazione che non lo riguarda
- `mixed` solo come ultima spiaggia; nessuna funzione che fa `return` per far contento l'analizzatore

#### Considered Options

- lasciare le tre caselle nelle issue e fidarsi della memoria di chi fa il rilascio
- un test del repository che legga `.env`: non puo' funzionare, i valori di produzione non sono qui
- un health check che in produzione guardi la configurazione viva, con il giudizio in un'azione pura

#### Decision Outcome

Chosen option: «health check + azione pura», perche' e' l'unico punto da cui i tre valori si vedono
davvero, e perche' il giudizio resta provabile senza ambiente.

- `Modules/Xot/app/Actions/Health/GetContinuityAlertingProblemsAction.php` — pura: riceve i tre valori e
  restituisce la lista dei problemi. Non legge configurazione, non tocca niente.
- `Modules/Xot/app/Checks/ContinuityAlertingCheck.php` — legge i tre valori dalla configurazione e,
  **solo in produzione**, chiede il verdetto all'azione. Fuori dalla produzione risponde `ok` con
  «fuori produzione».
- Registrato in `GetHealthChecksAction::execute()` con `->hourly()`: e' configurazione, non cambia da un
  minuto all'altro.

E' lo stesso schema di `GetDisasterRecoveryVerdictByMeasurementsAction` + `quaeris:dr:readiness`
(ADR Quaeris `0254-dr-readiness-fail-closed-12-ore-lavorative`): giudizio puro, accesso alla configurazione in
un punto solo.

Un indirizzo e' considerato non recapitabile quando e' vuoto, quando non e' un indirizzo, o quando il
dominio e' riservato agli esempi (RFC 2606 e 6761: `example.com/.net/.org`, `.test`, `.example`,
`.invalid`, `.localhost`). E' la stessa regola di
`Modules/Xot/tests/Unit/Docs/TestDataHasNoRealEmailsTest.php`, applicata all'opposto: li' vieta i domini
veri nelle fixture, qui vieta quelli finti in produzione.

##### Consequences

* Good, because tre caselle da ricordare diventano un check rosso sul pannello e su `/health`, e
  l'avviso lo da' la macchina invece che una lista.
* Good, because il verdetto si prova in 1,2 secondi senza applicazione: 19 casi, nessun database.
* Good, because l'ancora al dominio riservato prende anche `admin@quaeris.test`, che a colpo d'occhio
  sembra un indirizzo vero.
* Bad, because il check vede la configurazione, non la posta: un indirizzo vero ma con la casella piena,
  o un SMTP rotto, passa. Quel pezzo lo copre `SmtpCheck`, che e' gia' registrato.
* Neutral, because non sostituisce il bucket in UE ne' il primo backup di produzione (#73): dice solo,
  ad alta voce, che non ci sono.

##### Confirmation

```
$ cd laravel && ./vendor/bin/pest --test-directory=Modules/Xot/tests \
    Modules/Xot/tests/Unit/Health/GetContinuityAlertingProblemsActionTest.php --no-coverage
Tests: 19 passed (25 assertions)  Duration: 1.21s
```

Quattro dei 19 casi provano il contrario di quello che serve: `ops@example-srl.it`, `ops@testsrl.it`,
`ops@viveracqua.it` e `ops@example.com.gestore.it` **non** devono essere letti come riservati. Senza
quei casi, un'ancora sbagliata nell'espressione regolare avrebbe fatto fallire il check per un gestore
con un dominio vero, cioe' avrebbe prodotto il rumore che il check deve evitare.

#### More Information

Cosa resta, e a chi: gli indirizzi veri per `HEALTH_ALERT_EMAIL` e `BACKUP_ALERT_EMAIL` e il bucket S3
in UE con le sue credenziali li ha chi gestisce la produzione, non il repository. Il check non li
inventa: li pretende, e fino ad allora dice che mancano.


<a id="4100-pull-del-17-12-root-piu-recente-moduli-e-bashscripts-riallineati-bfc5df16dd"></a>

## Pull del 17/12: la root ha la versione piu' recente, moduli e bashscripts riallineati senza merge

Fonte `stories/4100-pull-del-17-12-root-piu-recente-moduli-e-bashscripts-riallineati.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-17
title: "Pull del 17/12: la root ha la versione piu' recente, moduli e bashscripts riallineati senza merge"
status: review
date: 2026-12-17
module: Xot
related:
  - ./0268-pull-del-15-12-remoti-riscritti-riallineati-file-per-file.story.md
  - ./0269-laravel-13-47-0-in-conflict-per-mcamara-localization.story.md
  - ../adr/0057-mode-change-mai-versionati.md
  - ../adr/0059-story-solo-in-docs-stories.md
qmd: "pull sync moduli root 17-12 first reset user xot bashscripts resuscitati graphify fast-forward update-ref read-tree"
~~~

</details>

#### Context and Problem Statement

Il 17/12 mattina la root era 0 commit avanti e 1292 indietro rispetto a `origin/dev`, con commit dal 15/12 17:47 al
17/12 09:46: Rat-Man 687, marco 355, Marco Xot 87, Claude 85, dependabot 70. Durante il lavoro ne sono arrivati altri.
Lo stato dei remoti era questo:

- 16 moduli piu' il tema Zero erano solo indietro, con i commit `.` del 16/12 di Marco Xot e marco76tv, merge con
  storie `first` e commit di `github-actions[bot]` "risolti marcatori";
- User e Xot erano stati riportati a un unico commit `first` (16/12 20:39), senza storia in comune con la locale;
- `bashscripts` era stato riscritto su una nuova radice, `e6541c1db3` (story 0055 di bashscripts: copie BMAD e pacchetti
  di terzi fuori dal tip, `.git` sotto 10 MB), seguita da `27ab111ca5` ("fuori dall'indice i file esclusi da
  .gitignore").

Prima del pull root e moduli coincidevano su ogni percorso condiviso. Come si allinea tutto agli ultimi commit senza
reintrodurre contenuti vecchi e senza cancellare file che servono in locale?

#### Decision Drivers

- Per ogni file vince la versione piu' recente; una cancellazione successiva e' anch'essa una versione.
- Si rispettano le rimozioni dal tracciamento: il file esce dall'indice ma resta sul disco.
- La storia della root e' continua e affidabile; quella dei moduli User/Xot e di bashscripts e' una fotografia di un disco.
- Niente merge commit nei moduli (decisione del 15/12, story 0268), niente commit ne' push automatici.

#### Considered Options

- Pull diretto: fast-forward dove possibile, merge con storie non correlate per User, Xot e bashscripts.
- Allinearsi ai remoti dei moduli, sovrascrivendo la root.
- Confrontare ogni percorso con la base comune (vecchia HEAD, identica in root e moduli) e decidere con la storia dei blob.

#### Decision Outcome

Opzione scelta: "confrontare ogni percorso con la base comune". Le prime due reintroducevano contenuti vecchi: 652 file
di `UI/docs/graphify/`, 557 file di bashscripts e 41 di Notify, Job, Activity e Media.

Classificazione (base = vecchia HEAD, uguale nei due lati):

- 1439 percorsi cambiati solo dalla root, 750 solo dal modulo, 657 da entrambi; 1242 sono solo-modulo (ignorati
  dalla root) e quasi tutti invariati;
- con la storia dei blob (`git log --raw -m` sui due intervalli nuovi e sulle storie vecchie, rami di backup compresi):
  0 conflitti veri e 0 contenuti nuovi presenti solo nei moduli;
- la root e' piu' recente in 2080 percorsi: 1370 cambiati solo li', 710 in cui la root aveva gia' visto la versione
  del modulo;
- 696 file che i moduli rimettono con blob vecchi restano fuori: UI 652 (`docs/graphify/`), Notify 31, Job 9,
  Activity 2, Media 2;
- 69 casi "blob gia' visto" sono cancellazioni vere della root: `08c6864938` (`docs/bmad/stories` confluisce in
  `docs/stories`, ADR 0059) e `0a5941f294` (una sola copia di `agents.md` per ambito);
- tra i percorsi solo-modulo c'e' un contenuto nuovo, preso: `UI/docs/phpstan-fixes.md` (link a `architecture.md`).
  Due sono resuscitati e mantengono la versione locale: `Lang/docs/wiki/commands/index.md` e
  `Notify/docs/ai-agents/split/tasks/index.md`.

Applicazione:

- root: `git merge --ff-only origin/dev`, da `c9b6b33d93` a `28c10189e0`. Il fast-forward ha sovrascritto due file
  ignorati presenti sul disco. `laravel/package-lock.json` ora e' tracciato (D56, module_quaeris#76); la vecchia copia
  locale (10/11) e' salvata a parte. `Notify/docs/visual-analysis-report.md` torna nella root con una riga di
  frontmatter in piu';
- moduli: `update-ref refs/heads/dev laraxot/dev` e `read-tree laraxot/dev`, con il disco invariato perche' ha gia'
  il contenuto della root. Per User e Xot prima c'e' il ramo `backup/dev-prima-allineamento-2026-12-17`;
- bashscripts: stesso metodo, con un ramo di backup. Dal remoto sono stati scritti 141 file nuovi o aggiornati
  (41 aggiunti, 100 modificati). Restano fuori 557 file con blob vecchi, che il riallineamento del 15/12
  (`3f093e92d2`) aveva tolto. Restano locali 7 script con un blob remoto vecchio. I 3544 file tolti dall'indice sono
  tutti ignorati dal nuovo `.gitignore` e restano sul disco: skill, comandi e agenti di `.claude` funzionano;
- `core.fileMode=false` in Setting, l'unico repo che aveva `true` (ADR 0057).

##### Consequences

- Good, because in ogni modulo un `git add -A` produce un albero identico a quello della root su tutti i percorsi che
  la root traccia: 0 differenze di contenuto e 0 file mancanti in tutti i 20 repository. Il commit dei moduli sara' un
  fast-forward su `laraxot/dev`.
- Good, because la storia locale sostituita da `first` resta nei rami di backup di User, Xot e bashscripts.
- Bad, because `git add -A` non toglie i file ignorati gia' presenti nell'indice. In UI, prima del commit, serve
  `git rm -r --cached docs/graphify` (652 file, ignorati da `UI/.gitignore:356`, gia' tolti il 15/12).
- Bad, because il vendor e' indietro rispetto al nuovo `composer.lock`: 58 pacchetti, fra cui `laravel/framework`
  13.46.0 -> 13.48.0, Symfony 8.2.2, browsershot e laravel-pdf da `dev-main` a tag stabili. Serve `composer install`.
- Bad, because la condizione della story 0269 si e' avverata: v13.48.0 contiene laravel/framework#62967. Dopo il
  `composer install` il `conflict` su 13.47.0 in `Xot/composer.json` si puo' togliere (lavoro separato).

##### Confirmation

- Verifica per modulo su un indice temporaneo (`GIT_INDEX_FILE` copiato, `add -A`, `ls-files -s`): albero identico
  alla root, 0 percorsi solo-modulo non ignorati dalla root.
- Tutti i 20 repository dei moduli e bashscripts: `dev` = `laraxot/dev` (0/0), nessun `MERGE_HEAD`.
- App: avvio ok (`artisan --version`, 437 comandi, 64 `filament:`/`geo:`/`quaeris:`/`xot:`).
- PHPStan: vedi la sezione "Allineamento e push".
- Pest: non eseguito in locale (database di test mancanti, vedi story 0268).

#### Verifica di allineamento (17/12, dopo il pull)

Rifatta con `fetch --all` su root, bashscripts, 19 moduli e Zero, confrontando quattro alberi per modulo: root `HEAD`,
root `origin/dev`, modulo `laraxot/dev` e disco (indice temporaneo, come sopra). La storia dei blob della root serve a
dire chi e' piu' recente.

- Disco = root `HEAD` in tutti i 20 repository: 0 differenze sui percorsi tracciati dalla root. Root pulita (solo
  questa story non tracciata).
- Moduli: `dev` = `laraxot/dev` in 19 su 20. Ogni differenza fra remoto del modulo e root e' la root piu' recente:
  blob del modulo gia' visto dalla root, file nuovi nella root, cancellazioni della root.
- Unica eccezione: Quaeris `laraxot/dev` e' 1 commit avanti, `0907f82` (marco, 17/12 11:21, "docs(roadmap): detail
  all 19 Viveracqua service lines"). Aggiunge 19 file in `roadmap/`, nella root del modulo, che la root non ha mai
  avuto. Il loro link `../roadmap.md` non esiste nel modulo: la pagina indice e' `docs/architettura/contracts/viveracqua/roadmap.md`
  nella root. In piu' la root del modulo ammette solo le cartelle dello scheletro, quindi la cartella va spostata in
  `docs/` (regola `module-root-hygiene`). Da decidere con chi l'ha scritto.
- Root: 0 avanti e 16 indietro su `origin/dev` (Rat-Man D78, D80-D84, Claude, merge #1067-#1069). Toccano Quaeris
  (102 percorsi), Geo 9, `.github` 5, Xot 3, `docs` 2, `bin` 1. Il fast-forward e' possibile.
- Il numero 0829 sembrava libero su `origin/dev` (l'ultima story Xot era la 0828), ma da 542 la sequenza e' globale:
  la 0829 c'era gia' in radice (`docs/stories/0829-residuo-bound-...`, 05:36 UTC). Questa story, aggiunta dopo
  (11:19 UTC, #1070), e' stata rinumerata 4100 il 17/12 (laraxot/module_quaeris_fila5#201).
- bashscripts: `dev` = `laraxot/dev`. Le 564 modifiche non staged sono quelle decise sopra: 557 file tolti e 7
  script locali piu' recenti. Il secondo remote `origin` (aurmich) e' fermo al 12/03 e non ha storia in comune. Nei
  moduli `origin` (aurmich) non esiste piu': `fetch` risponde "Repository not found".
- Ancora aperti: `UI/docs/graphify` (652 file) e' ancora nell'indice di UI. Il vendor ha 58 pacchetti diversi dal
  lock (`laravel/framework` 13.46.0, lock 13.48.0). Il `conflict` 13.47.0 resta in `Xot/composer.json:93`.

#### Allineamento e push (17/12, pomeriggio)

L'utente ha chiesto di riallineare il progetto, risolvere i conflitti e pubblicare moduli e root. Il remote `origin`
(aurmich) dei moduli e di bashscripts si ignora. Issue [#1070](https://github.com/laraxot/base_quaeris_fila5/issues/1070).

- Root: fast-forward da `28cb883858` a `1bf208f2f9` (115 commit, quasi tutti Rat-Man e Claude su Quaeris e `docs`).
- Quaeris: marco ha pubblicato 5 commit sul repo del modulo, `0907f82`..`a7e2543` (11:21-11:26). Contengono la roadmap
  Viveracqua (`roadmap.md` e `roadmap/` con 39 schede), la story `roadmap-viveracqua-operativa.story.md`, un concept
  della wiki e i link in README, AGENTS e indici. `dev` e' passato a `laraxot/dev` con `update-ref` + `read-tree`:
  storia lineare, nessun rebase ne' merge. I 44 file toccati solo da marco sono presi cosi' come sono. Tre file erano
  cambiati da entrambi i lati, rispetto alla base `d87d74c`:
  - `AGENTS.md`: merge a tre vie senza conflitti, con le regole della root e la riga della roadmap di marco;
  - `docs/INDEX.md`, 2 conflitti: resta il testo di marco, piu' recente (11:26 contro 06:45), senza la frase
    "`bmad/stories/` resta". La cartella e' confluita in `docs/stories` (`08c6864938`, module_quaeris_fila5#179), ma
    nel repo del modulo la cancellazione non era ancora arrivata, e marco ne vedeva ancora 99 file;
  - `docs/wiki/index.md`, 1 conflitto: vince la rimozione del pie' di pagina datato, fatta da marco dopo la modifica
    della root (08:09).
- Media: `app/Actions/S3/BaseS3Action.php` non si analizzava piu' dal commit D19 `3b8b4171cd` (Rat-Man, 07:48). Il
  commento `// D19 #166 ...` stava prima della virgola dell'elemento `'region'`: ogni azione S3 dava errore fatale e
  PHPStan si fermava li'. Corretto spostando la virgola. Il nuovo test puro `Media/tests/Unit/MediaAppFilesParseTest.php`
  era rosso prima della correzione ed e' verde dopo. Il test D19 di Quaeris controlla solo che il file contenga
  `'eu-central-1'`, quindi passava anche col file rotto.
- UI: `docs/graphify` (652 file, ignorati da `.gitignore:356`) esce dall'indice.
- bashscripts: commit delle 557 rimozioni e dei 7 script locali decisi al mattino.
- Rilasciati con `unlock.sh` 5 lock del 15/12 (task `fix-5-difetti-15-12`) su story di `docs/bmad/stories` che non
  esistono piu'. Le cartelle vuote sono state tolte in Quaeris, Geo e Xot.
- `composer install`: il vendor segue il lock (58 pacchetti, Laravel 13.48.0) e l'app si avvia.

##### Verifiche prima del push

- Ogni modulo: l'indice coincide con il contenuto della root su ogni percorso che la root traccia. Nessun cambio di
  mode, nessun binario, nessun symlink nuovo.
- Credenziali: nelle aggiunte ai 18 repo pubblici ci sono solo valori finti dei test. Gli indirizzi `@viveracqua.it`
  dei test erano gia' pubblici in Xot.
- PHPStan (Modules e Themes, `tmpDir` privato): 888 errori, tutti nel codice arrivato oggi dalla root. Per modulo:
  Quaeris 757, Xot 99, User 22, Geo 9, AI 1. Per posizione: 752 nei test (tipi union delle factory, accessi a `mixed`)
  e 128 in `app/` (funzioni non Safe, cast da `mixed`). Non ci sono classi o metodi inesistenti. L'utente ha deciso di
  pubblicare documentando gli errori qui e in #1070.
- Il wrapper `bashscripts/tools/phpstan-isolated.sh` non parte: esegue `heavy-slot.sh`, che e' 644 dal 12/11.
- Pest: ricostruito il database SQLite condiviso (`xot:build-test-sqlite`, 129 tabelle, tutti i moduli ok). Le
  suite di Media e Quaeris si appoggiano anche a MySQL `quaeris_data_test`, che non esiste. Crearlo e' la decisione
  TEST-01 di `docs/qualita/audit/STATO.md`: serve la conferma dell'utente che i database `*_test` siano usa-e-getta.
- Esito dei test: `MediaAppFilesParseTest` verde. I gate dei docs di Xot sono rossi per debito preesistente (story
  senza numero o senza sezioni MADR, compresa quella di marco); questa story li passa.
- `bin/test-tutti-i-moduli.sh` si ferma sul controllo delle fixture: `EditReturnToRowProbe::callMountReturnUrl` non
  esiste nel padre `XotBaseEditRecord`.
- Pest su Geo e Xot (forma della regola, `DB_HOST=127.0.0.1`). Geo: 466 verdi e 527 rossi, di cui 526 per
  `quaeris_data_test` mancante. Xot: 495 verdi e 1789 rossi, di cui 1701 per `quaeris_user_test` mancante. I due
  fallimenti legati a file sono anteriori al pull: PNG con la firma senza CR (`UI/resources/img/screenshots/
  event-detail-page.png` nel blob, `Job/docs/wiki/screenshots/event-detail-page.png` sul disco, ultimo tocco 29/10) e
  `public_html/assets/*` che in locale sono copie di novembre invece di symlink. Gli altri sono gate di docs,
  architettura e harness, da esaminare a parte.

##### Ancora aperto

- Quaeris: `roadmap.md` e `roadmap/` stanno nella cartella principale del modulo. `module-root-hygiene` ammette li'
  solo README, CHANGELOG, LICENSE e AGENTS; il resto va in `docs/`.
- Quaeris: la story di marco non ha il numero `NNNN-`. Due suoi file citano ancora `docs/bmad/stories/` come archivio.
- `conflict` su `laravel/framework` 13.47.0 in `Xot/composer.json`: si puo' togliere, il vendor e' a 13.48.0.
- I tre database MySQL `*_test` (TEST-01), poi la suite completa. Fatti, vedi sotto.

#### Secondo allineamento (17/12, sera)

Richiesto dall'utente: allineare la root al repository e, di conseguenza, i singoli moduli.

- Root: fast-forward da `cb2c22814c` a `915d8779a8` (59 commit di Rat-Man, Claude, Malebestia e xot-quaeris). Sono
  223 file: Quaeris 186, `docs/` 10, `.github/` 9, Xot 7, Geo 7, `bin/` 2, User 2. Nessun marker di conflitto, nessun
  binario, nessun `composer.json`; `php -l` pulito sui 153 PHP in arrivo. Upstream ha rinumerato questa story da 0829 a
  4100 e la story di marco in `4101-roadmap-viveracqua-operativa.story.md` (#201): il punto sul numero mancante e'
  chiuso.
- Remoti dei moduli: nessun commit nuovo su `laraxot/dev`. Activity resta 1 avanti in locale: il push e' ancora
  fermo per la protezione dei segreti di GitHub (token finti nei test), in attesa della scelta dell'utente.
- Confronto per file (`align.py`, indice temporaneo): in Geo (7), Quaeris (187: 83 modificati, 103 nuovi, 1
  rinominato), User (2) e Xot (8 con questa story) la versione piu' recente e' sempre quella della root. Nessun file
  dei remoti dei moduli e' piu' nuovo. I file solo-modulo ignorati dalla root restano dove sono.
- Database di test (TEST-01, ok dell'utente): `quaeris_data_test`, `quaeris_user_test` e `quaeris_survey_test` creati
  vuoti su 127.0.0.1 e migrati con `migrate --env=testing` (247 migrazioni). Nessuna tabella creata fuori da quei tre.
- Suite completa, modulo per modulo: 13.096 verdi e 2.966 rossi; la working tree e' rimasta pulita. I rossi sono quasi
  tutti d'ambiente: User 1.974 per la collation `utf8mb4_uca1400_ai_ci`, che esiste solo in MariaDB (qui c'e' MySQL
  8); Tenant 165 per `quaeris_data_test.tenants` assente. L'unico difetto di codice trovato e' su #111:
  `Issue111SegmentParityTest` e' rosso in 3 casi senza date, perche' il grafico aggiunge da solo gli ultimi 12 mesi e
  export e PDF no.
- Effetto collaterale della suite: `CaseCollisionsDoNotGrowTest` abbassa la soglia in
  `bashscripts/tools/audit/case-collisions-baseline.txt` quando le collisioni scendono (da 1179 a 326 alle 13:11).
  L'ho rimessa a 1179 e non l'ho committata: non fa parte dell'allineamento.

#### Terzo allineamento (17/12, sera tardi)

Richiesto dall'utente: allineare il progetto con i repository. Qui la root aveva lavoro non committato (story Quaeris
4500-4504: 286 file modificati e 8 nuovi), quindi il fast-forward non era possibile.

- Remoti: moduli, tema Zero e bashscripts su `laraxot/dev` senza commit nuovi (0/0). La root era indietro di 71
  commit: da `52efd95c3e` a `f1aff23277`, Rat-Man D116-D166 e gli esempi OAuth di xot-quaeris. Sono 298 file:
  173 aggiunti, 123 modificati, 2 cancellati. Nessun `composer.*`, nessuna migrazione, nessun binario.
- Toccati da entrambe le parti: 32 file. Con la fusione a tre vie (base la vecchia HEAD) 28 si fondono da soli. Nei 4
  conflitti vince il blocco di upstream, perche' porta la regola nuova:
  - `GetSurveyIdsSharedByCustomersAction`: regex D128 con la mantissa senza parte intera;
  - `User/config/retention.php`: bordi markdown D143;
  - `ImportCatiOutcomesAction`: ritorno con `blockers` D118;
  - `InterviewValidationRunsTable`: le due parti avevano aggiunto la stessa chiamata `RefuseExportByRoleMatrixAction`
    e ne resta una.

  Nei primi tre si perdono correzioni di tipo locali, che PHPStan chiede di nuovo (sotto).
- Story numerata due volte: la `4102-parita-segmento-...` era diventata `4502` in locale e `4104` upstream
  (`bd009abe99`, cambia solo il titolo). Resta la 4104. La copia 4502, identica alla vecchia 4102, esce. Il commento
  di `Issue111SegmentParityTest.php:30` ora cita la 4104: upstream citava ancora la 4102.
- Metodo, senza checkout ne' merge:
  1. backup del disco, compresi i file non tracciati, nel ramo
     `backup/dev-lavoro-locale-prima-allineamento-17-12-sera` (`a7e97915fe`), con un indice temporaneo e
     `commit-tree`;
  2. contenuti di `origin/dev` scritti con `cat-file` e i permessi di `ls-tree`; i file fusi copiati dallo scratchpad;
  3. `update-ref refs/heads/dev` e `read-tree f1aff23277`.

  I 298 percorsi erano sotto lock durante la scrittura.
- Verifica, con un indice temporaneo del disco:
  - rispetto al backup cambiano solo i 298 percorsi upstream e la 4502;
  - i 266 percorsi solo-upstream sono identici a `origin/dev`;
  - 0 marker di conflitto, `php -l` pulito;
  - restano 292 differenze locali, cioe' il lavoro delle story 4500-4504.
- PHPStan sui 377 PHP in arrivo o modificati in locale (configurazione d'agente con `tmpDir` isolato): **419
  errori in 34 file**.
  - 363 sono nei test nuovi `DecisioniD116-D166` di Rat-Man: `theCodingMachineSafe` 195, `offsetAccess` su `mixed`
    99, `argument.type` 49.
  - Nel codice:
    - chiavi doppie negli omoglifi: `BuildReportTemplateAction:464` e `ReportTemplateData:176` (`ι`, `υ`),
      `ProcessCallbackAction:314-318` e `SecurityMiddleware:643-648` (small caps);
    - `DateTimeImmutable` senza Safe: `GetNis2ScopeByDeclarationAction` 9, `DisasterRecoveryReadinessCommand` 9;
    - `config/activitylog.php`: 7, regex senza Safe e un confronto con `*NEVER*`;
    - i due tipi locali da rimettere: `GetSurveyIdsSharedByCustomersAction` (offset su `array{}`) e
      `ImportCatiOutcomesAction` (`list<string>`);
    - `CheckRegulatoryRuleDefinitionsAction:212` e `CheckRegulatoryXsdAction:179`.
- Pest sui 63 test in arrivo: Xot 5 verdi; Quaeris 1.050 verdi e 1 rosso, `DecisioniD118Test:259`. Il caso D118 usa
  un'efficacia `2026-12-18T00:30:00+14:00` con il periodo che inizia il 18/12. La story Quaeris 4504 confronta efficacia
  e inizio del periodo nel giorno civile di Roma, dove quell'istante e' ancora il 17/12. La transizione e' rifiutata
  (`period_invalid`) e `gestore-a` manca dal registro. Le due regole si contraddicono: **da decidere**.
- Repository dei moduli: HEAD su `laraxot/dev`, sul disco il contenuto della root, piu' recente. Da committare:
  Quaeris 311 modificati, 189 nuovi e 2 cancellati; User 16; Xot 17; Geo 5; Gdpr 1.
- Secondo giro, prima del commit: `origin/dev` era avanti di altri 14 commit. Rat-Man ha portato D169-D174, un merge
  di `laraxot/dev` e un commit `.` (`bd0917a97f`): toglie da `phpstan.neon` le esclusioni dei modelli Limesurvey e
  aggiorna lo schema di `phpunit.xml`, nessun lavoro annullato. xot-quaeris ha portato l'hardening OAuth di `extras/`.
  - Sono 60 file: 15 aggiunti e 45 modificati.
  - Ripetuto lo stesso metodo da `f1aff23277` a `7ae6e78344`, con il backup nel ramo
    `backup/dev-lavoro-locale-prima-allineamento-17-12-sera-giro2` (`ef021c035e`).
  - Dei 5 file sovrapposti uno solo ha un conflitto, in `GetRegulatoryCensusPolicyByRegistryAction:473`: in locale
    `?: []` tolto (il file usa `Safe\preg_split`), upstream `self::foldedLower()`. Tenute tutte e due le modifiche.
  - Verifica: 0 percorsi fuori da quelli in arrivo, 0 differenze dai blob di upstream, 0 marker.
  - PHPStan sui 25 PHP del giro: 19 errori, tutti di upstream: `GetSurveyResultsAction` 9, `DecisioniD169Test` 8, piu'
    i 2 gia' noti. I file fusi non ne aggiungono.
  - Pest sui 5 test nuovi: 66 verdi.
- Commit e push di root e moduli su richiesta dell'utente (17/12, 18:50). Restano aperti nel codice arrivato i 419 +
  17 errori PHPStan elencati sopra, e il rosso `DecisioniD118Test:259` in attesa della scelta (story Quaeris 4504).

#### Quarto e quinto allineamento (17/12, notte)

Su richiesta dell'utente, prima di correggere i rossi del codice arrivato, poi di nuovo prima del commit. Stesso
metodo dei giri precedenti, senza checkout:

1. backup del lavoro locale con un indice temporaneo;
2. fusione a tre vie dei file sovrapposti con `git merge-file`;
3. blob di upstream per gli altri file;
4. `update-ref` piu' `read-tree`;
5. verifica con un indice temporaneo.

| Giro | Da → a | Commit | File | Sovrapposti | Backup |
|---|---|---|---|---|---|
| quarto | `0e3228e3b0` → `bda5949255` | 7 di Rat-Man (D180-D186, D188) | 54: 21 nuovi, 33 modificati | 5, nessun conflitto | `backup/dev-lavoro-locale-prima-allineamento-17-12-giro4` (`461cd4aa38`) |
| quinto | `bda5949255` → `0700179840` | 5: `a9a85de60b` (Malebestia, #201) e 4 di Rat-Man (D183, D187, D189, D191) | 37: 12 nuovi, 25 modificati | 4, nessun conflitto | `backup/dev-lavoro-locale-prima-allineamento-17-12-giro5` (`217cd5e06b`) |

Verifica di ogni giro:

- 0/0 con `origin/dev`;
- stesso insieme di file locali prima e dopo;
- dal backup cambiano solo i file in arrivo;
- nei file sovrapposti restano le stesse righe locali.

Fusioni pulite e upstream compatibile: nei file corretti per PHPStan upstream aggiunge solo regex e commenti, e nessun
`\DateTimeImmutable` torna indietro.

Repository dei moduli:

- `laraxot/dev` di Xot, Quaeris, User e Gdpr: 0/0, niente di nuovo sui remote.
- Il contenuto nuovo arriva tutto dalla root e va nei moduli con il commit.
- Xot ha 39 file che solo il suo repository traccia: immagini, asset dei manuali, `.github/scripts`. La root li ignora
  (`assets/`, `commands/`, `scripts`); sono su disco, ed e' una differenza preesistente.
- Lo specchio dei workflow in `bashscripts/ai/.github/workflows/` (`test.yml`, `guard.yml`) era gia' diverso prima di
  questi commit: fuori da questo allineamento.

Rossi del codice arrivato e correzioni: story Quaeris 4505, sezione «Quarto e quinto allineamento».


<a id="4105-gemelli-resolve-tornati-accanto-ai-get-cd9fa6ad2b"></a>

## I gemelli Resolve tornati accanto ai Get: un solo nome per classe

Fonte `stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "I gemelli Resolve tornati accanto ai Get: un solo nome per classe"
type: story
status: review
date: 2026-12-22
module: Xot
epic: ai-semantics-code-quality
related:
  - ../adr/0016-action-names-get-not-resolve.md
  - ./0226-resolve-action-tornate-copia-non-spostamento.story.md
  - ./6033-semantica-ai-e-qualita-del-codice.story.md
  - ../../../../Activity/docs/stories/0070-gemelli-resolve-log.story.md
  - ../../../../Lang/docs/stories/0124-gemelli-resolve-locale.story.md
  - ../../../../Media/docs/stories/0099-gemelli-resolve-azioni.story.md
  - ../../../../Tenant/docs/stories/0030-alias-resolve-tenant-config.story.md
  - ../../../../UI/docs/stories/0068-gemello-resolve-blocco.story.md
  - ../../../../Ptv/docs/stories/0145-trait-getsiblingmodel.story.md
  - ../../../../User/docs/stories/0522-contratti-resolve-duplicati.story.md
  - ../../../../../../docs/wiki/concepts/ai-semantics-code-quality.md
qmd: "bmad story 4105 Resolve Get gemelli NoResolveActionNamingTest semantica ai un nome per concetto glossario contratti duplicati"
~~~

</details>

#### Context and Problem Statement

La ricerca 2026 sulla leggibilità per agenti concorda su un punto operativo: un concetto, un nome, ripetuto in file, classi, test e contratti. L'ADR Xot 0016 vieta `Resolve*Action` e i trait `Resolves*`. La story 0226 li aveva tolti. Il 2026-12-22 `NoResolveActionNamingTest` è di nuovo rosso: 8 file `Resolve*Action` convivono con il gemello `Get*`, e il trait `ResolvesSiblingModel` è tornato. I chiamanti di produzione usano già `Get*`. Restano copie, un alias Tenant e contratti `resolve-*.md` accanto ai `get-*.md`. Come si ridà un solo nome senza cambiare il comportamento di produzione?

#### Decision Drivers

- Un agente cerca per stringa: due nomi per la stessa operazione raddoppiano i falsi percorsi.
- Il corpo eseguibile dei gemelli, normalizzato il nome, coincide con il `Get*` (misurato oggi), tranne Tenant che è un alias.
- Nessun chiamante PHP di produzione usa le classi `Resolve*`.
- I test Pest che aprono il database sono rifiutati: `.env.testing` punta a `10.100.200.53`. Le guardie filesystem restano eseguibili.
- Le cartelle `app/Services` sono di nuovo presenti; `NoServicesTest` non parte per lo stesso rifiuto del database. Migrarle è un lavoro separato, con chiamanti reali (`RouteService` compare in decine di file).

#### Considered Options

- Lasciare i gemelli e documentarli: la guardia resta rossa e i due nomi continuano a divergere.
- Trasformare ogni `Resolve*` in alias del `Get*`: resta un nome vietato con un secondo ingresso.
- Togliere copie, alias, test e contratti col nome vecchio; rinominare il trait in `GetSiblingModel`; un solo concetto canonico per la semantica AI.

#### Decision Outcome

Chosen option: "togliere i nomi vietati e tenere il `Get*` già usato in produzione", because il comportamento resta nel gemello vivo e la ricerca diventa univoca.

##### Consequences

- Good, because `NoResolveActionNamingTest` può tornare verde e ogni operazione ha un solo file.
- Good, because glossari e documenti di ingresso smettono di mostrare segnaposto o regole contraddittorie (baseline PHPStan, link morti).
- Bad, because `laravel/_ide_helper.php` è generato e può ancora citare `ResolveLogFilePathAction` finché non viene rigenerato.
- Bad, because le cartelle `Services`, `Support`, `Jobs` e `Data` restano debito misurato, non chiuso in questa story.

##### Confirmation

- `cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Actions/NoResolveActionNamingTest.php`
- `find laravel/Modules -name 'Resolve*Action.php' -path '*/app/*'` vuoto
- Pest sui test `Get*` solo se il database di test è locale; altrimenti skip documentato

#### Acceptance Criteria

- [x] Nessun `Resolve*Action.php` sotto `app/` dei moduli
- [x] Nessun trait `Resolves*` sotto `app/`
- [x] Contratti `resolve-*.md` duplicati dei `get-*.md` rimossi, riferimenti aggiornati
- [x] Glossari segnaposto di Xot, User, Activity, Media, Lang, UI compilati con termini verificati nel codice
- [x] Un solo concetto canonico di semantica AI, l'altro è un puntatore
- [x] Sprint key aggiornata in `docs/sprint-status.yaml`

#### Esito

- Pest guardie filesystem: `NoResolveActionNamingTest` + `AiSemanticGuardsTest` → 9 passed (12 assertions), riconfermato alla ripresa della stessa sessione.
- `find` : nessun `Resolve*Action.php` e nessun `Resolves*.php` sotto `app/`.
- Pint sui trait Ptv e sul test semantico: passed. PHPStan sui file toccati: OK, 0 errori.
- PHPMD non eseguito: `laravel/tools/phpmd.phar` assente.
- Pest `GetLogFilePathActionTest`: 8 failed, bootstrap rifiutato perché `.env.testing` punta a `10.100.200.53`. Skip documentato, database remoto non toccato.
- Debito aperto: cartelle `app/Services`, `Support`, `Jobs`, `Data` ancora presenti. `NoServicesTest` non arriva alle asserzioni per lo stesso rifiuto del database.
- Sprint: chiavi aggiunte in `docs/sprint-status.yaml`.


<a id="6030-phpstan-modules-audit-e-conflitti-bashscripts-9596fa8a97"></a>

## Audit PHPStan Modules e correzione warning PHP e conflitti bashscripts

Fonte `stories/6299-phpstan-modules-audit-e-conflitti-bashscripts.story.md` · stato in-progress · numero in git: 6030

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-22
title: "Audit PHPStan Modules e correzione warning PHP e conflitti bashscripts"
type: story
status: in-progress
date: 2026-12-22
module: Xot
epic: 227
related:
  - ./phpstan-xot-azzeramento-la-causa-era-la-configurazione.story.md
  - ./phpstan-modules-zero-remediation.story.md
  - ../../../../../bashscripts/docs/stories/0057-risoluzione-marker-conflitto-merge-dev.story.md
qmd: "phpstan modules level max audit zero errori LogViewerPageTest warning use non-compound bashscripts conflitti git TestDatabaseGuard"
~~~

</details>

#### Context and Problem Statement

La richiesta richiede di eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules` e risolvere tutte le segnalazioni alla causa originaria senza baseline o `ignoreErrors`, verificando inoltre lo stato reale dell'ecosistema (`Themes`, `app`, `config`, `routes`, `php -l`, `bashscripts/docs/prompts/`, test Pest). Come mantenere affidabili l'analisi statica, la sintassi e gli strumenti operativi preservando il lavoro già presente sul branch `dev`?

#### Decision Drivers

- PHPStan (`laravel/phpstan.neon`) è a `level: max` con `bleedingEdge.neon` e senza baseline; `phpstan/extension-installer` registra automaticamente `larastan`, `carbon`, `phpstan-safe-rule`, `pest-plugin-phpstan`, `deprecation-rules`, `type-coverage`, `invade`, `composer/pcre`.
- Nessuna scorciatoia (`@phpstan-ignore`, baseline, `ignoreErrors`, abbassamento livello).
- Preservare integralmente il lavoro preesistente nel working tree (1288 file modificati) e su `bashscripts/` (`ai/.agents/opencode.json`, `git/fix.md`).
- Dati sacri: mai aggirare `TestDatabaseGuard` (`10.100.200.53` bloccato in test Laravel).

#### Considered Options

- Dichiarare completato dopo il solo `phpstan analyse Modules` verde senza ispezionare file esclusi, warning PHP, `bashscripts/` e test.
- Eseguire un audit reale multi-livello: confermare `Modules` e `Themes` con PHPStan, verificare `php -l` sui file PHP modificati, risolvere il warning reale su `LogViewerPageTest.php`, riparare tutti i 31 file con marker di conflitto git nel repo `bashscripts/` tramite subagent paralleli su lane disgiunte, e tracciare puntualmente il debito residuo fuori perimetro (`app/Http/Middleware/VerifyCsrfToken.php`, `config/`, 9 test documentali rossi, 6 trait con `@phpstan-ignore trait.unused` duplicato).

#### Decision Outcome

Chosen option: "Eseguire un audit reale multi-livello con interventi chirurgici verificabili", because trasforma il run in evidenza oggettiva e risolve i difetti concreti attivi (script shell rotti, prompt con conflitti, warning `php -l`) senza introdurre regressioni su codice di produzione non testabile contro il DB remoto.

##### Consequences

- Good, because `bashscripts/` (prompt operativi, wiki e 11 script eseguibili tra cui `pest-scratch-db.sh` e `quality-gate-checklist.sh`) torna sintatticamente valido e privo di marker di conflitto.
- Good, because `LogViewerPageTest.php` elimina i 2 warning `php -l` (`use Mockery;`, `use Throwable;`).
- Neutral, because `app/Http/Middleware/VerifyCsrfToken.php` (deprecazione Laravel 13 `PreventRequestForgery`), gli errori in `config/` e i 9 test documentali preesistenti restano tracciati come debito verificato (non modificati alla cieca).

##### Confirmation

- `cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules --no-progress --error-format=json` → exit 0, `{"errors":0,"file_errors":0}`.
- `cd laravel && ./vendor/bin/phpstan analyse Themes --no-progress --error-format=json` → exit 0, `{"errors":0,"file_errors":0}`.
- `php -l laravel/Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php` → 0 warning, 0 errori.
- `cd laravel && ./vendor/bin/pint --test Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php` → `passed`.
- `rg --no-ignore -l '^(<<<<<<< |>>>>>>> )' bashscripts/` → 0 file.
- `bash -n` sui 11 script `.sh` riparati → exit 0.

#### Evidenze iniziali misurate

- `phpstan analyse Modules` (level max, senza baseline): **0 errori** (`exit 0`).
- `phpstan analyse Themes`: **0 errori** (`exit 0`).
- `phpstan analyse app`: **1 errore** (`app/Http/Middleware/VerifyCsrfToken.php:7` estende classe deprecata `Illuminate\Foundation\Http\Middleware\VerifyCsrfToken`; Laravel 13 usa `PreventRequestForgery`).
- `phpstan analyse app config routes`: **387 errori** (principalmente in `config/`, fuori da `phpstan.neon` `paths`).
- `php -l` sui 321 file PHP modificati nel working tree: **0 errori di sintassi**, **2 warning** in `laravel/Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php` (`use Mockery;` linea 9, `use Throwable;` linea 15).
- `@phpstan-ignore` in `laravel/Modules/`: 16 file PHP, tutti `trait.unused` (API di piattaforma); 6 file (`HasCustomModelLabel`, `HasTableFunctionsTrait`, `HasCsrfToken`, `HasDynamicFillable`, `HasYearsConfig`, `SushiToCsv`) hanno l'annotazione duplicata docblock + inline.
- `bashscripts/` (repo git separato, branch `dev`, HEAD `21877df`): **31 file con marker di conflitto git** (11 prompt in `docs/prompts/`, 11 script `.sh` tutti con `SYNTAX_FAIL` a `bash -n`, 9 file wiki/doc/story).
- `pest Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php`: bloccato da `TestDatabaseGuard` (host `10.100.200.53` non locale).
- `pest Modules/Xot/tests/Unit/Docs/{AdrFilenamesAreNumberedTest,StoryFilenamesAreNumberedTest,AdrsAreMadrFormatTest,BmadStoriesAreMadrFormatTest}.php`: 9 failed / 5 passed preesistenti (file story non numerati/non MADR).

#### Acceptance Criteria

- [x] Misura PHPStan su `Modules` e `Themes` completata a `level: max` senza baseline (0 errori).
- [x] Audit reale su `app`, `config`, `routes`, `php -l` sui 321 file sporchi e `@phpstan-ignore` completato e documentato.
- [ ] Warning `php -l` in `LogViewerPageTest.php` rimossi e verificati con `php -l`, `pint`, `phpstan`.
- [ ] Tutti i 31 file con marker di conflitto in `bashscripts/` risolti semanticamente e verificati (`rg` = 0, `bash -n` = 0).
- [ ] Revisione critica indipendente superata.
- [ ] Sprint key `Xot/phpstan-modules-audit-e-conflitti-bashscripts` aggiornata in `docs/sprint-status.yaml`.

#### Esito

In corso.


<a id="6032-docblock-azioni-scopo-reale-al-posto-dei-rimandi-morti-6e9137c6e5"></a>

## Docblock delle Action: lo scopo reale al posto dei rimandi morti

Fonte `stories/6032-docblock-azioni-scopo-reale-al-posto-dei-rimandi-morti.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-22
title: "Docblock delle Action: lo scopo reale al posto dei rimandi morti"
type: story
status: review
date: 2026-12-22
module: Xot
related:
  - ../adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md
  - ../adr/0011-contract-docblock-reference.md
  - ./6031-ai-semantics-code-quality-improvements.story.md
  - ./6033-semantica-ai-e-qualita-del-codice.story.md
  - ../../tests/Unit/Docs/PhpDocReferencesExistTest.php
  - ../../tests/Unit/Architecture/ClassDocblockIsSingleTest.php
qmd: "bmad story 6032 docblock scopo @see @contract rimandi morti contratti cancellati semantica ai commenti fuorvianti guardia PhpDocReferencesExistTest istruzioni agenti doppie"
~~~

</details>

#### Context and Problem Statement

Il 2026-11-25 il commit `5eaff45af5` ha tolto dal repo i contratti per-Action (tetto dei 100 `.md`), ma i docblock hanno
continuato a citarli. Misurato il 2026-12-22 con `check-php-docs-refs.py`: **1083** `@see`/`@contract` verso file inesistenti in
18 moduli, e circa 230 docblock di classe che non dicevano altro. Un agente che apre una Action trova un indirizzo che non porta
da nessuna parte e deve ricostruire lo scopo da solo. Gli studi citati sotto indicano che un commento sbagliato o superato
danneggia un modello piu' di un commento assente. Come si ridà significato a quei docblock senza inventarlo?

Le story parallele 6031 (ignore PHPStan motivati) e 6033 (concept e guardia sui nomi) trattano altri pezzi della stessa richiesta.

#### Decision Drivers

- Il testo deve essere vero: niente frasi generate dal nome della classe.
- Nessuna modifica al codice eseguibile.
- Il difetto non deve poter tornare in silenzio.
- Istruzioni sempre caricate: poche, vere, non contraddittorie.

#### Considered Options

- Ripristinare i 774 contratti: torna il superamento del tetto `.md` che li aveva fatti togliere.
- Togliere soltanto i rimandi: i docblock restano vuoti.
- Recuperare lo scopo dai contratti in git e scriverlo nel docblock, solo dove il codice e' ancora quello descritto.

#### Decision Outcome

Chosen option: "recuperare lo scopo dai contratti in git", because quel testo fu scritto leggendo il codice, e il confronto dei token
(commenti esclusi) fra il commit `69c5e4aaf0` e oggi dice dove vale ancora: 372 file identici. Gli altri sono stati riletti; per sei
Action lo scopo e' scritto a mano.

##### Consequences

- Good, because 223 docblock dicono ora che cosa fa la classe, compresi gli stub («non implementato, lancia `LogicException`»).
- Good, because `PhpDocReferencesExistTest` diventa rosso al primo rimando verso un documento inesistente.
- Good, because `ClassDocblockIsSingleTest` ora funziona anche sui docblock lunghi: prima falliva con `PREG_JIT_STACKLIMIT_ERROR`
  proprio su `IndividualeAdm` e `Organizzativa`, i due modelli col docblock doppio.
- Bad, because invarianti ed errori dei contratti restano solo nella storia git (`git show 69c5e4aaf0:laravel/Modules/<M>/docs/contracts/<file>.md`).
- Bad, because i rimandi senza alcun bersaglio sono stati tolti: chi cercava quei documenti ha solo il nome in git.

##### Confirmation

- `python3 bashscripts/tools/docs/check-php-docs-refs.py --max 0`
- `cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Docs/PhpDocReferencesExistTest.php Modules/Xot/tests/Unit/Architecture/ClassDocblockIsSingleTest.php`
- `./vendor/bin/phpstan analyse Modules`

#### Acceptance Criteria

- [x] Rimandi rotti da 1083 a 0
- [x] Codice eseguibile dei file toccati identico (confronto token)
- [x] Guardia provata anche in rosso, con un file finto
- [x] Docblock doppi uniti in `IndividualeAdm`, `Organizzativa`, `EditActivity`
- [x] Regole sempre caricate senza meta' doppie e senza percorsi inesistenti
- [x] Sprint key aggiornata in `docs/sprint-status.yaml`

#### Esito

- Rimandi rotti: 1083 -> 0 (420 file coi contratti morti, poi 81 rimandi riscritti verso il documento giusto e il resto tolto).
- PHPStan `analyse Modules`: 0 errori, prima e dopo Pint. Pint: passed sui file toccati.
- Pest: `PhpDocReferencesExistTest`, `ClassDocblockIsSingleTest` e `InstructionReferencesExistTest` 9 passed; su MySQL temporaneo
  locale `Xot/tests/Unit/Actions/Model` 9 passed, `Query` 4 passed, widget auth di User 14 passed e 2 failed (vedi sotto).
- Rossi non risolti qui: `BmadStoriesAreMadrFormatTest`, `StoryFilenamesAreNumberedTest` (story vecchie), `ActionContractsAreCompleteTest`
  (contratti Activity, Lang, Pdnd; nove `resolve-*.md` di UI e User, doppioni dei `get-*.md`), 2 casi di `AuthWidgetsResolveConventionalViewTest`.
  Suite completa non eseguita.
- Il sync `merge_remote_repo_2.sh`, lanciato in parallelo, ha incluso parte del lavoro nei propri commit «.» dei moduli.

Regole degli agenti: tolte le meta' doppie da `common/{agents,testing,coding-style,performance,development-workflow,git-workflow}.md`,
`00-INDEX.md`, `00-ON_DEMAND_*.md`; corretti in `AGENTS.md`, `laravel/AGENTS.md` e nelle regole i percorsi inesistenti (ADR `0017` -> `0001`,
`docs/wiki/rules/*`, skill Ponytail, copie `.bak`).

#### Fonti

- arXiv 2404.03114, *Testing the Effect of Code Documentation on Large Language Model Code Understanding*.
- DOI 10.1145/3832783.3834359, *When Comments Mislead: An Empirical Study of Outdated Comments in LLM-Based Code Completion*.
- arXiv 2609.26388, *On the Lexical Superstition of Large Language Models for Code Comprehension*.
- arXiv 2602.11988, *Evaluating AGENTS.md: Are Repository-Level Context Files Helpful for Coding Agents?*
- code.claude.com/docs/en/memory (istruzioni in conflitto: il modello puo' sceglierne una a caso).


<a id="6034-id-phpdoc-coerente-col-cast-0ed6ce4e6d"></a>

## Il PHPDoc di id dichiara il tipo che il cast restituisce davvero

Fonte `stories/6300-id-phpdoc-coerente-col-cast.story.md` · stato review · numero in git: 6204

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Il PHPDoc di id dichiara il tipo che il cast restituisce davvero"
type: story
status: review
date: 2026-12-23
created: 2026-12-23
updated: 2026-12-24
module: Xot
related:
  - ../models.md
  - ../../../../../docs/stories/6017-soppressioni-phpstan-mirate.story.md
issues:
  - "https://github.com/quaeris-tv/base_quaeris_fila5/issues/1287"
qmd: "id string cast XotBaseModel phpdoc property int id TypeError strict_types phpstan"
~~~

</details>

#### Context and Problem Statement

`XotBaseModel::casts()` converte `id` in stringa, ma 35 modelli dichiaravano `@property int $id`. PHPStan accettava `$model->id` dove serve un `int`; con `strict_types` a runtime arriva una stringa e PHP solleva un `TypeError`. Durante la correzione di #1284 togliere un `(int)` seguendo il PHPDoc avrebbe introdotto proprio questo guasto, con PHPStan a zero.

#### Decision Drivers

- L'analisi statica vale solo se i tipi dichiarati sono veri.
- Cambiare il cast toccherebbe il runtime di tutti i moduli.

#### Considered Options

- Correggere i PHPDoc
- Cambiare il cast in `integer` nei modelli con chiave numerica
- Lasciare la convenzione «usa sempre `(int)`» scritta nei documenti

#### Decision Outcome

Chosen option: "Correggere i PHPDoc", because allinea la dichiarazione al comportamento reale senza cambiarlo.

##### Consequences

- Good, because PHPStan segnala da ora l'uso di `$model->id` come `int`.
- Good, because sono emersi 14 errori (6 nel codice, 8 nei test). I 6 nel codice non erano guasti: PHP riporta a intero le chiavi numeriche degli array, e gli id di `ApplyIstatComuniAction` finiscono solo in una query.
- Neutral, because i modelli che ridefiniscono il cast (`Customer`, `FocusGroupRecord`) restano `int`, e quelli con chiave UUID restano `string`: la misura riguarda solo i modelli dichiarati `int` e convertiti in stringa.

##### Confirmation

| Verifica | Esito |
|---|---|
| `IdPhpDocMatchesStringCastTest`, eseguito isolato | verde; rosso rimettendo `int` su `SurveyPdf` |
| PHPStan `Modules` completo | 0 errori, exit 0, su `6a8be47183` con queste modifiche e la correzione di `JobInfolist` |
| Pint sui file toccati | passed |
| Pest con applicazione e database | non eseguito |

#### Checkpoint BMAD — riconto del 24/12/2026

- **Obiettivo:** verificare i 35 PHPDoc del lotto originario e correggere una lacuna di copertura, non cambiare i cast.
- **Contesto e vincoli:** i 35 file del commit `802f819d9f` sono stati riletti sullo SHA `c97a7a585b1f61ca3da3bbc75276e405bca75001`; tutti dichiarano `string` (o `string|null`). La ricerca indicizzata dei residui non è un censimento del filesystem; 93 candidati PHP in `app/Models` riletti sullo stesso SHA, senza sostituzione indiscriminata dei tipi integer legittimi.
- **Decisioni ed esiti:** `Cms\\Models\\BaseTreeModel` esponeva `@property int $id` pur dichiarando `id => string` in `casts()`. Il test generale salta le classi astratte, quindi questa era una lacuna concreta. Si corregge solo la dichiarazione; il contratto condiviso `HasRecursiveRelationshipsContract` richiede un audit separato (non modificato).
- **Dati e codice chiave:** `Cms/app/Models/BaseTreeModel.php` e `Cms/tests/Unit/Models/BaseTreeModelTest.php`: caso di regressione con implementazione anonima, attributo sintetico in memoria e Reflection sul PHPDoc astratto; nessuna operazione DB. Controllo sorgente del candidato, non risultato Pest.
- **Prossimo passo e blocchi:** sul checkout autorizzato, PHPStan Modules, Pint e Pest mirato (connessioni isolate dimostrate) sullo SHA effettivo. PHP/Composer assenti nel cloud; CI legata a #1266. Non si dichiara ripetuto il risultato storico né si chiude #1287.


<a id="8.1-phpstan-l10-error-categorization-207-3c534f8657"></a>

## BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)

Fonte `stories/8.1-phpstan-l10-error-categorization-207.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot - 8.1-phpstan-l10-error-categorization-207.story.md"
module: Xot
bmad: true
status: active
~~~

</details>

Testo uguale o quasi a [BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)](storie-aperte-0042-0275.md#0180-phpstan-l10-error-categorization-207-c6f877137c). Originale: `git cat-file -p 4a13b71eeb3b2a75633a3b099f825ebb2258af78`.


<a id="actor-user-manuals-1118b9513b"></a>

## Manuali d'uso per attori di moduli e temi

Fonte `stories/actor-user-manuals.story.md` · stato complete

<details><summary>Metadati della fonte</summary>

~~~yaml
id: actor-user-manuals
title: "Manuali d'uso per attori di moduli e temi"
type: story
status: complete
owner: module:Xot
created: 2026-11-23
updated: 2026-11-23
tags: [docs, manuals, roles, permissions, bmad, second-brain]
~~~

</details>

Testo uguale o quasi a [Manuali d'uso per attori di moduli e temi](storie-aperte-0042-0275.md#0184-actor-user-manuals-5c2faa5756). Originale: `git cat-file -p 8ac13bb1d3aa185da9f72fceb1d565864aeeb45f`.


<a id="adr-0008-no-standalone-livewire-widgets-10bdc8d195"></a>

## Story: No standalone Livewire, usare Filament widget

Fonte `stories/adr-0008-no-standalone-livewire-widgets.story.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: No standalone Livewire, usare Filament widget"
type: story
status: accepted
created: 2026-11-23
updated: 2026-11-23
epic: "Xot UI governance"
issues: []
discussions: []
related:
  - docs/wiki/rules/no-standalone-livewire-classes.md
~~~

</details>

Testo uguale o quasi a [Story: No standalone Livewire, usare Filament widget](storie-aperte-0042-0275.md#0185-adr-0008-no-standalone-livewire-widgets-099bf7c8f4). Originale: `git cat-file -p 534a42f68c7067d2f27891cdb5fa69d85235e9de`.


<a id="adr-0009-bootstrap-provider-registry-756362ed2b"></a>

## Story: Bootstrap provider registry — composer.json driven

Fonte `stories/adr-0009-bootstrap-provider-registry.story.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: Bootstrap provider registry — composer.json driven"
type: story
status: accepted
created: 2026-11-23
updated: 2026-11-23
epic: "Xot bootstrap"
issues:
  - "https://github.com/laraxot/module_xot_fila5/issues/ADR-0009"
discussions: []
related:
  - docs/wiki/rules/module-providers-manifest.md
  - docs/wiki/memories/module-providers-manifest-not-manual-register.md
~~~

</details>

Testo uguale o quasi a [Story: Bootstrap provider registry — composer.json driven](storie-aperte-0042-0275.md#0186-adr-0009-bootstrap-provider-registry-d42ca9b115). Originale: `git cat-file -p 8a42e78a16bfc1b01762afccb84f54a8f45cd887`.


<a id="adr-0011-contract-docblock-reference-189967f3ab"></a>

## Story: @contract docblock reference on Actions — ADR 0011

Fonte `stories/adr-0011-contract-docblock-reference.story.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: @contract docblock reference on Actions — ADR 0011"
type: story
status: accepted
created: 2026-11-23
updated: 2026-11-23
epic: "Xot documentation"
issues: []
discussions: []
related:
  - docs/contracts/action-behavioral-contract.md
  - laravel/Modules/Xot/docs/adr/actions-over-services.md
~~~

</details>

Testo uguale o quasi a [Story: @contract docblock reference on Actions — ADR 0011](storie-aperte-0042-0275.md#0187-adr-0011-contract-docblock-reference-9cc6df7f47). Originale: `git cat-file -p 5e11778612e42fd290268a3bfd4b2cd18229bc56`.


<a id="audit-qualita-44f15ee50e"></a>

## Story — audit qualità del modulo Xot

Fonte `stories/audit-qualita.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot — audit qualità (docs, naming, AssetAction)"
type: story
module: Xot
status: review
created: 2026-11-19
updated: 2026-11-19
issue: "https://github.com/laraxot/base_techplanner_fila5/issues/64"
tags: [xot, audit, docs, bmad]
qmd: "audit qualita Xot docs naming date duplicati AssetAction symlink"
~~~

</details>

Testo uguale o quasi a [Story — audit qualità del modulo Xot](storie-aperte-0042-0275.md#0182-audit-qualita-1b7634b1ac), [Story — audit qualità del modulo Xot](storie-aperte-0276-0437.md#0375-audit-qualita-1c86922beb). Originale: `git cat-file -p e7143fda2e27d6bb32f202b5e017d53cd1fb057a`.


<a id="collision-rewrite-complete-files-898ad285f6"></a>

## Collisioni: riscrivere il file completo, non scegliere un lato

Fonte `stories/collision-rewrite-complete-files.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Collisioni: riscrivere il file completo, non scegliere un lato"
type: story
module: Xot
status: in-progress
created: 2026-11-06
updated: 2026-11-06
owner: Xot (tooling e regole trasversali; i file toccati appartengono ai moduli indicati)
tags: [merge-collisions, rewrite, bmad, multi-agent, docs-organization]
related:
  - ../bmad/stories/merge-marker-fleet-residue.story.md
  - 0430-merge-conflict-resolution-fleet-swarm.story.md
  - ./dcp-201-nomi-dei-file-md-senza-date-e-senza-suffissi.story.md
  - ./phpstan-modules-zero-errors.story.md
  - ../../../../../docs/wiki/how-to/git-merge-marker-sweep.md
~~~

</details>

Testo uguale o quasi a [Collisioni: riscrivere il file completo, non scegliere un lato](storie-aperte-0042-0275.md#0181-collision-rewrite-complete-files-4a42b3e51a), [Collisioni: riscrivere il file completo, non scegliere un lato](storie-aperte-0276-0437.md#0376-collision-rewrite-complete-files-ff7fc938ed). Originale: `git cat-file -p 3711258fdb3207eed96fd1c06ec03c03d9d48609`.


<a id="docs-100-fleet-merge-45a023bc18"></a>

## Epic: Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)

Fonte `bmad/stories/docs-100-fleet-merge.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Epic: Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)"
type: story
module: Xot
bmad: true
status: in-progress
updated: 2026-10-09
tags: [docs, xot, bmad]
qmd: "epic   docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05) xot"
~~~

</details>

> Status: in-progress. Owner: sessione corrente. Metodo: BMAD + second brain + ponytail.

#### Decisione utente (2026-10-05)

- Limite **ricorsivo**: ogni `docs/` di moduli e temi ≤100 `.md` totali.
- Come rientrare: **unire i file, migliorare il contenuto, più sintetico**
  (union + sintesi nel survivor canonico, `git rm` degli originali fusi: la history resta in git).
- Perimetro: **tutto subito**, swarm parallelo con lock.

#### Perimetro e baseline (conteggi ricorsivi, audit 2026-10-05)

| Area | Prima | Owner swarm |
| --- | --- | --- |
| Notify/docs | 444 | agente-1 (+Incentivi 101) |
| Rating/docs | 389 | agente-2 (+Lang 101) |
| IndennitaResponsabilita/docs | 370 | agente-3 (+Media 104) |
| Ptv/docs | 271 | agente-4 (+Tenant 102) |
| Sigma/docs | 264 | agente-5 (+Performance 113) |
| Zero/docs (theme) | 241 | agente-6 (+One 117) |
| Progressioni/docs | 130 | agente-7 (+Xot 129) |

Escluse (al limite, conformi): IndennitaCondizioniLavoro 100, Job 100, UI 100.

#### Regole per ogni agente (vincolanti)

1. Solo `docs/` del/i modulo/i assegnato/i. Mai codice (`app/`, `tests/`, `config/`, `lang/`).
2. Lock `bashscripts/lock/lock.sh` sui file prima di edit/rm; `unlock.sh` a fine.
3. Merge per unione dei fatti + sintesi; mai perdere fatti di story `in-progress`/`review`
   (se in dubbio: conserva, linka, segnala nel report invece di fondere).
4. Kebab-case minuscolo (`README.md`, `CHANGELOG.md`, `INDEX.md` esclusi).
5. BMAD resta in `docs/bmad/` del modulo; story di questo lavoro in
   `docs/bmad/stories/docs-100-merge-20261005.story.md` del modulo.
6. Dopo ogni fusione: `rg` dei path eliminati dentro `docs/` del modulo, ripara i link interni.
7. Se un test referenzia un doc eliminato: NON toccare il test, segnala nel report.
8. Mai commit/push. Mai `qmd update` (lo fa l'orchestratore una volta sola).
9. Ponytail: niente file-redirect-stub (conterebbero nel limite), niente indici ridondanti.

#### Criteri di uscita (per area)

- [ ] `find docs -iname '*.md' | wc -l` ≤ 100
- [ ] Zero collisioni case-insensitive, zero marker di merge
- [ ] Story del modulo scritta; report: prima/dopo, fusi in cosa, segnalazioni test-link

#### Rischi noti

- Flapping fleet (resurrezioni da snapshot): verifica finale dei conteggi dall'orchestratore.
- `qmd` lento (timeout 120s il 2026-10-05): un solo `qmd update` finale con timeout, skip documentato se fallisce.

#### Misura del 2026-10-22 (worklog del giorno, prompt 98, Passo 7)

Misura in sola lettura (`docs-organizer.py audit --out`), nessuna correzione: le story di consolidamento docs sono aperte. Moduli con commit il 2026-10-22.

| Modulo | md | link | rotti | collisioni maiuscole | nomi con data | doppioni | stub |
|---|---:|---:|---:|---:|---:|---:|---:|
| AI | 266 | 257 | 18 | 23 | 0 | 12 | 61 |
| Activity | 812 | 697 | 187 | 0 | 4 | 6 | 154 |
| Cms | 983 | 1355 | 465 | 31 | 0 | 25 | 202 |
| Gdpr | 430 | 245 | 10 | 14 | 0 | 32 | 172 |
| Geo | 2102 | 382 | 128 | 80 | 12 | 185 | 357 |
| Job | 527 | 116 | 42 | 0 | 3 | 8 | 200 |
| Lang | 1023 | 461 | 104 | 96 | 2 | 11 | 68 |
| Media | 582 | 462 | 127 | 45 | 2 | 14 | 102 |
| Notify | 3889 | 1055 | 426 | 602 | 14 | 41 | 129 |
| Quaeris | 208 | 85 | 14 | 0 | 12 | 0 | 1 |
| UI | 443 | 132 | 98 | 0 | 0 | 0 | 290 |
| User | 2641 | 6704 | 3297 | 97 | 13 | 29 | 174 |
| Xot | 1618 | 637 | 346 | 13 | 1 | 10 | 1002 |
| **Totale** | 15524 | 12588 | 5262 | 1001 | 63 | 373 | 2912 |

Lo stesso giorno, in Notify, i 719 link riscritti verso i nomi senza data (commit `42f1b0d010`) erano validi 47 prima e 55 dopo le rinomine: il resto puntava gia' a file inesistenti. Dettaglio in `docs/rendicontazione/worklog/2026/10/22/`.

#### Misura del 2026-10-29 (worklog del giorno, prompt 98, Passo 7)

Misura in sola lettura (`docs-organizer.py audit --out`), nessuna correzione: le story di consolidamento docs sono ancora aperte. Moduli con commit propri il 2026-10-29 (il riallineamento della radice tocca anche AI, Cms, Gdpr, Job, Lang e Zero, ma senza commit di quel giorno nei loro repo).

| Modulo | md | link | rotti | collisioni maiuscole | nomi con data | doppioni | stub |
|---|---:|---:|---:|---:|---:|---:|---:|
| Activity | 710 | 231 | 87 | 0 | 0 | 1 | 130 |
| Chart | 671 | 733 | 585 | 0 | 1 | 8 | 33 |
| Geo | 2048 | 341 | 121 | 19 | 12 | 47 | 345 |
| Limesurvey | 71 | 39 | 3 | 0 | 2 | 0 | 13 |
| Media | 556 | 204 | 26 | 32 | 0 | 2 | 112 |
| Notify | 3633 | 672 | 241 | 536 | 0 | 0 | 144 |
| Quaeris | 209 | 85 | 14 | 0 | 12 | 0 | 1 |
| Tenant | 529 | 185 | 70 | 0 | 0 | 0 | 134 |
| UI | 454 | 359 | 304 | 3 | 0 | 1 | 56 |
| User | 2136 | 301 | 134 | 82 | 0 | 2 | 144 |
| Xot | 1568 | 606 | 380 | 2 | 0 | 0 | 340 |
| **Totale** | 12585 | 3756 | 1965 | 674 | 27 | 61 | 1452 |

Confronto con il 2026-10-22 sui moduli presenti in tutte e due le misure: i link rotti scendono in User (da 3297 a 134), Notify (da 426 a 241), Activity (da 187 a 87), Media (da 127 a 26) e Geo (da 128 a 121); salgono in UI (da 98 a 304) e Xot (da 346 a 380); restano 14 in Quaeris. Gli stub di Xot scendono da 1002 a 340. Le variazioni vengono dai commit di modulo registrati fra le due misure (dettaglio in `docs/rendicontazione/worklog/2026/10/29/`), non da correzioni del Passo 7.

#### Misura del 2026-11-03 (worklog del giorno, prompt 98, Passo 7)

Misura in sola lettura (`docs-organizer.py audit --out`), nessuna correzione: questa story e' ancora `in-progress`. Moduli e temi con commit propri il 2026-11-03 (il riallineamento della radice tocca anche AI, Cms, Gdpr, Job, Lang, Media e UI, ma senza commit di quel giorno nei loro repo).

| Perimetro | md | link | rotti | collisioni maiuscole | nomi con data | doppioni | stub |
|---|---:|---:|---:|---:|---:|---:|---:|
| Activity | 712 | 231 | 87 | 0 | 0 | 1 | 130 |
| Geo | 2050 | 343 | 122 | 19 | 12 | 47 | 345 |
| Notify | 3635 | 673 | 241 | 536 | 0 | 0 | 144 |
| Quaeris | 211 | 85 | 14 | 0 | 12 | 0 | 1 |
| Tenant | 532 | 186 | 70 | 0 | 0 | 0 | 133 |
| User | 2140 | 303 | 134 | 82 | 0 | 2 | 144 |
| Xot | 1576 | 609 | 380 | 2 | 1 | 0 | 340 |
| Zero (tema) | 234 | 281 | 34 | 4 | 0 | 0 | 6 |
| **Totale** | 11090 | 2711 | 1082 | 643 | 25 | 50 | 1243 |

Confronto con il 2026-10-29 sui sette moduli misurati in tutte e due le date: link rotti invariati in Activity (87), Notify (241), Quaeris (14), Tenant (70), User (134) e Xot (380), +1 in Geo (da 121 a 122). In Xot compare un nome con data, `bmad/stories/phpstan-analyse-modules.story.md`: aggiunto il 2026-09-24 da Marco Sottana e arrivato con il pull, non creato oggi. Zero non era nella misura del 2026-10-29. Le variazioni vengono dai commit di modulo fra le due misure (dettaglio in `docs/rendicontazione/worklog/2026/11/03/`), non da correzioni del Passo 7.

#### Misura del 2026-11-12 (worklog del giorno, prompt 98, Passo 7)

Fonte: `docs-organizer.py audit` (sola lettura) sui 14 moduli con commit propri il 2026-11-12 (colonna 4 di `#repo` del
registro), raccolta alle 18:38 CET. Nessuna correzione: la story e' `in-progress`, quindi il Passo 7 si ferma alla
misura. Worklog: `docs/rendicontazione/worklog/2026/11/12/index.md`.

| Perimetro | n_md | links | broken_n | case_collisions | dated_names | dup_extra | stubs |
|---|---:|---:|---:|---:|---:|---:|---:|
| AI | 260 | 261 | 21 | 0 | 1 | 1 | 60 |
| Chart | 671 | 733 | 585 | 0 | 1 | 8 | 33 |
| Cms | 948 | 1382 | 349 | 0 | 1 | 2 | 190 |
| Gdpr | 422 | 94 | 40 | 0 | 0 | 4 | 156 |
| Geo | 1873 | 344 | 148 | 19 | 12 | 45 | 337 |
| Job | 453 | 97 | 18 | 0 | 0 | 0 | 176 |
| Media | 548 | 205 | 35 | 32 | 0 | 3 | 112 |
| Notify | 3492 | 651 | 233 | 536 | 1 | 1 | 133 |
| Quaeris | 227 | 108 | 14 | 0 | 15 | 0 | 1 |
| Setting | 96 | 33 | 4 | 1 | 3 | 1 | 48 |
| Tenant | 531 | 318 | 182 | 0 | 0 | 0 | 124 |
| UI | 458 | 362 | 304 | 3 | 1 | 2 | 55 |
| User | 2209 | 329 | 134 | 82 | 4 | 5 | 114 |
| Xot | 1096 | 588 | 390 | 2 | 1 | 0 | 252 |
| **Totale** | 13284 | 5505 | 2457 | 675 | 40 | 72 | 1791 |

Confronto con il 2026-11-03 sui sei moduli misurati in tutte e due le date: link rotti invariati in Quaeris (14) e User
(134), scesi in Notify (241 -> 233), saliti in Geo (122 -> 148), Tenant (70 -> 182) e Xot (380 -> 390); stub scesi in
Xot (340 -> 252), User (144 -> 114), Notify (144 -> 133), Tenant (133 -> 124), Geo (345 -> 337). File Markdown di Xot
da 1576 a 1096 e di Geo da 2050 a 1873: coerente con lo spostamento delle note da `app/` a `docs/` e con il
riallineamento della radice dell'11-12 novembre, non verificato file per file. L'aumento dei link rotti in Tenant
(+112) e' da indagare prima di qualsiasi `links --fix`.


<a id="harness-adr-e-contratti-in-ogni-pacchetto-ed07a3ab0c"></a>

## Story — harness: ADR e contratti verificabili in ogni pacchetto

Fonte `stories/harness-adr-e-contratti-in-ogni-pacchetto.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Harness: ADR e contratti verificabili in ogni modulo e tema"
type: story
module: Xot
status: review
created: 2026-11-24
updated: 2026-11-24
tags: [harness, adr, contracts, guard, bmad, second-brain, ecc]
qmd: "story harness adr contracts ogni modulo tema guard lessons invarianti group pest laravelday workshop"
related:
  - ../adr/agent-harness.md
  - ../concepts/agent-harness-guide.md
  - ../rules/action-behavioral-contract.md
~~~

</details>

Testo uguale o quasi a [Story — harness: ADR e contratti verificabili in ogni pacchetto](storie-aperte-0042-0275.md#0190-harness-adr-e-contratti-in-ogni-pacchetto-38d902fe00). Originale: `git cat-file -p 30e3326622e476064f65d92d76b5aa02551efe3a`.

Righe presenti solo qui:


**GitHub (tracciamento)**

  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/harness-adr-e-contratti-in-ogni-pacchetto.story.md`


<a id="issue-118-profilo-mfa-6f1f0e84a0"></a>

## Issue #118 — Pagina profilo e MFA

Fonte `stories/issue-118-profilo-mfa.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Pagina profilo e MFA: superficie di iscrizione disponibile"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/118
status: in-progress
date: 2026-12-11
owner_module: Xot
requirements:
  - REQ-02
  - REQ-36
~~~

</details>

Testo uguale o quasi a [Issue #118 — Pagina profilo e MFA](storie-aperte-0042-0275.md#0195-issue-118-profilo-mfa-2805e1f3e9). Originale: `git cat-file -p e1270b249a9a8dc9f37019a88093f1cfe629b27e`.


<a id="issue-167-health-history-and-uptime-evidence-9cbd1080a0"></a>

## Issue #167 — Storico health e prova di disponibilità 99,5%

Fonte `stories/issue-167-health-history-and-uptime-evidence.story.md` · stato external-blocked

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-15
title: "Issue #167 — Storico health e prova di disponibilità 99,5%"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/167
status: external-blocked
date: 2026-12-11
owner: Xot
type: story
bmad_phase: story
contract_ref: "REQ-29 — docs/architettura/contracts/001-requisiti-gara.md"
~~~

</details>

Testo uguale o quasi a [Issue #167 — Storico health e prova di disponibilità 99,5%](storie-aperte-0276-0437.md#0397-issue-167-health-history-and-uptime-evidence-df8e0e6179). Originale: `git cat-file -p 0b3430b416c4c688f240b5793adeacf1d7e03454`.


<a id="issue-73-backup-24-mesi-c15e47771d"></a>

## Issue #73 — Backup giornaliero con conservazione di 24 mesi (REQ-31/32)

Fonte `stories/issue-73-backup-24-mesi.story.md` · stato external-blocked

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Issue #73 — Backup giornaliero con conservazione di 24 mesi (REQ-31/32)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/73
status: external-blocked
date: 2026-12-11
owner_module: Xot
classification: external-blocked
~~~

</details>

#### Contesto

REQ-31/32: RPO <= 24h, backup almeno giornaliero con conservazione minima 24 mesi.
Codice gia' presente (spatie/laravel-backup, retention 730d/104w/24m, scheduling 01/02/03
con onOneServer). Residuo in reconciliation: external-blocked — storage UE, scheduler reale,
alert, cifratura e restore non dimostrati.

#### Decisione

Nessuna nuova dipendenza ne' ricalibratura della retention (gia' conforme). Si chiude il
buco residuo in codice nel comando legacy `database:backup`, che ignorava l'esito di
mysqldump: ora exit != 0 o file vuoto/assente => `self::FAILURE` con messaggio, exit 0 =>
`self::SUCCESS`. Il resto e' hosting: runbook con le cinque azioni esterne ed evidenze
richieste.

#### Implementazione

- `Modules/Xot/app/Console/Commands/DatabaseBackUpCommand.php` (modificato): handle(): int,
  controllo exit code + file non vuoto (con clearstatcache), messaggi error/info.
- `Modules/Xot/tests/Feature/Console/Issue73DatabaseBackupExitCodeTest.php` (nuovo, non
  eseguito): host mysql irraggiungibile => exit code 1.
- `Modules/Xot/docs/backup/runbook-73-backup-giornaliero.md` (nuovo): stato verificato +
  azioni hosting con evidenze.

#### Verifica (integrazione centrale)

1. `php -l` sul comando e sul test (gia' fatto in sessione swarm).
2. `vendor/bin/pest --test-directory=Modules/Xot/tests Modules/Xot/tests/Feature/Console/Issue73DatabaseBackupExitCodeTest.php` (richiede mysqldump).
3. Hosting: impostare `BACKUP_DISK_DRIVER=s3` + bucket UE, `BACKUP_ALERT_EMAIL`, primo
   `backup:run` di produzione con output salvato come evidenza.


<a id="issue-75-staging-check-fail-closed-2137a84043"></a>

## Story — Staging separato: il check non dichiara isolato cio' che non ha verificato

Fonte `stories/issue-75-staging-check-fail-closed.story.md` · stato implemented-local

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Issue #75 — xot:staging:check fail-closed su placeholder e connessioni non verificabili (REQ-37/38)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: implemented-local
date: 2026-12-16
owner: Xot
~~~

</details>

#### BMAD

- **Analyst**: parte repo gia' presente (`.env.staging.example` solo placeholder,
  `config/staging.php`, `xot:staging:check`, checklist promozione). Buchi avversari
  chiudibili da codice: copiare l'esempio senza compilarlo usciva 0 (placeholder in
  elenco produzione/host non riconosciuti, database col suffisso giusto); config senza
  connessioni verificabili usciva 0; host di produzione con porta/punto finale non
  riconosciuto; host read/write in lista ridotti a null dal comando; suffisso vuoto
  lasciava passare ogni database.
- **PM**: nessun ambiente reale toccato, nessun host/DB provisionato, nessuna credenziale
  creata o ruotata. Confine con #172 (dati test/PII nei DB *_test): qui solo il guard di
  configurazione staging; i gap di #172 restano loro (es. in worktree fresco
  `TestDatabaseGuardTest` muore in boot per `database/test_data.sqlite` assente).
- **Architect (fail-closed)**: `GetStagingViolationsByEnvironmentAction` resta pura;
  placeholder `__...__`, APP_KEY assente/placeholder, suffisso vuoto e zero connessioni
  verificabili sono violazioni. Il comando appiattisce host stringa/lista/read/write e
  passa APP_KEY. La configurazione non puo' provare GRANT, separazione fisica o assenza
  di dati reali: dichiarato nel docblock, non simulato.
- **Dev**: nessuna modifica a `.env.staging.example`/`config/staging.php` (gia' allineati),
  nessuna nuova dipendenza.
- **QA avversaria**: test rossi prima (placeholder, nessuna connessione, host con
  porta/punto, host in lista, suffisso vuoto) poi verdi; staging corretto resta a zero
  violazioni, sqlite/memoria saltati ma con almeno una connessione verificabile.

#### Residui non chiudibili da codice

Decisione/costo hosting staging, provisioning host/DB/account con GRANT separati,
rotazione credenziali gia' esposte, verifica DB *_test sulle altre macchine (#172),
CI verde (#62), una promozione collaudata end-to-end. Issue non chiudibile al 100%
senza staging reale dimostrato.


<a id="issue-75-staging-synthetic-data-bdc1dc5d1c"></a>

## Issue #75 — Staging separato e dati sintetici

Fonte `stories/issue-75-staging-synthetic-data.story.md` · stato external-blocked

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Staging separato e dati sintetici — runbook e richiesta formale"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: external-blocked
date: 2026-12-11
owner_module: Xot
requirements:
  - REQ-37
  - REQ-38
~~~

</details>

Testo uguale o quasi a [Issue #75 — Staging separato e dati sintetici](storie-aperte-0042-0275.md#0198-issue-75-staging-synthetic-data-36eb5923a0). Originale: `git cat-file -p 0fdfeb9242f67878de0a95566981e1f1ec93a376`.


<a id="issue-75-staging-e8d5baec37"></a>

## Issue #75 — Staging separato e dati di test senza dati personali

Fonte `stories/issue-75-staging.story.md` · stato external-blocked

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Ambiente di staging separato e dati sintetici"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: external-blocked
date: 2026-12-11
owner_module: Xot
requirements:
  - REQ-37
  - REQ-38
~~~

</details>

Testo uguale o quasi a [Issue #75 — Staging separato e dati di test senza dati personali](storie-aperte-0042-0275.md#0199-issue-75-staging-e88f63e7be). Originale: `git cat-file -p c16509c07c5347b9067c08befcbd179a97de944f`.


<a id="issue-76-security-hardening-e490b365de"></a>

## Story — Security hardening e tracciabilità degli accessi

Fonte `stories/issue-76-security-hardening.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Issue #76 — Security hardening e tracciabilità degli accessi"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/76"
status: "in-progress"
owner: "Xot/User/Activity"
~~~

</details>

Testo uguale o quasi a [Story — Security hardening e tracciabilità degli accessi](storie-aperte-0042-0275.md#0200-issue-76-security-hardening-56b0eb2f4b). Originale: `git cat-file -p 8bc3f616600717da546d0868e7bb9fe0dbd73920`.


<a id="phpstan-cleanup-xot-app-0545af3c24"></a>

## [STORY] PHPStan cleanup Xot/app (gruppo Xot_app)

Fonte `stories/phpstan-cleanup-xot-app.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "xot stories phpstan cleanup xot app story md"
title: "[STORY] PHPStan cleanup Xot/app (gruppo Xot_app)"
type: story
status: done
priority: high
created: 2026-10-06
updated: 2026-10-06
module: Xot
tags: [phpstan, cleanup, xot, swarm, constants, enum]
~~~

</details>

Testo uguale o quasi a [STORY PHPStan cleanup Xot/app (gruppo Xot_app)](storie-aperte-0042-0275.md#0179-phpstan-cleanup-xot-app-cc92c89e57). Originale: `git cat-file -p bbbce4914f1a4a5c210a626337c3753b1edf4ce1`.


<a id="phpstan-modules-zero-remediation-37d6db3f4f"></a>

## PHPStan Modules a zero: lane Xot

Fonte `stories/phpstan-modules-zero-remediation.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan Modules a zero: lane Xot (modulo condiviso)"
type: story
module: Xot
bmad: true
status: review
priority: high
created: 2026-11-26
updated: 2026-11-30
tags: [phpstan, xot, qualita, swarm, test-fixture, safe]
qmd: "phpstan modules zero remediation xot lane swarm HasSchemalessAttributes BaseExtra AppMiddlewareTest PackagesHaveGithubReadmeTest Safe preg_replace alreadyNarrowedType"
~~~

</details>

#### Scopo

Portare `./vendor/bin/phpstan analyse Modules/Xot` a zero errori correggendo la sorgente (tipi
reali, import Safe, asserzioni non ridondanti), senza `@phpstan-ignore`, baseline, `ignoreErrors`
ne' modifiche a `laravel/phpstan.neon`. Xot e' la base condivisa di ogni modulo: i contratti
pubblici (trait, classi `XotBase*`, `BaseExtra`) non cambiano.

La lane e' una delle cinque dello swarm "PHPStan Modules a zero" (un solo scrittore per file).
L'inventario iniziale della lane contava 38 errori in 9 file.

#### Causa alla sorgente

Quando la lane e' partita il working tree di Xot era stato riscritto (mtime 17:46:45 dei file
interessati, merge/sync in corso) e 36 dei 38 errori dell'inventario non si riproducevano piu':

- `HasSchemalessAttributes` analizzato "in context of" `BaseExtra`: `BaseExtra` ora usa
  `Modules\Xot\Traits\HasSchemalessAttributes` (prima il trait Spatie `SchemalessAttributesTrait`)
  e il trait espone il contratto con PHPDoc preciso (`@property SchemalessAttributes|null
  $extra_attributes`, `Builder<static>`, `array<string>`, `array<string, mixed>`), con
  `extraAttributesWrapper()` e `syncExtraAttributesWrapper()` definiti nel trait stesso.
- `ExportXlsByCollection`: non istanzia piu' `PhpOffice\PhpSpreadsheet\Spreadsheet` (deprecato,
  imposto da maatwebsite/excel 3.1); passa sempre da `CollectionExport`.
- `XotBaseListRecords`: `createActionLabel()` ora esiste (`?string`), l'etichetta e' passata a
  `label()`/`tooltip()` solo se non nulla.
- `HasCommonScopesProbe`: `@use HasCommonScopes<static>` ora dichiarato dove il trait e' generico.
- Test helper `collisionAuditMissing()` e `actionContractRequired()` ora definiti.

Restavano due errori reali, entrambi in test source-level:

1. `tests/Unit/Docs/PackagesHaveGithubReadmeTest.php:44`: `preg_replace` nativo puo' restituire
   `false`/`null` invece di lanciare (`theCodingMachineSafe.function`). Nel resto del test si usa
   gia' `Safe\*`; mancava l'import di `Safe\preg_replace`.
2. `tests/Unit/HostApp/AppMiddlewareTest.php:116`: `Assert::assertIsString('/home')` e' sempre
   vero (`staticMethod.alreadyNarrowedType`). In questo host `App\Providers\RouteServiceProvider`
   esiste e `HOME` e' una `const string`: il commento "per PHPStan e' mixed" era vero solo negli
   host senza la classe. La stessa scelta e' gia' in ptvx (`url(RouteServiceProvider::HOME)`).

#### Cosa e' cambiato

- `PackagesHaveGithubReadmeTest.php`: aggiunto `use function Safe\preg_replace;`. Il cast
  `(string)` resta; in caso di errore PCRE ora c'e' un'eccezione invece di un `null` silenzioso
  trasformato in stringa vuota.
- `AppMiddlewareTest.php`: tolta la variabile `$home` e l'`assertIsString` ridondante, il test
  confronta `url(RouteServiceProvider::HOME)` con `getTargetUrl()` (stesso comportamento). Aggiornato
  il commento di testa (le `assertIs*` restringono solo i `mixed` reali, come `hosts()` senza
  return type, mai costanti gia' tipizzate). Pint ha applicato `new X()` con parentesi.
- Nessuna modifica a trait, `BaseExtra` o altre classi di base nella lane: nessun contratto
  pubblico toccato.

#### Verifica

- `phpstan analyse` sui due file: `[OK] No errors`.
- `phpstan analyse Modules/Xot --memory-limit=-1 --no-progress`: `[OK] No errors`.
- Dipendente: `phpstan analyse Modules/User` (`User\Extra` estende `BaseExtra`): `[OK] No errors`.
- `php -l` e `pint` verdi sui due file. Prova isolata (`php -r` con autoload, senza DB) che
  `Safe\preg_replace` sul pattern del frontmatter restituisce `# Titolo\ncorpo` con e senza
  frontmatter, come il `preg_replace` nativo.
- Pest non eseguibile qui (`.env.testing` senza `DB_USERNAME`): il comportamento e' provato per
  lettura, PHPStan e `php -r`. Da lanciare in sviluppo: `HostApp/AppMiddlewareTest.php` e
  `Docs/PackagesHaveGithubReadmeTest.php`.

#### Aperto

- `ExportXlsByCollection` dichiara `@contract docs/contracts/export-xls-by-collection.md`, ma il
  contratto vive in `archive/docs-legacy/contracts/export-xls-by-collection.md` (la consolidazione
  docs di Xot lo ha spostato; `docs/contracts/index.md` e `README.md` puntano gia' all'archivio).
  Nessun test fallisce (il gate valida solo i file `type: contract` presenti), ma il riferimento
  machine-readable e' sospeso. Va ripristinato dal proprietario della consolidazione docs di Xot.
- `AppMiddlewareTest` resta condiviso tra host: negli host con `app/` minimale le classi `App\`
  mancano e i test saltano. **Corretto il 2026-11-30:** la versione senza `assertIsString` NON e'
  corretta ovunque: dove la classe manca (host fixcity) `RouteServiceProvider::HOME` e' `mixed` e
  PHPStan segnala `argument.type`. Ora la costante si legge con `constant()` e si restringe con
  `assertIsString`: `mixed` in ogni host, quindi niente `alreadyNarrowedType` e niente errore.
- Il gate `BmadStoriesAreMadrFormatTest` chiede sezioni MADR e basename `NNNN-slug`: questa story
  segue l'ordine utente (nome senza numero, sezioni `Scopo`/`Causa`/...), come le altre story non
  numerate della cartella.

#### Giro 2026-11-30 (host fixcity): 111 errori a 0

Fase BMAD: dev-story (correzione) piu' review. `analyse Modules` partiva da **111 errori in 12 file**
(baseline del 2026-10-27: 0). Cause, per scopo del codice e non per messaggio:

| Dove | Scopo del codice | Causa vera | Correzione |
|---|---|---|---|
| `Media/archive/docs-legacy/**/config.php` x3 (96 errori) | scheletro Jigsaw di un sito docs, non codice dell'app | il consolidamento docs (#63) lo ha spostato da `docs/` (escluso da PHPStan) ad `archive/` (non escluso) | nessuna: un'altra sessione ha gia' tolto `Media/archive` e ignorato `archive/` (commit `3b8abc24`); riverificato con la nuova analisi |
| `Geo` `AddressInput::getSpritePath`, `GeoServiceProvider::getActiveThemeAppBundleUrl` (3) | scegliere il tema attivo del tenant (`xra.pub_theme`) con ripiego Sixteen | `(string) config(...)` su `mixed`; `preg_replace` non Safe | `config()->string('xra.pub_theme', 'Sixteen')` e `Str::of()->replaceMatches()` (gia' installati, restituiscono `string`) |
| `AI` 3 test (`DraftProspectContactActionTest`, `SuppressProspectActionTest`, `AiProspectTest`) | provare che le Action **salvano** bozza e soppressione e che `signals()` usa `ai_prospect_id` | `assertInstanceOf` sul tipo gia' dichiarato dalla firma | `assertTrue($x->exists)` per la persistenza; tolta l'asserzione sul tipo di `signals()` |
| `Xot` `AppMiddlewareTest` (1) | il redirect autenticato va a `RouteServiceProvider::HOME` | in questo host la classe non esiste: costante `mixed` | `constant()` + `assertIsString` (vedi "Aperto") |
| `User` `CreateUserTest` (8) | provare che si crea un utente con dati validi e che il form espone gli input | la conversione `expect()` -> `Assert::` ha reso visibili 8 `assertSame` tra costanti uguali (il test non provava nulla) | mass-assignment del payload sul modello e campi `name/email/password` letti dallo schema `UserForm` con un helper ricorsivo |

Decisioni:

- **Cambio di comportamento voluto:** `xra.pub_theme` non stringa ora lancia `InvalidArgumentException`
  (prima `(string)` lo trasformava in `''` e produceva `/themes//...`). Coperto da
  `Geo/tests/Unit/Filament/Forms/AddressInputSpritePathTest.php` (3 test, verdi).
- Il form `UserForm` non ha il campo `type`, che il vecchio payload del test invece includeva: il
  test era rimasto indietro rispetto al form.
- `CreateUserTest.php` era in modifica parallela di un'altra sessione (indice git + disco): ho
  fuso il mio helper con il suo e non ho sovrascritto le sue correzioni successive.

Verifica (2026-11-30, dallo stato del disco):

- `phpstan analyse Modules --memory-limit=-1`: 0 errori, exit 0 (JSON `totals.file_errors = 0`).
- Pest sul database usa-e-getta (`bashscripts/tools/pest-scratch-db.sh`) sui 6 file toccati:
  19 verdi, 6 saltati (host senza le classi `App\`), 1 rosso preesistente (sotto).
- Pint `--test` sui soli file toccati: restano violazioni di stile gia' presenti nei file
  (`! class_exists`, `new X()`, fine riga), nessuna sulle righe nuove; non riformattate.

Aperto da questo giro:

- **Rosso preesistente, non mio — RISOLTO 2026-11-30 (sessione devin-cli):** `CreateUserTest` >
  `create user page follows filament conventions` asseriva `User::class` ma la pagina restituisce
  `Modules\Fixcity\Models\User`. La sessione che lo aveva lasciato aperto temeva una divergenza di
  bootstrap nel runner Pest; la misura successiva (file ormai stabile, lock via `lock.sh`) da'
  `XotData::make()->getUserClass()` coerente su entrambi i lati e il test verde: atteso corretto =
  `XotData::make()->getUserClass()`, stessa convenzione di `UserResourceTest`. La discrepanza vista
  prima era il file catturato a meta' riscrittura. Pest `CreateUserTest`: 7 verdi, 1 skip
  (breadcrumbs senza route tenant). PHPStan `analyse Modules` rieseguito dopo: 0 errori, exit 0.
- Le modifiche stanno nei repository annidati (Geo, AI, Xot, User) e nella radice: nessun push ai
  repo dei pacchetti (richiede decisione umana); la sync della radice committa il working tree.

#### GitHub (tracciamento)

- Issue: https://github.com/festionali/base_restaurant_fila5/issues/79
- Discussion: https://github.com/festionali/base_restaurant_fila5/discussions/80


<a id="root-untrack-bashscripts-and-claude-f0acad2e0a"></a>

## bashscripts e .claude fuori dal versionamento del root, ADR conformi

Fonte `stories/root-untrack-bashscripts-and-claude.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] bashscripts e .claude fuori dal versionamento del root, ADR dei pacchetti conformi"
type: story
module: Xot
bmad: true
status: in-progress
priority: medium
created: 2026-11-24
updated: 2026-11-24
issues: [252]
tags: [git, gitignore, bashscripts, claude, adr, docs]
qmd: "bashscripts claude gitignore git rm cached adr conformita PackagesHaveContractsAndAdrTest marker README"
related:
  - ../adr/bashscripts-e-claude-fuori-dal-versionamento.md
  - ../../tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php
~~~

</details>

Testo uguale o quasi a [bashscripts e .claude fuori dal versionamento del root, ADR conformi](storie-aperte-0042-0275.md#0192-root-untrack-bashscripts-and-claude-0f49187b69), [bashscripts e .claude fuori dal versionamento del root, ADR conformi](storie-aperte-0276-0437.md#0398-root-untrack-bashscripts-and-claude-78c2d1a02d). Originale: `git cat-file -p c6d44a56d9a059594fe8afc6e9e10db9c7f91db3`.


<a id="sync-unrelated-histories-repair-a4f22023a7"></a>

## Sync del 2026-11-19: riparazione e prevenzione

Fonte `stories/sync-unrelated-histories-repair.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Sync del 2026-11-19: merge a storie non correlate committato nel root, riparazione e prevenzione"
type: story
module: Xot
bmad: true
status: in-progress
priority: critical
created: 2026-11-19
updated: 2026-11-19
tags: [sync, merge, marker-conflitto, regressioni, phpstan, pest, forward-only]
qmd: "sync merge_remote_repo_2 allow-unrelated-histories marker regressioni file resuscitati blob antenato comune phpstan pest binding"
related:
  - ./module-sync-stale-snapshot-and-phpstan-zero.story.md
  - ../../../../../bashscripts/docs/operations/sync-repair-tools.md
  - ../../../../../docs/wiki/rules/merge-conflict-marker-resolution.md
~~~

</details>

Testo uguale o quasi a [Sync del 2026-11-19: riparazione e prevenzione](storie-aperte-0276-0437.md#0399-sync-unrelated-histories-repair-25c86c2616), [Sync del 2026-11-19: riparazione e prevenzione](storie-aperte-0042-0275.md#0183-sync-unrelated-histories-repair-9274c72c79). Originale: `git cat-file -p 7b293c01bbbba79c57fadc547642c4ada0619054`.
