<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Modules\Xot\Checks\MemorySwapCheck;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Enums\Status;

use function Safe\file_put_contents;
use function Safe\tempnam;

uses(TestCase::class);

/*
 * Audit carico Ploi 2026-12-29: swap 6,9/7,6 GiB (90%) con RAM disponibile
 * 4,7/15 GiB (31%) e nessun controllo di memoria su /health. Lo swap usato
 * da solo non deve far fallire (pagine fredde), la combinazione con poca
 * memoria disponibile si'.
 */

function memorySwapCheckWithMeminfo(int $memAvailableKb, int $swapFreeKb): MemorySwapCheck
{
    $path = tempnam(sys_get_temp_dir(), 'meminfo-');
    file_put_contents($path, implode("\n", [
        'MemTotal:       16000000 kB',
        'MemFree:         2000000 kB',
        'MemAvailable:    '.$memAvailableKb.' kB',
        'SwapTotal:       8000000 kB',
        'SwapFree:        '.$swapFreeKb.' kB',
        '',
    ]));

    $check = new MemorySwapCheck;
    $check->meminfoPath = $path;

    return $check;
}

test('swap quasi pieno ma RAM disponibile ampia: ok, non falso rosso', function (): void {
    // Come Ploi 2026-12-29: disponibile ~31%, swap usato ~90%.
    $result = memorySwapCheckWithMeminfo(5_000_000, 800_000)->run();

    expect($result->status->equals(Status::ok()))->toBeTrue()
        ->and($result->meta['swap_used_percent'])->toBe(90.0)
        ->and($result->meta['mem_available_percent'])->toBe(31.3);
});

test('swap oltre soglia e memoria disponibile sotto attenzione: warning', function (): void {
    // Disponibile 15%, swap usato 60%.
    $result = memorySwapCheckWithMeminfo(2_400_000, 3_200_000)->run();

    expect($result->status->equals(Status::warning()))->toBeTrue();
});

test('memoria disponibile sotto la soglia critica: failed anche senza swap', function (): void {
    // Disponibile 5%, swap libero.
    $result = memorySwapCheckWithMeminfo(800_000, 8_000_000)->run();

    expect($result->status->equals(Status::failed()))->toBeTrue();
});

test('swap quasi pieno con disponibile in attenzione: failed', function (): void {
    // Disponibile 15%, swap usato 95%.
    $result = memorySwapCheckWithMeminfo(2_400_000, 400_000)->run();

    expect($result->status->equals(Status::failed()))->toBeTrue();
});

test('senza meminfo leggibile dichiara non supportato invece di fingere', function (): void {
    $check = new MemorySwapCheck;
    $check->meminfoPath = '/nonexistent/meminfo';

    $result = $check->run();

    expect($result->status->equals(Status::ok()))->toBeTrue()
        ->and($result->meta['supported'])->toBeFalse()
        ->and($result->getShortSummary())->toBe('non supportato');
});

test('soglie di configurazione non valide ricadono sui default', function (): void {
    config([
        'health.memory_swap.available_warning_percent' => 'banana',
        'health.memory_swap.available_failed_percent' => 0,
        'health.memory_swap.swap_warning_percent' => -5,
        'health.memory_swap.swap_failed_percent' => 900,
    ]);

    // Stesso scenario warning con i default: deve restare warning.
    $result = memorySwapCheckWithMeminfo(2_400_000, 3_200_000)->run();

    expect($result->status->equals(Status::warning()))->toBeTrue();
});
