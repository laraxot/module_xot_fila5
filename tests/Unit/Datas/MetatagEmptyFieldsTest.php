<?php

declare(strict_types=1);

use Modules\Tenant\Actions\Config\GetTenantConfigArrayAction;
use Modules\Xot\Actions\Arr\SaveArrayAction;
use Modules\Xot\Datas\MetatagData;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

function forgetMetatagSingleton(): void
{
    (new ReflectionProperty(MetatagData::class, 'instance'))->setValue(null, null);
}

afterEach(function (): void {
    forgetMetatagSingleton();
});

test('un campo salvato vuoto non impedisce al sito di partire', function (): void {
    $config = Mockery::mock(GetTenantConfigArrayAction::class);
    $config->shouldReceive('execute')->andReturn([
        'title' => 'Prova',
        'logo_height' => null,
    ]);
    app()->instance(GetTenantConfigArrayAction::class, $config);
    forgetMetatagSingleton();

    expect(MetatagData::make()->title)->toBe('Prova')
        ->and(MetatagData::make()->logo_height)->toBe('2em');
});

test('nei test la configurazione della propria installazione non si riscrive mai', function (): void {
    expect(fn () => SaveArrayAction::assertNotWritingVersionedConfigDuringTests(config_path('localhost/metatag.php')))
        ->toThrow(RuntimeException::class);
});
