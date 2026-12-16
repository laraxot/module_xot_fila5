<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Illuminate\Support\Facades\DB;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Decide se un database puo' ricevere il ripristino di un dump (module_quaeris_fila5#169).
 *
 * Il ripristino non distrugge mai dati: il dump di spatie porta `DROP TABLE IF EXISTS`, quindi
 * sopra un database vivo cancellerebbe le tabelle. Per questo il bersaglio deve essere un database
 * di prova col nome che lo dice (`..._restore_test`), diverso da quello di origine e da ogni
 * database che l'applicazione ha in configurazione, che esiste gia' (non lo crea questo comando) ed
 * e' vuoto.
 */
final class CheckRestoreTargetAction
{
    use QueueableAction;

    public const string SUFFIX = '_restore_test';

    /**
     * @throws \InvalidArgumentException con il motivo del rifiuto
     */
    public function execute(string $connection, string $sourceDatabase, string $target): void
    {
        // Solo caratteri sicuri in un identificatore (niente apici, punti, trattini) e al massimo 64
        // caratteri in tutto, il limite di MySQL.
        if (preg_match('/^[A-Za-z0-9_]{1,50}'.preg_quote(self::SUFFIX, '/').'$/', $target) !== 1) {
            throw new \InvalidArgumentException("Il database «{$target}» non e' un bersaglio ammesso: il nome deve terminare in ".self::SUFFIX.'.');
        }

        if ($target === $sourceDatabase) {
            throw new \InvalidArgumentException("Il bersaglio «{$target}» e' lo stesso database del dump.");
        }

        if (\in_array($target, $this->configuredDatabases(), true)) {
            throw new \InvalidArgumentException("Il bersaglio «{$target}» e' un database dell'applicazione: il ripristino non lo tocca.");
        }

        if ($this->count($connection, 'schemata', 'schema_name', $target) === 0) {
            throw new \InvalidArgumentException("Il database «{$target}» non esiste sul server della connessione «{$connection}»: va creato vuoto prima (questo comando non crea database).");
        }

        if ($this->count($connection, 'tables', 'table_schema', $target) > 0) {
            throw new \InvalidArgumentException("Il database «{$target}» non e' vuoto: il ripristino non sovrascrive tabelle esistenti.");
        }
    }

    /**
     * @return list<string>
     */
    private function configuredDatabases(): array
    {
        $connections = config('database.connections');
        if (! \is_array($connections)) {
            return [];
        }

        $names = [];
        foreach ($connections as $settings) {
            if (\is_array($settings) && \is_string($settings['database'] ?? null)) {
                $names[] = $settings['database'];
            }
        }

        return $names;
    }

    private function count(string $connection, string $table, string $column, string $schema): int
    {
        // `$table` e `$column` sono costanti di questa classe, mai input: il nome del database passa come parametro.
        $row = DB::connection($connection)->selectOne("select count(*) as n from information_schema.{$table} where {$column} = ?", [$schema]);
        $n = data_get($row, 'n');

        return \is_numeric($n) ? (int) $n : 0;
    }
}
