<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Modules\Xot\Actions\Backup\InspectBackupArchiveAction;
use Modules\Xot\Actions\Backup\VerifyBackupDumpAction;
use Modules\Xot\Datas\BackupArchiveData;
use Symfony\Component\Process\Process;
use ZipArchive;

use function Safe\fclose;
use function Safe\file_put_contents;
use function Safe\fopen;
use function Safe\mkdir;
use function Safe\rmdir;
use function Safe\unlink;

/**
 * Ripristina una connessione MySQL da un archivio di `backup:run`.
 *
 * REQ-34 e REQ-35 della gara Viveracqua (module_quaeris_fila5#169, #73). Il backup era
 * schedulato e il runbook lo sapeva ripristinare solo a mano: scaricare l'archivio, aprirlo con
 * 7-Zip, `gunzip`, `mysql < dump`. Quattro passi battuti a mano sotto pressione, su un database
 * vivo, senza che nessuno abbia guardato prima se il dump si legge.
 *
 * Qui i passi sono gli stessi, nell'ordine che li rende reversibili:
 * 1. l'archivio si guarda (InspectBackupArchiveAction): si apre, contiene dump, i dump si decifrano;
 * 2. il dump scelto si estrae in una cartella temporanea e si legge TUTTO (VerifyBackupDumpAction):
 *    per un dump gzip si confrontano CRC32 e dimensione col trailer dell'archivio, cioe' si sa se
 *    e' troncato o corrotto prima che una sola riga arrivi al database;
 * 3. in produzione serve `--force` e il nome del database scritto a mano: senza, il comando esce
 *    senza aver scritto niente, e questo vale anche quando gira senza terminale;
 * 4. solo allora il dump entra in `mysql`, e alla fine il comando stampa quanto e' durato — e' il
 *    numero che la prova periodica di ripristino registra in docs/audit/dr-test-log.md (REQ-35).
 *
 * Il comando NON sceglie l'archivio al posto di chi lo esegue e non scarica niente dal disco di
 * backup: `php artisan backup:list` dice cosa c'e', l'archivio si porta in locale e si passa qui.
 */
class DatabaseRestoreCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'database:restore
                            {archive : Percorso locale dell\'archivio .zip prodotto da backup:run}
                            {--connection= : Connessione da ripristinare (default: quella di default)}
                            {--dump= : Voce dello zip da ripristinare, se il nome della connessione non basta}
                            {--password= : Password dell\'archivio (default: BACKUP_ARCHIVE_PASSWORD)}
                            {--dry-run : Verifica l\'archivio e dice cosa farebbe, senza scrivere}
                            {--force : Necessaria in produzione, insieme alla conferma scritta}';

    /**
     * @var string
     */
    protected $description = 'Ripristina una connessione da un archivio di backup, dopo averne verificato l\'integrita\'';

    public function handle(): int
    {
        $archive = (string) $this->argument('archive');
        $passwordOption = $this->option('password');
        $password = is_string($passwordOption) && $passwordOption !== ''
            ? $passwordOption
            : (is_string($configured = config('backup.backup.password')) ? $configured : null);

        $data = app(InspectBackupArchiveAction::class)->execute($archive, $password);
        $this->report($data);

        if (! $data->isRestorable()) {
            foreach ($data->problems as $problem) {
                $this->error($problem);
            }

            return self::FAILURE;
        }

        $connection = $this->connectionName();
        $credentials = $this->credentials($connection);
        if ($credentials === null) {
            return self::FAILURE;
        }

        $entry = $this->dumpEntry($data, $connection);
        if ($entry === null) {
            return self::FAILURE;
        }

        $this->line(sprintf('Dump scelto: `%s` -> connessione `%s`, database `%s`.', $entry, $connection, $credentials['database']));

        if ($this->option('dry-run') === true) {
            $this->info('Prova a vuoto: niente e\' stato scritto.');

            return self::SUCCESS;
        }

        if (! $this->confirmedForEnvironment($credentials['database'])) {
            return self::FAILURE;
        }

        return $this->restore($archive, $entry, $password, $credentials);
    }

    private function report(BackupArchiveData $data): void
    {
        $this->line(sprintf(
            'Archivio %s: %d byte, %s, %d dump, %d file.',
            $data->path,
            $data->size,
            $data->encrypted ? 'cifrato' : 'in chiaro',
            count($data->databaseDumps),
            $data->fileCount,
        ));

        foreach ($data->databaseDumps as $name => $bytes) {
            $this->line(sprintf('  - %s (%d byte)', $name, $bytes));
        }
    }

    private function connectionName(): string
    {
        $option = $this->option('connection');
        if (is_string($option) && $option !== '') {
            return $option;
        }

        $default = config('database.default');

        return is_string($default) ? $default : 'mysql';
    }

    /**
     * I parametri della connessione, o null (con il motivo gia' stampato) se non e' ripristinabile.
     *
     * @return array{database: string, host: string, port: string, username: string, password: string}|null
     */
    private function credentials(string $connection): ?array
    {
        $config = config('database.connections.'.$connection);
        if (! is_array($config)) {
            $this->error(sprintf('La connessione `%s` non esiste in config/database.php.', $connection));

            return null;
        }

        if (($config['driver'] ?? null) !== 'mysql') {
            $this->error(sprintf('`%s` non e\' una connessione MySQL: questo comando ripristina solo dump MySQL.', $connection));

            return null;
        }

        $database = $config['database'] ?? null;
        if (! is_string($database) || $database === '') {
            $this->error(sprintf('La connessione `%s` non ha un nome di database.', $connection));

            return null;
        }

        return [
            'database' => $database,
            'host' => is_scalar($config['host'] ?? null) ? (string) $config['host'] : '127.0.0.1',
            'port' => is_scalar($config['port'] ?? null) ? (string) $config['port'] : '3306',
            'username' => is_scalar($config['username'] ?? null) ? (string) $config['username'] : '',
            'password' => is_scalar($config['password'] ?? null) ? (string) $config['password'] : '',
        ];
    }

    /** La voce dello zip da ripristinare, o null (con il motivo gia' stampato) se e' ambigua. */
    private function dumpEntry(BackupArchiveData $data, string $connection): ?string
    {
        $option = $this->option('dump');
        if (is_string($option) && $option !== '') {
            if (! array_key_exists($option, $data->databaseDumps)) {
                $this->error(sprintf('Nell\'archivio non c\'e\' la voce `%s`.', $option));

                return null;
            }

            return $option;
        }

        $entry = $data->dumpFor($connection);
        if ($entry !== null) {
            return $entry;
        }

        if (count($data->databaseDumps) === 1) {
            return (string) array_key_first($data->databaseDumps);
        }

        $this->error(sprintf(
            'Piu\' dump e nessuno che nomini solo `%s`: scegliere con --dump fra %s.',
            $connection,
            implode(', ', array_keys($data->databaseDumps)),
        ));

        return null;
    }

    /**
     * In produzione il ripristino sovrascrive dati vivi: servono `--force` e il nome del database
     * scritto per esteso. Senza terminale la domanda non ha risposta e il comando si ferma: e' il
     * caso del cron, dove un ripristino non deve mai partire da solo.
     */
    private function confirmedForEnvironment(string $database): bool
    {
        if (! app()->isProduction()) {
            return true;
        }

        if ($this->option('force') !== true) {
            $this->error('Ambiente di produzione: serve --force, e comunque la conferma scritta.');

            return false;
        }

        $answer = $this->ask(sprintf('Scrivere il nome del database da sovrascrivere (`%s`) per confermare', $database));
        if ($answer !== $database) {
            $this->error('Conferma non corrispondente: niente e\' stato scritto.');

            return false;
        }

        return true;
    }

    /**
     * @param  array{database: string, host: string, port: string, username: string, password: string}  $credentials
     */
    private function restore(string $archive, string $entry, ?string $password, array $credentials): int
    {
        $workDir = $this->makeWorkDir();
        $startedAt = microtime(true);

        try {
            $dumpPath = $this->extract($archive, $entry, $password, $workDir);
            if ($dumpPath === null) {
                return self::FAILURE;
            }

            $check = app(VerifyBackupDumpAction::class)->execute($dumpPath);
            if (! $check->isValid()) {
                $this->error(($check->problem ?? 'Dump illeggibile.').' Niente e\' stato scritto.');

                return self::FAILURE;
            }

            $this->info(sprintf('Dump verificato: %d byte di SQL leggibili.', $check->bytes));

            $exitCode = $this->runMysql($dumpPath, $credentials, $workDir);
        } finally {
            $this->cleanUp($workDir);
        }

        $seconds = round(microtime(true) - $startedAt, 1);
        if ($exitCode !== self::SUCCESS) {
            $this->error(sprintf('Ripristino fallito dopo %s secondi.', $seconds));

            return $exitCode;
        }

        $this->info(sprintf(
            'Ripristino di `%s` completato in %s secondi. Registrare durata ed esito in docs/audit/dr-test-log.md (REQ-35).',
            $credentials['database'],
            $seconds,
        ));

        return self::SUCCESS;
    }

    private function makeWorkDir(): string
    {
        $base = config('backup.backup.temporary_directory');
        $parent = is_string($base) && $base !== '' ? $base : storage_path('app/backup-temp');
        $dir = rtrim($parent, \DIRECTORY_SEPARATOR).\DIRECTORY_SEPARATOR.'restore-'.Str::random(12);
        mkdir($dir, 0700, true);

        return $dir;
    }

    /** Il percorso del dump estratto, o null se l'estrazione non riesce. */
    private function extract(string $archive, string $entry, ?string $password, string $workDir): ?string
    {
        $zip = new ZipArchive;
        if ($zip->open($archive, ZipArchive::RDONLY) !== true) {
            $this->error('Lo zip non si riapre per l\'estrazione: '.$archive);

            return null;
        }

        if ($password !== null && $password !== '') {
            $zip->setPassword($password);
        }

        $extracted = $zip->extractTo($workDir, [$entry]);
        $zip->close();

        if ($extracted !== true) {
            $this->error(sprintf('La voce `%s` non si estrae: password sbagliata o archivio corrotto.', $entry));

            return null;
        }

        $path = $workDir.\DIRECTORY_SEPARATOR.$entry;

        return is_file($path) ? $path : null;
    }

    /**
     * Il dump come flusso di SQL in chiaro: dietro `compress.zlib://` se e' gzip, altrimenti il file.
     *
     * @return resource|null
     */
    private function openDump(string $path)
    {
        try {
            return VerifyBackupDumpAction::isGzip($path)
                ? fopen('compress.zlib://'.$path, 'rb')
                : fopen($path, 'rb');
        } catch (\Throwable $throwable) {
            $this->error($throwable->getMessage());

            return null;
        }
    }

    /**
     * @param  array{database: string, host: string, port: string, username: string, password: string}  $credentials
     */
    private function runMysql(string $dumpPath, array $credentials, string $workDir): int
    {
        // Le credenziali in un file, non in argv: su `ps` la riga di comando la legge chiunque.
        $optionsFile = $workDir.\DIRECTORY_SEPARATOR.'client.cnf';
        file_put_contents($optionsFile, $this->optionsFileContent($credentials));

        $stream = $this->openDump($dumpPath);
        if ($stream === null) {
            return self::FAILURE;
        }

        $process = new Process([
            'mysql',
            '--defaults-extra-file='.$optionsFile,
            $credentials['database'],
        ]);
        $process->setTimeout(null);
        $process->setInput($stream);
        $process->run(function (string $type, string $buffer): void {
            if ($type === Process::ERR) {
                $this->error(rtrim($buffer));
            }
        });

        fclose($stream);

        return $process->isSuccessful() ? self::SUCCESS : self::FAILURE;
    }

    /**
     * @param  array{database: string, host: string, port: string, username: string, password: string}  $credentials
     */
    private function optionsFileContent(array $credentials): string
    {
        // In un file di opzioni MySQL la barra rovesciata e' un carattere di escape: va raddoppiata,
        // altrimenti una password che la contiene arriva storta e l'accesso fallisce senza spiegazioni.
        $escape = static fn (string $value): string => str_replace(['\\', '"'], ['\\\\', '\\"'], $value);

        return "[client]\n"
            .'host="'.$escape($credentials['host']).'"'."\n"
            .'port='.$credentials['port']."\n"
            .'user="'.$escape($credentials['username']).'"'."\n"
            .'password="'.$escape($credentials['password']).'"'."\n";
    }

    private function cleanUp(string $workDir): void
    {
        if (! is_dir($workDir)) {
            return;
        }

        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($workDir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($items as $item) {
            if (! $item instanceof \SplFileInfo) {
                continue;
            }

            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }

        rmdir($workDir);
    }
}
