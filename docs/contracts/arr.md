---
title: "Contratti: arr — modulo Xot"
type: contract-group
module: Xot
owner: Xot
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Xot Contratti: arr contratto invarianti"
---

# Contratti: arr

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [SaveArrayAction](#save-array-action-2cdd123b14) · `contracts/save-array-action.md`
- [SaveJsonArrayAction](#save-json-array-action-ea1c5d814b) · `contracts/save-json-array-action.md`
- [SavePhpArrayAction](#save-php-array-action-56bbcab980) · `contracts/save-php-array-action.md`

<a id="save-array-action-2cdd123b14"></a>

## SaveArrayAction

Fonte `contracts/save-array-action.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SaveArrayAction"
action: "Modules\Xot\Actions\Arr\SaveArrayAction"
tags: [contract, action, file, array, config, translations]
created: 2026-11-24
updated: 2026-11-24
~~~

</details>

Sorgente: `app/Actions/Arr/SaveArrayAction.php`. Unico punto con cui i moduli scrivono un array su file: file di
traduzione (`Lang/app/Actions/SaveTransAction.php`, `PublishTranslationAction.php`), config dei tenant
(`Tenant/app/Actions/Config/SaveTenantConfigAction.php`), righe JSON dei model "su file"
(`Tenant/app/Actions/Json/{Create,Update,Delete}JsonFileByRecordAction.php`), config di modulo
(`Xot/app/Filament/Resources/ModuleResource/Pages/EditModule.php`).

### Input

- `array<int|string, mixed> $data`: l'array completo da scrivere (non un delta).
- `string $filename`: percorso assoluto del file.
- `string $format`: `'php'` (default) o `'json'`.

### Output

- `bool`: `true` se il file è stato scritto (in pratica sempre: un errore di scrittura è un'eccezione).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-SAVE-ARRAY-INV-1 | Senza `$format` scrive PHP (`<?php … return [...]`) rileggibile con `require` allo stesso array. | `XOT-SAVE-ARRAY-INV-1` |
| XOT-SAVE-ARRAY-INV-2 | Con `'json'` scrive JSON che `json_decode(…, true)` riporta allo stesso array. | `XOT-SAVE-ARRAY-INV-2` |
| XOT-SAVE-ARRAY-INV-3 | Un formato diverso da `php`/`json` è un'eccezione, mai un file scritto in un formato a caso. | `XOT-SAVE-ARRAY-INV-3` |

### Effetti collaterali

- Delega a [SavePhpArrayAction](#save-php-array-action-56bbcab980) o [SaveJsonArrayAction](#save-json-array-action-ea1c5d814b): **sovrascrive**
  il file intero.

### Errori

- `InvalidArgumentException('Formato non supportato: <format>')` per un formato sconosciuto.
- Le eccezioni delle Action delegate (`Safe\Exceptions\FilesystemException`, `JsonException`).

### Non fa

- Non unisce con il contenuto esistente: chi vuole aggiornare una chiave legge, modifica e passa l'array completo.
- Non fa backup, non scrive in modo atomico, non prende lock: due scritture concorrenti sullo stesso file, vince l'ultima.
- Non valida il percorso: chi chiama decide dove si scrive (mai un percorso preso da input utente senza controllo).
- Non invalida cache di config o traduzioni (`config:cache`, cache delle traduzioni): lo fa il chiamante se serve.

<a id="save-json-array-action-ea1c5d814b"></a>

## SaveJsonArrayAction

Fonte `contracts/save-json-array-action.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SaveJsonArrayAction"
action: "Modules\Xot\Actions\Arr\SaveJsonArrayAction"
tags: [contract, action, file, array, json]
created: 2026-11-24
updated: 2026-11-24
~~~

</details>

Sorgente: `app/Actions/Arr/SaveJsonArrayAction.php`. Si chiama di solito tramite [SaveArrayAction](#save-array-action-2cdd123b14)
con `'json'`; la usano i model che tengono le righe su file JSON del tenant (`Tenant/app/Actions/Json/*`).

### Input

- `array<int|string, mixed> $data`.
- `string $filename`: percorso assoluto.

### Output

- `bool`: `true` a scrittura riuscita.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-SAVE-JSON-INV-1 | Il file decodificato (`json_decode(…, true)`) ritorna esattamente `$data`, anche quando è `[]`. | `XOT-SAVE-JSON-INV-1` |
| XOT-SAVE-JSON-INV-2 | La cartella del file viene creata se manca (installazione nuova di un tenant). | — |

### Effetti collaterali

- `File::ensureDirectoryExists(dirname($filename))`: può creare cartelle.
- `Safe\file_put_contents` con `JSON_PRETTY_PRINT`: sovrascrive il file intero.

### Errori

- `Safe\Exceptions\JsonException` se `$data` non è codificabile (UTF-8 non valido, risorse).
- `Safe\Exceptions\FilesystemException` se il file non è scrivibile.

### Non fa

- Non usa `JSON_UNESCAPED_UNICODE` né `JSON_UNESCAPED_SLASHES`: accenti e `/` escono come `è` e `\/`.
- Non distingue lista da oggetto per un array vuoto: `[]` si scrive come `[]`, mai `{}`.
- Non scrive in modo atomico né prende lock.

<a id="save-php-array-action-56bbcab980"></a>

## SavePhpArrayAction

Fonte `contracts/save-php-array-action.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SavePhpArrayAction"
action: "Modules\Xot\Actions\Arr\SavePhpArrayAction"
tags: [contract, action, file, array, php, code-style]
created: 2026-11-24
updated: 2026-11-24
~~~

</details>

Sorgente: `app/Actions/Arr/SavePhpArrayAction.php`. Si chiama di solito tramite [SaveArrayAction](#save-array-action-2cdd123b14).
Il docblock spiega perché non usa `var_export`/VarExporter sull'array intero: i file scritti (traduzioni, config) sono
poi letti e modificati da persone e devono rispettare lo stile del repository.

### Input

- `array<int|string, mixed> $data`.
- `string $filename`: percorso assoluto; la cartella deve esistere.

### Output

- `bool`: `true` a scrittura riuscita.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-SAVE-PHP-INV-1 | Il file rilletto con `require` ritorna esattamente `$data`. | `XOT-SAVE-PHP-INV-1` |
| XOT-SAVE-PHP-INV-2 | Il file inizia con `<?php` e `declare(strict_types=1);`. | `XOT-SAVE-PHP-INV-2` |
| XOT-SAVE-PHP-INV-3 | Una chiave per riga a ogni livello: un array annidato non è mai scritto inline. | `XOT-SAVE-PHP-INV-3` |

### Effetti collaterali

- `Safe\file_put_contents($filename, …)`: sovrascrive il file intero.

### Errori

- `Safe\Exceptions\FilesystemException` se la cartella non esiste o il file non è scrivibile.

### Non fa

- Non crea la cartella (a differenza di `SaveJsonArrayAction`).
- Non esporta oggetti in modo rileggibile: un valore oggetto passa per `var_export` e produce `\Class::__set_state(...)`;
  passare solo scalari e array.
- Non conserva commenti o formattazione del file precedente.
- Non invalida l'opcache del file scritto.
