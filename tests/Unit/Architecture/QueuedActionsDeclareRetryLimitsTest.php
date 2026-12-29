<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Architecture;

use Illuminate\Contracts\Queue\Queue as QueueContract;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\Queue as BaseQueue;
use Illuminate\Support\Facades\Queue;
use Modules\Xot\Tests\TestCase;
use ReflectionClass;
use ReflectionProperty;
use Spatie\QueueableAction\ActionJob;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * Le azioni Spatie accodate dichiarano quante volte riprovare e per quanto girare, come le classi in coda (#1343).
 *
 * `->onQueue()->execute(...)`, `new ActionJob(...)` e `ActionJob::dispatch(...)` non accodano l'azione ma un
 * `Spatie\QueueableAction\ActionJob`, che in `resolveQueueableProperties()` copia dall'azione `tries`, `timeout`,
 * `connection`, `queue`... solo se sono proprieta' (`property_exists` sulla classe, valore letto da `app($azione)`).
 * Gli attributi `#[Tries]`/`#[Timeout]` sull'azione non arrivano al job: Laravel li cerca sulla classe del job, cioe'
 * su `ActionJob`. Senza le proprieta' valgono i parametri del worker, che il repository non contiene.
 * Valori e perche': docs/architettura/engineering/worker-coda.md.
 *
 * Le azioni si trovano leggendo il sorgente di `Modules/<Modulo>/app` (commenti esclusi): `app(X::class)->onQueue(`,
 * `(new X)->onQueue(`, `$this->onQueue(` dentro un'azione, `new ActionJob(app(X::class)|X::class, ...)`,
 * `ActionJob::dispatch(...)` con gli stessi argomenti. Un `->onQueue(` o un `ActionJob` scritto in un'altra forma fa
 * fallire la guardia come punto non riconosciuto: va aggiunto qui, non saltato.
 *
 * Il timeout deve stare sotto il `retry_after` della connessione su cui l'azione gira (quella che dichiara, quella
 * scelta con `->onConnection()` nel punto di accodamento, altrimenti `database`): sopra, un secondo worker riprende
 * il job mentre il primo gira. Unica eccezione verificata: l'azione accodata come oggetto con `WithoutOverlapping`
 * che non rilascia (`dontRelease()`) e scade dopo il timeout. Il secondo worker trova il blocco e cancella la
 * copia senza eseguirla.
 *
 * `new ActionJob(X::class, ...)` (per nome) non porta `backoff()`, `failed()` ne' `middleware()`: ActionJob li legge
 * solo da un oggetto. Un'azione accodata per nome che li dichiara fallisce la guardia.
 */

/**
 * Connessione delle azioni che non ne scelgono una: in produzione `QUEUE_CONNECTION=database` (`.env.example`,
 * worker-coda.md). Nei test la connessione di difetto e' `sync`, che non ha `retry_after`: non si puo' leggere da li'.
 */
function queuedActionDefaultConnection(): string
{
    return 'database';
}

/** Il sorgente senza commenti, con le righe al loro posto. */
function queuedActionStripComments(string $source): string
{
    $code = '';

    foreach (\PhpToken::tokenize($source) as $token) {
        $code .= $token->is([T_COMMENT, T_DOC_COMMENT])
            ? str_repeat("\n", substr_count($token->text, "\n"))
            : $token->text;
    }

    return $code;
}

/**
 * Il nome completo di una classe scritta nel sorgente, con gli `use` del file.
 *
 * @param  array<string, string>  $uses
 */
function queuedActionResolveName(string $name, string $namespace, array $uses, ?string $ownClass): ?string
{
    if (in_array(strtolower($name), ['self', 'static'], true)) {
        return $ownClass;
    }

    if (str_starts_with($name, '\\')) {
        return ltrim($name, '\\');
    }

    $parts = explode('\\', $name, 2);
    if (isset($uses[$parts[0]])) {
        return $uses[$parts[0]].(isset($parts[1]) ? '\\'.$parts[1] : '');
    }

    return ltrim($namespace.'\\'.$name, '\\');
}

