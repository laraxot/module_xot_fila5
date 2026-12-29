<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Illuminate\Support\Facades\DB;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Svuota un database di prova dopo una prova di ripristino riuscita o fallita (quaeris-tv/base_quaeris_fila5#1284).
 *
 * Una prova pianificata trova il bersaglio pieno della volta prima e CheckRestoreTargetAction, giustamente, lo
 * rifiuta. Qui si tolgono viste e tabelle, solo in un database `..._restore_test` che non sia dell'applicazione.
 * Il chiamante deve averlo trovato vuoto prima di ripristinare: cosi' si cancella solo cio' che la prova ha scritto.
 * Alla fine si richiede di nuovo «ammesso e vuoto» a CheckRestoreTargetAction: un resto (routine, evento) e' un errore.
 */
final class EmptyRestoreTargetAction
{
    use QueueableAction;

    /**
     * @throws \InvalidArgumentException se il bersaglio non e' ammesso o non resta vuoto
     */
    public function execute(string $connection, string $sourceDatabase, string $target): void
    {
        if (preg_match('/^[A-Za-z0-9_]{1,50}'.preg_quote(CheckRestoreTargetAction::SUFFIX, '/').'$/', $target) !== 1) {
            throw new \InvalidArgumentException("Il database «{$target}» non e' un database di prova: non si svuota.");
        }
        $configured = (new GetMysqlConnectionSettingsAction)->configuredDatabases();
        if ($configured === null || \in_array(strtolower($target), array_map('strtolower', $configured), true)) {
            throw new \InvalidArgumentException("Il database «{$target}» e' dell'applicazione, o la configurazione non si legge: non si svuota.");
        }

        DB::connection($connection)->usingWritePdo(static function ($conn) use ($target): void {
            $rows = $conn->select('select table_name as name, table_type as kind from information_schema.tables where table_schema = ?', [$target]);
            $conn->statement('SET SESSION foreign_key_checks = 0');
            try {
                foreach ($rows as $row) {
                    $name = data_get($row, 'name');
                    if (! \is_string($name) || $name === '') {
                        continue;
                    }
                    $kind = data_get($row, 'kind') === 'VIEW' ? 'VIEW' : 'TABLE';
                    $conn->statement("DROP {$kind} `{$target}`.`".str_replace('`', '``', $name).'`');
                }
            } finally {
                $conn->statement('SET SESSION foreign_key_checks = 1');
            }
        });

        (new CheckRestoreTargetAction)->execute($connection, $sourceDatabase, $target);
    }
}
