<?php

declare(strict_types=1);

use Modules\Xot\Console\Commands\DatabaseBackUpCommand;
use Modules\Xot\Tests\TestCase;
use ReflectionMethod;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/**
 * Stringa di `database:backup` (module_quaeris_fila5#73).
 *
 * Non esegue mysqldump: senza `pipefail` un gzip di stdout vuoto ha exit 0
 * e lascia comunque un file con header.
 */
test('dumpCommand antepone pipefail alla pipe verso gzip', function (): void {
    $method = new ReflectionMethod(DatabaseBackUpCommand::class, 'dumpCommand');
    $line = $method->invoke(
        new DatabaseBackUpCommand,
        'dbuser',
        'fixture-password',
        '127.0.0.1',
        'quaeris',
        '/var/backup/quaeris.gz',
    );

    Assert::string($line);

    expect($line)->toContain('set -o pipefail')
        ->and($line)->toContain('| gzip');
});
