<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Modules\Xot\Actions\Health\GetHealthChecksAction;
use Modules\Xot\Actions\Health\QueueConnectionConfigurationCheck;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Checks\Check;
use Spatie\Health\Enums\Status;

uses(TestCase::class);

/*
 * #1310: con la coda `sync` il recupero password spedisce dentro la richiesta e la durata rivela gli account.
 */

test('segnala la coda sync solo in produzione', function (string $environment, string $connection, bool $ok): void {
    app()->detectEnvironment(static fn (): string => $environment);
    config(['queue.default' => $connection, 'queue.connections.alias' => ['driver' => 'sync']]);

    $result = QueueConnectionConfigurationCheck::new()->run();

    expect($result->status->equals($ok ? Status::ok() : Status::warning()))->toBeTrue();
})->with([
    'produzione, sync' => ['production', 'sync', false],
    'produzione, altro nome con driver sync' => ['production', 'alias', false],
    'produzione, database' => ['production', 'database', true],
    'staging, sync' => ['staging', 'sync', true],
]);

test('registrato da GetHealthChecksAction anche con la coda sync', function (): void {
    config(['queue.default' => 'sync']);

    $registered = collect(app(GetHealthChecksAction::class)->execute())
        ->contains(static fn (Check $check): bool => $check instanceof QueueConnectionConfigurationCheck);

    expect($registered)->toBeTrue();
});
