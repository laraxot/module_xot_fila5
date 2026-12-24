# Xot — manuale superadmin / sviluppatore

## Scopo
Definire il contratto comune Laraxot: ogni modulo eredita classi base,
provider e convenzioni da Xot, così i mattoncini restano coerenti.

## Accesso
Codice: `app/` con Actions, Contracts, Datas, Enums, Filament
(Actions/Blocks/Builders/Clusters/Filters/Forms/Infolists/Tables/
Widgets), Models (`XotBaseModel`, `XotBaseUuidModel`, `XotBasePivot`,
`XotBaseTreeModel`, Extra), Providers, Traits, ValueObjects.
Documentazione: `docs/00-index.md`, `docs/xotbase-extension-rules.md`,
`docs/contracts/`, `docs/wiki/`.

## Operazioni (nomi reali)
- Creare un modulo estendendo `XotBaseServiceProvider` e le classi base.
- Rispettare naming, strict typing e struttura path dei moduli
  (`docs/struttura-path-moduli.mdc`).
- Aggiornare contratti e ADR in `docs/` quando cambia una convenzione.

## Cosa non può fare
Mettere logica di dominio in Xot; rompere il contratto base senza
aggiornare tutti i moduli che lo ereditano.

## Errori frequenti
- Docs con duplicati e nomi storici (`CHANGELOG.MD`/`changelog.MD`,
  cartelle `parcheggio/`): consolidare nel second brain, nomi semantici.
- Screenshot manuali datati: indice in `docs/manuals/screenshots.json`
  da tenere allineato a ogni ricattura.

## Screenshot
Reali esistenti in `docs/manuals/assets/`. Da catturare: nessuna
schermata nuova finché il pannello non cambia.
