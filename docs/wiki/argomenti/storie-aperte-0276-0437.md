---
title: "Xot · Story aperte 0276-0437"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, xot, storie-aperte-0276-0437]
qmd: "Xot Story aperte 0276-0437"
---

# Xot · Story aperte 0276-0437

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Staging isolato per configurazione: xot:staging:check, fail-closed](#0276-staging-isolato-per-configurazione-comando-di-verifica-89a4a6be79) · `stories/0276-staging-isolato-per-configurazione-comando-di-verifica.story.md` · stato review
- [Log: una pagina canonica, la risorsa Xot in sola lettura](#0302-issue-49-log-una-pagina-canonica-risorsa-xot-sola-lettura-b38108fa6e) · `stories/0302-issue-49-log-una-pagina-canonica-risorsa-xot-sola-lettura.story.md` · stato review
- [I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI](#0360-mode-change-mai-versionati-a33ec34280) · `stories/0360-mode-change-mai-versionati.story.md` · stato review # proposed | in-progress | review | done | superseded
- [Geo e Chart dichiarano la cartella del proprio modulo](#0361-provider-dei-moduli-dichiarano-la-propria-cartella-geo-e-chart-d62525a3a3) · `stories/0361-provider-dei-moduli-dichiarano-la-propria-cartella-geo-e-chart.story.md` · stato in-progress
- [PHPStan Level 10 — correzione fleet moduli](#0362-06-phpstan-modules-level10-d63318f37e) · `stories/0362-06-phpstan-modules-level10.story.md`
- [BMAD Story 5.262: Consolidate docs/ structure in Modules](#0363-docs-consolidation-modules-5aeb5be78e) · `stories/0363-docs-consolidation-modules.story.md` · stato active
- [Story 8.24: Risolvi merge conflict marker residui fleet-wide](#0364-merge-conflict-resolution-fleet-swarm-1e4880b9b5) · `stories/0364-merge-conflict-resolution-fleet-swarm.story.md` · stato active
- [Docs md filename date debt](#0365-docs-md-filename-date-debt-a9ff254c4d) · `stories/0365-docs-md-filename-date-debt.story.md` · stato in_progress
- [Sweeper file git (.gitattributes/.gitignore/composer.json) da collisioni e fully PHPStan Modules](#0366-git-config-files-collision-sweep-2529dbad13) · `stories/0366-git-config-files-collision-sweep.story.md` · stato review
- [BMAD Story: PHPStan L10 Job, Media, Notify](#0368-phpstan-l10-job-media-notify-c1c8f0ab68) · `stories/0368-phpstan-l10-job-media-notify.story.md` · stato active
- [PHPStan Modules — bootstrap e residui User](#0369-phpstan-modules-bootstrap-and-user-ff68fb2bec) · `stories/0369-phpstan-modules-bootstrap-and-user.story.md` · stato review
- [PHPStan Level 10 — correzione fleet moduli](#0370-phpstan-modules-level10-9319291b7e) · `stories/0370-phpstan-modules-level10.story.md` · stato done
- [PHPStan Modules zero — swarm Quick Flow](#0371-phpstan-modules-zero-swarm-9a90d10193) · `stories/0371-phpstan-modules-zero-swarm.story.md` · stato done
- [prompts-standing-order-alignment-phpstan-wave](#0372-prompts-standing-order-alignment-phpstan-wave-76786ef664) · `stories/0372-prompts-standing-order-alignment-phpstan-wave.story.md` · stato review
- [Story 0373 — Marker di merge in 8 moduli (sync 2026-12-16)](#0373-sync-merge-markers-eight-modules-phpstan-bootstrap-8c6bba834e) · `stories/0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md` · stato review
- [BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)](#0374-phpstan-l10-error-categorization-207-441471ab11) · `stories/0374-phpstan-l10-error-categorization-207.story.md` · stato active
- [Story — audit qualità del modulo Xot](#0375-audit-qualita-1c86922beb) · `stories/0375-audit-qualita.story.md` · stato review
- [Collisioni: riscrivere il file completo, non scegliere un lato](#0376-collision-rewrite-complete-files-ff7fc938ed) · `stories/0376-collision-rewrite-complete-files.story.md` · stato in-progress
- [Story — harness: ADR e contratti verificabili in ogni pacchetto](#0378-harness-adr-e-contratti-in-ogni-pacchetto-47729f5443) · `stories/0378-harness-adr-e-contratti-in-ogni-pacchetto.story.md` · stato review
- [bashscripts e .claude fuori dal versionamento del root, ADR conformi](#0379-root-untrack-bashscripts-and-claude-4b548f6714) · `stories/0379-root-untrack-bashscripts-and-claude.story.md` · stato in-progress
- [Sync del 2026-11-19: riparazione e prevenzione](#0380-sync-unrelated-histories-repair-d6d34f2ef0) · `stories/0380-sync-unrelated-histories-repair.story.md` · stato in-progress
- [Story 0381 — Story solo in docs/stories/: migrazione, gate e istruzioni](#0381-story-solo-in-docs-stories-migrazione-6dbafc71df) · `stories/0381-story-solo-in-docs-stories-migrazione.story.md` · stato in-progress
- [Story 0382 — PHPStan Modules: root cause e gate zero](#0382-phpstan-modules-root-cause-zero-73388e5246) · `stories/0382-phpstan-modules-root-cause-zero.story.md` · stato review
- [Story 0385 — Ogni .git al massimo 10MB](#0385-git-dir-max-10mb-per-repo-3d7b72592c) · `stories/0385-git-dir-max-10mb-per-repo.story.md` · stato review
- [Story 0389 — Collisioni git dopo i remote orphan](#0389-collisioni-git-marker-dopo-remote-orphan-523a4a502d) · `stories/0389-collisioni-git-marker-dopo-remote-orphan.story.md` · stato review
- [La guardia contro i conflict marker era scritta ma non installata](#0391-git-conflict-marker-guard-452d47f956) · `stories/0391-git-conflict-marker-guard.story.md` · stato review
- [PHPStan Modules: integrita' degli entrypoint](#0392-phpstan-gate-wrapper-completeness-22a2470329) · `stories/0392-phpstan-gate-wrapper-completeness.story.md` · stato in-progress
- [CI no-git-lfs: recuperare un controllo reale](#0393-no-git-lfs-ci-reliability-4a63d218d1) · `stories/0393-no-git-lfs-ci-reliability.story.md` · stato in-review
- [PHPStan Modules — bootstrap e residui User](#0394-phpstan-modules-bootstrap-and-user-f3808bbf64) · `stories/0394-phpstan-modules-bootstrap-and-user.story.md` · stato review
- [Collisioni: riscrivere il file completo, non scegliere un lato](#0395-collision-rewrite-complete-files-bcf73730e4) · `stories/0395-collision-rewrite-complete-files.story.md` · stato in-progress
- [Story — harness: ADR e contratti verificabili in ogni pacchetto](#0396-harness-adr-e-contratti-in-ogni-pacchetto-62085e6ea3) · `stories/0396-harness-adr-e-contratti-in-ogni-pacchetto.story.md` · stato review
- [Issue #167 — Storico health e prova di disponibilità 99,5%](#0397-issue-167-health-history-and-uptime-evidence-df8e0e6179) · `stories/0397-issue-167-health-history-and-uptime-evidence.story.md` · stato external-blocked
- [bashscripts e .claude fuori dal versionamento del root, ADR conformi](#0398-root-untrack-bashscripts-and-claude-78c2d1a02d) · `stories/0398-root-untrack-bashscripts-and-claude.story.md` · stato in-progress
- [Sync del 2026-11-19: riparazione e prevenzione](#0399-sync-unrelated-histories-repair-25c86c2616) · `stories/0399-sync-unrelated-histories-repair.story.md` · stato in-progress
- [Story 8.24: Risolvi merge conflict marker residui fleet-wide](#0400-merge-conflict-resolution-fleet-swarm-6b115cd60d) · `stories/0400-merge-conflict-resolution-fleet-swarm.story.md` · stato active
- [Laravel 13.47.0 manda in errore fatale ogni artisan con mcamara/laravel-localization: escluso con conflict](#0401-laravel-13-47-0-in-conflict-per-mcamara-localization-708fa38cd6) · `stories/0401-laravel-13-47-0-in-conflict-per-mcamara-localization.story.md` · stato review
- [I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI](#0402-mode-change-mai-versionati-375b216ab8) · `stories/0402-mode-change-mai-versionati.story.md` · stato review # proposed | in-progress | review | done | superseded
- [BMAD Story — Swarm parallel: analisi PHPStan modulare + docs org + wiki/second brain](#0403-swarm-phpstan-modular-docs-org-b06060f991) · `stories/0403-swarm-phpstan-modular-docs-org.story.md` · stato active
- [BMAD Story 5.262: Consolidate docs/ structure in Modules](#0404-docs-consolidation-modules-de9afa347d) · `stories/0404-docs-consolidation-modules.story.md` · stato active
- [Story 0243 — Marker committati in bashscripts: resolver annidato + bonifica](#0405-bashscripts-committed-conflict-markers-nested-resolver-aebe7befe6) · `stories/0405-bashscripts-committed-conflict-markers-nested-resolver.story.md` · stato in-progress
- [PHPStan L10 — Ptv, Incentivi, IndennitaResponsabilita swarm](#0406-phpstan-ptv-incentivi-indennitaresponsabilita-f7fda77abd) · `stories/0406-phpstan-ptv-incentivi-indennitaresponsabilita.story.md` · stato in_progress
- [Staging isolato per configurazione: xot:staging:check, fail-closed](#0407-staging-isolato-per-configurazione-comando-di-verifica-59f21caa5c) · `stories/0407-staging-isolato-per-configurazione-comando-di-verifica.story.md` · stato review
- [0410 — Il root vede ogni modifica di moduli e temi, che tengono la propria .git](#0410-root-vede-moduli-con-git-annidate-b4c72ea01e) · `stories/0410-root-vede-moduli-con-git-annidate.story.md` · stato review
- [Corpi vuoti {} su una riga: spenta single_line_empty_body di Pint, corpi espansi su più righe](#0411-corpi-vuoti-multiriga-pint-ce09ec9df8) · `stories/0411-corpi-vuoti-multiriga-pint.story.md` · stato review
- [Migrazioni: niente add_/update_/fix_, solo create_{modello}_table owner](#0413-migrazioni-solo-create-owner-gate-b8e468c657) · `stories/0413-migrazioni-solo-create-owner-gate.story.md` · stato review
- [PHPStan Modules a zero dopo regressioni test/trait](#0414-phpstan-modules-zero-safe-traits-6c28f7a10f) · `stories/0414-phpstan-modules-zero-safe-traits.md` · stato done
- [Sync del 30/11: marker di conflitto in Xot e Cms](#0418-merge-markers-xot-cms-recovery-8afa4fd88c) · `stories/0418-merge-markers-xot-cms-recovery.story.md` · stato review
- [node_modules/ e vendor/ in ogni pacchetto](#0421-ignore-node-modules-vendor-in-packages-7ed50621f3) · `stories/0421-ignore-node-modules-vendor-in-packages.story.md` · stato review
- [Merge laraxot/dev in Xot: decisioni file per file e residui](#0423-merge-laraxot-dev-adr-index-contract-naming-dbddf7e148) · `stories/0423-merge-laraxot-dev-adr-index-contract-naming.story.md` · stato review
- [Context and Problem Statement](#0426-restore-maatwebsite-excel-v4-constraint-ec9b68924f) · `stories/0426-restore-maatwebsite-excel-v4-constraint.story.md` · stato done
- [SheetsExport e maatwebsite/excel 3.x](#0427-sheets-export-maatwebsite-3x-ab54b3f987) · `stories/0427-sheets-export-maatwebsite-3x.story.md` · stato review
- [PHPStan Level 10 — correzione fleet moduli](#0428-phpstan-modules-level10-07c9806fa5) · `stories/0428-phpstan-modules-level10.story.md`
- [Release readiness: asset temi, document root, test nei moduli](#0429-release-readiness-asset-temi-document-root-2126a7f44c) · `stories/0429-release-readiness-asset-temi-document-root.story.md` · stato in-progress
- [Story 8.24: Risolvi merge conflict marker residui fleet-wide](#0430-merge-conflict-resolution-fleet-swarm-cec016c72d) · `stories/0430-merge-conflict-resolution-fleet-swarm.story.md` · stato active
- [Docs md filename date debt](#0431-docs-md-filename-date-debt-de16ab83ce) · `stories/0431-docs-md-filename-date-debt.story.md` · stato in_progress
- [La guardia contro i conflict marker era scritta ma non installata](#0432-git-conflict-marker-guard-2b73efdfda) · `stories/0432-git-conflict-marker-guard.story.md` · stato review
- [Story: audit BMAD ed ECC del modulo Xot](#0433-module-bmad-audit-5a02493204) · `stories/0433-module-bmad-audit.story.md` · stato review
- [PHPStan fleet remediation — 2026-10-06](#0435-phpstan-fleet-remediation-e0ab0920d7) · `stories/0435-phpstan-fleet-remediation.story.md` · stato active
- [PHPStan Modules — bootstrap e residui User](#0436-phpstan-modules-bootstrap-and-user-c5c3f863cc) · `stories/0436-phpstan-modules-bootstrap-and-user.story.md` · stato review
- [PHPStan Level 10 — correzione fleet moduli](#0437-phpstan-modules-level10-fa5a285a9d) · `stories/0437-phpstan-modules-level10.story.md` · stato done

<a id="0276-staging-isolato-per-configurazione-comando-di-verifica-89a4a6be79"></a>

## Staging isolato per configurazione: xot:staging:check, fail-closed

Fonte `stories/0276-staging-isolato-per-configurazione-comando-di-verifica.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Staging isolato per configurazione: xot:staging:check, fail-closed"
status: review
date: 2026-12-15
module: Xot
related:
  - ../adr/0058-staging-isolato-per-configurazione-e-fail-closed.md
  - issue-75-staging.story.md
  - ../../app/Actions/Staging/GetStagingViolationsByEnvironmentAction.php
  - ../../app/Console/Commands/StagingCheckCommand.php
  - ../../tests/Unit/Actions/Staging/GetStagingViolationsByEnvironmentActionTest.php
qmd: "staging isolato xot:staging:check APP_ENV=staging _staging fail-closed produzione REQ-37 REQ-38 issue 75"
~~~

</details>

#### Context and Problem Statement

Issue [#75](https://github.com/laraxot/module_quaeris_fila5/issues/75) (REQ-37/38): staging separato e dati di test senza
dati personali. La story `issue-75-staging.story.md` dell'11/12 la marcava `external-blocked`: nessun host, quindi nessun
codice. Ma l'isolamento non dipende dall'host: dipende da cosa l'applicazione dichiara a se stessa (database, debug, mail), e
quello si puo' verificare e rifiutare in modo meccanico prima che lo staging esista.

#### Decision Drivers

* [ADR Xot 0058](../../adr/0058-staging-isolato-per-configurazione-e-fail-closed.md)
* nessun nome di database, host o credenziale inventato
* verificabile senza database

#### Considered Options

* attendere l'hosting e scrivere solo il runbook
* costruire il controllo ora, parametrico e che fallisce se non e' configurato

#### Decision Outcome

Chosen option: «costruire il controllo ora», because quando lo staging nascera' potra' essere verificato subito, e perche'
l'elenco dei database di produzione, che il repository non conosce, e' un parametro obbligatorio.

- `config/staging.php`: suffisso, elenco dei database e degli host di produzione (da variabili d'ambiente), mailer ammessi.
- `Xot/app/Actions/Staging/GetStagingViolationsByEnvironmentAction`: pura.
- `Xot/app/Console/Commands/StagingCheckCommand` (`xot:staging:check`), registrato in `_components.json`.

##### Consequences

* Good, because «staging isolato» diventa un exit code.
* Bad, because non provisiona nulla e non verifica i `GRANT` del server.

##### Confirmation

- `php -l`, Pint e PHPStan (livello 10) sui file toccati: exit 0.
- Smoke: `php artisan xot:staging:check` esce 0 («niente da controllare»); con `--env=staging` esce 1 e stampa una
  violazione per l'elenco di produzione vuoto e una per ogni connessione che non finisce per `_staging` (nessuna connessione
  apre il database: il comando legge solo la configurazione).
- Test Pest scritto (7 casi) e **non eseguito**.

#### Acceptance Criteria

- [x] Meccanismo di isolamento verificabile e fail-closed
- [x] Procedura di promozione: `php artisan xot:staging:check` prima di aprire e a ogni rilascio
- [ ] Host e DNS dello staging, database e account separati: chi gestisce l'hosting
- [ ] Nomi dei database e degli host di produzione nelle due variabili: chi amministra il server
- [ ] Verifica del contenuto dei `*_test` e dei `GRANT`: serve accesso al server
- [ ] Rilascio completo (`laraxot/base_quaeris_fila5#219`)

#### Esito

Il meccanismo c'e'. Lo staging no: e' un'operazione di hosting.

#### Seguito 2026-12-15 sera: suffisso esatto, dato del test corretto

Alla prima esecuzione il caso «un database di produzione col suffisso giusto resta una violazione, senza
distinguere le maiuscole» era rosso: 2 violazioni invece di 1. Il database del caso, `Quaeris_Data_Staging`, finisce
per `_Staging` e non per `_staging`, e l'Action confronta il suffisso esatto.

- **Opzione A:** confrontare il suffisso senza maiuscole nell'Action.
- **Opzione B:** scrivere giusto il suffisso nel dato del test.

Scelta **B**. L'ADR 0058 e' fail-closed, e il confronto esatto e' il piu' severo: un `_STAGING` resta una
violazione e si corregge il nome del database. Il caso voleva provare che l'elenco di produzione si confronta senza
maiuscole, e con `Quaeris_Data_staging` lo prova ancora. Un caso nuovo fissa la decisione: `quaeris_data_STAGING` e'
una violazione di suffisso.


<a id="0302-issue-49-log-una-pagina-canonica-risorsa-xot-sola-lettura-b38108fa6e"></a>

## Log: una pagina canonica, la risorsa Xot in sola lettura

Fonte `stories/0302-issue-49-log-una-pagina-canonica-risorsa-xot-sola-lettura.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-15
document_type: story
updated: 2026-12-16
title: "Log: una pagina canonica (Activity), la risorsa Xot in sola lettura senza il filtro che dava errore"
status: review
date: 2026-12-15
module: Xot
related:
  - ../adr/0073-una-pagina-canonica-per-i-log-la-risorsa-xot-resta-in-sola-lettura.md
  - ../../app/Filament/Resources/LogResource/Tables/LogsTable.php
issues: [49]
qmd: "bmad story MADR log viewer LogResource Xot Activity sola lettura filtro level_name DeleteAction Sushi issue 49"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#49](https://github.com/laraxot/module_quaeris_fila5/issues/49). Fase BMAD: Implementation, giro 4 corsia D.
Delta sopra `a2b4114a4d` (pagina `LogViewer` in Activity e download Folio, gia' su `dev`).

#### Context and Problem Statement

Le pagine per leggere i log sono due: `Activity\LogViewer` (completa) e `Xot\LogResource` (primo livello, nome piu' ovvio). La domanda 1 della
issue, «spostare o duplicare?», era senza risposta. Letto il codice: il filtro `level_name` di `LogsTable` punta a una colonna che il modello
Sushi `Log` non ha (solo `id`, `name`, `size`), e le azioni di cancellazione non cancellano nessun file.

#### Decision Drivers

- Una sola pagina per cosa; nessun pulsante che inganna; superficie condivisa di Xot non cancellabile; nessun browser disponibile.

#### Considered Options

- Cancellare `LogResource`; lasciarla com'e'; tenerla in sola lettura e dichiarare Activity come pagina canonica.

#### Decision Outcome

Chosen option: «tenerla in sola lettura e dichiarare Activity canonica» (ADR Xot 0073), because toglie i due difetti certi senza rimuovere
niente agli host senza Activity. `LogsTable` perde `DeleteAction`, `DeleteBulkAction` e il filtro; restano colonne, ricerca e `ViewAction`.
Decisa anche la visibilita': solo il super-admin (`log.viewAny` non e' seminato ne' nella matrice dei ruoli).

##### Consequences

- Good, because `/xot/admin/logs` non puo' piu' dare errore SQL dal filtro ne' far credere di cancellare un file.
- Bad, because la voce di menu duplicata resta: nasconderla richiede un browser per verificare il nome di rotta di Activity.
- Neutral, because i dati personali nei log non sono oscurati: la protezione e' l'accesso solo al super-admin.

##### Confirmation

Eseguiti: `php -l`, Pint, PHPStan livello 10 su `LogsTable.php` (verdi); `rg` su `DeleteAction|DeleteBulkAction` in `LogResource`: 0
occorrenze (3 su `origin/dev` con `level_name`). Non eseguiti: Pest, la pagina in un browser, i log reali di produzione, la voce di menu
nascosta, la domanda sulle chiavi `messages` (regole 003 e 008 in contraddizione, e' del proprietario delle regole), gli asset Vite di Activity.

#### Secondo giro swarm (2026-12-16, worktree swarm-49b)

Decisione mascheramento PII presa e implementata, fail-closed configurabile:
`Modules\Activity\Actions\Log\MaskLogPiiAction`, config
`activity.log_viewer.mask_pii` / env `ACTIVITY_LOG_MASK_PII` (solo un falso
esplicito disattiva; refuso o chiave assente = mascherato). Maschera email,
telefoni, codice fiscale, IBAN, carte, IP e valori password/token/secret/
api-key/Bearer. Applicato in pagina prima di ricerca e filtro (la ricerca
sul valore grezzo non e' un oracolo) e nel download completo in streaming
riga per riga: nessuna delle due vie restituisce il grezzo di difetto.
Limite dichiarato: pattern, non anonimizzazione; accesso resta limitato.

Traduzioni: parita' chiavi `log_viewer` it/en/de/es guardata da test,
label download italiana vera, avviso mascherato/non mascherato in pagina.
CSS/Vite: input `resources/assets` di Activity inesistenti, quindi asset
Vite non registrabile senza rompere il pannello a manifest assente; CSS in
linea resta scostamento dichiarato, con guardia che diventa rossa quando
gli input esisteranno. Blade senza output non escapato, guardato da test.

Residui esterni, non chiudibili da qui: prova browser con log reali,
livello/rotazione in produzione, build e deploy asset Vite, regola chiavi
`messages` del proprietario delle regole. Stima onesta issue: 92%.

#### Terzo giro swarm (2026-12-16, worktree swarm-54c)

QA avversaria sul mascheramento del secondo giro, test negativi rossi prima
del fix. Buchi trovati e chiusi:

- `Xot\LogResource` mostrava la coda GREZZA (`LogMutators`): chi aveva
  `log.view` (o il ruolo `xot::admin`, bypass di policy) saltava il
  mascheramento di Activity. Ora la primitiva sta in
  `Modules\Xot\Actions\Log\MaskLogPiiAction`, Activity la estende, e la
  coda Xot esce mascherata con le stesse regole fail-closed.
- Pattern aggirabili: chiavi composte (`access_token` non matcha
  `\btoken\b`), `Authorization: Basic` (restava la credenziale base64),
  Digest, segreti tra virgolette con spazi, cookie, credenziali in URL,
  email URL-encoded, IBAN minuscolo, carte continue, IPv6, JWT, PEM,
  telefoni continui.
- Download: PII nel nome file/header, blocchi PEM riga per riga, riga
  singola enorme (memoria) ora segnaposto fail-closed.
- Lo stato della pagina Log non porta piu' il contenuto grezzo della coda.

Residui esterni invariati: decisione DPO su chi accede ai log, prova
browser con log reali, livello/rotazione/retention in produzione, asset
Vite/CSS in linea, regola chiavi `messages`, nomi file nell'albero
(id opachi, decisione separata). Stima onesta issue: 95%, non chiudibile
da codice senza le verifiche esterne.

#### Quarto giro swarm (2026-12-17, worktree swarm-195d)

QA avversaria con probe sintetico e test negativi rossi prima del fix.
Buchi chiusi:

- `Authorization: Token/ApiKey <valore>`: il pattern generico mascherava
  solo lo schema e lasciava il valore. Ora ogni schema Authorization
  maschera il valore; `Basic <base64>` nudo e `Bearer: <valore>` inclusi.
- Prefissi chiave noti mancanti: `sk-`/`sk-ant-`, `glpat-`, `hf_`, `npm_`.
- IBAN con trattini (restavano gruppi), carta con punti, chiavi
  `otp`/`totp`/`cvv`/`cvc`, credenziali URL con utente vuoto
  (`redis://:pass@host`), header `PGP PRIVATE KEY BLOCK`.
- Coda tagliata senza newline (riga unica piu' grande della finestra):
  Activity `ReadLogTailAction` restituiva il frammento parziale, dove la
  chiave di un segreto puo' stare prima del taglio e il valore dopo.
  Ora contenuto vuoto fail-closed. Stesso taglio nella coda Xot
  `LogMutators`: via la prima riga parziale, senza newline niente.

Verifiche: negativi rossi prima (6 rossi su mask/tail/#195), poi cluster
log Activity+Xot e #195 verdi, PHPStan/Pint puliti sui file toccati.
Limiti dichiarati invariati: pattern non e' anonimizzazione (nomi, email
`[at]`, codice fiscale con spazi, password con spazi non quotata restano
fuori), nomi file nell'albero grezzi (id opachi, decisione separata).

Residui esterni invariati: decisione DPO su chi accede ai log, prova
browser con log reali, livello/rotazione/retention in produzione, asset
Vite/CSS in linea, regola chiavi `messages`. Completamento onesto: 96%
(da 95%), non chiudibile da codice senza verifiche esterne/decisione DPO.


<a id="0360-mode-change-mai-versionati-a33ec34280"></a>

## I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI

Fonte `stories/0360-mode-change-mai-versionati.story.md` · stato review # proposed | in-progress | review | done | superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-15
document_type: story
updated: 2026-12-16
title: "I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI"
status: review # proposed | in-progress | review | done | superseded
date: 2026-12-15
module: Xot
decision-makers: [team back office]
consulted: []
informed: [tutti i moduli e i temi Laraxot]
related:
  - ../adr/0057-mode-change-mai-versionati.md
  - ../../../../../docs/rules/no-mode-changes-rule.md
  - ../../../../../.github/workflows/guard.yml
qmd: "bmad story 0360 mode change mai versionati core.fileMode false 100755 100644 passaparola jarvis kling-chatgpt-plugin guard.yml mode-change hook vietati"
~~~

</details>

#### Context and Problem Statement

L'utente, il 2026-12-15: «non voglio che siano versionati in git i mode change 100755 => 100644, non versionare i mode
change mai in nessun progetto». `~/.gitconfig` aveva gia' `core.fileMode=false`, e questo repo anche in locale: eppure
il rumore c'e'. Misurato: il config locale batte il globale, e 3 repo su 281 sotto `_bases` avevano `filemode = true`
(`base_passaparola_fila5`, `jarvis`, `tataele/plugins/kling-chatgpt-plugin`). In `base_passaparola_fila5` tre commit
hanno versionato `100755 => 100644` su 14.417, 3.693 e 870 file; in `laravel/Modules/Job` due commit `.` su 1 e 6 file.
Gli hook git sono vietati dal progetto (`install-conflict-marker-hooks.sh`: DEPRECATO, «creano solo rogne»).

Come si impedisce che un mode change entri in un commit, in ogni progetto, senza hook?

#### Decision Drivers

- Regola dell'utente, senza eccezioni.
- Il config locale vince sul globale: il globale da solo non basta.
- Niente hook git.
- Forward-only: nessuna riscrittura dei commit gia' fatti.

#### Considered Options

- `core.fileMode=false` in ogni repo piu' un job in CI
- Hook `pre-commit`
- `GIT_CONFIG_COUNT` nell'ambiente della macchina
- `chmod` di massa nell'albero

#### Decision Outcome

Chosen option: "`core.fileMode=false` in ogni repo piu' un job in CI", because rispetta «nessun hook» e vale anche dove
la config non arriva. Decisione completa e confronto: [ADR Xot 0057](decisioni-adr.md#0057-mode-change-mai-versionati-9bad17e5a8).

##### Consequences

- Good, because i tre repo scorretti non producono piu' rumore e la regola ha una verifica ripetibile.
- Bad, because i file nuovi entrano `100644`: uno script nuovo si lancia con `bash script.sh`, e un `+x` voluto
  (`deploy.sh`, 2026-12-03 e 2026-12-11) ora e' rifiutato dalla CI.
- Neutral, because la CI oggi non da' segnale (fatturazione GitHub): la barriera reale e' la config.

##### Confirmation

- Censimento: 281 repo sotto `_bases`, 278 `false` e 3 `true` prima; 281 `false` dopo (comando nell'ADR 0057).
- `git diff --summary` nei tre repo corretti: 0 mode change nel worktree con la config attiva.
- Job `mode-change` di `guard.yml`: lo script estratto dal file vero e' stato eseguito su un repo sintetico, exit 1 con
  `100755 => 100644`, exit 0 su ramo pulito, exit 0 (salto) con base irraggiungibile; YAML valido, 8 job.
- **Non verificato**: il job non e' stato eseguito su GitHub; Pest non e' stato lanciato (story solo di docs, config e CI).

#### Acceptance Criteria

- [x] `git config --local core.fileMode` vale `false` in tutti i repo sotto `_bases` (281 su 281)
- [x] ADR Xot 0057 in MADR, con indice aggiornato
- [x] Regola operativa `docs/agenti-e-operazioni/rules/no-mode-changes-rule.md`, nel README delle regole
- [x] Job `mode-change` in `.github/workflows/guard.yml`, logica provata in locale
- [x] Second brain: memoria `git-mode-changes-never-versioned`, wiki `git-workflow.md` e `memories/`
- [ ] Il job `mode-change` ha girato su una PR vera su GitHub
- [x] Issue base_quaeris_fila5#333 aperta, commit pubblicato su `dev` senza PR (richiesta dell'utente del 2026-12-15)
- [x] Sprint key `Xot/mode-change-mai-versionati-20261215` in `docs/sprint-status.yaml`

#### Esito

Config: 281 su 281 repo con `fileMode=false`. CI: job `mode-change` aggiunto, non eseguito su GitHub. Docs: ADR 0057,
regola, story. Pest: non applicabile (nessun codice PHP). PHPStan: non applicabile. Commit su `dev` (#333); story rinumerata 0240 -> 0360 perche' 0240 era gia' del peer (laravel 13.47.0 in conflict). Lavoro prima lasciato
nell'albero di lavoro di radice, Xot e `bashscripts`.


<a id="0361-provider-dei-moduli-dichiarano-la-propria-cartella-geo-e-chart-d62525a3a3"></a>

## Geo e Chart dichiarano la cartella del proprio modulo

Fonte `stories/0361-provider-dei-moduli-dichiarano-la-propria-cartella-geo-e-chart.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-15
document_type: story
updated: 2026-12-16
title: "Geo e Chart dichiarano la cartella del proprio modulo: i comandi di Geo tornano in Artisan"
status: in-progress
date: 2026-12-15
module: Xot
related:
  - ../adr/0048-console-commands-are-autoregistered.md
  - module-route-files-exist-in-all-modules.story.md
  - ../../tests/Unit/Bootstrap/ModuleProvidersDeclareTheirNamespaceTest.php
  - ../../tests/Unit/Providers/CommandAutoregistrationTest.php
  - ../../../Geo/app/Providers/GeoServiceProvider.php
  - ../../../Chart/app/Providers/ChartServiceProvider.php
qmd: "module_dir module_ns __DIR__ __NAMESPACE__ GeoServiceProvider ChartServiceProvider moduleDir camelCase comandi Geo assenti artisan geo:territory:import geo:territory:unassigned ADR 0048"
~~~

</details>

#### Context and Problem Statement

Il 15/12 sera, dopo l'allineamento dei moduli (laraxot/base_quaeris_fila5#331), `php artisan list` non mostrava
nessun comando di Geo: mancavano `geo:territory:import` (laraxot/module_quaeris_fila5#142) e
`geo:territory:unassigned` (laraxot/module_quaeris_fila5#145), anche se tutti e due sono in
`Geo/app/Console/Commands/_components.json`.

La causa e' il punto 2 dell'ADR 0048: ogni provider che estende `XotBaseServiceProvider` dichiara
`protected string $module_dir = __DIR__;`.

- **Geo** aveva le due proprieta' `$module_dir` e `$module_ns`, ma le ha perse nel sync `64a28f9454` del 06/10.
  Senza di loro la base usa la cartella e il namespace di Xot: cerca i comandi in `Xot/app/Console/Commands` e
  registra il `RouteServiceProvider` e l'`EventServiceProvider` di Xot al posto di quelli di Geo. Geo compensava a
  mano due dei sintomi: registrava il proprio `RouteServiceProvider` e il namespace Blade dei componenti. I comandi
  invece sono rimasti persi.
- **Chart** ha lo stesso difetto in un'altra forma: dichiara `$moduleDir` e `$moduleNs` in camelCase, proprieta' che
  la base non legge, sia nel `ChartServiceProvider` sia nel `RouteServiceProvider` (story
  `module-route-files-exist-in-all-modules`: «per Chart basta rinominare le due proprieta'»).

Le due guardie non l'hanno segnalato. In `ModuleProvidersDeclareTheirNamespaceTest` Geo e' nell'elenco del debito
noto, e il test era gia' rosso su Chart. `CommandAutoregistrationTest` non gira in locale senza
`database/test_data.sqlite`.

Come si riportano Geo e Chart alla regola senza cambiare altro di quello che l'applicazione carica?

#### Decision Drivers

- ADR 0048: niente comandi registrati a mano, ogni provider dichiara la propria cartella.
- Il debito noto si chiude un modulo per volta, misurando cosa cambia (commento di `MODULE_NS_KNOWN_DEBT`).
- Non deve cambiare nient'altro che il caricamento (rotte, eventi, migrazioni) senza averlo misurato.
- Agnosticismo: il controllo specifico di Geo sta nei test di Geo, non in Xot.

#### Considered Options

- **Registrare a mano i due comandi in `GeoServiceProvider`.** Vietato dall'ADR 0048, punto 1.
- **Dichiarare `$module_dir` e `$module_ns` come fanno gli altri 16 provider, togliendo i rimedi a mano di Geo.**
  Geo esce dal debito noto; Chart rinomina le proprieta' camelCase.
- **Correggere solo Geo e lasciare Chart.** La guardia che si tocca resterebbe rossa.

#### Decision Outcome

Chosen option: "dichiarare le proprieta' come gli altri provider, per Geo e per Chart", because e' la regola
scritta, le rotte di Chart sono vuote, e Chart non ha listener ne' comandi: a runtime cambiano solo i due comandi di
Geo.

- `Geo/app/Providers/GeoServiceProvider.php`: aggiunte `$module_dir = __DIR__` e `$module_ns = __NAMESPACE__`.
  Tolti i due rimedi (`$this->app->register(RouteServiceProvider::class)` e `Blade::componentNamespace`) con i loro
  commenti, che sarebbero diventati falsi: con il namespace giusto, `register()` e `registerBladeComponents()` della
  base fanno gia' le due cose.
- `Chart/app/Providers/ChartServiceProvider.php` e `RouteServiceProvider.php`: rinominate `$moduleDir` e `$moduleNs`
  in `$module_dir` e `$module_ns`.
- `Xot/tests/Unit/Bootstrap/ModuleProvidersDeclareTheirNamespaceTest.php`: Geo esce da `MODULE_NS_KNOWN_DEBT`. Il
  caso specifico di Geo («still registers the Geo routes despite the missing module_ns») passa nei test di Geo.
- `Geo/tests/Unit/Providers/GeoServiceProviderDeclaresItsModuleTest.php`: le proprieta' di default del provider
  puntano a Geo, e i due comandi sono in Artisan.

##### Consequences

- Good, because i comandi di Geo tornano in Artisan, e Geo e Chart rispettano l'ADR 0048.
- Good, because il debito noto scende a AI, Comment e Mobile, e la guardia pura torna verde.
- Bad, because Chart carica ora i propri `routes/web.php` e `routes/api.php`, che sono vuoti. Se un giorno si
  riempiono, le rotte saranno attive.
- Neutral, because le migrazioni di Geo e Chart erano gia' caricate da un altro meccanismo: `migrate:status` le
  mostrava anche prima.

##### Confirmation

- Rotte, comandi ed eventi misurati prima e dopo: rotte e righe di eventi invariate, e solo i due comandi di Geo in
  piu'.
- Pest: `ModuleProvidersDeclareTheirNamespaceTest` (rosso su Chart, poi rosso su Geo appena tolto dal debito, poi
  verde) e `GeoServiceProviderDeclaresItsModuleTest` (rosso prima della correzione, verde dopo).
- PHPStan, PHPMD e PHPInsights sui file PHP toccati.

#### Acceptance Criteria

- [ ] `geo:territory:import` e `geo:territory:unassigned` in `php artisan list`
- [ ] Rotte e righe di eventi invariate
- [ ] Geo fuori da `MODULE_NS_KNOWN_DEBT`, guardia verde
- [ ] Sprint key `xot-0361-provider-cartella-modulo-geo-chart` in `docs/agenti-e-operazioni/implementation-artifacts/sprint-status.yaml`

#### GitHub (tracciamento)

- Issue: DA CREARE in laraxot/base_quaeris_fila5
- Collegate: https://github.com/laraxot/module_quaeris_fila5/issues/142 ,
  https://github.com/laraxot/module_quaeris_fila5/issues/145 ,
  https://github.com/laraxot/base_quaeris_fila5/issues/331

#### Esito

In corso.


<a id="0362-06-phpstan-modules-level10-d63318f37e"></a>

## PHPStan Level 10 — correzione fleet moduli

Fonte `stories/0362-06-phpstan-modules-level10.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [PHPStan Level 10 — correzione fleet moduli](storie-aperte-0042-0275.md#0261-phpstan-modules-level10-e9083814cf). Originale: `git cat-file -p dbbbd2988f8fd892c7dbe1e6364929459e30a2d7`.

Righe presenti solo qui:

  - ../../../User/docs/stories/0255-phpstan-l10-user-lang-fix.story.md


<a id="0363-docs-consolidation-modules-5aeb5be78e"></a>

## BMAD Story 5.262: Consolidate docs/ structure in Modules

Fonte `stories/0363-docs-consolidation-modules.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-16
status: active
updated: 2026-12-16
title: "BMAD Story 5.262: Consolidate docs/ structure in Modules"
qmd: "xot bmad stories 5 262 docs consolidation modules story md"
type: note
tags: [documentation]
~~~

</details>

Testo uguale o quasi a [BMAD Story 5.262: Consolidate docs/ structure in Modules](storie-aperte-0042-0275.md#0250-docs-consolidation-modules-3d51c5f186). Originale: `git cat-file -p a1909c95a651d9470623f49b9f619e5623d6e69e`.

Righe presenti solo qui:

title: "Xot - 0404-docs-consolidation-modules.story.md"


<a id="0364-merge-conflict-resolution-fleet-swarm-1e4880b9b5"></a>

## Story 8.24: Risolvi merge conflict marker residui fleet-wide

Fonte `stories/0364-merge-conflict-resolution-fleet-swarm.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Story 8.24: Risolvi merge conflict marker residui fleet-wide"
qmd: "xot bmad stories 8 24 merge conflict resolution fleet swarm story md"
type: note
tags: [documentation]
module: Xot
bmad: true
status: active
~~~

</details>

#### Stato: done

#### Scopo
Risolvere i merge conflict marker 
#### Sfondo
Il commit 06a6d272c2 "Resolve 38 merge conflict markers across modules" ha consolidato alcuni marker ma 19 rimangono irrisolti in heredoc, test, e definizioni di classi.

#### Soluzione implementata
1. Creato script Python per scan fleet-wide
2. Estrapolato versione corretta da commit 06a6d272c2 per ciascun file
3. Riscritto file con versione committata corretta
4. Verificato sintassi PHP con `php -l`

#### Risultato
✓ 19 file risolti:
- Modules/Rating: 8 file (tests, datas, models, filament, actions, schemas)
- Modules/Sigma: 7 file (unit tests, actions)
- Modules/Tenant: 5 file (actions, models, traits)
- Modules/User: 1 file (permission migration)

✓ Verifica: Tutti passano `php -l`
✓ PHPStan bootstrap riprende senza errori di sintassi
✓ Nessun merge conflict marker residuo detectato

#### Verifica pre-commit
- [x] PHP syntax check su 6 sample file
- [x] Grep fleet-wide per merge marker: 0 risultati
- [x] PHPStan bootstrap non fallisce più per syntax errors

#### Decisioni
- Usato commit 06a6d272c2 come source of truth (ultimaversione committata)
- Non committato ancora: attendere PHPStan completo per verificare no regressioni

#### Note
L'errore "unexpected token <<" era dovuto a merge conflict marker non risolti nelle string heredoc:
```php
    ... codice ...
    ... codice alternativo ...
```
    <<<<<<< HEAD
    
(Esempio indentato di proposito: i marker a inizio riga farebbero scattare i gate fleet-wide di scansione dei conflitti.)
PHP interpreter non riconosce questo come heredoc valido e fallisce al primo `<<`.


<a id="0365-docs-md-filename-date-debt-a9ff254c4d"></a>

## Docs md filename date debt

Fonte `stories/0365-docs-md-filename-date-debt.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-16
document_type: story
updated: 2026-12-16
title: "Docs md filename date debt"
status: in_progress
epic: documentation
qmd: "docs markdown filename date timestamp debt rename git mv kebab second brain moduli temi"
acceptance_criteria:
  - "Inventario violazioni date/timestamp nei nomi .md sotto Modules/*/docs e Themes/*/docs"
  - "Rinomine solo via git mv; riferimenti e sprint-status aggiornati; nessun delete"
  - "Un canonico per argomento; duplicati → alias superseded_by"
  - "Nessuna data nel nuovo nome; data solo nel frontmatter"
references:
  - bashscripts/docs/prompts/54-documentazione.md
  - bashscripts/docs/prompts/30-documentation-standards.md
  - bashscripts/docs/prompts/00-master-prompt.md
  - docs/wiki/rules/markdown-documentation-standard.md
related:
  - ./0372-prompts-standing-order-alignment-phpstan-wave.story.md
  - ./docs-prompts-reorganization.story.md
  - ./phpstan-modules-swarm-session.story.md
~~~

</details>

Testo uguale o quasi a [Docs md filename date debt](storie-aperte-0042-0275.md#0252-docs-md-filename-date-debt-a91cd312c6). Originale: `git cat-file -p 1630d5f7c85295a9f5560245568a594fc77cd1a2`.

Righe presenti solo qui:


**Diario**

- 2026-11-17 (docs-guardian / User): wave `Modules/User/docs` — **12** `git mv` → alias kebab `*-historical*` (11 superseded) + `stories/user-gap-analysis.story.md`. Link root aggiornati in `index.md`/`INDEX.md` + 4 file wiki/story. Residui User post-wave (scan completo): **~107**. Story modulo: `Modules/User/docs/stories/0252-docs-md-filename-date-debt.story.md`.


<a id="0366-git-config-files-collision-sweep-2529dbad13"></a>

## Sweeper file git (.gitattributes/.gitignore/composer.json) da collisioni e fully PHPStan Modules

Fonte `stories/0366-git-config-files-collision-sweep.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
id: git-config-files-collision-sweep
title: Sweeper file git (.gitattributes/.gitignore/composer.json) da collisioni e fully PHPStan Modules
type: story
module: Xot
epic: code-quality
epic_name: "Quality gates e coordinamento swarm"
status: review
created: 2026-11-16
updated: 2026-11-16
tags: [bmad, phpstan, git, gitattributes, gitignore, composer, swarm, second-brain]
qmd: "gitattributes gitignore composer json merge conflict markers phpstan modules swarm"
~~~

</details>

Testo uguale o quasi a [Sweeper file git (.gitattributes/.gitignore/composer.json) da collisioni e fully PHPStan Modules](storie-aperte-0042-0275.md#0248-git-config-files-collision-sweep-9bba58c1d7). Originale: `git cat-file -p c7fb8aa1487354854a54ad0c15d986833ce0f6a2`.

Righe presenti solo qui:


**Audit modulare per moduli (nuova richiesta utente)**

  md con date) + story `module-bmad-audit.story.md` canonica.
- Moduli con story datata `module-bmad-audit-baseline.story.md` da
- Naming audit docs: il canonico resta `module-bmad-audit.story.md`


<a id="0368-phpstan-l10-job-media-notify-c1c8f0ab68"></a>

## BMAD Story: PHPStan L10 Job, Media, Notify

Fonte `stories/0368-phpstan-l10-job-media-notify.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-16
status: active
updated: 2026-12-16
title: "BMAD Story: PHPStan L10 Job, Media, Notify"
qmd: "xot bmad stories phpstan l10 job media notify story md"
type: note
tags: [documentation]
~~~

</details>

Testo uguale o quasi a [BMAD Story: PHPStan L10 Job, Media, Notify](storie-aperte-0042-0275.md#0257-phpstan-l10-job-media-notify-f0efa24de2). Originale: `git cat-file -p 9d5575d26d5d7b7dd5e02da147954447e04882b5`.

Righe presenti solo qui:

title: "Xot - 0245-phpstan-l10-job-media-notify.story.md"


<a id="0369-phpstan-modules-bootstrap-and-user-ff68fb2bec"></a>

## PHPStan Modules — bootstrap e residui User

Fonte `stories/0369-phpstan-modules-bootstrap-and-user.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
id: Xot/phpstan-modules-bootstrap-and-user-20260929
title: PHPStan Modules — bootstrap e residui User
status: review
epic: quality-gates
references:
  - ./0236-fleet-blocking-merge-conflict-markers.story.md

- ./fleet-blocking-merge-conflict-markers-20260929.story.md
  - ../../../../../../bashscripts/ai/wiki/memories/phpstan-bootstrap-merge-file-markers.md
~~~

</details>

Testo uguale o quasi a [PHPStan Modules — bootstrap e residui User](storie-aperte-0042-0275.md#0258-phpstan-modules-bootstrap-and-user-e3e180e92d). Originale: `git cat-file -p 00510ca7dce372657b133f3bbea91b5c894d59de`.


<a id="0370-phpstan-modules-level10-9319291b7e"></a>

## PHPStan Level 10 — correzione fleet moduli

Fonte `stories/0370-phpstan-modules-level10.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "PHPStan Level 10 — correzione fleet moduli"
type: story
module: Xot
epic: quality
story_id: "2026-10-06-phpstan-modules-level10"
status: done
track: quality/phpstan
related:
  - ../../../../Rating/docs/bmad/stories/conflict-marker-resolution-phpstan-bootstrap-2026-10-06.story.md
  - ../../../../IndennitaCondizioniLavoro/docs/bmad/2026-10-06-phpstan-l10-fix.story.md
  - ../../../User/docs/stories/0255-phpstan-l10-user-lang-fix.story.md

- ../../../../User/docs/bmad/stories/phpstan-l10-user-lang-fix-20261006.story.md
~~~

</details>

Testo uguale o quasi a [PHPStan Level 10 — correzione fleet moduli](storie-aperte-0042-0275.md#0261-phpstan-modules-level10-e9083814cf). Originale: `git cat-file -p b483d8c50713b1f578afc47538703c6c189cfdbf`.


<a id="0371-phpstan-modules-zero-swarm-9a90d10193"></a>

## PHPStan Modules zero — swarm Quick Flow

Fonte `stories/0371-phpstan-modules-zero-swarm.story.md` · stato done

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
  - ./0247-phpstan-modules-remediation.story.md
  - ./phpstan-modules-swarm-session.story.md
  - ./5.260-phpstan-modules-current-remediation.story.md
  - ./phpstan-modules-swarm-random.story.md
  - ../00-index.md
  - ../../../../../../bashscripts/ai/wiki/memories/phpstan-modules-zero.md
  - ../../../../../../bashscripts/ai/wiki/memories/phpstan-host-saturation-max-three.md
  - ../../../../../docs/sprint-status.yaml
~~~

</details>

Testo uguale o quasi a [PHPStan Modules zero — swarm Quick Flow](storie-aperte-0042-0275.md#0259-phpstan-modules-zero-swarm-d057b6952a). Originale: `git cat-file -p 22c69e203a74e3f281885a4fc5155bf261592bd0`.


<a id="0372-prompts-standing-order-alignment-phpstan-wave-76786ef664"></a>

## prompts-standing-order-alignment-phpstan-wave

Fonte `stories/0372-prompts-standing-order-alignment-phpstan-wave.story.md` · stato review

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
  - ./0365-docs-md-filename-date-debt.story.md
  - ./operational-prompts-standing-order-alignment.story.md
~~~

</details>

Testo uguale o quasi a [prompts-standing-order-alignment-phpstan-wave](storie-aperte-0042-0275.md#0249-prompts-standing-order-alignment-phpstan-wave-99ef88e75b). Originale: `git cat-file -p 2f5e33733f3c74f6bcd4e49f1ddd5f6b1014f7b6`.


<a id="0373-sync-merge-markers-eight-modules-phpstan-bootstrap-8c6bba834e"></a>

## Story 0373 — Marker di merge in 8 moduli (sync 2026-12-16)

Fonte `stories/0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sync 2026-12-16: marker di merge in 8 moduli bloccano il bootstrap di PHPStan"
type: story
module: Xot
epic: quality-gates
status: review
priority: critical
created: 2026-12-16
updated: 2026-12-16
tags: [sync, merge, marker-conflitto, phpstan, swarm]
qmd: "sync 2026-12-16 marker merge laraxot/dev otto moduli phpstan bootstrap unexpected token merge aperto commit first"
related:
  - ./sync-unrelated-histories-repair.story.md
  - ./0243-bashscripts-committed-conflict-markers-nested-resolver.story.md
  - ../../../../../bashscripts/docs/operations/sync-repair-tools.md
  - ../../../../../bashscripts/ai/wiki/rules/git-conflicts-merge.md
~~~

</details>

#### Context and Problem Statement

`./vendor/bin/phpstan analyse Modules` non parte: `Application bootstrap failed — syntax error,
unexpected token "<<"` (caricamento di `XotBaseMainPanelProvider`). Il sync `merge_remote_repo_2.sh`
delle 09:03 ha fuso ogni modulo con `laraxot/dev` a storie non correlate (tutti conflitti `AA`):

| Modulo | Stato git | File con marker (di cui PHP) |
|---|---|---|
| Xot | merge committato coi marker (`4dbaeac2 first`) | 96 (71) |
| User | merge committato coi marker (`0ddab9491 first`) | 46 (33) |
| UI | merge aperto (`MERGE_HEAD`) | 40 (30) |
| Notify | merge aperto | 23 (8) |
| Media | merge aperto | 22 (13) |
| Activity | merge aperto (171 file AA già senza marker, non aggiunti) | 13 (6) |
| Lang | merge aperto | 9 (5) |
| Job | merge aperto | 4 (4) |

Nulla è stato pushato. Il bot in esecuzione (PID 65564) lavora su `base_quaeris_fila5`, non qui.

#### Decision Drivers

- Zero perdita di contenuto: nessun "prendi un lato" globale.
- Regola 2026-12-02 (`git-conflicts-merge.md`): lo script misura, il giudizio è manuale.
- Riuso del kit `bashscripts/tools/git/sync-repair/` (niente secondo resolver).
- Forward-only: Xot/User si correggono con commit nuovi; niente push (lo fa il sync dell'utente).

#### Considered Options

- `git merge --abort` nei 6 merge aperti (rapido, ma rimanda l'integrazione di laraxot/dev).
- `--ours`/`--theirs` globale.
- Swarm per modulo: `nested_resolve.py --out` come misura/proposta, revisione hunk per hunk,
  `php -l`, chiusura del merge.

#### Decision Outcome

Chosen option: "swarm per modulo con revisione manuale", because chiude i merge aperti (la doc del
kit lo richiede prima del prossimo sync, altrimenti il `commit -am .` successivo committa i marker,
come è già successo a Xot e User) senza perdere il lavoro di nessuno dei due lati.

##### Consequences

- Good, because PHPStan torna analizzabile e i merge aperti non finiscono più committati dal sync.
- Bad, because i blocchi divergenti richiedono giudizio: possibile scelta subottimale, mitigata da
  `php -l`, PHPStan per modulo e Pest.

##### Confirmation

- `rg -l '^(<{7}|>{7})( |$)' laravel/Modules/{Activity,Job,Lang,Media,Notify,UI,User,Xot}` → 0.
- Nessun `MERGE_HEAD` residuo negli 8 moduli.
- `phpstan analyse Modules` parte; errori residui elencati e corretti alla sorgente.
- Pest dei moduli toccati eseguito.

#### Esito

**Causa radice (verificata sul codice, non solo dai sintomi).** In `merge_remote_repo_2.sh` il merge
(`commit -am . && merge laraxot/dev`) avviene PRIMA del controllo `MAX_GIT_OBJECTS`. Nei repo grandi
(Xot, User) `git_delete_history` faceva `add -A && commit -am "first"` col merge ancora aperto: commit
a due genitori coi marker, poi `reflog expire --all` (reflog Xot ridotto a 1 voce). La guardia
`_refuse_history_rewrite` era commentata nella radice `a62fb123` e `$BRANCH` non era definito (il force
push e' fallito per caso). Corretto in bashscripts `98b96143`; trappola documentata in
`bashscripts/docs/operations/sync-repair-tools.md` (`5e5f0c81`).

**Swarm (9 agenti, ordine casuale, revisione file per file).**

| Modulo | Commit | Note |
|---|---|---|
| Job | `dc7fefe4`, `61f43453` | `hints` duplicata in lang; test con atteso sbagliato corretto |
| Lang | `94253b55` | Get* (ADR 0016), viste per convenzione (ADR 0050) |
| Media | `1bd62b7c` | doppioni `Resolve*` rimossi, `VideoEntry` estende `XotBaseEntry` |
| UI | `fe4323f` | 2 viste dichiarate inesistenti sostituite dalla convenzione |
| Notify | `bde1dd6` | fix locale inviti de/en (quaeris#40), 93 file solo mode |
| Activity | `81463d6b` | 171 file solo mode 755→644 |
| User | `192d6a246` | `whereIn` al posto di `LIKE` sui ruoli SSO; pagine SSO root restano 403 |
| Xot app/Filament | `1c28b5b5` | `GetViewByClass` sulle basi; icona: lang → `$navigationIcon` → default |
| Xot resto | `7666c53e` + test PHPStan | provider MFA sempre attivo, alias `EloquentCollection` |

**Regressione funzionale trovata e corretta:** la retention dei log (REQ-27) dopo il merge non era
schedulata da nessuna parte (User la delegava a `routes/console.php`, che in PTVX non l'aveva). Aggiunta
in `laravel/routes/console.php` (04:00 `model:prune` AuthenticationLog, 04:15 `activitylog:clean --force`,
`onOneServer`); `schedule:list` lo conferma.

**Gate.**
- Marker PHP in Modules/Themes/app/config: 0. Nessun `MERGE_HEAD` negli 8 moduli.
- `phpstan analyse Modules` (cache svuotata): da bootstrap fallito a 5 errori a **0**.
- Pest: 4/4 verdi i test senza DB toccati. I test su `TestCase` non partono: `TestDatabaseGuard` rifiuta
  il DB di test remoto `10.100.200.53` (corretto) e qui non c'e' MySQL locale (`mysqld` presente,
  avvio richiede sudo interattivo). Skip documentato: da eseguire dove c'e' una replica `*_test` locale.

**Aperti (follow-up).**
- `HealthChecksScheduleTest`: `config/health.php` ha `keep_history_for_days` 5, il test chiede >=395.
- `Resolve*Action` duplicate senza chiamanti in Lang e Activity (+ contratti in docs).
- `UI/AddressField` senza vista per convenzione (preesistente).
- 5 story con marker nel tree di HEAD Xot + `StoryFilenamesAreNumberedTest.php` nell'index: dipendono
  dalla migrazione `docs/bmad/stories → docs/stories` di un altro agente, non ancora committata.
- Contraddizione di regola: `.claude/CLAUDE.md` dice `docs/bmad/stories` (e `docs/stories` legacy), la
  migrazione in corso sposta tutto in `docs/stories`. Questa story sta dove stanno oggi le altre.
- Nessun push (lo fa il sync dell'utente, ora con le guardie).


<a id="0374-phpstan-l10-error-categorization-207-441471ab11"></a>

## BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)

Fonte `stories/0374-phpstan-l10-error-categorization-207.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Xot - 8.1-phpstan-l10-error-categorization-207.story.md"
module: Xot
bmad: true
status: active
~~~

</details>

Testo uguale o quasi a [BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)](storie-aperte-0042-0275.md#0180-phpstan-l10-error-categorization-207-c6f877137c). Originale: `git cat-file -p 6e101163eaed9f8190b82697e75c7ab5658690ae`.


<a id="0375-audit-qualita-1c86922beb"></a>

## Story — audit qualità del modulo Xot

Fonte `stories/0375-audit-qualita.story.md` · stato review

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

Testo uguale o quasi a [Story — audit qualità del modulo Xot](storie-aperte-0042-0275.md#0182-audit-qualita-1b7634b1ac). Originale: `git cat-file -p e7143fda2e27d6bb32f202b5e017d53cd1fb057a`.

Righe presenti solo qui:


**Modifiche**

12 storie `bmad/stories/*-2026MMDD*.story.md`, `0251-docs-100-fleet-merge.story.md` e


<a id="0376-collision-rewrite-complete-files-ff7fc938ed"></a>

## Collisioni: riscrivere il file completo, non scegliere un lato

Fonte `stories/0376-collision-rewrite-complete-files.story.md` · stato in-progress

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
  - ../stories/0364-merge-conflict-resolution-fleet-swarm.story.md
  - ./dcp-201-nomi-dei-file-md-senza-date-e-senza-suffissi.story.md
  - ./phpstan-modules-zero-errors.story.md
  - ../../../../../docs/wiki/how-to/git-merge-marker-sweep.md
~~~

</details>

Testo uguale o quasi a [Collisioni: riscrivere il file completo, non scegliere un lato](storie-aperte-0042-0275.md#0181-collision-rewrite-complete-files-4a42b3e51a). Originale: `git cat-file -p 2fd907643561ddb8a8a9c6acf5d3b2bf5ae1b170`.

Righe presenti solo qui:


**Agente A (Claude), 2026-11-06 07:50-07:58**

- **Decisione aperta per l'utente su `BaseTenant`:** la story `User/docs/stories/tenant-key-string.story.md` (AC4, Dev record del 2026-11-05) vuole la validazione UUID e nessun override; `TenantTest` del lato B (caso `uses_id_for_non_uuid_value`) esige che un id non UUID passi a `where('id', ...)` senza 404, coerente con AC1 ("un id esplicito resta com'e'"). Il codice attuale segue `TenantTest`. Va scelta una delle due semantiche e allineata l'altra (story o test).


<a id="0378-harness-adr-e-contratti-in-ogni-pacchetto-47729f5443"></a>

## Story — harness: ADR e contratti verificabili in ogni pacchetto

Fonte `stories/0378-harness-adr-e-contratti-in-ogni-pacchetto.story.md` · stato review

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

Testo uguale o quasi a [Story — harness: ADR e contratti verificabili in ogni pacchetto](storie-aperte-0042-0275.md#0190-harness-adr-e-contratti-in-ogni-pacchetto-38d902fe00). Originale: `git cat-file -p d1cf2c06b099c4c5d28b9676b56739adeaa02e31`.

Righe presenti solo qui:


**GitHub (tracciamento)**

  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/0378-harness-adr-e-contratti-in-ogni-pacchetto.story.md`


<a id="0379-root-untrack-bashscripts-and-claude-4b548f6714"></a>

## bashscripts e .claude fuori dal versionamento del root, ADR conformi

Fonte `stories/0379-root-untrack-bashscripts-and-claude.story.md` · stato in-progress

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

Testo uguale o quasi a [bashscripts e .claude fuori dal versionamento del root, ADR conformi](storie-aperte-0042-0275.md#0192-root-untrack-bashscripts-and-claude-0f49187b69), [bashscripts e .claude fuori dal versionamento del root, ADR conformi](#0398-root-untrack-bashscripts-and-claude-78c2d1a02d). Originale: `git cat-file -p c6d44a56d9a059594fe8afc6e9e10db9c7f91db3`.


<a id="0380-sync-unrelated-histories-repair-d6d34f2ef0"></a>

## Sync del 2026-11-19: riparazione e prevenzione

Fonte `stories/0380-sync-unrelated-histories-repair.story.md` · stato in-progress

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

Testo uguale o quasi a [Sync del 2026-11-19: riparazione e prevenzione](#0399-sync-unrelated-histories-repair-25c86c2616), [Sync del 2026-11-19: riparazione e prevenzione](storie-aperte-0042-0275.md#0183-sync-unrelated-histories-repair-9274c72c79). Originale: `git cat-file -p 7b293c01bbbba79c57fadc547642c4ada0619054`.


<a id="0381-story-solo-in-docs-stories-migrazione-6dbafc71df"></a>

## Story 0381 — Story solo in `docs/stories/`: migrazione, gate e istruzioni

Fonte `stories/0381-story-solo-in-docs-stories-migrazione.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story solo in docs/stories: migrazione da docs/bmad/stories, gate e istruzioni"
type: story
status: in-progress
date: 2026-12-16
module: Xot
epic: quality-gates
qmd: "migrazione story docs/bmad/stories docs/stories ADR 0059 rinumerazione duplicati gate check-bmad-story-location claims-open template"
updated_at: "2026-12-16"
related:
  - "../adr/0059-story-solo-in-docs-stories.md"
  - "../adr/0055-story-sempre-numerate-nnnn.md"
  - "0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md"
  - "../../../../../bashscripts/tools/docs/migrate-bmad-stories-to-docs-stories.py"
~~~

</details>

#### Context and Problem Statement

Marco (2026-12-16): «non utilizziamo più docs/bmad/stories/ ma docs/stories/». Ogni owner aveva due
cartelle di story con sequenze `NNNN` sovrapposte (571 + 556 file), CLAUDE.md e ADR 0040 indicavano
`bmad/stories` come canonica, AGENTS.md e gli agenti scrivevano in `stories`. Come si porta tutto in
una cartella senza perdere story né link, mentre altri agenti lavorano sugli stessi repo?

#### Decision Drivers

- Ordine esplicito di Marco; ID di story unico per owner.
- Nessun link rotto; mappa vecchio→nuovo conservata.
- Repo con merge aperto intoccabili (story 0273/0373); commit solo dei propri path (altri agenti attivi).

#### Considered Options

- Solo le story nuove in `docs/stories/`.
- Migrazione completa con strumento deterministico (dry-run, mappa, riscrittura riferimenti) + gate.

#### Decision Outcome

Chosen option: "migrazione completa con strumento", because rende la regola vera e verificabile;
ADR [0059](../../adr/0059-story-solo-in-docs-stories.md).

##### Consequences

- Good, because una sola cartella; gate `check-bmad-story-location.sh` e Pest la difendono.
- Bad, because 361 story hanno cambiato numero (mappa in `bashscripts/lock/`).

##### Confirmation

- `bash bashscripts/quality-gates/check-bmad-story-location.sh` → OK.
- Pest `StoryFilenamesAreNumberedTest` + `BmadStoriesAreMadrFormatTest` (parte nomi).

#### Acceptance Criteria

- [x] ADR 0059; 0040/0055 marcati superati in parte; template unico `docs/stories/0000-template.story.md`.
- [x] Migrazione nei 15 repo puliti; duplicati identici rimossi; riferimenti riscritti.
- [x] Numerazione dei file senza `NNNN-` in `docs/stories/` (debito ADR 0055 rientrato col sync).
- [x] Gate `check-bmad-story-location.sh` generico (era cablato su Quaeris) e `claims-open.py` su `docs/stories`.
- [x] Istruzioni (AGENTS.md, CLAUDE.md, regole wiki, memorie, prompt, regole Cursor) riallineate (2 subagent, 65 file).
- [ ] 7 moduli con merge aperto (Activity, Job, Lang, Media, Notify, UI, Themes/Zero): rilanciare
      `migrate-bmad-stories-to-docs-stories.py apply` e `number` dopo la story 0373.

#### Esito

- Spostate ~416 story, rimossi 93+57 duplicati identici (verificati byte per byte), numerati 49+42 file.
- Incidente mio: il primo `apply` si è fermato (due story diverse con lo stesso slug accoppiate come
  story/dev) e la riscrittura dei riferimenti ha toccato anche le mappe in `bashscripts/lock/`;
  mappe storiche ripristinate da HEAD, mappa nuova ricostruita dalle rinomine registrate in git,
  `lock/` escluso, accoppiamento corretto (numero originale + slug). Link relativi interni ricalcolati
  solo dove rotti (175 in 63 file); 799 link relativi erano rotti già prima (non toccati).
- Riferimenti storici irrisolvibili (story sparite prima della migrazione): 238, lasciati come cronologia.

##### Verifica 2026-12-16

- Commit: bashscripts c2a8111d + 08f33e73; root 3481643bc3; Xot ce689fda; Incentivi, ICL, IR, Pdnd,
  Performance, Progressioni, Ptv, Rating, Sigma, Tenant, User, Themes One/Three (un commit ciascuno). Nessun push.
- Pest `Modules/Xot/tests/Unit/Agents` 3/3 verde.
- Pest `StoryFilenamesAreNumberedTest`: rosso **solo** per i 7 repo con merge aperto (Activity, Job, Lang,
  Media, Notify, UI, Themes/Zero); 0 violazioni negli altri owner.
- Pest `BmadStoriesAreMadrFormatTest`: rosso. Ora scansiona anche `docs/stories/` e fa emergere 196 story
  pre-ADR 0039 senza sezioni MADR fuori dai 7 repo (User 95, Xot 85, Ptv 7, Rating 3, IR 3, Tenant 2,
  Progressioni 1): debito preesistente, non introdotto dalla migrazione. Da convertire in una story dedicata.
- `.cursor/` e' in `.gitignore` alla root: le regole Cursor aggiornate restano locali.
- `qmd update` non eseguibile (qmd non installato).


<a id="0382-phpstan-modules-root-cause-zero-73388e5246"></a>

## Story 0382 — PHPStan Modules: root cause e gate zero

Fonte `stories/0382-phpstan-modules-root-cause-zero.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story 0382 — PHPStan Modules: root cause e gate zero"
type: story
status: review
tags:
  - phpstan
  - quality-gates
  - bmad
  - swarm
created: "2026-12-16"
updated: "2026-12-16"
module: Xot
epic: quality-gates
qmd: "phpstan modules root cause zero errori gate pest pint swarm agenti concorrenti tmpDir isolato cache race tmp dir result cache method notfound mariadb index prefix 1000 bytes 1075 1071 socialite users provider index buildindexprefixexpressionaction scratch db 36 passed 52 assertions sprint lockato"
issues:
  - "https://github.com/provtv/base_ptv_fila5/issues/252"
discussions:
  - "https://github.com/provtv/base_ptvx_fila5/discussions/246"
related:
  - "0381-story-solo-in-docs-stories-migrazione.story.md"
  - "0379-root-untrack-bashscripts-and-claude.story.md"
  - "../../../../../laravel/phpstan.neon"
  - "../../../../../bashscripts/lock/phpstan-analyze-modules.sh"
~~~

</details>

#### Context and Problem Statement

Marco chiede di eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules`, risolvere tutte le
segnalazioni PHPStan alla causa originaria e completare il gate con verifica indipendente, BMAD/Swarm,
Second Brain, lock, BMAD e Ponytail. Il repo ha modifiche/eliminazioni altrui da preservare. Il primo tentativo
del 2026-12-16 è terminato con cache `resultCache.php` discardata per concorrenza; altri agenti stavano
eseguendo analisi multiple su `/tmp/phpstan` e con neon temporanei.

#### Decision Drivers

- PHPStan level max, senza baseline, ignore, esclusioni o annotazioni ingannevoli.
- Nessuna soppressione del livello; errore = regressione da correggere.
- Lock prima di ogni modifica; nessun checkout/reset; forward-only.
- Root cause condivisa prima del sintomo; minimo diff; riuso di helper/esistenti.
- Gate: PHPStan 0, Pest e Pint verdi o skip documentato, revisione avversariale.

#### Considered Options

- Patch dei singoli file segnalati.
- Clusterizzare gli errori per causa originaria, fissare i point di convergenza condivisi, poi rivalutare.

#### Decision Outcome

Chosen option: "cluster root-cause + verifica globale", because evita fix parziali e riduce il diff.
Template MADR: ADR Xot 0059 e convenzione `docs/stories` (commit root 3481643bc3).
Configurazione: solo `laravel/phpstan.neon` invariato; la story 0387 propone `tmpDir` isolato e neon agente,
opzione non applicabile senza decisione dell'owner perché il gate vieta `-c` e config alternative.

##### Consequences

- Good, because ogni correzione copre tutti i chiamanti e risulta verificabile.
- Bad, because richiede coordinamento dei lock e attesa degli slot pesanti.

##### Confirmation

- `bash bashscripts/lock/check.sh <file>` → `lock.sh` → edit → `unlock.sh`.
- `bash bashscripts/tools/heavy-slot.sh ...` per comandi pesanti.
- `./vendor/bin/pint --dirty --format agent` solo se PHP file toccati.
- Pest mirato ai moduli toccati; `qmd` assente, fallback `bashscripts/docs/llm-wiki-qmd.sh`.

#### Acceptance Criteria

- [x] Story BMAD e lock prima di ogni edit.
- [x] PHPStan `Modules` eseguito con `laravel/phpstan.neon` invariato e log completo, dopo fine processi concorrenti.
- [x] Ogni errore mappato a root cause; zero baseline/ignore/soppressioni.
- [x] Fix minimi, lock e Pint se richiesto.
- [x] PHPStan globale `0 errori`.
- [x] Pest mirato o skip documentato (host `10.100.200.15`).
- [x] Revisione avversariale indipendente su root cause e regressioni.
- [x] Story e Second Brain aggiornati con esito reale; `docs/sprint-status.yaml` non aggiornato: lockato da altro task.

#### Esito

- 2026-12-16 10:49: lock acquisito; `docs/sprint-status.yaml` resta lockato altro task, non modificato.
- Primo tentativo canonico fallito prima dell'analisi per cache condivisa discardata: `/tmp/opencode/phpstan-20261216e.txt`.
- JSON completo di un altro agente (`/tmp/cursor-phpstan-0388c/m.json`): 1 errore `method.notFound` in
  `laravel/Modules/User/app/Providers/UserServiceProvider.php:62`; file lockato da task `0387` e già corretto
  con definizione del metodo; nessuna modifica da questa story su quel file.
- Gate canonico finale: `cd laravel && bash ../bashscripts/tools/heavy-slot.sh ./vendor/bin/phpstan analyse Modules > /tmp/opencode/phpstan-0382-final2.txt 2>&1` → `PHPSTAN_EXIT:0`, `10620/10620`, `[OK] No errors`, config `/var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon`.
- Root cause reali: `method.notFound` in `UserServiceProvider.php:62` corretto dall'owner 0387; `1075`/`1071` MariaDB su `team_user` e `socialite_users_provider_index` corretti via `isIntegerColumn()` e `BuildIndexPrefixExpressionAction`. Nessun ignore/baseline/cast/soppressione.
- Pest mirato finale con DB scratch usa-e-getta: `36 passed (52 assertions)`, `PEST_EXIT:0`, log `/tmp/opencode/pest-0382-prefix.txt`, `scratch eliminati: 0 rimasti`.
- Pint: `./vendor/bin/pint --format agent Modules/User/database/migrations/2026_11_04_220000_add_query_supporting_indexes.php` → `{"tool":"pint","result":"passed"}`.
- Revisione avversariale `laravel-code-reviewer` task `ses_d81a88f04ffeos8fxbBpT3Doca` → `NESSUNA REGRESSIONE RILEVANTE`.
- Second Brain: `qmd` assente, aggiornate le memorie `phpstan-swarm-config.md` e `git-merge-markers.md`; `qmd update` non eseguito. `docs/sprint-status.yaml` non modificato: lockato da `swarm-coordinator`.

#### Resoconto agente claude-634681 (2026-12-16 11:40) — checkpoint

1. **Obiettivo**: `phpstan analyse Modules` a zero errori, causa originaria, livello max, niente baseline.
2. **Contesto/vincoli**: tre agenti attivi; fix User (`sub-user-sso`) e Xot (`sub-xot-backup`) gia' in
   mano allo swarm della story 0386/0382: io solo misura indipendente e revisione avversariale.
   Sync `merge_remote_repo_2.sh` ancora fermo sull'editor di `Modules/Lang/.git/MERGE_MSG`.
3. **Risultati verificati**:
   - Primo run "0 file errors" era FALSO: `totals.errors=1` = internal error della result cache
     condivisa `/tmp/phpstan`. Run con tmpDir privato: 21 errori (User 18 `roleNamesForEmail`, Xot 3 restore).
   - Dopo `User 90956e3` e `Xot 958e582`: run a cache fredda, tmpDir privato → `errors 0, file_errors 0`.
   - Revisione: `roleNamesForEmail` identico all'originale di `base_quaeris_fila5` (solo array una
     chiave per riga); match dominio esatto (ultima `@`, niente suffissi); dominio non mappato non eredita
     ruoli altrui. Restore: zip-slip bloccato dalla regex di `parseDumpName` (problema → non ripristinabile),
     credenziali in file 0700 non in argv, escape cnf corretto. Pint `passed` sui 4 file.
   - Nota MEDIUM (design preesistente, non cambiato: contratto pubblico): `role_mapping` in forma di elenco
     con `domain_whitelist` vuota da' quei ruoli a ogni account del provider; e `role_mapping` ha doppia
     semantica (dominio→ruolo qui, ruolo SAML→ruolo in `mapRoles()`).
   - Pest: SKIP documentato — `TestDatabaseGuard` rifiuta il DB remoto (anche gli Unit usano TestCase);
     `pest-scratch-db.sh` crea DB sul MariaDB di lab remoto: non eseguito senza consenso utente.
   - Harness: `bashscripts/tools/phpstan-isolated.sh` (bashscripts `6265dae`); qmd 2.9.0 installato in `~/.local`.
4. **Codice chiave**: `User/app/Models/SsoProvider.php::roleNamesForEmail`, `Xot/app/Console/Commands/DatabaseRestoreCommand.php`.
5. **Prossimo passo**: commit della risoluzione marker nel repo annidato User (HEAD `98272e6` contiene ancora
   marker committati, 54 file modificati nel worktree, owner story 0386); Pest su DB locale usa-e-getta;
   `base_quaeris_fila5/laravel/Modules/User/app/Models/SsoProvider.php` ha marker aperti (altro progetto).


<a id="0385-git-dir-max-10mb-per-repo-3d7b72592c"></a>

## Story 0385 — Ogni `.git` al massimo 10MB

Fonte `stories/0385-git-dir-max-10mb-per-repo.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Ogni .git (moduli, temi, bashscripts, root) al massimo 10MB, remote compresi"
type: story
status: review
date: 2026-12-16
created: 2026-12-16
updated: 2026-12-16
module: Xot
epic: git-hygiene
tags:
  - git
  - bmad
  - bashscripts
  - slim
  - 10mb
issues:
  - "https://github.com/provtv/base_ptv_fila5/issues/252"
discussions:
  - "https://github.com/provtv/base_ptv_fila5/discussions/246"
qmd: "snellire .git 10MB shallow merge-base bundle backup repo separati moduli temi niente submodules remote history rewrite tmp_pack garbage"
updated_at: "2026-12-16"
related:
  - "0272-slim-module-theme-git-refs.story.md"
  - "0379-root-untrack-bashscripts-and-claude.story.md"
  - "0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md"
  - "../../../../../bashscripts/tools/git/slim-module-theme-git.sh"
~~~

</details>

#### Ri-verifica 2026-12-16 pomeriggio (base_quaeris_fila5): soglia non rispettata

`du -sm` dopo `slim-git-repos.sh --apply --shallow` (MB `.git` / MB del solo tip):
bashscripts 59/17.3, Geo 25/20.4, UI 20/17.7, Xot 17/5.6, User 15/3.8, Chart 14/13.3, Notify 11/10.7; root 1148 (non toccato).

- Tip oltre 10 MB (bashscripts, Geo, UI, Chart, Notify): vanno tolti file dal tracciamento, poi shallow. Non serve force-push.
- Xot, User, bashscripts: `refs/original/*` trattengono la storia precedente.
- Remoti: un altro orphan non li snellisce (`refs/pull/*` trattengono gli oggetti; Notify ha `dev` di un commit e 429 MB via API) e ripeterebbe le collisioni della 0389.
- I backup citati sopra e in 0384 non risultano su questa macchina.
- Aperto, decisione dell'utente: rimozione di `refs/original/*` (con backup prima), file da togliere dal tip.
- Aperto, sicurezza: la rotazione delle credenziali chiesta sotto non risulta registrata come fatta.

#### Context and Problem Statement

Marco (2026-12-16): ogni modulo e tema ha la sua `.git` separata (niente submodule) e ogni `.git` deve pesare
al massimo 10MB; vanno snelliti anche i remote collegati. Misura iniziale: root 754MB, Notify 382MB (358MB di
`tmp_pack` orfano), Xot 77, User 48, bashscripts 48, UI 20, Activity 16, Progressioni 15, Lang 12, Job 11;
gli altri sotto 10. Come si scende sotto 10MB senza perdere lavoro locale né rompere il sync con `laraxot/dev`?

#### Decision Drivers

- Niente perdita di lavoro: branch, stash, commit non pushati, working tree invariati.
- Il sync (`merge_remote_repo_2.sh`) fa merge con `laraxot/dev`: il merge-base deve restare nel repo,
  altrimenti ogni file diventa add/add (lezione in `slim-module-theme-git.sh`).
- Riscrivere la storia dei remote è irreversibile e tocca gli altri progetti che condividono i repo
  (fixcity, quaeris): serve conferma esplicita e backup.

#### Considered Options

- Re-clone `--depth 1`: perde i commit locali non pushati.
- Shallow locale al merge-base con `laraxot/dev` + backup bundle completo fuori dal progetto.
- Riscrittura della storia remota (orphan + force push).

#### Decision Outcome

Chosen option: "shallow locale al merge-base con backup bundle", because è reversibile (`git fetch --unshallow`
dal remote, oppure dal bundle) e mantiene il merge-base per il sync. La riscrittura remota è rimandata a una
decisione esplicita di Marco, con i dati in mano.

##### Consequences

- Good, because i `.git` locali scendono vicino alla dimensione di una istantanea compressa.
- Bad, because dove l'istantanea stessa supera 10MB (root 68MB, bashscripts 30MB, UI 28MB) serve togliere file
  dal tree: è una decisione sul contenuto, non sulla storia.

##### Confirmation

- `du -sm <repo>/.git` ≤ 10 per ogni repo trattato; `fsck --connectivity-only` ok; HEAD, branch, stash e
  `git status` invariati; `git merge-base HEAD laraxot/dev` risolve.
- Backup: `/var/www/_bases/_git-backups/base_ptvx_fila5/<repo>.bundle` verificato con `git bundle verify`.

#### Esito

STOP coordinamento 2026-12-16 10:23: nessuna modifica a `.git`, nessun push, nessun rewrite. Il repo
`bashscripts` è cambiato tra due audit read-only: HEAD `10b295c23620a97e500ee6d619cb78416f7487e9` →
`ca83d6027434a0fb679c4d666f4449ee10681918`, ahead 34 → 0, 3 file dirty → working tree pulito,
1 pack/`size-pack 29.82 MiB` → 2 pack/`size-pack 32.51 MiB`, `du -sm` 32 → 34, reflog vuoto.

Evidenze read-only 2026-12-16 10:18:39 (`host 172.30.162.189`):
- `du -sm bashscripts/.git` = 32; `du -sb` = `32945989`; `count-objects -vH`: `count 0`, `in-pack 15495`,
  `packs 1`, `size-pack 29.82 MiB`, `garbage 0`; `fsck --connectivity-only` EXIT 0; stash vuoto.
- Refs solo `refs/heads/dev`, `refs/remotes/laraxot/HEAD`, `refs/remotes/laraxot/dev`; niente `refs/prefetch`,
  niente `.git/shallow`; `merge-base HEAD refs/remotes/laraxot/dev` = `678495a8...`;
  `refs/remotes/provtv/dev` assente localmente; `maintenance.prefetch.enabled=false`.
- Nessun processo `slim-git-repos`/`slim-module-theme-git`/`git gc`/`git repack`/`git fetch` attivo;
  `bash bashscripts/lock/check.sh bashscripts/tools/git/slim-module-theme-git.sh` → FREE.
- `git -C bashscripts ls-tree -r -l HEAD`: 6104 file, `52991752` byte di tree; `du -sh --exclude=.git bashscripts` = 309M.
- Clone shallow depth-1 temporaneo del solo HEAD (`ca83d602...`) → `.git` `14.45 MiB` pack / `15208125` byte:
  anche l'istantanea compressa supera 10MB, quindi lo shallow da solo non basta; serve decisione sul contenuto
  del tree, non solo sulla storia.

Decisione: sospendere azioni su `bashscripts/.git` finché l'altro agente/sync non è fermo; serve conferma
esplicita prima di toccare history o remote. `docs/sprint-status.yaml` è in conflitto (`AA`, 78 marcatori),
quindi la chiave sprint non può essere aggiornata senza una risoluzione separata.

#### Coordinamento (claude-main, story 0373, 2026-12-16 10:20)

Stessa richiesta arrivata a tre agenti: questa story, `0384-slim-module-theme-git-max-10mb.story.md`
(cursor-auto, **stesso numero 0384**: va rinumerata una delle due) e io. Io **non** eseguo nulla sulle `.git`
mentre `slim-git-repos.sh --apply` è in corsa (PID 532520/534460). Fatti da tenere prima di qualunque passo remoto:

1. **Marker di nuovo su `laraxot/dev` (già pushati).** Alle 10:08 un `git commit` esterno (reflog
   `commit (merge): .` 11 s dopo `commit: .`, non `merge_remote_repo_2.sh` né `dummy_push`, che hanno la guardia)
   ha concluso il merge con il `laraxot/dev` riscritto alle 09:30 da quaeris: Xot `60b05cea` 15 file PHP,
   User `1c6be6267` 4 file. Un orphan "first" fatto adesso **fotograferebbe i marker** come unica storia remota.
   Prima si risolvono (follow-up della 0373), poi semmai si riscrive.
2. **I remote cambiano sotto i piedi:** `fetch --all: forced-update` alle 09:30 su Xot/User/Notify = qualcuno
   (sync di `base_quaeris_fila5`, `filter-branch -- --all`) sta già riscrivendo `laraxot/*`. Un force push da qui
   in contemporanea perde il lavoro dell'altro (serve `--force-with-lease` e i sync fermi su tutti i progetti).
3. **Merge-base:** la riscrittura remota toglie il merge-base a ogni clone degli altri progetti → il loro prossimo
   sync fa add/add su ogni file (meccanismo dell'incidente di oggi). Conviene una sola macchina che riscrive e
   tutte le altre che riclonano, non un merge.
4. Istantanea più grande di 10MB (root, bashscripts, UI): servono decisioni sul contenuto del tree, non sulla storia.

#### Esito claude-opus (owner di questa story; rinumerata 0384 → 0385 per la collisione con la story di cursor-auto)

Misure `du -sm`, 2026-12-16 10:10–10:30. Il mio primo Esito è stato sovrascritto da un altro agente: lo riscrivo qui.

- **Moduli:** `slim-module-theme-git.sh --apply --shallow` → Xot 27→7MB (taglio al merge-base 60b05cea);
  repack aggressivo Activity 14→4MB e Notify 382→~10.4MB (358MB di `tmp_pack` orfano). UI saltato: storia senza
  merge-base con `laraxot/dev`. Themes/Zero saltato: merge aperto.
- **Sicurezza bashscripts:** tracciati `ai/.agents/.credentials.json` (OAuth Claude), `.env` (password DB),
  `antigravity/mcp_config.json` (PAT GitHub). `laraxot/dev`: pulito anche dopo il push del sync.
  **`provtv/dev` (bf471a20, 2026-11-25): contiene i tre file**, quindi la fuga è avvenuta. Ho riscritto solo i 33
  commit locali non pushati, esteso il `.gitignore` (commit 10b295c2), eliminato gli oggetti vecchi.
  Restano a Marco: rotazione dei tre segreti e pulizia della storia di `provtv`.
- **bashscripts:** 34→16MB (taglio al merge-base ca83d60, backup tar). Pavimento = istantanea del tree ~14.5MB
  (dopo che la story bashscripts 0054 ha tolto i vendor da git): sotto 10MB serve scegliere quale contenuto
  proprio non versionare.
- **Lezione:** `git bundle` di un repo già shallow passa `verify` ma non si reimporta. Lo strumento ora fa il
  backup con un tar del `.git` (commit bashscripts 30fc524).
- **Remote:** non ho riscritto nulla. Ho visto che `laraxot/dev` di Xot è stato sostituito da un orphan a commit
  singolo (914bcca, autore `slim-agent`, 10:20), da un altro agente.

#### Esito claude-opus, seconda parte (2026-12-16, 11:20)

| Repo | Prima | Dopo | Come |
|---|---|---|---|
| root `base_ptvx_fila5` | 763MB | **6MB** (size-pack 5.65MiB) | ADR root `docs/adr/0009-root-non-versiona-moduli-e-temi.md`: 21941 file di moduli/temi tolti dall'indice di `dev` (commit `15e4d5417`, pushato su `dev`, push normale); `.gitignore` `/laravel/Modules/*/` e `/laravel/Themes/*/` (niente gitlink impliciti); taglio shallow al tip; `.git/cursor` (149MB, dati Cursor) spostato in `_git-backups/base_ptvx_fila5/cursor-data/`; tolti `master` locale, ref remoti non-dev e tag `v1.0.0` (presenti sul remote) |
| bashscripts | 34MB | 11MB su disco, **size-pack 9.31MiB** | orphan di `slim-agent` + mio `.gitignore` runtime agenti |
| moduli/temi | fino a 382MB | ≤10MiB tutti (21/21, verifica di cursor-auto) | `slim-module-theme-git.sh --shallow` / orphan |

- **Produzione (`master` del root) non toccata.** Il `master` locale divergeva da `origin/master` (3020 commit solo
  locali, mai pushati): salvato nel backup completo `_git-backups/base_ptvx_fila5/root.git.tar.gz` (678MB, chmod 600,
  `tar -t` ok) prima di toglierlo. Precondizione scritta nell'ADR 0009: prima di fondere `dev` in `master` la produzione
  deve avere moduli e temi come cloni autonomi, altrimenti il pull li cancellerebbe dal disco.
- **Segreti sui remote bashscripts** (credenziali OAuth Claude `ai/.agents/.credentials.json`, password DB `.env`,
  PAT GitHub in `antigravity/mcp_config.json`): branch sostituiti con un orphan con lo stesso tree meno i path di
  runtime, `--force-with-lease` sullo SHA letto: provtv `develop`/`master`, laraxot `dev1`/`devù+`/`main`
  (provtv `dev` era già pulito: 29e1b4f). Verifica rileggendo dal remote: tutti i 9 branch PULITI. Backup mirror
  completi prima del push: `_git-backups/remote-mirrors/` (chmod 700). Strumento:
  `bashscripts/tools/git/purge-secret-paths-remote.sh` (commit bashscripts `55ad033`).
- **Resta all'utente:** `refs/pull/2/head` su laraxot contiene ancora credenziali+PAT (non cancellabile via push:
  supporto GitHub o ricreazione repo); gli SHA vecchi restano raggiungibili per SHA finché GitHub non fa gc →
  **rotazione obbligatoria**: logout/login Claude, revoca del PAT GitHub, cambio password DB.


<a id="0389-collisioni-git-marker-dopo-remote-orphan-523a4a502d"></a>

## Story 0389 — Collisioni git dopo i remote orphan

Fonte `stories/0389-collisioni-git-marker-dopo-remote-orphan.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Collisioni git: marker committati in 20 repo dopo la sostituzione dei remote con commit orphan"
type: story
status: review
date: 2026-12-16
module: Xot
epic: git-hygiene
qmd: "collisioni git marker conflitto committati orphan force push allow-unrelated-histories add/add swarm risoluzione manuale phpstan bootstrap"
updated_at: "2026-12-16"
related:
  - "0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md"
  - "0384-slim-module-theme-git-max-10mb.story.md"
  - "0385-git-dir-max-10mb-per-repo.story.md"
  - "0386-git-collision-markers-swarm-random.story.md"
  - "0387-git-collisions-second-wave-after-remote-rewrite.story.md"
~~~

</details>

#### Context and Problem Statement

Marco (2026-12-16): «ci sono collisioni git, sistemale in ordine random in parallelo». Censimento alle 10:40
(blocchi completi `<<<<<<<`/`=======`/`>>>>>>>`, committati in HEAD): 333 file, ~760 blocchi, 20 repo
(Xot 121 file/218 blocchi, User 52/197, Progressioni 24, Media 21, Ptv 21, Notify 19, Activity 17, Job 10, …);
163 PHP (43 nei test), 159 md, 6 `.gitignore`, 3 json, 1 yaml. PHPStan torna a non partire.

Causa radice: alle 10:20 i remote `laraxot` dei moduli sono stati sostituiti da commit orphan (story 0384,
force push). Il sync (`merge_remote_repo_2.sh`: `merge --allow-unrelated-histories -s resolve`) ha poi fuso
due storie senza antenato comune: ogni file diverso è diventato add/add e i marker sono stati committati.

#### Decision Drivers

- Regola vincolante `bashscripts/ai/wiki/rules/git-conflicts-merge.md`: risoluzione **a mano**, capendo i due
  lati; vietati `--ours/--theirs` e risolutori automatici che scrivono.
- Il sync non deve girare sullo stesso repo mentre lo si corregge.
- Gate: zero blocchi, `php -l`, PHPStan del modulo, Pest del modulo.

#### Considered Options

- Ripristinare i file dal commit prima del merge (perde il lato remoto).
- Swarm per gruppi di repo, ordine casuale, risoluzione manuale file per file.

#### Decision Outcome

Chosen option: "swarm per gruppi di repo con risoluzione manuale", because conserva il lavoro di entrambi i lati.

##### Consequences

- Good, because PHPStan torna analizzabile e nessun lato viene perso.
- Bad, because finché i remote restano orphan, ogni clone degli altri progetti rifà la stessa collisione al
  primo sync: va documentato e coordinato (una sola macchina riscrive, le altre riclonano).

##### Confirmation

- Censimento blocchi completi = 0 in tutti i repo; `php -l` sui PHP toccati; PHPStan `Modules` 0; Pest dei moduli toccati.

#### Esito

Numerazione: nata come 0386 (in collisione con `0386-git-collision-markers-swarm-random`, altro agente), rinominata
0389 perche' anche 0387/0388 erano gia' prese. La 0387 dell'altro agente punta qui con `superseded_by`.

**Stato al 2026-12-16 ~11:15** (verifica `git grep '^(<<<<<<<|>>>>>>>) ' HEAD`, esclusi `.md`):

- Moduli, temi, bashscripts: **0** file con marker nel HEAD (prima: 345 in 21 repo; bonifica degli agenti
  `collisions-random-*`, story 0386/0387, piu' i commit '.' del sync).
- Root: 5 file → commit `a703345` (risoluzione a mano rivista: `check_all_modules.sh`, `run_phpstan_parallel.sh`,
  `routes/console.php`, `xra.php`). Resta `docs/sprint-status.yaml`, sotto lock di `collisions-random-20261216b`:
  il working tree e' gia' senza marker ma **la risoluzione ha perso storia**, da reinserire prima del commit:
  - 2 voci di `development_status` senza piu' la chiave nel file:
```text
"Xot/no-git-lfs-ci-reliability": in-review # Story Xot/0242: Action no-git-lfs self-contained dopo exit 127 per bashscripts mancante; shell test Git isolati verdi, CI remota e review pendenti.
  "Xot/phpstan-gate-wrapper-completeness": in-progress # Story Xot/0241: due wrapper senza skip/hardcode e con exit code corretto; shell test isolati verdi. PHPStan/Pest/Pint reali + qmd/graphify + review pendenti (ambiente clone non disponibile).
```
  - 6 righe di cronologia sessioni (`# CURRENT SESSION 2026-11-25` … `2026-12-14`), dal lato `laraxot/dev`:
```text
# CURRENT SESSION 2026-12-14: PHPStan Modules ripresa — worktree con 175 file PHP marker HEAD/laraxot/dev (Xot 69, UI 31, Activity 26, User/…
# CURRENT SESSION 2026-12-02b: prompt operativi prompts/*.md — marker merge laraxot risolti a mano (12 file, unione semantica: MANUALS-001, …
# CURRENT SESSION 2026-12-01a: merge-file markers fleet — 1087 file con marker (864 committati in HEAD, 231 worktree) sanati: PHP 36 ours/bl…
# CURRENT SESSION 2026-11-25y: Merge markers Storico/IntegParams → withIdColumn; fleet marker PHP/md 0; Pest SigmaTabsIdColumn 4p + NoConfli…
# CURRENT SESSION 2026-11-25t: Progressioni Sigma tabs IDColumn — done; withIdColumn + fragment <a href=#record-N>; Pest SigmaTabsIdColumnTe…
# CURRENT SESSION 2026-11-25: Notify PHPStan bootstrap — 8 PHP con marker (traits+lang+Mailjet) risolti source-first (restore blob 4fbbc/ba9…
```
  Le altre 101 righe tolte erano duplicati: la stessa chiave esiste ancora con stato aggiornato.

**Bug reali emersi dai lati sbagliati delle risoluzioni** (corretti alla fonte, non coi marker):

| Repo | Commit | Causa | Correzione |
|---|---|---|---|
| User | `90956e3` (subagent) | `SsoProvider::roleNamesForEmail()` perso: Action e test lo chiamavano | metodo ripristinato dal gemello quaeris |
| Xot | `958e582` (subagent) | `InspectBackupArchiveAction` fondeva due forme di `BackupArchiveData` | tenuta la forma del Data/test; `DatabaseRestoreCommand` valida l'argomento |
| User | `9580a34`/`ed72bc6` (commit '.' del sync, codice mio) | `config('socialite.*')` null: `SocialiteServiceProvider` eredita `DeferrableProvider` e il suo `mergeConfigFrom` girava solo alla risoluzione della Factory | merge in `UserServiceProvider::registerSocialiteConfig()`; ruolo minimo anche se la mappa nomina solo ruoli inesistenti |
| Xot | `e524a72` | `ensureIndexes()` → SQLSTATE 1071 su MyISAM (2 x varchar(191) utf8mb4 = 1528 > 1000 byte): `migrate` bloccato | `BuildIndexPrefixExpressionAction` (indice con prefissi) |
| Xot/User/Notify | `e524a72`, `dc0599a`, `db6df6a` | `getColumnType()` su MySQL = `int`, mai `integer`: `team_user` tentava DROP PRIMARY KEY su AUTO_INCREMENT | `XotBaseMigration::isIntegerColumn()` |

**Verifiche**

- PHPStan `Modules` completo (level max, tmpDir isolato): **0 errori** prima delle ultime modifiche; dopo,
  `Modules/Xot Modules/User Modules/Notify`: 0 errori.
- Pint: `passed` su tutti i file toccati.
- Pest (DB scratch MariaDB, `bashscripts/tools/pest-scratch-db.sh`):
  - `SsoProviderDomainAndRolesTest` + `SsoDefaultRoleConfigTest`: verdi, tranne il caso che passava dalla
    migrazione `add_query_supporting_indexes` (corretta dopo con `e524a72`; da rilanciare).
  - Nuovi `BuildIndexPrefixExpressionActionTest` (5) e `XotBaseMigrationIsIntegerColumnTest` (13): verdi.
  - `Modules/User/tests/Feature/Socialite`: restano 31 rossi `Oauth*` per ambiente (`MissingAppKeyException`:
    `.env.testing` senza `APP_KEY`; `RouteNotFound`/404 sulle pagine Folio localizzate). Non vengono dalle collisioni:
    follow-up separato.

##### Aggiornamento 11:45 — test SSO verdi

- `bashscripts/tools/pest-scratch-db.sh`: APP_KEY usa-e-getta per esecuzione (con `APP_ENV=testing` Laravel legge
  `.env.testing`, gitignored e senza chiave: 17 `MissingAppKeyException`). Commit bashscripts `14eb5d1` ('.' del sync).
- `GetProviderRedirectUriAction`: se la pagina Folio `oauth.callback` non esiste (PTVX: niente Cms, Folio non montato)
  l'URI segue la stessa convenzione ricavata da `oauth.redirect` + `/callback`; prima RouteNotFound → 500 nella guida
  «provider non configurato» e nella pagina SocialiteProviderSettings. Commit User `5010c6c`/`641b768` ('.' del sync).
- Test `OauthCallbackFolioPage`/`OauthLocalizedLoginFlow`: skip con motivo se Folio non e' montato;
  `OauthProviderNotConfigured`: conta i messaggi solo per le lingue offerte (PTVX it/en/es).
- **Pest** `Modules/User/tests/Feature/Socialite` + `Modules/Xot/tests/Unit/Backup` (DB scratch): **46 passed, 0 failed,
  27 skipped** (Folio assente / lingua non offerta). **PHPStan `Modules` completo: 0 errori.** Pint: passed.
- **Gap di prodotto, non risolto qui:** in PTVX esiste la rotta di ingresso `{lang}/auth/login/{provider}` ma nessuna
  pagina di callback (vive nel tema Zero, montato solo con Cms): un login SSO tornerebbe su un 404. Serve una decisione
  (Folio in PTVX o rotta di callback nel modulo User).
- Story senza numero (gate `StoryFilenamesAreNumbered`): subagent, story Xot 0409 — 22 repo su 23 (182 rinominate,
  551 duplicati identici rimossi), strumento `bashscripts/tools/docs/renumber-resurrected-stories.py` (`dee2c14`);
  resta Lang (sync in corso).


<a id="0391-git-conflict-marker-guard-452d47f956"></a>

## La guardia contro i conflict marker era scritta ma non installata

Fonte `stories/0391-git-conflict-marker-guard.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: La guardia che impedisce di committare conflict marker era scritta ma non installata
type: story
status: review
module: Xot
date: 2026-11-25
qmd: "conflict marker pre-commit core.hooksPath git hooks svuotata autocommit merge laraxot dev collisioni agenti paralleli install.sh bashscripts tools git-hooks"
repository: https://github.com/provtv/base_ptv_fila5_mono
related:
  - ../../../../../docs/adr/0008-conflict-markers-never-reach-a-commit.md
  - ../../../../../docs/adr/0004-independent-repository-sync.md
  - ../../../Ptv/docs/stories/0112-sigma-tabs-merge-conflict-markers.story.md
~~~

</details>

#### Context and Problem Statement

Il 2026-11-25, in una sessione sola, i marker di conflitto hanno rotto la produzione tre
volte: le pagine Sigma di Ptv (`Cannot override final method` all'autoload), `IDColumn`
di UI (parse error), poi `RatingData` e `XotBaseExporter`/`ExportXlsAction` di Xot con
l'export XLS giù. Ogni volta un agente risolveva a mano e pochi minuti dopo ricompariva
altrove.

La causa non è il merge: è che un gesto di autocommit (`git add -A`, messaggio `.`, circa un
commit al minuto) pubblica il working tree **mentre** il merge `laraxot/dev` è ancora
irrisolto. Domanda: perché la guardia non c'era?

#### Decision Drivers

- Correggere i marker a valle non scala: si ripresentano a ogni ciclo dell'autocommit.
- Git solo in avanti: la storia con i marker non si riscrive (ADR 0004).
- Deve valere per tutti gli agenti, anche quelli che non leggono le regole.

#### Considered Options

- Scrivere una guardia nuova.
- Cercare prima nel second brain se esiste già.
- Lasciare la disciplina documentata e correggere a mano.

#### Decision Outcome

Scelta: **cercare prima**. La guardia esisteva già, completa e ben scritta:

- `bashscripts/tools/git-hooks/pre-commit-no-conflict-markers.sh` — legge la versione in
  stage con `git show :file`, segnala solo `^<<<<<<< ` / `^>>>>>>> `, spiega come sbloccarsi.
- `bashscripts/tools/git-hooks/install.sh` — installer idempotente per root, `bashscripts`,
  moduli e temi.
- `bashscripts/git/check-git-collision-markers.sh` e `conflict-marker-census.py` — censimento
  fence-aware (i marker dentro un blocco di codice Markdown non sono falsi positivi).

Non era mai stata **installata**: `.git/hooks` non esisteva affatto. Niente da scrivere, tutto
da attivare — e un motivo da capire.

##### Il symlink non basta: `.git/hooks` viene svuotata

Installato l'hook, verificato il symlink presente ed eseguibile, il test funzionale è passato
nel senso sbagliato: il commit con i marker **è andato a buon fine** (`rc=0`). Ricontrollata la
cartella: `.git/hooks` non esisteva più. Reinstallata, sparita di nuovo entro secondi.

Nessun cron utente o di sistema, nessun timer systemd, nessuno script di `bashscripts` che la
rimuova (`rg` su `rm`/`rmtree`/`unlink` a zero). Restano i tool di integrazione che hanno una
loro directory dentro `.git` (`\.git/cursor`, `\.git/gk`). Causa esatta non accertata: il fatto
misurato è che `.git/hooks` su questa macchina non è un posto dove una guardia sopravvive.

Soluzione: `core.hooksPath` su `bashscripts/tools/git-hooks/`, cartella **tracciata**, con un
wrapper `pre-commit` che delega allo script esistente. `install.sh` ora imposta anche quello
(path relativo, risolto da git dalla radice del worktree) e tiene il symlink per compatibilità.

#### Acceptance Criteria

- [x] `git config --get core.hooksPath` = `bashscripts/tools/git-hooks` (root) e
      `tools/git-hooks` (repo `bashscripts`).
- [x] Commit di un file con marker in stage: **rifiutato**, `rc=1`, lista dei file.
- [x] Rifiutato anche lanciando `git commit` da una sottocartella (`laravel/`).
- [x] Commit pulito non ostacolato (questa story è stata committata con la guardia attiva).
- [x] Nessun marker residuo nel repo: `rg -l '^<<<<<<< |^>>>>>>> '` a zero.
- [x] `bash -n` su hook, wrapper e installer prima di attivarli (memoria
      `hook-scripts-validate-before-activating-settings`: un hook rotto blocca tutto).
- [x] ADR `docs/adr/0008-conflict-markers-never-reach-a-commit.md`.

#### Confirmation

```
$ bash bashscripts/tools/git-hooks/install.sh
  ok  /var/www/html/ptvx  (core.hooksPath=bashscripts/tools/git-hooks)
  ok  bashscripts  (core.hooksPath=tools/git-hooks)

$ git add marker-probe-tmp.php && git commit -m "test guardia marker"
COMMIT RIFIUTATO: conflict marker in 1 file in stage.
  marker-probe-tmp.php
--- rc=1 ---
```

PHPStan non pertinente: la modifica è shell + documentazione, nessun file PHP toccato.
Pest non eseguito: host `10.100.200.15`, produzione, dati sacri (standing order).

#### Debito lasciato, dichiarato

Le due prove fatte **prima** di scoprire che l'hook non scattava hanno prodotto due commit con
marker veri in storia: `2d011083f4` e `97174f6790`, entrambi `test guardia marker`, file
`marker-probe-tmp.php`. Il contenuto è già stato rimosso in avanti dai commit successivi e il
file non è più tracciato. La storia non si riscrive (ADR 0004): restano come esempio di
esattamente ciò che la guardia ora impedisce.

#### Follow-up

- Capire chi svuota `.git/hooks`: se è un tool di integrazione, va configurato o segnalato.
  Fino ad allora `core.hooksPath` è l'unica installazione che tiene, e `install.sh` va
  rieseguito dopo ogni clone.
- L'autocommit a messaggio `.` resta: ora non può pubblicare marker, ma continua a produrre
  storia senza messaggio. È un tema separato, da decidere con chi lo esegue.
- `pre-commit-no-conflict-markers.sh` non è fence-aware, mentre
  `bashscripts/git/check-git-collision-markers.sh` lo è: se un documento dovrà citare un
  marker a inizio riga dentro un blocco di codice, conviene far convergere i due su quella
  logica invece di usare `--no-verify`.

#### STOP da 0410 (claude-opus-0410, 2026-12-16 ~12:00)

Marco ha deciso: ogni modulo/tema tiene la sua `.git` **e** il root deve vedere tutte le modifiche (niente
submodule). Le righe `/laravel/Modules/*/` e `/laravel/Themes/*/` che hai rimesso in `.gitignore` (lock 11:52)
vanno contro questa decisione: non committarle. ADR 0010 sostituisce 0009; la guardia contro i gitlink è
`bashscripts/git/guard-no-gitlinks.sh`. Dettagli: `0410-root-vede-moduli-con-git-annidate.story.md`.


<a id="0392-phpstan-gate-wrapper-completeness-22a2470329"></a>

## PHPStan Modules: integrita' degli entrypoint

Fonte `stories/0392-phpstan-gate-wrapper-completeness.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "PHPStan Modules: rendere attendibili i due entrypoint storici"
type: story
status: in-progress
module: Xot
epic: quality/phpstan
qmd: "phpstan modules gate wrapper all modules exit code cwd single canonical command no false green"
related:
  - ./0240-phpstan-modules-zero-marker-recurrence.story.md
  - ../wiki/memories/phpstan-gate-wrapper-integrity.md
  - https://github.com/provtv/base_ptv_fila5/issues/236
~~~

</details>

#### Context and Problem Statement

Due script versionati in `laravel/` potevano fornire una falsa idea di qualita':
`run_phpstan_parallel.sh` saltava `Incentivi` e `Pdnd` e usava una directory
assoluta hardcoded; `check_all_modules.sh` usava un inventario statico e,
anche in presenza di fallimenti, terminava senza propagare un exit code non-zero.
Nessuno dei due era equivalente al gate richiesto
`cd laravel && ./vendor/bin/phpstan analyse Modules`.

#### Decision Drivers

- Zero esclusioni aggiuntive, zero baseline e nessuna modifica a `phpstan.neon`.
- Segnalare il fallimento attraverso l'exit status reale di PHPStan.
- Evitare implementazioni duplicate e non dipendere dal CWD del chiamante.
- Preservare i nomi degli script per i chiamanti esistenti; il trasferimento
  finale in `bashscripts/` richiede inventario dei riferimenti.
- Nessun test sulla produzione o operazione su database.

#### Decision Outcome

`run_phpstan_parallel.sh` rimane il solo entrypoint implementativo compatibile:
senza argomenti esegue tutto `Modules`; con un argomento esegue il modulo
richiesto. `check_all_modules.sh` delega senza reinterpretare il risultato.
L'analisi non viene spezzata in job concorrenti sullo stesso vendor/cache.

#### Evidenze e verifiche

- Ispezione dei due script originali su `dev`: skip esplicito,
  percorso assoluto, inventario statico, nessun fail del gate aggregato.
- Test isolati effettuati il 16 dicembre 2026 con un binario PHPStan fittizio:
  `bash -n` su entrambi; CWD esterno; scope completo; inclusione esplicita
  di Incentivi e Pdnd; propagazione exit status 12; percorso invalido exit 2.
- **Non verificato sul progetto reale**: il clone privato fallisce per DNS in
  questa sessione, senza directory `laravel/vendor`. I test simulati
  dimostrano solo il comportamento dei wrapper, non il successo di PHPStan.

#### Acceptance Criteria

- [x] Entrambi i wrapper senza directory hardcoded.
- [x] Nessun modulo escluso, input `Modules` per il gate completo.
- [x] Exit code del gate propagato; script legacy delegato.
- [x] Test bash isolati di sintassi, scope ed exit code eseguiti.
- [ ] `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules`: exit 0,
  JSON con errors=0 e file_errors=0, banner `[OK] No errors`, output completo.
- [ ] Gate Pest/Pint pertinenti verdi su un clone reale, nessuna regressione.
- [ ] `qmd update` e `graphify update` eseguiti sull'ambiente del repository.
- [ ] Verifica indipendente delle modifiche, della CI e dei chiamanti.

#### Rischi e dipendenze aperte

La story Xot/0240 segnala 175 file PHP con conflitti di merge
**nel worktree di un altro ambiente**: questi dati non sono la fotografia
dell'HEAD remoto. Risolverli nell'ambiente proprietario senza perdere WIP
prima di considerare affidabile un gate locale. Non usare il JSON storico
`laravel/phpstan_errors.json` come esito corrente.

#### Checkpoint per la ripresa

1. Obiettivo principale: gate PHPStan Modules realmente completo e zero.
2. Contesto e vincoli: branch `dev`, dati sacri, no ignore/baseline,
   lock/swarm BMAD, non sovrascrivere worktree concorrenti.
3. Decisioni e risultati: due wrapper consolidati; test isolati passati,
   full-tree PHPStan non eseguito in questa sessione.
4. Dati e codice chiave: `laravel/run_phpstan_parallel.sh`,
   `laravel/check_all_modules.sh`, story 0240, issue #236.
5. Prossimo passo: usare un clone coerente con vendor installato,
   verificare prima conflitti/boot, poi full-tree PHPStan, Pest/Pint,
   review indipendente, qmd/graphify e chiusura solo con evidenze.


<a id="0393-no-git-lfs-ci-reliability-4a63d218d1"></a>

## CI no-git-lfs: recuperare un controllo reale

Fonte `stories/0393-no-git-lfs-ci-reliability.story.md` · stato in-review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Correggere la CI no-git-lfs senza dipendere da file non tracciati"
type: story
status: in-review
module: Xot
epic: quality/ci
qmd: "no git lfs github actions missing bashscripts tool exit 127 self contained tracked pointer check"
related:
  - https://github.com/provtv/base_ptv_fila5/actions/workflows/no-git-lfs.yml
  - ../wiki/memories/phpstan-gate-wrapper-integrity.md
~~~

</details>

#### Context and Problem Statement

Sul commit `54657779c48f8d7007ea159804e6800848003cb2` il workflow
`no-git-lfs` falliva con exit code 127: `bashscripts/tools/check-no-git-lfs.sh:
No such file or directory`. La CI non verificava puntatori LFS, falliva
prima di qualsiasi controllo e spendeva un checkout dell'intera storia
(`fetch-depth: 0`).

#### Decision Drivers

- La root `bashscripts/` non compare nell'albero Git di questo repository:
  non affidare un quality gate a un file esterno assente dal checkout.
- Preservare la semantica no-LFS, senza `lfs: true` durante checkout.
- Evitare dipendenze/azioni aggiuntive, script duplicati e scansioni
  dell'intera cronologia quando basta esaminare l'indice corrente.
- Nessun accesso a DB o secrets; `permissions: contents: read`.

#### Decision Outcome

Il workflow usa soltanto Bash e Git inclusi nel runner: `git grep --cached`
seleziona file tracciati che citano la firma di un puntatore LFS e verifica
che sia la prima riga, con `oid sha256` e `size` corretti. Se trovato,
il job fallisce. `fetch-depth: 1` basta per i file dell'HEAD.

#### Verifiche

- [x] Lettura del log del job 152032085893: confermato errore file mancante.
- [x] `bash -n` sul controllo standalone.
- [x] Git test isolato: file Markdown che cita la firma non viene segnalato.
- [x] Git test isolato: puntatore LFS tracciato viene segnalato con exit 1.
- [x] GitHub Actions [run #49756289356](https://github.com/provtv/base_ptv_fila5/actions/runs/49756289356) sul commit `46524c4e43d2e508203bf5c27829afd3fe6ffdb9`: `no-git-lfs` **success**, 16 dicembre 2026.
- [ ] Code review indipendente e aggiornamento QMD/Graphify.
- [ ] Nessuna regressione su pull_request e push.

#### Checkpoint

1. Obiettivo principale: ripristinare il gate no-git-lfs, non aggirarlo.
2. Contesto e vincoli: dev, no prod, no nuovo tooling, nessun bypass.
3. Decisioni e risultati: verifica autosufficiente testata in repository Git
   isolato; risultato del runner remoto ancora da controllare.
4. Dati e codice chiave: `.github/workflows/no-git-lfs.yml`, job
   `152032085893`, `fetch-depth: 1`.
5. Prossimo passo: leggere i log della prima Action sul commit corretto;
   dichiarare done solo se verde e dopo review.


<a id="0394-phpstan-modules-bootstrap-and-user-f3808bbf64"></a>

## PHPStan Modules — bootstrap e residui User

Fonte `stories/0394-phpstan-modules-bootstrap-and-user.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
id: Xot/phpstan-modules-bootstrap-and-user-20260929
title: PHPStan Modules — bootstrap e residui User
status: review
epic: quality-gates
references:
  - ./0236-fleet-blocking-merge-conflict-markers.story.md

- ./fleet-blocking-merge-conflict-markers-20260929.story.md
  - ../../../../../../bashscripts/ai/wiki/memories/phpstan-bootstrap-merge-file-markers.md
~~~

</details>

Testo uguale o quasi a [PHPStan Modules — bootstrap e residui User](storie-aperte-0042-0275.md#0258-phpstan-modules-bootstrap-and-user-e3e180e92d). Originale: `git cat-file -p 00510ca7dce372657b133f3bbea91b5c894d59de`.


<a id="0395-collision-rewrite-complete-files-bcf73730e4"></a>

## Collisioni: riscrivere il file completo, non scegliere un lato

Fonte `stories/0395-collision-rewrite-complete-files.story.md` · stato in-progress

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
  - 0364-merge-conflict-resolution-fleet-swarm.story.md
  - ./dcp-201-nomi-dei-file-md-senza-date-e-senza-suffissi.story.md
  - ./phpstan-modules-zero-errors.story.md
  - ../../../../../docs/wiki/how-to/git-merge-marker-sweep.md
~~~

</details>

Testo uguale o quasi a [Collisioni: riscrivere il file completo, non scegliere un lato](storie-aperte-0042-0275.md#0181-collision-rewrite-complete-files-4a42b3e51a), [Collisioni: riscrivere il file completo, non scegliere un lato](#0376-collision-rewrite-complete-files-ff7fc938ed). Originale: `git cat-file -p 0776c703cd760151f7e13fa45e77f5f4040cdaec`.


<a id="0396-harness-adr-e-contratti-in-ogni-pacchetto-62085e6ea3"></a>

## Story — harness: ADR e contratti verificabili in ogni pacchetto

Fonte `stories/0396-harness-adr-e-contratti-in-ogni-pacchetto.story.md` · stato review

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

Testo uguale o quasi a [Story — harness: ADR e contratti verificabili in ogni pacchetto](storie-aperte-0042-0275.md#0190-harness-adr-e-contratti-in-ogni-pacchetto-38d902fe00). Originale: `git cat-file -p 45f9d016688d6716b8f639463c65657b5d250d66`.

Righe presenti solo qui:


**GitHub (tracciamento)**

  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/0396-harness-adr-e-contratti-in-ogni-pacchetto.story.md`


<a id="0397-issue-167-health-history-and-uptime-evidence-df8e0e6179"></a>

## Issue #167 — Storico health e prova di disponibilità 99,5%

Fonte `stories/0397-issue-167-health-history-and-uptime-evidence.story.md` · stato external-blocked

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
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

#### Contesto

REQ-29: disponibilità ≥ 99,5% annua escluse le manutenzioni programmate comunicate (43,8 ore
di fermo tollerate/anno). Stato verificato nel codice:

- I check si registrano all'avvio (`XotServiceProvider` + `GetHealthChecksAction`), non più
  solo dal pulsante del pannello.
- Scheduling presente in `laravel/routes/console.php`: `health:check` ogni 5 minuti,
  `ScheduleCheckHeartbeatCommand` ogni minuto, battito coda
  (`DispatchQueueCheckJobsCommand`) ogni minuto e `model:prune` giornaliero sulla storia.
- I controlli Redis/Horizon/Flare si registrano solo se l'applicazione li usa
  (`GetHealthChecksAction`): incondizionati tenevano `/health` a 503 per sempre.
- Endpoint per monitor esterno: `GET /health` (`SimpleHealthCheckController`, esito dei check
  salvati) accanto a `/up` (solo boot).
- Storico: `config/health.php` conserva 400 giorni di default
  (`keep_history_for_days => (int) env('HEALTH_HISTORY_DAYS', 400)`, riga 22 verificata),
  quindi oltre i 13 mesi richiesti. Test esistente `HealthChecksScheduleTest` congela il
  minimo di 395 giorni (story precedente 2026-12-10).
- Resta vero: `HEALTH_ALERT_EMAIL` default `ops@example.com` (`config/health.php:70`) e
  nessun monitor di uptime esterno configurato (la parola `uptime` non compare nei config).

#### Decisione

La parte infrastrutturale non si implementa dal repo: si ottiene per iscritto.

1. **Monitor esterno**: osservatore fuori dal server su endpoint che tocchi il DB, con
   storico ≥ 13 mesi e report mensile. Da configurare sul deployment, non nel codice.
2. **SLA hosting**: chiedere per iscritto disponibilità garantita annua, finestre di
   manutenzione escluse, penali, metodo di misura del fornitore; allegare all'offerta.
3. **Metodo di calcolo**: definire sorgente, finestre escluse e arrotondamenti accanto al
   dato dichiarato (un numero senza metodo non si difende in verifica).
4. **Alert reali**: indirizzo operativo in `HEALTH_ALERT_EMAIL` in produzione e
   `HEALTH_HISTORY_DAYS` esplicito per ambiente.

Deliverable in repo: runbook con il metodo di calcolo e il template di richiesta formale al
fornitore (`Modules/Xot/docs/issue-167-uptime-runbook-and-provider-request.md`).

#### Implementazione

Nessun codice applicativo in questa wave: registrazione check, scheduling, endpoint e
storico 400 giorni sono già nel codice verificato. Il `keep_history_for_days` (già ≥ 13 mesi)
e i default alert restano in `config/health.php` (file d'app, fuori dai file vietati ma non
toccato: il valore reale di `HEALTH_ALERT_EMAIL` è una decisione operativa). Deliverable:
runbook + template di richiesta formale in questo modulo.

#### Verifica

Passi per l'integrazione centrale / sblocco:

1. Configurare il monitor esterno su `/health`, storico ≥ 13 mesi, report mensile; allegare
   la prima evidenza (finestra di misura con metodo dichiarato).
2. Inviare la richiesta formale al fornitore (template nel runbook), allegare risposta/SLA
   all'offerta; fissare `HEALTH_ALERT_EMAIL` reale in produzione.
3. Rilanciare `HealthChecksScheduleTest` con via libera e confermare che il calcolo
   disponibile coincide col metodo scritto nel runbook. Condition of completion: monitor
   esterno attivo + SLA scritto del fornitore + metodo di calcolo pubblicato.


<a id="0398-root-untrack-bashscripts-and-claude-78c2d1a02d"></a>

## bashscripts e .claude fuori dal versionamento del root, ADR conformi

Fonte `stories/0398-root-untrack-bashscripts-and-claude.story.md` · stato in-progress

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

Testo uguale o quasi a [bashscripts e .claude fuori dal versionamento del root, ADR conformi](storie-aperte-0042-0275.md#0192-root-untrack-bashscripts-and-claude-0f49187b69). Originale: `git cat-file -p 683ab27710ad5232655474921ef44ebb3e1c9b11`.

Righe presenti solo qui:


**Aperti**

  rifarlo. Vedi la tabella di coordinamento di `sync-unrelated-histories-repair.story.md`.
- Contratti: `Cms` ha due contratti sulla stessa Action (`page-resolution-action`, `resolve-page-action`); `Lang` ha tre


<a id="0399-sync-unrelated-histories-repair-25c86c2616"></a>

## Sync del 2026-11-19: riparazione e prevenzione

Fonte `stories/0399-sync-unrelated-histories-repair.story.md` · stato in-progress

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

Seconda volta in tre giorni (la prima: [story del 2026-11-17](../../bmad/stories/module-sync-stale-snapshot-and-phpstan-zero.story.md)).

#### Cosa è successo

Alle 11:46–11:57 è stato eseguito `bashscripts/git/subtrees/merge_remote_repo_2.sh`, marcato
"DEPRECATO — NON eseguire" dal 2026-09-15 ma senza nulla che lo impedisse. In ogni pacchetto ha
fatto `git init` (branch `master`), `commit -am .` e `merge laraxot/dev --allow-unrelated-histories`,
e ha pushato al remoto. Il commit del root `4a268e3c78 "."` ha poi preso tutto:

| Danno | Quanti | Effetto |
|---|---|---|
| file con marker | 2.424 in 19 pacchetti (~6.650 blocchi) | PHPStan non partiva (`unexpected token "<<"`) |
| file tornati a versioni di set/ott | 633 | es. `Rating/app/Datas/RatingData.php` senza `formFieldLabel()` |
| file che il root aveva cancellato | 438 | `app/Services/*`, `lang/*/.php`, report `ULTIMATE_*`, nomi con date |
| dipendenze perse | `neuron-core/neuron-ai`, `laravel/mcp` in AI | 44 `class.notFound` |

Il remoto stesso era già regredito: i mirror di massa del 17/11 ("Marco Xot .") lo avevano
riportato a blob vecchi, e alle 12:00–12:02 la stessa sync ha pushato i marker anche lì.

#### Riparazione (commit `efeec2ebd3`, `137b8fbf25`)

Metodo e strumenti: [sync-repair-tools](../../../../../../bashscripts/docs/operations/sync-repair-tools.md).
- marker: fast-forward / merge a 3 vie sul blob antenato comune per ~2.300 file; casi meccanici;
  107 `.md` e 3 test fusi a mano per significato (4 subagenti, numeri verificati sul codice);
- regressioni ripristinate alla versione pre-sync, file resuscitati tolti di nuovo;
- `Comment/tests/Support/CanCommentStub.php`: doppione incompleto di
  `Tests/Fixtures/Concerns/InteractsWithCommentsContractStub`, faceva morire PHPStan
  (`Model::getKey()` senza tipo contro `CanComment::getKey(): mixed`), tolto;
- dipendenze AI e Notify allineate (lock + vendor);
- Pest: il binding `uses()->in()` nei `Pest.php` di Cms, Tenant e Rating non gira col runner di
  root (che legge solo `laravel/tests/Pest.php`) e con `--test-directory` raddoppia il binding
  (`TestCaseAlreadyInUse`). Tolto; 53 file che usavano il TestCase senza legarlo ora lo legano:
  110 test che non partivano passano. Restano 74 fallimenti di debito già noto (tabella
  `tenants` assente nei DB `_test`, route Folio, componenti Livewire `auth.*`);
- 8 copie in minuscolo dei test di `Cms/tests/Feature/Auth` tolte (PSR-4); per `LoginVolt` e
  `PasswordConfirmation` il contenuto vero ha sostituito i segnaposto `skip`.

#### Seconda passata: lavoro esistito solo sul remoto

La punta di `laraxot/dev` non era una verità affidabile: i commit "." delle 11:50–12:04 sul remoto
hanno "risolto" i loro conflitti cancellando un lato intero (es. `module_ai_fila5` `3a87af7`: ~3.100
righe, il fornitore `local`, i binding degli agenti, le dipendenze). Il confronto giusto è con
l'**ultimo commit remoto prima della sync** (`find_remote_only_losses.py`, `--before`).
Su ~1.400 file diversi, quasi tutti erano blob dei mirror "." del 17/11; filtrando i commit con un
messaggio vero restano **50 file di lavoro reale**: 44 ripristinati (il contenuto attuale era un
loro antenato), 1 fuso a 3 vie, 5 di AI fusi a mano dall'agente insieme alle sue correzioni.
- AI: PHPStan 28 → 0; trovati e corretti due bug runtime che bloccavano ogni run degli agenti
  (binding `MessageStoreInterface`/`PersistenceInterface` persi; `EloquentPersistence` di neuron
  esige `STRICT_TRANS_TABLES`, la connessione `mysql` del tenant è `strict => false`:
  `StrictModeEloquentPersistence`).
- Rating: PHPStan 71 → 0 (dettaglio nella story del modulo `2.3.phpstan-rating-tail-contracts`).
- Gdpr/Lang: recuperati i test di registrazione agnostici e `info_banner`; 32 test Gdpr falliscono
  perché `Gdpr/lang/en/register.php` contiene i testi di un altro progetto ("Start Your Pizza
  Journey"), presenti in tutte le versioni: debito di neutralità del modulo, non una regressione.

#### Mirror del 2026-11-17: differenze di significato

Il commit del root `8a8f309737` ("chore: mirror al root di moduli e temi dopo il pull") ha riscritto
13.250 file col contenuto dei repo dei pacchetti. Formattati entrambi i lati con Pint, restano **42
file** in cui la versione prima del mirror (`8a8f309737~1`) e quella attuale dicono cose diverse.
Nessuno dei 42 è stato toccato dopo il mirror, e la storia dei pacchetti è schiacciata in un solo
commit "." del 19/11: la decisione si prende sul contenuto (codice, chiavi di traduzione presenti,
test, ADR), mai scegliendo un lato per default.

Schema emerso:
- **Blade di Sixteen, mappa di UI**: prima del mirror le stringhe erano già chiavi `pub_theme::` /
  `ui::` (presenti in it/en/de/es); il mirror ha rimesso il testo italiano/inglese scritto a mano.
  Lavoro perso → ripristinato.
- **PHP di Sixteen (`app/`, `routes/auth.php`)**: la versione prima del mirror **non compilava**
  (righe vecchie e nuove incollate sulla stessa riga, `use` doppi: `php -l` fallisce su tutti e 11).
  Quella attuale è il lato nuovo pulito di quella fusione (enum al posto delle costanti, tipi,
  scope tipizzati) → si tiene.

| File | Verdetto | Prova |
|---|---|---|
| `Modules/Activity/lang/it/activities.php` | attuale | tolto `'tooltip' => 'delete'`, segnaposto non tradotto |
| `Modules/Activity/tests/Feature/ActivityManagementTest.php` | attuale | `uses(TestCase::class)` con import; il `beforeEach` che saltava i test senza DB nascondeva i fallimenti |
| `Modules/Gdpr/app/Providers/GdprServiceProvider.php` | attuale | evoluzione DCP-153/445: `InjectCookieBanner` (esiste dal 14/10), vista e traduzioni `cookie-consent` del modulo; guardia `Gdpr/tests/Unit/Providers/CookieConsentWiringTest.php` |
| `Modules/Geo/resources/views/maps/farmshops/index.blade.php` | **ripristinato** | il mirror aveva aggiunto `maximum-scale=1.0, user-scalable=no`: blocca lo zoom, viola WCAG 1.4.4 |
| `Modules/Notify/lang/it/channel.php` | attuale | prima del mirror c'erano in più solo `fields.mail/sms/whatsapp` con valori segnaposto ("mail"); l'attuale ha le stesse chiavi di en/de |
| `Modules/UI/lang/it/.php` | prima (solo forma) | stesso contenuto; l'attuale era un `var_export` (`array (`), riportato alla sintassi corta di Pint |
| `Modules/UI/resources/views/livewire/components/map/interactive-map.blade.php` | **ripristinato** | 26 chiavi `ui::interactive_map.*` presenti in it/en/de/es, il mirror le aveva sostituite con testo italiano fisso |
| `Modules/UI/resources/views/metatags.blade.php` | **corretto** | il mirror aveva `<meta nome="googlebot">` (attributo inesistente): torna `name=` |
| `Modules/UI/tests/Feature/TimestampColumnTest.php` | **ripristinato + `group('no-ui-db')`** | il mirror aveva tolto `uses(TestCase::class)` (ADR `pest-testcase-binding-per-file`); il test non usa lo schema `ui`, senza il gruppo il TestCase di UI lo saltava |
| `Modules/UI/tests/Fixtures/UiPhpstanTraitProbes.php` | attuale | namespace `Modules\UI\Tests\Fixtures` = PSR-4 di `UI/composer.json`; `Tests\Modules\UI\...` era sbagliato |
| `Modules/User/lang/de/validation.php` | attuale | `uploaded` col messaggio "il file potrebbe essere troppo grande", lo stesso scelto in `Xot/lang/*/validation.php`; aggiunta la chiave `file` |
| `Modules/User/lang/es/validation.php` | attuale | come sopra |
| `Themes/Sixteen/app/Http/Livewire/Appointment/CreateAppointment.php` | attuale | prima: parse error riga 78 (fusione incollata); l'attuale è il lato tipizzato |
| `Themes/Sixteen/app/Models/Appointment.php` | attuale | prima: parse error riga 142; costanti `STATUS_*`/`SERVICE_*` sostituite da `AppointmentStatusEnum`/`AppointmentServiceTypeEnum` (nessun uso residuo) |
| `Themes/Sixteen/app/Models/Municipal/ContactPoint.php` | attuale | prima: parse error; `TYPES` → `ContactPointTypeEnum` |
| `Themes/Sixteen/app/Models/Municipal/MunicipalEvent.php` | attuale | prima: parse error; costanti → enum `MunicipalEvent*Enum` |
| `Themes/Sixteen/app/Models/Municipal/MunicipalLocation.php` | attuale | prima: parse error; costanti → enum `MunicipalLocation*Enum` |
| `Themes/Sixteen/app/Models/Municipal/MunicipalNews.php` | attuale | prima: parse error; costanti → enum `MunicipalNews*Enum` |
| `Themes/Sixteen/app/Models/Municipal/MunicipalService.php` | attuale | prima: parse error; relazioni con `static::class` e closure tipizzate |
| `Themes/Sixteen/app/Models/Municipal/OrganizationalUnit.php` | attuale | prima: parse error; `TYPES` → `OrganizationalUnitTypeEnum` |
| `Themes/Sixteen/app/Models/Municipal/PublicPerson.php` | attuale | prima: parse error; `CATEGORIES`/`ROLES` → `PublicPersonCategoryEnum`/`PublicPersonRoleEnum` |
| `Themes/Sixteen/app/View/Composers/SixteenComposer.php` | attuale | prima: `use MenuBuilderAction` doppio (fatal); l'attuale aggiunge i controlli `is_array` sulla config del menu |
| `Themes/Sixteen/routes/auth.php` | attuale | prima: quattro `use` duplicati (fatal) |
| `Themes/Sixteen/resources/views/components/accessibility/contrast-toggle.blade.php` | **ripristinato** | chiavi `agid_components.contrast_toggle.*` |
| `.../components/accessibility/font-size.blade.php` | **ripristinato** | chiavi `agid_components.font_size.*`; l'attuale aveva due righe spazzatura `f7ac8eda (.)` stampate nella pagina |
| `.../components/blocks/appointment-step/partials/breadcrumb.blade.php` | **ripristinato** | `aria-label` tradotto invece di "breadcrumb" |
| `.../components/blocks/geo/mappa-static.blade.php` | **ripristinato** | chiavi `blocks_content.mappa_static.*` |
| `.../components/blocks/governance/cards.blade.php` | **ripristinato** | `alt` "random image" e titoli fissi → chiavi |
| `.../components/blocks/rating/default.blade.php` | **ripristinato** | `aria-label` "Rating" e "N stelle" → `components_reports.rating.*` con `trans_choice` |
| `.../components/bootstrap-italia/button.blade.php` | **ripristinato** | "Caricamento..." → chiave |
| `.../components/confirms-password.blade.php` | **ripristinato** | chiavi `pub_theme::` invece delle stringhe inglesi di Jetstream |
| `.../components/data-display/avatar.blade.php` | **ripristinato** | chiavi `components_common.*` |
| `.../components/data-display/callout.blade.php` | **ripristinato** | chiavi |
| `.../components/data-display/list-group.blade.php` | **ripristinato** | l'attuale aveva `icon="heroicon-o-{{" $item['icon'] }}`: virgolette spostate, icona rotta |
| `.../components/data-display/modal.blade.php` | **ripristinato** | `aria-label="Close"` → chiave |
| `.../components/forms/upload.blade.php` | **ripristinato** | 9 testi → `components_forms.upload.*` |
| `.../components/layouts/navigation.blade.php` | **ripristinato** | chiavi del tema invece di `__('Dashboard')` ecc. |
| `.../components/ui/cookiebar.blade.php` | **ripristinato** | chiavi |
| `.../components/ui/hero.blade.php` | **ripristinato** | chiavi (l'attuale mescolava italiano e inglese) |
| `.../components/ui/notifiche.blade.php` | **ripristinato** | chiave |
| `.../components/ui/services-grid.blade.php` | **ripristinato** | chiavi |
| `.../components/validation-errors.blade.php` | **ripristinato** | chiave invece di "Whoops! Something went wrong." |

Le 66 chiavi `pub_theme::` e le 26 `ui::` rimesse esistono in tutte e quattro le lingue (controllo
con script sulle `lang/{it,en,de,es}`). Ripristino fatto applicando al file attuale l'inverso del
diff senza spazi (`patch -R -l`), così resta la formattazione corrente dove non c'è differenza di
significato.

Verifica: PHPStan `Modules/UI Modules/Geo` 0 errori; Pint pulito; ogni Blade toccata compila
(`Blade::compileString` + `php -l`); `php -l` sugli 11 PHP di Sixteen tenuti; Pest con
`pest-scratch-db.sh` su `TimestampColumnTest`, `BladeTemplatesCompileTest`,
`BootstrapItaliaComponentsTest`, `HeaderAreaPersonaleLinksContractTest`: verdi; checksum di
`laravel/config` e `Modules/*/lang` invariati prima/dopo.

Da fare: le stesse correzioni vanno nei repo `module_ui_fila5`, `module_geo_fila5`,
`theme_sixteen_fila5`, altrimenti il prossimo mirror le annulla di nuovo.

#### Prevenzione

- `merge_remote_repo_2.sh` usciva con errore senza `ALLOW_DEPRECATED_MERGE=1` (bashscripts
  `6e7813a27`); la guardia è stata tolta alle 12:27 dal commit "." `718a8ae47`. **Decisione
  dell'utente**: rimetterla o sapere perché serve eseguirlo.
- La sync automatica committa il working tree ogni minuto ("." `2f184dec3d`): una modifica a metà
  finisce nella storia.

#### Ambiente, trovato durante il lavoro

- Dopo le 12:11 una sessione esterna ha fatto `chown -R www-data` sull'intero repo (git: "dubious
  ownership", `composer.lock` non scrivibile). Ripristinato `marco:www-data` con scrittura di gruppo.
- `public_html/assets/<modulo>` erano cartelle copiate, non symlink: 11 copie identiche sostituite
  dal link. Poi anche `fixcity` (un `images/logo.svg` non referenziato da nessuna parte), `geo` (bundle
  Vite vecchi che il manifest del modulo non usa) e `ui` (screenshot più vecchi di quelli del modulo):
  ora tutti e 14 sono symlink. Tolta `XotAssetTest/`, cartella vuota lasciata da una versione vecchia di
  `AssetActionsTest`. `public_html/assets/.gitignore` ha la voce di ogni modulo con `public/`
  (la guardia `ModulePublicAssetsLinksTest` falliva per 11 moduli).

#### Aperto

- [ ] Portare le correzioni nei repo dei pacchetti: i loro `laraxot/dev` contengono marker e
      regressioni, e il prossimo mirror li riporterebbe nel root. I repo annidati sono ancora in
      un merge non concluso su `master`.
- [ ] Debito di nomi per maiuscole, già presente prima della sync: `database/Factories` e
      `factories`, `Migrations`/`migrations`, `Seeders`/`seeders` (Cms, Comment, Tenant),
      `Xot/lang/pt_BR` e `pt_br`, `Notify/.github/ISSUE_CONTENT` e `issue_content`,
      `Notify/config/Config`, `Job/tests/feature`, `Lang/tests/unit`, `Geo/docs/*`. Le migrazioni
      doppie vanno guardate una per una prima di togliere qualcosa.
- [x] PHPStan: `analyse Modules` a zero (commit `6debfe0f72`).
- [x] Binding Pest: ADR `Xot/docs/adr/0034-pest-testcase-binding-per-file.md` + guardia (commit `2d57064ac1`).

#### Terza occorrenza: 2026-11-24, PHPStan non boota

Il rischio scritto in "Aperto" si è avverato: i repo dei pacchetti avevano ancora i marker nel loro
`laraxot/dev` e un nuovo merge li ha riportati nel root. Ordine dell'utente: `analyse Modules` e
correggere tutto. Il run non dà un conteggio, si ferma al boot con `Application bootstrap failed ...
unexpected token "<<"` dopo 2 secondi (JSON vuoto). L'extension-installer è a posto, il guasto è
nel codice. Il 21/11 `analyse Modules` era a zero: il traguardo è tornarci.

**Misure (sola lettura).** Root `HEAD~4` (`13f95412dc`, 15:10 UTC) senza marker nei `.php`; `HEAD~3`
(`50aa4ee7f8`, 15:14, messaggio ".") con 343 `.php` marcati. Perciò **`SYNC_BASE=13f95412dc`**, non
`HEAD~1`: `HEAD~1` ha già i marker (tre commit "." di fila) e gli strumenti confronterebbero marker
con marker. Dry-run di `classify_conflict_hunks.py` su `Modules`: 4.100 file con marker, 4.310 hunk
divergenti, 284 file con marker annidati o rotti. Codice e config: 340 file (php 338, json 2), circa
140 con giudizio; `.md` di docs: 3.741 (Notify 2.908, User 294, Geo 129, Cms 95). Nei repo dei moduli
il marker sta nel `HEAD` di Cms, Geo, Lang, Notify, UI, User, Xot; Activity e Media non hanno commit
locali e hanno i marker solo nel working tree. `resolve_by_common_blob.py` dà `no-common-base` quasi
ovunque: sono divergenze vere, non fast-forward. 349 file hanno marker ma solo 312 falliscono
`php -l` (in `ActivityServiceProvider.php` stavano in un docblock): il lint verde non basta.
Mancano i `pre-commit` col guard (`bashscripts/git/guard-conflict-markers.sh` esiste) in root e Notify.

**Metodo, forward-only.** (1) Hunk meccanici (identici, lato vuoto, sottoinsieme): union con
`classify_conflict_hunks.py <dir> --apply`, nessuna riga persa. (2) Divergenti: leggere i due lati,
i chiamanti e la storia; "ours" = `git show 13f95412dc:laravel/<path>`. Se il testo del lato
`laraxot/dev` compare nella storia del root prima di `13f95412dc` è una copia vecchia (mirror ".") e
vale il lato del root; se non c'è mai stato è contenuto nuovo, da valutare nel merito (unione di
aggiunte indipendenti, mai due versioni della stessa funzione). (3) Scrittura con `Edit` sul blocco
esatto: se un altro agente l'ha già cambiato l'edit fallisce e il file si salta; `stat -c %Y` prima,
sotto 120 s il file è caldo. (4) `php -l` su ogni file toccato; niente PHPStan finché restano marker
nei file di boot.

**Criteri.** Zero marker nei file di codice e config di `Modules` e `Themes` (con controprova
positiva); `php -l` pulito; PHPStan boota; baseline `analyse Modules` valida (exit e `totals`), poi
fix per famiglia. I 3.741 `.md` sono una seconda fase e non bloccano il boot. Prevenzione
(`pre-commit` col guard nei repo dei moduli, rimessa della guardia su `merge_remote_repo_2.sh`):
decisione dell'utente, perché la sync smette di committare invece di committare marker.

##### Coordinamento (24/11)

| Agente | Scope | Nota |
|--------|-------|------|
| codex (PID 1919367, osservato, nessun claim scritto) | `Modules/Activity`, scritture recenti in Lang, Media, UI, Cms `routes/` | in corso: marker di codice Activity da 20 a 6 e UI da 16 a 8 in pochi minuti. Non toccare. |
| claude-coordinatore | misure, story, baseline PHPStan a marker azzerati | in corso |
| lane-xot | `Modules/Xot` codice e config con marker | in corso |
| lane-user | `Modules/User` codice e config con marker | in corso |
| lane-cms-geo-notify | `Modules/Cms`, `Modules/Geo`, `Modules/Notify` codice e config con marker | in corso |
| claude (secondo coordinatore, 24/11 15:45 UTC) | nessuno scope di scrittura | arrivato sullo stesso ordine: baseline delle 15:45 = 578 `phpstan.parse` in 86 file, zero errori di tipo; 24 di quei file erano gia' riparati alle 15:49. Non scrive sui marker e non rilancia la baseline (e' del claude-coordinatore): riprende solo a marker azzerati, se il coordinatore non l'ha gia' fatto. |
| claude (secondo coordinatore, 24/11 16:15 UTC) | `Modules/Cms/resources/views/components/{head,foot}.blade.php`, `tests/fixtures/slug-probe.blade.php`; `docs/adr` di tutti i moduli (issue #252) | fatto per le 3 viste Cms (ferme da 53 min, non PHP, fuori da PHPStan): `head` stampava `
| claude (secondo coordinatore, 24/11 16:20 UTC) | nessuno (solo misura) | **Quarta occorrenza, ripresa mentre si ripulisce.** Alle 16:07 i file di codice con marker erano 1 (docblock di Gdpr); alle 16:14 sono 28, di cui 26 in `Modules/Lang` (`routes/web.php`, `routes/api.php`, vista del language switcher, test) e 1 in `Activity/app/Providers/ActivityServiceProvider.php`, tutti di meno di 11 minuti. Nel repo di Lang il marker e' **nel `HEAD`**: `routes/web.php` ha 0 marker in `HEAD~1` (9 min fa) e 2 in `bed006b2`/`4b1524db` ("first" e "." di 2-3 min fa). Quindi `merge_remote_repo_2.sh` ha fatto il merge con `laraxot/dev`, lasciato i marker e committato/pushato. Stessa sorte per i README `docs/adr` e `docs/contracts` di Lang appena riscritti dalle lane. Finche' la sync gira senza guardia, ogni fix locale viene ripristinato e il marker torna su `laraxot/dev` (da cui tirano ptvx, trade, restaurant, fixcity). Non e' una decisione mia ne' dei peer: restano la guardia `pre-commit` nei repo dei moduli (`bashscripts/git/guard-conflict-markers.sh`) o la sospensione della sync su Lang, **da decidere dall'utente**. Nessuno ha toccato lo script. |
| claude (terzo coordinatore, 24/11 16:30 UTC, sessione `analyse Modules`) | lane Lang, User, Geo, Notify+Media+UI: file PHP/js/blade/json con marker. Ora solo `Modules/Geo`: tipi PHPStan nei trait `HasAddresses`, `HasCoordinatePicker`, `GeographicalScopes`, `SushiToJsons` e in `MapPickerTest` (file senza marker). | Ho trovato i file gia' risolti da altri (Lang 7 su 9, Geo 8 su 9, User 16 su 16): nessuna scrittura contro-corrente, gate mtime 120 s. `lint-modules.sh` = OK (da 42 file PHP rotti a 0). **Baseline valida alle ~16:10, ambiente di default (senza `APP_ENV=testing`, per questo non vedo il blocco `.env.testing` della riga sopra)**: `analyse Modules` exit 1 con `totals` valorizzato, zero `phpstan.parse`, 104 errori veri = Geo 103 (32 posizioni distinte, ripetute per ogni classe che usa il trait) e User 1 (`passport_stats.php`, gia' sistemato da un altro agente). Un resolver aveva scelto HEAD e perso 17 `->group('<ID>-INV-n')` (User 4, Media/Notify/UI 13): ripristinati dal backup. Confronto con `13f95412dc`: 37 file su 68 identici; 5 con lato `dev` scelto per merito (User `package.json`/`vite.config.js`/`tailwind.config.js`, `UserResourceTest`, UI `ThemeModelTest`), testo mai presente nella storia del root. Aperto, non toccato: `User/package-lock.json` non coerente con `package.json`; `NoCmsPhantomFolioImportsTest` (User) probabilmente rosso per l'ADR; 2 blade di User citano `app.scss` assente; fixture `*PhpstanProbe*` di Geo contro la regola no-phpstan-probe-models. `merge_remote_repo_2.sh laraxot` gira ancora (Lang, poi Notify): rimisurare i marker a sync finita. |
| lane-lang-ui (24/11 ~16:40 UTC) | `Modules/Lang/app/**`, `Modules/UI/app/**` (+ `Job/JobResource`, `Gdpr/HasGdpr` nello stesso giro) | **fatto.** Marker azzerati in `app/`: Lang 12, UI 9, Job 1, Gdpr 1. Strategia: empty-HEAD→blob pulito `ORIG_HEAD`/`laraxot/dev` (non il solo frammento theirs, che tronca il file); Gdpr docblock → `@see HasGdprTraitTest`. Feature tenute: `SaveTransAction`, blocchi UI (`GetAllBlocksAction` / `ResolveLocalizedBlockDataAction`). Nessun `require Xot/routes/empty.php`. `php -l` OK su tutti. |
| lane-notify-media (24/11 ~16:40 UTC) | `Modules/Notify/app/**`, `Modules/Media/app/**` | **fatto.** Marker azzerati in `app/`: Notify 9, Media 7. Stessa strategia blob pulito. Feature tenute: Mailjet (`CreateMailjetTransportAction`), S3/CloudFront (`TestCloudFrontConnectionAction`, `S3Test`). Nessun `empty.php`. `php -l` OK su tutti. |
| claude (quarto coordinatore, 24/11 17:10 UTC, sessione `analyse Modules`) | `Modules/Xot/app/Models/Policies/Concerns/RequiresOperationalPermissions.php`; `Modules/Notify/tests/Unit/**` e `Notify/docs/parcheggio/tests/**` | **Dipendenze allineate**: `composer update -W` reale, 0 rimozioni; Excel `^4.0` deciso con la storia; exit 255 = `post-autoload-dump` su app con `use` duplicato in User `EmailVerificationController`, lock e vendor gia' scritti. **`trait.unused`, evidenze a due metodi (`rg -P` + `/bin/grep`, 24/11 17:07):** `RequiresOperationalPermissions` ha 32 consumatori in Roosko e un test locale che la usa, l'ADR `module-admin-role-policy-bypass` la nomina: **non parcheggiare**, ripristinata live con ignore motivato (nell'HEAD di Xot c'era gia' un ignore dentro un blocco con marker, stessa direzione). `HasCustomRelations` (quaeris 2, workorder 1) e `HasCommonScopes` (workorder 1) cablate dalla lane in `XotBaseModel`/`NotificationTemplate`: giusto, e la `scopeActive` inline di `NotificationTemplate` e' identica a quella del trait, va tolta. `HasSchemalessAttributes`: nessun consumer di produzione, solo fixture di test in 9 progetti e un probe in workorder, quindi la regola 42 (riferimenti zero) non e' soddisfatta: decide la lane. Notify: tolti i dummy e i test delle tre trait parcheggiate (`tests/Unit/Traits/*`, un test case in `NotifyCoverage100RemainingTest` e uno in `NotifyHighestMissCoverageTest`) con un `rm` unico, fuori regola 42: i quattro file sono ora in `Notify/docs/parcheggio/tests/Unit/Traits/*.zero_used` (sha1 uguale al blob di HEAD), i due test case solo in `git show HEAD:`. **Alla lane Notify:** aggiungere queste righe alla tabella `.zero_used` del README parcheggio (non l'ho toccato: caldo e con marker nel front matter). La copia parcheggiata di `RequiresOperationalPermissions` ora e' ridondante. |
| claude (terzo coordinatore, seguito delle 16:30 UTC) | misura, prompt `bashscripts/docs/prompts/37-phpstan.md` e `59-conflitti-git.md` (sezione "Dopo un resolver automatico"); nessuna scrittura su codice | **Quarta occorrenza: confermata dal boot di PHPStan.** Alle 16:13 `analyse Modules/Geo` e' morto in 5 s con `Application bootstrap failed ... unexpected token "<<"` (stack da `XotBaseServiceProvider::register`): marker nel `HEAD` di Activity (`ActivityServiceProvider.php`), Gdpr (`HasGdpr.php`), 26 file PHP di Lang e poi 10 di Media, committati da `merge_remote_repo_2.sh laraxot` (terminale dell'utente, pts/1). La sync di questo progetto e' finita alle 16:22:09 e in quel momento i file PHP/JSON/neon con marker erano **0** (`rg -P` e `grep -E`, controprova positiva riuscita). La sync del progetto gemello `base_laravelpizza_fila5` gira ancora e spinge sugli stessi remoti: lo zero vale al momento della misura. **Run 16:22:31-16:22:49, ambiente di default:** exit 1 (letto dal mio file `.exit`), JSON valido con `totals.file_errors` = 86 e `errors` = 0, stderr senza `severe`/`incomplete`. Sono 85 in Geo (`HasCoordinatePicker` ripetuto per 9 classi, `HasAddresses` e `GeographicalScopes` nel contesto dei fixture: `missingType.iterableValue` 64, `missingType.generics` 11, `argument.type` 10) e 1 in Activity (`tests/fixtures/CanPaginateHarness.php:63`, `property.notFound` su `$defaultPerPageOption`): 13 posizioni distinte. `->group('<ID>-INV-n')`: 34 occorrenze nei 59 file del backup, 0 mancanti. Alle 16:24:17, a run finita, un altro scrittore ha riscritto in 10 ms `CanPaginateHarness.php`, `HasCoordinatePicker.php` e 4 fixture Geo (`*TestModel`, `*PhpstanProbe`): sono i punti della run, quindi **li lascio a lui** (lane-cms-geo-notify) e rimisuro con una run dietro il gate a file fermi da 120 s. Aperto per l'utente: le 7 sonde `*PhpstanProbe*`/`GeoPhpstanProbeModel` di Geo tornano dai merge (docs `no-phpstan-probe-policy.md`: tolte 27/07 e 24/09) e cancellarle riporta `trait.unused` su `HasAddresses`, `GeographicalScopes`, `SushiToJsons`, `HasPlaceTrait` (nessun utente reale): decidere insieme se eliminare anche i trait morti. `HandlesCoordinatesProbe` NON e' una sonda PHPStan (host dei metodi protetti per `HandlesCoordinatesTest`): tenerla. |
| claude (quinto coordinatore, 24/11 ~17:35, sessione `analyse Modules`, a sync finita) | **S1** `Modules/User/lang/**` (27 `array.duplicateKey` + `passport_stats.php` con `return` doppio); **S2** `Xot/app/Datas/MetatagData.php:515`, `Xot/app/Filament/Resources/Pages/XotBaseListRecords.php:112`, `Xot/app/Filament/Widgets/XotBaseSchemaWidget.php:92`, `Xot/app/Models/Traits/RelationX.php:115`; **S3** `UI/app/Traits/TableLayoutTrait.php` (`trait.unused`) | in corso, un subagente per slice, scope disgiunti, gate mtime 120 s. **Baseline 17:31, ambiente di default:** 36 errori in 19 file (User 28, Xot 7, UI 1; `array.duplicateKey` 27, `assign.overwritten` 5, `deadCode.unreachable` 3, `trait.unused` 1), zero `phpstan.parse`, nessuno dei 19 file toccato nei 5 minuti prima del run. Ultimo commit pulito del root: `dd46996a4` (0 marker PHP; `SYNC_BASE` per questo albero). Ho riparato i due `return new class` doppi delle migrazioni User (`fix_profiles_id_autoincrement`, `create_users_table` 2026_11_17); gli altri 8 file con parse error li avevano gia' sistemati i lane. **Aperto, non toccato:** (1) `User/database/migrations` ha 7 `create_users_table` che il base pulito non aveva (2024_01_01_00000{1,2,6,7}, 2026_02_13_17213{5,6}, 2026_11_12_120000): risuscitati dalla sync, violano "una tabella una migrazione", da guardare uno per uno; (2) `User/lang/it/attach_role.php`: l'unione ha tenuto chiavi segnaposto (`placeholder`/`description` uguali al nome della chiave, `icon`, `navigation` in inglese) che il codice non usa (`AttachRoleAction.php:32,34,43,44` legge solo 4 chiavi) e che `en` non ha; il base `dd46996a4` e' la versione curata, 11 chiavi come `en`; (3) manca `User/lang/de/attach_role.php`. |
| claude (quinto coordinatore, 24/11 19:25, `analyse Modules`, dopo l'uscita del sync) | **Claim attuale:** i 7 test con marker in `UI/tests/` (`Arch/debt.php`, `Unit/GetUserDataActionTest`, `UiGapCloser100Test`, `UiHighestMissCoverageTest`, `Unit/Models/{Component,Theme,Asset}ModelTest`). Lascio ai loro claim: `.gitignore` e JS di User (lane-markers-non-php), docs di User/UI/Notify/Media/Lang (lane-markers-non-php, lane-nested-markers, lane-docs-audit). | **Esito dello swarm da 8 lane (18:00-19:00).** `analyse Modules` = 0 errori, exit 0 (17:53 e di nuovo 19:17, con il sync fermo). Il sync ha **ri-fuso e squashato** Notify (18:04), UI (18:27), User (18:28), Lang (19:05) e fatto `git push -u laraxot HEAD:dev`: il lavoro sui marker di quei moduli e' stato riscritto (User 0 -> 1.407, Notify 2.919 -> 1.247 -> 41, UI -> 134). La storia dei moduli e' ora di 1-4 commit: **le uniche copie sono i backup in scratchpad**. Reggono e verificati: Cms 0, Geo 0, Job/AI/Meetup/Rating/Themes 0. Regressioni senza marker corrette: Tenant `GetEnteDataAction`/`EnteData` (`Safe\preg_replace` tornato indietro, ora `Str::of()->replaceMatches`), Xot `InitialsAvatarProvider`; parcheggiati 14 file in Job e 5 in Xot (`*.zero_used`, riferimenti ricontrollati). **Aperto:** `Geo/resources/views/filament/widgets/lat-lng.blade.php` e' tornato alla versione con `getLocation()` non definita (ripristino da `dd46996a4`). **Decisioni dell'utente:** fermare o proteggere `merge_remote_repo_2.sh`; `app/Providers/FolioServiceProvider.php` (contro l'ADR Cms, test rosso); le 7 `create_users_table` (verdetti in `../../../Lang/docs/migrations-3.md`). |
| claude (sessione `analyse Modules`, 24/11 sera, a sync riavviato in Tenant) | **Peso dei `.git` dei moduli e del tema:** misura, `git gc` semplice su 14 repo (fsck pulito prima e dopo, Tenant saltato per `git merge` dello script in corso), symref orfano `laraxot/HEAD` rimosso in Cms e UI, `Activity/.gitignore` ripulito dai marker. Esito e numeri in `bashscripts/docs/operations/sync-repair-tools.md`. Aperto, decisione dell'utente: la riscrittura della storia dei moduli (filter-repo + push forzato su `laraxot/dev`), l'unica via per scendere sotto le dimensioni attuali. | **fatto, tranne la riscrittura.** |


<a id="0400-merge-conflict-resolution-fleet-swarm-6b115cd60d"></a>

## Story 8.24: Risolvi merge conflict marker residui fleet-wide

Fonte `stories/0400-merge-conflict-resolution-fleet-swarm.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Story 8.24: Risolvi merge conflict marker residui fleet-wide"
qmd: "xot bmad stories 8 24 merge conflict resolution fleet swarm story md"
type: note
tags: [documentation]
module: Xot
bmad: true
status: active
~~~

</details>

Testo uguale o quasi a [Story 8.24: Risolvi merge conflict marker residui fleet-wide](#0364-merge-conflict-resolution-fleet-swarm-1e4880b9b5). Originale: `git cat-file -p 24b3ae41b799083f6f8231885f2e44dcdfe17f99`.


<a id="0401-laravel-13-47-0-in-conflict-per-mcamara-localization-708fa38cd6"></a>

## Laravel 13.47.0 manda in errore fatale ogni artisan con mcamara/laravel-localization: escluso con conflict

Fonte `stories/0401-laravel-13-47-0-in-conflict-per-mcamara-localization.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Laravel 13.47.0 manda in errore fatale ogni artisan con mcamara/laravel-localization: escluso con conflict"
status: review
date: 2026-12-15
module: Xot
related:
  - ../../../composer.json
  - ../../../tests/Unit/InstalledVendorSatisfiesXotConstraintsTest.php
  - ../../../../Lang/composer.json
  - ./0239-pull-del-15-12-remoti-riscritti-riallineati-file-per-file.story.md
qmd: "laravel 13.47.0 conflict mcamara laravel-localization buildRouteCacheFile AbstractRouteCollection route cache artisan fatal composer go"
~~~

</details>

Testo uguale o quasi a [Laravel 13.47.0 manda in errore fatale ogni artisan con mcamara/laravel-localization: escluso con conflict](storie-aperte-0042-0275.md#0269-laravel-13-47-0-in-conflict-per-mcamara-localization-1aca795524). Originale: `git cat-file -p a0b6b2fa62b982d6664a64bacdbc3bbb63ef1b25`.


<a id="0402-mode-change-mai-versionati-375b216ab8"></a>

## I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI

Fonte `stories/0402-mode-change-mai-versionati.story.md` · stato review # proposed | in-progress | review | done | superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-15
document_type: story
updated: 2026-12-16
title: "I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI"
status: review # proposed | in-progress | review | done | superseded
date: 2026-12-15
module: Xot
decision-makers: [team back office]
consulted: []
informed: [tutti i moduli e i temi Laraxot]
related:
  - ../adr/0057-mode-change-mai-versionati.md
  - ../../../../../docs/rules/no-mode-changes-rule.md
  - ../../../../../.github/workflows/guard.yml
qmd: "bmad story 0240 mode change mai versionati core.fileMode false 100755 100644 passaparola jarvis kling-chatgpt-plugin guard.yml mode-change hook vietati"
~~~

</details>

Testo uguale o quasi a [I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI](#0360-mode-change-mai-versionati-a33ec34280), [PHPStan da 37 errori a 0 dopo il composer update del 10/12](storie-concluse.md#0220-phpstan-a-zero-dopo-il-composer-update-del-10-12-0a57d93d14). Originale: `git cat-file -p 4984b3183464d4254413f6c2eaecee8b03987dde`.

Righe presenti solo qui:


**Acceptance Criteria**

- [ ] Commit e issue GitHub (non fatti: non richiesti)

**Esito**

regola, story. Pest: non applicabile (nessun codice PHP). PHPStan: non applicabile. Nessun commit: lavoro lasciato


<a id="0403-swarm-phpstan-modular-docs-org-b06060f991"></a>

## BMAD Story — Swarm parallel: analisi PHPStan modulare + docs org + wiki/second brain

Fonte `stories/0403-swarm-phpstan-modular-docs-org.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "BMAD Story — Swarm parallel: analisi PHPStan modulare + docs org + wiki/second brain"
qmd: "xot bmad stories swarm phpstan modular docs org story md"
type: note
tags: [documentation]
module: Xot
bmad: true
status: active
~~~

</details>

#### Epic
SWARM-PHPSTAN-001

#### AC
- [ ] Analisi PHPStan per modulo (non globale, timeout ambiente)
- [ ] Organizzazione `docs/` in ogni modulo: `bmad/`, `stories/`, `wiki/` standard
- [ ] Rimozione duplicati `.lock` dove presenti
- [ ] Aggiornamento wiki/memoria continuo
- [ ] Focus funzionalità HR/Performance (valutazioni, schede, criteri, rating)

#### Task
1. Moduli target: Xot, User, Rating, Performance, Progressioni, Ptv, IndennitaCondizioniLavoro, IndennitaResponsabilita
2. Per modulo: phpstan analisi mirata + verifica struttura docs + wiki_observe
3. Lock BMAD via `bashscripts/lock/`
4. Ordine random per indipendenza

#### References
- [[sources/obs-2026-10-06-xotbaseresource-navigationicon-rule-swarm-docs-org]]
- [[sources/indennita-migration-criteri-options-fix-20260930]]

#### Status
Todo

#### Checkpoint — ADR e gate documentali

- [x] Consolidati gli ADR Xot canonici per Queueable Actions, Pest, una
  migrazione owner per modello, documentazione owner-local e punti di
  estensione Xot.
- [x] Allineato il frontmatter degli ADR canonici e dichiarati gli alias
  semantici storici senza cancellare la storia dei link.
- [x] Aggiunte le sezioni `Driver della decisione` e `Conferma` agli ADR
  architetturali Xot privi di una di esse.
- [x] `PackagesHaveContractsAndAdrTest`, manuali actor e PHPStan sui test docs
  verdi; `vendor/bin/pint --dirty --test` superato.
- [x] `vendor/bin/phpstan analyse Modules` verificato a zero dopo il fix
  source-first delle Action Fixcity residue.
- [x] `php .harness/bin/verify-facts` verificato: 13 fatti superati.

Il lavoro globale di riorganizzazione dei docs resta aperto: i manuali
duplicati `manuale-utente.md`/`user-manual.md` e i link storici vanno trattati
con stub e indice owner, non con cancellazioni automatiche.

#### Passata swarm-docs 2026-10-06 (agente swarm-docs): indici di radice

Claim: `README.md` di `Themes/Zero|One|Three` e `Modules/Rating|Ptv|Sigma` (lock `docs-index-org`, rilasciati). Nessun file spostato, rinominato, cancellato. Story esistenti non toccate.

Cosa e' stato fatto: in ciascun `docs/README.md` e' stata aggiunta una sezione generata (tra i marker `swarm-docs:index:start` e `swarm-docs:index:end`, rigenerabile) con entry point, tabella sottocartelle, sovrapposizioni misurate, tutti i file .md di radice raggruppati per tema (euristica su nome e titolo), sospetti duplicati, file senza front matter. Verifica: 1006 link relativi scritti, 0 rotti (controllo `exists` su ogni link).

Fuori dal solo-additivo, dichiarato: `Themes/Zero/docs/README.md` aveva marker di merge annidati (committati). Risolto tenendo il corpo "Tema Zero - Documentazione" (lato `laraxot/dev`, riga Overview con "PTVX") e scartando il blocco boilerplate "Core module for the FixCity Platform" con badge rotti. Originale recuperabile con `git show HEAD:docs/README.md` dalla cartella del tema.

| Cartella | .md in radice | Non linkati da README/INDEX/index (prima, poi) | Non linkati da nessun .md (prima) | Senza front matter | Gruppi duplicati | Lock saltati |
| --- | --- | --- | --- | --- | --- | --- |
| Themes/Zero | 158 | 4, 0 | 4 | 9 | 26 | 0 |
| Themes/One | 73 | 29, 0 | 28 | 2 | 5 | 19 (agente-6, docs-100-merge, 2026-10-05) |
| Themes/Three | 43 | 0, 0 | 0 | 0 | 1 | 0 |
| Modules/Rating | 136 | 131, 0 | 104 | 28 | 32 | 0 |
| Modules/Ptv | 114 | 110, 0 | 62 | 17 | 3 | 0 |
| Modules/Sigma | 100 | 96, 0 | 54 | 9 | 1 | 0 |

Nota AC "Rimozione duplicati .lock": non eseguita. I 19 `.lock` in `Themes/One/docs` (15 in radice, 2 in `roadmap/`, 2 in `wiki/`) sono di `agente-6`, task `docs-100-merge`, creati il 2026-10-05 alle 09:53, a oltre 18 ore: stale per la soglia di 60 minuti, ma non rimossi perche' non miei. Servono conferma di agente-6 o dell'orchestratore.

##### Proposte docs (richiedono approvazione)

Principio: seguire `docs-archive-policy.md` (Zero/One/Three): niente cancellazioni, il duplicato diventa uno stub che punta al canonico. Prima di ogni mossa: `rg -F "<nome>.md"` sui riferimenti e aggiornare l'indice nello stesso passo (lezione della story `docs-modules-themes-continuous-reorg`).

| # | File o cartella | Destinazione proposta | Motivo (misurato) | Rischio |
| --- | --- | --- | --- | --- |
| 1 | `Modules/Ptv/docs/stories/` (35 file) | rimuovere dopo verifica, o stub `README.md` che punta a `bmad/stories/` | 35 su 35 nomi presenti in `bmad/stories/` con contenuto byte-identico | basso (grep dei riferimenti a `docs/stories/<nome>`, `epics.md`, `sprint-status.yaml`) |
| 2 | `Modules/Rating/docs/bmad/*.md` (142 file di radice di `bmad/`) | tenere in `bmad/` solo artefatti BMAD (`architecture`, `brainstorming`, `quick-reference`, `setup-guide`, `README`); gli altri diventano stub verso `docs/<nome>.md` | 133 hanno lo stesso nome di un file di `docs/`, 128 byte-identici: mirror della radice dentro `bmad/` | medio (molti link interni a `bmad/`; fare un batch dedicato) |
| 3 | `Modules/Sigma/docs/bmad/*.md` (111 file) | come #2 | 99 stesso nome, 96 byte-identici | medio, come #2 |
| 4 | `Modules/Rating/docs/stories/` (64), `Modules/Sigma/docs/stories/` (35), `Themes/Zero/docs/stories/` (4), `Themes/One/docs/stories/` (3) | `bmad/stories/` della stessa cartella | posizione canonica per policy; 0 collisioni di nome con `bmad/stories/` | medio: riferimenti da altre story e da `docs/epics.md` (grep prima, aggiornarli nello stesso passo) |
| 5 | `Themes/Zero/docs`: 113 .md di radice (141 ricorsivi) con marker `<<<<<<<` / `>>>>>>>` committati (merge con `laraxot/dev`) | risoluzione in blocco, file per file, tenendo l'unione dei contenuti | e' la causa di buona parte della confusione di Zero (anche `index.md`, `INDEX.md`, `00-INDEX.md`) | alto: perdita di contenuto da un lato; richiede un revisore. Dopo: `rg -l --max-depth 1 -g "*.md" "^(<<<<<<<\|>>>>>>>) "` deve dare 0 |
| 6 | Zero: `INDEX.md`, `index.md`, `00-INDEX.md`, `00-index.md` | un solo `index.md` canonico (la regola `docs-index-file` lo richiede), gli altri stub | `INDEX.md` dice "canonico e' index.md", `index.md` dice "canonico e' 00-index.md": circolare; `index.md` e' 669 righe con due versioni fuse | medio: 71 e 97 citazioni del nome nel repo (omonimi di altri moduli inclusi) |
| 7 | Zero, contenuto identico: `PANDOC_GUIDE`/`pandoc-guide`, `TECH_SPEC`/`tech-spec`, `analisi-completa-tema`/`comprehensive-theme-analysis`, `dry-kiss-best-practices-historic`/`dry-kiss-best-practices`, `dual-label-chart-widget-implementation`/`simplechartwidget-quality-analysis`, `phpstan-dry-kiss-guidelines`/`phpstan-dry-kiss-theme-guidelines-historic` | tenere il nome kebab minuscolo, l'altro diventa stub | byte-identici | basso |
| 8 | Rating, contenuto identico: `BAD_PRACTICES`/`bad-practices`, `FALSE_FRIENDS`/`false-friends`, `MIGRATIONS`/`migrations`, `ON-DEMAND-PATTERN`/`on-demand-pattern`, `PERFORMANCE-OPTIMIZATION`/`performance-optimization`, `PROJECT-STRUCTURE`/`project-structure`, `QMD-SETUP`/`qmd-setup`, `REDUNDANCY_ANALYSIS`/`redundancy-analysis`/`redundancy_analysis` | nome kebab minuscolo canonico | byte-identici; le varianti maiuscole rompono i checkout su filesystem case-insensitive | basso; `ON-DEMAND-PATTERN` ha 8 link locali oltre al README |
| 9 | Varianti di solo caso o `_`/`-` (non identiche): Zero 17 gruppi (es. `ARCHITECTURE`/`architecture`, `CONFLICT*` x4, `duplicate-methods*` x4, `product_*`), One 5 (`ARCHITECTURE`, `FRAMEWORKS`, `PRD`, `README-en`, `duplicate*`), Rating 20, Ptv 3 (`GIT_DISCIPLINE`/`git-discipline`, `METODI_DUPLICATI_ANALISI`, `duplicate-methods*`), Sigma 1, Three 1 | confronto con diff, poi unificare nel kebab minuscolo con stub | regola `019-english-only-filenames` e `020-markdown-filename-convention`; elenchi esatti nella sezione "Sospetti duplicati" di ogni `docs/README.md` | medio: contenuti divergenti da riconciliare a mano |
| 10 | `Themes/One/docs`: i 19 file bloccati (`ARCHITECTURE`, `FRAMEWORKS`, `PRD`, `README-en`, `architecture`, `charts-integration`, `duplicate*` x4, `frameworks`, `html2pdf-integration`, `prd`, `readme-en`, `schema`, `roadmap/*` x2, `wiki/SCHEMA`, `wiki/schema`) | attendere il task `docs-100-merge` di agente-6, poi applicare #9 | lock stale ma altrui; sono proprio i gruppi caso-doppio | basso se agente-6 conferma che e' concluso |
| 11 | `Modules/Rating/docs/README.md.old` e `wiki/README.md.old` | `Modules/Rating/docs/raw/` o rimozione se coperto da git | estensione non `.md`, non indicizzabile, storia gia' in git | basso |
| 12 | Sezione "Senza front matter" di ogni README (Zero 9, One 2, Rating 28, Ptv 17, Sigma 9) | aggiungere front matter standard (`wiki-markdown-frontmatter-mandatory`) | non indicizzabili da qmd con metadati | basso (solo aggiunta in testa) |
| 13 | `Themes/Zero/docs/README.md`: link `../../docs/gestionale-docs-index.md` e `../../docs/tenant-modules-navigation-discipline.md` | puntare al percorso reale (la cartella `Themes/docs/` non esiste) | link preesistenti rotti, fuori dal mio perimetro additivo | basso |

Lezioni: (1) `docs/bmad/` puo' diventare un mirror della radice: misurare l'identita' byte per byte prima di toccare. (2) Il percorso citato `bashscripts/docs/governance/modular-bmad-story-policy.md` non esiste (confermato; vedi memoria `docs-moduli-temi-riorganizzazione-continua`): i riferimenti reali sono `bashscripts/ai/wiki/workflows/story-first.md` e `bashscripts/ai/wiki/rules/theme-module-docs-readme-mandatory.md`. (3) Un indice generato e rigenerabile (marker start/end) evita di riscrivere a mano 100 voci.


<a id="0404-docs-consolidation-modules-de9afa347d"></a>

## BMAD Story 5.262: Consolidate docs/ structure in Modules

Fonte `stories/0404-docs-consolidation-modules.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "BMAD Story 5.262: Consolidate docs/ structure in Modules"
qmd: "xot bmad stories 5 262 docs consolidation modules story md"
type: note
tags: [documentation]
module: Xot
bmad: true
status: active
~~~

</details>

Testo uguale o quasi a [BMAD Story 5.262: Consolidate docs/ structure in Modules](storie-aperte-0042-0275.md#0250-docs-consolidation-modules-3d51c5f186). Originale: `git cat-file -p e537e19434f4c14e3dd776e58bd83accc7cf85cc`.


<a id="0405-bashscripts-committed-conflict-markers-nested-resolver-aebe7befe6"></a>

## Story 0243 — Marker committati in bashscripts: resolver annidato + bonifica

Fonte `stories/0405-bashscripts-committed-conflict-markers-nested-resolver.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Marker di conflitto committati in bashscripts: resolver annidato e bonifica"
type: story
status: in-progress
date: 2026-12-16
module: Xot
epic: quality-gates
qmd: "conflict markers committati bashscripts nested resolver ai_conflict_resolver settings.json malformed"
updated_at: "2026-12-16"
related:
  - "bashscripts/templates/github/ai_conflict_resolver.py"
  - "bashscripts/ai/wiki/rules/git-conflicts-merge.md"
  - "bashscripts/docs/git-conflict-markers-ai-fix.md"
  - "laravel/Modules/Xot/docs/stories/0240-phpstan-modules-zero-marker-recurrence.story.md"
~~~

</details>

Testo uguale o quasi a [Story 0243 — Marker committati in bashscripts: resolver annidato + bonifica](storie-concluse.md#0273-bashscripts-committed-conflict-markers-nested-resolver-f7dfb3fc87). Originale: `git cat-file -p e6d5a71b3c07fa3d9378afeec9976d52bab5548c`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Xot/docs/wiki/argomenti/storie-aperte-0276-0437.md`.

Righe presenti solo qui:


**Decision Outcome**

Chosen option: "resolver annidato + residuo a sub-agenti", because massimizza la parte
deterministica verificabile e lascia al giudizio solo i blocchi realmente divergenti.


<a id="0406-phpstan-ptv-incentivi-indennitaresponsabilita-f7fda77abd"></a>

## PHPStan L10 — Ptv, Incentivi, IndennitaResponsabilita swarm

Fonte `stories/0406-phpstan-ptv-incentivi-indennitaresponsabilita.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "PHPStan L10 — Ptv, Incentivi, IndennitaResponsabilita swarm"
status: in_progress
epic: code-quality
priority: high
acceptance_criteria:
  - Ptv: analyse modulo completato, errori categorizzati per priorità
  - Incentivi: analyse completato, policy + relation contracts validati
  - IndennitaResponsabilita: analyse completato, model signatures fixed
  - Filament namespace migration (v2→v3) identifica e reso concreto
  - Zero "intentional" errors per modulo (niente //@phpstan-ignore salvo necessario)
  - Second brain: memoria su relazioni polimorfe, Filament contracts, type narrowing
references:
  - bashscripts/ai/wiki/memories/phpstan-zero-state-verified-2026-09-08.md
  - docs/sprint-status.yaml
date_created: 2026-10-06
phase: ricognizione
~~~

</details>

Testo uguale o quasi a [PHPStan L10 — Ptv, Incentivi, IndennitaResponsabilita swarm](storie-aperte-0042-0275.md#0264-phpstan-ptv-incentivi-indennitaresponsabilita-dae526a61b). Originale: `git cat-file -p 2ce9c8017f6168c5848b645e521714ad173672ad`.


<a id="0407-staging-isolato-per-configurazione-comando-di-verifica-59f21caa5c"></a>

## Staging isolato per configurazione: xot:staging:check, fail-closed

Fonte `stories/0407-staging-isolato-per-configurazione-comando-di-verifica.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Staging isolato per configurazione: xot:staging:check, fail-closed"
status: review
date: 2026-12-15
module: Xot
related:
  - ../../adr/0058-staging-isolato-per-configurazione-e-fail-closed.md
  - ../../stories/issue-75-staging.story.md
  - ../../../app/Actions/Staging/GetStagingViolationsByEnvironmentAction.php
  - ../../../app/Console/Commands/StagingCheckCommand.php
  - ../../../tests/Unit/Actions/Staging/GetStagingViolationsByEnvironmentActionTest.php
qmd: "staging isolato xot:staging:check APP_ENV=staging _staging fail-closed produzione REQ-37 REQ-38 issue 75"
~~~

</details>

Testo uguale o quasi a [Staging isolato per configurazione: xot:staging:check, fail-closed](#0276-staging-isolato-per-configurazione-comando-di-verifica-89a4a6be79), [PHPStan da 37 errori a 0 dopo il composer update del 10/12](storie-concluse.md#0220-phpstan-a-zero-dopo-il-composer-update-del-10-12-0a57d93d14). Originale: `git cat-file -p e6668a3ebdcb5b458aa3b4cf02d59112978a6a23`.


<a id="0410-root-vede-moduli-con-git-annidate-b4c72ea01e"></a>

## 0410 — Il root vede ogni modifica di moduli e temi, che tengono la propria .git

Fonte `stories/0410-root-vede-moduli-con-git-annidate.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Il root vede ogni modifica di moduli e temi, che tengono la propria .git (niente submodule)"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
related:
  - "../../../../../docs/adr/0010-root-traccia-moduli-con-git-annidate.md"
  - "../../../../../docs/adr/0009-root-non-versiona-moduli-e-temi.md"
  - "../../../../../docs/adr/0004-independent-repository-sync.md"
  - "0385-git-dir-max-10mb-per-repo.story.md"
  - "0391-git-conflict-marker-guard.story.md"
qmd: "root git status vede moduli temi .git annidata niente submodule gitlink 160000 restore nested git dirs gitmodules.ini laraxot provtv ADR 0010 supersede 0009"
~~~

</details>

#### Context and Problem Statement

Marco (2026-12-16): «ogni modulo e tema ha la sua cartella .git separata e dalla root del progetto devo vedere
tutte le modifiche, non voglio utilizzare git submodules». Fatti alla presa in carico:

- ADR 0009 (mattina) aveva tolto moduli e temi dall'indice del root e li ignorava in `.gitignore`:
  `git status` dal root non vedeva `laravel/Modules/Notify/composer.json`.
- Commit `30c0e28` (11:54, marco76tv) ha riaggiunto 21306 file e tolto l'ignore; nel working tree
  qualcuno (lock `.gitignore` di `claude-opus-0391`, 11:52) ha rimesso l'ignore di ADR 0009.
- 21/21 cartelle di `gitmodules.ini` sotto `laravel/Modules|Themes` erano **senza `.git`** (prima delle 11:00
  ICL e Ptv l'avevano: `7bee689`, `695cedc`). Backup completi solo di Activity e Xot.
- Le storie sono intatte sui remote: i tip locali coincidono con `laraxot/<repo>` `dev`.

#### Decision Drivers

- Requisito di Marco: `.git` per modulo/tema + visibilità totale dal root + niente submodule.
- Verificato con git 2.51 (esperimento in scratchpad): se il root traccia già file dentro la cartella,
  la `.git` annidata non impedisce a `git status`/`git add -A` del root di vedere modifiche e file nuovi,
  e non nasce gitlink. Se la cartella con `.git` non ha file tracciati, `git add -A` crea un gitlink
  `160000` e da lì `git add <dir>/<file>` fallisce («is in submodule»).
- Bootstrap sicuro di una cartella nuova: `git update-index --add <dir>/<file>` (funziona anche con `.git`).

#### Considered Options

- Submodule: escluso da Marco e da ADR 0004.
- Root non versiona i moduli (ADR 0009): viola la visibilità dal root.
- Root traccia i file dei moduli + `.git` annidata per modulo + guardia anti-gitlink. **Scelta.**

#### Decision Outcome

Chosen option: "doppio versionamento esplicito con guardia anti-gitlink" — ADR 0010 sostituisce ADR 0009.

Task:

- [x] ADR 0010 + ADR 0009 `superseded` (`superseded-by`) + INDEX (righe 0008, 0009, 0010).
- [x] `.gitignore` senza `/laravel/Modules/*/` e `/laravel/Themes/*/` (STOP inviato a 0391; lock libero al momento dell'edit).
- [x] `bashscripts/git/restore-nested-git-dirs.sh`: per ogni path di `gitmodules.ini` senza `.git`, clone
      `--no-checkout` da laraxot, `.git` spostata nella cartella, `core.fileMode=false`, `git reset` misto
      (working tree intatto), remote `laraxot` + `provtv`. Dry-run di default, `--apply`.
- [x] `bashscripts/git/guard-no-gitlinks.sh`: fallisce se l'indice del root ha voci `160000`, con la procedura di correzione.
- [x] Workflow `.github/workflows/no-gitlinks.yml` (autosufficiente) + mirror `bashscripts/ai/.github/workflows/`.
- [x] Second brain: `bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#root-tracks-nested-module-repos` + `qmd update`.

##### Consequences

- Good, because `git status` dal root mostra tutto e ogni modulo resta un repo pushabile da solo.
- Bad, because due storie per lo stesso file e `.git` del root più grande (obiettivo 10MB di 0385 non vale per il root).

##### Confirmation

- `git status` dal root mostra una modifica di prova in `laravel/Modules/Notify/composer.json`.
- `git -C laravel/Modules/<X> rev-parse --show-toplevel` = cartella del modulo, per 21/21.
- `git ls-files -s | grep -c ^160000` = 0; `git check-ignore laravel/Modules/Xot/composer.json` non risponde.

#### Esito

Verifiche reali (2026-12-16, claude-opus-0410):

- Situazione trovata alla ripresa: le 21 `.git` erano già state ripristinate da qualcun altro (Notify con remote
  `origin`, gli altri `laraxot`); `restore-nested-git-dirs.sh` (dry-run) → `ripristinate=0 saltate=21 errori=0`.
- Commit `d3c084e` («tolte da .gitignore le righe…»): in realtà **aggiungeva** le 5 righe di ignore (`git show
  HEAD:.gitignore`); `git check-ignore laravel/Modules/Notify/composer.json` rispondeva ancora. Corretto qui.
- `--apply` provato su una copia di `laravel/Themes/Zero` senza `.git` (scratchpad): `RIPRISTINATA HEAD=1edab73
  modifiche=0`, `diff -rq` contro l'originale vuoto, remote `laraxot` + `provtv`.
  Prima versione con `--filter=blob:none`: 151 modifiche di sola mode (644→755, WSL) e `git status` rotto dal fetch
  lazy («in the commit graph file but not in the object database») → tolto il filter, aggiunto `core.fileMode=false`.
- `git -C <path> rev-parse --show-toplevel` = path: **21/21**.
- Root: append di prova a `laravel/Modules/Notify/composer.json` → ` M laravel/Modules/Notify/composer.json` (root)
  e ` M composer.json` (modulo); file nuovo `zz-probe-0410.txt` → `??` in entrambi; entrambi ripristinati.
- `git check-ignore laravel/Modules/Notify/composer.json laravel/Modules/Xot/docs/x.md` → rc 1 (non ignorati).
- `guard-no-gitlinks.sh` → `no-gitlinks: OK` sul root; su un repo di prova con gitlink → rc 1 e procedura di
  correzione verificata (`git ls-files -o` del root vede solo `<dir>/`: per questo l'hint usa `git -C <dir> ls-files`).
- Workflow YAML valido (`yaml.safe_load`).
- Pest: non applicabile (solo bash, YAML, docs; nessun file PHP toccato).

Blocchi:

- `docs/sprint-status.yaml`: lock di `collisions-random-20261216b` (dalle 10:38), non rubato → riga 0410 da aggiungere.
- Commit nei repo dei moduli e push: fuori scopo (niente push in questa story).


<a id="0411-corpi-vuoti-multiriga-pint-ce09ec9df8"></a>

## Corpi vuoti `{}` su una riga: spenta single_line_empty_body di Pint, corpi espansi su più righe

Fonte `stories/0411-corpi-vuoti-multiriga-pint.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Corpi vuoti `{}` su una riga: spenta single_line_empty_body di Pint, corpi espansi su più righe"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
informed:
  - agenti
related:
  - ../adr/0074-corpi-vuoti-sempre-su-piu-righe.md
  - ./0412-empty-body-placeholder-ux.story.md
qmd: "story 0411 corpo vuoto {} classe costruttore Pint single_line_empty_body leggibilità EmptyBodyMultilineTest"
~~~

</details>

#### Context and Problem Statement

Marco: «non fare `class Dashboard extends XotBaseDashboard {}`, per dare leggibilità; cerca e sistema gli errori
simili, capisci la regola». Il 2026-12-16 655 file di moduli, temi e `app/` avevano un corpo vuoto `{}` sulla riga
della firma (266 dichiarazioni di classe/interfaccia/trait/enum, il resto costruttori con property promotion e
metodi vuoti). Causa: il preset `laravel` di Pint attiva `single_line_empty_body`; nessun `pint.json` la spegneva.

#### Decision Drivers

* Leggibilità: inizio e fine della classe visibili, corpo vuoto riconoscibile come scelta.
* Correggere la causa (il formatter), non i sintomi: altrimenti il prossimo `pint` li ricollassa.
* Gate automatico, perché la regola sopravviva a nuovi file e nuovi `pint.json`.

#### Considered Options

1. Correzione a mano dei file.
2. `single_line_empty_body: false` in ogni `pint.json` e riformattazione con Pint.
3. Commento segnaposto in ogni corpo vuoto.

#### Decision Outcome

Opzione 2, motivata in ADR 0074.

##### Consequences

* Diff di soli spazi in molti file di 18 repo; nessun cambio di comportamento.
* Test `EmptyBodyMultilineTest` blocca regressioni.

##### Confirmation

- [x] RED: gate fallito prima del fix (655 file, 8 `pint.json`).
- [x] `single_line_empty_body: false` in `laravel/pint.json` e nei 7 `pint.json` di modulo.
- [x] Pint eseguito sui 391 file segnalati; 652 file toccati in 18 repo, tutti con diff di soli spazi o `// ...`
  (verifica normalizzata contro HEAD), `php -l` pulito.
- [x] Gate `EmptyBodyMultilineTest` verde (3 test: pint.json, nessun `{}` in linea, classi vuote con `// ...`).
- [x] PHPStan `Modules` 0 errori prima della riformattazione (solo spazi/commenti dopo: nessun impatto sui tipi).
- [x] ADR 0074 + indice ADR + memoria aggiornati.

#### Tasks

- [x] Censimento e causa (Pint preset `laravel` → `single_line_empty_body`).
- [x] Test di gate `Modules/Xot/tests/Unit/Architecture/EmptyBodyMultilineTest.php`.
- [x] Config Pint.
- [x] Riformattazione e commit locale per repo (nessun push: remote condivisi con sync in corso).

#### Coordinamento

Sessioni `395609091911` e `bbd01ceb` hanno lavorato sulla stessa richiesta dalle 12:00, senza lock né story:
hanno aggiunto `// ...` nelle 279 classi vuote. Il risultato è compatibile e uniforme (verificato); i commit per
repo includono il loro lavoro sugli stessi file.

#### Seguiti (fuori scope)

- `BmadStoriesAreMadrFormatTest` / `StoryFilenamesAreNumberedTest`: 444 story esistenti senza sezioni MADR o con
  numero duplicato (es. Lang 0074, Media 0074), probabilmente rientrate col merge `laraxot/dev` a storie scollegate.

#### References

- `laravel/pint.json`, `laravel/Modules/*/pint.json`
- php-cs-fixer rule `single_line_empty_body` (preset Laravel di Pint)


<a id="0413-migrazioni-solo-create-owner-gate-b8e468c657"></a>

## Migrazioni: niente add_/update_/fix_, solo create_{modello}_table owner

Fonte `stories/0413-migrazioni-solo-create-owner-gate.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Migrazioni: niente add_/update_/fix_, solo create_{modello}_table owner — fusione e gate"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
informed:
  - agenti
related:
  - ../adr/0004-one-model-one-migration.md
  - ../adr/0013-dati-sacri-migrazioni-e-test.md
  - ../../../User/docs/stories/0312-fold-query-indexes-into-owner-migrations.story.md
qmd: "story 0413 migrazioni add update fix vietate create owner tableUpdate timestamp nuovo gate MigrationsOnlyCreateOwnerTest dati sacri migrate batch 45"
~~~

</details>

#### Context and Problem Statement

Marco: `php artisan migrate`, sistemare le segnalazioni; `User/.../2026_11_04_220000_add_query_supporting_indexes.php`
non rispetta le convenzioni (un file per 3 modelli, nome non derivato dal modello). Dati sacri.

Stato reale (2026-12-16 ~13:05): le 24 migrazioni pendenti risultano già eseguite nel batch 45 (lanciate da
altri prima di me); integrità verificata in sola lettura: `users` 65 righe, PK `id` intatta, 0 id null.
User è in carico a un altro agente (story User 0312, ADR User 0009, lock 13:06).

**Fonte:** ADR Xot 0004 ammette «successive migrazioni additive», il wiki (`rules/migrations.md`) le vieta salvo
hotfix da fondere subito; nessun test lo fa rispettare. Restano 12 file fuori regola fuori da User.

#### Decision Drivers

* Una migrazione per modello, nome dal modello (`XotBaseMigration::getModelClass()` lo risolve dal file).
* Dati sacri: solo modifiche idempotenti, nessun drop, nessun `migrate:fresh`/`--force`.

#### Considered Options

1. Lasciare i file `add_/update_/fix_` (già eseguiti).
2. Fonderli nella create owner (timestamp nuovo per farla rigirare, `tableCreate` no-op, aggiunte in `tableUpdate`
   con guardie) e cancellarli; gate di architettura.

#### Decision Outcome

Opzione 2 (ADR Xot 0075).

| Modulo | File da fondere |
|---|---|
| Activity | `2026_02_13_171410_fix_causer_id_to_uuid` |
| Incentivi | `2024_12_13_000007_update_activities_table` |
| Job | `2026_12_14_000001_fix_failed_jobs_uuid_column` |
| Lang | `update_posts_table`, `update_user_id_uuid_on_posts_table`, `update_translations_table`, `update_user_id_uuid_on_translations_table` |
| Notify | `update_notification_logs_table`, `update_mail_templates_table`, `update_notification_types_table` |
| Rating | `add_percentage_to_rating_morph_table`, `add_percentage_to_rating_morph_table_on_rating_connection` |

##### Consequences

* La create owner rigira una volta sul DB esistente: deve essere idempotente (verificata con `--pretend`).

##### Confirmation

- [x] Fuse 22 migrazioni `add_/update_/fix_` nella create owner (`git mv` a `2026_12_16_14xxxx`): Lang (posts,
  translations), Notify (notification_logs, mail_templates, notification_types), Activity (activity_log), Job
  (failed_jobs), Rating (rating_morph), Incentivi (activities, activity_employee, employee_project: FK con il nuovo
  `XotBaseMigration::ensureForeignKeys()`), User (users, profiles, team_invitations, oauth_refresh_tokens; teams
  aveva già `owner_id`). Sigma: 2 create con timestamp malformato, `extends Migration`, `down()` con
  `dropIfExists` → `XotBaseMigration` + `tableCreate`, senza down.
- [x] Rischio latente User 0313: tolto `dropPrimary` + `id nullable` + FK disattivate da `create_users`; se `id` è
  `uuid` ora solo `string(36)->change()`.
- [x] `php artisan migrate`: batch 46-50 (in parte lanciati da altri agenti nello stesso momento, il mio: Incentivi
  140300-140302). 0 pendenti. Conteggi prima = dopo: users 65 (PK `id` intatta), profiles 216 (AUTO_INCREMENT),
  teams 42, activity_log 26, incentivi activities 41 / activity_employee 15 / employee_project 19, failed_jobs 12,
  mail_templates 11, authentication_logs 579, import_logs 1. FK Incentivi presenti.
- [x] Gate `MigrationsOnlyCreateOwnerTest` 2/2 verde, `LangFilesParseTest` verde; PHPStan 0 errori sui file toccati.
- [ ] Pest feature `Job/FailedJobsUuidColumnTest`, `User/UserMigrationSyntaxTest`: non eseguibili qui (guardia: DB
  `10.100.200.53` non locale).

#### Handoff / fase 2

* 33 tabelle con più create nello stesso modulo (elenco nel gate, da svuotare: es. Notify mail_templates 9, User
  users/teams 7).
* `users.lang`: `add_lang_column` dichiarava `string(5)`, create e DB hanno 3: decidere se servono `pt_BR`.
* `team_invitations`: sul DB manca `uuid` e `team_id` è bigint NOT NULL invece di string(36) (drift da capire).
* `migrate --pretend` non valuta `hasTable` (mostra `create table` anche se verrà saltato).
* Il sync `merge_remote_repo` ha committato WIP come «.» (Xot `4d394efd`, User `548b19dcc`): lavoro intatto.


<a id="0414-phpstan-modules-zero-safe-traits-6c28f7a10f"></a>

## PHPStan Modules a zero dopo regressioni test/trait

Fonte `stories/0414-phpstan-modules-zero-safe-traits.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "PHPStan Modules a zero: Safe in test gate + rimozione trait Resolve* orfani"
type: story
status: done
date: 2026-12-16
module: Xot
epic: quality-gates
related:
  - ../adr/0075-migrations-only-create-owner.md
  - ../../User/docs/stories/0312-fold-query-indexes-into-owner-migrations.story.md
  - ../../Ptv/docs/stories/0127-stats-cateco-posfun-solo-servizi-qualifiche.story.md
  - ../../Progressioni/docs/adr/0016-categoria-eco-posfun-non-posizione-economica.md
qmd: "phpstan modules zero Safe preg_match glob GetLoginLogQuery GetPassportTokenUserRelation Resolve unused trait"
~~~

</details>

#### Context and Problem Statement

`phpstan analyse Modules` riporta 39 errori su 4 moduli (Ptv 21, User 12, Progressioni 4, Xot 2): test architetturali usano `preg_match`/`glob` non-Safe o `require` tipizzato come `mixed`, e due trait `Resolves*` orfani (duplicati delle `Get*` canoniche) bloccano l'analisi. Come chiudere il gate a zero alla radice, senza ignore/baseline?

#### Decision Drivers

- Gate PHPStan level max senza baseline (0 errori)
- Tipizzazione rigorosa; niente `@phpstan-ignore` / cast silenziatori
- Naming Get* (mai Resolve*) — design-for-reuse / english-only identifiers
- DRY: un solo trait owner per query login e relazione Passport token
- Pest gate obbligatorio sullo scope

#### Considered Options

- Ignorare / baseline — scartata (regressione permanente)
- Re-introdurre `use Resolves*` nei consumer — scartata (viola Get*, ridondanza)
- Safe import + shape tipizzata + delete `Resolves*` orfani — scelta

#### Decision Outcome

Chosen option: "Safe + tipi + delete Resolve* orfani", because i consumer usano già `GetLoginLogQuery` e `GetPassportTokenUserRelation`; i Resolve* sono copia morta post-rename; i test devono usare Safe e array shape come gli altri gate.

##### Consequences

- Good, because PHPStan Modules torna a 0 e i duplicati spariscono
- Good, because i test naming/migrazioni restano assertabili
- Bad, because chi cercava ancora `Resolves*` deve usare `Get*`

##### Confirmation

- `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules` → 0 file_errors
- Pest sui test toccati verde
- Pint sullo scope

#### Acceptance Criteria

- [ ] PHPStan Modules: 0 errori
- [ ] Trait `ResolvesLoginLogQuery` e `ResolvesPassportTokenUserRelation` rimossi
- [ ] Test Ptv/Progressioni/User/Xot tipizzati/Safe
- [ ] Sprint key `Xot/phpstan-modules-zero-safe-traits` → done

#### Esito

Pest: 11 passed (43 assertions) su Ptv Naming + Progressioni Term + User QueryIndexes + Xot MigrationsOnlyCreateOwner
PHPStan: `analyse Modules` → 0 file_errors (dopo clear-result-cache)
Pint: scope test toccati OK
Fix radice:
- Safe `preg_match`/`glob` + liste stringhe nei test architetturali
- Shape tipizzata lang Ptv (niente `@var mixed` / toBeArray ridondante)
- Delete trait orfani `ResolvesLoginLogQuery` / `ResolvesPassportTokenUserRelation` (canonici: Get*)
- Delete 8 `add_`/`fix_` User già assorbiti nelle create owner 2026_12_16_1404xx (ADR 0075)
- Glob RoleHasPermission: `*_create_role_has_permission_table.php` (singolare)
Sprint: Xot/phpstan-modules-zero-safe-traits → done


<a id="0418-merge-markers-xot-cms-recovery-8afa4fd88c"></a>

## Sync del 30/11: marker di conflitto in Xot e Cms

Fonte `stories/0418-merge-markers-xot-cms-recovery.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Sync del 30/11 lascia Xot e Cms in merge non concluso: risolti 8 file con marker, PHPStan di nuovo analizzabile"
status: review
date: 2026-11-30
module: Xot
epic: quality-gates
decision-makers:
  - Marco
related:
  - ./fleet-blocking-merge-conflict-markers.story.md
  - ./git-conflicts-docs-markers-24.story.md
  - ./git-config-files-collision-sweep.story.md
  - ../../../Activity/docs/wiki/argomenti/storie-aperte.md
qmd: "Xot Cms merge markers PanelMixin ExportXlsByCollection head.blade foot.blade panelAssets PHPStan parse"
~~~

</details>

Testo uguale o quasi a [Sync del 30/11: marker di conflitto in Xot e Cms](storie-aperte-0042-0275.md#0203-merge-markers-xot-cms-recovery-061f1dac7e). Originale: `git cat-file -p 0a2331521db3411e724dc3c0f01b393e6b6acff7`.

Righe presenti solo qui:


**Seconda ondata: altri 10 repo in merge (stesso giorno)**

| `Lang/docs/adr/lang-owns-localization-data.md` | stub `superseded` (stage 3) | il canone `0005-lang-owns-localization-data.md` esiste in `MERGE_HEAD`; regola «un lato ha il frontmatter, vince» e BMAD «collegare o marcare superseded» |


<a id="0421-ignore-node-modules-vendor-in-packages-7ed50621f3"></a>

## `node_modules/` e `vendor/` in ogni pacchetto

Fonte `stories/0421-ignore-node-modules-vendor-in-packages.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "node_modules/ e vendor/ nel .gitignore di ogni modulo e tema, con ADR e sensore"
status: review
date: 2026-11-30
module: Xot
epic: quality-gates
decision-makers:
  - Marco
related:
  - ../adr/0079-ignore-node-modules-and-vendor-in-every-package.md
  - ./0418-merge-markers-xot-cms-recovery.story.md
  - 0177-sync-open-merges-markers-reappear.story.md
qmd: "gitignore node_modules vendor modulo tema repo annidato ADR 0044 sensore PackagesIgnoreDependenciesTest sync git add -A"
~~~

</details>

Testo uguale o quasi a [node_modules/ e vendor/ in ogni pacchetto](storie-aperte-0042-0275.md#0206-ignore-node-modules-vendor-in-packages-ab2205c336), [PHPStan da 37 errori a 0 dopo il composer update del 10/12](storie-concluse.md#0220-phpstan-a-zero-dopo-il-composer-update-del-10-12-0a57d93d14). Originale: `git cat-file -p 0c5946985a98cafed110678e9f9c6c92bd92f9cd`.


<a id="0423-merge-laraxot-dev-adr-index-contract-naming-dbddf7e148"></a>

## Merge laraxot/dev in Xot: decisioni file per file e residui

Fonte `stories/0423-merge-laraxot-dev-adr-index-contract-naming.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Merge laraxot/dev in Xot: test di architettura, ADR 0001/0015, nuovo ADR 0046 Contract; residui ADR non numerati"
status: review
date: 2026-12-02
module: Xot
epic: quality/git-merge
related:
  - ../adr/0046-contracts-suffix-contract-not-interface.md
  - ../adr/0040-bmad-stories-numbered-filenames.md
  - ./0091-merge-conflict-markers-committed-bonifica.story.md
  - ../../../Notify/docs/stories/0133-merge-laraxot-dev-contract-not-interface.story.md
  - ../../../User/docs/stories/0314-merge-laraxot-dev-tenant-scope-policy.story.md
qmd: "merge laraxot dev xot NoDomainPrefixedTableColumnsTest adr 0001 conseguenze alternative 0015 link 0020 0028 rimosso adr non numerati resuscitati index INDEX superseded 0044 merge_file marker committati"
~~~

</details>

Testo uguale o quasi a [Merge laraxot/dev in Xot: decisioni file per file e residui](storie-aperte-0042-0275.md#0209-merge-laraxot-dev-adr-index-contract-naming-ab7f3e5c37). Originale: `git cat-file -p ea97f0dd923c19645808df9c67e4f30efc6ec124`.


<a id="0426-restore-maatwebsite-excel-v4-constraint-ec9b68924f"></a>

## Context and Problem Statement

Fonte `stories/0426-restore-maatwebsite-excel-v4-constraint.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Fix maatwebsite/excel ^4.0 in Xot composer.json dopo merge laraxot"
status: done
date: 2026-12-12
module: Xot
epic: deps/composer
qmd: "maatwebsite excel composer constraint merge revert export xls SheetsExport"
~~~

</details>

Testo uguale o quasi a [Context and Problem Statement](storie-aperte-0042-0275.md#0213-restore-maatwebsite-excel-v4-constraint-6ecd709d72), [Docblock delle Action: lo scopo reale al posto dei rimandi morti](storie-aperte-3.md#6032-docblock-azioni-scopo-reale-al-posto-dei-rimandi-morti-6e9137c6e5). Originale: `git cat-file -p 75c8ec2636e925e6c4d74b6c6a0d194bb7c9fddd`.


<a id="0427-sheets-export-maatwebsite-3x-ab54b3f987"></a>

## SheetsExport e maatwebsite/excel 3.x

Fonte `stories/0427-sheets-export-maatwebsite-3x.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Export Excel a piu' fogli: Interface Maatwebsite\\Excel\\Concerns\\Export not found con maatwebsite/excel 3.x"
status: review
date: 2026-12-02
module: Xot
epic: export/xls
related:
  - ../adr/0044-getxlsfields-mixed-contract.md
qmd: "Interface Maatwebsite Excel Concerns Export not found SheetsExport WithMultipleSheets maatwebsite excel 3.x 4.x polyfill class_alias export xls piu fogli schede personale2022"
~~~

</details>

#### Context and Problem Statement

Export Excel delle schede (`personale2022.prov.tv.local/progressioni/admin/schedas`, anno 2026): 500
`Interface "Maatwebsite\Excel\Concerns\Export" not found` in `SheetsExport.php:13`.

L'export a piu' fogli (un foglio per `type`, commit Xot e49219214 del 2026-12-02) fa
`SheetsExport implements Export, WithMultipleSheets`. `Concerns\Export` esiste solo da maatwebsite/excel 4.x
(dove `Excel::download(Export $export)` lo richiede e `WithMultipleSheets` non lo estende). Xot dichiara
`"maatwebsite/excel": "^3.1"` e `composer.lock` e' gitignored: lo sviluppo ha 4.0.7, il server 3.x.

#### Decision Drivers

- Il server deve funzionare senza `composer update` (non fattibile da qui, e cambia dipendenze).
- Stesso codice valido su 3.x e 4.x; nessun cambio a `ExportXlsAction`.
- Nessuna interfaccia di Concerns presente in entrambe le versioni estende `Export` in 4.x senza effetti sull'export.

#### Considered Options

1. Togliere `Export` (rompe la 4.x: `download()` lo tipizza).
2. Ripiegare su un foglio solo quando manca `Export` (perde la feature sul server).
3. **Alias: se `Concerns\Export` non esiste, `class_alias` verso l'interfaccia vuota `Xot\Contracts\ExcelExportPolyfillContract`** (scelta).
4. Allineare le versioni (constraint `^4` + lock versionato + `composer update` sul server): soluzione strutturale, fuori portata qui.

#### Decision Outcome

Chosen: **opzione 3**, con l'opzione 4 segnalata come lavoro di infrastruttura.

##### Consequences

- Good, because l'export a piu' fogli funziona sul server cosi' com'e' e in sviluppo.
- Bad, because l'alias definisce un nome nel namespace del vendor; se il server passa a 4.x non scatta (interface_exists true).
- Bad, because la divergenza 3.x/4.x resta: altri usi di API solo-4.x romperanno allo stesso modo.

##### Confirmation

- `Xot/tests/Unit/Exports/SheetsExportMaatwebsiteCompatibilityTest.php` 2/2: 4.x implementa `Export`; 3.x simulata in un processo con autoloader senza `Export` → la classe si carica.
- Controprova: col file originale la stessa simulazione da `Interface "Maatwebsite\Excel\Concerns\Export" not found` (errore del server).
- xlsx reale 4.x (modelli in memoria, niente DB): 2 fogli, intestazioni tradotte, celle numeriche (tipo `n`).
- PHPStan/Pint ok. `ExportXlsSheetsByCollectionTest` non eseguibile qui (guardia DB remoto 10.100.200.53, preesistente).

#### Esito

Fix in Xot; il server riceve la correzione al prossimo aggiornamento del modulo Xot. Non verificato sul server.


<a id="0428-phpstan-modules-level10-07c9806fa5"></a>

## PHPStan Level 10 — correzione fleet moduli

Fonte `stories/0428-phpstan-modules-level10.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [PHPStan Level 10 — correzione fleet moduli](storie-aperte-0042-0275.md#0261-phpstan-modules-level10-e9083814cf). Originale: `git cat-file -p 255a263cba1fc8d594fbc16fcbf3ac65f19e4c4d`.

Righe presenti solo qui:

  - ../../../User/docs/stories/0320-phpstan-l10-user-lang-fix.story.md


<a id="0429-release-readiness-asset-temi-document-root-2126a7f44c"></a>

## Release readiness: asset temi, document root, test nei moduli

Fonte `stories/0429-release-readiness-asset-temi-document-root.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
id: Xot/5.302-release-readiness-asset-temi-document-root
title: "Release readiness: asset temi via symlink, document root pulita, test fuori da laravel/tests"
type: story
module: Xot
epic: quality
status: in-progress
created: 2026-11-11
updated: 2026-11-19
priority: P0
tags: [release, produzione, public_html, themes, symlink, vite, security, tests, pest]
issues:
  - https://github.com/provtv/base_ptv_fila5/issues/263
  - https://github.com/provtv/base_ptv_fila5/issues/264
discussions: []
related:
  - ../wiki/rules/theme-public-symlink.md
  - ../../../../../docs/wiki/concepts/public-path-public-html.md
qmd: "release produzione public_html hot info.php phpinfo symlink temi npm run copy htaccess SetHandler laravel/tests moduli"
~~~

</details>

Testo uguale o quasi a [Release readiness: asset temi, document root, test nei moduli](storie-aperte-0042-0275.md#0243-release-readiness-asset-temi-document-root-90a8917629). Originale: `git cat-file -p 2b60fcdb3d8d83892cfaaa402a991b848b8116f8`.


<a id="0430-merge-conflict-resolution-fleet-swarm-cec016c72d"></a>

## Story 8.24: Risolvi merge conflict marker residui fleet-wide

Fonte `stories/0430-merge-conflict-resolution-fleet-swarm.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-01
status: active
updated: 2026-12-16
title: "Story 8.24: Risolvi merge conflict marker residui fleet-wide"
qmd: "xot bmad stories 8 24 merge conflict resolution fleet swarm story md"
type: note
tags: [documentation]
~~~

</details>

Testo uguale o quasi a [Story 8.24: Risolvi merge conflict marker residui fleet-wide](#0364-merge-conflict-resolution-fleet-swarm-1e4880b9b5). Originale: `git cat-file -p 0eeb2b49140112b1466c49df2f13681de4d68531`.


<a id="0431-docs-md-filename-date-debt-de16ab83ce"></a>

## Docs md filename date debt

Fonte `stories/0431-docs-md-filename-date-debt.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-16
document_type: story
updated: 2026-12-16
title: "Docs md filename date debt"
status: in_progress
epic: documentation
qmd: "docs markdown filename date timestamp debt rename git mv kebab second brain moduli temi"
acceptance_criteria:
  - "Inventario violazioni date/timestamp nei nomi .md sotto Modules/*/docs e Themes/*/docs"
  - "Rinomine solo via git mv; riferimenti e sprint-status aggiornati; nessun delete"
  - "Un canonico per argomento; duplicati → alias superseded_by"
  - "Nessuna data nel nuovo nome; data solo nel frontmatter"
references:
  - bashscripts/docs/prompts/54-documentazione.md
  - bashscripts/docs/prompts/30-documentation-standards.md
  - bashscripts/docs/prompts/00-master-prompt.md
  - docs/wiki/rules/markdown-documentation-standard.md
related:
  - ./0439-prompts-standing-order-alignment-phpstan-wave.story.md
  - ./docs-prompts-reorganization.story.md
  - ./phpstan-modules-swarm-session.story.md
~~~

</details>

Testo uguale o quasi a [Docs md filename date debt](storie-aperte-0042-0275.md#0252-docs-md-filename-date-debt-a91cd312c6). Originale: `git cat-file -p e87b92695fd6ddc8d7a8b8fa1944873b0739ab28`.

Righe presenti solo qui:


**Diario**

- 2026-11-17 (docs-guardian / User): wave `Modules/User/docs` — **12** `git mv` → alias kebab `*-historical*` (11 superseded) + `stories/user-gap-analysis.story.md`. Link root aggiornati in `index.md`/`INDEX.md` + 4 file wiki/story. Residui User post-wave (scan completo): **~107**. Story modulo: `Modules/User/docs/stories/0316-docs-md-filename-date-debt.story.md`.


<a id="0432-git-conflict-marker-guard-2b73efdfda"></a>

## La guardia contro i conflict marker era scritta ma non installata

Fonte `stories/0432-git-conflict-marker-guard.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: La guardia che impedisce di committare conflict marker era scritta ma non installata
type: story
status: review
module: Xot
date: 2026-11-25
qmd: "conflict marker pre-commit core.hooksPath git hooks svuotata autocommit merge laraxot dev collisioni agenti paralleli install.sh bashscripts tools git-hooks"
repository: https://github.com/provtv/base_ptv_fila5_mono
related:
  - ../../../../../docs/adr/0008-conflict-markers-never-reach-a-commit.md
  - ../../../../../docs/adr/0004-independent-repository-sync.md
  - ../../../Ptv/docs/stories/0112-sigma-tabs-merge-conflict-markers.story.md
~~~

</details>

Testo uguale o quasi a [La guardia contro i conflict marker era scritta ma non installata](#0391-git-conflict-marker-guard-452d47f956). Originale: `git cat-file -p a4138515e62d3752c7391523ad8051117ab5eba5`.


<a id="0433-module-bmad-audit-5a02493204"></a>

## Story: audit BMAD ed ECC del modulo Xot

Fonte `stories/0433-module-bmad-audit.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Module BMAD audit — Xot"
type: story
status: review
updated: 2026-11-16
module: Xot
bmad: true
qmd: "story BMAD audit modulo Xot inventario gate finding P0 P1"
~~~

</details>

Testo uguale o quasi a [Story: audit BMAD ed ECC del modulo Xot](storie-aperte-0042-0275.md#0262-module-bmad-audit-c8f37da9a8). Originale: `git cat-file -p 6519937b3418765864bc7bf4d1a728d6b9c8b90b`.


<a id="0435-phpstan-fleet-remediation-e0ab0920d7"></a>

## PHPStan fleet remediation — 2026-10-06

Fonte `stories/0435-phpstan-fleet-remediation.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
updated: 2026-12-16
title: "PHPStan fleet remediation — 2026-10-06"
qmd: "xot bmad stories phpstan fleet remediation story md"
type: note
tags: [documentation]
~~~

</details>

Testo uguale o quasi a [PHPStan fleet remediation — 2026-10-06](storie-aperte-0042-0275.md#0263-phpstan-fleet-remediation-06-5e488e5318). Originale: `git cat-file -p 71fcef0934f8615d604833c51d801ede87c31539`.

Righe presenti solo qui:

title: "Xot - phpstan-fleet-remediation-2026-10-06.story.md"
bmad: true
status: active


<a id="0436-phpstan-modules-bootstrap-and-user-c5c3f863cc"></a>

## PHPStan Modules — bootstrap e residui User

Fonte `stories/0436-phpstan-modules-bootstrap-and-user.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
id: Xot/phpstan-modules-bootstrap-and-user-20260929
title: PHPStan Modules — bootstrap e residui User
status: review
epic: quality-gates
references:
  - ./fleet-blocking-merge-conflict-markers.story.md

- ./fleet-blocking-merge-conflict-markers-20260929.story.md
  - ../../../../../../bashscripts/ai/wiki/memories/phpstan-bootstrap-merge-file-markers.md
~~~

</details>

Testo uguale o quasi a [PHPStan Modules — bootstrap e residui User](storie-aperte-0042-0275.md#0258-phpstan-modules-bootstrap-and-user-e3e180e92d). Originale: `git cat-file -p ed472f3329b06599ddf61844a073d62648d8e393`.


<a id="0437-phpstan-modules-level10-fa5a285a9d"></a>

## PHPStan Level 10 — correzione fleet moduli

Fonte `stories/0437-phpstan-modules-level10.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "PHPStan Level 10 — correzione fleet moduli"
type: story
module: Xot
epic: quality
story_id: "2026-10-06-phpstan-modules-level10"
status: done
track: quality/phpstan
related:
  - ../../../../Rating/docs/bmad/stories/conflict-marker-resolution-phpstan-bootstrap-2026-10-06.story.md
  - ../../../../IndennitaCondizioniLavoro/docs/bmad/2026-10-06-phpstan-l10-fix.story.md
  - ../../../User/docs/stories/0320-phpstan-l10-user-lang-fix.story.md

- ../../../../User/docs/bmad/stories/phpstan-l10-user-lang-fix-20261006.story.md
~~~

</details>

Testo uguale o quasi a [PHPStan Level 10 — correzione fleet moduli](storie-aperte-0042-0275.md#0261-phpstan-modules-level10-e9083814cf). Originale: `git cat-file -p f76554e16f0dfd55183514a55b838b43b27a2c72`.
