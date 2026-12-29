<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Laravel\Passport\Passport;
use Modules\Xot\Actions\Health\GetHealthChecksAction;
use Modules\Xot\Actions\Health\PassportKeysCheck;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Checks\Check;
use Spatie\Health\Enums\Status;

uses(TestCase::class);

/*
 * #1315, story 6215: senza chiavi Passport ogni richiesta all'API risponde 500 invece di 401.
 * Il controllo lo rende visibile su /health: errore in produzione, avviso altrove.
 */

beforeEach(function (): void {
    // cartella vuota: nessuna chiave su file, si decide solo con la configurazione
    Passport::loadKeysFrom(sys_get_temp_dir().'/passport-keys-check-vuota-'.bin2hex(random_bytes(4)));
});

test('in produzione senza chiavi e\' un errore che dice come rimediare', function (): void {
    app()->detectEnvironment(static fn (): string => 'production');
    config(['passport.private_key' => null, 'passport.public_key' => '']);

    $result = PassportKeysCheck::new()->run();

    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->notificationMessage)->toContain('private, public')->toContain('passport:keys');
});

test('fuori produzione senza chiavi e\' un avviso', function (): void {
    app()->detectEnvironment(static fn (): string => 'local');
    config(['passport.private_key' => null, 'passport.public_key' => null]);

    expect(PassportKeysCheck::new()->run()->status->equals(Status::warning()))->toBeTrue();
});

test('con le chiavi in configurazione e\' ok', function (): void {
    app()->detectEnvironment(static fn (): string => 'production');
    config(['passport.private_key' => str_repeat('-', 5).'BEGIN PRIVATE KEY'.str_repeat('-', 5)."\nsintetica\n", 'passport.public_key' => str_repeat('-', 5).'BEGIN PUBLIC KEY'.str_repeat('-', 5)."\nsintetica\n"]);

    expect(PassportKeysCheck::new()->run()->status->equals(Status::ok()))->toBeTrue();
});

test('e\' registrato fra i controlli di salute', function (): void {
    $classes = array_map(static fn (Check $check): string => $check::class, app(GetHealthChecksAction::class)->execute());

    expect($classes)->toContain(PassportKeysCheck::class);
});
