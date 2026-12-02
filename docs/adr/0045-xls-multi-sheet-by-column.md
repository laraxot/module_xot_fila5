---
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
module: Xot
title: "Export XLS multi-sheet — split per colonna (type scheda) riusabile"
type: decision
qmd: "ADR Xot 0045 ExportXlsSheetsByCollection sheetsByColumn WithMultipleSheets type scheda"
related:
  - ./0044-getxlsfields-mixed-contract.md
  - ./0043-design-for-reuse-owner-actions.md
  - ../../../Rating/docs/adr/0004-xls-one-sheet-per-worker-type.md
  - ../../../Rating/docs/bmad/stories/0105-xls-one-sheet-per-worker-type.story.md
  - ../../../../../docs/wiki/memories/xls-one-sheet-per-worker-type.md
---

# Export XLS: un foglio per valore di colonna (schede STI)

## Context

Le label/criteri rating dipendono da **anno × type**. Qualsiasi modulo scheda
(IR, Performance, Progressioni, …) che esporta una lista mista ha lo stesso
problema: un foglio unico sparge cataloghi diversi. Owner del canale export = Xot.

## Decision

- `ExportXlsSheetsByCollection` + `SheetsExport` + `TitledCollectionExport`
  (Maatwebsite `WithMultipleSheets`).
- `sheetsByColumn($rows, 'type', $fieldsFor)`: se ≥2 valori non vuoti → un
  foglio per valore; altrimenti `[]` e il chiamante resta su foglio unico.
- `ExportXlsAction` chiama `sheetsByColumn` su ogni lista; Resource thin:
  resta `getXlsFields($filters)` con `type.type` per foglio.
- Gap: canale nativo `export_xlsx` (`XotBaseExporter`) non ancora multi-sheet.

## Consequences

- Un fix in Xot serve tutti i moduli scheda (design-for-reuse).
- Liste tipizzate / un solo type: zero overhead (foglio unico).
