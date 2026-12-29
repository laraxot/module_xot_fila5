<?php

declare(strict_types=1);

use Modules\Xot\Logging\ErrorTrackingPolicy;
use Modules\Xot\Tests\TestCase;

use function Safe\json_encode;

uses(TestCase::class);

/*
 * Error tracking fail-closed: il collettore esterno resta spento senza
 * attivazione esplicita, DSN https valido da ambiente e host in allowlist.
 * DSN sintetico su dominio .invalid: nessun segreto, nessuna rete.
 */

const QUAERIS_SYNTHETIC_DSN = 'https://chiave-sintetica@errors.example.invalid/1';

test('spento di default: niente attivazione, niente DSN', function (): void {
    expect((new ErrorTrackingPolicy(false, null, []))->enabled())->toBeFalse()
        ->and((new ErrorTrackingPolicy(false, QUAERIS_SYNTHETIC_DSN, ['errors.example.invalid']))->enabled())->toBeFalse()
        ->and((new ErrorTrackingPolicy(true, null, ['errors.example.invalid']))->enabled())->toBeFalse()
        ->and((new ErrorTrackingPolicy(true, '', ['errors.example.invalid']))->enabled())->toBeFalse();
});

test('DSN presente ma host non in allowlist: resta spento', function (): void {
    expect((new ErrorTrackingPolicy(true, QUAERIS_SYNTHETIC_DSN, []))->enabled())->toBeFalse()
        ->and((new ErrorTrackingPolicy(true, QUAERIS_SYNTHETIC_DSN, ['altro.example.invalid']))->enabled())->toBeFalse();
});

test('DSN http, con password o malformato: resta spento', function (): void {
    expect((new ErrorTrackingPolicy(true, 'http://chiave-sintetica@errors.example.invalid/1', ['errors.example.invalid']))->enabled())->toBeFalse()
        ->and((new ErrorTrackingPolicy(true, 'https://chiave:segreto@errors.example.invalid/1', ['errors.example.invalid']))->enabled())->toBeFalse()
        ->and((new ErrorTrackingPolicy(true, 'non-un-dsn', ['errors.example.invalid']))->enabled())->toBeFalse()
        ->and((new ErrorTrackingPolicy(true, 'https://errors.example.invalid/1', ['errors.example.invalid']))->enabled())->toBeFalse()
        ->and((new ErrorTrackingPolicy(true, 'https://chiave-sintetica@errors.example.invalid/progetto', ['errors.example.invalid']))->enabled())->toBeFalse();
});

test('attivazione esplicita, DSN https e host ammesso: acceso, espone solo host', function (): void {
    $policy = new ErrorTrackingPolicy(true, QUAERIS_SYNTHETIC_DSN, [' ERRORS.example.invalid '], 30);

    expect($policy->enabled())->toBeTrue()
        ->and($policy->dsnHost())->toBe('errors.example.invalid')
        ->and($policy->retentionDays())->toBe(30);
});

test('retention non positiva e config con tipi inattesi: resta spento', function (): void {
    expect((new ErrorTrackingPolicy(true, QUAERIS_SYNTHETIC_DSN, ['errors.example.invalid'], 0))->enabled())->toBeFalse()
        ->and(ErrorTrackingPolicy::fromConfig([])->enabled())->toBeFalse()
        ->and(ErrorTrackingPolicy::fromConfig([
            'enabled' => 'true',
            'dsn' => QUAERIS_SYNTHETIC_DSN,
            'allowed_hosts' => ['errors.example.invalid'],
            'retention_days' => 30,
        ])->enabled())->toBeFalse();
});

test('scrub rimuove user/request/cookie/header/body/query e maschera segreti a ogni profondita', function (): void {
    $policy = new ErrorTrackingPolicy(false, null, []);

    $clean = $policy->scrub([
        'exception' => ['type' => 'RuntimeException', 'value' => 'fallito per mario.rossi@example.invalid'],
        'user' => ['id' => 42, 'email' => 'mario.rossi@example.invalid'],
        'request' => [
            'cookies' => ['laravel_session' => 'segreto'],
            'headers' => ['Authorization' => 'Bearer segreto'],
            'data' => ['password' => 'segreto'],
            'query_string' => 'token=segreto',
        ],
        'extra' => [
            'api_token' => 'valore-sintetico',
            'password_confirmation' => 'valore-sintetico',
            'nota' => 'CF RSSMRA80A01H501U tel 3331234567 Bearer abc.def.ghi',
            'dsn' => QUAERIS_SYNTHETIC_DSN,
            'annidato' => ['client_secret' => 'valore-sintetico', 'ok' => 'visibile'],
        ],
        'level' => 'error',
    ]);

    $encoded = json_encode($clean);

    expect($clean)->not->toHaveKeys(['user', 'request'])
        ->and($encoded)->not->toContain('mario.rossi')
        ->and($encoded)->not->toContain('segreto')
        ->and($encoded)->not->toContain('RSSMRA80A01H501U')
        ->and($encoded)->not->toContain('3331234567')
        ->and($encoded)->not->toContain('chiave-sintetica')
        ->and(data_get($clean, 'extra.api_token'))->toBe('[redatto]')
        ->and(data_get($clean, 'extra.annidato.ok'))->toBe('visibile')
        ->and($clean['level'])->toBe('error');
});

test('scrubUrl toglie query e frammento', function (): void {
    $policy = new ErrorTrackingPolicy(false, null, []);

    expect($policy->scrubUrl('https://quaeris.example.invalid/it/tenants/4?token=segreto&email=mario.rossi@example.invalid#frag'))
        ->toBe('https://quaeris.example.invalid/it/tenants/4')
        ->and($policy->scrubUrl('non-un-url'))->toBe('[redatto]');
});
