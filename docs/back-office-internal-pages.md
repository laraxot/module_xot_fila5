---
title: "Pagine interne dei pannelli: etichette, pagine per convenzione, modifica e scheda"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pagine interne dei pannelli

Correzioni generali nate dall'audit delle pagine interne dei pannelli tecnici di LaravelPizza (story 7-14). Azioni di
riga, filtri in tendina, un solo "Nuovo" e date del tenant erano già in questo modulo (vedi
`wiki/filament-table-vocabulary.md`, `HasXotTable`, `XotServiceProvider::registerTimezone()`); qui il resto.

## Etichette della risorsa (`XotBaseResource`)

Chiavi facoltative nel file di lingua della risorsa (es. `notify::contact`):

```php
'model' => [
    'label' => 'contatto',        // getModelLabel(): «Modifica contatto», conferme di eliminazione
    'plural' => 'Contatti',       // getPluralModelLabel(): titolo dell'elenco e briciole (prima: la voce di menu)
    'create' => 'Nuovo contatto', // createActionLabel(): pulsante "Nuovo" e titolo della pagina di creazione
],
```

- `model.label` con il valore di comodo «<risorsa>.model» (scritto dal vecchio salvataggio automatico) non vale.
- `createActionLabel()` prova `model.create` e poi `actions.create.label`, e scarta i valori grezzi (`create`, `Crea`,
  `New`, `Nuovo`). `XotBaseCreateRecord::getTitle()` usa la stessa etichetta: Filament direbbe «Nuovo Pagina».

## Pagine

- `XotBaseResource::getPages()`: `Create…` ed `Edit…` per convenzione si registrano solo se la classe esiste. Una risorsa
  in sola lettura (registri) toglie quelle classi; aggiunga `canEdit(): false`, altrimenti la modifica si apre in finestra.
- `XotBaseEditRecord`: "Visualizza" se c'è la scheda, "Elimina" nel menu "⋮" (prima pulsante rosso in cima).
- `XotBaseViewRecord`: "Indietro" (grigio) e "Modifica" se la risorsa ha la pagina di modifica.

## Enum

`EnumTrait::getIcon()` restituisce `null` se l'icona non è tradotta: il segnaposto `fix:<chiave>` veniva cercato come
SVG e mandava in 500 la pagina con il badge.
