---
created: 2026-01-20
title: "Xot module documentation index"
type: index
status: active
updated: 2026-11-19
tags: [xot, foundation, module, documentation]
qmd: "Xot foundation module documentation index"
---

# Xot — indice canonico

**Da leggere per prima: [Xot in breve](wiki/sintesi.md)**, con decisioni, regole e contratti in una pagina.

- [README](README.md) — identità e aree della documentazione;
- [contracts/xotbase-classes.md](contracts/xotbase-classes.md) — **cosa garantiscono le classi `XotBase*` a chi le
  estende**: il contratto che rende prevedibile ogni modifica a questo modulo;
- [architecture/](adr/architecture/) — architettura fondazionale;
- [bmad/](wiki/reference/raccolta-storie-e-requisiti.md) — decisioni e storie;
- [wiki/](wiki/) — regole operative;
- [standards/](wiki/reference/raccolta-funzionalita.md) — standard condivisi;
- [ADR](adr/README.md) — decisioni del modulo;
- glossario — termini del modulo e dove stanno nel codice;
- qualità del codice — gate PHPStan, Pint, Pest.

Le directory storiche restano consultabili ma non diventano automaticamente
fonte canonica.

## Story isolamento test (2026-10-13)
- [DCP-45 isolamento del DB nei test con pest-scratch-db.sh](bmad/stories/2026-10-13-dcp-45-isolamento-db-test-pest-scratch.story.md)
