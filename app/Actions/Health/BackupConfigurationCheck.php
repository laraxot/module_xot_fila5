<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Modules\Tenant\Actions\GetTenantNameAction;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

use function Safe\base64_decode;
use function Safe\inet_ntop;
use function Safe\inet_pton;
use function Safe\parse_url;
use function Safe\preg_match;
use function Safe\preg_replace;
use function Safe\realpath as safeRealpath;
use function Safe\scandir;

/**
 * Controllo di salute: il backup e' configurato in modo che serva davvero (REQ-31/32,
 * module_quaeris_fila5#73).
 *
 * Senza questo, la configurazione sbagliata sembra a posto: `backup:run` riesce e `backup:monitor`
 * dice «sano» anche se l'archivio sta sullo stesso server che deve proteggere, non e' cifrato, o se
 * gli allarmi vanno a un indirizzo segnaposto. Legge solo la configurazione (nessun accesso al disco
 * ne' al database), e vale solo in produzione: in sviluppo il disco locale e' la scelta giusta.
 *
 * Il controllo gira dove gira il backup, cioe' nello scheduler da console, dove il tenant si risolve da
 * `APP_URL` (non c'e' una richiesta con un host). Le connessioni `user` e `limesurvey` le definisce il
 * tenant (`config/<tld>/<tenant>/database.php`); se non lo fa, `TenantServiceProvider` ne crea una
 * copia della default, e il backup salverebbe due volte lo stesso database. Se `APP_URL` non
 * corrisponde a nessun tenant vale quello di fallback, `localhost`: e' l'errore che questo
 * controllo porta fuori prima della mattina in cui serve ripristinare.
 *
 * Secondo giro #73 (QA avversaria: backup che sembra vero ma non ripristina o non
 * conserva): il controllo ora rifiuta anche retention sotto i 24 mesi o con tetto di
 * spazio che cancella prima, strategia di pulizia ignota, monitor assente/di altro
 * nome/su altri dischi o con eta' massima oltre l'RPO di 24 ore, destinazione o
 * sorgenti vuote, database richiesti (`mysql`, `user`, `limesurvey`) fuori dal
 * backup, archivio non verificato o non cifrato, backup parziale tollerato
 * (`continue_on_failure`), disco S3 fuori UE o senza bucket/credenziali, endpoint
 * in chiaro, disco pubblico e allarmi che non recapita nessuno. Resta un controllo
 * di configurazione: non prova che un backup esista o si ripristini — primo backup
 * di produzione e restore provato sono evidenze operative (#73/#170), non codice.
 *
 * Terzo giro #73 (QA avversaria): chiusi i via libera falsi rimasti — cifratura ignota o
 * debole (`banana`, `aes128`) e AES-256 non disponibile in libzip, password/bucket/
 * credenziali placeholder, endpoint che contraddice la regione UE dichiarata, sorgenti
 * escluse dalle stesse `exclude` o directory illeggibili ignorate in silenzio, tre
 * connessioni sullo stesso database fisico (anche via `DB_URL`, che scavalca host e
 * database dichiarati), allarmi su mailer `log`/`array` o mittente di esempio, un secondo
 * monitor con eta' larga nascosto dietro il primo. La conservazione si misura sul totale
 * consecutivo `keep_all + keep_daily` (i periodi DefaultStrategy sono consecutivi) e i
 * messaggi riportano il valore misurato. I test del secondo giro che aspettavano questi
 * messaggi non erano mai stati visti verdi da un runner: ora girano.
 *
 * Quarto giro #73 (QA avversaria): endpoint locale/privato/IP o globale AWS con regione
 * UE dichiarata, visibility pubblica con maiuscole, `throw=false` che ingoia gli errori
 * di scrittura, password corta o uguale al segreto S3 (custodita fuori dal bucket solo
 * a parole), mailer ignoto o con transport `log` travestito da smtp e failover che
 * ripiega su log, alias loopback dello stesso database, username vuoto, exclude dentro
 * le sorgenti (tranne la temporary_directory), `.env` tra le sorgenti, follow_links,
 * destinazione duplicata o stesso bucket due volte, tenant fallback con maiuscole e
 * APP_ENV=prod (non e' production per Laravel: il check diceva ok senza guardare).
 * Percentuale invariata: bucket, password fuori dal bucket, primo backup e restore
 * restano evidenze esterne.
 *
 * Quinto giro #73 (QA avversaria): alias di ambiente/tenant (Production, prod-eu,
 * live, 127.0.0.2), sorgenti root/base/public/traversal/symlink che includono .env,
 * disco locale ammesso ma con root pubblica o dentro le sorgenti, endpoint
 * loopback travestito (localhost., IP ottale/decimale/esadecimale) o con query,
 * visibility ignota, ACL pubblica, throw non vero, password ripetuta o uguale a
 * quella del database, credenziali DB assenti, unix_socket e varianti read/write
 * che scavalcano host/database dichiarati, DB_URL con porta di default o query
 * socket/SSL, monitor con eta' NAN e notifiche senza notifiable. Percentuale
 * invariata: le evidenze esterne restano quelle del quarto giro.
 *
 * Sesto giro #73 (QA avversaria): temporary_directory che copre una sorgente
 * ed e' esclusa svuotava il backup dei file in silenzio; una sorgente
 * relativa (`.`, `..`) non dichiara dove sta e puo' essere la base; DB_URL
 * senza username/password o con schema di un altro driver scavalca le
 * credenziali dichiarate a fianco; la password dell'archivio uguale a quella
 * della variante read/write non e' custodita fuori; regione UE inventata
 * (`eu-west-99`), endpoint su dominio locale e stesso bucket con regione
 * dichiarata diversa non provano una seconda copia in UE. Percentuale
 * invariata: bucket, primo backup e restore restano evidenze esterne.
 *
 * D41 (#73, QA avversaria): retention reale sotto i pavimenti decisi
 * (keep_all/settimanali/annuali), nome backup traversal e monitor senza
 * MaximumStorageInMegabytes passavano: il dichiarato (continuity) non e'
 * il reale. Bucket UE, password fuori dal bucket, primo backup e restore
 * provato restano evidenze esterne.
 */
final class BackupConfigurationCheck extends Check
{
    /** Database con dati che il backup deve contenere (REQ-31/32). */
    /** @var list<string> */
    private const array REQUIRED_DATABASES = ['mysql', 'user', 'limesurvey'];

    private const string DEFAULT_STRATEGY = 'Spatie\\Backup\\Tasks\\Cleanup\\Strategies\\DefaultStrategy';

    private const string MAXIMUM_AGE_CHECK = 'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumAgeInDays';

    private const string MAXIMUM_STORAGE_CHECK = 'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumStorageInMegabytes';

    /** @var list<string> */
    private const array FAILURE_NOTIFICATIONS = [
        'Spatie\\Backup\\Notifications\\Notifications\\BackupHasFailedNotification',
        'Spatie\\Backup\\Notifications\\Notifications\\UnhealthyBackupWasFoundNotification',
        'Spatie\\Backup\\Notifications\\Notifications\\CleanupHasFailedNotification',
    ];

    public function run(): Result
    {
        $result = Result::make();

        if (! app()->isProduction()) {
            // APP_ENV=prod/preprod sembra produzione e non lo e' per Laravel: dire ok
            // senza controllare niente e' il via libera falso peggiore.
            $env = mb_strtolower(trim((string) app()->environment()));
            if (preg_match('/(^|[-_.])(prod|production|live|prd)([-_.]|\d|$)|^preprod/', $env) === 1) {
                return $result->shortSummary('APP_ENV non produzione')
                    ->failed('Backup mal configurato: APP_ENV='.$env.' non e\' production, quindi questo controllo non gira: correggere APP_ENV in production.');
            }

            return $result->shortSummary('non produzione')->ok();
        }

        $problems = [
<<<<<<< .merge_file_THG73b
            ...$this->unknownKeyProblems(),
            ...$this->scalarValueProblems(),
=======
>>>>>>> .merge_file_PUnapE
            ...$this->tenantProblems(),
            ...$this->sourceProblems(),
            ...$this->connectionProblems(),
            ...$this->diskProblems(),
            ...$this->archiveProblems(),
            ...$this->retentionProblems(),
            ...$this->monitorProblems(),
            ...$this->alertProblems(),
        ];
        if ($problems === []) {
            return $result->shortSummary('ok')->ok();
        }

        return $result->shortSummary(\count($problems).' problemi')->failed('Backup mal configurato: '.implode('; ', $problems).'.');
    }

    /**
     * D208: una chiave config ignota accanto a quella buona
     * (encription, disk/database al singolare, includes, too) non
     * la legge ne' il runtime ne' questo controllo: la
     * configurazione dichiarata sembrava quella verificata, come
     * una voce morta dentro una lista. Le sezioni sono quelle
     * chiuse di spatie/laravel-backup v10 e di questo controllo;
     * le mappe aperte (notifiche per classe, health check per
     * classe) restano aperte.
     *
     * @return list<string>
     */
    private function unknownKeyProblems(): array
    {
        $config = config('backup');
        if (! \is_array($config)) {
            return [];
        }
        $sections = [
            '' => ['allow_local_disk', 'backup', 'notifications', 'log_channel', 'monitor_backups', 'cleanup'],
            'backup' => ['name', 'source', 'database_dump_compressor', 'database_dump_file_timestamp_format', 'database_dump_filename_base', 'database_dump_file_extension', 'destination', 'temporary_directory', 'password', 'encryption', 'verify_backup', 'tries', 'retry_delay'],
            'backup.source' => ['files', 'databases'],
            'backup.source.files' => ['include', 'exclude', 'follow_links', 'ignore_unreadable_directories', 'relative_path'],
            'backup.destination' => ['compression_method', 'compression_level', 'filename_prefix', 'disks', 'continue_on_failure'],
            'notifications' => ['notifications', 'notifiable', 'mail', 'slack', 'discord', 'webhook'],
            'notifications.mail' => ['to', 'from'],
            'notifications.mail.from' => ['address', 'name'],
            'notifications.slack' => ['webhook_url', 'channel', 'username', 'icon'],
            'notifications.discord' => ['webhook_url', 'username', 'avatar_url'],
            'notifications.webhook' => ['url'],
            'cleanup' => ['strategy', 'default_strategy', 'tries', 'retry_delay'],
            'cleanup.default_strategy' => ['keep_all_backups_for_days', 'keep_daily_backups_for_days', 'keep_weekly_backups_for_weeks', 'keep_monthly_backups_for_months', 'keep_yearly_backups_for_years', 'delete_oldest_backups_when_using_more_megabytes_than'],
        ];
        $unknown = [];
        foreach ($sections as $path => $allowed) {
            $section = $config;
            foreach ($path === '' ? [] : explode('.', $path) as $key) {
                $section = \is_array($section) ? ($section[$key] ?? null) : null;
            }
            if (! \is_array($section)) {
                continue;
            }
            foreach (array_keys($section) as $key) {
                if (! \in_array($key, $allowed, true)) {
                    $unknown[] = 'backup'.($path === '' ? '' : '.'.$path).'.'.$key;
                }
            }
        }
        $monitors = $config['monitor_backups'] ?? null;
        if (\is_array($monitors)) {
            foreach ($monitors as $monitor) {
                if (! \is_array($monitor)) {
                    return ['voci del monitor del backup malformate (backup.monitor_backups): una voce non leggibile accanto a quella buona non viene guardata da nessuno'];
                }
                foreach (array_keys($monitor) as $key) {
                    if (! \in_array($key, ['name', 'disks', 'health_checks'], true)) {
                        $unknown[] = 'backup.monitor_backups.'.$key;
                    }
                }
            }
        }
        if ($unknown === []) {
            return [];
        }

        return ['chiavi di configurazione del backup non riconosciute ('.implode(', ', $unknown).'): una chiave scritta male accanto a quella buona non viene letta da nessuno, la configurazione dichiarata non e\' quella verificata'];
    }

