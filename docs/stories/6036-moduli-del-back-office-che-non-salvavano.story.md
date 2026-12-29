---
created: 2026-12-25
document_type: story
title: "I moduli del back office salvano ciò che chiedono"
type: story
status: review
date: 2026-12-25
updated: 2026-12-29
module: Xot
related:
  - ../../../../../docs/wiki/backoffice-audit.md
qmd: "back office moduli form salvataggio 500 fillable colonna contatori menu permesso mancante sola lettura story"
---

# I moduli del back office salvano ciò che chiedono

Issue: quaeris-tv/base_quaeris_fila5#1315.

## Context and Problem Statement

I giri precedenti aprivano le pagine. Compilando e salvando davvero ogni modulo di ogni pannello sono usciti 81 campi
sbagliati: 15 davano errore 500 (la colonna non esiste), 66 sparivano in silenzio (colonna fuori da `$fillable`).
Inoltre i contatori del menu erano fermi al primo conteggio e un permesso fuori catalogo dava 500 invece di 403.
Come si correggono senza che tornino?

## Decision Drivers

- Un modulo che risponde "salvato" e scarta il valore è peggio di un errore.
- I dati sono sacri: nessuna colonna tolta, nessuna migrazione distruttiva.
- Un punto solo per ogni causa comune, non cento correzioni uguali.

## Considered Options

- Correggere solo i moduli che danno 500.
- Allineare ogni modulo al suo modello e mettere una guardia su tutti i pannelli.
- Aggiungere al database le colonne che i moduli chiedono.

## Decision Outcome

Chosen option: "allineare ogni modulo al suo modello e mettere una guardia su tutti i pannelli", because le colonne
mancanti erano resti di schemi vecchi: nessuno le legge.

- **Grafici**: `answer_value` e altri cinque campi tornano in `$fillable` (persi l'8/3/2026). Senza, un grafico Sì/No
  contava sempre la risposta "N". I colori si salvano anche dalla modifica aperta dalla dashboard.
- **Risorse di sistema**: `ReadOnlyResourceTrait` (extra, moduli, eventi, istantanee, notifiche,
  provider social, connessioni) e `NotCreatableResourceTrait` (contatti di notifica, media, file di traduzione, grafico
  senza rilevazione). La modifica di un modulo riscriveva `config/config.php` nel codice: chiusa.
- **Permessi**: `HasSpatiePermission::hasPermissionTo()` nega un permesso fuori catalogo e lo scrive nel log. Prima
  lanciava un'eccezione e la scheda "Grafici" di una rilevazione rispondeva 500 a gestore e operatore.
- **Contatori di menu**: stessa query della lista, quindi stesso perimetro, in cache cinque minuti per utente.
- **File JSON dei modelli**: `WriteJsonFileAction` li sostituisce in un colpo solo.
- **Temi di notifica**: il legame con la rilevazione non si cambia dal modulo; un numero libero avrebbe permesso di
  agganciare il mittente alla rilevazione di un altro gestore (rilievo della revisione indipendente).
- **Schede collegate** (relation manager): `XotBaseRelationManager` scriveva la risorsa madre in una proprietà statica
  della base, quindi la prima risolta valeva per tutte. Ora è una voce per classe. Le schede senza modulo proprio
  aprivano quello della risorsa madre: «Nuovo» nel registro accessi mostrava il modulo utente, password compresa.
- **Impostazioni**: un campo svuotato finiva come `null` nella configurazione del tenant e la Data falliva a ogni
  lettura; dalla pagina Password bastava questo a bloccare la policy per tutti. `DropNullsForRequiredPropertiesAction`
  fa valere il predefinito.
- **Altro**: creazione del gestore con MySQL in modo stretto, modifica di una rilevazione col questionario mancante,
  ricerca e ordinamento utenti, esportazione utenti (il pulsante non aveva esportatore).

### Consequences

- Good, because `ResourceFormFieldsAreSavedTest` fallisce se un campo di un modulo non si può salvare, in ogni pannello.
- Bad, because la guardia controlla i nomi dei campi, non che ogni valore sia accettato dal database.
- Neutral, because `CountAction` e `UpdateCountAction` restano, senza più chiamanti di produzione.

### Confirmation

`Quaeris/tests/Feature/Filament/ResourceFormFieldsAreSavedTest.php`,
`Quaeris/tests/Feature/Filament/BackofficeFormsSaveTest.php`,
`User/tests/Feature/HasSpatiePermissionAutoCreateTest.php`,
`User/tests/Unit/Datas/ConfigDataSurvivesEmptyFieldsTest.php`,
`Xot/tests/Feature/Filament/XotBaseResourceCoverageTest.php`. PHPStan `level: max` sui file toccati, senza eccezioni.

## Acceptance Criteria

- [x] Nessun campo di un modulo di risorsa senza colonna o fuori da `$fillable`.
- [x] Nessuna voce di menu porta a 403, 404 o 500 per gestore, operatore, supervisore e lettore del pannello Quaeris.
- [ ] Collaudo sul database vero, con un questionario LimeSurvey collegato.
- [x] La guardia copre anche relation manager e pagine `Manage*`.
- [ ] Una rilevazione creata dalla scheda del gestore non passa dai controlli Viveracqua di `CreateSurveyPdf`.

## Esito

Prova su database usa-e-getta con dati sintetici, non in produzione. Il database LimeSurvey non era disponibile: creazione
e modifica di una rilevazione con questionario scelto restano da provare dal vero.

PHPStan sui file toccati: 0 errori. Suite verdi: Chart, Gdpr, Geo, Lang, Limesurvey, Activity, Job. Restano rossi già
presenti e non di questa story: guardie di Xot su documenti e migrazioni, `EnvWidgetTest`, due prove di
`OauthClientCanBeCreatedTest` su pagine ritirate, due di Tenant che scrivono in `/tmp`. Le suite complete di Quaeris non
sono concluse; eseguiti `Feature/Filament` e `Unit/Filament`.

### Creazione del tenant segnalata dalla produzione (29/12)

`/user/admin/tenants/create` rispondeva 500: `Table '….tenants' doesn't exist`, su
`select count(*) … from tenants where name = …`. E' il difetto gia' corretto qui: `CustomerForm` controllava nome e slug
su `tenants` nella connessione predefinita, mentre il tenant del progetto e' `Customer` (`customers`, connessione
`quaeris_data`). La produzione gira su una versione precedente a questa correzione.

Mancava la prova su quella pagina: `BackofficeFormsSaveTest` creava il gestore solo da `CreateCustomer`. Aggiunti due casi
su `CreateTenant` (creazione, nome gia' usato). Col modulo di prima falliscono entrambi con lo stesso errore SQL della
produzione. Su `dev` ne hanno trovato un secondo, nato dall'unione del 29/12 e corretto nella story
[6292](../../../../../docs/progetto/stories/6292-allineamento-radice-moduli-e-tema-con-unione-a-tre-vie.story.md).
