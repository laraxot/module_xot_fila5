---
title: "Le story BMAD usano nomi numerati (NNN-slug.story.md)"
type: decision
status: accepted
created: 2026-11-25
updated: 2026-12-01
module: Xot
decision-makers: [Xot]
qmd: "ADR 0040 BMAD story basename NNN-slug.story.md per-module sequence template exception supersedes 0039 filename"
related:
  - ./0039-bmad-stories-use-madr.md
  - ../bmad/stories/0000-template.story.md
  - ../bmad/stories/0044-bmad-stories-numbered-filenames.story.md
  - ./0000-template.md
  - ../../../../../bashscripts/ai/wiki/memories/bmad-stories-madr-format.md
  - ../../../../../bashscripts/ai/wiki/memories/adr-numbered-madr-template.md
---

# Le story BMAD usano nomi numerati (NNN-slug.story.md)

> Regola valida per tutti i tenant che usano Xot: la sequenza numerica è per cartella di modulo o tema, non globale.

## Contesto

L'ADR [0039](0039-bmad-stories-use-madr.md) ha fissato il **corpo** delle story BMAD su MADR, ma ha lasciato i basename come kebab libero `slug.story.md`. Gli ID delle story mescolavano prefissi di epic (`5.255-…`), date e slug non ordinabili, quindi gli agenti non potevano citarle né ordinarle come citano gli ADR `NNNN`. Come rendiamo il basename di una story scorrevole e citabile quanto un ADR, senza inventare un secondo albero di documenti?

## Driver della decisione

- Stesso spirito dell'ADR dell'harness: un prefisso numerico stabile precede il titolo.
- ID numerico stabile per la sequenza del modulo (o tema) proprietario, non un contatore globale del monorepo.
- Restano le regole sul corpo MADR di 0039; cambia solo la **clausola sul nome file** di 0039.
- Il debito legacy si migra al tocco o con un passaggio di rinomina, non con una riscrittura silenziosa della storia nel mezzo di una modifica.
- L'eccezione del template deve restare individuabile come `0000-template.story.md`.

## Alternative considerate

- Mantenere il solo kebab `slug.story.md` (regola sul nome di 0039).
- Numeri di story globali su tutto il monorepo.
- Riusare i prefissi epic/punto (`5.255-…`) come unico schema.
- **Richiedere `/^\d{3}-[a-z0-9]+(?:-[a-z0-9]+)*\.story\.md$/` per le nuove story, con eccezione `0000-template.story.md` e compatibilità per le legacy a quattro cifre** (scelta).

## Decisione

Scelta: **ogni nuova story BMAD DEVE essere `NNN-titolo-con-trattini.story.md` e rispettare `/^\d{3}-[a-z0-9]+(?:-[a-z0-9]+)*\.story\.md$/`**, perché dà un ID citabile stabile e limita la sequenza alla cartella del modulo o tema proprietario. Le story già migrate a quattro cifre restano valide come legacy.

Regole:

1. Le story **nuove** sotto `Modules/*/docs/bmad/stories/`, `Modules/*/docs/stories/`, gli equivalenti dei temi e, facoltativamente, `docs/stories/` / `docs/bmad/` di root: il prossimo `NNN` libero **in quella** cartella (3 cifre con zeri), poi slug kebab, suffisso `.story.md`.
2. Regex canonica sul basename intero: `^\d{3}-[a-z0-9]+(?:-[a-z0-9]+)*\.story\.md$`; il controllo accetta anche `^\d{4}-...` per le legacy già presenti.
3. **Eccezione:** `0000-template.story.md` (e le copie di modulo con quel solo nome). Nessun altro `0000-*.story.md` per i lavori.
4. **Legacy:** le story già rinominate a quattro cifre restano valide; il lavoro nuovo non inventa mai `slug.story.md` solo kebab.
5. Il corpo resta MADR come in [0039](0039-bmad-stories-use-madr.md) e in [0000-template.story.md](../bmad/stories/0000-template.story.md).
6. Questo ADR **supera la clausola sul nome file** di 0039 (kebab-only / senza `NNNN`). 0039 resta accettato per l'ordine delle sezioni MADR.

## Conseguenze

- Buono: ogni story nuova ha un prefisso numerico breve e citabile (`Modulo/NNN-slug`).
- Buono: le sequenze per modulo evitano conflitti di numero fra moduli.
- Cattivo: gli agenti devono cercare il prossimo `NNN` libero nella cartella proprietaria prima di creare una story, e due agenti in parallelo possono scegliere lo stesso numero.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php`: il test «ogni BMAD story ha basename NNNN-slug.story.md» (riga 149, regex a riga 150) controlla ogni `*.story.md` di `Modules/*/docs/bmad/stories`, `Modules/*/docs/stories`, gli stessi percorsi nei temi e `docs/stories` / `docs/bmad` di root; unica eccezione `0000-template.story.md`.
- Il test non controlla l'unicità del numero dentro la cartella: nessuna conferma automatica oggi; proposta: un test che segnali due story con lo stesso `NNNN` nella stessa cartella.
- In review: respingere una story nuova con un nome kebab libero.

## Aggiornamento 2026-12-01

Tre story sono nate nel posto sbagliato il 2026-12-01 (`docs/stories/` e senza numero), da due agenti che hanno seguito `.claude/CLAUDE.md` e `bashscripts/docs/governance/modular-bmad-story-policy.md`: entrambi ancora fermi al 2026-10-08, cioe' prima di questo ADR. La regola e' questa e non cambia; si precisano due punti che l'ADR lasciava aperti.

1. **Dove.** Una story **nuova** sta in `Modules/<Modulo>/docs/bmad/stories/` (o `Themes/<Tema>/docs/bmad/stories/`). `docs/stories/` resta ammessa dal gate per il debito storico, ma non e' la destinazione di un lavoro nuovo. (Decisione dell'utente; la regola 1 sopra elencava entrambe le cartelle.)
2. **Quante cifre.** Quattro: `0001-`, non `001-`. La regex del gate e' `^\d{4}-...`: un nome a tre cifre fallisce `BmadStoriesAreMadrFormatTest`. Il numero e' quello libero **nella cartella del modulo** (in `User` il prossimo era `0174`, perche' `docs/stories` arriva a `0173`; in `Quaeris`, senza story numerate, si parte da `0001`).
3. **Intestazioni.** `### Consequences` e `### Confirmation` hanno **tre** `#` (sono sotto `## Decision Outcome`); con due `#` il gate segnala la sezione mancante.

Sistemato lo stesso giorno: `.claude/CLAUDE.md` (punto 2 della checklist BMAD) e la nota in testa a «Dove vive una story» nella policy di governance rimandano qui.
