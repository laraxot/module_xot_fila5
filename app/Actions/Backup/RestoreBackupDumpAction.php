<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use Illuminate\Support\Facades\Process;
use Spatie\QueueableAction\QueueableAction;

/**
 * Manda un dump gia' verificato al client `mysql`, dentro un database di prova (module_quaeris_fila5#169).
 *
 * La password del server passa nell'ambiente del processo (`MYSQL_PWD`), mai negli argomenti, dove
 * la vedrebbe chiunque faccia `ps`. Il dump arriva dal generatore di GetBackupDumpChunksAction:
 * decompresso al volo, senza file in chiaro su disco. Il chiamante deve avere gia' passato
 * CheckRestoreTargetAction: qui non si controlla il bersaglio.
 */
final class RestoreBackupDumpAction
{
    use QueueableAction;

    /**
     * @param  \Generator<int, string>  $chunks
     *
     * @throws \RuntimeException se `mysql` esce con errore
     */
    public function execute(string $connection, string $targetDatabase, \Generator $chunks): void
    {
        $settings = config("database.connections.{$connection}");
        if (! \is_array($settings)) {
            throw new \RuntimeException("La connessione «{$connection}» non e' configurata.");
        }

        $command = ['mysql', '--protocol=tcp', '--default-character-set=utf8mb4'];
        foreach (['host' => 'host', 'port' => 'port', 'username' => 'user'] as $key => $option) {
            if (\is_scalar($settings[$key] ?? null) && (string) $settings[$key] !== '') {
                $command[] = "--{$option}=".(string) $settings[$key];
            }
        }
        $command[] = $targetDatabase;

        $password = \is_scalar($settings['password'] ?? null) ? (string) $settings['password'] : '';

        $result = Process::env(['MYSQL_PWD' => $password])
            ->input($chunks)
            ->forever()
            ->run($command);

        if ($result->failed()) {
            throw new \RuntimeException('mysql e\' uscito con errore '.($result->exitCode() ?? -1).': '.mb_substr(trim($result->errorOutput()), 0, 500));
        }
    }
}
