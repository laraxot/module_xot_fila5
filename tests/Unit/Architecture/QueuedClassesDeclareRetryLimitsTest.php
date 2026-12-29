<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Architecture;

use Illuminate\Contracts\Queue\Queue as QueueContract;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Queue\Attributes\Timeout;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Queue\Queue as BaseQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Queue;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Jobs\QueueExport;
use Modules\Notify\Notifications\GenericNotification;
use Modules\Xot\Tests\Fixtures\Queue\ExcelExportDeclaringRetryLimits;
use Modules\Xot\Tests\Fixtures\Queue\QueuedInheritingRetryLimits;
use Modules\Xot\Tests\Fixtures\Queue\QueuedWithoutRetryLimits;
use Modules\Xot\Tests\Fixtures\Queue\QueuedWithQueueAttributes;
use Modules\Xot\Tests\Fixtures\Queue\QueuedWithRetryLimits;
use Modules\Xot\Tests\TestCase;
use ReflectionClass;
use Webmozart\Assert\Assert;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;

uses(TestCase::class);

/*
 * Ogni classe in coda dei moduli dichiara quante volte riprovare e per quanto girare (#1343).
 *
 * Senza `$tries` e `$timeout` un job vale i parametri con cui e' stato avviato il worker, che il repository non
 * contiene: lo stesso codice riprova una volta su un server e tre su un altro, e un timeout sopra il `retry_after`
 * della connessione fa rifare il job a un secondo worker mentre il primo gira (un invito spedito due volte).
 * I valori e il perche': docs/architettura/engineering/worker-coda.md.
 *
 * Si legge come Laravel: proprieta' con valore di partenza, oppure attributo `#[Tries]`/`#[Timeout]` sulla classe,
 * sulle madri o sui trait; per i tentativi vale anche `retryUntil()` (i job export di Filament lo usano al posto di
 * `$tries`). Non vale il metodo `tries()`: i wrapper di notifiche e mail non lo leggono.
 *
 * Fuori dalla regola gli export di Laravel Excel (`From*`): in coda non girano loro ma i job di Laravel Excel
 * (`QueueExport`, `AppendDataToSheet`, `CloseSheet`...), che dalla classe export non leggono ne' `$tries` ne'
 * `$timeout`. Dichiararli sarebbe una garanzia finta: lo prova il test qui sotto, che smette di passare il giorno
 * in cui Laravel Excel comincia a leggerli.
 */

/**
 * Classi concrete in coda dichiarate in `Modules/<Modulo>/app`, anche quelle che lo sono per eredita'.
 *
 * @return list<class-string>
 */
