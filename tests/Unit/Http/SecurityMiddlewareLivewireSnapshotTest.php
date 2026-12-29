<?php

declare(strict_types=1);

use Illuminate\Auth\GenericUser;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Mechanisms\HandleRequests\HandleRequests;
use Modules\Xot\Http\Middleware\SecurityMiddleware;
use Modules\Xot\Tests\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Webmozart\Assert\Assert;

/*
 * Regressione P1 audit 2026-12-29: validateInputs segnalava ogni snapshot
 * Livewire firmato (components.*.snapshot, JSON con piu' di 10 caratteri
 * speciali per costruzione) e abortiva con 400 oltre i 10.000 caratteri,
 * chiudendo form e tabelle grandi. L'esenzione vale solo per quella chiave,
 * solo su POST livewire/update, solo con forma snapshot (data/memo/checksum)
 * e con un tetto dedicato di 1 MiB; tutto il resto resta sotto le regole
 * ordinarie. L'autenticita' del checksum la verifica Livewire, non qui.
 */

uses(TestCase::class);

beforeEach(function (): void {
    RateLimiter::clear('security:rate_limit:default:203.0.113.77');
});

function livewireSnapshotPayload(string $dataValue): string
{
    return json_encode([
        'data' => ['field' => $dataValue],
        'memo' => ['id' => 'test-component', 'name' => 'test'],
        'checksum' => str_repeat('a', 64),
    ], JSON_THROW_ON_ERROR);
}

function livewireSnapshotLongValue(): string
{
    // Oltre 10.000 caratteri e pieno dei caratteri contati come sospetti.
    return str_repeat('<>"\'&;(){}[]', 2000);
}

/**
 * @param  array<string, mixed>  $payload
 */
function securityMiddlewareLivewirePost(string $path, array $payload): Response
{
    session()->put('_token', 'test-csrf-token-livewire-snapshot');
    $request = Request::create('https://localhost/'.$path, 'POST', [
        '_token' => 'test-csrf-token-livewire-snapshot',
        ...$payload,
    ], [], [], [
        'REMOTE_ADDR' => '203.0.113.77',
        'HTTP_REFERER' => 'https://localhost/'.$path,
    ]);

    $response = (new SecurityMiddleware)->handle(
        $request,
        static fn (): Response => new Response('ok'),
    );

    if (! $response instanceof Response) {
        throw new UnexpectedValueException('SecurityMiddleware must return a Response');
    }

    return $response;
}

test('snapshot Livewire firmato oltre 10000 caratteri passa senza warning', function (): void {
    $logger = Mockery::mock(LoggerInterface::class);
    $logger->shouldNotReceive('warning');
    Log::swap($logger);

    $response = securityMiddlewareLivewirePost('livewire/update', [
        'components' => [[
            'snapshot' => livewireSnapshotPayload(livewireSnapshotLongValue()),
            'updates' => ['field' => 'valore'],
            'calls' => [],
        ]],
    ]);

    expect($response->getStatusCode())->toBe(200);
});

test('il percorso vero di Livewire, con il prefisso legato ad APP_KEY, riceve la stessa esenzione', function (): void {
    // Dalla rotta registrata, non da una stringa: se Livewire cambia percorso questo test lo dice.
    $uri = app(HandleRequests::class)->getUpdateUri();
    Assert::string($uri);
    $path = ltrim($uri, '/');

    $response = securityMiddlewareLivewirePost($path, [
        'components' => [['snapshot' => livewireSnapshotPayload(livewireSnapshotLongValue())]],
    ]);

    expect($response->getStatusCode())->toBe(200);
});

test('snapshot Livewire con prefisso locale passa senza warning', function (): void {
    $logger = Mockery::mock(LoggerInterface::class);
    $logger->shouldNotReceive('warning');
    Log::swap($logger);

    $response = securityMiddlewareLivewirePost('it/livewire/update', [
        'components' => [['snapshot' => livewireSnapshotPayload(livewireSnapshotLongValue())]],
    ]);

    expect($response->getStatusCode())->toBe(200);
});

