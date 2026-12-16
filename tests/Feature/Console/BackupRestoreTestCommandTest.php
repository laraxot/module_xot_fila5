<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Console;

use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Mockery;
use Modules\Xot\Tests\Support\BackupArchiveFixture as Fixture;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\Console\Exception\InvalidOptionException;

use function Safe\gzencode;

uses(TestCase::class);

/*
 * module_quaeris_fila5#169: la prova di ripristino e' prudente per costruzione. Si prova il comando
 * (guardie, dry-run, ordine dei controlli) con un archivio vero, il processo `mysql` finto
 * (`Process::fake`) e il controllo del bersaglio finto dove il database non serve: nessuna scrittura.
 * `Artisan::call()` e non l'helper `artisan()`, come negli altri test di comando del progetto.
 */

const RESTORE_TEST_TARGET = 'esempio_dati_restore_test';

beforeEach(function (): void {
    config()->set('backup.backup.password', Fixture::PASSWORD);
    $this->tempDir = Fixture::make([Fixture::ENTRY => gzencode("CREATE TABLE t (id int);\nINSERT INTO t VALUES (1);\n")]);
    Process::fake();
});

afterEach(function (): void {
    Fixture::cleanup();
});

/**
 * Bersaglio ammesso senza toccare un server: la vera CheckRestoreTargetAction
 * (final, non mockabile) legge una information_schema finta in cui il database
 * esiste ed e' vuoto; la stessa query sulle tabelle, dopo il ripristino,
 * risponde 3 (il conteggio stampato dal comando).
 */
function restoreTestAllowTarget(): void
{
    $tableCounts = [0, 3];
    $connection = Mockery::mock();
    $connection->shouldReceive('selectOne')->andReturnUsing(
        static function (string $query) use (&$tableCounts): object {
            if (str_contains($query, 'information_schema.schemata')) {
                return (object) ['n' => 1];
            }

            return (object) ['n' => array_shift($tableCounts) ?? 3];
        }
    );
    DB::shouldReceive('connection')->andReturn($connection);
    // La facade mockata resta in piedi fino al tearDown: disconnect/purge/getConnections non devono esplodere li'.
    DB::shouldReceive('disconnect')->andReturnNull();
    DB::shouldReceive('purge')->andReturnNull();
    DB::shouldReceive('getConnections')->andReturn([]);
}

test('rifiuta di girare in produzione, anche in dry-run, senza leggere l\'archivio', function (): void {
    app()->detectEnvironment(static fn (): string => 'production');

    $exit = Artisan::call('backup:restore-test', ['archive' => $this->tempDir]);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->toContain('APP_ENV=production');
    Process::assertNothingRan();
});

test('di default e\' un dry-run: verifica ogni dump e non scrive nulla', function (): void {
    restoreTestAllowTarget();

    $exit = Artisan::call('backup:restore-test', [
        'archive' => $this->tempDir,
        '--map' => ['esempio_dati:'.RESTORE_TEST_TARGET],
    ]);

    expect($exit)->toBe(0)
        ->and(Artisan::output())->toContain('integro')->toContain('Dry-run: nulla e\' stato scritto');
    Process::assertNothingRan();
});

test('senza --map verifica solo l\'archivio, senza toccare nessun database', function (): void {
    $exit = Artisan::call('backup:restore-test', ['archive' => $this->tempDir]);

    expect($exit)->toBe(0)
        ->and(Artisan::output())->toContain('Dry-run: nessun --map');
    Process::assertNothingRan();
});

test('la password sbagliata ferma tutto prima di qualunque ripristino', function (): void {
    config()->set('backup.backup.password', 'un-altra-password');

    $exit = Artisan::call('backup:restore-test', [
        'archive' => $this->tempDir,
        '--map' => ['esempio_dati:'.RESTORE_TEST_TARGET],
        '--execute' => true,
    ]);

    expect($exit)->toBe(1);
    Process::assertNothingRan();
});

test('--execute senza --map non ripristina niente', function (): void {
    $exit = Artisan::call('backup:restore-test', ['archive' => $this->tempDir, '--execute' => true]);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->toContain('--execute richiede almeno un --map');
    Process::assertNothingRan();
});

test('un bersaglio che non finisce in _restore_test viene rifiutato prima di ogni scrittura', function (string $target): void {
    $exit = Artisan::call('backup:restore-test', [
        'archive' => $this->tempDir,
        '--map' => ['esempio_dati:'.$target],
        '--execute' => true,
    ]);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->toContain('non e\' un bersaglio ammesso');
    Process::assertNothingRan();
})->with(['esempio_dati', 'esempio_dati_test']);

test('un --map con un database che non e\' nell\'archivio, o ripetuto, e\' un errore', function (string $first, ?string $second): void {
    restoreTestAllowTarget();

    $exit = Artisan::call('backup:restore-test', [
        'archive' => $this->tempDir,
        '--map' => array_values(array_filter([$first, $second])),
    ]);

    expect($exit)->toBe(1);
    Process::assertNothingRan();
})->with([
    'database sconosciuto' => ['altro:'.RESTORE_TEST_TARGET, null],
    'senza bersaglio' => ['esempio_dati', null],
    'dump ripetuto' => ['esempio_dati:a_restore_test', 'esempio_dati:b_restore_test'],
]);

test('con --execute manda il dump a mysql nel bersaglio, con la password nell\'ambiente e non negli argomenti', function (): void {
    restoreTestAllowTarget();
    config()->set('database.connections.mysql.host', 'db.example');
    config()->set('database.connections.mysql.username', 'utente');
    config()->set('database.connections.mysql.password', 'segreto-del-server');
    $exit = Artisan::call('backup:restore-test', [
        'archive' => $this->tempDir,
        '--map' => ['esempio_dati:'.RESTORE_TEST_TARGET],
        '--execute' => true,
    ]);

    expect($exit)->toBe(0)
        ->and(Artisan::output())->toContain('ripristinato in «'.RESTORE_TEST_TARGET.'»')->toContain('3 tabelle');
    Process::assertRanTimes(static function (PendingProcess $process): bool {
        $command = is_array($process->command) ? $process->command : [];

        return ($command[0] ?? null) === 'mysql'
            && end($command) === RESTORE_TEST_TARGET
            && in_array('--host=db.example', $command, true)
            && in_array('--user=utente', $command, true)
            && ! str_contains(implode(' ', $command), 'segreto-del-server')
            && ($process->environment['MYSQL_PWD'] ?? null) === 'segreto-del-server';
    }, 1);
});

test('la password dell\'archivio non si passa da riga di comando', function (): void {
    expect(fn () => Artisan::call('backup:restore-test', ['archive' => $this->tempDir, '--password' => 'x']))
        ->toThrow(InvalidOptionException::class);
});
