<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Modules\Xot\Tests\TestCase;
use Spatie\Backup\Config\Config as BackupConfig;
use Spatie\Backup\Tasks\Cleanup\Strategies\DefaultStrategy;

uses(TestCase::class);

/*
 * Backup giornaliero con conservazione di 24 mesi (REQ-31, REQ-32 della gara Viveracqua,
 * module_quaeris_fila5#73). Prima di questi test il pacchetto era dichiarato `^9.0`, che con
 * Laravel 13 non si installa, il disco `backup` non esisteva e lo scheduling chiamava ogni notte
 * tre comandi inesistenti.
 */

test('la configurazione del backup e\' nel formato che spatie/laravel-backup 10 accetta', function (): void {
    /** @var array<mixed> $config */
    $config = config('backup');

    // `Config::fromArray()` e' quello che il pacchetto fa all'avvio: con le chiavi della v9
    // muore con «Undefined array key "relative_path"».
    expect(BackupConfig::fromArray($config)->backup->destination->disks)->toBe(['backup']);
});

test('la conservazione copre almeno 24 mesi e nessun tetto di spazio la accorcia', function (): void {
    $strategy = BackupConfig::fromArray((array) config('backup'))->cleanup->defaultStrategy;

    expect(config('backup.cleanup.strategy'))->toBe(DefaultStrategy::class)
        ->and($strategy->keepDailyBackupsForDays)->toBeGreaterThanOrEqual(730)
        ->and($strategy->keepMonthlyBackupsForMonths)->toBeGreaterThanOrEqual(24)
        // null e non 0: con 0 la pulizia cancella tutti i backup.
        ->and($strategy->deleteOldestBackupsWhenUsingMoreMegabytesThan)->toBeNull();
});

test('il backup comprende le risposte dei questionari, non solo il database applicativo', function (): void {
    expect(config('backup.backup.source.databases'))
        ->toContain('mysql')
        ->toContain('user')
        ->toContain('limesurvey');
});

test('il disco di destinazione del backup esiste', function (): void {
    expect(config('backup.backup.destination.disks'))->toBe(['backup'])
        ->and(config('filesystems.disks.backup'))->toBeArray()
        ->and(config('filesystems.disks.backup.driver'))->toBeIn(['local', 's3']);
});

test('backup, pulizia e controllo girano ogni giorno, con i file e non solo il database', function (): void {
    $events = collect(app(Schedule::class)->events())
        ->mapWithKeys(fn (Event $event): array => [(string) $event->command => $event->getExpression()]);

    $find = fn (string $command): ?string => $events
        ->filter(fn (string $expression, string $line): bool => str_ends_with($line, $command))
        ->keys()
        ->first();

    $run = $find("'artisan' backup:run");
    expect($run)->not->toBeNull()
        ->and($find("'artisan' backup:clean"))->not->toBeNull()
        ->and($find("'artisan' backup:monitor"))->not->toBeNull()
        ->and($events->get((string) $run))->toBe('0 2 * * *');
});
