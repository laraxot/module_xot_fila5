---
title: "Contratti: operazioni generali — modulo Xot"
type: contract-group
module: Xot
owner: Xot
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Xot Contratti: operazioni generali contratto invarianti"
---

# Contratti: operazioni generali

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [<operazione> — contratto comportamentale](_template.md) · `contracts/_template.md` · stato proposed
- [ExecuteArtisanCommandAction](#execute-artisan-command-action-81ede7c86a) · `contracts/execute-artisan-command-action.md`
- [SendMailByRecordAction](#send-mail-by-record-action-d7fd957488) · `contracts/send-mail-by-record-action.md`

<a id="execute-artisan-command-action-81ede7c86a"></a>

## ExecuteArtisanCommandAction

Fonte `contracts/execute-artisan-command-action.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ExecuteArtisanCommandAction"
action: "Modules\Xot\Actions\ExecuteArtisanCommandAction"
tags: [contract, action, artisan, process, security]
created: 2026-11-24
updated: 2026-11-24
~~~

</details>

Sorgente: `app/Actions/ExecuteArtisanCommandAction.php`. Chiamanti: `Xot/app/Filament/Pages/ArtisanCommandsManager.php`
(con `SuperAdminOnlyTrait` e `abort_unless(static::canAccess(), 403)` nel metodo) e
`User/app/Filament/Clusters/Passport/Pages/PassportDashboard.php`.

### Input

- `string $command`: il comando **senza** `php artisan`, comprese eventuali opzioni (`'passport:install --uuids'`).

### Output

- `array{command: string, output: list<string>, status: 'completed'|'failed', exitCode: int}`: le righe di stderr sono
  prefissate da `[ERROR] `.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-ARTISAN-EXEC-INV-1 | Esegue solo stringhe **identiche** a una voce di `$allowedCommands`; altrimenti nessun processo parte. | `XOT-ARTISAN-EXEC-INV-1` |
| XOT-ARTISAN-EXEC-INV-2 | Exit code 0 → `status = 'completed'`; diverso da 0 → `'failed'` con stderr in `output` prefissato `[ERROR]`. | `XOT-ARTISAN-EXEC-INV-2` |
| XOT-ARTISAN-EXEC-INV-3 | Il processo gira in `base_path()` con timeout di 300 secondi. | — |

### Effetti collaterali

- Avvia un processo `php artisan <command>` (`Illuminate\Support\Facades\Process`) e attende la fine, bloccando la
  richiesta. Gli effetti sono quelli del comando: l'elenco comprende `migrate` (schema del database),
  `config:cache`/`route:cache`/`view:cache`/`event:cache`, `queue:restart`, `passport:*` (chiavi e client OAuth).

### Errori

- `Webmozart\Assert\InvalidArgumentException` se `$command` è vuoto.
- `RuntimeException('Comando non consentito: <cmd>')` se non è in elenco.
- `RuntimeException("Errore durante l'esecuzione del comando …")` che avvolge qualsiasi eccezione del processo
  (timeout compreso). Un exit code diverso da 0 **non** è un'eccezione: è `status = 'failed'`.

### Non fa

- Non controlla chi chiama: l'autorizzazione (super-admin) è dei chiamanti, e va ripetuta nel metodo Livewire.
- Non accetta argomenti separati: un'opzione aggiuntiva rende il comando diverso e quindi rifiutato.
- Non trasmette l'output in tempo reale al browser né emette eventi (i dispatch `artisan-command.*` sono stati rimossi:
  vedi il commento in `tests/Unit/Actions/ExecuteArtisanCommandActionTest.php`).
- Non va estesa aggiungendo comandi distruttivi (`migrate:fresh`, `db:wipe`, `db:seed`) all'elenco.


<a id="send-mail-by-record-action-d7fd957488"></a>

## SendMailByRecordAction

Fonte `contracts/send-mail-by-record-action.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendMailByRecordAction"
action: "Modules\Xot\Actions\Mail\SendMailByRecordAction"
tags: [contract, action, mail, pdf, personal-data]
created: 2026-11-24
updated: 2026-11-24
~~~

</details>

Sorgente: `app/Actions/Mail/SendMailByRecordAction.php`. Chiamante: `app/Actions/Mail/SendMailByRecordsAction.php` (un
invio per record). Manda al record il suo PDF via SMTP e registra l'invio nei log del record.

### Input

- `Model $record`: deve avere `email` non vuota, il metodo `myLogs()` e uno tra `msg(string)` e `option(string)`.
- `string $mailClass`: deve essere una classe esistente (controllata con `Assert::classExists`).

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-MAIL-RECORD-INV-1 | Senza `email` sul record nessuna mail parte e nessun log viene scritto: l'eccezione arriva prima di PDF e SMTP. | `XOT-MAIL-RECORD-INV-1` |
| XOT-MAIL-RECORD-INV-2 | Il destinatario è sempre `$record->email`, mai un indirizzo fisso o di debug. | — |
| XOT-MAIL-RECORD-INV-3 | Oggetto e testo vengono da `msg('mail_oggetto'/'mail_testo')` se esiste, altrimenti da `option(...)`. | — |
| XOT-MAIL-RECORD-INV-4 | Il log `act = 'sendMail'` si scrive solo dopo un invio SMTP riuscito. | — |

### Effetti collaterali

- Genera il PDF del record con `Export/PdfByModelAction` (`out: 'path'`, default `filename = 'my_doc.pdf'`,
  `disk = 'cache'`): scrive **sempre lo stesso file** `my_doc.pdf` sul disco `cache`. Due invii concorrenti (es. in coda
  con più worker) possono allegare il PDF di un altro record: per gli invii in parallelo è un rischio di dati personali.
- Invia una mail con il PDF allegato via `Modules\Notify\Datas\SmtpData::make()->send(EmailData)`.
- Scrive una riga di log con `$record->myLogs()->create(['act' => 'sendMail', 'handle' => authId()])`.

### Errori

- `Webmozart\Assert\InvalidArgumentException` se `$mailClass` non esiste.
- `InvalidArgumentException` se manca `email`, `myLogs()`, `msg()`/`option()`, se l'email non è stringa, se il percorso
  del PDF non è stringa o se `myLogs()` non ha `create()`.
- Le eccezioni SMTP e di generazione del PDF risalgono: in quel caso il log non viene scritto.

### Non fa

- Non usa `$mailClass` per costruire la mail (il codice relativo è commentato): l'invio passa da `SmtpData`, la classe
  è solo controllata. Non aggiungere logica che si aspetti un `Mailable`.
- Non va in coda da sola: per l'invio asincrono il chiamante usa `->onQueue()`.
- Non cancella il PDF generato e non usa un nome di file per record.
- Non controlla consensi o preferenze di contatto del destinatario.
