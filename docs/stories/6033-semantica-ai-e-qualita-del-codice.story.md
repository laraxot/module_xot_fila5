---
created: 2026-12-22
document_type: story
updated: 2026-12-22
title: "Semantica AI e qualita' del codice: densita' semantica nel Second Brain e enforcement meccanico dei nomi e dei tipi"
type: story
status: review
date: 2026-12-22
module: Xot
related:
  - ../../../../bashscripts/ai/wiki/concepts/ai-semantic-code-quality.md
  - ../adr/0015-mixed-solo-come-ultima-spiaggia.md
  - ../adr/0017-actions-over-services.md
  - ../adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md
  - ../wiki/argomenti/storie-aperte-3.md
qmd: "bmad story 6033 semantica ai qualita codice densita semantica recoverability guidance enforcement assurance strict_types naming guard pest"
---

# Semantica AI e qualita' del codice: dal Second Brain alla guardia meccanica

## Context and Problem Statement

La ricerca 2026 sulla leggibilita' agentica del codice (arXiv 2604.07502, Semantic Coding Theory, agent-ready codebase,
guidance/enforcement/assurance) concorda su tre punti: il significato deve vivere in nomi, tipi e test eseguibili;
l'agente riduce il costo di ragionamento quando puo' recuperare il dominio dal solo codice; una regola scritta solo in
guidance e' probabilistica e va portata nel layer enforcement quando e' meccanicamente verificabile.

PTVX ha gia' enforcement solido (PHPStan level max a zero, Pint, `.harness/bin/guard`, guardie architetturali in
`Modules/Xot/tests/Unit/Architecture/` e `Docs/`), ma due proprieta' semantiche misurate sul tree non sono protette da
alcun test: `declare(strict_types=1)` e' al 100% presente nei 4562 file di produzione, e solo 2 classi su 803 in
`app/Actions` portano ancora un nome generico (`Manager`/`Handler`). Inoltre la sintesi dei principi AI-semantici non
era canonica nel Second Brain. Come consolidare la conoscenza e bloccare le regressioni senza introdurre nuove
astrazioni ne' toccare codice di produzione?

## Decision Drivers

- Nessuna baseline, `ignoreErrors`, esclusioni o abbassamento di PHPStan.
- Nessuna duplicatione di regole gia' presenti (`NoServicesTest`, `ClassDocblockIsSingleTest`, `ActionContractsAreCompleteTest`, ADR 0015/0017).
- Diff minimo e verificabile: un concept canonico, una story MADR, una guardia Pest source-level.
- Debito residuo dichiarato e decrescente, mai silenzioso (stile `PACKAGE_MARKDOWN_DEBT`, `DocsCeilingTest`).

## Considered Options

- Ristrutturare i 2 nomi generici e aggiungere guardie su tutto il codebase: tocca decine di test e file di altri agenti, rischio di conflitto, basso valore semantico.
- Aggiungere una sola regola in `AGENTS.md`: resta guidance probabilistica, nessuna garanzia.
- Sintetizzare la ricerca nel Second Brain e aggiungere una guardia Pest con debito dichiarato per i 2 casi storici: enforcement deterministico, zero churn sul codice di produzione.

## Decision Outcome

