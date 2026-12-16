<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Modules\Xot\Actions\Staging\GetStagingViolationsByEnvironmentAction;

/**
 * Controlla che l'installazione con APP_ENV=staging sia isolata dalla produzione (REQ-37/38,
 * module_quaeris_fila5#75). Esce 1 se c'e' anche una sola violazione: va lanciato prima di aprire lo staging e a
 * ogni promozione. Fuori da staging non fa niente (exit 0). Non apre connessioni: legge solo la configurazione.
 */
final class StagingCheckCommand extends Command
{
    protected $signature = 'xot:staging:check';

    protected $description = 'Verifica che lo staging non punti a database di produzione, non abbia debug, non spedisca mail vere e abbia cookie di sessione sicuri';

    public function handle(GetStagingViolationsByEnvironmentAction $violationsOf): int
    {
        if (! app()->environment('staging')) {
            $this->info('APP_ENV non e\' staging: niente da controllare.');

            return self::SUCCESS;
        }

        $violations = $violationsOf->execute(
            config('app.debug') === true,
            \is_string(config('mail.default')) ? config('mail.default') : '',
            $this->connections(),
            \is_string(config('staging.database_suffix')) ? config('staging.database_suffix') : '_staging',
            $this->strings(config('staging.production_databases')),
            $this->strings(config('staging.production_hosts')),
            $this->strings(config('staging.allowed_mailers')),
            [
                'secure' => config('session.secure') === true,
                'encrypt' => config('session.encrypt') === true,
                'http_only' => config('session.http_only') === true,
                'same_site' => \is_string(config('session.same_site')) ? config('session.same_site') : null,
            ],
        );

        foreach ($violations as $violation) {
            $this->error($violation);
        }

        if ($violations !== []) {
            return self::FAILURE;
        }

        $this->info('Staging isolato dalla produzione.');

        return self::SUCCESS;
    }

    /**
     * @return array<string, array{driver?: string|null, database?: string|null, host?: string|null}>
     */
    private function connections(): array
    {
        $configured = config('database.connections');
        if (! \is_array($configured)) {
            return [];
        }

        $narrowed = [];
        foreach ($configured as $name => $connection) {
            if (! \is_string($name) || ! \is_array($connection)) {
                continue;
            }

            $narrowed[$name] = [
                'driver' => \is_string($connection['driver'] ?? null) ? $connection['driver'] : null,
                'database' => \is_string($connection['database'] ?? null) ? $connection['database'] : null,
                'host' => \is_string($connection['host'] ?? null) ? $connection['host'] : null,
            ];
        }

        return $narrowed;
    }

    /**
     * @return list<string>
     */
    private function strings(mixed $value): array
    {
        if (! \is_array($value)) {
            return [];
        }

        return array_values(array_filter($value, \is_string(...)));
    }
}