    /**
     * D212: chiavi note (D208 le riconosce) con valori mai
     * verificati: tries 0 o stringa, retry_delay negativo,
     * compressione ignota o fuori scala, prefissi e nomi dump con
     * traversal o separatori, timestamp_format con separatori o
     * senza token di data, compressore che non e' una classe,
     * relative_path che non e' una directory assoluta esistente,
     * log_channel ignoto o nullo. Dichiarati e mai letti da
     * questo controllo: la configurazione sembrava verificata.
     *
     * @return list<string>
     */
    private function scalarValueProblems(): array
    {
        $config = config('backup');
        if (! \is_array($config)) {
            return [];
        }
        $invalid = [];
        $present = static function (array $section, string $key): bool {
            return \array_key_exists($key, $section);
        };
        $section = static function (mixed $value): array {
            return \is_array($value) ? $value : [];
        };
        $backup = $section($config['backup'] ?? null);
        $cleanup = $section($config['cleanup'] ?? null);
        $destination = $section($backup['destination'] ?? null);
        $files = $section($section($backup['source'] ?? null)['files'] ?? null);

        if ($present($config, 'allow_local_disk') && ! \is_bool($config['allow_local_disk'])) {
            $invalid[] = 'backup.allow_local_disk';
        }
        foreach (['backup' => $backup, 'cleanup' => $cleanup] as $name => $part) {
            if ($present($part, 'tries') && (! \is_int($part['tries']) || $part['tries'] < 1)) {
                $invalid[] = "backup.{$name}.tries";
            }
            if ($present($part, 'retry_delay') && (! \is_int($part['retry_delay']) || $part['retry_delay'] < 0)) {
                $invalid[] = "backup.{$name}.retry_delay";
            }
        }
        if ($present($destination, 'compression_method')
            && ! \in_array($destination['compression_method'], [-1, 8, 12, 14, 93, 95], true)) {
            $invalid[] = 'backup.backup.destination.compression_method';
        }
        if ($present($destination, 'compression_level')
            && (! \is_int($destination['compression_level'])
                || $destination['compression_level'] < -1 || $destination['compression_level'] > 9)) {
            $invalid[] = 'backup.backup.destination.compression_level';
        }
        $filenamePart = static function (mixed $value, bool $allowEmpty): bool {
            return \is_string($value)
                && ($allowEmpty || $value !== '')
                && trim($value) === $value
                && ! \in_array($value, ['.', '..'], true)
                && ! str_contains($value, '/') && ! str_contains($value, '\\')
                && preg_match('/[\p{Cc}\p{Cf}]/u', $value) !== 1;
        };
        if ($present($destination, 'filename_prefix')
            && ! $filenamePart($destination['filename_prefix'], true)) {
            $invalid[] = 'backup.backup.destination.filename_prefix';
        }
        if ($present($backup, 'database_dump_filename_base')
            && ! $filenamePart($backup['database_dump_filename_base'], false)) {
            $invalid[] = 'backup.backup.database_dump_filename_base';
        }
        if ($present($backup, 'database_dump_file_extension')
            && ! $filenamePart($backup['database_dump_file_extension'], true)) {
            $invalid[] = 'backup.backup.database_dump_file_extension';
        }
        $timestampFormat = $backup['database_dump_file_timestamp_format'] ?? null;
        if ($present($backup, 'database_dump_file_timestamp_format')
            && $timestampFormat !== null
            && (! $filenamePart($timestampFormat, false)
                || ! \is_string($timestampFormat)
                || preg_match('/[YymdHis]/', $timestampFormat) !== 1)) {
            $invalid[] = 'backup.backup.database_dump_file_timestamp_format';
        }
        if ($present($backup, 'database_dump_compressor')
            && $backup['database_dump_compressor'] !== null
            && (! \is_string($backup['database_dump_compressor'])
                || preg_match('/\A\\\\?[A-Z][A-Za-z0-9_]*(\\\\[A-Z][A-Za-z0-9_]*)+\z/', $backup['database_dump_compressor']) !== 1)) {
            $invalid[] = 'backup.backup.database_dump_compressor';
        }
        if ($present($files, 'relative_path')
            && (! \is_string($files['relative_path'])
                || ! str_starts_with($files['relative_path'], '/')
                || $this->normalizePath($files['relative_path']) === '/'
                || ! is_dir($files['relative_path']))) {
            $invalid[] = 'backup.backup.source.files.relative_path';
        }
        if ($present($config, 'log_channel') && $config['log_channel'] !== null) {
            $channels = config('logging.channels');
            if (! \is_string($config['log_channel'])
                || $config['log_channel'] === 'null'
                || ! \is_array($channels)
                || ! \array_key_exists($config['log_channel'], $channels)) {
                $invalid[] = 'backup.log_channel';
            }
        }
        if ($invalid === []) {
            return [];
        }

        return ['valori di configurazione del backup non validi ('.implode(', ', $invalid).'): chiavi note con valori mai verificati, la configurazione dichiarata non e\' quella che gira'];
    }

    /**
     * @return list<string>
     */
    private function tenantProblems(): array
    {
        if (! class_exists(GetTenantNameAction::class)) {
            return [];
        }

        $tenant = mb_strtolower(trim((string) app(GetTenantNameAction::class)->execute()));
        $tenantHost = $this->normalizeHost(explode('/', $tenant)[0]);

        return $tenantHost === 'localhost' || $tenant === '' || $this->isPlaceholder($tenant)
            ? ['il tenant risolto da APP_URL in console e\' quello di fallback «localhost»: il backup salverebbe i database sbagliati (APP_URL)']
            : [];
    }

