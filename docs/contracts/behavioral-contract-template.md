---
title: "Template per Behavioral Contract"
<<<<<<< .merge_file_AR6f8C
type: contract-template
owner: Xot
status: active
updated: 2026-11-23
---

# `<scope>` — `<operazione>`

<!-- Copiare questo file per un contratto reale e rinominare in kebab-case.
     Non usare type: contract in questo template: il test documentale lo ignora. -->

```yaml
type: contract-template
action: Modules\\<Module>\\Actions\\<Action>
```

Nel docblock dell'Action aggiungere il riferimento machine-readable:

```text
@see docs/contracts/<contract-file>.md
@contract docs/contracts/<contract-file>.md
```

Ogni riga della tabella `Invarianti` deve avere un ID stabile nel formato
`<SCOPE>-INV-<N>`. Il test Pest associato usa lo stesso valore:
`->group('<SCOPE>-INV-<N>')`.

## Input

- `<parametro>` — tipo, origine e validazione.

## Output

- Valore restituito o stato osservabile dopo l'operazione.

## Invarianti

| ID | Regola verificabile | Group Pest |
| --- | --- | --- |
| `<SCOPE>-INV-1` | `<invariante osservabile>` | `<SCOPE>-INV-1` |

## Effetti collaterali

Descrivere cosa cambia e in quale ordine: transazione, commit, eventi, notifiche,
queue, storage e servizi esterni. Indicare cosa non deve accadere se fallisce.

## Errori

- `<condizione>` — eccezione, risposta o errore osservabile.

## Non fa

- Elencare responsabilità escluse e il documento/codice che le possiede.

## Verifica

```bash
cd laravel
vendor/bin/pest --group=<SCOPE>-INV-1
```

Il contratto va registrato in `docs/contracts/INDEX.md` e aggiornato insieme al
test quando cambia il comportamento.
=======
type: template
module: Xot
status: active
created: 2026-11-26
updated: 2026-11-26
---

```yaml
title: "Contratto — <operazione>"
type: <contract-type>
module: <Module>
action: "<FQCN>"
status: accepted
created: YYYY-MM-DD
updated: YYYY-MM-DD
```

# Contratto — <operazione>

## Input

- <dato, tipo e vincolo>

## Output

- <valore restituito e forma osservabile>

## Invarianti

| ID | Promessa | Prova |
|---|---|---|
| `<OWNER>-<OPERATION>-INV-1` | <comportamento che deve restare vero> | `vendor/bin/pest <path> --group=<ID>` |

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- <errore e comportamento osservabile>

## Non fa

- <responsabilità esplicitamente fuori dal contratto>
>>>>>>> .merge_file_XDF8I3
