<?php

declare(strict_types=1);

use Modules\Xot\Logging\SentryBeforeSend;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Sentry\Breadcrumb;
use Sentry\Event;
use Sentry\ExceptionDataBag;
use Sentry\Frame;
use Sentry\Logs\Log;
use Sentry\Logs\LogLevel;
use Sentry\SentrySdk;
use Sentry\Stacktrace;
use Sentry\Tracing\SpanContext;
use Sentry\Tracing\TransactionContext;
use Sentry\UserDataBag;

use function Safe\json_encode;

uses(TestCase::class);

/*
 * Adattatore before_send Sentry: con policy spenta scarta tutto; con
 * policy attiva (DSN sintetico .invalid, nessuna rete) rimuove
 * user/request/cookie/header/body/query/breadcrumb/attachment/variabili
 * di stack e maschera segreti e PII in messaggio, eccezione ed extra.
 */

beforeEach(function (): void {
    config()->set('error_tracking', [
        'enabled' => true,
        'dsn' => 'https://chiave-sintetica@errors.example.invalid/1',
        'allowed_hosts' => ['errors.example.invalid'],
        'retention_days' => 30,
    ]);
    config()->set('sentry.traces_sample_rate', 0.0);
});

function quaerisSentryEventConDatiSensibili(): Event
{
    $event = Event::createEvent();
    $event->setUser(new UserDataBag('42', 'mario.rossi@example.invalid', '203.0.113.10', 'mario.rossi'));
    $event->setServerName('server-interno');
    $event->setRequest([
        'method' => 'POST',
        'url' => 'https://quaeris.example.invalid/it/login?token=segreto',
        'query_string' => 'token=segreto',
        'cookies' => ['laravel_session' => 'segreto'],
        'headers' => ['Authorization' => 'Bearer segreto', 'Cookie' => 'laravel_session=segreto'],
        'data' => ['password' => 'segreto', 'email' => 'mario.rossi@example.invalid'],
    ]);
    $event->setMessage('Errore per mario.rossi@example.invalid Bearer abc.def.ghi');
    $event->setTransaction('POST /it/login?token=segreto');
    $event->setExtra(['api_token' => 'segreto', 'nota' => 'CF RSSMRA80A01H501U']);
    $event->setTags(['tenant' => '4', 'authorization' => 'Bearer segreto']);
    $event->setContext('custom', ['password' => 'segreto', 'ok' => 'visibile']);
    $event->setBreadcrumb([
        new Breadcrumb(Breadcrumb::LEVEL_INFO, Breadcrumb::TYPE_HTTP, 'http', 'POST https://example.invalid/?token=segreto'),
    ]);

    $frame = new Frame('login', 'app/Login.php', 10, null, '/home/ploi/quaeris.3viso.net/laravel/app/Login.php', ['password' => 'segreto']);
    $frame->setPreContext(['$password = "segreto";']);
    $frame->setContextLine('$password = "segreto";');
    $frame->setPostContext(['$password = "segreto";']);
    $event->setExceptions([
        new ExceptionDataBag(new RuntimeException('fallito'), new Stacktrace([$frame])),
    ]);
    $event->getExceptions()[0]->setValue('fallito per mario.rossi@example.invalid');

    return $event;
}

test('policy spenta: before_send e transaction scartano tutto', function (): void {
    config()->set('error_tracking.enabled', false);

    expect(SentryBeforeSend::beforeSend(quaerisSentryEventConDatiSensibili()))->toBeNull()
        ->and(SentryBeforeSend::beforeSendTransaction(quaerisSentryEventConDatiSensibili()))->toBeNull();
});

test('before_send rimuove dati personali e maschera segreti', function (): void {
    $event = SentryBeforeSend::beforeSend(quaerisSentryEventConDatiSensibili());

    Assert::assertInstanceOf(Event::class, $event);
    $encoded = json_encode([
        'request' => $event->getRequest(),
        'extra' => $event->getExtra(),
        'tags' => $event->getTags(),
        'contexts' => $event->getContexts(),
        'message' => $event->getMessage(),
        'transaction' => $event->getTransaction(),
        'exception' => $event->getExceptions()[0]->getValue(),
    ]);

    expect($event->getUser())->toBeNull()
        ->and($event->getServerName())->toBeNull()
        ->and($event->getBreadcrumbs())->toBe([])
        ->and($event->getAttachments())->toBe([])
        ->and($event->getSpans())->toBe([])
        ->and($event->getRequest())->toBe([
            'method' => 'POST',
            'url' => 'https://quaeris.example.invalid/it/login',
        ])
        ->and($encoded)->not->toContain('segreto')
        ->and($encoded)->not->toContain('mario.rossi')
        ->and($encoded)->not->toContain('RSSMRA80A01H501U')
        ->and($encoded)->not->toContain('203.0.113.10');

    $frame = $event->getExceptions()[0]->getStacktrace()?->getFrames()[0] ?? null;
    Assert::assertInstanceOf(Frame::class, $frame);
    expect($frame->getVars())->toBe([])
        ->and($frame->getPreContext())->toBe([])
        ->and($frame->getContextLine())->toBeNull()
        ->and($frame->getPostContext())->toBe([]);
});

test('transaction scartata con traces_sample_rate 0, ripulita se riacceso entro tetto', function (): void {
    expect(SentryBeforeSend::beforeSendTransaction(quaerisSentryEventConDatiSensibili()))->toBeNull();

    config()->set('sentry.traces_sample_rate', 0.05);
    $event = quaerisSentryEventConDatiSensibili();
    $transaction = SentrySdk::getCurrentHub()->startTransaction(new TransactionContext);
    $span = $transaction->startChild(new SpanContext);
    $span->setDescription('SELECT * FROM users WHERE email = mario.rossi@example.invalid');
    $span->setData(['db.statement' => 'SELECT 1', 'password' => 'segreto']);
    $span->setTags(['authorization' => 'Bearer segreto']);
    $event->setSpans([$span]);

    $clean = SentryBeforeSend::beforeSendTransaction($event);

    Assert::assertInstanceOf(Event::class, $clean);
    expect($clean->getUser())->toBeNull()
        ->and($clean->getSpans()[0]->getDescription())->not->toContain('mario.rossi')
        ->and($clean->getSpans()[0]->getData()['password'])->toBe('[redatto]')
        ->and($clean->getSpans()[0]->getTags()['authorization'])->toBe('[redatto]');
});

test('breadcrumb, log e check-in sempre scartati', function (): void {
    $breadcrumb = new Breadcrumb(Breadcrumb::LEVEL_INFO, Breadcrumb::TYPE_DEFAULT, 'log', 'messaggio');

    $scartati = [
        'sentry.before_breadcrumb' => $breadcrumb,
        'sentry.before_send_log' => new Log(microtime(true), 'trace-sintetico', LogLevel::error(), 'messaggio'),
        'sentry.before_send_check_in' => Event::createEvent(),
    ];

    // Si passa dalla configurazione, come fa Sentry: prova anche che il filtro sia collegato.
    foreach ($scartati as $chiave => $dato) {
        $filtro = config($chiave);
        Assert::assertIsCallable($filtro, $chiave);
        Assert::assertNull($filtro($dato), $chiave);
    }
});