    /** Un file .env (anche annidato, mai seguendo symlink) dentro la sorgente. */
    private function sourceContainsEnvFile(string $directory): bool
    {
        $stack = [$directory];
        while ($stack !== []) {
            $current = array_pop($stack);
            try {
                $entries = scandir($current);
            } catch (\Throwable) {
                continue;
            }
            foreach ($entries as $entry) {
                if (! \is_string($entry) || $entry === '.' || $entry === '..') {
                    continue;
                }
                $path = $current.'/'.$entry;
                if (is_dir($path) && ! is_link($path)) {
                    $stack[] = $path;
                } elseif (is_file($path)
                    && preg_match('/^(\.env(\..*)?|[^.]+\.env(\..*)?|env\.(production|prod|local|staging|stage|testing|test|dev|live)(\..*)?)$/i', $entry) === 1
                    && preg_match('/\.example$/i', $entry) !== 1) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Sorgenti: un backup di niente, o senza le risposte dei questionari, sembra sano.
     *
     * @return list<string>
     */
    private function sourceProblems(): array
    {
        $problems = [];
        // D192: come le destinazioni (D185), una voce malformata
        // nelle liste sorgenti non si filtra via in silenzio: la
        // lista dichiarata non e' quella verificata.
<<<<<<< .merge_file_THG73b
        // D200: strings() ripuliva gli spazi ai bordi e il
        // controllo vedeva «mysql» dove il runtime cerca
        // « mysql »; anche il doppione esatto e' dichiarazione
        // ambigua, non una seconda voce.
=======
>>>>>>> .merge_file_PUnapE
        foreach ([
            config('backup.backup.source.databases'),
            config('backup.backup.source.files.include'),
            config('backup.backup.source.files.exclude'),
        ] as $rawList) {
<<<<<<< .merge_file_THG73b
            if ($rawList !== null && $this->malformedStringList($rawList)) {
                $problems[] = 'liste sorgenti del backup non valide (backup.source): ogni voce deve essere una stringa non vuota, senza spazi ai bordi o doppioni';
=======
            if ($rawList !== null
                && (! \is_array($rawList) || \count($rawList) !== \count($this->strings($rawList)))) {
                $problems[] = 'liste sorgenti del backup non valide (backup.source): ogni voce deve essere una stringa non vuota';
>>>>>>> .merge_file_PUnapE
                break;
            }
        }
        $databases = $this->strings(config('backup.backup.source.databases'));
        if ($databases === []) {
            $problems[] = 'nessun database nel backup (backup.source.databases vuota)';
        }
        $missing = array_values(array_diff(self::REQUIRED_DATABASES, $databases));
        if ($missing !== []) {
            $problems[] = 'database richiesti fuori dal backup: '.implode(', ', $missing).' (le risposte e gli utenti devono stare nel backup)';
        }
        if (\count($databases) !== \count(array_unique($databases))) {
            $problems[] = 'database duplicati nel backup (backup.source.databases)';
        }
        $include = $this->strings(config('backup.backup.source.files.include'));
        if ($include === []) {
            $problems[] = 'nessun file nel backup (backup.source.files.include vuota)';
        }
        $normalizedIncludes = array_map(fn (string $path): string => $this->normalizePath($path), $include);
        if (\count($normalizedIncludes) !== \count(array_unique($normalizedIncludes))) {
            $problems[] = 'sorgenti del backup duplicate con alias di percorso (backup.source.files.include): la stessa sorgente due volte non e\' una seconda sorgente';
        }
        foreach ($include as $index => $included) {
            $normalized = $normalizedIncludes[$index];
            if (! str_starts_with(trim($included), '/')) {
                // Relativa alla cwd dello scheduler: `.` o `..` possono essere
                // la base dell'applicazione senza dichiararlo (sesto giro).
                $problems[] = 'una sorgente del backup e\' un percorso relativo (backup.source.files.include): va dichiarata assoluta, altrimenti non si sa cosa entra nell\'archivio';
                break;
            }
            // Root, base dell'applicazione e public includono .env, codice e file
            // serviti dal web: una sorgente cosi' non e' «solo i dati».
            if ($normalized === '/' || $this->isPathWithin($this->normalizePath(base_path()), $normalized)
                || $normalized === $this->normalizePath(public_path())
                || ($this->isPathWithin($normalized, $this->normalizePath(public_path()))
                    && ! $this->isPathWithin($normalized, $this->normalizePath(public_path('uploads'))))) {
                $problems[] = 'una sorgente del backup e\' la root, la base dell\'applicazione o la cartella public (backup.source.files.include): includerebbe .env e file serviti dal web';
                break;
            }
            if (is_link($included)) {
                $problems[] = 'una sorgente del backup e\' un symlink (backup.source.files.include): con follow_links=false puo\' restare fuori o puntare altrove, dichiarare il percorso reale';
                break;
            }
            // Cluster BD: una sorgente inesistente e' un backup di niente
            // dichiarato sano; un file env con nome rovesciato dentro la
            // sorgente (production.env, env.production) e' un .env.
            if (! file_exists($normalized)) {
                $problems[] = 'una sorgente del backup e\' inesistente (backup.source.files.include): il backup dei file sarebbe vuoto o fallirebbe in silenzio';
                break;
            }
            // Quindicesimo giro cluster EB #73: anche un .env in una
            // sottocartella della sorgente entra nell'archivio; la
            // scansione del solo primo livello lo lasciava passare.
            if (is_dir($normalized) && $this->sourceContainsEnvFile($normalized)) {
                $problems[] = 'una sorgente del backup contiene un file .env (backup.source.files.include): i segreti non vanno nell\'archivio';
                break;
            }
        }
        $temporaryRaw = config('backup.backup.temporary_directory');
        if (\is_string($temporaryRaw) && trim($temporaryRaw) !== '' && ! str_starts_with(trim($temporaryRaw), '/')) {
            // Quindicesimo giro cluster EB #73: relativa alla cwd dello
            // scheduler, "public/backup-temp" serve i dump dal web
            // senza dichiararlo, come le sorgenti relative.
            $problems[] = 'la temporary_directory e\' un percorso relativo (backup.temporary_directory): va dichiarata assoluta, altrimenti i dump in lavorazione possono finire in public';
        }
        $temporary = \is_string($temporaryRaw) ? $this->normalizePath($temporaryRaw) : '';
        $excludes = $this->strings(config('backup.backup.source.files.exclude'));
        foreach ($excludes as $excluded) {
            $excludedPath = $this->normalizePath($excluded);
            // L'unica exclude dentro una sorgente ammessa e' la temporary_directory:
            // li' stanno i dump in lavorazione, non i dati. Ogni altra sottocartella
            // esclusa e' un backup parziale in silenzio.
            if ($temporary !== '' && ($excludedPath === $temporary || str_starts_with($excludedPath, $temporary.'/'))) {
                continue;
            }
            foreach ($include as $included) {
                $includedPath = $this->normalizePath($included);
                if ($excludedPath !== '' && ($includedPath === $excludedPath
                    || str_starts_with($includedPath, $excludedPath.'/')
                    || str_starts_with($excludedPath, $includedPath.'/'))) {
                    $problems[] = 'una sorgente del backup e\' esclusa dalle stesse exclude (backup.source.files): i file non entrano nell\'archivio';
                    break 2;
                }
            }
        }
        foreach ($include as $included) {
            if (preg_match('/(^|\/)(\.env(\.[^\/]*)?|[^\/]+\.env(\.[^\/]*)?|env\.(production|prod|local|staging|stage|testing|test|dev|live)(\.[^\/]*)?)$/i', rtrim(trim($included), '/')) === 1
                && preg_match('/\.example$/i', rtrim(trim($included), '/')) !== 1) {
                $problems[] = 'il file .env e\' tra le sorgenti del backup (backup.source.files.include): i segreti non vanno nell\'archivio';
                break;
            }
        }
        // D90 (#169): solo false vero dichiara la forma sicura, come
        // verify_backup. 1/'true'/'false'/0/assente sono forme
        // equivalenti o ignote che il controllo ===true lasciava
        // passare in silenzio.
        if (config('backup.backup.source.files.follow_links') !== false) {
            $problems[] = 'follow_links deve essere false: seguire i symlink fuori dalle sorgenti dichiarate (backup.source.files) puo\' includere altro o girare in tondo';
        }
        if ($temporary !== '' && ($temporary === '/'
            || $this->isPathWithin($temporary, $this->normalizePath(public_path())))) {
            $problems[] = 'la temporary_directory sta nella cartella public o nella root: i dump in lavorazione sarebbero serviti dal web (backup.temporary_directory)';
        }
        if ($temporary !== '') {
            foreach ($include as $included) {
                $includedPath = $this->normalizePath($included);
                $tempInside = $temporary === $includedPath || str_starts_with($temporary, $includedPath.'/');
                $tempExcluded = false;
                foreach ($excludes as $excluded) {
                    $excludedPath = $this->normalizePath($excluded);
                    if ($temporary === $excludedPath || str_starts_with($temporary, $excludedPath.'/')) {
                        $tempExcluded = true;
                    }
                }
                if ($tempInside && ! $tempExcluded) {
                    $problems[] = 'la temporary_directory sta dentro una sorgente e non e\' esclusa: i dump in lavorazione finiscono nell\'archivio (backup.temporary_directory)';
                    break;
                }
                if ($tempExcluded && $this->isPathWithin($includedPath, $temporary)) {
                    // L'exclude della temporary e' ammessa solo per la
                    // sottocartella dei dump: se la temporary copre la
                    // sorgente, escluderla svuota il backup dei file.
                    $problems[] = 'la temporary_directory copre una sorgente del backup ed e\' esclusa: i file non entrano nell\'archivio (backup.temporary_directory)';
                    break;
                }
            }
        }
        if (config('backup.backup.source.files.ignore_unreadable_directories') !== false) {
            $problems[] = 'ignore_unreadable_directories deve essere false: le directory illeggibili ignorate in silenzio sono un backup parziale senza sintomo';
        }
        $name = config('backup.backup.name');
        if (! \is_string($name) || trim($name) === '') {
            $problems[] = 'nome del backup vuoto (backup.name): il monitor non sa cosa guardare';
        } elseif ($this->isPlaceholder($name)) {
            $problems[] = 'nome del backup placeholder non sostituito (backup.name/APP_NAME): il monitor guarda un nome che non esiste';
        } elseif (trim($name) !== $name || \in_array(trim($name), ['.', '..'], true)
            || str_contains($name, '/') || str_contains($name, '\\')
            || preg_match('/[\p{Cc}\p{Cf}]/u', $name) === 1 || \strlen($name) > 100) {
            // D41 (#73): il nome e' la cartella sul disco di destinazione.
            // `../fuori`, separatori o controlli non sono un nome anche se
            // il monitor li ripete uguali: l'archivio finirebbe fuori dal
            // perimetro che il monitor guarda.
            $problems[] = 'nome del backup non valido (backup.name/APP_NAME): separatori, traversal o controlli non sono un nome di cartella sul disco';
        }

        return $problems;
    }

    /**
     * Connessioni richieste: credenziali presenti, niente socket o varianti
     * read/write che scavalcano host/database dichiarati, identita' fisica
     * distinta (alias loopback, porta di default e DB_URL inclusi).
     *
     * @return list<string>
     */
    private function connectionProblems(): array
    {
        $problems = [];
        $identities = [];
        foreach ($this->strings(config('backup.backup.source.databases')) as $connection) {
            $config = config("database.connections.{$connection}");
            if (! \is_array($config)) {
                $problems[] = "la connessione «{$connection}» del backup non e' configurata";

                continue;
            }
            $driver = \is_string($config['driver'] ?? null) ? mb_strtolower(trim($config['driver'])) : '';
            if (! \in_array($driver, ['mysql', 'mariadb'], true)) {
                $problems[] = "la connessione «{$connection}» del backup usa il driver «{$driver}», non verificato per il dump dei database richiesti";

                continue;
<<<<<<< .merge_file_THG73b
            }

            // Base + varianti read/write: Laravel le fonde sopra la base, quindi
            // un database/username/socket dichiarato li' scavalca la dichiarazione.
            $variants = $this->connectionVariants($config);

            $usernames = [];
            $passwords = [];
            foreach ($variants as $variant) {
                if (\array_key_exists('username', $variant)) {
                    $usernames[] = $variant['username'];
                }
                if (\array_key_exists('password', $variant)) {
                    $passwords[] = $variant['password'];
                }
                if ($this->present($variant['unix_socket'] ?? null)) {
                    $problems[] = "la connessione «{$connection}» del backup dichiara unix_socket: il socket scavalca l'host dichiarato e il dump puo' venire da un altro server";
                    break;
                }
            }
            if ($usernames === [] || array_filter($usernames, fn (mixed $u): bool => ! $this->present($u) || $this->isPlaceholder($u)) !== []) {
                $problems[] = "la connessione «{$connection}» del backup non dichiara uno username valido: il dump non puo' autenticarsi";
            }
            if ($passwords === [] || array_filter($passwords, fn (mixed $pw): bool => ! $this->present($pw) || $this->isPlaceholder($pw)) !== []) {
                // Mai il valore nel messaggio: e' una password, anche se segnaposto.
                $problems[] = "la connessione «{$connection}» del backup non dichiara una password valida: il dump non puo' autenticarsi";
            }

=======
            }

            // Base + varianti read/write: Laravel le fonde sopra la base, quindi
            // un database/username/socket dichiarato li' scavalca la dichiarazione.
            $variants = $this->connectionVariants($config);

            $usernames = [];
            $passwords = [];
            foreach ($variants as $variant) {
                if (\array_key_exists('username', $variant)) {
                    $usernames[] = $variant['username'];
                }
                if (\array_key_exists('password', $variant)) {
                    $passwords[] = $variant['password'];
                }
                if ($this->present($variant['unix_socket'] ?? null)) {
                    $problems[] = "la connessione «{$connection}» del backup dichiara unix_socket: il socket scavalca l'host dichiarato e il dump puo' venire da un altro server";
                    break;
                }
            }
            if ($usernames === [] || array_filter($usernames, fn (mixed $u): bool => ! $this->present($u) || $this->isPlaceholder($u)) !== []) {
                $problems[] = "la connessione «{$connection}» del backup non dichiara uno username valido: il dump non puo' autenticarsi";
            }
            if ($passwords === [] || array_filter($passwords, fn (mixed $pw): bool => ! $this->present($pw) || $this->isPlaceholder($pw)) !== []) {
                // Mai il valore nel messaggio: e' una password, anche se segnaposto.
                $problems[] = "la connessione «{$connection}» del backup non dichiara una password valida: il dump non puo' autenticarsi";
            }

>>>>>>> .merge_file_PUnapE
            // Cluster BD: un host vuoto/non stringa in lista viene scelto a
            // caso da Laravel e punta a localhost; scartarlo in silenzio
            // (strings()) dichiarava sano un dump dall'host sbagliato.
            foreach ($variants as $rawVariant) {
                $rawHost = $rawVariant['host'] ?? null;
                if (\is_array($rawHost)) {
                    foreach ($rawHost as $candidate) {
                        if (! \is_string($candidate) || trim($candidate) === '') {
                            $problems[] = "la connessione «{$connection}» del backup dichiara un host vuoto o non valido in lista: Laravel lo sceglierebbe a caso e il dump verrebbe da localhost";
                            break 2;
                        }
                    }
                }
            }

            $ownIdentities = [];
            foreach ($variants as $variantIndex => $variant) {
                $effective = $variantIndex === 0 ? $config : array_merge($config, $variant);
                unset($effective['read'], $effective['write']);

                $port = $effective['port'] ?? null;
                if ($port !== null && (! is_numeric($port) || (int) $port < 1 || (int) $port > 65535
                    || (string) (int) $port !== trim((string) $port))) {
                    $problems[] = "la connessione «{$connection}» del backup dichiara una porta non valida";

                    continue;
                }
                $effectivePort = $port === null ? '3306' : (string) (int) $port;

                $url = $effective['url'] ?? null;
                if (\is_string($url) && trim($url) !== '') {
                    try {
                        $parts = parse_url(trim($url));
                    } catch (\Throwable) {
                        $parts = [];
                    }
                    $host = \is_array($parts) && \is_string($parts['host'] ?? null) ? $parts['host'] : '';
                    $database = \is_array($parts) && \is_string($parts['path'] ?? null) ? trim(urldecode($parts['path']), '/') : '';
                    $query = \is_array($parts) && \is_string($parts['query'] ?? null) ? $parts['query'] : '';
                    if ($this->urlQueryOverrides($query)) {
                        $problems[] = "la connessione «{$connection}» del backup ha un DB_URL con query che scavalca host/database/socket/SSL: non verificabile";

                        continue;
                    }
                    if ($host === '' || $database === '') {
                        $problems[] = "la connessione «{$connection}» del backup ha un DB_URL non verificabile (host o database assenti)";

                        continue;
                    }
                    // DB_URL scavalca anche username/password dichiarati a
                    // fianco: senza credenziali nell'URL il dump non si
                    // autentica, e uno schema di un altro driver non e'
                    // questo database (sesto giro). Mai i valori nel messaggio.
                    $scheme = \is_array($parts) && \is_string($parts['scheme'] ?? null) ? mb_strtolower($parts['scheme']) : '';
                    $urlUser = \is_array($parts) && \is_string($parts['user'] ?? null) ? urldecode($parts['user']) : '';
                    $urlPass = \is_array($parts) && \is_string($parts['pass'] ?? null) ? urldecode($parts['pass']) : '';
                    if (! \in_array($scheme, ['mysql', 'mariadb'], true)
                        || ! $this->present($urlUser) || $this->isPlaceholder($urlUser)
                        || ! $this->present($urlPass) || $this->isPlaceholder($urlPass)) {
                        $problems[] = "la connessione «{$connection}» del backup ha un DB_URL senza credenziali complete o con schema di un altro driver: scavalca le credenziali dichiarate e il dump non si autentica";
                    }
                    // Cluster BD: porta 0 in DB_URL non rende distinto lo
                    // stesso database (PDO usa la default o rifiuta).
                    if (\is_array($parts) && \is_int($parts['port'] ?? null) && ($parts['port'] < 1 || $parts['port'] > 65535)) {
                        $problems[] = "la connessione «{$connection}» del backup dichiara una porta non valida in DB_URL";

                        continue;
                    }
                    $hosts = [$host];
                    // Senza porta nell'URL vale quella di default del driver, non
                    // quella dichiarata a fianco: e' l'identita' fisica.
                    $effectivePort = \is_array($parts) && \is_int($parts['port'] ?? null) ? (string) $parts['port'] : '3306';
                } else {
                    $hosts = $this->strings(\is_array($effective['host'] ?? null) ? $effective['host'] : [$effective['host'] ?? null]);
                    $database = \is_string($effective['database'] ?? null) ? trim($effective['database']) : '';
                    if ($hosts === [] && ! $this->present($effective['unix_socket'] ?? null)) {
                        $problems[] = "la connessione «{$connection}» del backup non dichiara un host: non si sa quale server si sta salvando";
                    }
                    if ($database === '') {
                        $problems[] = "la connessione «{$connection}» del backup non dichiara un database";
                    }
                }

                if ($database !== '' && $this->isPlaceholder($database)) {
                    $problems[] = "la connessione «{$connection}» del backup usa un database placeholder non sostituito";
                }
                foreach ($hosts as $host) {
                    if (preg_match('/(^|\.)example\.(com|org|net)$/', mb_strtolower(rtrim(trim($host), '.'))) === 1
                        || preg_match('/\.(invalid|test|example)$/', mb_strtolower(rtrim(trim($host), '.'))) === 1
                        || $this->isPlaceholder($host)) {
                        $problems[] = "la connessione «{$connection}» del backup punta a un host di esempio o placeholder, non a un server vero";
                        break;
                    }
                }
                if ($database !== '') {
                    foreach ($hosts as $host) {
                        $ownIdentities[] = $this->normalizeHost($host).':'.$effectivePort.'/'.mb_strtolower($database);
                    }
                }
            }

            foreach (array_unique($ownIdentities) as $identity) {
                if (\in_array($identity, $identities, true)) {
                    $problems[] = 'due connessioni del backup puntano allo stesso database fisico: uno dei database richiesti resta fuori dall\'archivio';
                    break;
                }
            }
            $identities = [...$identities, ...array_unique($ownIdentities)];
        }

        return $problems;
    }

    /** Chiavi di query DB_URL che scavalcano la dichiarazione, anche codificate. */
    private function urlQueryOverrides(string $query): bool
    {
        if ($query === '') {
            return false;
        }
        $decoded = mb_strtolower(urldecode(str_replace(';', '&', $query)));
        foreach (explode('&', $decoded) as $pair) {
            $key = trim(explode('=', $pair, 2)[0]);
            if (\in_array($key, ['host', 'database', 'username', 'password', 'port', 'unix_socket', 'socket', 'ssl', 'ssl-mode', 'sslmode', 'ssl-ca', 'sslca', 'options', 'url', 'read', 'write'], true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Destinazione: fuori dal server, in UE, privata, con bucket e credenziali presenti
     * (solo presenza: i valori non entrano mai nel messaggio).
     *
     * @return list<string>
     */
    private function diskProblems(): array
    {
        $rawDisks = config('backup.backup.destination.disks');
        $disks = $this->strings($rawDisks);
<<<<<<< .merge_file_THG73b
=======
        if ($disks === []) {
            return ['nessuna destinazione per il backup (backup.destination.disks vuota)'];
        }

>>>>>>> .merge_file_PUnapE
        $problems = [];
        // D185: una destinazione non stringa o vuota nella lista
        // non si ignora in silenzio: la lista dichiarata non e'
        // quella verificata.
<<<<<<< .merge_file_THG73b
        // D200: « backup » con spazi ai bordi veniva letto
        // ripulito qui e cercato esatto dal runtime.
        if ($rawDisks !== null && $this->malformedStringList($rawDisks)) {
            $problems[] = 'destinazioni del backup non valide (backup.destination.disks): ogni destinazione deve essere il nome di un disco, senza spazi ai bordi o doppioni';
        }
        if ($disks === []) {
            return [...$problems, 'nessuna destinazione per il backup (backup.destination.disks vuota)'];
=======
        if (\is_array($rawDisks) && \count($rawDisks) !== \count($disks)) {
            $problems[] = 'destinazioni del backup non valide (backup.destination.disks): ogni destinazione deve essere il nome di un disco';
>>>>>>> .merge_file_PUnapE
        }
        if (\count($disks) !== \count(array_unique($disks))) {
            $problems[] = 'destinazioni del backup duplicate (backup.destination.disks): la stessa copia due volte non e\' una seconda copia';
        }
        $buckets = [];
        $localRoots = [];
        foreach ($disks as $disk) {
            $config = config("filesystems.disks.{$disk}");
            if (! \is_array($config) || ! \is_string($config['driver'] ?? null)) {
                $problems[] = "il disco «{$disk}» non e' configurato";

                continue;
            }
            $driver = $config['driver'];
            if ($driver === 'local') {
                if (config('backup.allow_local_disk') !== true) {
                    $problems[] = "il disco «{$disk}» e' locale: un backup sullo stesso server non sopravvive al guasto che deve coprire (BACKUP_DISK_DRIVER=s3, o BACKUP_ALLOW_LOCAL_DISK=true se e' un montaggio fuori dal server)";
                }
                // Anche ammesso come montaggio fuori dal server, la root non puo'
                // essere public, la root del filesystem o dentro le sorgenti:
                // li' l'archivio sarebbe servito dal web o conterrebbe se stesso.
                $rootPath = \is_string($config['root'] ?? null) ? trim($config['root']) : '';
                if ($rootPath === '' || ! str_starts_with($rootPath, '/')) {
                    $problems[] = "il disco «{$disk}» non dichiara una root assoluta (filesystems.disks.{$disk}.root)";
                } else {
                    $normalizedRoot = $this->normalizePath($rootPath);
                    $insideSource = false;
                    foreach ($this->strings(config('backup.backup.source.files.include')) as $included) {
                        if ($this->isPathWithin($normalizedRoot, $this->normalizePath($included))) {
                            $insideSource = true;
                        }
                    }
                    if ($normalizedRoot === '/' || $this->isPathWithin($normalizedRoot, $this->normalizePath(public_path())) || $insideSource) {
                        $problems[] = "la root del disco «{$disk}» sta in public, nella root o dentro le sorgenti del backup: l'archivio sarebbe servito dal web o conterrebbe se stesso";
                    }
                }
                // D95: come sul disco S3, visibility private esplicita.
                // Assente o non stringa (false/0/array) passava in
                // silenzio ed e' una forma ignota, non una garanzia.
<<<<<<< .merge_file_THG73b
                // D204: forma esatta, non ripulita: « PRIVATE » si
                // leggeva private qui e il runtime lo usa esatto,
                // come le voci di lista con spazi di D200.
                if (($config['visibility'] ?? null) !== 'private') {
=======
                $localVisibility = \is_string($config['visibility'] ?? null)
                    ? mb_strtolower(trim($config['visibility'])) : '';
                if ($localVisibility !== 'private') {
>>>>>>> .merge_file_PUnapE
                    $problems[] = "il disco «{$disk}» e' pubblico o non privato (visibility deve essere private): il backup contiene dati personali";
                }
                // D134: directory_visibility e' la chiave che
                // Laravel/Flysystem onorano per le cartelle del
                // disco locale: public con visibility private
                // dichiarata esponeva le cartelle dell'archivio.
                if (\array_key_exists('directory_visibility', $config)
<<<<<<< .merge_file_THG73b
                    && $config['directory_visibility'] !== 'private') {
=======
                    && (! \is_string($config['directory_visibility'])
                        || mb_strtolower(trim($config['directory_visibility'])) !== 'private')) {
>>>>>>> .merge_file_PUnapE
                    $problems[] = "il disco «{$disk}» dichiara directory_visibility non private: le cartelle del backup sarebbero esposte, il backup contiene dati personali";
                }
                // D95: `serve` vero (in qualunque forma) registra la
                // rotta che serve i file del disco dal web, e un
                // `url` dichiara l'archivio raggiungibile: entrambi
                // fuori dal perimetro di un disco di backup.
                if (\array_key_exists('serve', $config) && $config['serve'] !== false) {
                    $problems[] = "il disco «{$disk}» ha serve attivo (serve deve essere false): i file del backup sarebbero serviti dal web";
                }
                if (\array_key_exists('url', $config) && $config['url'] !== null && $config['url'] !== '') {
                    $problems[] = "il disco «{$disk}» dichiara un url (url deve essere assente): l'archivio non deve essere raggiungibile dal web";
                }
                if (($config['throw'] ?? null) !== true) {
                    $problems[] = "il disco «{$disk}» non ha throw=true: gli errori di scrittura vengono ingoiati e il backup sembra riuscito";
                }
                // D189: come lo stesso bucket (D185), due dischi
                // locali sulla stessa root o con root annidata
                // sono una copia sola, anche in altra grafia
                // (slash finale, ./, risalita): la root
                // normalizzata e' l'identita' della destinazione.
                if ($rootPath !== '' && str_starts_with($rootPath, '/')) {
                    $normalizedRoot = $this->normalizePath($rootPath);
                    foreach ($localRoots as $seenRoot) {
                        if ($this->isPathWithin($normalizedRoot, $seenRoot)
                            || $this->isPathWithin($seenRoot, $normalizedRoot)) {
                            $problems[] = 'due destinazioni del backup puntano alla stessa root locale: una copia sola, non due';
                            break;
                        }
                    }
                    $localRoots[] = $normalizedRoot;
                }
                // D105 (#169): visibility private con permissions
                // private leggibili da gruppo/altri (0644/0755) e'
                // un archivio esposto sul filesystem condiviso.
                if (isset($config['permissions'])
                    && ! $this->privatePermissionsArePrivate($config['permissions'])) {
                    $problems[] = "il disco «{$disk}» dichiara permissions private leggibili da gruppo o altri (permissions.file.private/dir.private): l'archivio contiene dati personali";
                }

                continue;
            }
            if ($driver !== 's3') {
                $problems[] = "il disco «{$disk}» usa il driver «{$driver}», non verificato per il backup fuori dal server in UE";

                continue;
            }
            if (! $this->present($config['bucket'] ?? null)) {
                $problems[] = "il disco «{$disk}» non ha un bucket (BACKUP_S3_BUCKET)";
            } elseif ($this->isPlaceholder($config['bucket'])) {
                $problems[] = "il bucket del disco «{$disk}» e' un placeholder non sostituito (BACKUP_S3_BUCKET)";
            }
            if (! $this->present($config['key'] ?? null) || ! $this->present($config['secret'] ?? null)) {
                $problems[] = "il disco «{$disk}» non ha credenziali complete (BACKUP_S3_KEY/BACKUP_S3_SECRET)";
            } elseif ($this->isPlaceholder($config['key']) || $this->isPlaceholder($config['secret'])) {
                $problems[] = "le credenziali del disco «{$disk}» sono un placeholder non sostituito (BACKUP_S3_KEY/BACKUP_S3_SECRET)";
            } elseif (\is_string($config['key']) && \is_string($config['secret']) && hash_equals(trim($config['key']), trim($config['secret']))) {
                $problems[] = "le credenziali del disco «{$disk}» hanno chiave e segreto uguali: non sono credenziali vere (BACKUP_S3_KEY/BACKUP_S3_SECRET)";
            }
<<<<<<< .merge_file_THG73b
            // D204: regione in forma esatta, non ripulita.
            $region = $config['region'] ?? null;
=======
            $region = \is_string($config['region'] ?? null) ? mb_strtolower(trim($config['region'])) : '';
>>>>>>> .merge_file_PUnapE
            // Regioni UE reali: `eu-west-99` non esiste; eu-west-2 (Londra) ed
            // eu-central-2 (Zurigo) esistono ma non sono UE (cluster BD).
            if (! \in_array($region, ['eu-central-1', 'eu-west-1', 'eu-west-3', 'eu-north-1', 'eu-south-1', 'eu-south-2'], true)) {
                $problems[] = "il disco «{$disk}» non dichiara una regione UE (BACKUP_S3_REGION): il backup deve stare in UE";
            }
            $endpoint = $config['endpoint'] ?? null;
            if ($this->present($endpoint)) {
                $problems = [...$problems, ...$this->endpointProblems($disk, \is_string($endpoint) ? trim($endpoint) : '')];
            }
<<<<<<< .merge_file_THG73b
            // D204: visibility in forma esatta, non ripulita.
            if (($config['visibility'] ?? null) !== 'private') {
=======
            $visibility = \is_string($config['visibility'] ?? null) ? mb_strtolower(trim($config['visibility'])) : '';
            if ($visibility !== 'private') {
>>>>>>> .merge_file_PUnapE
                $problems[] = "il disco «{$disk}» non dichiara visibility=private: un bucket pubblico o con visibility ignota espone dati personali";
            }
            // D134: come sul locale, directory_visibility passa
            // nella config Flysystem anche per S3: non privata
            // dichiara cartelle esposte con visibility private.
            if (\array_key_exists('directory_visibility', $config)
<<<<<<< .merge_file_THG73b
                && $config['directory_visibility'] !== 'private') {
=======
                && (! \is_string($config['directory_visibility'])
                    || mb_strtolower(trim($config['directory_visibility'])) !== 'private')) {
>>>>>>> .merge_file_PUnapE
                $problems[] = "il disco «{$disk}» dichiara directory_visibility non private: le cartelle del backup sarebbero esposte, il backup contiene dati personali";
            }
            // Quattordicesimo giro cluster DI #73: come il canale outbound
            // #161, non solo public-*: authenticated-read/aws-exec-read/
            // log-delivery-write aprono a terzi, un Grant nelle options
            // finisce nel PutObject anche con visibility private, e una
            // visibility pubblica nelle options scavalca quella dichiarata.
            // Allowlist dei soli ACL privati; options non array = chiuso.
            if (isset($config['options']) && ! \is_array($config['options'])) {
                $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options non leggibili): il backup contiene dati personali";
            }
            $options = \is_array($config['options'] ?? null) ? $config['options'] : [];
            foreach ([$config['acl'] ?? null, $options['ACL'] ?? null, $options['acl'] ?? null] as $acl) {
<<<<<<< .merge_file_THG73b
                if ($acl !== null && ! \in_array($acl, ['private', 'bucket-owner-read', 'bucket-owner-full-control'], true)) {
=======
                if ($acl !== null && (! \is_string($acl)
                    || ! \in_array(mb_strtolower(trim($acl)), ['private', 'bucket-owner-read', 'bucket-owner-full-control'], true))) {
>>>>>>> .merge_file_PUnapE
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.ACL): il backup contiene dati personali";
                    break;
                }
            }
            foreach (['GrantFullControl', 'GrantRead', 'GrantReadACP', 'GrantWriteACP'] as $grant) {
                if (($options[$grant] ?? null) !== null) {
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.{$grant}): il backup contiene dati personali";
                    break;
                }
            }
            // D118: stessa chiave Grant/ACL/visibility in altra
            // grafia (grantRead, Acl, Visibility) e' la stessa
            // dichiarazione verso terzi, nominata come la canonica.
            foreach ($options as $optionKey => $optionValue) {
                if (! \is_string($optionKey) || $optionValue === null
                    || \in_array($optionKey, ['GrantFullControl', 'GrantRead', 'GrantReadACP', 'GrantWriteACP', 'ACL', 'acl', 'visibility'], true)) {
                    continue;
                }
                $normalizedKey = preg_replace('/[^a-z0-9]/', '', mb_strtolower($optionKey)) ?? '';
                if (\in_array($normalizedKey, ['grantfullcontrol', 'grantread', 'grantreadacp', 'grantwriteacp'], true)) {
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.{$optionKey}): il backup contiene dati personali";
                    break;
                }
                if ($normalizedKey === 'acl'
<<<<<<< .merge_file_THG73b
                    && ! \in_array($optionValue, ['private', 'bucket-owner-read', 'bucket-owner-full-control'], true)) {
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.{$optionKey}): il backup contiene dati personali";
                    break;
                }
                if ($normalizedKey === 'visibility' && $optionValue !== 'private') {
=======
                    && (! \is_string($optionValue)
                        || ! \in_array(mb_strtolower(trim($optionValue)), ['private', 'bucket-owner-read', 'bucket-owner-full-control'], true))) {
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.{$optionKey}): il backup contiene dati personali";
                    break;
                }
                if ($normalizedKey === 'visibility'
                    && (! \is_string($optionValue) || mb_strtolower(trim($optionValue)) !== 'private')) {
>>>>>>> .merge_file_PUnapE
                    $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.{$optionKey}): il backup contiene dati personali";
                    break;
                }
            }
            $optionsVisibility = $options['visibility'] ?? null;
<<<<<<< .merge_file_THG73b
            if ($optionsVisibility !== null && $optionsVisibility !== 'private') {
=======
            if ($optionsVisibility !== null
                && (! \is_string($optionsVisibility) || mb_strtolower(trim($optionsVisibility)) !== 'private')) {
>>>>>>> .merge_file_PUnapE
                $problems[] = "il disco «{$disk}» e' pubblico via ACL o Grant (options.visibility): il backup contiene dati personali";
            }
            if (($config['throw'] ?? null) !== true) {
                $problems[] = "il disco «{$disk}» non ha throw=true: gli errori di scrittura sul bucket vengono ingoiati e il backup sembra riuscito";
            }
            // D105 (#169): come sul locale (D95), url/serve su S3
            // dichiarano l'archivio raggiungibile dal web.
            if (\array_key_exists('serve', $config) && $config['serve'] !== false) {
                $problems[] = "il disco «{$disk}» ha serve attivo (serve deve essere false): i file del backup sarebbero serviti dal web";
            }
            if (\array_key_exists('url', $config) && $config['url'] !== null && $config['url'] !== '') {
                $problems[] = "il disco «{$disk}» dichiara un url (url deve essere assente): l'archivio non deve essere raggiungibile dal web";
            }
            if ($this->present($config['bucket'] ?? null)) {
                // Il nome del bucket e' unico: dichiarare un'altra
                // regione non crea una seconda copia, e nemmeno
                // scrivere l'endpoint in altra grafia (D185:
                // assente contro esplicito AWS, slash finale,
                // virtual-host): stesso bucket, una copia sola.
                $bucketIdentity = rtrim(mb_strtolower(trim(\is_string($config['bucket']) ? $config['bucket'] : '')), '.');
                if (\in_array($bucketIdentity, $buckets, true)) {
                    $problems[] = 'due destinazioni del backup puntano allo stesso bucket: una copia sola, non due';
                }
                $buckets[] = $bucketIdentity;
            }
        }

        return $problems;
    }

    /**
     * Archivio: cifrato, verificato dopo la scrittura, mai parziale in silenzio.
     *
     * @return list<string>
     */
    private function archiveProblems(): array
    {
        $problems = [];
        $password = config('backup.backup.password');
        if (! \is_string($password) || trim($password) === '') {
            $problems[] = 'l\'archivio non e\' cifrato (BACKUP_ARCHIVE_PASSWORD vuota)';
        } elseif ($this->isPlaceholder($password)) {
            // Mai il valore nel messaggio: e' una password, anche se segnaposto.
            $problems[] = 'la password dell\'archivio e\' un placeholder non sostituito (BACKUP_ARCHIVE_PASSWORD)';
        } elseif (\strlen(trim($password)) < 16) {
            $problems[] = 'la password dell\'archivio e\' troppo corta (BACKUP_ARCHIVE_PASSWORD, almeno 16 caratteri): AES-256 con password debole si apre a forza bruta';
        } elseif (\count(array_unique(str_split(trim($password)))) <= 4) {
            $problems[] = 'la password dell\'archivio e\' ripetuta o prevedibile (BACKUP_ARCHIVE_PASSWORD): AES-256 con password debole si apre a forza bruta';
        } else {
            // Custodita fuori dal bucket: se e' il segreto/chiave/nome del bucket,
            // chi ha le credenziali del bucket apre anche l'archivio.
            $backupName = config('backup.backup.name');
            if (\is_string($backupName) && $backupName !== '' && hash_equals(trim($password), trim($backupName))) {
                $problems[] = 'la password dell\'archivio coincide con il nome del backup: va custodita fuori dal bucket, distinta da ogni valore noto';
            }
            foreach ($this->strings(config('backup.backup.source.databases')) as $connectionName) {
                $connectionConfig = config("database.connections.{$connectionName}");
                if (! \is_array($connectionConfig)) {
                    continue;
                }
                // Base e varianti read/write: la credenziale che conta e'
                // anche quella dichiarata nella variante (sesto giro) e
                // quella dentro DB_URL, che scavalca i campi a fianco
                // (cluster AN). Mai i valori nel messaggio.
                foreach ($this->connectionVariants($connectionConfig) as $credentialSet) {
                    $credentials = [];
                    foreach (['password', 'username'] as $field) {
                        if (\is_string($credentialSet[$field] ?? null) && $credentialSet[$field] !== '') {
                            $credentials[] = $credentialSet[$field];
                        }
                    }
                    if (\is_string($credentialSet['url'] ?? null) && trim($credentialSet['url']) !== '') {
                        try {
                            $urlParts = parse_url(trim($credentialSet['url']));
                        } catch (\Throwable) {
                            $urlParts = [];
                        }
                        foreach (['user', 'pass'] as $field) {
                            if (\is_array($urlParts) && \is_string($urlParts[$field] ?? null) && $urlParts[$field] !== '') {
                                $credentials[] = urldecode($urlParts[$field]);
                            }
                        }
                    }
                    foreach ($credentials as $credential) {
                        if (hash_equals(trim($password), trim($credential))) {
                            $problems[] = 'la password dell\'archivio coincide con una credenziale del database: va custodita fuori dal bucket, distinta dalle credenziali DB';
                            break 3;
                        }
                    }
                }
            }
            foreach ($this->strings(config('backup.backup.destination.disks')) as $disk) {
                $diskConfig = config("filesystems.disks.{$disk}");
                if (! \is_array($diskConfig)) {
                    continue;
                }
                foreach (['secret', 'key', 'bucket'] as $field) {
                    if (\is_string($diskConfig[$field] ?? null) && $diskConfig[$field] !== ''
                        && hash_equals(trim($password), trim($diskConfig[$field]))) {
                        $problems[] = 'la password dell\'archivio coincide con una credenziale del bucket: va custodita fuori dal bucket, distinta da chiave, segreto e nome';
                        break 2;
                    }
                }
            }
            // D118: password uguale ad APP_KEY (anche decodificata
            // dal prefisso base64:): chi legge .env apre l'archivio.
            // Mai il valore nel messaggio.
            $appKey = config('app.key');
            if (\is_string($appKey) && trim($appKey) !== '') {
                $appKeyCandidates = [trim($appKey)];
                $stripped = str_starts_with(trim($appKey), 'base64:')
                    ? substr(trim($appKey), 7) : trim($appKey);
                $appKeyCandidates[] = $stripped;
                try {
                    $decoded = base64_decode($stripped, true);
                } catch (\Throwable) {
                    $decoded = '';
                }
                if ($decoded !== '') {
                    $appKeyCandidates[] = $decoded;
                }
                foreach ($appKeyCandidates as $candidate) {
                    if (hash_equals(trim($password), $candidate)) {
                        $problems[] = 'la password dell\'archivio coincide con APP_KEY: va custodita fuori dal bucket e distinta da ogni segreto dell\'applicazione';
                        break;
                    }
                }
            }
        }
<<<<<<< .merge_file_THG73b
        // D204: encryption in forma esatta, non ripulita:
        // « AES256 » si leggeva aes256 qui e il runtime lo usa
        // esatto, come le voci di lista con spazi di D200.
        $encryption = config('backup.backup.encryption');
=======
        $encryption = config('backup.backup.encryption');
        $encryption = \is_string($encryption) ? mb_strtolower(trim($encryption)) : '';
>>>>>>> .merge_file_PUnapE
        if (! \in_array($encryption, ['default', 'aes256'], true)) {
            $problems[] = 'l\'archivio non e\' cifrato in AES-256 (backup.encryption deve essere default o aes256, non none/aes128/valori ignoti)';
        } elseif (! \defined('ZipArchive::EM_AES_256')) {
            // Senza EM_AES_256 libzip non cifra: spatie scrive l'archivio in chiaro
            // anche con password e encryption=default, senza dirlo.
            $problems[] = 'AES-256 non e\' disponibile in questa libzip (ZipArchive::EM_AES_256 assente): l\'archivio uscirebbe in chiaro';
        }
        if (config('backup.backup.verify_backup') !== true) {
            $problems[] = 'l\'archivio non viene verificato dopo la scrittura (verify_backup spento)';
        }
        if (config('backup.backup.destination.continue_on_failure') !== false) {
            $problems[] = 'continue_on_failure deve essere false: un backup parziale non viene tollerato';
        }

        return $problems;
    }
<<<<<<< .merge_file_THG73b

    /**
     * Conservazione REQ-32: giornalieri per 730 giorni e mensili per 24 mesi,
     * nessun tetto di spazio che cancelli prima (null, mai 0 o un tetto).
     *
     * @return list<string>
     */
    private function retentionProblems(): array
    {
        $problems = [];
        if (! \is_string(config('backup.cleanup.strategy')) || ltrim(config('backup.cleanup.strategy'), '\\') !== self::DEFAULT_STRATEGY) {
            $problems[] = 'strategia di pulizia del backup ignota (backup.cleanup.strategy): la conservazione di 24 mesi non e\' garantita';
        }
        $strategy = config('backup.cleanup.default_strategy');
        $strategy = \is_array($strategy) ? $strategy : [];
        $periods = [];
        foreach (['keep_all_backups_for_days', 'keep_daily_backups_for_days', 'keep_weekly_backups_for_weeks', 'keep_monthly_backups_for_months', 'keep_yearly_backups_for_years'] as $key) {
            $value = $strategy[$key] ?? null;
            if (! \is_int($value) || $value < 0) {
                $problems[] = "periodo di conservazione non valido ({$key} deve essere un intero >= 0)";
                $value = null;
            }
            $periods[$key] = $value;
        }
        // I periodi DefaultStrategy sono consecutivi: la copertura giornaliera e'
        // keep_all + keep_daily, non il solo keep_daily.
        $all = $periods['keep_all_backups_for_days'];
        $daily = $periods['keep_daily_backups_for_days'];
        if ($all !== null && $daily !== null && $all + $daily < 730) {
            $problems[] = 'conservazione giornaliera di '.($all + $daily).' giorni, sotto i 730 giorni (keep_all_backups_for_days + keep_daily_backups_for_days): REQ-32 chiede 24 mesi';
        }
        $monthly = $periods['keep_monthly_backups_for_months'];
        if ($monthly !== null && $monthly < 24) {
            $problems[] = 'conservazione mensile sotto 24 mesi (keep_monthly_backups_for_months)';
        }
        // D41 (#73): i pavimenti decisi (continuity D10) valgono sulla
        // retention REALE, non solo sulla copia dichiarata: keep_all 0,
        // settimanali 1 o annuali 0 passavano purche' giornalieri e
        // mensili bastassero sulla carta.
        if ($all !== null && $all < 7) {
            $problems[] = 'conservazione keep_all_backups_for_days sotto i 7 giorni decisi: la pulizia puo cancellare i backup recenti';
        }
        $weekly = $periods['keep_weekly_backups_for_weeks'];
        if ($weekly !== null && $weekly < 104) {
            $problems[] = 'conservazione keep_weekly_backups_for_weeks sotto le 104 settimane decise (REQ-32, 24 mesi)';
        }
        $yearly = $periods['keep_yearly_backups_for_years'];
        if ($yearly !== null && $yearly < 2) {
            $problems[] = 'conservazione keep_yearly_backups_for_years sotto i 2 anni decisi (REQ-32, 24 mesi)';
        }
        if (! \array_key_exists('delete_oldest_backups_when_using_more_megabytes_than', $strategy)
            || $strategy['delete_oldest_backups_when_using_more_megabytes_than'] !== null) {
            $cap = $strategy['delete_oldest_backups_when_using_more_megabytes_than'] ?? null;
            $shown = \is_numeric($cap) ? $cap.' MB' : 'valore non numerico';
            $problems[] = "tetto di spazio sulla conservazione ({$shown}): delete_oldest_backups_when_using_more_megabytes_than deve essere null, mai 0 o un tetto che cancella prima dei 24 mesi";
=======

    /**
     * Conservazione REQ-32: giornalieri per 730 giorni e mensili per 24 mesi,
     * nessun tetto di spazio che cancelli prima (null, mai 0 o un tetto).
     *
     * @return list<string>
     */
    private function retentionProblems(): array
    {
        $problems = [];
        if (! \is_string(config('backup.cleanup.strategy')) || ltrim(config('backup.cleanup.strategy'), '\\') !== self::DEFAULT_STRATEGY) {
            $problems[] = 'strategia di pulizia del backup ignota (backup.cleanup.strategy): la conservazione di 24 mesi non e\' garantita';
        }
        $strategy = config('backup.cleanup.default_strategy');
        $strategy = \is_array($strategy) ? $strategy : [];
        $periods = [];
        foreach (['keep_all_backups_for_days', 'keep_daily_backups_for_days', 'keep_weekly_backups_for_weeks', 'keep_monthly_backups_for_months', 'keep_yearly_backups_for_years'] as $key) {
            $value = $strategy[$key] ?? null;
            if (! \is_int($value) || $value < 0) {
                $problems[] = "periodo di conservazione non valido ({$key} deve essere un intero >= 0)";
                $value = null;
            }
            $periods[$key] = $value;
        }
        // I periodi DefaultStrategy sono consecutivi: la copertura giornaliera e'
        // keep_all + keep_daily, non il solo keep_daily.
        $all = $periods['keep_all_backups_for_days'];
        $daily = $periods['keep_daily_backups_for_days'];
        if ($all !== null && $daily !== null && $all + $daily < 730) {
            $problems[] = 'conservazione giornaliera di '.($all + $daily).' giorni, sotto i 730 giorni (keep_all_backups_for_days + keep_daily_backups_for_days): REQ-32 chiede 24 mesi';
        }
        $monthly = $periods['keep_monthly_backups_for_months'];
        if ($monthly !== null && $monthly < 24) {
            $problems[] = 'conservazione mensile sotto 24 mesi (keep_monthly_backups_for_months)';
        }
        // D41 (#73): i pavimenti decisi (continuity D10) valgono sulla
        // retention REALE, non solo sulla copia dichiarata: keep_all 0,
        // settimanali 1 o annuali 0 passavano purche' giornalieri e
        // mensili bastassero sulla carta.
        if ($all !== null && $all < 7) {
            $problems[] = 'conservazione keep_all_backups_for_days sotto i 7 giorni decisi: la pulizia puo cancellare i backup recenti';
        }
        $weekly = $periods['keep_weekly_backups_for_weeks'];
        if ($weekly !== null && $weekly < 104) {
            $problems[] = 'conservazione keep_weekly_backups_for_weeks sotto le 104 settimane decise (REQ-32, 24 mesi)';
        }
        $yearly = $periods['keep_yearly_backups_for_years'];
        if ($yearly !== null && $yearly < 2) {
            $problems[] = 'conservazione keep_yearly_backups_for_years sotto i 2 anni decisi (REQ-32, 24 mesi)';
        }
        if (! \array_key_exists('delete_oldest_backups_when_using_more_megabytes_than', $strategy)
            || $strategy['delete_oldest_backups_when_using_more_megabytes_than'] !== null) {
            $cap = $strategy['delete_oldest_backups_when_using_more_megabytes_than'] ?? null;
            $shown = \is_numeric($cap) ? $cap.' MB' : 'valore non numerico';
            $problems[] = "tetto di spazio sulla conservazione ({$shown}): delete_oldest_backups_when_using_more_megabytes_than deve essere null, mai 0 o un tetto che cancella prima dei 24 mesi";
        }

        return $problems;
    }

    /**
     * Monitor REQ-31: deve guardare questo backup, su questi dischi, con eta'
     * massima di un giorno (RPO 24 ore).
     *
     * @return list<string>
     */
    private function monitorProblems(): array
    {
        $monitors = config('backup.monitor_backups');
        if (! \is_array($monitors) || $monitors === []) {
            return ['monitor del backup assente (backup.monitor_backups vuota): un backup che smette di girare non avvisa nessuno'];
        }

        $name = config('backup.backup.name');
        $destinationDisks = $this->strings(config('backup.backup.destination.disks'));
        $problems = [];
        $found = false;
        foreach ($monitors as $monitor) {
            if (! \is_array($monitor) || ($monitor['name'] ?? null) !== $name) {
                continue;
            }
            // Tutti i monitor di questo backup, non il primo: un secondo con eta'
            // larga non si nasconde dietro il primo corretto.
            $found = true;
            $monitorDisks = $this->strings($monitor['disks'] ?? null);
            if (array_diff($destinationDisks, $monitorDisks) !== []) {
                $problems[] = 'il monitor del backup guarda dischi diversi dalla destinazione (backup.monitor_backups)';
            }
            $checks = \is_array($monitor['health_checks'] ?? null) ? $monitor['health_checks'] : [];
            $maxAge = $checks[self::MAXIMUM_AGE_CHECK] ?? null;
            if ((! \is_int($maxAge) && ! \is_float($maxAge)) || ! is_finite((float) $maxAge) || $maxAge <= 0) {
                $problems[] = 'eta\' massima del backup non dichiarata (MaximumAgeInDays deve essere <= 1, RPO 24 ore)';
            } elseif ($maxAge > 1) {
                $shown = rtrim(rtrim(number_format((float) $maxAge, 2, '.', ''), '0'), '.');
                $problems[] = "eta' massima del backup di {$shown} giorni, oltre l'RPO di 24 ore (MaximumAgeInDays deve essere <= 1)";
            }
            // D41 (#73): senza osservare lo spazio il disco si riempie in
            // silenzio finche' il backup fallisce; il tetto che cancella
            // resta vietato (retention), questo e' solo l'allarme.
            $maxStorage = $checks[self::MAXIMUM_STORAGE_CHECK] ?? null;
            if ((! \is_int($maxStorage) && ! \is_float($maxStorage)) || ! is_finite((float) $maxStorage) || $maxStorage <= 0) {
                $problems[] = 'spazio backup non osservato dal monitor (MaximumStorageInMegabytes deve essere positivo): il disco si riempie in silenzio';
            }
        }
        if (! $found) {
            return ['il monitor del backup non guarda questo backup (backup.monitor_backups con altro nome)'];
>>>>>>> .merge_file_PUnapE
        }

        return $problems;
    }

    /**
<<<<<<< .merge_file_THG73b
     * Monitor REQ-31: deve guardare questo backup, su questi dischi, con eta'
     * massima di un giorno (RPO 24 ore).
     *
     * @return list<string>
     */
    private function monitorProblems(): array
    {
        $monitors = config('backup.monitor_backups');
        if (! \is_array($monitors) || $monitors === []) {
            return ['monitor del backup assente (backup.monitor_backups vuota): un backup che smette di girare non avvisa nessuno'];
        }

        $name = config('backup.backup.name');
        $destinationDisks = $this->strings(config('backup.backup.destination.disks'));
        $problems = [];
        $found = false;
        foreach ($monitors as $monitor) {
            // D212: la mappa intera si verifica, come le notifiche
            // extra D208: un monitor di un altro backup malformato
            // accanto a quello buono (nome non valido, dischi non
            // lista, health check assenti o malformati, voce extra
            // che non e' una classe con valore positivo) non lo
            // guardava nessuno.
            if (\is_array($monitor)) {
                $monitorName = $monitor['name'] ?? null;
                $checks = $monitor['health_checks'] ?? null;
                $checksArray = \is_array($checks) ? $checks : [];
                $malformedChecks = ! \is_array($checks)
                    || ! \array_key_exists(self::MAXIMUM_AGE_CHECK, $checksArray)
                    || ! \array_key_exists(self::MAXIMUM_STORAGE_CHECK, $checksArray);
                if (\is_array($checks)) {
                    foreach ($checks as $checkClass => $checkValue) {
                        if (! \is_string($checkClass)
                            || preg_match('/\A\\\\?[A-Z][A-Za-z0-9_]*(\\\\[A-Z][A-Za-z0-9_]*)+\z/', $checkClass) !== 1
                            || (! \is_int($checkValue) && ! \is_float($checkValue))
                            || ! is_finite((float) $checkValue) || $checkValue <= 0) {
                            $malformedChecks = true;
                            break;
                        }
                    }
                }
                if (! \is_string($monitorName) || trim($monitorName) === ''
                    || trim($monitorName) !== $monitorName
                    || str_contains($monitorName, '/') || str_contains($monitorName, '\\')
                    || $this->malformedStringList($monitor['disks'] ?? null)
                    || $malformedChecks) {
                    $problems[] = 'il monitor del backup ha una voce malformata (backup.monitor_backups): nome, dischi e health check di ogni monitor dichiarato vanno verificati';
                }
            }
            if (! \is_array($monitor) || ($monitor['name'] ?? null) !== $name) {
                continue;
            }
            // Tutti i monitor di questo backup, non il primo: un secondo con eta'
            // larga non si nasconde dietro il primo corretto.
            $found = true;
            $rawMonitorDisks = $monitor['disks'] ?? null;
            $monitorDisks = $this->strings($rawMonitorDisks);
            // D200: dischi monitor con spazi ai bordi, doppioni o
            // dischi in piu' rispetto alla destinazione venivano
            // letti ripuliti o ignorati: il monitor dichiarato non
            // e' quello che gira.
            if ($this->malformedStringList($rawMonitorDisks)
                || array_diff($destinationDisks, $monitorDisks) !== []
                || array_diff($monitorDisks, $destinationDisks) !== []) {
                $problems[] = 'il monitor del backup guarda dischi diversi dalla destinazione (backup.monitor_backups)';
            }
            $checks = \is_array($monitor['health_checks'] ?? null) ? $monitor['health_checks'] : [];
            $maxAge = $checks[self::MAXIMUM_AGE_CHECK] ?? null;
            if ((! \is_int($maxAge) && ! \is_float($maxAge)) || ! is_finite((float) $maxAge) || $maxAge <= 0) {
                $problems[] = 'eta\' massima del backup non dichiarata (MaximumAgeInDays deve essere <= 1, RPO 24 ore)';
            } elseif ($maxAge > 1) {
                $shown = rtrim(rtrim(number_format((float) $maxAge, 2, '.', ''), '0'), '.');
                $problems[] = "eta' massima del backup di {$shown} giorni, oltre l'RPO di 24 ore (MaximumAgeInDays deve essere <= 1)";
            }
            // D41 (#73): senza osservare lo spazio il disco si riempie in
            // silenzio finche' il backup fallisce; il tetto che cancella
            // resta vietato (retention), questo e' solo l'allarme.
            $maxStorage = $checks[self::MAXIMUM_STORAGE_CHECK] ?? null;
            if ((! \is_int($maxStorage) && ! \is_float($maxStorage)) || ! is_finite((float) $maxStorage) || $maxStorage <= 0) {
                $problems[] = 'spazio backup non osservato dal monitor (MaximumStorageInMegabytes deve essere positivo): il disco si riempie in silenzio';
            }
        }
        if (! $found) {
            return ['il monitor del backup non guarda questo backup (backup.monitor_backups con altro nome)'];
        }

        return $problems;
    }

    /**
=======
>>>>>>> .merge_file_PUnapE
     * Allarmi: destinatario reale e canale mail sulle notifiche di fallimento.
     *
     * @return list<string>
     */
    private function alertProblems(): array
    {
        // La regola su «questo indirizzo recapita?» ha un proprietario solo:
        // `GetContinuityAlertingProblemsAction::problemiIndirizzi()`. Qui c'era una regex propria
        // (`/(^|\.)example\.(com|org|net)$/`) che giudicava **lo stesso valore** di
        // `backup.notifications.mail.to` con un criterio diverso: su `ops@ente.invalid`,
        // `root@localhost` e `ops@sub.example.com` i due check davano verdetti **opposti**, e la
        // fixture «configurazione sana» dei test usava un indirizzo che non recapita per dire che
        // andava tutto bene. Due regole sullo stesso dato sono una regola sbagliata (#73).
        $problems = app(GetContinuityAlertingProblemsAction::class)->problemiIndirizzi(
            config('backup.notifications.mail.to'),
            'BACKUP_ALERT_EMAIL',
            'gli allarmi di backup fallito (REQ-31, REQ-32)',
        );

        $mailer = config('mail.default');
        if (! \is_string($mailer) || trim($mailer) === '') {
            $problems[] = 'il mailer di produzione non consegna (mail.default vuoto): gli allarmi di backup restano sul server';
        } else {
            $problems = [...$problems, ...$this->mailerProblems(trim($mailer), [])];
        }
        $problems = [...$problems, ...app(GetContinuityAlertingProblemsAction::class)->problemiIndirizzi(
            config('backup.notifications.mail.from.address'),
            'MAIL_FROM_ADDRESS',
            'il mittente degli allarmi di backup',
        )];

        $notifiable = config('backup.notifications.notifiable');
        // La classe di default si accetta come stringa anche con vendor
        // disallineato dal lock: la sua assenza da vendor e' un problema di
        // installazione, non di configurazione degli allarmi.
        if (! \is_string($notifiable) || trim($notifiable) === ''
            || (ltrim(trim($notifiable), '\\') !== 'Spatie\\Backup\\Notifications\\Notifiable'
                && ! class_exists(ltrim(trim($notifiable), '\\')))) {
            $problems[] = 'notifiche di fallimento del backup senza notifiable valido (backup.notifications.notifiable): gli allarmi non hanno chi li riceve';
        }

        $notifications = config('backup.notifications.notifications');
        $notifications = \is_array($notifications) ? $notifications : [];
<<<<<<< .merge_file_THG73b
        // D208: anche una notifica extra con canali malformati
        // accanto alle tre richieste buone e' una dichiarazione
        // mai letta per intero, non solo le tre di fallimento.
        foreach ($notifications as $notification => $channels) {
            if (! \is_string($notification) || trim($notification) === ''
                || trim($notification) !== $notification
                || $this->malformedStringList($channels)) {
                $problems[] = 'canali di notifica del backup non validi (backup.notifications): ogni canale deve essere una stringa non vuota, senza spazi ai bordi o doppioni';
                break;
            }
            // D212: canale fuori dal vocabolario del notifiable o
            // slack/discord/webhook senza endpoint https vero:
            // l'allarme dichiarato non parte mai.
            foreach ($this->strings($channels) as $channel) {
                $endpoint = match ($channel) {
                    'mail' => null,
                    'slack' => config('backup.notifications.slack.webhook_url'),
                    'discord' => config('backup.notifications.discord.webhook_url'),
                    'webhook' => config('backup.notifications.webhook.url'),
                    default => false,
                };
                if ($endpoint === false
                    || ($channel !== 'mail'
                        && (! \is_string($endpoint) || trim($endpoint) === ''
                            || ! str_starts_with(trim($endpoint), 'https://')
                            || $this->isPlaceholder(trim($endpoint))
                            || preg_match('/(^|\.)example\.(com|org|net)(\/|$)/', trim($endpoint)) === 1))) {
                    $problems[] = 'canali di notifica del backup non validi (backup.notifications): canale fuori vocabolario o slack/discord/webhook senza endpoint https, l\'allarme dichiarato non parte';
                    break 2;
                }
            }
        }
        foreach (self::FAILURE_NOTIFICATIONS as $notification) {
            $rawChannels = $notifications[$notification] ?? null;
            $channels = $this->strings($rawChannels);
            // D200: « mail » con spazi, doppioni o voci non
            // stringa venivano letti ripuliti qui: il canale
            // dichiarato non e' quello che Laravel risolve.
            if ($this->malformedStringList($rawChannels)) {
                $problems[] = 'canali di notifica del backup non validi (backup.notifications): ogni canale deve essere una stringa non vuota, senza spazi ai bordi o doppioni';
                break;
            }
=======
        foreach (self::FAILURE_NOTIFICATIONS as $notification) {
            $channels = $this->strings($notifications[$notification] ?? null);
>>>>>>> .merge_file_PUnapE
            if (! \in_array('mail', $channels, true)) {
                $problems[] = 'notifiche di fallimento del backup senza canale mail (backup.notifications)';
                break;
            }
        }

        return $problems;
    }

    /**
     * L'endpoint non deve contraddire la regione UE dichiarata: un host che dichiara
     * una regione extra-UE, un dominio riservato o credenziali nell'URL e' un errore,
     * anche con `region=eu-central-1`. Mai l'URL intero nel messaggio (puo' avere segreti).
     *
     * @return list<string>
     */
    private function endpointProblems(string $disk, string $endpoint): array
    {
        try {
            $parts = parse_url($endpoint);
        } catch (\Throwable) {
            $parts = [];
        }
        $host = \is_array($parts) && \is_string($parts['host'] ?? null) ? mb_strtolower($parts['host']) : '';
        if (! \is_array($parts) || ($parts['scheme'] ?? null) !== 'https' || $host === '') {
            return ["l'endpoint del disco «{$disk}» non e' un URL https valido: credenziali e backup in chiaro"];
        }
        if (isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment'])) {
            return ["l'endpoint del disco «{$disk}» contiene credenziali o query nell'URL: vanno in BACKUP_S3_KEY/BACKUP_S3_SECRET, non nell'endpoint"];
        }
        // D118: endpoint di website hosting dichiara un bucket
        // servito dal web, anche con visibility private dichiarata.
        if (preg_match('/(^|[.-])s3-website([.-]|$)/', $host) === 1) {
            return ["l'endpoint del disco «{$disk}» e' un endpoint website S3: dichiara un bucket servito dal web, non un archivio privato"];
        }
        if ($this->isPlaceholder($host) || preg_match('/(^|\.)example\.(com|org|net)$/', $host) === 1
            || preg_match('/\.(invalid|test|example|localhost|local|lan|internal|home|corp|intranet)$/', $host) === 1) {
            return ["l'endpoint del disco «{$disk}» e' un host di esempio o placeholder, non un bucket reale in UE"];
        }
        // Quindicesimo giro cluster EB #73: anche le partizioni
        // iso/isob/isof (us-iso-east-1 e sorelle) dichiarano fuori UE.
        // Cluster DI #73: cn-north-1 (e us-gov/eu-isoe) mancavano dalla
        // lista delle regioni fuori UE dichiarate nell'host.
        if (preg_match('/(^|[.-])((us|ap|sa|ca|me|af|il|mx|cn)-(central|east|west|north|south|southeast|northeast|northwest)-\d|eu-(west-2|central-2)|us-gov-(east|west)-\d|(us|ap|eu)-iso[bfe]?-(central|east|west|north|south)-\d)/', $host) === 1) {
            return ["l'endpoint del disco «{$disk}» dichiara una regione fuori UE, in contraddizione con BACKUP_S3_REGION: il backup deve stare in UE"];
        }
        // Endpoint locale/privato/IP: con region=eu-central-1 dichiarata sembra UE
        // fuori dal server, ma e' questo server o la LAN. Un IP letterale non prova
        // ne' UE ne' fuori dal server. s3.amazonaws.com e' l'endpoint globale legacy
        // (us-east-1), non UE.
        $bareHost = rtrim(trim($host, '[]'), '.');
        // IP travestito: ottale (0177.0.0.1), decimale (2130706433) o
        // esadecimale (0x7f000001) risolvono loopback senza essere un IP letterale.
        $numericHost = preg_match('/^(0x[0-9a-f]+|\d+)$/', $bareHost) === 1
            || preg_match('/^0\d+(\.\d+){1,3}$/', $bareHost) === 1;
        if ($this->normalizeHost($bareHost) === 'localhost' || str_ends_with($bareHost, '.localhost')
            || $bareHost === 's3.amazonaws.com' || $bareHost === 's3-external-1.amazonaws.com'
            || $numericHost
            || filter_var($bareHost, FILTER_VALIDATE_IP) !== false) {
            return ["l'endpoint del disco «{$disk}» e' locale, un IP o l'endpoint globale AWS: non prova un bucket in UE fuori dal server"];
        }

        return [];
    }

    /**
     * Il mailer deve esistere e consegnare davvero: nome ignoto, transport log/array
     * travestito, host smtp di esempio o failover che ripiega su log lasciano gli
     * allarmi sul server pur sembrando configurati.
     *
     * @param  list<string>  $seen
     * @return list<string>
     */
    private function mailerProblems(string $mailer, array $seen): array
    {
        if (\in_array($mailer, $seen, true)) {
            return ['il mailer di produzione si richiama in tondo (mail.mailers): gli allarmi di backup non partono'];
        }
        $config = config("mail.mailers.{$mailer}");
        if (! \is_array($config)) {
            return ["il mailer di produzione «{$mailer}» non e' definito (mail.mailers): gli allarmi di backup non partono"];
        }
        $transport = \is_string($config['transport'] ?? null) ? mb_strtolower(trim($config['transport'])) : '';
        if (\in_array($transport, ['', 'log', 'array', 'null'], true)) {
            return ['il mailer di produzione non consegna (transport log/array/null): gli allarmi di backup restano sul server'];
        }
        if (\in_array($transport, ['failover', 'roundrobin'], true)) {
            $nested = $this->strings($config['mailers'] ?? null);
            if ($nested === []) {
                return ['il mailer di produzione non consegna (failover/roundrobin senza mailer): gli allarmi di backup restano sul server'];
            }
            $problems = [];
            foreach ($nested as $child) {
                $problems = [...$problems, ...$this->mailerProblems($child, [...$seen, $mailer])];
            }

            return $problems;
        }
        if (! \in_array($transport, ['smtp', 'ses', 'postmark', 'resend', 'sendmail', 'mailgun', 'mandrill'], true)) {
            return ["il mailer di produzione usa un transport ignoto «{$transport}» (mail.mailers): gli allarmi di backup non partono"];
        }
        if ($transport === 'smtp') {
            $host = $config['host'] ?? null;
            if (! $this->present($host) || $this->isPlaceholder($host)
                || preg_match('/(^|\.)example\.(com|org|net)$/', mb_strtolower(rtrim(trim(\is_string($host) ? $host : ''), '.'))) === 1
                || preg_match('/\.(invalid|test|example|localhost|local|lan|internal|home)$/', mb_strtolower(rtrim(trim(\is_string($host) ? $host : ''), '.'))) === 1) {
                return ['il mailer di produzione non consegna (host smtp vuoto, placeholder o di esempio): gli allarmi di backup restano sul server'];
            }
        }

        return [];
    }

    /**
     * localhost, 127.0.0.0/8, ::1 (anche espanso), ip6-localhost e
     * localhost.localdomain sono lo stesso server; punto finale, porta,
     * schema e forma Unicode piena non cambiano l'host.
     */
    private function normalizeHost(string $host): string
    {
        $normalized = trim($host);
        if (class_exists(\Normalizer::class)) {
            $unicode = \Normalizer::normalize($normalized, \Normalizer::FORM_KC);
            $normalized = \is_string($unicode) && $unicode !== '' ? $unicode : $normalized;
        }
        $normalized = mb_strtolower(trim($normalized));
        if (str_contains($normalized, '://')) {
            $normalized = substr($normalized, (int) strpos($normalized, '://') + 3);
            $normalized = explode('/', $normalized)[0];
            if (str_contains($normalized, '@')) {
                $normalized = substr($normalized, (int) strrpos($normalized, '@') + 1);
            }
        }
        if (preg_match('/^\[([^\]]+)\](:\d+)?$/', $normalized, $bracketed) === 1) {
            $normalized = $bracketed[1] ?? $normalized;
        }
        $normalized = rtrim(trim($normalized, '[]'), '.');
        if (substr_count($normalized, ':') === 1) {
            $normalized = rtrim(substr($normalized, 0, (int) strpos($normalized, ':')), '.');
            $normalized = trim($normalized, '[]');
        }
        // Cluster AN: forma inet_aton (127.1, decimale, esadecimale, ottale),
        // IPv4-mapped e IDN punycode sono lo stesso host della forma canonica,
        // anche per l'identita' fisica del database e il tenant fallback.
        if (\function_exists('idn_to_ascii') && preg_match('/\\P{ASCII}/u', $normalized) === 1) {
            $ascii = idn_to_ascii($normalized, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
            $normalized = \is_string($ascii) && $ascii !== '' ? mb_strtolower($ascii) : $normalized;
        }
        try {
            $packed = inet_pton($normalized);
        } catch (\Throwable) {
            $packed = '';
        }
        if (\strlen($packed) === 16) {
            $normalized = str_starts_with($packed, "\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\xff\xff")
                ? (inet_ntop(substr($packed, 12)) ?: $normalized)
                : (inet_ntop($packed) ?: $normalized);
        } else {
            $normalized = $this->canonicalIpv4($normalized) ?? $normalized;
        }
        if (\in_array($normalized, ['localhost', 'ip6-localhost', 'localhost.localdomain', '::1', '0:0:0:0:0:0:0:1', '::', '0.0.0.0'], true)
            || str_ends_with($normalized, '.localhost')
            || preg_match('/^127\.\d{1,3}\.\d{1,3}\.\d{1,3}$/', $normalized) === 1) {
            return 'localhost';
        }

        return $normalized;
    }

    /**
     * Base + varianti read/write appiattite: Laravel ammette read/write come
     * lista di configurazioni e ne sceglie una a caso (cluster AN).
     *
     * @param  array<mixed>  $config
     * @return list<array<mixed>>
     */
    private function connectionVariants(array $config): array
    {
        $variants = [$config];
        foreach (['read', 'write'] as $variantName) {
            $part = $config[$variantName] ?? null;
            if (! \is_array($part)) {
                continue;
            }
            if (array_is_list($part)) {
                foreach ($part as $item) {
                    if (\is_array($item)) {
                        $variants[] = $item;
                    }
                }
            } else {
                $variants[] = $part;
            }
        }

        return $variants;
    }

    /** IPv4 inet_aton (1-4 parti dec/oct/hex) in forma puntata canonica. */
    private function canonicalIpv4(string $host): ?string
    {
        $parts = explode('.', $host);
        if (\count($parts) > 4) {
            return null;
        }
        $values = [];
        foreach ($parts as $part) {
            if (preg_match('/^0[xX][0-9a-fA-F]+$/', $part) === 1) {
                $values[] = (int) hexdec($part);
            } elseif (preg_match('/^0[0-7]+$/', $part) === 1) {
                $values[] = (int) octdec($part);
            } elseif (preg_match('/^(0|[1-9]\d*)$/', $part) === 1) {
                $values[] = (int) $part;
            } else {
                return null;
            }
        }
        $count = \count($values);
        foreach (array_slice($values, 0, -1) as $value) {
            if ($value > 255) {
                return null;
            }
        }
        $last = $values[$count - 1];
        if ($last >= 256 ** (5 - $count)) {
            return null;
        }
        $address = $last;
        for ($i = 0; $i < $count - 1; $i++) {
            $address += $values[$i] << (24 - 8 * $i);
        }

        return implode('.', [($address >> 24) & 255, ($address >> 16) & 255, ($address >> 8) & 255, $address & 255]);
    }

    /** Percorso canonico: symlink risolto se esiste, altrimenti . e .. risolti a mano. */
    private function normalizePath(string $path): string
    {
        $path = trim(str_replace('\\', '/', $path));
        if ($path === '') {
            return '';
        }
        $real = $this->safeRealpath($path);
        if ($real !== null) {
            return rtrim(str_replace('\\', '/', $real), '/') ?: '/';
        }
        // Antenato esistente (magari symlink) + resto: link/backups dove link
        // punta a public e' public/backups anche se backups non esiste ancora.
        $ancestor = $path;
        $suffix = '';
        while ($ancestor !== '' && $ancestor !== '/' && $this->safeRealpath($ancestor) === null) {
            $suffix = '/'.basename($ancestor).$suffix;
            $ancestor = \dirname($ancestor);
        }
        $ancestorReal = $ancestor !== '' ? $this->safeRealpath($ancestor) : null;
        if ($ancestorReal !== null && $suffix !== '') {
            $path = $ancestorReal.$suffix;
        }
        $absolute = str_starts_with($path, '/');
        $segments = [];
        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                array_pop($segments);

                continue;
            }
            $segments[] = $segment;
        }

        return ($absolute ? '/' : '').implode('/', $segments) ?: ($absolute ? '/' : '.');
    }

    private function safeRealpath(string $path): ?string
    {
        try {
            return safeRealpath($path);
        } catch (\Throwable) {
            return null;
        }
    }

    /** Vero se $path e' $ancestor o sta sotto $ancestor (percorsi gia' normalizzati). */
    private function isPathWithin(string $path, string $ancestor): bool
    {
        return $path === $ancestor || str_starts_with($path, rtrim($ancestor, '/').'/');
    }

    /**
     * D105 (#169): i modi `private` dichiarati per il disco locale
     * non devono dare lettura/scrittura/esecuzione a gruppo o altri.
     * Forma ignota o malformata = non privato (fail-closed).
     */
    private function privatePermissionsArePrivate(mixed $permissions): bool
    {
        if (! \is_array($permissions)) {
            return false;
        }
        foreach (['file', 'dir'] as $kind) {
            $modes = $permissions[$kind] ?? null;
            if ($modes === null) {
                continue;
            }
            if (! \is_array($modes) || ! \array_key_exists('private', $modes)) {
                return false;
            }
            $mode = $modes['private'];
            if (\is_string($mode) && preg_match('/\A0?[0-7]{3,4}\z/', trim($mode)) === 1) {
                $mode = octdec(trim($mode));
            }
            if (! \is_int($mode) || $mode < 0 || ($mode & 0o077) !== 0) {
                return false;
            }
        }

        return true;
    }

    /** Placeholder da esempio non sostituito: mai un valore vero. Non si stampa mai. */
    private function isPlaceholder(mixed $value): bool
    {
        if (! \is_string($value)) {
            return false;
        }
        // D180: la stessa grafia equivalente degli scope (#200):
        // fullwidth si piega (NFKC), zero-width e segni combinanti
        // si tolgono, omoglifi cirillici/greci sono quelle lettere.
        // `backup-test` scritto in qualunque modo e' un segnaposto.
        $normalized = trim($value);
        if (class_exists(\Normalizer::class)) {
            $unicode = \Normalizer::normalize($normalized, \Normalizer::FORM_KC);
            $normalized = \is_string($unicode) ? $unicode : $normalized;
        }
        $normalized = strtr($normalized, [
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o',
            "\u{0440}" => 'p', "\u{0441}" => 'c', "\u{0445}" => 'x',
            "\u{0443}" => 'y', "\u{0456}" => 'i', "\u{0458}" => 'j',
            "\u{0455}" => 's', "\u{04BB}" => 'h',
            "\u{0410}" => 'A', "\u{0412}" => 'B', "\u{0415}" => 'E',
            "\u{041A}" => 'K', "\u{041C}" => 'M', "\u{041D}" => 'H',
            "\u{041E}" => 'O', "\u{0420}" => 'P', "\u{0421}" => 'C',
            "\u{0422}" => 'T', "\u{0425}" => 'X',
            "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03BF}" => 'o',
            "\u{03C1}" => 'p', "\u{03C4}" => 't', "\u{03C5}" => 'u',
            "\u{03C7}" => 'x', "\u{03BA}" => 'k', "\u{03BD}" => 'v',
            "\u{03B9}" => 'i',
        ]);
        if (class_exists(\Normalizer::class)) {
            $decomposed = \Normalizer::normalize($normalized, \Normalizer::FORM_KD);
            $normalized = \is_string($decomposed) ? $decomposed : $normalized;
        }
        $normalized = preg_replace('/[\p{Cf}\p{Mn}\p{Me}\p{Mc}]+/u', '', $normalized) ?? $normalized;
        $normalized = mb_strtolower(trim($normalized));

        return preg_match('/\A__[a-z0-9_]+__\z/', $normalized) === 1
            // D118: segnaposto sinonimi come nel multicanale
            // (D105): demo/fake/sample/mock/dummy/test come token.
            // D150: anche ambienti non-prod (staging/collaudo/
            // sandbox/preview/preprod), separatore punto (i bucket
            // S3 lo ammettono: backup.test) e cifra attaccata al
            // token (backup-test01, test01-backup).
            || preg_match('/\A(demo|fake|sample|mock|dummy|tests?|testing|staging|collaudo|sandbox|preview|preprod|bozza|draft|beta|prova|qa|uat|dev)\d*([-_.]|\z)/', $normalized) === 1
            // D134: token test anche in mezzo o in coda
            // (backup-test, backup-test-01), non solo in testa.
            // D166: anche bozza/draft/beta/qa/uat/dev e il
            // plurale tests/testing (backup-tests passava), e la
            // forma attaccata senza separatore (backuptest,
            // testbackup-01).
            || preg_match('/[-_.](demo|fake|sample|mock|dummy|tests?|testing|staging|collaudo|sandbox|preview|preprod|bozza|draft|beta|prova|qa|uat|dev)\d*([-_.]|\z)/', $normalized) === 1
            || preg_match('/\A(backup|bucket)(tests?|testing|staging|collaudo|sandbox|preview|preprod|bozza|draft|beta|prova)\d*([-_.]|\z)/', $normalized) === 1
            || preg_match('/\A(tests?|testing|staging|collaudo|sandbox|preview|preprod|bozza|draft|beta|prova)(backup|bucket)\d*([-_.]|\z)/', $normalized) === 1
            || \in_array($normalized, ['changeme', 'change-me', 'placeholder', 'xxx', '*', 'todo', 'tbd', 'n/a', 'null', 'none', 'undefined'], true)
            || str_contains($normalized, 'placeholder')
            || str_contains($normalized, 'example')
            || str_starts_with($normalized, 'your-')
            || str_starts_with($normalized, 'your_')
            || str_starts_with($normalized, '${')
            || (str_starts_with($normalized, '<') && str_ends_with($normalized, '>'));
    }

    private function present(mixed $value): bool
    {
        return \is_string($value) && trim($value) !== '';
    }

    /**
<<<<<<< .merge_file_THG73b
     * D200: una lista config e' valida solo se ogni voce e' gia'
     * nella forma esatta che il runtime usa: stringa non vuota,
     * senza spazi ai bordi (strings() li ripuliva solo qui) e
     * senza doppioni.
     */
    private function malformedStringList(mixed $value): bool
    {
        if (! \is_array($value)) {
            return true;
        }
        foreach ($value as $item) {
            if (! \is_string($item) || trim($item) === '' || trim($item) !== $item) {
                return true;
            }
        }

        return \count($value) !== \count(array_unique($value));
    }

    /**
=======
>>>>>>> .merge_file_PUnapE
     * @return list<string>
     */
    private function strings(mixed $value): array
    {
        if (! \is_array($value)) {
            return [];
        }

        return array_values(array_filter(
            array_map(static fn (mixed $item): string => \is_string($item) ? trim($item) : '', $value),
            static fn (string $item): bool => $item !== '',
        ));
    }
}
