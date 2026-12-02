---
name: laraxot-governance
description: Audit or scaffold Laraxot project, Nwidart modules, themes and LLM Wiki without overwriting existing knowledge.
---

From the Laravel directory run `php artisan xot:governance audit`. For new components run `php artisan xot:governance sync` (dry run), review, then repeat with `--apply`. Check ADR 0045 Markdown budget, local AGENTS.md and contracts. Ingest validated findings into the owning wiki; update index and append log. Do not copy entire wiki into context. Do not edit Boost-generated instructions. Run relevant project tests.
