---
title: "Scritture a runtime dei file di lingua e ordine del menu"
type: reference
module: Xot
updated: 2026-12-27
qmd: "NavigationLabelTrait getNavigationSort rand SaveTransAction lang.save_missing_translations LANG_SAVE_MISSING_TRANSLATIONS TransFuncTrait AutoLabelAction file di lingua scritti navigando"
related:
  - ./README.md
  - ../../Lang/docs/wiki/decisions-01.md
  - ../../Lang/docs/wiki/contracts-01.md
issues:
  - "https://github.com/laraxot/laravelpizza.com/issues/617"
---
# Scritture a runtime dei file di lingua e ordine del menu

## Il problema

Navigare un pannello Filament crea componenti senza traduzione; tre punti chiedevano allora di **scrivere** la chiave
mancante nel file di lingua del modulo:

- `Modules\Lang\Actions\Filament\AutoLabelAction` (etichette di campi, colonne, azioni, sezioni);
- `Modules\Xot\Filament\Traits\TransFuncTrait::persistGeneratedTransFuncLabel()` (etichette e gruppi di navigazione);
- `Modules\Xot\Filament\Traits\NavigationLabelTrait::getNavigationSort()`, che salvava un numero **casuale** da 1 a 100.

Effetti visti nell'audit del back office di LaravelPizza (laraxot/laravelpizza.com#617): file del repository modificati a
ogni visita (21 in un solo giro), etichette grezze (`cover_image`, `logo.navigation`) dalla seconda visita in poi, menu in
ordine diverso da un'installazione all'altra.

## La regola: un solo interruttore, quello di Lang

Le scritture delle chiavi mancanti passano tutte da `Modules\Lang\Actions\SaveTransAction::execute()`, che scrive solo se
`lang.save_missing_translations` è `true` (in `laravel/config/lang.php`, da `LANG_SAVE_MISSING_TRANSLATIONS`). Spento di
default in ogni ambiente, locale compreso: è la decisione del modulo Lang (ADR 0010, che supera l'ADR 0007 «solo in
locale»), in `Modules/Lang/docs/wiki/decisions-01.md`. `SaveTransAction::persist()` resta senza interruttore: lo usa il
pannello Lang quando il traduttore preme "Salva".

Xot non ha un secondo interruttore. Una prima versione del porting da LaravelPizza ne aggiungeva uno
(`ShouldWriteMissingTranslationsAction` con la chiave `xot.auto_label.write`): con la scrittura già spenta di default in
Lang era un doppione, ed è stato lasciato fuori.

## Ordine del menu

`getNavigationSort()` legge `<chiave>.navigation.sort` **senza scrivere** (`resolveTransFuncValue()`, non `transFunc()`):
un intero diverso da zero è l'ordine, altrimenti vale 100, cioè in fondo al menu e sempre nello stesso posto. Non
`null`: Filament lo tratta come -1 e la voce salirebbe in cima. Per fissare un ordine si aggiunge la chiave nel file di
lingua (`'navigation' => ['sort' => 10]`).

## Codice rimosso

`app/Actions/Filament/AutoLabelAction.php` (e i file `.to_lang`, `.to_lang1`): copia morta, marcata WIP, della action di
Lang, senza riferimenti nel codice. La sola action attiva è `Modules\Lang\Actions\Filament\AutoLabelAction`.

## Test

- `tests/Feature/Lang/AutoLabelWriteTest.php`: nessun file scritto in locale senza interruttore, ordine del menu
  deterministico, niente `rand()` nel trait.
- Modulo Lang: `tests/Feature/SaveTransActionDefaultTest.php` (default, ambienti, interruttore, `persist()`).
