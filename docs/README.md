---
title: "Xot — documentazione"
qmd: "xot readme indice documentazione XotBase asset symlink bmad wiki"
type: index
status: active
module: Xot
created: 2026-10-08
updated: 2026-12-22
tags: [documentation, index, xot]
issues:
  - "https://github.com/laraxot/base_quaeris_fila5/issues/174"
discussions:
  - "https://github.com/laraxot/base_quaeris_fila5/discussions/175"
---

# Xot — documentazione

Xot è il modulo fondazionale Laraxot: tutti gli altri moduli estendono le sue classi
`XotBase*` (resource, pagine, tabelle, policy, service provider), leggono la
configurazione da `XotData` e risolvono gli asset con `AssetAction`. È la sede
canonica delle decisioni architetturali, delle regole e delle storie BMAD del
modulo, e l'**indice canonico** della cartella `docs/` (`00-index.md` rimanda qui).

## Da dove partire

- [Contratto delle classi XotBase](contracts/xotbase-classes.md) — cosa Xot garantisce a chi lo estende.
- [Glossario](wiki/argomenti/altri-argomenti-1.md#glossary-d3ab3df725) — termini del modulo e dove stanno nel codice.
- [Architettura](adr/architecture/) — XotBase, struttura dei moduli, regole Laraxot.
- [Standard](wiki/reference/raccolta-funzionalita.md) — naming, namespace, coding standard.
- [Indice](00-index.md) — mappa di questa cartella.
- [Harness per agenti](wiki/argomenti/documentazione-e-agenti.md#agent-harness-guide-4d271193dc) — perché ogni modulo e tema ha `docs/adr/` e `docs/contracts/`, guard, lezioni.
- [ADR di Xot](adr/README.md) · [Contratti di Xot](contracts/README.md) · [Regola ADR e contratti](adr/rules/action-behavioral-contract.md).

## Asset, symlink e temi

- [Asset pubblici via symlink](wiki/argomenti/documentazione-e-agenti.md#public-html-symlink-assets-0489736303) — `public_html/assets/<modulo>`
  e `public_html/themes/<Tema>` sono symlink relativi; `AssetAction` restituisce solo l'URL, non copia.
- [Workflow asset dei temi](theme-assets-workflow.md) — `npm run build` scrive direttamente nella
  `public/` del tema; non esiste più `npm run copy`.
- [Comandi `xot:module-link` / `xot:theme-link`](wiki/reference/raccolta-funzionalita.md#xot-asset-links-5aa6fc089a) — creano o
  riparano i symlink.
- [Regola symlink dei temi](wiki/rules/theme-public-symlink.md).

## Filament

- [XotBasePage, form e vista generica](wiki/argomenti/altri-argomenti-1.md#xotbasepage-form-and-generic-view-453d4154a1).

## Qualità, test, PHPStan

- [PHPStan](../../../../docs/wiki/concepts/phpstan-toolchain-integrity.md) — perimetro dei controlli e [checkpoint condiviso](../../../../docs/progetto/stories/phpstan-toolchain-verification.story.md).
- [Esecuzione dei test](../../../../docs/agenti-e-operazioni/rules/eseguire-i-test-rule.md) — verificare prima che tutte le connessioni usino database `*_test` isolati con dati sintetici.
- [Analisi qualità](qualita/quality-analysis/).
- [Standard di qualità del codice](wiki/reference/raccolta-verifiche.md#code-quality-ff51408f0b).
- [Migrazioni e protezione dei dati nei test](adr/0013-dati-sacri-migrazioni-e-test.md).

## BMAD, ECC e storie

- [Indice BMAD](wiki/argomenti/documentazione-e-agenti.md#index-b02010ba68) — audit, piano di miglioramento, epiche, storie in `stories/` (ADR 0059).
- [Indice ECC](bmad/ecc/00-index.md) — gate di verifica.
- [Storie operative](stories/) — tra cui [audit qualità](wiki/argomenti/storie-aperte-0042-0275.md#0182-audit-qualita-1b7634b1ac).
- [Decision log](wiki/reference/raccolta-strumenti.md#decision-log-bb8b5a454e).

## Wiki (second brain)

- [Istruzioni per la wiki](wiki/AGENTS.md) e [concetti](wiki/reference/raccolta-strumenti.md).

## Fuori dal modulo

- [Indice generale del progetto](../../../../docs/index.md)

Le directory storiche o duplicate (`consolidated/`, `raw/parcheggio/`, `-integration/`, …) vengono
classificate progressivamente; non sono fonte canonica e non vengono cancellate automaticamente.
