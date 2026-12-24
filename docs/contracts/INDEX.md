---
title: "Indice contract — Xot"
type: index
status: active
owner: Xot
created: 2026-11-23
updated: 2026-11-26
qmd: "xot contract indice action behavioral contract FQCN docblock"
---

# Indice contract — Xot

Inventario dei contratti del pacchetto **Xot**. Un file per Action o superficie con `type: contract` e `action: "<FQCN>"`, più i contract di framework (`type: framework-contract`) per le classi base e il bootstrap. Il docblock di ogni Action contiene `@contract docs/contracts/<file>.md`; la prova minima di un'invariante è `vendor/bin/pest --group=<ID>` da `laravel/`.

**Stato (2026-12):** per rispettare il tetto di 100 file `.md` in `docs/` (issue #151), gli stub per-Action sono stati consolidati in questo indice e archiviati in [`archive/docs-legacy/contracts/`](../../archive/docs-legacy/contracts/): i collegamenti sotto puntano lì, tranne i cinque contratti locali qui presenti — `execute-artisan-command-action`, `save-array-action`, `save-json-array-action`, `save-php-array-action`, `send-mail-by-record-action` — che restano in `docs/contracts/` perché i docblock `@contract` delle Action risolvono a quel percorso e portano gli ID `<SCOPE>-INV-<N>` dimostrati dai group Pest. In `docs/contracts/` restano anche formato, template e standard.

Formati e regole: [README](README.md), [contract-authoring-standard](contract-authoring-standard.md), [regola Action Behavioral Contract](../rules/action-behavioral-contract.md), decisione [ADR 0012](../adr/0012-behavioral-contract-governance.md).

## Contract delle Action

- [_template](_template.md)
- [ExecuteArtisanCommandAction — contratto](execute-artisan-command-action.md)
- [SaveArrayAction — contratto](save-array-action.md)
- [SaveJsonArrayAction — contratto](save-json-array-action.md)
- [SavePhpArrayAction — contratto](save-php-array-action.md)
- [SendMailByRecordAction — contratto](send-mail-by-record-action.md)

## Documenti di metodo (non sono contract)

- [contract-authoring-standard](contract-authoring-standard.md) — standard di authoring.
- [behavioral-contract-template](behavioral-contract-template.md), [0000-template](0000-template.md), [_template](_template.md) — modelli; gli ID `MODULE-INV-1` e `<SCOPE>-INV-1` sono segnaposto, **non coperto** e da non citare.
- [README](README.md) — convenzioni del pacchetto.
- [index](../../archive/docs-legacy/contracts/index.md) — puntatore a questo indice.