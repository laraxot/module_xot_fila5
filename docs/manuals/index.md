---
title: "Manuale Xot"
type: manuals-index
status: active
module: Xot
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale xot indice ingresso pannello ruoli menu problemi"
---

# Manuale Xot

Xot è la **base tecnica** di tutti i moduli: classi comuni, accesso ai pannelli, menu. Il suo pannello serve a controllare moduli, cache, log, sessioni e salute del sistema.

## In breve

- **Dove**: pannello `/xot/admin`, accesso da `/xot/admin/login`
- **Per chi**: amministratori tecnici e sviluppatori
- **Non fa**: non ha funzioni per l'utente finale e non contiene dati di indagine

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Vedere quali moduli sono attivi | [Moduli](manuale-utente.md#moduli) |
| Controllare la salute del sistema | [Stato dell'applicazione](manuale-utente.md#stato-dellapplicazione) |
| Cambiare modulo principale, lingua o HTTPS | [Impostazioni](manuale-utente.md#impostazioni) |
| Lanciare un comando di manutenzione | [Prima di lanciare un comando](#prima-di-lanciare-un-comando) |
| Creare o estendere un modulo | [Per chi sviluppa](#per-chi-sviluppa) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Visitatore senza accesso | Vede solo la pagina di accesso |
| Utente dell'applicazione | Niente: qui non c'è nulla per lui |
| `xot::admin` | Entra nel pannello e consulta moduli, cache, sessioni ed extra. Non vede Log, Stato dell'applicazione, Comandi Artisan e Impostazioni |
| `super-admin` | Come sopra, più le pagine di sistema |

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Moduli | Elenco dei moduli e loro stato | [ModuleResource](../../app/Filament/Resources/ModuleResource.php) |
| Log | File di log su disco, in sola lettura. Di default solo super-admin | [LogResource](../../app/Filament/Resources/LogResource.php) |
| Cache, Blocchi della cache | Voci e blocchi della cache. Non si creano né si modificano a mano | [CacheResource](../../app/Filament/Resources/CacheResource.php) |
| Sessioni | Sessioni registrate nel database. Non si creano né si modificano a mano | [SessionResource](../../app/Filament/Resources/SessionResource.php) |
| Extra | Attributi aggiuntivi dei record: possono contenere dati personali | [ExtraResource](../../app/Filament/Resources/ExtraResource.php) |
| Stato dell'applicazione | Controlli di salute; **Aggiorna** li esegue e salva l'esito. Solo super-admin | [HealthPage](../../app/Filament/Pages/HealthPage.php) |
| Comandi Artisan | Pulsanti che eseguono comandi sul server. Solo super-admin | [ArtisanCommandsManager](../../app/Filament/Pages/ArtisanCommandsManager.php) |
| Impostazioni | Modulo principale, lingua primaria, HTTPS, notifiche del pannello. Solo super-admin | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

«Ambiente», «Metatag» e «Prova» esistono solo in ambiente locale: in produzione l'accesso è negato. Ambiente copre password e chiavi finché non premi l'occhio, ma contiene segreti: non va fotografata né condivisa a schermo.

## Prima di lanciare un comando

- I pulsanti di **Comandi Artisan** chiedono conferma, poi agiscono subito sul server.
- **Migrazione Database** modifica la struttura del database: concordala e fai prima un backup.
- I pulsanti «Cache delle View», «Cache della Configurazione», «Cache delle Route» e «Cache degli Eventi» rigenerano le cache dopo un rilascio.

## Per chi sviluppa

- Estendi le classi `XotBase…` invece di quelle di Filament o Laravel.
- Non mettere in Xot logica di un singolo dominio.
- Chi cambia una classe base verifica i moduli che la ereditano e aggiorna gli ADR.

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Un modulo non compare | Non è attivo | Controlla `laravel/modules_statuses.json` e la voce **Moduli** |
| Dopo l'accesso torni alla home del sito | L'utente non ha il ruolo di nessun modulo | Assegna il ruolo nel modulo User |
| Configurazione o pagine vecchie dopo un rilascio | Cache non aggiornata | Super-admin: rigenerala da **Comandi Artisan** |
| Ambiente o Metatag rispondono 403 | Esistono solo in locale | È il comportamento voluto |

## Limiti e stato delle prove

- Le 9 schermate del manuale completo sono del 28 dicembre 2026, prese da super-admin su un'istanza di prova con dati sintetici; date, rotte e impronte in [screenshots.json](screenshots.json). Si rifanno con `node bin/capture-manuals.cjs Xot`. I comandi Artisan non sono stati eseguiti.
- Prova per ruolo e prova di accessibilità non ancora eseguite.

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/Xot/app/Providers/Filament/XotBasePanelProvider.php`: da qui nascono indirizzo e accesso di ogni pannello (`<modulo>/admin`)
- `laravel/Modules/Xot/app/Models/Policies/XotBasePolicy.php`: regola comune per `super-admin` e `<modulo>::admin`
- `laravel/Modules/Xot/app/Models/Policies/Concerns/DeniesFrameworkRowWriting.php`: perché sessioni e cache non si scrivono a mano
- `laravel/Modules/Xot/app/Models/Policies/LogPolicy.php`: chi legge i log
- `laravel/Modules/Xot/app/Filament/Traits/SuperAdminOnlyTrait.php`: pagine riservate al super-admin
- `laravel/Modules/Xot/app/Adapters/Filament/PanelModuleAdapter.php`: nomi, icone e ordine dei moduli nel menu
- `laravel/Modules/Xot/stubs/manuals/index.md.stub`: modello di questa pagina per un modulo nuovo

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev 22509b2a0e, sha256 fonte: c473cf27b6a0a39d40640e6bf0103ad906375ec29ac0840846393dc7aa686588); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md`, `admin.md`, `superadmin.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 6d27d611d0:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
