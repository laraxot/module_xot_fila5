<?php

declare(strict_types=1);

use Modules\Xot\Logging\RedactSensitiveContextProcessor;
use Modules\Xot\Tests\TestCase;
use Monolog\Level;
use Monolog\LogRecord;
use Safe\DateTimeImmutable;

uses(TestCase::class);

/*
 * Error tracking privacy-safe (story 6217): segreti e dati personali non
 * devono raggiungere log ne' collettori esterni.
 */

test('redige chiavi sensibili a ogni profondita e lascia gli id tecnici', function (): void {
    $processor = new RedactSensitiveContextProcessor;
    $record = new LogRecord(
        datetime: new DateTimeImmutable,
        channel: 'test',
        level: Level::Error,
        message: 'fallito per mario.rossi@example.it con Bearer abc.def.ghi',
        context: [
            'user_id' => '42',
            'password' => 'segreta',
            'nested' => ['api_key' => 'xyz', 'note' => 'contattare mario.rossi@example.it'],
        ],
    );

    $out = $processor($record);
    if (! $out instanceof LogRecord || ! is_array($out->context['nested'] ?? null)) {
        throw new RuntimeException('processor: LogRecord atteso');
    }

    expect($out->context['user_id'])->toBe('42')
        ->and($out->context['password'])->toBe('[redatto]')
        ->and($out->context['nested']['api_key'])->toBe('[redatto]')
        ->and($out->context['nested']['note'])->not->toContain('@example.it')
        ->and($out->message)->not->toContain('@example.it')
        ->and($out->message)->not->toContain('abc.def.ghi');
});

test('redige chiavi Google e codice fiscale nelle stringhe', function (): void {
    $processor = new RedactSensitiveContextProcessor;
    $record = new LogRecord(
        datetime: new DateTimeImmutable,
        channel: 'test',
        level: Level::Warning,
        message: 'chiave '.'AIza'.str_repeat('a', 35).' per RSSMRA80A01H501U',
        context: [],
    );

    $out = $processor($record);
    if (! $out instanceof LogRecord) {
        throw new RuntimeException('processor: LogRecord atteso');
    }

    expect($out->message)->not->toContain('AIza'.'SyA')
        ->and($out->message)->not->toContain('RSSMRA80A01H501U');
});

test('redige cookie, sessioni e DSN dentro le stringhe e nelle chiavi di contesto', function (): void {
    $processor = new RedactSensitiveContextProcessor;
    $record = new LogRecord(
        datetime: new DateTimeImmutable,
        channel: 'test',
        level: Level::Error,
        message: 'errore con laravel_session=valore-sintetico; XSRF-TOKEN=altro-sintetico '
            .'url https://esempio.invalid/pagina?token=segreto-sintetico '
            .'dsn https://0123456789abcdef0123456789abcdef@esempio.invalid/1',
        context: [
            'session_id' => 'valore-sintetico',
            'cookie' => 'valore-sintetico',
            'dsn' => 'valore-sintetico',
            'route' => 'tenants.users',
        ],
    );

    $out = $processor($record);
    if (! $out instanceof LogRecord) {
        throw new RuntimeException('processor: LogRecord atteso');
    }

    expect($out->message)->not->toContain('valore-sintetico')
        ->and($out->message)->not->toContain('altro-sintetico')
        ->and($out->message)->not->toContain('segreto-sintetico')
        ->and($out->message)->not->toContain('0123456789abcdef')
        ->and($out->context['session_id'])->toBe('[redatto]')
        ->and($out->context['cookie'])->toBe('[redatto]')
        ->and($out->context['dsn'])->toBe('[redatto]')
        ->and($out->context['route'])->toBe('tenants.users');
});
