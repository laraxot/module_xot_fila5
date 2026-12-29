<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Tests\XotBaseTestCase;
use Nwidart\Modules\Exceptions\ModuleNotFoundException;

uses(XotBaseTestCase::class)->group('no-db');

test('fake records are never seeded in production', function (): void {
    $withoutFactory = (new class extends Model
    {
    })::class;

    // Fuori dalla produzione la factory si cerca davvero, e questo modello non sta in nessun modulo.
    expect(fn () => xotSeedModelOnce($withoutFactory))->toThrow(ModuleNotFoundException::class);

    app()->detectEnvironment(fn (): string => 'production');
    xotSeedModelOnce($withoutFactory);

    expect(app()->isProduction())->toBeTrue();
});
