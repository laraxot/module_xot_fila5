---
document_type: story
updated: 2026-12-16
title: "Log: una pagina canonica (Activity), la risorsa Xot in sola lettura senza il filtro che dava errore"
status: review
date: 2026-12-15
module: Xot
related:
  - ../../adr/0073-una-pagina-canonica-per-i-log-la-risorsa-xot-resta-in-sola-lettura.md
  - ../../../app/Filament/Resources/LogResource/Tables/LogsTable.php
issues: [49]
qmd: "bmad story MADR log viewer LogResource Xot Activity sola lettura filtro level_name DeleteAction Sushi issue 49"
---

# Log: una pagina canonica, la risorsa Xot in sola lettura

Issue: [laraxot/module_quaeris_fila5#49](https://github.com/laraxot/module_quaeris_fila5/issues/49). Fase BMAD: Implementation, giro 4 corsia D.
Delta sopra `a2b4114a4d` (pagina `LogViewer` in Activity e download Folio, gia' su `dev`).

## Context and Problem Statement

Le pagine per leggere i log sono due: `Activity\LogViewer` (completa) e `Xot\LogResource` (primo livello, nome piu' ovvio). La domanda 1 della
issue, «spostare o duplicare?», era senza risposta. Letto il codice: il filtro `level_name` di `LogsTable` punta a una colonna che il modello
Sushi `Log` non ha (solo `id`, `name`, `size`), e le azioni di cancellazione non cancellano nessun file.

## Decision Drivers

- Una sola pagina per cosa; nessun pulsante che inganna; superficie condivisa di Xot non cancellabile; nessun browser disponibile.

## Considered Options

- Cancellare `LogResource`; lasciarla com'e'; tenerla in sola lettura e dichiarare Activity come pagina canonica.

## Decision Outcome

Chosen option: «tenerla in sola lettura e dichiarare Activity canonica» (ADR Xot 0073), because toglie i due difetti certi senza rimuovere
niente agli host senza Activity. `LogsTable` perde `DeleteAction`, `DeleteBulkAction` e il filtro; restano colonne, ricerca e `ViewAction`.
Decisa anche la visibilita': solo il super-admin (`log.viewAny` non e' seminato ne' nella matrice dei ruoli).

### Consequences

- Good, because `/xot/admin/logs` non puo' piu' dare errore SQL dal filtro ne' far credere di cancellare un file.
- Bad, because la voce di menu duplicata resta: nasconderla richiede un browser per verificare il nome di rotta di Activity.
- Neutral, because i dati personali nei log non sono oscurati: la protezione e' l'accesso solo al super-admin.

### Confirmation

Eseguiti: `php -l`, Pint, PHPStan livello 10 su `LogsTable.php` (verdi); `rg` su `DeleteAction|DeleteBulkAction` in `LogResource`: 0
occorrenze (3 su `origin/dev` con `level_name`). Non eseguiti: Pest, la pagina in un browser, i log reali di produzione, la voce di menu
nascosta, la domanda sulle chiavi `messages` (regole 003 e 008 in contraddizione, e' del proprietario delle regole), gli asset Vite di Activity.
