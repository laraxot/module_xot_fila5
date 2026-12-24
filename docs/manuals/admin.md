# Xot — manuale admin

## Scopo
Tenere in salute la base: moduli attivi, cache, log, sessioni,
impostazioni.

## Accesso
Pannello Xot (`/xot/admin/...` secondo `docs/manuals/screenshots.json`).

## Operazioni (nomi reali)
- Moduli: `modules` — quali moduli sono attivi nella base.
- Cache e lock: `caches`, `cache-locks`; log: `logs`; sessioni:
  `sessions`; salute: `health`; impostazioni: `setting`; comandi
  artisan da pannello: `artisan-commands-manager`; ambiente: `env`;
  metatag ed extra.

## Cosa non può fare
Modificare classi base e convenzioni (superadmin/sviluppatore);
gestire dati di dominio dei singoli moduli.

## Errori frequenti
- Modulo non attivo dopo l'aggiunta di un submodule: controllare
  `modules` e `modules_statuses.json` della base.
- Cache stale dopo deploy: svuotare da `caches`, non a mano sul server.

## Screenshot
Reali già in repo (`docs/manuals/assets/`): `modules.webp`,
`logs.webp`, `caches.webp`, `health-page.webp`, `sessions.webp`,
`setting.webp`, `xot-admin-*.png`. Da ricatturare solo se l'interfaccia
cambia, aggiornando `screenshots.json`.