Opzione scelta: "Second Brain + guardia Pest source-level". Il concept `ai-semantic-code-quality.md` fissa i tre assi
(densita', recuperabilita', scoperta/localita') e i tre layer (guidance/enforcement/assurance) mappati sulle evidenze
reali del progetto; `AiSemanticGuardsTest` protegge `strict_types=1` (INV-1) e vieta nuovi nomi generici in
`app/Actions` con debito dichiarato di 2 elementi che puo' solo calare (INV-2). Ogni invariante ha un caso positivo e
uno negativo inline, perche' la guardia non menta a se stessa.

### Consequences

- Good, because una nuova Action con nome generico o un file PHP senza `strict_types=1` fa fallire Pest in modo deterministico.
- Good, because l'agente trova in un solo concept i principi verificati e i punti esatti del layer enforcement.
- Bad, because i 2 nomi storici restano finche' non vengono rinominati con una story dedicata (nessun refactoring a freddo in questa story).
- Neutral, because nessun file di produzione cambia: solo docs e un test.

### Confirmation

- `php -l laravel/Modules/Xot/tests/Unit/Architecture/AiSemanticGuardsTest.php`
- `./vendor/bin/pint --dirty` da `laravel/`
- `./vendor/bin/pest Modules/Xot/tests/Unit/Architecture/AiSemanticGuardsTest.php`
- `./vendor/bin/phpstan analyse Modules -c /tmp/opencode/phpstan-isolated.neon --no-progress` (level max, cache fredda: 0 errori)
- `bash bashscripts/docs/llm-wiki-qmd.sh update` (reindicizzazione Second Brain)

## Acceptance Criteria

- [x] Concept canonico raggiungibile
- [x] Guardia `AiSemanticGuardsTest` verde
- [x] Sprint key presente

## Esito

- 2026-12-22 riverifica: `AiSemanticGuardsTest` 5 passed. Il `@see` del test punta ora al canone `docs/wiki/concepts/ai-semantics-code-quality.md`.
- Il file `bashscripts/ai/wiki/concepts/ai-semantic-code-quality.md` resta come puntatore, per non avere due canoni.

## Le regole di struttura applicate al codice (24/12/2026)

Contesto: la suite di Xot aveva 184 rossi nelle guardie di struttura
([#1313](https://github.com/quaeris-tv/base_quaeris_fila5/issues/1313)). Letti uno per uno, molti non erano questioni di
stile ma difetti che chi usa i pannelli vedeva.

### Difetti corretti

| Dove | Cosa succedeva | Causa |
|---|---|---|
| Comandi di Xot | 18 comandi sparivano da `php artisan list` (`backup:restore-test`, `xot:staging:check`, `xot:availability:calculate`…). Nessuno è pianificato | `ChartServiceProvider` scriveva `$moduleDir`/`$moduleNs`, la base legge `$module_dir`/`$module_ns`. Chart leggeva la cartella dei comandi di Xot col proprio spazio dei nomi, non trovava classi e salvava `[]` nella cache di Xot |
| `_components.json` | Sempre modificati in git, cartella riletta a ogni avvio | `GetComponentsAction` confrontava il testo e, a parità di elenco, non aggiornava la data |
| Dettagli OAuth e accesso social (User) | 8 pagine su 9 rispondevano 500 | Le classi `*Infolist` non estendevano `XotBaseResourceInfolist`; elencavano `name` anche dove non esiste |
| Cruscotto della coda (Job) | Pagina vuota | La vista non stampava `$this->content` |
| Dettaglio dei contatti trovati (AI) | Pagina vuota | Mancava `AiProspectInfolist` |
| File di Google Drive (CloudStorage) | Due voci di menu: una rispondeva 500, l'altra era vuota | Vista inesistente. Ora è una pagina sola, visibile solo con le credenziali in `services.google` |
| Titolo delle pagine di prova | Mostrava la chiave di traduzione | Il trait scavalcava il ripiego di `XotBasePage` |
| `UserForm` per l'accesso, copia nei widget | Regole più deboli: password di 8 caratteri | Nessun widget la usava più. Il nome resta (ADR Quaeris 0249) ma eredita dalla risorsa |
| Modifica di un provider SSO (User) | Salvare qualsiasi campo cancellava il segreto e l'accesso SSO smetteva di funzionare | Il modello non manda il segreto al browser, il campo si apre vuoto e il vuoto veniva salvato |
| Creazione e modifica di un client OAuth (User) | Errore 500 | Il controllo sul nome cercava la tabella sul database predefinito, non su quello degli utenti; una copia cercava `clients`, che non esiste |
| Elenco e dettaglio dei codici di autorizzazione e dei codici dispositivo (User) | Errore 500 dal primo record in poi, con la tabella vuota si aprivano | Precaricavano la relazione `user`, che i modelli di Passport non hanno |
| Provider e utenti social (User) | Campi che non si salvavano mai, tra cui un «segreto» obbligatorio | Il modulo elencava colonne che il modello non ha |

Le schede OAuth e social non mostrano codici, token né segreti: lo controlla `ViewPagesHideSecretsTest`.

Controprova del segreto SSO: tolta la correzione, `SsoProviderSecretSurvivesEditTest` trova `null` al posto del segreto salvato.

### Regole applicate

- `assert()` → `Webmozart\Assert`; `md5`/`sha1` → `sha256`; `uniqid` → `Str::uuid()`. Restano due `sha1` in Quaeris: quelle chiavi sono
  già salvate e cambiarle azzererebbe il tetto mensile degli invii. Sono dichiarate in `Modules/Quaeris/tests/Arch/debt.php`.
- Il `TestCase` si lega in ogni file di test (ADR 0007): tolto `->in()` da Chart, CloudStorage, Limesurvey e Setting.
- I comandi di Xot li scopre la classe base: tolto l'elenco scritto a mano, che ne dimenticava 18.
- Tolte 8 righe `$view` uguali a quella ricavata dalla classe (ADR 0050), dopo aver controllato `getView()` su ogni istanza.

### Residui, non corretti qui

- Alias `EloquentCollection` in 98 file e parentesi vuote su due righe: solo forma, toccano file di altre sessioni.
- `ClientResource` e `Clusters/Passport/.../OauthClientResource` mostrano gli stessi client in due voci di menu: i campi ora sono gli
  stessi, ma una delle due andrebbe ritirata come è già successo a `SsoProviderResource`.
- 11 azioni `Resolve*Action` da rinominare, 29 controller, migrazioni che non creano la tabella del proprio modulo: servono decisioni (#1311).
- `SettingPage` manca in Chart, CloudStorage, Limesurvey, Quaeris e Setting.
- `Modules/DbForge` contiene solo documenti e nessun `module.json`.
- `ArchitectureTest.php` intero sfiora i 2 GB di `phpunit.xml`: le regole vanno lanciate una alla volta con `--filter`.

### Verifica

MariaDB usa-e-getta, senza rete, un processo per modulo. PHPStan `max` e Pint puliti su ogni file toccato.

| Suite | Esito |
|---|---|
| CloudStorage, Chart, UI, Job, Setting, Gdpr | 0 rossi (5, 58, 232, 423, 10, 244 verdi) |
| User, parti toccate | 1 rosso, vecchie migrazioni (#1311); 220 verdi |
| Quaeris, 232 file di test che toccano il codice cambiato | 3 rossi, 1.414 verdi: `DecisioniD497Test` (altra sessione), un file di esempio assente dalla copia di prova, le cartelle `app/Http/Livewire` (#1311) |
| Xot | da 184 a 154 rossi, 1.991 verdi. Restano i collegamenti di `public_html` di questa macchina, i file di ambiente assenti dalla copia di prova, le guardie sui documenti e i residui qui sopra |

### Revisione indipendente

Un secondo agente ha letto i cinque commit senza eseguire nulla: nessun difetto bloccante, due medi e cinque bassi.

| Osservazione | Esito |
|---|---|
| Una `_components.json` vuota o rotta ferma l'avvio di sito e artisan | Corretto: si rigenera. Anche un elenco vuoto si rilegge dalla cartella, quindi le installazioni con la cache di Xot svuotata si riparano da sole |
| La pagina di Google Drive compare con le sole credenziali di accesso e dà 500 senza account collegato | Corretto: serve un permesso di Drive; gli errori vanno nel log e la tabella vuota spiega cosa controllare |
| Il blocco della pulizia degli export dura un'ora e fa scartare i nuovi tentativi | Corretto: 660 secondi, poco più del tempo massimo del lavoro |
| Il test delle schede OAuth non apriva le pagine | Corretto: ora apre elenco e dettaglio con un record, e ha trovato l'errore dei codici di autorizzazione |
| L'avviso di un blocco senza vista nomina il tipo | Voluto: ADR UI 0003 |
| Il dettaglio dei token di rinnovo mostra l'identificativo del token di accesso | Lasciato: è già nell'elenco e da solo non dà accesso |
| I permessi `setting.*` non sono nel seeder | Lasciato: nessuna pagina usa quel modello |

Al rilascio: i `PurgeExpiredExportsJob` già in coda falliscono perché la classe non c'è più. Svuotare la coda prima di pubblicare.

### Client OAuth creati dal pannello

La scheda «nuovo client», quella dentro la scheda utente e i tre pulsanti dell'elenco salvavano i campi a mano. Il client
restava senza tipo di autorizzazione e il segreto, salvato come impronta, non compariva mai: nessuno poteva usarlo. Due test
erano saltati proprio per questo.

| Prima | Ora |
|---|---|
| Campi scritti a mano, `grant_types` vuoto | Crea `ClientRepository` di Passport; dalla scheda nascono credenziali per le API, intestate all'utente scelto |
| Segreto mai mostrato | Avviso con identificativo e segreto, una volta sola |
| Elenco e richiesta del token in errore 500 con i client salvati prima della colonna `grant_types` | I tipi si ricavano dalle vecchie colonne |
| La scheda modificava `redirect`, che Passport ignora se `redirect_uris` è pieno | La scheda modifica `redirect_uris`, che compare solo se la pagina di consenso è registrata |
| Provider scritto a mano: un nome sbagliato bloccava il client | Scelta fra i provider configurati |
| Cambiando utente a un client, le API riconoscevano ancora il vecchio | Il proprietario segue l'utente |
| Chi non è super-admin poteva intestare un client a chiunque | Sceglie solo fra i propri utenti |
| Pulsanti dell'elenco senza controllo proprio | Solo super-admin, come nel cruscotto; quello con password solo se quel tipo di accesso è attivo |

Prova: le credenziali create dalla scheda, dalla scheda utente e dal pulsante ottengono un token da `/oauth/token`; con un
segreto sbagliato la risposta è 401 (`OauthClientCanBeCreatedTest`). Un secondo revisore ha letto la prima stesura: le righe su
proprietario, provider, utenti ammessi e scheda utente vengono da lì.

Restano aperti:

- `/oauth/authorize` dà errore 500 perché nessuno registra `Passport::authorizationView()`. Serve solo se altre applicazioni
  dovranno far accedere gli utenti.
- Un client con `grant_types` vuoto e un proprietario non ottiene `client_credentials`: Passport lo ricava solo per i client
  senza proprietario. Va creato di nuovo dalla scheda.
