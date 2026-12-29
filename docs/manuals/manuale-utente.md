---
title: "Manuale utente — Pannello Xot"
document_type: guide
status: active
module: Xot
created: 2026-11-23
updated: 2026-12-28
qmd: "manuale utente xot pannello admin"
---

# Manuale utente — Pannello Xot

Questo manuale descrive il pannello del modulo **Xot**, su `/xot/admin`. Ogni schermata è una cattura reale, con
data e rotta nella didascalia e la sua impronta in `screenshots.json`. I dati che si vedono sono inventati per la prova.

## Scopo

Xot è la base tecnica su cui poggiano gli altri moduli. Non ha funzioni per l'utente finale: il suo pannello serve a chi
gestisce l'installazione per vedere moduli attivi, log, cache, sessioni e stato dell'applicazione.

## Accesso

Pagina di accesso: `/xot/admin/login`. Campi **Email** e **Password** (il pulsante «Mostra password» la rende
leggibile), casella **Ricordami** e link **Hai smarrito la password?**.

![Pagina di accesso con i campi Email e Password, la casella Ricordami e il pulsante Accedi](assets/xot-admin-login.webp)

*Figura: pagina di accesso al pannello — schermata reale del 28 dicembre 2026 (`/xot/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Chi può entrare, secondo il codice:

- **Comandi Artisan**, **Stato dell'applicazione**, **Impostazioni** e, di default, **Log** sono del solo `super-admin`
  (`LogPolicy`);
- **Ambiente** e **Metatag** rispondono solo su un'installazione locale; in produzione danno 403;
- chi ha un solo modulo assegnato, dalla dashboard viene portato direttamente al pannello di quel modulo
  (`MainDashboard::mount()`).

Le schermate sono state prese con un utente `super-admin`; gli altri ruoli non sono stati provati.

## Dashboard

Rotta: `/xot/admin`.

![Dashboard con un riquadro per ogni modulo disponibile e una breve descrizione](assets/xot-admin-dashboard.webp)

*Figura: dashboard del pannello Xot — schermata reale del 28 dicembre 2026 (`/xot/admin`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Un riquadro per modulo: premilo per aprire il suo pannello. Il menu a sinistra ha due gruppi: **Sistema** (Comandi
Artisan, Stato dell'applicazione, Moduli, Log, Sessioni, Cache, Blocchi della cache, Extra) e **Configurazione**
(Ambiente, Metatag, Impostazioni).

## Moduli

Rotta: `/xot/admin/modules`.

![Elenco dei moduli con nome, descrizione, stato attivo e priorità](assets/xot-admin-modules.webp)

*Figura: elenco dei moduli — schermata reale del 28 dicembre 2026 (`/xot/admin/modules`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Dice quali moduli sono installati e attivi. L'occhio apre il dettaglio; «Filtra» separa attivi e disattivati.

## Log

Rotta: `/xot/admin/logs`.

![Elenco dei file di log con nome e dimensione](assets/xot-admin-logs.webp)

*Figura: elenco dei file di log — schermata reale del 28 dicembre 2026 (`/xot/admin/logs`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

I file in cui l'applicazione annota errori e avvisi. L'occhio ne mostra il contenuto, in sola lettura. Possono contenere
dati personali: non condividerli fuori dai canali riservati. Per cercare per livello o per testo è più comodo
**Log di sistema** nel [pannello Activity](../../../Activity/docs/manuals/manuale-utente.md).

## Cache

Rotta: `/xot/admin/caches`.

![Elenco delle voci di cache con chiave, scadenza e il menu Comandi in alto a destra](assets/xot-admin-caches.webp)

*Figura: elenco delle voci di cache — schermata reale del 28 dicembre 2026 (`/xot/admin/caches`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

La cache conserva risultati già calcolati per andare più veloci. In rosso le voci scadute, in verde quelle ancora valide.
Il menu **Comandi** raccoglie i comandi tecnici su rotte, icone e componenti; non sono stati eseguiti.

**Blocchi della cache** (`/xot/admin/cache-locks`) elenca i blocchi che impediscono a due processi di fare lo stesso
lavoro insieme. Eliminarne uno mentre il lavoro è in corso può farlo partire due volte.

## Sessioni

Rotta: `/xot/admin/sessions`.

![Elenco delle sessioni con identificativo utente, indirizzo IP e ultima attività](assets/xot-admin-sessions.webp)

*Figura: elenco delle sessioni — schermata reale del 28 dicembre 2026 (`/xot/admin/sessions`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Chi è collegato, da quale indirizzo e da quando non fa nulla. L'utente è indicato con il suo identificativo, non con il
nome. L'elenco si riempie solo se le sessioni sono salvate nel database. Sessioni e voci di cache
non si creano né si modificano a mano, nemmeno da super-admin (`DeniesFrameworkRowWriting`).

## Stato dell'applicazione

Rotta: `/xot/admin/health-page` (solo `super-admin`).

![Pagina Stato dell'applicazione prima del primo controllo, con il pulsante Aggiorna](assets/xot-admin-health-page.webp)

*Figura: stato dell'applicazione — schermata reale del 28 dicembre 2026 (`/xot/admin/health-page`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

I controlli girano ogni cinque minuti se lo scheduler del server è attivo; **Aggiorna** li esegue subito. La schermata è di prima del primo controllo: il
pulsante non è stato premuto per il manuale.

## Comandi Artisan

Rotta: `/xot/admin/artisan-commands-manager` (solo `super-admin`).

![Gestore comandi Artisan con i menu Cache e ottimizzazione e Manutenzione e il riquadro del risultato](assets/xot-admin-artisan-commands-manager.webp)

*Figura: gestore dei comandi Artisan — schermata reale del 28 dicembre 2026 (`/xot/admin/artisan-commands-manager`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Comandi di manutenzione, in due menu:

- **Cache e ottimizzazione**: ottimizza Filament; mette in cache viste, configurazione, rotte, eventi;
- **Manutenzione**: migrazioni del database, asset di Filament, riavvio dei worker, autoload di Composer, importazione dei
  vecchi template di email e SMS.

Ogni comando chiede conferma e scrive il risultato nel riquadro scuro. **Le migrazioni cambiano la struttura del
database**: solo con un backup recente. Nessun comando è stato eseguito per questo manuale.

## Impostazioni

Rotta: `/xot/admin/setting` (solo `super-admin`).

![Impostazioni generali: modulo principale, lingua primaria, forza https e notifiche del pannello](assets/xot-admin-setting.webp)

*Figura: impostazioni generali — schermata reale del 28 dicembre 2026 (`/xot/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

| Campo | A cosa serve |
|---|---|
| Modulo principale | Il suo pannello è quello predefinito |
| Lingua primaria | Usata quando manca la traduzione nella lingua corrente |
| Forza https | Genera gli indirizzi con https; ignorato in locale |
| Nascondi le notifiche del pannello | Acceso: nessuna campanella. Spento: la campanella legge le notifiche dal database |

Premi **Salva** per applicare.

## Pagine non illustrate

- **Ambiente** (`/xot/admin/env-page`): modifica il file `.env`. Solo super-admin e solo in locale. Password e chiavi sono
  coperte e si leggono premendo l'occhio (`EnvWidget::getFormSchema()`). Non è fotografata: contiene comunque segreti.
- **Metatag** (`/xot/admin/metatag-page`): pagina di sviluppo, solo in locale.
- **Extra** (`/xot/admin/extras`): attributi aggiuntivi dei record. Ognuno vede i propri e quelli dei colleghi dello stesso
  gestore (`ScopeRecordsToViewerAction`); possono contenere dati personali.

## Riferimenti per gli agenti AI

@see laravel/Modules/Xot/app/Filament/Pages
@see laravel/Modules/Xot/app/Filament/Resources
@see laravel/Modules/Xot/app/Filament/Widgets/EnvWidget.php
@see laravel/Modules/UI/docs/linee-guida-interfaccia.md