/**
 * I punti di accodamento di azioni in un file sorgente.
 *
 * `by_name`: il job e' costruito col nome della classe, non con l'oggetto. `connection`: quella scelta nel punto
 * di accodamento con `->onConnection('...')`, se c'e'. `this`: forma `$this->onQueue(`, vale solo dentro un'azione.
 *
 * @return array{sites: list<array{class: string|null, line: int, by_name: bool, connection: string|null, this: bool}>, unrecognized: list<int>}
 */
function queuedActionSitesInSource(string $source): array
{
    $code = queuedActionStripComments($source);
    $namespace = preg_match('/^namespace\s+([^;\s]+)\s*;/m', $code, $namespaceMatch) === 1 ? ($namespaceMatch[1] ?? '') : '';
    $ownClass = preg_match('/^(?:(?:final|abstract|readonly)\s+)*class\s+(\w+)/m', $code, $classMatch) === 1
        ? ltrim($namespace.'\\'.($classMatch[1] ?? ''), '\\')
        : null;

    $uses = [];
    preg_match_all('/^use\s+([\w\\\\]+)(?:\s+as\s+(\w+))?\s*;/m', $code, $useMatches, PREG_SET_ORDER);
    foreach ($useMatches as $use) {
        $alias = isset($use[2]) && $use[2] !== '' ? $use[2] : substr((string) strrchr('\\'.$use[1], '\\'), 1);
        $uses[$alias] = $use[1];
    }

    $line = static fn (int $offset): int => substr_count(substr($code, 0, $offset), "\n") + 1;
    $connection = static function (int $offset) use ($code): ?string {
        $end = strpos($code, ';', $offset);
        $statement = substr($code, $offset, $end === false ? null : $end - $offset);

        return preg_match("/->\\s*onConnection\\(\\s*['\"]([^'\"]+)['\"]\\s*\\)/", $statement, $match) === 1 ? ($match[1] ?? null) : null;
    };
    $resolve = static fn (string $name): ?string => queuedActionResolveName($name, $namespace, $uses, $ownClass);

    $sites = [];
    $unrecognized = [];

    // `->onQueue(`: si guarda chi lo riceve.
    preg_match_all('/->\s*onQueue\s*\(/', $code, $onQueueMatches, PREG_OFFSET_CAPTURE);
    foreach ($onQueueMatches[0] as [, $offset]) {
        $before = substr($code, max(0, $offset - 400), min(400, $offset));
        if (preg_match('/app\(\s*([\\\\\w]+)::class\s*\)\s*$/', $before, $receiver) === 1
            || preg_match('/\(\s*new\s+([\\\\\w]+)\s*(?:\(\s*\))?\s*\)\s*$/', $before, $receiver) === 1) {
            $sites[] = ['class' => $resolve($receiver[1] ?? ''), 'line' => $line($offset), 'by_name' => false, 'connection' => $connection($offset), 'this' => false];
        } elseif (preg_match('/\$this\s*$/', $before) === 1) {
            $sites[] = ['class' => $ownClass, 'line' => $line($offset), 'by_name' => false, 'connection' => $connection($offset), 'this' => true];
        } else {
            $unrecognized[] = $line($offset);
        }
    }

    // `new ActionJob(` e `ActionJob::dispatch(`: si guarda il primo argomento.
    preg_match_all('/(?:new\s+|::\s*)?\\\\?(?:Spatie\\\\QueueableAction\\\\)?\bActionJob\b(\s*::\s*dispatch)?\s*\(/', $code, $jobMatches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);
    foreach ($jobMatches as $jobMatch) {
        [$text, $offset] = $jobMatch[0];
        if (! str_starts_with($text, 'new') && ($jobMatch[1][0] ?? '') === '') {
            continue; // `ActionJob` come tipo o in `instanceof`: non accoda niente.
        }

        $after = substr($code, $offset + strlen($text), 400);
        if (preg_match('/^\s*app\(\s*([\\\\\w]+)::class\s*\)/', $after, $argument) === 1) {
            $sites[] = ['class' => $resolve($argument[1] ?? ''), 'line' => $line($offset), 'by_name' => false, 'connection' => $connection($offset), 'this' => false];
        } elseif (preg_match('/^\s*([\\\\\w]+)::class/', $after, $argument) === 1) {
            $sites[] = ['class' => $resolve($argument[1] ?? ''), 'line' => $line($offset), 'by_name' => true, 'connection' => $connection($offset), 'this' => false];
        } else {
            $unrecognized[] = $line($offset);
        }
    }

    return ['sites' => $sites, 'unrecognized' => $unrecognized];
}

