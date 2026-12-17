<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Modules\Xot\Console\Commands\DatabaseBackUpCommand;
use Modules\Xot\Tests\TestCase;
use ReflectionMethod;
use Webmozart\Assert\Assert;

use function Safe\file_get_contents;
use function Safe\file_put_contents;
use function Safe\fileperms;
use function Safe\getmypid;
use function Safe\mkdir;
use function Safe\rmdir;
use function Safe\symlink;
use function Safe\unlink;

uses(TestCase::class);

/**
 * Stringa di `database:backup` (module_quaeris_fila5#73).
 *
 * Non esegue mysqldump: senza `pipefail` un gzip di stdout vuoto ha exit 0
 * e lascia comunque un file con header.
 *
 * Terzo giro: la password non sta mai in argv (visibile in `ps` a chiunque sul
 * server) ne' nei log: viaggia in un file `--defaults-extra-file` 0600 che il
 * comando cancella a fine corsa. Gli altri valori sono escapati per la shell:
 * un utente o un database con spazi o `;` non devono diventare un secondo comando.
 */
test('dumpCommand antepone pipefail, password fuori da argv, valori escapati', function (): void {
    $method = new ReflectionMethod(DatabaseBackUpCommand::class, 'dumpCommand');
    $line = $method->invoke(
        new DatabaseBackUpCommand,
        'db user;echo-iniettato',
        '127.0.0.1',
        3307,
        'quaeris',
        '/var/backup/quaeris.gz',
        '/tmp/defaults-di-prova.cnf',
    );

    Assert::string($line);

    expect($line)->toContain('set -o pipefail')
        ->and($line)->toContain('| gzip')
        ->and($line)->toContain('--defaults-extra-file=')
        ->and($line)->toContain('--port=3307')
        ->and($line)->not->toContain('--password')
        ->and($line)->toContain(escapeshellarg('db user;echo-iniettato'));
});

test('il file delle credenziali nasce 0600 e la password non si rompe con le virgolette', function (): void {
    $method = new ReflectionMethod(DatabaseBackUpCommand::class, 'writeDefaultsFile');
    $path = $method->invoke(new DatabaseBackUpCommand, 'parola"con\\virgolette');

    Assert::string($path);

    try {
        expect(fileperms($path) & 0o777)->toBe(0o600)
            ->and(file_get_contents($path))->toContain('[client]')
            ->and(file_get_contents($path))->toContain('password="parola\\"con\\\\virgolette"');
    } finally {
        unlink($path);
    }
});

/*
 * Quinto giro #73 — il dump legacy apparentemente vero: DB_URL/socket che
 * scavalcano host e database dichiarati, password con newline che inietta
 * opzioni nel file credenziali, database che sembra un'opzione mysqldump,
 * directory/file symlink verso public. Deve fallire nominato prima di
 * eseguire mysqldump, senza password in argv o nei messaggi.
 */
test('quinto giro: database:backup rifiuta DB_URL e unix_socket che scavalcano la dichiarazione', function (): void {
    config([
        'database.connections.mysql.username' => 'backup_user',
        'database.connections.mysql.password' => 'password-di-prova',
        'database.connections.mysql.host' => 'db-produzione',
        'database.connections.mysql.database' => 'quaeris_data',
        'database.connections.mysql.port' => 3306,
        'database.connections.mysql.url' => 'mysql://utente@db-altro/altro_db',
        'database.connections.mysql.unix_socket' => '',
    ]);
    expect(Artisan::call('database:backup'))->toBe(1)
        ->and(Artisan::output())->toContain('DB_URL');

    config([
        'database.connections.mysql.url' => null,
        'database.connections.mysql.unix_socket' => '/var/run/mysqld/mysqld.sock',
    ]);
    expect(Artisan::call('database:backup'))->toBe(1)
        ->and(Artisan::output())->toContain('unix_socket');
});

test('quinto giro: database:backup rifiuta password con newline e database-opzione', function (): void {
    config([
        'database.connections.mysql.username' => 'backup_user',
        'database.connections.mysql.password' => "password\n[client]\nhost=db-altro",
        'database.connections.mysql.host' => 'db-produzione',
        'database.connections.mysql.database' => 'quaeris_data',
        'database.connections.mysql.port' => 3306,
        'database.connections.mysql.url' => null,
        'database.connections.mysql.unix_socket' => '',
    ]);
    $exit = Artisan::call('database:backup');
    $output = Artisan::output();
    expect($exit)->toBe(1)
        ->and($output)->toContain('password')
        ->and($output)->not->toContain('db-altro');

    config([
        'database.connections.mysql.password' => 'password-di-prova',
        'database.connections.mysql.database' => '--result-file=/tmp/dump.sql',
    ]);
    expect(Artisan::call('database:backup'))->toBe(1)
        ->and(Artisan::output())->toContain('database');
});

test('quinto giro: directory backup symlink a public e file preesistente symlink vengono rifiutati', function (): void {
    $base = sys_get_temp_dir().'/quaeris-legacy-'.getmypid();
    $public = $base.'-public';
    $link = $base.'-link';
    foreach ([$link] as $path) {
        if (is_link($path) || file_exists($path)) {
            unlink($path);
        }
    }
    if (! is_dir($public)) {
        mkdir($public, 0o770, true);
    }
    symlink($public, $link);

    try {
        $method = new ReflectionMethod(DatabaseBackUpCommand::class, 'ensureBackupDirectory');
        $problem = $method->invoke(new DatabaseBackUpCommand, $link);
        expect($problem)->toBeString()->toContain('symlink');

        $target = $public.'/bersaglio.txt';
        file_put_contents($target, 'intatto');
        $fileLink = $base.'-file.gz';
        if (is_link($fileLink) || file_exists($fileLink)) {
            unlink($fileLink);
        }
        symlink($target, $fileLink);
        try {
            $prepare = new ReflectionMethod(DatabaseBackUpCommand::class, 'prepareBackupFile');
            $problem = $prepare->invoke(new DatabaseBackUpCommand, $fileLink);
            expect($problem)->toBeString()->toContain('symlink')
                ->and(file_get_contents($target))->toBe('intatto');
        } finally {
            unlink($fileLink);
            unlink($target);
        }

        $newFile = $base.'-nuovo.gz';
        if (file_exists($newFile)) {
            unlink($newFile);
        }
        try {
            $prepare = new ReflectionMethod(DatabaseBackUpCommand::class, 'prepareBackupFile');
            expect($prepare->invoke(new DatabaseBackUpCommand, $newFile))->toBeNull()
                ->and(fileperms($newFile) & 0o777)->toBe(0o600);
        } finally {
            if (file_exists($newFile)) {
                unlink($newFile);
            }
        }
    } finally {
        unlink($link);
        rmdir($public);
    }
});
