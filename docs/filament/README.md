---
title: "Filament nei moduli Laraxot: etichette e titoli dai file lingua"
type: reference
status: active
updated: 2026-12-26
tags: [filament, lang, translations, resource, relation-manager, auto-label]
related:
  - Modules/Lang/app/Actions/Filament/AutoLabelAction.php
  - Modules/Lang/app/Providers/LangServiceProvider.php
  - https://github.com/laraxot/base_fixcity_fila5/issues/783
---

# Etichette e titoli di Filament dai file lingua

Nel PHP di Filament non si scrive `->label('...')`: le etichette arrivano dai file lingua del modulo, attraverso
`LangServiceProvider` (che registra `configureUsing` su campi, colonne, filtri, entry, sezioni, tab, step e azioni) e
`AutoLabelAction`.

## Quale file e quale chiave

La chiave parte dalla classe che crea il componente (`GetTransKeyAction`):

| Classe che crea il componente | File lingua |
|---|---|
| `TicketResource` | `fixcity::ticket` |
| `TicketResource\Tables\TicketsTable` | `fixcity::tickets` |
| `TicketResource\Schemas\TicketInfolist` | `fixcity::ticket_infolist` |
| `TicketResource\Schemas\TicketForm` | `fixcity::ticket_form` |

| Componente | Chiave nel file |
|---|---|
| Campo, colonna, filtro, entry | `fields.<nome>.label` (anche `placeholder`, `helper_text`, `description`) |
| Campo di una relazione (`owner.name`) | `fields.owner.name.label` (array annidato) |
| Sezione | `sections.<titolo>.heading` |
| Tab | `tabs.<nome>.label` |
| Step | `steps.<nome>.label` |
| Azione | `actions.<nome>.label` |

## Ripiego sul file della Resource

Tabella, form e infolist di una Resource hanno ognuno un file suo, ma le traduzioni stanno di solito in quello della
Resource. `AutoLabelAction` cerca prima nel file della classe; se la chiave manca, **o ha come valore il nome stesso del
campo**, cerca la stessa chiave nel file della Resource proprietaria (`TicketResource\...` → `fixcity::ticket`).

Perche' «o ha come valore il nome»: quando una traduzione manca, in locale `AutoLabelAction` la salva con il nome del
campo come valore (`'status' => ['label' => 'status']`). Quei segnaposto sembravano traduzioni e il pannello mostrava i
nomi tecnici: il 26/12/2026 erano 253 nel solo Fixcity in italiano. Un segnaposto ora conta come mancante.

Regola pratica: le traduzioni dei campi di una Resource si scrivono **una volta**, nel file della Resource.

## Titoli della Resource e delle relazioni

| Cosa | Chiave | Senza chiave |
|---|---|---|
| Nome del modello nei titoli («Visualizza segnalazione») | `<risorsa>.model.label` (`XotBaseResource::getModelLabel()`) | nome della classe (Filament) |
| Titolo di un relation manager | `<risorsa>.relations.<relazione>.title` (`XotBaseRelationManager::getTitle()`) | nome della relazione in inglese (Filament) |
| Voce di menu | `<risorsa>.navigation.label` | — |

## Asterischi

Non si scrive l'asterisco nel testo dell'etichetta («Titolo*»): Filament lo aggiunge ai campi `->required()`, e il
select nativo di Design Comuni (`fixcity::filament.forms.components.dc-select`) lo aggiunge da se'. Nel testo compariva
anche dove nulla e' obbligatorio (riepilogo, infolist).

## Un solo «Nuovo» per elenco

`XotBaseListRecords::getHeaderActions()` mette «Nuovo» in testata alla pagina; `HasXotTable::getTableHeaderActions()`
lo aggiungeva anche sopra la tabella, e ogni elenco aveva due pulsanti identici. Ora la tabella lo aggiunge solo se la
pagina non lo ha gia' (`pageHeaderHasCreateAction()`); i relation manager e le tabelle fuori da una pagina di elenco lo
tengono.

`relations.<relazione>.model_label` e `plural_model_label` danno il nome del record al relation manager (stato vuoto
«Crea un commento per iniziare», pulsante «Nuovo commento»): `XotBaseRelationManager::table()` li imposta con
`$table->modelLabel()`, perche' `getModelLabel()` statico del RelationManager e' deprecato in Filament 5.
