<?php

declare(strict_types=1);
/**
 * @see https://github.com/paulvl/backup/blob/master/src/Console/Commands/MysqlDump.php
 */

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Webmozart\Assert\Assert;

use function Safe\exec;
use function Safe\filesize;

class DatabaseBackUpCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dump your Mysql database to a file';

    /**
     * Execute the console command.
     *
     * L'esito va verificato (module_quaeris_fila5#73). `exec()` usa la shell senza
     * pipefail: se mysqldump fallisce e gzip riesce, l'exit e' 0 e un gzip di stdout
     * vuoto scrive comunque l'header, quindi il file non e' vuoto. `dumpCommand()`
     * antepone `set -o pipefail`, cosi' l'exit e' quello di mysqldump.
     * Nota: la password resta nella riga di comando come prima (visibile in `ps`); e' un
     * debito noto del percorso legacy `database:backup` — il backup schedulato REQ-31/32 e'
     * spatie/laravel-backup (routes/console.php), che non espone credenziali in argv.
     */
    public function handle(): int
    {
        $filename = 'backup-'.Carbon::now()->format('Y-m-d').'.gz';
        $backupPath = storage_path('app/backup/'.$filename);
        Assert::string(
            $backupPath = Str::replace(['/', '\\'], [\DIRECTORY_SEPARATOR, \DIRECTORY_SEPARATOR], $backupPath),
            'wip',
        );
        Assert::string($user = config('database.connections.mysql.username'));
        Assert::string($password = config('database.connections.mysql.password'));
        Assert::string($host = config('database.connections.mysql.host'));
        Assert::string($database = config('database.connections.mysql.database'));
        $command = $this->dumpCommand($user, $password, $host, $database, $backupPath);

        $returnVar = null;
        $output = null;
        // echo $command;
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            $this->error(sprintf('database:backup fallito: mysqldump/gzip ha restituito %d.', $returnVar));

            return self::FAILURE;
        }

        // Anche con exit 0, un file vuoto o assente non e' un backup.
        clearstatcache(true, $backupPath);
        if (! is_file($backupPath) || filesize($backupPath) === 0) {
            $this->error('database:backup fallito: file di dump assente o vuoto ('.$backupPath.').');

            return self::FAILURE;
        }

        $this->info('Backup scritto in '.$backupPath);

        return self::SUCCESS;
    }

    /**
     * Pipeline del dump legacy. Senza `pipefail` l'exit di `exec()` e' quello di gzip.
     */
    protected function dumpCommand(string $user, string $password, string $host, string $database, string $backupPath): string
    {
        return 'set -o pipefail; '.
            'mysqldump --user='.
            $user.
            ' --password='.
            $password.
            ' --host='.
            $host.
            ' '.
            $database.
            '  | gzip > '.
            $backupPath;
    }
}
