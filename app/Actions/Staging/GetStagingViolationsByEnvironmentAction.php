<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Staging;

use Spatie\QueueableAction\QueueableAction;

/**
 * Le ragioni per cui un'installazione con APP_ENV=staging non e' isolata dalla produzione (REQ-37/38,
 * module_quaeris_fila5#75). Vuota = isolata. Pura: riceve la configurazione, non legge database ne' rete.
 *
 * Fail-closed: l'elenco dei database di produzione vuoto e' una violazione, non un via libera.
 * Stesso criterio per i cookie di sessione (REQ-33, module_quaeris_fila5#76): staging gira su
 * HTTPS come produzione, quindi `SESSION_SECURE_COOKIE` assente o spento, sessione non cifrata,
 * cookie leggibile da JavaScript o `SameSite=none` sono violazioni, non default accettabili.
 */
final class GetStagingViolationsByEnvironmentAction
{
    use QueueableAction;

    /**
     * @param  array<string, array{driver?: string|null, database?: string|null, host?: string|null}>  $connections
     * @param  list<string>  $productionDatabases
     * @param  list<string>  $productionHosts
     * @param  list<string>  $allowedMailers
     * @param  array{secure?: bool|null, encrypt?: bool|null, http_only?: bool|null, same_site?: string|null}|null  $session
     * @return list<string>
     */
    public function execute(
        bool $debug,
        string $defaultMailer,
        array $connections,
        string $databaseSuffix,
        array $productionDatabases,
        array $productionHosts,
        array $allowedMailers,
        ?array $session = null,
    ): array {
        $violations = [];

        if ($debug) {
            $violations[] = 'APP_DEBUG e\' acceso: in staging deve essere false.';
        }

        if ($productionDatabases === []) {
            $violations[] = 'STAGING_PRODUCTION_DATABASES e\' vuoto: senza l\'elenco dei database di produzione non si puo\' escludere che staging li usi.';
        }

        if (($session['secure'] ?? null) !== true) {
            $violations[] = 'SESSION_SECURE_COOKIE non e\' true: in staging (HTTPS) il cookie di sessione deve viaggiare solo su TLS.';
        }

        // Con la sessione del tutto assente (null) basta la violazione sopra: le altre
        // chiavi non sono state dichiarate e segnalarle tutte sarebbe rumore.
        if ($session !== null) {
            if (($session['encrypt'] ?? null) !== true) {
                $violations[] = 'SESSION_ENCRYPT non e\' true: il payload di sessione in staging va cifrato come in produzione.';
            }

            if (($session['http_only'] ?? null) !== true) {
                $violations[] = 'SESSION_HTTP_ONLY non e\' true: il cookie di sessione non deve essere leggibile da JavaScript.';
            }

            $sameSite = strtolower(trim($session['same_site'] ?? ''));
            if (! \in_array($sameSite, ['lax', 'strict'], true)) {
                $violations[] = 'SESSION_SAME_SITE deve essere lax o strict in staging, non «'.($session['same_site'] ?? '').'».';
            }
        }

        if (! \in_array($defaultMailer, $allowedMailers, true)) {
            $violations[] = \sprintf('Il mailer «%s» consegna a destinatari veri: in staging solo %s.', $defaultMailer, implode(', ', $allowedMailers));
        }

        $production = array_map('strtolower', $productionDatabases);
        $productionHostsLower = array_map('strtolower', $productionHosts);

        foreach ($connections as $name => $connection) {
            $database = $connection['database'] ?? null;
            $driver = $connection['driver'] ?? null;
            if ($driver === 'sqlite' || $database === null || $database === '' || $database === ':memory:') {
                continue;
            }

            if (! str_ends_with(strtolower($database), strtolower($databaseSuffix))) {
                $violations[] = \sprintf('La connessione «%s» usa il database «%s», che non finisce per «%s».', $name, $database, $databaseSuffix);
            }

            if (\in_array(strtolower($database), $production, true)) {
                $violations[] = \sprintf('La connessione «%s» usa il database di produzione «%s».', $name, $database);
            }

            $host = strtolower(trim($connection['host'] ?? ''));
            if ($host !== '' && \in_array($host, $productionHostsLower, true)) {
                $violations[] = \sprintf('La connessione «%s» punta all\'host di produzione «%s».', $name, $host);
            }
        }

        return $violations;
    }
}
