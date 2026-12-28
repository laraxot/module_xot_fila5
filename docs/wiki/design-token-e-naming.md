# Design token e naming — Xot (delta Lane C wave9)

- Panel Filament 5.12.7: viteTheme Tailwind v4 con token semantici condivisi
  col tema front (surface, ink, accent, success, warning, danger, focus,
  border, demo), font locale, darkMode/defaultThemeMode espliciti.
- Senza viteTheme le utility Tailwind nelle Blade widget non compilano:
  inline style è sintomo/debito, non standard.
- Enum di dominio: `enum XEnum: string implements HasColor, HasIcon, HasLabel
  { use EnumTrait; }`, lang `<snake_x_enum>.php` values.<case>.{label,color,
  icon,description} it/en/de. Legacy senza suffisso: census + guard, rinomina
  solo con caller censiti e alias deprecato.
- Docblock lunghi → docs/wiki/<nome-semantico>.md, residuo scopo+tipi+@see.
  Pagine da creare/consolidare: xot-resource-resolution,
  xot-widget-view-convention, panels-per-tenant (da docs/ a docs/wiki/).
- Global search: scope/policy per Resource prima di accenderla ovunque.
