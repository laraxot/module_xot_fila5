<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Mockery;
use Modules\Tenant\Actions\GetTenantNameAction;
use Modules\Xot\Actions\Health\BackupConfigurationCheck;
use Modules\Xot\Actions\Health\GetHealthChecksAction;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;
use Spatie\Health\Enums\Status;

uses(TestCase::class);

/*
 * module_quaeris_fila5#73 (REQ-31/32): il backup puo' riuscire ed essere configurato male (stesso
 * server, archivio in chiaro, allarmi a un indirizzo segnaposto). Il controllo legge solo la
 * configurazione: nessun disco, nessun database.
 */

/**
 * Una configurazione di produzione corretta, da cui ogni test toglie una cosa.
 */
function backupHealthyProduction(): void
{
    backupResolveTenant('it/quaeris');
    app()->detectEnvironment(static fn (): string => 'production');
    config([
        'backup.allow_local_disk' => false,
        'backup.backup.source.databases' => ['mysql'],
        'backup.backup.destination.disks' => ['backup'],
        'backup.backup.password' => 'una-password-di-prova',
        'backup.notifications.mail.to' => 'sistemi@enteprova.invalid',
        'database.connections.mysql' => ['driver' => 'mysql'],
        'filesystems.disks.backup' => ['driver' => 's3'],
    ]);
}

/**
 * Il tenant che lo scheduler risolve da APP_URL: finto, il test non legge le cartelle di config.
 */
function backupResolveTenant(string $tenant): void
{
    $action = Mockery::mock(GetTenantNameAction::class);
    $action->shouldReceive('execute')->andReturn($tenant);
    app()->instance(GetTenantNameAction::class, $action);
}

function backupCheckResult(): Result
{
    return BackupConfigurationCheck::new()->run();
}

test('fuori dalla produzione e\' sempre ok: in sviluppo il disco locale e\' la scelta giusta', function (): void {
    app()->detectEnvironment(static fn (): string => 'local');
    config(['backup.backup.password' => null, 'backup.backup.destination.disks' => ['backup'], 'filesystems.disks.backup' => ['driver' => 'local']]);

    expect(backupCheckResult()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione una configurazione corretta e\' ok', function (): void {
    backupHealthyProduction();

    expect(backupCheckResult()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione il disco locale e\' un errore, e BACKUP_ALLOW_LOCAL_DISK lo ammette', function (): void {
    backupHealthyProduction();
    config(['filesystems.disks.backup' => ['driver' => 'local']]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('locale');

    config(['backup.allow_local_disk' => true]);
    expect(backupCheckResult()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione un disco di destinazione non definito e\' un errore', function (): void {
    backupHealthyProduction();
    config(['backup.backup.destination.disks' => ['inesistente']]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('inesistente');
});

test('in produzione l\'archivio senza password e\' un errore', function (): void {
    backupHealthyProduction();

    foreach ([null, ''] as $empty) {
        config(['backup.backup.password' => $empty]);
        $result = backupCheckResult();

        expect($result->status->equals(Status::failed()))->toBeTrue()
            ->and($result->getNotificationMessage())->toContain('BACKUP_ARCHIVE_PASSWORD');
    }
});

test('in produzione l\'indirizzo segnaposto per gli allarmi e\' un errore', function (): void {
    backupHealthyProduction();

    foreach (['ops@example.com', ['ops@example.org'], ['sistemi@enteprova.invalid', 'ops@EXAMPLE.net']] as $address) {
        config(['backup.notifications.mail.to' => $address]);

        expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue();
    }

    config(['backup.notifications.mail.to' => null]);
    expect(backupCheckResult()->status->equals(Status::failed()))->toBeTrue();
});

test('in produzione una connessione che il backup non trova e\' un errore con il nome della connessione', function (): void {
    backupHealthyProduction();
    config(['backup.backup.source.databases' => ['mysql', 'limesurvey']]);
    config(['database.connections.limesurvey' => null]);

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('limesurvey')
        ->and($result->getNotificationMessage())->not->toContain('«mysql»');
});

test('in produzione il tenant di fallback localhost e\' un errore: APP_URL non corrisponde a nessun tenant', function (): void {
    backupHealthyProduction();
    backupResolveTenant('localhost');

    $result = backupCheckResult();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('APP_URL');
});

test('i problemi si sommano nello stesso messaggio', function (): void {
    backupHealthyProduction();
    config([
        'backup.backup.password' => '',
        'backup.notifications.mail.to' => 'ops@example.com',
        'filesystems.disks.backup' => ['driver' => 'local'],
    ]);

    $result = backupCheckResult();
    expect($result->getShortSummary())->toBe('3 problemi')
        ->and($result->getNotificationMessage())->toContain('BACKUP_ARCHIVE_PASSWORD')
        ->and($result->getNotificationMessage())->toContain('BACKUP_ALERT_EMAIL')
        ->and($result->getNotificationMessage())->toContain('locale');
});

test('registrato da GetHealthChecksAction solo dove il backup e\' configurato', function (): void {
    $hasBackupCheck = static fn (): bool => collect(app(GetHealthChecksAction::class)->execute())
        ->contains(static fn (Check $check): bool => $check instanceof BackupConfigurationCheck);

    expect($hasBackupCheck())->toBeTrue();

    config(['backup.backup' => null]);

    expect($hasBackupCheck())->toBeFalse();
});
