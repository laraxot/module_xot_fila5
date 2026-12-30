<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Actions\File;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\Xot\Actions\File\GetComponentsAction;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\json_decode;
use function Safe\touch;

uses(TestCase::class);

it('gets and caches components correctly', function (): void {
    $tempDir = sys_get_temp_dir().'/test_comps_'.uniqid();
    File::makeDirectory($tempDir);

    File::copy(__DIR__.'/../../../Fixtures/Components/TestComp.php', $tempDir.'/TestComp.php');

    $action = app(GetComponentsAction::class);
    $result = $action->execute($tempDir, 'Modules/Xot/Tests/Fixtures/Components', 'prefix-');

    Assert::assertCount(1, $result);
    $first = $result->toCollection()->first();
    Assert::assertNotNull($first);
    Assert::assertSame('prefix-test-comp', $first->name);
    $jsonCache = $tempDir.'/_components.json';
    Assert::assertTrue(File::exists($jsonCache));
    $result2 = $action->execute($tempDir, 'Modules/Xot/Tests/Fixtures/Components', 'prefix-');
    Assert::assertCount(1, $result2);
    File::deleteDirectory($tempDir);
});

it('skips abstract classes', function (): void {
    $tempDir = sys_get_temp_dir().'/test_comps_abstract_'.uniqid();
    File::makeDirectory($tempDir);

    File::copy(__DIR__.'/../../../Fixtures/Components/AbstractComp.php', $tempDir.'/AbstractComp.php');

    $action = app(GetComponentsAction::class);
    $result = $action->execute($tempDir, 'Modules/Xot/Tests/Fixtures/Components', 'prefix-');

    Assert::assertCount(0, $result);
    File::deleteDirectory($tempDir);
});

it('non riscrive una cache con lo stesso elenco: ne aggiorna solo la data', function (): void {
    $tempDir = sys_get_temp_dir().'/test_comps_stesso_elenco_'.Str::uuid();
    File::makeDirectory($tempDir);
    File::copy(__DIR__.'/../../../Fixtures/Components/TestComp.php', $tempDir.'/TestComp.php');
    $cache = $tempDir.'/_components.json';
    $action = app(GetComponentsAction::class);
    $action->execute($tempDir, 'Modules/Xot/Tests/Fixtures/Components', '');

    $formatted = json_encode(json_decode(File::get($cache), true), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    File::put($cache, $formatted);
    $old = now()->subDay()->getTimestamp();
    touch($cache, $old);

    $result = $action->execute($tempDir, 'Modules/Xot/Tests/Fixtures/Components', '');
    clearstatcache();

    Assert::assertCount(1, $result);
    Assert::assertSame($formatted, File::get($cache));
    Assert::assertGreaterThan($old, File::lastModified($cache));
    File::deleteDirectory($tempDir);
});

it('rigenera una cache vuota o illeggibile invece di fermarsi', function (string $broken): void {
    $tempDir = sys_get_temp_dir().'/test_comps_rotta_'.Str::uuid();
    File::makeDirectory($tempDir);
    File::copy(__DIR__.'/../../../Fixtures/Components/TestComp.php', $tempDir.'/TestComp.php');
    $cache = $tempDir.'/_components.json';
    File::put($cache, $broken);

    $result = app(GetComponentsAction::class)->execute($tempDir, 'Modules/Xot/Tests/Fixtures/Components', '');

    Assert::assertCount(1, $result);
    Assert::assertJson(File::get($cache));
    File::deleteDirectory($tempDir);
})->with([
    'elenco vuoto' => '[]',
    'file vuoto' => '',
    'marcatori di conflitto' => str_repeat('<', 7)." HEAD\n[]\n",
]);

it('risolve il namespace reale del file anche se il chiamante passa un altro modulo', function (): void {
    Cache::flush();
    $components = app(GetComponentsAction::class)->execute(base_path('Modules/Comment/app/View/Components'), 'Modules\Xot\View\Components', '');
    expect(collect($components->toArray())->pluck('ns'))->toContain('Modules\\Comment\\View\\Components\\Styles');
});
