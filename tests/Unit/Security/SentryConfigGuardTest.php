<?php

declare(strict_types=1);

use Modules\Xot\Logging\SentryBeforeSend;
use Modules\Xot\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\json_decode;

uses(TestCase::class);

/*
 * Guardia config Sentry hardened: la config pubblicata di default
 * dall'SDK (breadcrumbs/tracing attivi, enable_metrics=true,
 * data_collection=null, nessun before_send) non deve mai rientrare.
 * In ambiente test il gate e' spento: dsn deve essere null.
 */

test('config sentry minimizzata e fail-closed senza gate completo', function (): void {
    $sentry = config()->array('sentry');

    expect($sentry['send_default_pii'])->toBeFalse()
        ->and($sentry['max_request_body_size'])->toBe('never')
        ->and($sentry['context_lines'])->toBe(0)
        ->and($sentry['server_name'])->toBeNull()
        ->and($sentry['max_breadcrumbs'])->toBe(0)
        ->and($sentry['enable_logs'])->toBeFalse()
        ->and($sentry['enable_metrics'])->toBeFalse()
        ->and($sentry['spotlight'])->toBeFalse()
        ->and($sentry['before_send'])->toBe([SentryBeforeSend::class, 'beforeSend'])
        ->and($sentry['before_send_transaction'])->toBe([SentryBeforeSend::class, 'beforeSendTransaction'])
        ->and($sentry['before_breadcrumb'])->toBe([SentryBeforeSend::class, 'beforeBreadcrumb'])
        ->and($sentry['before_send_log'])->toBe([SentryBeforeSend::class, 'beforeSendLog']);

    // Senza ERROR_TRACKING_ENABLED + DSN + allowlist in ambiente test,
    // nessun DSN viene esposto all'SDK.
    if (config('error_tracking.enabled') !== true) {
        expect($sentry['dsn'])->toBeNull();
    }
});

test('data_collection ogni categoria spenta esplicitamente', function (): void {
    // Un array parziale riaccende i default SDK piu' permissivi:
    // ogni chiave deve essere presente e spenta.
    expect(config('sentry.data_collection'))->toBe([
        'user_info' => false,
        'cookies' => ['mode' => 'off'],
        'http_headers' => [
            'request' => ['mode' => 'off'],
            'response' => ['mode' => 'off'],
        ],
        'http_bodies' => [],
        'url_query_params' => ['mode' => 'off'],
        'gen_ai' => ['inputs' => false, 'outputs' => false],
        'database_query_data' => false,
        'queues' => false,
        'stack_frame_variables' => false,
        'frame_context_lines' => 0,
    ]);
});

test('breadcrumbs, tracing e cron monitor tutti spenti', function (): void {
    foreach (config()->array('sentry.breadcrumbs') as $enabled) {
        expect($enabled)->toBeFalse();
    }

    foreach (config()->array('sentry.tracing') as $key => $enabled) {
        if (is_bool($enabled)) {
            expect($enabled)->toBeFalse('tracing.'.$key.' deve restare spento');
        }
    }

    expect(config('sentry.crons.monitor_scheduled_tasks'))->toBeFalse()
        ->and(config('sentry.traces_sample_rate'))->toBeLessThanOrEqual(0.05)
        ->and(config('sentry.profiles_sample_rate'))->toBeLessThanOrEqual(0.05)
        ->and(config('sentry.sample_rate'))->toBeLessThanOrEqual(1.0);
});

test('bootstrap registra Integration::handles e composer richiede SDK stabile', function (): void {
    $bootstrap = file_get_contents(base_path('bootstrap/app.php'));
    $composer = json_decode(file_get_contents(base_path('composer.json')), true);

    expect($bootstrap)->toContain('Integration::handles($exceptions)')
        ->and(data_get($composer, 'require.sentry/sentry-laravel'))->toBe('^4.32');
});