test('la stessa chiave snapshot fuori da livewire/update resta input ordinario e aborta oltre 10000', function (): void {
    expect(fn (): Response => securityMiddlewareLivewirePost('qualunque/altra-rotta', [
        'components' => [['snapshot' => livewireSnapshotPayload(livewireSnapshotLongValue())]],
    ]))->toThrow(HttpException::class);
});

test('snapshot senza forma firmata su livewire/update ricade nel controllo ordinario', function (): void {
    // JSON senza checksum: un blob arbitrario con quel nome non si esenta.
    $blob = json_encode(['data' => ['field' => livewireSnapshotLongValue()]], JSON_THROW_ON_ERROR);

    expect(fn (): Response => securityMiddlewareLivewirePost('livewire/update', [
        'components' => [['snapshot' => $blob]],
    ]))->toThrow(HttpException::class);
});

/**
 * @return array<string, mixed>
 */
function livewireNestedUpdate(int $levels): array
{
    $node = ['text' => 'voce'];
    for ($i = 0; $i < $levels; $i++) {
        $node = ['content' => [$node]];
    }

    return ['components' => [['snapshot' => livewireSnapshotPayload('ok'), 'updates' => ['data.body' => $node]]]];
}

test('chi ha fatto l\'accesso salva testi lunghi ed elenchi annidati', function (): void {
    $this->actingAs(new GenericUser(['id' => 1]));

    expect(securityMiddlewareLivewirePost('livewire/update', livewireNestedUpdate(12))->getStatusCode())->toBe(200)
        ->and(securityMiddlewareLivewirePost('livewire/update', [
            'components' => [['updates' => ['data.body' => str_repeat('x', 50000)]]],
        ])->getStatusCode())->toBe(200)
        ->and(fn (): Response => securityMiddlewareLivewirePost('livewire/update', livewireNestedUpdate(40)))
        ->toThrow(HttpException::class);
});

test('senza accesso un aggiornamento troppo annidato si chiude ancora con 400', function (): void {
    expect(fn (): Response => securityMiddlewareLivewirePost('livewire/update', livewireNestedUpdate(12)))
        ->toThrow(HttpException::class);
});

test('updates fratello dello snapshot resta sotto il tetto ordinario per chi non ha fatto l\'accesso', function (): void {
    expect(fn (): Response => securityMiddlewareLivewirePost('livewire/update', [
        'components' => [[
            'snapshot' => livewireSnapshotPayload('ok'),
            'updates' => ['field' => str_repeat('x', 10001)],
        ]],
    ]))->toThrow(HttpException::class);
});

test('snapshot come array annidato non aggira il tetto ordinario', function (): void {
    expect(fn (): Response => securityMiddlewareLivewirePost('livewire/update', [
        'components' => [['snapshot' => ['field' => livewireSnapshotLongValue()]]],
    ]))->toThrow(HttpException::class);
});

test('snapshot firmato oltre il tetto dedicato di 1 MiB aborta comunque', function (): void {
    expect(fn (): Response => securityMiddlewareLivewirePost('livewire/update', [
        'components' => [['snapshot' => livewireSnapshotPayload(str_repeat('x', 1100000))]],
    ]))->toThrow(HttpException::class);
});

test('campo ordinario con molti caratteri sospetti continua a essere segnalato', function (): void {
    $logger = Mockery::mock(LoggerInterface::class);
    $logger->shouldReceive('warning')
        ->once()
        ->with('Suspicious input characters', Mockery::on(
            static fn (mixed $context): bool => is_array($context) && ($context['key'] ?? null) === 'note',
        ));
    Log::swap($logger);

    $response = securityMiddlewareLivewirePost('livewire/update', [
        'components' => [['snapshot' => livewireSnapshotPayload('ok')]],
        'note' => str_repeat('<<<>>>;;;', 5),
    ]);

    expect($response->getStatusCode())->toBe(200);
});
