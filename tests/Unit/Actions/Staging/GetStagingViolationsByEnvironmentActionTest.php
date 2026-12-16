<?php

declare(strict_types=1);

use Modules\Xot\Actions\Staging\GetStagingViolationsByEnvironmentAction;

/*
 * module_quaeris_fila5#75 (REQ-37/38): lo staging non deve poter puntare a produzione, avere debug o spedire mail vere.
 * L'Action e' pura (riceve la configurazione): niente applicazione, niente database.
 */

/**
 * @param  array<string, array{driver?: string|null, database?: string|null, host?: string|null}>  $connections
 * @param  list<string>  $productionDatabases
 * @param  list<string>  $productionHosts
 * @param  array{secure?: bool|null, encrypt?: bool|null, http_only?: bool|null, same_site?: string|null}|null  $session
 * @return list<string>
 */
function stagingViolations(
    array $connections,
    array $productionDatabases = ['quaeris_data', 'quaeris_user'],
    array $productionHosts = [],
    bool $debug = false,
    string $mailer = 'log',
    ?array $session = ['secure' => true, 'encrypt' => true, 'http_only' => true, 'same_site' => 'lax'],
): array {
    return (new GetStagingViolationsByEnvironmentAction)->execute($debug, $mailer, $connections, '_staging', $productionDatabases, $productionHosts, ['log', 'array'], $session);
}

test('uno staging con database *_staging, niente debug e mail su log e isolato', function (): void {
    expect(stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'],
        'user' => ['driver' => 'mysql', 'database' => 'quaeris_user_staging', 'host' => 'db-staging'],
    ]))->toBe([]);
});

test('un database che non finisce per il suffisso e una violazione', function (): void {
    $violations = stagingViolations(['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data', 'host' => 'db']]);

    expect($violations)->toHaveCount(2)
        ->and($violations[0])->toContain('non finisce per')
        ->and($violations[1])->toContain('database di produzione');
});

test('un database di produzione col suffisso giusto resta una violazione, senza distinguere le maiuscole', function (): void {
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'Quaeris_Data_Staging']],
        productionDatabases: ['quaeris_data_staging'],
    );

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('produzione');
});

test('con l\'elenco dei database di produzione vuoto non si da il via libera', function (): void {
    $violations = stagingViolations(['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging']], productionDatabases: []);

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('STAGING_PRODUCTION_DATABASES');
});

test('un host di produzione e una violazione anche se il nome del database e giusto', function (): void {
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'DB-PROD.example']],
        productionHosts: ['db-prod.example'],
    );

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('host di produzione');
});

test('debug acceso e un mailer che consegna sono violazioni', function (): void {
    $violations = stagingViolations([], debug: true, mailer: 'smtp');

    expect($violations)->toHaveCount(2)
        ->and($violations[0])->toContain('APP_DEBUG')
        ->and($violations[1])->toContain('smtp');
});

test('sqlite, memoria e connessioni senza database non contano', function (): void {
    expect(stagingViolations([
        'sqlite' => ['driver' => 'sqlite', 'database' => '/x/db.sqlite'],
        'memory' => ['driver' => 'mysql', 'database' => ':memory:'],
        'nodb' => ['driver' => 'mysql', 'database' => null],
    ]))->toBe([]);
});

test('cookie di sessione non sicuri in staging sono violazioni (#76)', function (): void {
    $connections = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];

    // Assente (null) non e un via libera: SESSION_SECURE_COOKIE non dichiarato = violazione.
    expect(stagingViolations($connections, session: null))->toHaveCount(1)
        ->and(stagingViolations($connections, session: null)[0])->toContain('SESSION_SECURE_COOKIE');

    $violations = stagingViolations($connections, session: ['secure' => false, 'encrypt' => false, 'http_only' => false, 'same_site' => 'none']);
    expect($violations)->toHaveCount(4)
        ->and(implode(' ', $violations))->toContain('SESSION_SECURE_COOKIE')
        ->toContain('SESSION_ENCRYPT')
        ->toContain('SESSION_HTTP_ONLY')
        ->toContain('SESSION_SAME_SITE');

    // SameSite=strict e piu restrittivo di lax: ammesso.
    expect(stagingViolations($connections, session: ['secure' => true, 'encrypt' => true, 'http_only' => true, 'same_site' => 'strict']))->toBe([]);
});
