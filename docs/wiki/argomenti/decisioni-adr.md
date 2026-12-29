---
title: "Xot · Decisioni sulle convenzioni (ADR)"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, xot, decisioni-adr]
qmd: "Xot Decisioni sulle convenzioni (ADR)"
---

# Xot · Decisioni sulle convenzioni (ADR)

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [ADR 0010: Ticket logic rimossa da PageSlugMiddleware](#0010-no-ticket-logic-in-page-slug-middleware-77c6a340bd) · `adr/0010-no-ticket-logic-in-page-slug-middleware.md` · stato accepted
- [La risoluzione "mista" dei conflitti Git è l'ultima spiaggia, non la strategia](#0014-merge-misto-ultima-spiaggia-8c4cb83466) · `adr/0014-merge-misto-ultima-spiaggia.md` · stato accepted
- [bashscripts e .claude non si versionano nel repo root](#0022-bashscripts-e-claude-fuori-dal-versionamento-9f0c5fb309) · `adr/0022-bashscripts-e-claude-fuori-dal-versionamento.md` · stato accepted
- [Le story BMAD usano nomi numerati (NNN-slug.story.md)](#0040-bmad-stories-numbered-filenames-bf5c919e59) · `adr/0040-bmad-stories-numbered-filenames.md` · stato accepted
- [I comandi console si autoregistrano: nessun provider li elenca](#0048-console-commands-are-autoregistered-ed9b7fc301) · `adr/0048-console-commands-are-autoregistered.md` · stato accepted
- [Relation manager verso pesi per rating (superseded)](#0051-relation-manager-pesi-ratings-14621011ca) · `adr/0051-relation-manager-pesi-ratings.md` · stato superseded
- [Many-to-many solo con belongsToManyX / morphToManyX](#0052-many-to-many-solo-via-relation-x-d5e65f78d1) · `adr/0052-many-to-many-solo-via-relation-x.md` · stato accepted
- [Ogni story ha un nome che comincia con quattro cifre (NNNN-slug.story.md), in tutte le cartelle](#0055-story-sempre-numerate-nnnn-58cf6f6c39) · `adr/0055-story-sempre-numerate-nnnn.md` · stato accepted
- [Illuminate\Database\Eloquent\Collection si importa sempre come EloquentCollection](#0056-eloquent-collection-sempre-con-alias-ef82538903) · `adr/0056-eloquent-collection-sempre-con-alias.md` · stato accepted
- [I mode change dei file (100755 => 100644) non si versionano mai, in nessun progetto](#0057-mode-change-mai-versionati-9bad17e5a8) · `adr/0057-mode-change-mai-versionati.md` · stato accepted
- [I corpi vuoti si scrivono sempre su più righe, mai {} in coda alla firma](#0074-corpi-vuoti-sempre-su-piu-righe-623674d5fa) · `adr/0074-corpi-vuoti-sempre-su-piu-righe.md` · stato accepted
- [Niente migrazioni add_/update_/fix_: una sola create owner per tabella](#0075-niente-migrazioni-add-update-fix-solo-create-owner-33acc9d2dc) · `adr/0075-niente-migrazioni-add-update-fix-solo-create-owner.md` · stato accepted
- [Export XLS: un foglio per valore di colonna (schede STI)](#0077-xls-multi-sheet-by-column-27c3c0d1bc) · `adr/0077-xls-multi-sheet-by-column.md` · stato accepted
- [Dipendenze vulnerabili: correggere o sostituire, mai ignorare in modo permanente](#0084-dipendenze-vulnerabili-correggere-senza-deroghe-d4cc86b43f) · `adr/0084-dipendenze-vulnerabili-correggere-senza-deroghe.md` · stato accepted

<a id="0010-no-ticket-logic-in-page-slug-middleware-77c6a340bd"></a>

## ADR 0010: Ticket logic rimossa da PageSlugMiddleware

Fonte `adr/0010-no-ticket-logic-in-page-slug-middleware.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ADR 0010 — Ticket logic rimossa da PageSlugMiddleware"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
issues:
  - "https://github.com/laraxot/module_fixcity_fila5/issues/ADR-0010"
qmd: "0010 no ticket logic page slug"
~~~

</details>

#### Contesto

Il middleware `PageSlugMiddleware` nel modulo `Cms` conteneva logica per gestire i reindirizzamenti dei ticket (es. `/ticket/{code}` → `/segnalazione/{code}`). Questo creava un accoppiamento indebito:

- `Cms` dipendeva da `Fixcity` (model `Ticket`, enum status)
- Il middleware diventava un "god object" che gestiva più domini
- Cambiamenti al dominio Ticket richiedevano modifiche al middleware CMS

#### Decisione

**Il middleware `PageSlugMiddleware` del modulo `Cms` NON deve contenere logica specifica del dominio Ticket.**

La risoluzione delle pagine Folio si affida a:
1. Blocchi CMS JSON in `config/local/fixcity/database/content/pages/`
2. Route namespaziate con `name()` in inglese
3. Middleware dedicati per logiche di dominio specifiche

Il reindirizzamento `/ticket/{code}` → `/segnalazione/{code}` è gestito da `RedirectTicketTrackCodeMiddleware` nel modulo `Fixcity`.

#### Driver della decisione

- il middleware CMS resta responsabile della sola risoluzione delle pagine;
- la logica di dominio dei ticket appartiene al suo modulo owner;
- la dipendenza Cms verso Fixcity va eliminata, non spostata.

#### Alternative scartate

- Mantenere la logica ticket in Cms: viola la separazione dei domini
- Aggiungere un service provider CMS per i ticket: crea circular dependency
- Usare eventi per notificare i reindirizzamenti: over-engineering per un caso semplice

#### Conseguenze

##### Positive
- Separazione chiara: `Cms` = gestione pagine, `Fixcity` = logica ticket
- `PageSlugMiddleware` torna a essere un middleware generico per pagine Folio
- Cambiamenti al dominio Ticket non richiedono toccare Cms

##### Negative
- Bisogna ricordarsi di aggiungere `RedirectTicketTrackCodeMiddleware` all'allowlist `cms.config.page_middleware_allowlist` (lo fa `FixcityServiceProvider`)
- Due middleware per gestire un flusso simile (ma domini diversi)

#### Conferma

Nessun test dedicato prova l'assenza della logica ticket nel middleware; la conferma è un comando, eseguibile da `laravel/`, che deve restare senza output:

```bash
rg -n -i 'ticket|fixcity' Modules/Cms/app/Http/Middleware/PageSlugMiddleware.php
rg -n 'Modules.Fixcity' Modules/Cms/app --glob '*.php'
```

Il 2026-11-26 entrambi i comandi non danno nessuna corrispondenza (codice di uscita 1): il middleware CMS non nomina né i ticket né Fixcity e nessun file di `Modules/Cms/app` usa il namespace `Modules\Fixcity`. Il reindirizzamento vive in `Modules/Fixcity/app/Http/Middleware/RedirectTicketTrackCodeMiddleware.php`, che `FixcityServiceProvider` aggiunge a `cms.config.page_middleware_allowlist` (righe 58-61 di `Modules/Fixcity/app/Providers/FixcityServiceProvider.php`). Proposta: trasformare i due comandi in un test di architettura nel modulo Cms.

Il file `00010-no-ticket-logic-in-page-slug-middleware.md` è superseded da questo.

#### Cross-link

- `laravel/Modules/Cms/app/Http/Middleware/PageSlugMiddleware.php` — middleware pulito
- `laravel/Modules/Fixcity/app/Http/Middleware/RedirectTicketTrackCodeMiddleware.php` — middleware dedicato ticket
- Wiki: folio-page-shell-no-props-extends (riferimento non presente in questo checkout)


<a id="0014-merge-misto-ultima-spiaggia-8c4cb83466"></a>

## La risoluzione "mista" dei conflitti Git è l'ultima spiaggia, non la strategia

Fonte `adr/0014-merge-misto-ultima-spiaggia.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "La risoluzione mista dei conflitti Git è l'ultima spiaggia, non la strategia"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
module: Xot
decision-makers: [project-owner]
qmd: "merge misto unione take both ultima spiaggia conflitti git risoluzione intent-first"
~~~

</details>

> Decisione valida per tutti i tenant che usano Xot: riguarda i merge fra `dev` e `laraxot/dev` di ogni modulo e tema.

#### Contesto

I merge tra `dev` e `laraxot/dev` (e i merge-file automatici che li precedono) lasciano nel codice marker `<<<<<<<`, `=======`, `>>>>>>>` e varianti `.merge_file_*`. Esistono due modi di liberarli:

1. **Meccanico / misto**: pick del lato non vuoto, unione delle chiavi, "take both", superset, timestamp più recente. Deterministico, veloce, ripetibile.
2. **Intent-first**: leggere cosa il codice *doveva fare*, controllare import, usi e chiamanti, scegliere (o fondere) la variante che preserva il comportamento corretto.

La domanda decisionale: quando è lecito usare la strategia meccanica?

#### Driver della decisione

- Un conflitto non è un problema di testo ma di *significato*: le due varianti spesso implementano la stessa funzione in modo diverso, e la fusione cieca produce duplicati, import morti o regressioni silenziose (es. `verify.resent` stringa vs array: un array renderizza "Array" nella vista).
- Il repo ha PHPStan level 10 e Pest come gate: una risoluzione sbagliata non fallisce subito, ma emerge come errore di tipo o test rosso a distanza.
- La strategia deterministica resta utile, ma solo come regressione/ripiego, non come regola operativa.
- I marker sono stati trovati committati in massa (centinaia di file `.php`, `.blade.php`, `.md`): la velocità conta, ma non a scapito di correttezza.

#### Alternative considerate

- **A. Semantica intent-first sempre**: ogni blocco si risolve capendo scopo, usi e tipi. Costoso su centinaia di file, ma corretto.
- **B. Mista ovunque**: regole deterministiche su tutto. Veloce, ma genera unioni semantiche rotte (chiavi duplicate, entrambi i rami di un if/else, docblock con tag contraddittori).
- **C. Ibrida a scala mobile** (scelta): intent-first per codice eseguibile (`.php`, `.blade.php`, `.js`, `.ts`); meccanico solo per documentazione pura dove il rischio è nullo o bassissimo.

#### Decisione

Scelta: **C**, perché il codice è il punto dove un merge sbagliato costa di più, mentre le `.md` sono il caso in cui la regola deterministica è quasi sempre innocua — a condizione che il file non sia a sua volta un contratto operativo.

Regole operative:

1. **Codice eseguibile** (`.php`, `.blade.php`, `.js`, `.ts`, `.vue`, `.json` di configurazione): si risolve SEMPRE intent-first. Obbligatorio verificare: import usati davvero, firme chiamate altrove, tipo di ritorno atteso dai chiamanti, convenzioni del modulo (XotBase, QueueableAction, belongsToManyX, `@see` docs). Unione/"take both" è ammessa solo quando i due lati aggiungono frammenti complementari e non sovrapposti (es. due docblock tag diversi).
2. **Documentazione e markdown**: la strategia deterministica (lato non vuoto → superset → metadata più recente → HEAD come spareggio) è ammessa, MA resta ultima spiaggia: se il file è un indice, un contratto o una pagina referenziata da `@see`, si preferisce la variante più completa e coerente col contenuto reale.
3. **Mai** risolvere un conflitto nel codice con "unisci entrambi" quando i due lati sono varianti della stessa riga/logica (scelta binaria): lì si decide quale comportamento è quello giusto.
4. Ogni risoluzione deve lasciare `php -l` pulito sui PHP e nessun marker residuo; PHPStan e Pest sono la conferma.

#### Conseguenze

- Buono: niente più "Array" a video, niente import morti, niente logica duplicata; le decisioni di merge diventano tracciabili e revisionabili.
- Cattivo: la risoluzione intent-first richiede più tempo e più contesto per file; su migliaia di `.md` residui resta il compromesso della regola deterministica.

#### Conferma

- Il gate di CI «Cerca <<<<<<< e >>>>>>> nei file tracciati» (`.github/workflows/ci.yml:37-42`) fallisce se un file tracciato contiene un marker; in locale, da `laravel/`: `rg -l '^(<<<<<<<|>>>>>>>) ' Modules Themes --glob '!**/vendor/**'` deve restare vuoto. Misurato il 2026-11-26: un solo file, `Themes/Sixteen/docs/stories/front-office-full-review.story.md` (è una `.md`, non codice eseguibile).
- `php -l` pulito su ogni `.php` toccato da una risoluzione; `vendor/bin/phpstan analyse Modules/<Modulo>` e Pest del modulo verdi.
- Le `.md` risolte in modo deterministico non devono contenere istruzioni operative contraddittorie: controllo manuale in review sulle pagine linkate da `@see`.
- Nessuna conferma automatica per la regola 1 (scelta intent-first del codice): è una regola di review; proposta: un controllo CI che segnali i commit di risoluzione senza `php -l` verde.


<a id="0022-bashscripts-e-claude-fuori-dal-versionamento-9f0c5fb309"></a>

## `bashscripts` e `.claude` non si versionano nel repo root

Fonte `adr/0022-bashscripts-e-claude-fuori-dal-versionamento.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ADR — bashscripts e .claude non si versionano nel root"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-24
module: Xot
decision-makers: [utente]
issues: [252]
tags: [adr, git, gitignore, bashscripts, claude, symlink, sync]
qmd: "bashscripts claude gitignore symlink git rm cached repo annidato bashscripts_fila5 gitmodules.ini sync indice working tree typechange"
related:
  - ./0018-agent-harness.md
  - ../../tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php
~~~

</details>

#### Contesto

`bashscripts/` è un repository a sé: ha il suo `.git` e il remote `git@github.com:laraxot/bashscripts_fila5.git`, che
`gitmodules.ini` (nel root) dichiara come percorso `bashscripts`. `.claude` è un symlink a `bashscripts/ai/.agents`.

Misurato il 24/11:

- L'indice del root conteneva **una sola voce** `bashscripts`, di tipo symlink (modo `120000`) verso
  `../base_ptvx_fila5/bashscripts/`, cioè verso la cartella di un **altro progetto**. Sul disco `bashscripts` è invece una
  cartella vera col proprio `.git`: indice e working tree non coincidevano, e ogni commit di sync (`.`) ritoccava la voce
  (l'ultimo, 35 minuti prima della misura).
- `.gitignore` aveva solo `bashscripts/`. Per git un symlink è un file e un pattern con la barra finale vale solo per le
  cartelle, quindi la regola non copriva proprio la voce tracciata. La convenzione del repo (vedi `.github/workflows/guard.yml`)
  è di scrivere **due righe per nome**: `nome/` e `nome`.
- `.claude` non aveva nessun file nell'indice ed era già coperto dalla regola `.claude`.
- Una riga del `.gitignore` (`laravel/bootstrap/cache/*bashscripts/`) era la fusione di due pattern senza a capo e non
  ignorava nulla: la cache di bootstrap è già coperta dal suo `.gitignore` con `*`.

#### Driver della decisione

- Un solo proprietario per file: `bashscripts` ha già il suo repo; tracciarlo anche nel root crea due storie per lo stesso
  contenuto e fa ricadere i marker di conflitto di una sull'altra.
- Il root non deve puntare fuori dal progetto: un symlink verso `../base_ptvx_fila5/` rompe su qualunque macchina dove
  quel progetto non è accanto a questo.
- Indice e working tree devono coincidere: la differenza di tipo (symlink contro cartella) è rumore permanente nei commit
  automatici.

#### Alternative scartate

- **Tenere il symlink tracciato**: lascia la dipendenza da un altro progetto e la differenza di tipo, e la sync continua
  a ricommitarlo.
- **Sottomodulo git** (voce gitlink): `gitmodules.ini` non è un `.gitmodules` e il modello di sync di questo progetto
  usa cloni indipendenti che seguono `dev`, non un commit fissato.
- **Tracciare i file di `bashscripts` nel root**: duplica il repo `bashscripts_fila5` e porta nel root i marker che
  l'altro repo, condiviso tra più progetti, riceve dal remoto.

#### Decisione

Scelta: **il root non versiona né `bashscripts` né `.claude`**.

- `.gitignore` ha `bashscripts/` e `bashscripts` (cartella e symlink) e `.claude`.
- La voce `bashscripts` è tolta dall'indice con `git rm --cached bashscripts`: il disco non cambia, il repo annidato resta
  com'è.
- `.claude` resta un symlink locale a `bashscripts/ai/.agents`, fuori dal versionamento.

#### Conseguenze

- Buono: un solo repo per `bashscripts`, nessun typechange nei commit automatici, nessun rimando a un altro progetto.
- Buono: la CI non cambia, perché `.github/workflows` non cita `bashscripts`.
- Cattivo: un clone nuovo del root non contiene `bashscripts` né `.claude`. Va clonato `bashscripts_fila5` in
  `bashscripts/` e ricreato il symlink `.claude` (`ln -s bashscripts/ai/.agents .claude`). Gli hook `pre-commit` e i
  comandi citati nelle docs funzionano solo dove `bashscripts` è presente.
- Cattivo: su una macchina dove `bashscripts` è ancora il symlink tracciato, il primo `git pull` della decisione lo
  toglie; se quella macchina lo usa va ricreato a mano.

#### Conferma

```bash
git ls-files -s bashscripts | wc -l                 # 0
git ls-files .claude | wc -l                        # 0
git check-ignore -v bashscripts .claude             # entrambi coperti
git ls-files -c -i --exclude-standard | grep -E '^(bashscripts|\.claude)(/|$)'   # vuoto
```

- `Modules/Tenant/tests/Unit/TenantConfigTrackedTest.php` applica lo stesso criterio ai file di configurazione per tenant:
  nessun file tracciato è coperto da una regola ignore.

#### Verifica

```bash
git ls-files -s bashscripts | wc -l                 # 0
git ls-files .claude | wc -l                        # 0
git check-ignore -v bashscripts .claude             # entrambi coperti
git ls-files -c -i --exclude-standard | grep -E '^(bashscripts|\.claude)(/|$)'   # vuoto
```

- `Modules/Tenant/tests/Unit/TenantConfigTrackedTest.php` applica lo stesso criterio ai file di configurazione per tenant:
  nessun file tracciato è coperto da una regola ignore.


<a id="0040-bmad-stories-numbered-filenames-bf5c919e59"></a>

## Le story BMAD usano nomi numerati (NNN-slug.story.md)

Fonte `adr/0040-bmad-stories-numbered-filenames.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Le story BMAD usano nomi numerati (NNN-slug.story.md)"
type: decision
status: accepted
created: 2026-11-25
updated: 2026-12-01
module: Xot
decision-makers: [Xot]
qmd: "ADR 0040 BMAD story basename NNN-slug.story.md per-module sequence template exception supersedes 0039 filename"
related:
  - ./0039-bmad-stories-use-madr.md
  - ../stories/0000-template.story.md
  - ../bmad/stories/0044-bmad-stories-numbered-filenames.story.md
  - ./0000-template.md
  - ../../../../../bashscripts/ai/wiki/memories/bmad-stories-madr-format.md
  - ../../../../../bashscripts/ai/wiki/memories/adr-numbered-madr-template.md
~~~

</details>

> **2026-12-13:** cartelle, numero di cifre e divieto di rinomina superati da [0055](#0055-story-sempre-numerate-nnnn-58cf6f6c39): ogni story, in ogni cartella di story, comincia con `NNNN-`.
>
> **2026-12-16:** le cartelle di story sono superate da [0059](../../adr/0059-story-solo-in-docs-stories.md): solo `docs/stories/`, `docs/bmad/stories/` non si usa più.

> Regola valida per tutti i tenant che usano Xot: la sequenza numerica è per cartella di modulo o tema, non globale.

#### Contesto

L'ADR [0039](../../adr/0039-bmad-stories-use-madr.md) ha fissato il **corpo** delle story BMAD su MADR, ma ha lasciato i basename come kebab libero `slug.story.md`. Gli ID delle story mescolavano prefissi di epic (`5.255-…`), date e slug non ordinabili, quindi gli agenti non potevano citarle né ordinarle in modo stabile. Come rendiamo il basename di una story scorrevole e citabile quanto un ADR, senza inventare un secondo albero di documenti?

#### Driver della decisione

- Stesso spirito dell'ADR dell'harness: un prefisso numerico stabile precede il titolo.
- ID numerico stabile per la sequenza del modulo (o tema) proprietario, non un contatore globale del monorepo.
- Restano le regole sul corpo MADR di 0039; cambia solo la **clausola sul nome file** di 0039.
- Il debito legacy si migra al tocco o con un passaggio di rinomina, non con una riscrittura silenziosa della storia nel mezzo di una modifica.
- L'eccezione del template deve restare individuabile come `0000-template.story.md`.

#### Alternative considerate

- Mantenere il solo kebab `slug.story.md` (regola sul nome di 0039).
- Numeri di story globali su tutto il monorepo.
- Riusare i prefissi epic/punto (`5.255-…`) come unico schema.
- **Richiedere `/^\d{3}-[a-z0-9]+(?:-[a-z0-9]+)*\.story\.md$/` per le nuove story, con eccezione `0000-template.story.md` e compatibilità per le legacy a quattro cifre** (scelta).

#### Decisione

Scelta: **ogni nuova story BMAD DEVE essere `NNN-titolo-con-trattini.story.md` e rispettare `/^\d{3}-[a-z0-9]+(?:-[a-z0-9]+)*\.story\.md$/`**, perché dà un ID citabile stabile e limita la sequenza alla cartella del modulo o tema proprietario. Le story già migrate a quattro cifre restano valide come legacy.

Regole:

1. Le story BMAD **nuove** di modulo o tema vivono in `Modules/*/docs/bmad/stories/` o `Themes/*/docs/bmad/stories/`; quelle cross-module vivono in `docs/bmad/stories/`. `docs/stories/` resta legacy e non ospita nuove story BMAD.
2. Nelle cartelle canoniche si usa il prossimo `NNN` libero per owner (3 cifre con zeri), poi slug kebab e suffisso `.story.md`. Il gate accetta anche `^\d{4}-...` per le story legacy già migrate.
3. **Eccezione:** `0000-template.story.md` (e le copie di modulo con quel solo nome). Nessun altro `0000-*.story.md` per i lavori.
4. **Legacy:** le story già rinominate a quattro cifre restano valide; non si rinumerano in massa e il lavoro nuovo non inventa mai `slug.story.md` solo kebab.
5. Il corpo resta MADR come in [0039](../../adr/0039-bmad-stories-use-madr.md) e in [0000-template.story.md](../reference/raccolta-storie-e-requisiti.md#0000-template-story-db2282d44a).
6. Questo ADR **supera la clausola sul nome file** di 0039 (kebab-only / senza `NNNN`). 0039 resta accettato per l'ordine delle sezioni MADR.

#### Conseguenze

- Buono: ogni story nuova ha un prefisso numerico breve e citabile (`Modulo/NNN-slug`).
- Buono: le sequenze per modulo evitano conflitti di numero fra moduli.
- Cattivo: gli agenti devono cercare il prossimo `NNN` libero nella cartella proprietaria prima di creare una story, e due agenti in parallelo possono scegliere lo stesso numero.

#### Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php`: il test controlla le directory canoniche `docs/bmad/stories` di moduli, temi e root; accetta i nomi nuovi a tre cifre, le legacy a quattro cifre e `0000-template.story.md`.
- Il test non controlla l'unicità del numero dentro la cartella: nessuna conferma automatica oggi; proposta: un test che segnali due story con lo stesso prefisso nella stessa cartella.
- In review: respingere una story nuova con un nome kebab libero.

#### Chiarimento 2026-12-01

La story Quaeris MFA usa correttamente `001-` perché la sequenza canonica di
`docs/bmad/stories/` parte da `001` quando non esistono numeri precedenti in
quella cartella. I nomi legacy a quattro cifre restano validi; non si spostano
o rinumerano in massa. Le sezioni `### Consequences` e `### Confirmation` sono
sotto `## Decision Outcome`, come richiede il template MADR.


<a id="0048-console-commands-are-autoregistered-ed9b7fc301"></a>

## I comandi console si autoregistrano: nessun provider li elenca

Fonte `adr/0048-console-commands-are-autoregistered.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
status: accepted
date: 2026-12-04
decision-makers:
  - architecture
module: Xot
title: "I comandi console si autoregistrano: nessun provider li elenca"
type: decision
qmd: "ADR Xot 0048 console commands autoregistration XotBaseServiceProvider registerCommands GetComponentsAction _components.json cache module_dir this->commands comando non registrato"
related: []
~~~

</details>

#### Contesto

`XotBaseServiceProvider::boot()` chiama `registerCommands()`, che scopre i comandi in
`$module_dir/../Console/Commands` con `GetComponentsAction` e li tiene in cache in
`app/Console/Commands/_components.json`, **versionata**. La cache non si ricontrolla: un comando aggiunto senza
rigenerarla non esiste, senza alcun errore.

Il 2026-12-04, in base_trade_fila5:

- `TradeServiceProvider` sovrascriveva `registerCommands()` con 31 comandi scritti a mano, `NotificationServiceProvider`
  ne registrava altri 3;
- `AIServiceProvider` ne elencava 6 e non dichiarava `$module_dir`: valeva la cartella di Xot, quindi leggeva la cache
  di Xot e non i propri comandi;
- `XotServiceProvider` sovrascriveva `registerCommands()` con 7 comandi e lo richiamava anche in `register()`;
- la cache di Xot aveva 10 comandi su 22, quella di AI era `[]` con 7 file; `ai:prospect-audit` e 6 comandi di Xot non
  erano raggiungibili da Artisan.

Gli elenchi a mano erano il rattoppo di una cache vecchia, e intanto la nascondevano.

#### Driver della decisione

- Un solo posto che decide quali comandi esistono: la cartella.
- Un comando mancante deve far fallire un test, non sparire in silenzio.
- Xot e' condiviso fra progetti: niente cambi di comportamento a runtime non necessari.

#### Opzioni considerate

- **Tenere gli elenchi a mano** — scartata: duplicano la scoperta, e restano indietro quanto la cache.
- **Togliere la cache e scandire a ogni avvio** — scartata per ora: cambia l'avvio di tutti i progetti.
- **Considerare vecchia la cache vuota in `GetComponentsAction`** — scartata: copre solo il caso `[]`.
- **Autoregistrazione, cache versionata aggiornata, due test di guardia** — scelta.

#### Decisione

1. Nessun provider di modulo chiama `$this->commands()` o sovrascrive `registerCommands()`.
2. Ogni provider che estende `XotBaseServiceProvider` dichiara `protected string $module_dir = __DIR__;`.
3. Chi aggiunge, rinomina o toglie un comando rigenera la cache del modulo (cancellare
   `app/Console/Commands/_components.json`, poi `php artisan list`) e la committa.

#### Conseguenze

- Nessun comando perso (421 prima, tutti presenti); 7 recuperati: `ai:prospect-audit`, `database:backup`,
  `db:search-text`, `filament:optimize-memory`, `xot:add-strict-types`, `xot:analyze-components`,
  `xot:import-mdb-to-mysql`. Nessuno e' schedulato per questo. `filament:optimize-memory` era commentato nel vecchio
  elenco perche' non si lanciava (ridefiniva l'opzione globale `--verbose`): corretto. Esegue `config:cache`.
- Resta aperto: `AIServiceProvider` non dichiara `$module_ns`, quindi `RouteServiceProvider` di AI non si carica.
  Dichiararlo oggi caricherebbe `routes/api.php`, che punta a `Modules\AI\App\Http\Controllers\Api\AIController`,
  classe che non esiste: prima va deciso se quelle rotte servono.

#### Conferma

- `Xot/tests/Unit/Providers/CommandAutoregistrationTest.php`: nessun elenco a mano, ogni provider dichiara la cartella.
- `Xot/tests/Unit/Deploy/ConsoleComponentsCacheTest.php`: ogni comando concreto dei moduli attivi e' in Artisan.


<a id="0051-relation-manager-pesi-ratings-14621011ca"></a>

## Relation manager verso pesi per rating (superseded)

Fonte `adr/0051-relation-manager-pesi-ratings.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
status: "superseded"
date: 2026-12-09
decision-makers:
  - Xot
module: Xot
title: "ADR — Relation manager verso pesi per rating (superseded da Progressioni 0015 e Rating 0007)"
type: decision
qmd: "ADR Xot 0051 superseded relation manager pesi ratings RatingPesiRelationManager causa reale extra_attributes sovrascritti"
related:
  - ../../../Progressioni/docs/adr/0015-pesi-per-criterio-e-gruppo-posizioni.md
  - ../../../Rating/docs/adr/0007-form-extra-attributes-si-uniscono.md
~~~

</details>

#### Context and Problem Statement

Scritta da un altro agente il 2026-12-09 per lo stesso problema (modificando `txt` del rating 3 peso e punteggio
sparivano da compila1). Attribuiva la causa a una relazione pesi mancante e proponeva `RatingPesiRelationManager`
con i 5 campi `peso_*`.

#### Decision Drivers

* Revisione incrociata: la causa va verificata sul DB, non dedotta.

#### Considered Options

* Tenere questa decisione.
* Sostituirla con le ADR basate sulla causa verificata.

#### Decision Outcome

Chosen option: "Sostituirla con le ADR basate sulla causa verificata", because la causa reale era il salvataggio del form che sostituiva `extra_attributes` (Rating 0007) e i pesi per gruppo di posizioni sono la ponte `peso_rating` (Progressioni 0015).

##### Consequences

* Good, because una sola decisione valida, nel modulo proprietario.
* Bad, because il numero 0051 resta occupato da una decisione superata.

##### Confirmation

Il `RatingPesiRelationManager` proposto usava un'API inesistente (`make()` incompatibile, errore fatale) ed e'
stato tolto dal suo autore; il relation manager reale e' `RatingResource\RelationManagers\PesiRelationManager`.


<a id="0052-many-to-many-solo-via-relation-x-d5e65f78d1"></a>

## Many-to-many solo con `belongsToManyX` / `morphToManyX`

Fonte `adr/0052-many-to-many-solo-via-relation-x.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
status: "accepted"
date: 2026-12-09
decision-makers:
  - Xot
module: Xot
title: "ADR — Many-to-many solo con belongsToManyX e morphToManyX, mai belongsToMany/morphToMany"
type: decision
qmd: "ADR Xot 0052 belongsToManyX morphToManyX RelationX belongsToMany morphToMany morphedByMany pivot convenzione pivotClass nome relazione guessBelongsToManyRelation cross-database withTimestamps withPivot"
related:
  - ../traits/relation-x.md
  - ../../../Progressioni/docs/adr/0015-pesi-per-criterio-e-gruppo-posizioni.md
~~~

</details>

#### Context and Problem Statement

`RelationX` (in ogni `XotBaseModel`) offre `belongsToManyX()` e `morphToManyX()`: classe pivot per convenzione, tabella
qualificata se il pivot sta su un altro database, campi pivot = `fillable` del pivot, timestamp. Restavano chiamate
dirette a `belongsToMany()` (ICL `CondizioniLavoro`/`ServizioEsterno`, nuove relazioni pesi): ognuna rifaceva a mano
`using`/`withPivot`, con differenze (una senza timestamp, una con meno campi pivot) e senza cross-database.
Inoltre la relazione creata da `belongsToManyX` si chiamava `belongsToManyX`: Laravel deduce il nome dal backtrace
saltando solo i propri metodi.

#### Decision Drivers

* Un solo modo di dichiarare una many-to-many, uguale in tutti i moduli.
* Il pivot e' la fonte di verita' su tabella e campi.

#### Considered Options

* Lasciare libera la scelta.
* Solo `belongsToManyX`/`morphToManyX`, con `pivotClass` per i pivot fuori convenzione, e guardia Pest.

#### Decision Outcome

Chosen option: "Solo belongsToManyX/morphToManyX, con pivotClass per i pivot fuori convenzione, e guardia Pest", because toglie le varianti a mano e porta cross-database e timestamp ovunque.

* `belongsToManyX(..., ?string $pivotClass = null)` come `morphToManyX`: pivot esplicito quando il nome non segue
  la convenzione (es. `*Pivot`), e tipo generico preciso (`BelongsToMany<…, TPivot>`).
* Nome della relazione = metodo del modello (`relationXCaller()`), non piu' `belongsToManyX`.
* Convertite: ICL `CondizioniLavoroRelationsTrait`, `ServizioEsternoRelationsTrait`; Progressioni `Peso::ratings()`,
  `Rating::pesi()`. `morphToMany`/`morphedByMany` dirette: nessuna.

##### Consequences

* Good, because ogni many-to-many ha pivot, timestamp e cross-database allo stesso modo.
* Bad, because il pivot deve esistere come classe e avere `fillable` completo.

##### Confirmation

`Xot/tests/Unit/Models/Traits/ManyToManyOnlyViaRelationXTest.php` (nessuna chiamata diretta in `Modules/*/app`).


<a id="0055-story-sempre-numerate-nnnn-58cf6f6c39"></a>

## Ogni story ha un nome che comincia con quattro cifre (NNNN-slug.story.md), in tutte le cartelle

Fonte `adr/0055-story-sempre-numerate-nnnn.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Ogni story ha un nome che comincia con quattro cifre (NNNN-slug.story.md), in tutte le cartelle"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-13
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0055 story numerate NNNN-slug.story.md quattro cifre docs/stories moduli temi rinomina in massa supersede 0040"
~~~

</details>

> **2026-12-16:** le cartelle di story sono superate da [0059](../../adr/0059-story-solo-in-docs-stories.md): solo `docs/stories/`, `docs/bmad/stories/` non si usa più.
#### Context and Problem Statement

L'ADR [0040](#0040-bmad-stories-numbered-filenames-bf5c919e59) voleva nomi numerati a tre cifre solo nelle cartelle
`docs/bmad/stories`, lasciava `docs/stories` come legacy e vietava le rinumerazioni in massa. Ma AGENTS.md mette le
story proprio in `docs/stories/`, `Modules/*/docs/stories/` e `Themes/*/docs/stories/`, che nessun gate guardava:
il 2026-12-13 c'erano 588 file senza numero in 35 cartelle (es. `docs/stories/error-log-monitor.story.md`).
Marco: «tutte le stories devono partire con un numero NNNN». Come rendiamo la regola vera ovunque e verificabile?

#### Decision Drivers

* Ordine esplicito di Marco: numero a quattro cifre per **tutte** le story.
* Un nome numerato si cita e si ordina come un ADR.
* La regola vale nelle cartelle dove gli agenti scrivono davvero, non solo in quelle previste da 0040.
* Nessun link rotto: rinominare insieme ai riferimenti.

#### Considered Options

* Lasciare 0040 com'è (tre cifre, solo `docs/bmad/stories`, niente rinomina in massa).
* Numerare solo le story nuove.
* Rinominare tutto subito a `NNNN-` (prossimo numero libero per cartella, in ordine di creazione) e aggiornare i riferimenti, con un gate su tutte le cartelle.

#### Decision Outcome

Chosen option: "Rinominare tutto subito a `NNNN-`", because è l'unica che rende vera la regola chiesta da Marco e
il gate impedisce che il debito ritorni.

Regole:

1. Ogni file `.md` in una cartella di story (`docs/stories`, `docs/bmad/stories`, `bashscripts/docs/bmad/stories`, e le
   stesse sotto ogni `Modules/*` e `Themes/*`) comincia con `NNNN-` (quattro cifre). Eccezioni: `README.md`,
   `INDEX.md`, `index.md`, `0000-template.story.md`.
2. Le story sono `NNNN-slug-in-minuscolo.story.md`; la sequenza è per cartella: il prossimo numero libero.
3. Il compagno `.dev.md` di una story ha lo stesso numero della story (`0001-x.story.md` + `0001-x.dev.md`).
4. Le story a tre cifre di 0040 diventano a quattro (`001-` → `0001-`).
5. Supera, di 0040, le regole 1 (cartelle), 2 (tre cifre) e 4 (niente rinomina in massa). Il corpo MADR resta quello di
   [0039](../../adr/0039-bmad-stories-use-madr.md).

##### Consequences

* Good, because ogni story ha un ID ordinabile e citabile ovunque, e il gate lo garantisce.
* Good, because 432 file di riferimenti aggiornati nello stesso commit: i link restano validi.
* Bad, because i link scritti fuori dal repository (chat, issue già chiuse) al vecchio nome non funzionano più.
* Bad, because due agenti in parallelo possono scegliere lo stesso numero (il gate segnala i doppioni nella stessa cartella).

##### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php`: ogni `.md` delle
  cartelle di story è numerato a quattro cifre e nessun numero di story si ripete nella stessa cartella
  (salvo la coppia `.story.md`/`.dev.md`).
* Rinomina eseguita il 2026-12-13: 588 file, 35 cartelle; story `docs/stories/0017-story-numerate-nnnn.story.md`.

#### More Information

* Restano da decidere con Marco 26 coppie di story identiche (copie con nomi diversi nella stessa cartella) e 24
  riferimenti ambigui a nomi presenti in più cartelle: elenco nella story.


<a id="0056-eloquent-collection-sempre-con-alias-ef82538903"></a>

## `Illuminate\Database\Eloquent\Collection` si importa sempre come `EloquentCollection`

Fonte `adr/0056-eloquent-collection-sempre-con-alias.md` · stato accepted

#### Context and Problem Statement

In Laravel due classi molto usate si chiamano `Collection`: `Illuminate\Support\Collection` (generica) e
`Illuminate\Database\Eloquent\Collection` (sottoclasse per i soli modelli: `load`, `loadMissing`, `modelKeys`, `fresh`,
`find`; e `map`/`pluck`/`keys` restituiscono di nuovo una **Support** Collection). Il 2026-12-14 119 file importavano la
versione Eloquent col nome nudo `Collection`, 31 con l'alias `EloquentCollection`. Marco: «facciamo sempre
`use Illuminate\Database\Eloquent\Collection as EloquentCollection`». Come rendiamo la regola vera e stabile?

#### Decision Drivers

* Leggendo `Collection` in una firma o in un `@property` non si capisce quale delle due sia, né i metodi disponibili.
* Quando in un file servono entrambe, il nome nudo obbliga ad alias diversi caso per caso (`EloquentCollection`,
  `BaseCollection`, nomi qualificati) o a FQCN sparsi nei docblock.
* I generics PHPStan (`EloquentCollection<int, Model>` vs `Collection<int, mixed>`) devono dire il contratto vero.
* Pint (`fully_qualified_strict_types`) importa i FQCN scritti a mano con il nome nudo `Collection`: se quel nome è già
  la Eloquent, lo fa per la classe sbagliata o non può farlo.

#### Considered Options

* Lasciare libero il nome (stato attuale, misto).
* Importare sempre la Eloquent come `EloquentCollection`, con conversione di tutti i file e un test architetturale.

#### Decision Outcome

Chosen option: "sempre `EloquentCollection`", because rende esplicito il contratto in ogni file e lascia il nome
`Collection` alla Support Collection, che è quello che Laravel stesso intende col nome nudo.

Regole:

1. `use Illuminate\Database\Eloquent\Collection as EloquentCollection;` — mai senza alias, mai con un alias diverso.
2. Vale per codice e test di `Modules/*`, `Themes/*` e `app/`.
3. Conversione dei 119 file fatta col tokenizer PHP (identificatori e docblock, non i nomi qualificati): 533
   sostituzioni, nessun errore PHPStan nuovo (49 prima e dopo sugli stessi file, tutti preesistenti).

##### Consequences

* Good, because chi legge (persona o LLM) sa subito quale Collection ha in mano.
* Good, because `Collection` resta libero per la Support Collection: Pint ora può importare i FQCN scritti a mano.
* Bad, because un diff largo (119 file in 17 moduli/temi) che tocca solo nomi.

##### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Architecture/EloquentCollectionAliasTest.php`: nessun
  `use Illuminate\Database\Eloquent\Collection;` senza alias, né con un alias diverso da `EloquentCollection`.
* Story Xot `docs/stories/0201-eloquent-collection-alias.story.md`, issue #431.


<a id="0057-mode-change-mai-versionati-9bad17e5a8"></a>

## I mode change dei file (`100755 => 100644`) non si versionano mai, in nessun progetto

Fonte `adr/0057-mode-change-mai-versionati.md` · stato accepted

#### Context and Problem Statement

Un commit puo' contenere due cose diverse su un file: il contenuto e il modo (il bit di esecuzione, `100755` contro
`100644`). Quando un client committa i file di un albero i cui permessi sono cambiati (umask diversa, copia, checkout,
un tool che fa `chmod`), git registra un «mode change» per ogni file, senza che una riga di codice sia cambiata. E'
rumore: gonfia i diff, sporca la storia e, quando arriva da un altro albero, riscrive i modi di migliaia di file.

Misurato il 2026-12-15 sotto `/mnt/nas07/var/www/_bases`:

- **Il globale non basta.** `~/.gitconfig` ha `core.fileMode=false`, ma il config **locale** di un repo vince sul
  globale, e `git init` e `git clone` scrivono `filemode = true` in `.git/config` dopo aver sondato il filesystem (ext4:
  i permessi sono reali). Su 281 repository (radice, moduli, temi, `bashscripts`, progetti fratelli) 278 avevano il
  locale a `false` e **3 a `true`**: `base_passaparola_fila5`, `jarvis`, `tataele/plugins/kling-chatgpt-plugin`.
- **Il danno e' gia' in storia.** In `base_passaparola_fila5`, negli ultimi 400 commit, tre commit hanno versionato
  `100755 => 100644` su **14.417**, **3.693** e **870** file (due di Claude il 2026-11-17, uno `.` il 2026-11-21). In
  `laravel/Modules/Job` due commit `.` (2026-11-26 e 2026-11-30, 1 e 6 file). La radice di questo progetto e gli altri
  moduli: nessuno in storia (ultimi 400 commit).
- **Il rischio e' strutturale, in entrambi i versi.** Con `filemode=true` un `git add -A` committerebbe oggi i modi
  diversi dall'indice: la radice **1675 file** (tutti `100644 => 100755`: indice a 644, file su disco eseguibili;
  379 sotto `laravel/Modules`, 298 `laravel/config`, 212 `docs/rendicontazione/worklog`), `bashscripts` 994, `Themes/Zero` 86,
  `Modules/User` 28, `Xot` 9, `UI` 4. Non e' un errore di nessuno: indice e disco non concordano.
- **Gli hook non sono una strada.** `bashscripts/git/install-conflict-marker-hooks.sh` e' dichiarato «DEPRECATO: niente
  hook git nei progetti di Marco» perche' «creano solo rogne»: i controlli del progetto sono GitHub Actions.

Come si fa a non versionare mai un mode change, anche quando un clone nuovo nasce con `filemode = true`?

#### Decision Drivers

* **Regola dell'utente, senza eccezioni**: «non versionare i mode change mai in nessun progetto».
* **Il locale batte il globale**: una regola che vive solo in `~/.gitconfig` e' falsa per ogni clone fresco.
* **Niente hook git**: decisione gia' presa e documentata nel progetto.
* **Un controllo che vale anche dove la config non arriva**: un'altra macchina, un clone, una PR.
* **Nessuna riscrittura della storia**: forward-only, i commit gia' fatti restano.

#### Considered Options

* `core.fileMode=false` in ogni repo (locale) piu' un controllo in CI
* Hook `pre-commit` che rifiuta i mode change
* Forzare `core.fileMode=false` con `GIT_CONFIG_COUNT` nell'ambiente della macchina
* Normalizzare i modi nell'albero (`chmod` di massa)
* Solo `~/.gitconfig` globale (lo stato di prima)

#### Decision Outcome

Chosen option: "`core.fileMode=false` in ogni repo (locale) piu' un controllo in CI", because e' l'unica che rispetta
insieme «nessun hook», «il locale batte il globale» e «vale anche fuori da questa macchina»: la config impedisce che il
mode change nasca, la CI lo ferma se nasce comunque.

La decisione, in tre punti:

1. **Config**. In ogni repository, radice, moduli, temi, `bashscripts` e progetti fratelli, `git config --local
   core.fileMode` vale `false`. `git_config_setup` (`bashscripts/lib/custom.sh`) la imposta gia' nei flussi di sync; per
   un clone fuori dai sync si imposta a mano, subito dopo il clone.
2. **CI**. Il job `mode-change` di `.github/workflows/guard.yml` fallisce se la differenza tra la base e `HEAD` contiene
   un file **modificato** il cui modo e' cambiato. File nuovi e cancellati non contano.
3. **Nessun hook**, e nessun `git update-index --chmod` o `git add --chmod` per *cambiare* un modo. L'unico uso lecito
   e' riportare un file al modo che ha nella base, per far sparire un mode change entrato per errore.

##### Consequences

* Good, because un clone fresco, un agente o uno script di sync non possono piu' produrre rumore di permessi: la riga
  `filemode = true` non e' piu' un rischio dove la config e' a posto.
* Good, because la regola e' verificabile con un comando e con un job, non e' un impegno a parole.
* Good, because non tocca la storia: i commit di `base_passaparola_fila5` e `Job` restano, nessun `reset`.
* Bad, because con `core.fileMode=false` i file **nuovi** entrano a `100644`: uno script nuovo non e' eseguibile nel
  repo. Si lancia con `bash script.sh`, oppure l'eseguibilita' si da' al deploy (`chmod +x` nel passo di rilascio),
  non nel commit. Gli `100755` gia' nell'indice restano tali.
* Bad, because un mode change voluto (`deploy.sh` `100644 => 100755`, fatto il 2026-12-03 e il 2026-12-11) ora e'
  rifiutato dalla CI. E' la regola scelta, non un effetto collaterale; se un domani servisse un'eccezione, e' un ADR
  nuovo che supera questo.
* Neutral, because la CI di questo progetto oggi non produce segnale (fatturazione GitHub, non codice): finche' non
  riparte, la barriera reale e' la config.

##### Confirmation

Un comando di censimento, da lanciare dalla cartella che contiene i progetti:

```bash
/usr/bin/find . -maxdepth 6 \( -name vendor -o -name node_modules -o -name storage -o -name agent-worktrees \) -prune \
  -o -name .git \( -type d -o -type f \) -print | sed 's#/\.git$##' \
  | while IFS= read -r r; do git -C "$r" config --local --get core.fileMode || echo unset; done | sort | uniq -c
```

Esito atteso: una sola riga, `false`. Il 2026-12-15, dopo la correzione dei tre repo, 281 su 281.

La logica del job e' stata provata su un repo sintetico: segnala `100755 => 100644 run.sh` e tace su file nuovo `100755`,
file cancellato e modifica di solo contenuto. Il job **non e' stato eseguito su GitHub** (CI ferma per fatturazione).

#### Pros and Cons of the Options

##### `core.fileMode=false` in ogni repo (locale) piu' un controllo in CI

* Good, because agisce alla fonte e ha una seconda barriera indipendente dalla macchina.
* Good, because rispetta il «niente hook».
* Bad, because un clone nuovo parte con `filemode = true` finche' qualcuno non lo corregge (mitigato da
  `git_config_setup` e dalla CI).

##### Hook `pre-commit` che rifiuta i mode change

* Good, because blocca prima che il commit esista.
* Bad, because il progetto ha deciso di non avere hook git, e un hook vive in `.git/hooks`: non e' versionato e non
  arriva su un clone.

##### Forzare `core.fileMode=false` con `GIT_CONFIG_COUNT` nell'ambiente

* Good, because batte anche il config locale (scope «command line») e copre i clone nuovi di questa macchina.
* Bad, because modifica i dotfile dell'utente (`~/.profile`, `~/.zshrc`, `environment.d`) e non copre le altre macchine.
* Neutral, because resta l'opzione da prendere se la riga `filemode = true` ricomparisse anche con `git_config_setup`.

##### Normalizzare i modi nell'albero (`chmod` di massa)

* Bad, because cambia davvero i permessi dei file e sposta il problema invece di toglierlo.

##### Solo `~/.gitconfig` globale

* Bad, because era lo stato prima di questa decisione, ed e' proprio quello che ha lasciato passare i 19.000 mode change
  di `base_passaparola_fila5`: il locale lo scavalca.

#### More Information

Regola operativa: [docs/agenti-e-operazioni/rules/no-mode-changes-rule.md](../../../../../../docs/agenti-e-operazioni/rules/no-mode-changes-rule.md). Story:
[0360](../digests/stories-aperte.md). Wiki: `bashscripts/ai/wiki/rules/git-workflow.md`
(sezione «Mode change: mai versionati»).

Da rivedere se: (a) la riga `filemode = true` ricompare dopo i flussi di sync, e allora si valuta `GIT_CONFIG_COUNT`;
(b) serve un file eseguibile nel repo, e allora serve un ADR che superi questo.


<a id="0074-corpi-vuoti-sempre-su-piu-righe-623674d5fa"></a>

## I corpi vuoti si scrivono sempre su più righe, mai `{}` in coda alla firma

Fonte `adr/0074-corpi-vuoti-sempre-su-piu-righe.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "I corpi vuoti si scrivono sempre su più righe, mai `{}` in coda alla firma"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-16
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0074 corpo vuoto classe metodo costruttore {} su più righe Pint single_line_empty_body false leggibilità XotBaseDashboard"
~~~

</details>

#### Context and Problem Statement

Nei moduli molte classi sono vuote per scelta: estendono una base Xot e ereditano tutto
(`class Dashboard extends XotBaseDashboard {}`). Lo stesso vale per i costruttori con property promotion
(`public function __construct(private Foo $foo) {}`). Il 2026-12-16 erano 655 file con un corpo `{}` sulla riga
della firma. Marco: «non fare `class Dashboard extends XotBaseDashboard {}`, per dare leggibilità».

La forma compatta non nasce da una scelta del progetto: la produce Pint. Il preset `laravel` attiva la regola
php-cs-fixer `single_line_empty_body`, che riduce `{\n}` a `{}`. Nessun `pint.json` (root e 7 moduli) la spegneva,
quindi ogni `pint` riscriveva i corpi espansi a mano. Come rendere la regola vera e stabile?

#### Decision Drivers

* Leggendo il file si deve vedere subito dove la classe inizia e finisce, e che è vuota apposta; `{}` in coda a una
  firma lunga (extends + implements, o un costruttore con 5 dipendenze) si perde.
* Una sola forma per tutti i corpi: classe, interfaccia, trait, enum, metodo, costruttore.
* La regola non deve dipendere dalla memoria di chi scrive: il formatter deve produrla, un test deve verificarla.

#### Considered Options

1. Correggere a mano i 655 file e lasciare il preset com'è.
2. Spegnere `single_line_empty_body` in ogni `pint.json` e lasciare che Pint espanda i corpi.
3. Mettere un commento segnaposto (`// ...`) in ogni corpo vuoto, così Pint non lo collassa.

#### Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Opzione 2 + segnaposto canonico sulle classi: `"single_line_empty_body": false` nelle `rules` di
`laravel/pint.json` e di ogni `pint.json` di modulo o tema. Con la regola spenta, `braces_position` del preset
porta la graffa di apertura a capo e Pint espande da solo i `{}` esistenti.

**Perché `// ...` e non solo le graffe su più righe?** Una classe stub senza membri è un contratto di ereditarietà:
«qui non c'è logica locale, tutto viene dalla base Xot». Il segnaposto `// ...` lo rende evidente a colpo d'occhio
(UX per chi legge il file: non sembra un corpo dimenticato o un merge incompleto). Altri commenti morti
(`//`, `// inherits`, `// empty`) non contano: confondono e non sono la forma condivisa. Metodi e costruttori
con promotion restano `{` + `}` su due righe, senza segnaposto (il corpo vuoto lì è ovvio dalla firma).

```php
class Dashboard extends XotBaseDashboard
{
    // ...
}

public function __construct(private Foo $foo)
{
}
```

L'opzione 1 si romperebbe al primo `pint`. L'opzione 3 da sola (commento senza spegnere la regola) non copre i
metodi e lascia collassare i nuovi file; la si adotta solo per le classi, sopra la regola Pint.

##### Consequences

* Buono, perché la forma corretta la produce il formatter: chi lancia `pint` la ottiene senza pensarci.
* Buono, perché la stessa regola vale per i costruttori con promotion (stessa causa, stessa regola).
* Buono, perché `// ...` comunica l'intento (stub intenzionale) meglio di un corpo solo whitespace.
* Cattivo, perché la riformattazione una tantum tocca centinaia di file in 18 repo (solo spazi: nessun cambio di comportamento).
* Neutro: un nuovo `pint.json` di modulo o tema deve ripetere la riga; il gate lo segnala.

##### Confirmation

Gate `laravel/Modules/Xot/tests/Unit/Architecture/EmptyBodyMultilineTest.php`: ogni `pint.json` ha
`single_line_empty_body: false`, nessun file di moduli, temi o `app/` ha un corpo `{}` sulla riga della firma, ogni
classe/interfaccia/trait/enum senza membri ha esattamente `// ...` (non altri commenti). Esclusi: `tests/`,
heredoc/nowdoc (fixture). Story `0411` (Pint) + `0412` (placeholder UX).


<a id="0075-niente-migrazioni-add-update-fix-solo-create-owner-33acc9d2dc"></a>

## Niente migrazioni add_/update_/fix_: una sola create owner per tabella

Fonte `adr/0075-niente-migrazioni-add-update-fix-solo-create-owner.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Niente migrazioni add_/update_/fix_: una sola create owner per tabella, rigirata con timestamp nuovo"
type: decision
status: "accepted"
date: 2026-12-16
created: 2026-12-16
updated: 2026-12-16
decision-makers:
  - Marco
module: Xot
supersedes-partially: ./0004-one-model-one-migration.md
related:
  - ./0013-dati-sacri-migrazioni-e-test.md
  - ../../../User/docs/adr/0009-query-indexes-in-owner-create-migration.md
qmd: "ADR 0075 migrazioni add update fix vietate una create owner per tabella timestamp nuovo git mv tableCreate no-op tableUpdate hasColumn ensureIndexes gate MigrationsOnlyCreateOwnerTest dati sacri"
~~~

</details>

#### Context and Problem Statement

ADR 0004 ammetteva «successive migrazioni additive»; il wiki (`bashscripts/ai/wiki/rules/migrations.md`) le
vieta. Senza un test, nel 2026-12 si sono accumulati 22 file `add_/update_/fix_` (es.
`User/.../add_query_supporting_indexes.php`: 3 modelli in un file, nome non derivato da nessun modello), 2 file con
timestamp malformato e `down()` distruttivo (Sigma), e 33 tabelle con più `create` (copie invece di spostamenti).
`XotBaseMigration::getModelClass()` risolve il modello dal nome del file: un nome sbagliato rompe la risoluzione.

#### Decision Drivers

* Uno schema per tabella leggibile in un solo file (owner = modulo del modello).
* Dati sacri: tutto idempotente, mai drop, mai `migrate:fresh`/`--force`, nessun `down()` distruttivo.

#### Considered Options

1. Migrazioni separate per ogni modifica (Laravel standard).
2. Una create owner per tabella; ogni modifica la sposta (`git mv`) a un timestamp nuovo e aggiunge in
   `tableUpdate()` con guardie.

#### Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Opzione 2.

* Nome: `YYYY_MM_DD_NNNNNN_create_<tabella>_table.php`, tabella dal modello.
* Modifica: `git mv` (mai copia) a timestamp nuovo, docblock con il perché; `tableCreate()` (no-op se esiste) +
  `tableUpdate()` con `hasColumn()`/controllo tipo prima di `->change()` (mai restringere colonne con dati), indici
  con `ensureIndexes()`.
* Niente `down()` che droppa.
* `migrate --pretend` non valuta `hasTable`: mostra `create table` anche quando non verrà eseguito. Si verifica col
  run reale + `migrate:status` + conteggio righe prima/dopo.

##### Consequences

* Buono: lo schema di una tabella si legge in un file; il gate impedisce di ricadere.
* Costo: le 33 tabelle con più create vanno fuse (story 0413, fase 2); intanto il gate vieta duplicati nuovi.

##### Confirmation

`Modules/Xot/tests/Unit/Architecture/MigrationsOnlyCreateOwnerTest.php`: nomi solo `create_*_table` con timestamp
completo; nessuna tabella con più create oltre l'elenco del debito noto.


<a id="0077-xls-multi-sheet-by-column-27c3c0d1bc"></a>

## Export XLS: un foglio per valore di colonna (schede STI)

Fonte `adr/0077-xls-multi-sheet-by-column.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
module: Xot
title: "Export XLS multi-sheet — split per colonna (type scheda) riusabile"
type: decision
qmd: "ADR Xot 0045 ExportXlsSheetsByCollection sheetsByColumn WithMultipleSheets type scheda"
related:
  - ./0044-getxlsfields-mixed-contract.md
  - ./0043-design-for-reuse-owner-actions.md
  - ../../../Rating/docs/adr/0004-xls-one-sheet-per-worker-type.md
  - ../../../Rating/docs/stories/0105-xls-one-sheet-per-worker-type.story.md
  - ../../../../../docs/wiki/memories/xls-one-sheet-per-worker-type.md
~~~

</details>

#### Contesto

Le label/criteri rating dipendono da **anno × type**. Qualsiasi modulo scheda
(IR, Performance, Progressioni, …) che esporta una lista mista ha lo stesso
problema: un foglio unico sparge cataloghi diversi. Owner del canale export = Xot.

#### Driver della decisione

- Le intestazioni di colonna (`getXlsFields`, [0044](../../adr/0044-getxlsfields-mixed-contract.md)) dipendono dal type: un foglio per type le rende corrette.
- Riuso: la regola serve a ogni modulo scheda, quindi vive nell'owner del canale export ([0043](../../adr/0043-design-for-reuse-owner-actions.md)).
- Nessun costo per le liste con un solo type.

#### Alternative scartate

- **Foglio unico con colonne di tutti i type**: cataloghi mescolati, colonne vuote per meta' delle righe.
- **Split implementato in ogni Resource**: stessa logica duplicata in IR, Performance, Progressioni.

#### Decisione

- `ExportXlsSheetsByCollection` + `SheetsExport` + `TitledCollectionExport`
  (Maatwebsite `WithMultipleSheets`).
- `sheetsByColumn($rows, 'type', $fieldsFor)`: se ≥2 valori non vuoti → un
  foglio per valore; altrimenti `[]` e il chiamante resta su foglio unico.
- `ExportXlsAction` chiama `sheetsByColumn` su ogni lista; Resource thin:
  resta `getXlsFields($filters)` con `type.type` per foglio.
- Gap: canale nativo `export_xlsx` (`XotBaseExporter`) non ancora multi-sheet.

#### Conseguenze

- Un fix in Xot serve tutti i moduli scheda (design-for-reuse).
- Liste tipizzate / un solo type: zero overhead (foglio unico).
- Debito: `export_xlsx` (`XotBaseExporter`) resta a foglio unico finche' non adotta lo stesso split.

#### Conferma

- In revisione: un export misto che produce un foglio unico con piu' type si respinge con un rimando a questo ADR.

#### Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Actions/Export/ExportXlsSheetsByCollectionTest.php`: split per colonna e caso a foglio unico (`Modules/Xot/app/Actions/Export/ExportXlsSheetsByCollection.php`).


<a id="0084-dipendenze-vulnerabili-correggere-senza-deroghe-d4cc86b43f"></a>

## Dipendenze vulnerabili: correggere o sostituire, mai ignorare in modo permanente

Fonte `adr/0084-dipendenze-vulnerabili-correggere-senza-deroghe.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Dipendenze vulnerabili: correggere o sostituire, mai ignorare l'avviso in modo permanente"
type: decision
status: accepted
created: 2026-12-23
updated: 2026-12-23
module: Xot
decision-makers: [utente]
qmd: "ADR composer update security advisory openspout filament patch tcpdf html2pdf policy ignore-id"
related:
  - ./0081-un-repo-git-per-pacchetto-lock-ignorati-git-sotto-10mb.md
~~~

</details>

#### Contesto

`composer update -W` si ferma se una versione richiesta ha un avviso di sicurezza. Il 2026-12-23: `openspout` 4.x
(lettori XLSX/ODS, DoS; corretto solo in 5.x), richiesto `^4.23` da `filament/actions`; `tcpdf` 6.x (SSRF; corretto in
7.x), richiesto da `spipu/html2pdf`. L'utente ha chiesto una soluzione, non una deroga.

#### Driver della decisione

- L'utente vuole la falla corretta, non taciuta.
- PDF ed export XLSX devono continuare a funzionare.
- Un avviso ignorato in modo permanente non protegge più dai casi futuri dello stesso ID.

#### Alternative scartate

- `policy.advisories.ignore-id` permanente: scartata, l'avviso non bloccherebbe più nulla.
- Aggiornamento parziale di tutto tranne i due pacchetti (ripiego): funziona in prova, senza deroghe, ma lascia le falle.
- `tcpdf` 7 con alias inline: scartata, i font vanno generati a ogni installazione e i PDF non si generavano
  (`unable to read file: helvetica.json`).

#### Decisione

`openspout` 5 con patch a `filament/actions` (`laravel/patches/`, via `cweagans/composer-patches`); `spipu/html2pdf`
e `tcpdf` rimossi dal lock. Dettagli e prove: story `docs/stories/aggiornamento-composer-dipendenze-sicure.story.md`
del progetto.

#### Conseguenze

- Buono: `composer audit --locked` senza avvisi, nessuna deroga.
- Cattivo: la patch va ricontrollata a ogni aggiornamento di Filament e tolta quando supporta `openspout` 5.

#### Cosa sapere prima di rifarlo

- `composer update --dry-run` con il merge plugin può mostrare rimozioni false (qui 94, contro 1 reale): provare in una
  copia con `vendor/` e i pacchetti `path`.
- Un aggiornamento parziale (elenco di pacchetti, senza `-W`) lascia i bloccati alla versione del lock.

#### Conferma

`cd laravel && composer audit --locked` e generazione di un XLSX e di un PDF.
