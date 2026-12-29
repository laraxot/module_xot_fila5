---
title: "Indice contract — Xot"
type: index
status: active
owner: Xot
created: 2026-11-23
updated: 2026-12-24
qmd: "xot contract indice action behavioral contract FQCN docblock"
---

# Indice contract — Xot

Inventario dei contratti del pacchetto **Xot**. Un file per Action o superficie con `type: contract` e `action: "<FQCN>"`, più i contract di framework (`type: framework-contract`) per le classi base e il bootstrap. Il docblock di ogni Action contiene `@contract docs/contracts/<file>.md`; la prova minima di un'invariante è `vendor/bin/pest --group=<ID>` da `laravel/`.

**Stato (2026-12):** per rispettare il tetto di 100 file `.md` in `docs/` (issue #151), gli stub per-Action sono stati consolidati in questo indice e archiviati in [`archive/docs-legacy/contracts/`](../../../archive/docs-legacy/contracts/): i collegamenti sotto puntano lì, tranne i cinque contratti locali qui presenti — `execute-artisan-command-action`, `save-array-action`, `save-json-array-action`, `save-php-array-action`, `send-mail-by-record-action` — che restano in `docs/contracts/` perché i docblock `@contract` delle Action risolvono a quel percorso e portano gli ID `<SCOPE>-INV-<N>` dimostrati dai group Pest. In `docs/contracts/` restano anche formato, template e standard.

Formati e regole: [README](README.md), [contract-authoring-standard](contract-authoring-standard.md), [regola Action Behavioral Contract](../adr/rules/action-behavioral-contract.md), decisione [ADR 0012](../adr/0012-behavioral-contract-governance.md).

## Contract delle Action

- [_template](_template.md)
- [ExecuteArtisanCommandAction — contratto](operazioni-generali.md#execute-artisan-command-action-81ede7c86a)
- [SaveArrayAction — contratto](arr.md#save-array-action-2cdd123b14)
- [SaveJsonArrayAction — contratto](arr.md#save-json-array-action-ea1c5d814b)
- [SavePhpArrayAction — contratto](arr.md#save-php-array-action-56bbcab980)
- [SendMailByRecordAction — contratto](operazioni-generali.md#send-mail-by-record-action-d7fd957488)

## Documenti di metodo (non sono contract)

- [contract-authoring-standard](contract-authoring-standard.md) — standard di authoring.
- [behavioral-contract-template](../wiki/argomenti/modelli-e-inventari.md#behavioral-contract-template-dac10d568f), [0000-template](0000-template.md), [_template](_template.md) — modelli; gli ID `MODULE-INV-1` e `<SCOPE>-INV-1` sono segnaposto, **non coperto** e da non citare.
- [README](README.md) — convenzioni del pacchetto.

## Tabella di lavoro

Tabella di lavoro dei contratti `type: contract` **locali** in `docs/contracts/`.
L'inventario completo (inclusi i contratti archiviati in
[`archive/docs-legacy/contracts/`](../../../archive/docs-legacy/contracts/)) è la prima parte
di questa pagina; formato e regole in [README.md](README.md).

| Operazione | Contratto | Classe | Invarianti (group Pest) |
|---|---|---|---|
| Eseguire un comando Artisan da una lista chiusa | [execute-artisan-command-action](operazioni-generali.md#execute-artisan-command-action-81ede7c86a) | `Modules\Xot\Actions\ExecuteArtisanCommandAction` | `XOT-ARTISAN-EXEC-INV-1`, `XOT-ARTISAN-EXEC-INV-2` (dimostrate); `XOT-ARTISAN-EXEC-INV-3` (—) |
| Salvare un array su file in formato php o json | [save-array-action](arr.md#save-array-action-2cdd123b14) | `Modules\Xot\Actions\Arr\SaveArrayAction` | `XOT-SAVE-ARRAY-INV-1`, `XOT-SAVE-ARRAY-INV-2`, `XOT-SAVE-ARRAY-INV-3` |
| Salvare un array come JSON su file | [save-json-array-action](arr.md#save-json-array-action-ea1c5d814b) | `Modules\Xot\Actions\Arr\SaveJsonArrayAction` | `XOT-SAVE-JSON-INV-1` (dimostrata); `XOT-SAVE-JSON-INV-2` (—) |
| Salvare un array come file PHP `return [...]` | [save-php-array-action](arr.md#save-php-array-action-56bbcab980) | `Modules\Xot\Actions\Arr\SavePhpArrayAction` | `XOT-SAVE-PHP-INV-1`, `XOT-SAVE-PHP-INV-2`, `XOT-SAVE-PHP-INV-3` |
| Inviare la mail di un record con PDF e log | [send-mail-by-record-action](operazioni-generali.md#send-mail-by-record-action-d7fd957488) | `Modules\Xot\Actions\Mail\SendMailByRecordAction` | `XOT-MAIL-RECORD-INV-1` (dimostrata); `XOT-MAIL-RECORD-INV-2`, `XOT-MAIL-RECORD-INV-3`, `XOT-MAIL-RECORD-INV-4` (—) |

La prova minima di un'invariante: `vendor/bin/pest --group=<ID>` da `laravel/`.