function queuedModuleClasses(): array
{
    $classes = [];

    foreach (glob(base_path('Modules/*/app')) as $appDir) {
        Assert::string($appDir);

        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($appDir, \FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if (! $file instanceof \SplFileInfo || $file->getExtension() !== 'php' || str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            // Solo i file che dichiarano una classe: caricare uno script di rotte lo eseguirebbe.
            $source = file_get_contents($file->getPathname());
            if (preg_match('/^namespace\s+([^;]+);/m', $source, $namespace) !== 1
                || preg_match('/^(?:final\s+|readonly\s+)*class\s+(\w+)/m', $source, $name) !== 1) {
                continue;
            }

            $class = ($namespace[1] ?? '').'\\'.($name[1] ?? '');
            if (! class_exists($class)) {
                continue;
            }

            $reflection = new ReflectionClass($class);
            if (! $reflection->isAbstract() && $reflection->implementsInterface(ShouldQueue::class)) {
                $classes[] = $class;
            }
        }
    }

    sort($classes);

    return $classes;
}

/**
 * L'attributo sulla classe, su una madre o su un trait (come `ReadsClassAttributes` di Laravel).
 *
 * @param  ReflectionClass<object>  $reflection
 * @param  class-string  $attribute
 */
function queueLimitsHasAttribute(ReflectionClass $reflection, string $attribute): bool
{
    for ($current = $reflection; $current !== false; $current = $current->getParentClass()) {
        if ($current->getAttributes($attribute) !== []) {
            return true;
        }

        foreach ($current->getTraits() as $trait) {
            if ($trait->getAttributes($attribute) !== []) {
                return true;
            }
        }
    }

    return false;
}

/**
 * I limiti che la classe non dichiara, fra `tries` e `timeout`.
 *
 * @param  class-string  $class
 * @return list<'tries'|'timeout'>
 */
function queueLimitsMissing(string $class): array
{
    $reflection = new ReflectionClass($class);
    $defaults = $reflection->getDefaultProperties();
    $missing = [];

    if (($defaults['tries'] ?? null) === null
        && ! queueLimitsHasAttribute($reflection, Tries::class)
        && ! $reflection->hasMethod('retryUntil')) {
        $missing[] = 'tries';
    }

    if (($defaults['timeout'] ?? null) === null && ! queueLimitsHasAttribute($reflection, Timeout::class)) {
        $missing[] = 'timeout';
    }

    return $missing;
}

/** @param class-string $class */
function queueLimitsIsExcelExport(string $class): bool
{
    foreach ((new ReflectionClass($class))->getInterfaceNames() as $interface) {
        if (str_starts_with($interface, 'Maatwebsite\\Excel\\Concerns\\From')) {
            return true;
        }
    }

    return false;
}

/**
 * Il payload che la connessione `database` scriverebbe per il job, senza accodarlo.
 *
 * @return array<string, mixed>
 */
function queueLimitsPayload(QueueContract $queue, object $job): array
{
    Assert::isInstanceOf($queue, BaseQueue::class);
    $payload = (new \ReflectionMethod($queue, 'createPayload'))->invoke($queue, $job, 'default');
    Assert::string($payload);
    $decoded = json_decode($payload, true, flags: JSON_THROW_ON_ERROR);
    Assert::isArray($decoded);

    /** @var array<string, mixed> $decoded */
    return $decoded;
}

test('la guardia trova le classi in coda dei moduli, anche quelle in coda per eredita\'', function (): void {
    $classes = queuedModuleClasses();

    expect($classes)
        ->toContain('Modules\\Notify\\Notifications\\RecordNotification')
        ->toContain('Modules\\Quaeris\\Notifications\\ReminderRecordNotification')
        ->toContain('Modules\\Xot\\Exports\\Jobs\\XotExportCsv')
        ->and(count($classes))->toBeGreaterThanOrEqual(20);
});

test('la guardia riconosce un campione sbagliato e accetta proprieta\', attributi ed eredita\'', function (): void {
    expect(queueLimitsMissing(QueuedWithoutRetryLimits::class))->toBe(['tries', 'timeout'])
        ->and(queueLimitsMissing(QueuedWithRetryLimits::class))->toBe([])
        ->and(queueLimitsMissing(QueuedInheritingRetryLimits::class))->toBe([])
        ->and(queueLimitsMissing(QueuedWithQueueAttributes::class))->toBe([])
        ->and(queueLimitsIsExcelExport(ExcelExportDeclaringRetryLimits::class))->toBeTrue()
        ->and(queueLimitsIsExcelExport(QueuedWithRetryLimits::class))->toBeFalse();
});

test('ogni classe in coda dei moduli dichiara tentativi e timeout', function (): void {
    $offenders = [];

    foreach (queuedModuleClasses() as $class) {
        if (queueLimitsIsExcelExport($class)) {
            continue;
        }

        $missing = queueLimitsMissing($class);
        if ($missing !== []) {
            $offenders[] = $class.' senza '.implode(' e ', $missing);
        }
    }

    expect($offenders)->toBe([]);
});

test('i limiti di una notifica arrivano nel payload della coda', function (): void {
    $payload = queueLimitsPayload(Queue::connection('database'), new SendQueuedNotifications(
        new Collection([new AnonymousNotifiable]),
        new GenericNotification('Titolo', 'Messaggio'),
        ['mail'],
    ));

    expect($payload['maxTries'])->toBe(3)
        ->and($payload['timeout'])->toBe(60)
        ->and($payload['backoff'])->toBe('10,60');
});

test('Laravel Excel non porta nel payload i limiti dichiarati sulla classe export', function (): void {
    // La connessione vera prima del fake: e' lei a costruire il payload.
    $connection = Queue::connection('database');
    Queue::fake();

    Excel::store(new ExcelExportDeclaringRetryLimits, 'queue-limits-probe.xlsx');

    $job = Queue::pushed(QueueExport::class)->first();
    expect($job)->toBeInstanceOf(QueueExport::class);
    Assert::object($job);

    $payload = queueLimitsPayload($connection, $job);

    expect($payload['maxTries'])->toBeNull()
        ->and($payload['timeout'])->toBeNull();
});