/** @param class-string|string $class */
function queuedActionUsesQueueableAction(string $class): bool
{
    return class_exists($class) && in_array(QueueableAction::class, class_uses_recursive($class), true);
}

/**
 * Le azioni accodate nei moduli, coi punti di accodamento; e i punti che la guardia non sa leggere.
 *
 * @return array{actions: array<class-string, array{sites: list<string>, by_name: bool, connections: list<string>}>, unrecognized: list<string>}
 */
function queuedModuleActions(): array
{
    $actions = [];
    $unrecognized = [];

    foreach (glob(base_path('Modules/*/app')) as $appDir) {
        Assert::string($appDir);

        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($appDir, \FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if (! $file instanceof \SplFileInfo || $file->getExtension() !== 'php' || str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $source = file_get_contents($file->getPathname());
            if (! str_contains($source, 'onQueue') && ! str_contains($source, 'ActionJob')) {
                continue;
            }

            $where = str_replace(base_path().'/', '', $file->getPathname());
            $found = queuedActionSitesInSource($source);

            foreach ($found['unrecognized'] as $line) {
                $unrecognized[] = $where.':'.$line;
            }

            foreach ($found['sites'] as $site) {
                $class = $site['class'];
                if ($class === null || ! class_exists($class)) {
                    $unrecognized[] = $where.':'.$site['line'].' (classe non trovata: '.($class ?? '?').')';

                    continue;
                }

                if (! queuedActionUsesQueueableAction($class)) {
                    // `$this->onQueue()` in un job o in una notifica e' quello di `Illuminate\Bus\Queueable`: sceglie la
                    // coda, non accoda un'azione. Quelle classi le controlla QueuedClassesDeclareRetryLimitsTest.
                    if ($site['this']) {
                        continue;
                    }

                    $unrecognized[] = $where.':'.$site['line'].' ('.$class.' non usa QueueableAction)';

                    continue;
                }

                $declared = (new ReflectionClass($class))->getDefaultProperties()['connection'] ?? null;
                $siteConnection = $site['connection'] ?? (is_string($declared) ? $declared : queuedActionDefaultConnection());

                $entry = $actions[$class] ?? ['sites' => [], 'by_name' => false, 'connections' => []];
                $entry['sites'][] = $where.':'.$site['line'];
                $entry['by_name'] = $entry['by_name'] || $site['by_name'];
                if (! in_array($siteConnection, $entry['connections'], true)) {
                    $entry['connections'][] = $siteConnection;
                }
                $actions[$class] = $entry;
            }
        }
    }

    ksort($actions);

    return ['actions' => $actions, 'unrecognized' => $unrecognized];
}

/** Il valore intero di una proprieta' pubblica letta come fa ActionJob (`app($azione)->{$proprieta}`). */
function queuedActionIntProperty(object $action, string $property): ?int
{
    if (! property_exists($action, $property)) {
        return null;
    }

    $reflection = new ReflectionProperty($action, $property);
    if (! $reflection->isPublic() || $reflection->isStatic() || ! $reflection->isInitialized($action)) {
        return null;
    }

    $value = $reflection->getValue($action);

    return is_int($value) && $value >= 1 ? $value : null;
}

/** Il blocco che impedisce a un secondo worker di eseguire la copia ripresa dopo il `retry_after`. */
function queuedActionLockOutlivesTimeout(object $action, int $timeout): bool
{
    if (! method_exists($action, 'middleware')) {
        return false;
    }

    $middleware = $action->middleware();
    if (! is_array($middleware)) {
        return false;
    }

    foreach ($middleware as $item) {
        if ($item instanceof WithoutOverlapping
            && $item->releaseAfter === null
            && is_int($item->expiresAfter)
            && $item->expiresAfter >= $timeout) {
            return true;
        }
    }

    return false;
}

/**
 * Cosa manca a un'azione accodata, in parole.
 *
 * @param  list<string>  $connections
 * @return list<string>
 */
function queuedActionProblems(object $action, array $connections, bool $byName): array
{
    $problems = [];
    $tries = queuedActionIntProperty($action, 'tries');
    $timeout = queuedActionIntProperty($action, 'timeout');

    if ($tries === null) {
        $problems[] = 'senza proprieta\' pubblica $tries';
    }

    if ($timeout === null) {
        $problems[] = 'senza proprieta\' pubblica $timeout';
    }

    foreach ($connections as $connection) {
        $retryAfter = config('queue.connections.'.$connection.'.retry_after');
        if (! is_int($retryAfter)) {
            $problems[] = 'connessione '.$connection.' senza retry_after';

            continue;
        }

        if ($timeout !== null && $timeout >= $retryAfter
            && ($byName || ! queuedActionLockOutlivesTimeout($action, $timeout))) {
            $problems[] = 'timeout '.$timeout.' non sotto il retry_after '.$retryAfter.' della connessione '.$connection;
        }
    }

    if ($byName) {
        // I metodi di un trait risultano dichiarati dalla classe che lo usa: si confronta il file.
        $traitFile = (new ReflectionClass(QueueableAction::class))->getFileName();
        $reflection = new ReflectionClass($action);
        $backoff = $reflection->getDefaultProperties()['backoff'] ?? null;
        $middleware = method_exists($action, 'middleware') ? $action->middleware() : [];
        if ($reflection->getMethod('backoff')->getFileName() !== $traitFile
            || ($backoff !== null && $backoff !== [])
            || method_exists($action, 'failed')
            || $middleware !== []) {
            $problems[] = 'accodata per nome: ActionJob non porta backoff, failed() e middleware()';
        }
    }

    return $problems;
}

/**
 * Il payload che la connessione `database` scriverebbe per il job, senza accodarlo.
 *
 * @return array<string, mixed>
 */
function queuedActionPayload(QueueContract $queue, object $job): array
{
    Assert::isInstanceOf($queue, BaseQueue::class);
    $payload = (new \ReflectionMethod($queue, 'createPayload'))->invoke($queue, $job, 'default');
    Assert::string($payload);
    $decoded = json_decode($payload, true, flags: JSON_THROW_ON_ERROR);
    Assert::isArray($decoded);

    /** @var array<string, mixed> $decoded */
    return $decoded;
}

test('la guardia legge le forme di accodamento e segnala quelle che non conosce', function (): void {
    $source = <<<'PHP'
        <?php

        namespace App\Sample;

        use Modules\Foo\Actions\FooAction;
        use Modules\Bar\Actions\BarAction as Bar;
        use Spatie\QueueableAction\ActionJob;

        final class SampleAction
        {
            public function run(object $action): void
            {
                // app(Commented::class)->onQueue()->execute();
                app(FooAction::class)
                    ->onQueue()
                    ->execute(1);
                (new Bar)->onQueue()->execute();
                $this->onQueue()->execute();
                dispatch(new ActionJob(Bar::class, [1]));
                ActionJob::dispatch(app(FooAction::class), [])->onConnection('pulse');
                $action->onQueue()->execute();
                new ActionJob($action, []);
            }

            private function guard(mixed $job): bool
            {
                return $job instanceof ActionJob;
            }
        }
        PHP;

    $found = queuedActionSitesInSource($source);

    expect(array_map(static fn (array $site): array => [$site['class'], $site['by_name'], $site['connection']], $found['sites']))
        ->toBe([
            ['Modules\\Foo\\Actions\\FooAction', false, null],
            ['Modules\\Bar\\Actions\\BarAction', false, null],
            ['App\\Sample\\SampleAction', false, null],
            ['Modules\\Bar\\Actions\\BarAction', true, null],
            ['Modules\\Foo\\Actions\\FooAction', false, 'pulse'],
        ])
        ->and($found['unrecognized'])->toBe([21, 22]);
});

test('la guardia trova le azioni accodate dei moduli', function (): void {
    $found = queuedModuleActions();
    $actions = $found['actions'];

    expect($actions)
        ->toHaveKey('Modules\\Quaeris\\Actions\\SendInviteAction')
        ->toHaveKey('Modules\\Quaeris\\Actions\\UpdateContactTokenAction')
        ->toHaveKey('Modules\\Quaeris\\Actions\\Export\\StoreExportOnDiskAction')
        ->toHaveKey('Modules\\Quaeris\\Actions\\Api\\DispatchContactBatchWebhookAction')
        ->toHaveKey('Modules\\Media\\Actions\\Video\\ConvertVideoByMediaConvertAction')
        ->toHaveKey('Modules\\Xot\\Actions\\ModelClass\\FakeSeederAction')
        ->and($actions['Modules\\Quaeris\\Actions\\SendInviteAction']['by_name'])->toBeTrue()
        ->and($actions['Modules\\Quaeris\\Actions\\Export\\StoreExportOnDiskAction']['connections'])->toBe(['exports'])
        ->and($actions['Modules\\Quaeris\\Actions\\Pulse\\UpdatePulseSurveySnapshotsAction']['connections'])->toBe(['pulse'])
        ->and(count($actions))->toBeGreaterThanOrEqual(20)
        ->and($found['unrecognized'])->toBe([]);
});

test('la guardia riconosce un\'azione sbagliata e accetta i limiti dichiarati come li legge ActionJob', function (): void {
    $without = new class
    {
        use QueueableAction;
    };
    $declared = new class
    {
        use QueueableAction;

        public int $tries = 1;

        public int $timeout = 60;
    };
    $private = new class
    {
        use QueueableAction;

        private int $tries = 1;

        private int $timeout = 60;

        public function limits(): string
        {
            return $this->tries.'/'.$this->timeout;
        }
    };
    $tooLong = new class
    {
        use QueueableAction;

        public int $tries = 1;

        public int $timeout = 600;
    };
    $locked = new class
    {
        use QueueableAction;

        public int $tries = 1;

        public int $timeout = 600;

        /** @return list<WithoutOverlapping> */
        public function middleware(): array
        {
            return [(new WithoutOverlapping('sample'))->dontRelease()->expireAfter(660)];
        }
    };

    expect(queuedActionProblems($without, ['database'], false))->toBe(['senza proprieta\' pubblica $tries', 'senza proprieta\' pubblica $timeout'])
        ->and(queuedActionProblems($declared, ['database'], false))->toBe([])
        ->and(queuedActionProblems($declared, ['database'], true))->toBe([])
        ->and(queuedActionProblems($private, ['database'], false))->toBe(['senza proprieta\' pubblica $tries', 'senza proprieta\' pubblica $timeout'])
        ->and(queuedActionProblems($tooLong, ['database'], false))->toBe(['timeout 600 non sotto il retry_after 90 della connessione database'])
        ->and(queuedActionProblems($tooLong, ['exports'], false))->toBe([])
        ->and(queuedActionProblems($locked, ['database'], false))->toBe([])
        ->and(queuedActionProblems($locked, ['database'], true))->toBe([
            'timeout 600 non sotto il retry_after 90 della connessione database',
            'accodata per nome: ActionJob non porta backoff, failed() e middleware()',
        ])
        ->and(queuedActionProblems($declared, ['sync'], false))->toBe(['connessione sync senza retry_after']);
});

test('ogni azione accodata dei moduli dichiara tentativi e timeout, e arrivano nel payload della coda', function (): void {
    $connection = Queue::connection('database');
    $offenders = [];

    foreach (queuedModuleActions()['actions'] as $class => $entry) {
        $action = app($class);
        Assert::object($action);
        $problems = queuedActionProblems($action, $entry['connections'], $entry['by_name']);

        if ($problems === []) {
            // Il job costruito come nel punto di accodamento: i limiti devono uscire nel payload.
            $payload = queuedActionPayload($connection, new ActionJob($entry['by_name'] ? $class : $action, []));
            if ($payload['maxTries'] !== queuedActionIntProperty($action, 'tries') || $payload['timeout'] !== queuedActionIntProperty($action, 'timeout')) {
                $problems[] = 'limiti assenti dal payload di ActionJob';
            }
        }

        if ($problems !== []) {
            $offenders[] = $class.' ('.implode(', ', $entry['sites']).'): '.implode('; ', $problems);
        }
    }

    expect($offenders)->toBe([]);
});
