# Laraxot governance v1

Canonical manifest: `manifest.json`. From the project root use `php laravel/Modules/Xot/resources/governance/audit.php .` or `scaffold.php .` (dry run), then `scaffold.php . --apply`. Standalone packages use `--component`. Artisan from laravel: `php artisan xot:governance audit`, `sync`, `sync --apply`. Audit is read-only; scaffold only creates missing files and never edits generated Boost files. ADR 0045 and its existing ratchet remain authoritative. Existing instructions, wiki content and indexes require human/agent review and consolidation; empty folders are scaffolding, not evidence of knowledge.

## Boost
Copy `boost/laraxot.md` into `laravel/.ai/guidelines/laraxot.md` and the skill directory into `laravel/.ai/skills/` only if absent. Review existing customizations before merging. Run `php artisan boost:update` from laravel.

## New components
After `module:make` or the Laraxot theme generator, run governance sync and audit. Automatic generator hooks are not yet wired. CI must use audit and existing Pest gates.
