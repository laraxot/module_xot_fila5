# Manuali Xot

Xot è la fondazione di Laraxot: classi base `XotBase*`, trait,
contratti e convenzioni che ogni modulo eredita. **Non ha un utente
finale**: chi lo usa sono sviluppatori e gestori della piattaforma.
Esistono già `docs/manuals/manuale-utente.md`, `user-manual.md` e
screenshot reali in `docs/manuals/assets/` con indice
`screenshots.json` (login, modules, logs, caches, health, sessions,
setting, artisan commands, env, extras, metatag).

## Tipi di utente che interagiscono davvero

| Tipo | Chi è | Perché |
|---|---|---|
| Utente normale | Nessuno: non interagisce | Xot non espone funzioni di dominio all'utente finale |
| Admin | Amministratore della base | Pannello Xot: moduli, cache, log, sessioni, health, setting |
| Superadmin | Sviluppatore Laraxot | Classi base, convenzioni, contratti, estensioni |

- [user.md](user.md) · [admin.md](admin.md) · [superadmin.md](superadmin.md)
