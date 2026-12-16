<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Xot\Actions\Backup\CheckRestoreTargetAction;
use Modules\Xot\Actions\Backup\GetBackupDumpChunksAction;
use Modules\Xot\Actions\Backup\GetBackupDumpsAction;
use Modules\Xot\Actions\Backup\RestoreBackupDumpAction;

/**
 * Prova di ripristino di un archivio di spatie/laravel-backup (module_quaeris_fila5#169).
 *
 * Prudente per costruzione, perche' qui si sbaglia una volta sola e sul dato:
 * - dry-run di default: verifica password e integrita' di ogni dump e controlla i bersagli, non
 *   scrive nulla; serve `--execute` per ripristinare;
 * - rifiuta di girare con APP_ENV=production, anche in dry-run;
 * - la password dell'archivio viene solo da `backup.backup.password` (BACKUP_ARCHIVE_PASSWORD),
 *   mai da un argomento: finirebbe nella cronologia della shell e in `ps`;
 * - ripristina solo in database con nome esplicito terminante in `_restore_test`, gia' esistenti e
 *   vuoti (CheckRestoreTargetAction): mai sopra dati.
 * Il ripristino reale in produzione non passa da qui: e' una decisione del responsabile, passi in
 * `docs/audit/runbook-dr.md`.
 */
final class BackupRestoreTestCommand extends Command
{
    protected $signature = 'backup:restore-test
                            {archive : Archivio .zip del backup, gia\' scaricato}
                            {--map=* : database_nell_archivio:database_di_prova (il secondo termina in _restore_test)}
                            {--connection=mysql : Connessione da cui prendere server e credenziali}
                            {--execute : Ripristina davvero (senza, solo controlli)}';

    protected $description = 'Verifica un archivio di backup e lo ripristina in database _restore_test (dry-run di default, mai in produzione)';

    public function handle(
        GetBackupDumpsAction $listDumps,
        GetBackupDumpChunksAction $readDump,
        CheckRestoreTargetAction $checkTarget,
        RestoreBackupDumpAction $restoreDump,
    ): int {
        if (app()->environment('production')) {
            $this->error('Rifiutato: APP_ENV=production. La prova di ripristino si fa in staging o su una macchina di prova.');

            return self::FAILURE;
        }

        $archive = $this->argument('archive');
        if (! \is_string($archive) || ! is_file($archive)) {
            $this->error('Archivio non trovato.');

            return self::FAILURE;
        }

        $password = config('backup.backup.password');
        $password = \is_string($password) && $password !== '' ? $password : null;
        $connection = $this->option('connection');
        $connection = \is_string($connection) ? $connection : 'mysql';
        $execute = $this->option('execute') === true;

        try {
            $dumps = $listDumps->execute($archive);
            foreach ($dumps as $entry => $database) {
                $bytes = 0;
                foreach ($readDump->execute($archive, $entry, $password) as $chunk) {
                    $bytes += \strlen($chunk);
                }
                $this->info("Dump di «{$database}»: integro, {$bytes} byte decompressi.");
            }

            $map = $this->parseMap($dumps);
            foreach ($map as $source => $target) {
                $checkTarget->execute($connection, $source, $target);
                $this->info("Bersaglio «{$target}» ammesso: esiste ed e' vuoto.");
            }

            if (! $execute) {
                $this->line($map === []
                    ? 'Dry-run: nessun --map, solo verifica dell\'archivio. Nulla e\' stato scritto.'
                    : 'Dry-run: nulla e\' stato scritto. Aggiungi --execute per ripristinare nei bersagli indicati.');

                return self::SUCCESS;
            }

            if ($map === []) {
                $this->error('--execute richiede almeno un --map database_nell_archivio:database_di_prova_restore_test.');

                return self::FAILURE;
            }

            foreach ($map as $source => $target) {
                $entry = (string) array_search($source, $dumps, true);
                $started = microtime(true);
                $restoreDump->execute($connection, $target, $readDump->execute($archive, $entry, $password));
                $tables = data_get(DB::connection($connection)->selectOne('select count(*) as n from information_schema.tables where table_schema = ?', [$target]), 'n');
                $this->info(sprintf('«%s» ripristinato in «%s» in %.1f s: %s tabelle.', $source, $target, microtime(true) - $started, \is_scalar($tables) ? (string) $tables : '?'));
            }
        } catch (\Exception $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /**
     * @param  array<string, string>  $dumps  voce => database di origine
     * @return array<string, string> database di origine => bersaglio
     *
     * @throws \InvalidArgumentException
     */
    private function parseMap(array $dumps): array
    {
        $map = [];
        $options = $this->option('map');
        foreach (\is_array($options) ? $options : [] as $pair) {
            $parts = \is_string($pair) ? explode(':', $pair) : [];
            if (\count($parts) !== 2 || ! \in_array($parts[0], $dumps, true)) {
                throw new \InvalidArgumentException('--map non valido: serve database_nell_archivio:database_di_prova, con il primo tra i dump dell\'archivio ('.implode(', ', $dumps).').');
            }
            if (isset($map[$parts[0]]) || \in_array($parts[1], $map, true)) {
                throw new \InvalidArgumentException("--map ripetuto: ogni dump e ogni bersaglio compare una sola volta ({$parts[0]}:{$parts[1]}).");
            }
            $map[$parts[0]] = $parts[1];
        }

        return $map;
    }
}
