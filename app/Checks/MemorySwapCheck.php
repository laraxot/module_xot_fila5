<?php

declare(strict_types=1);

namespace Modules\Xot\Checks;

use Safe\Exceptions\FilesystemException;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

use function Safe\file_get_contents;
use function Safe\preg_match;

/**
 * Memoria e swap del server su `/health` (audit carico Ploi 2026-12-29).
 *
 * Prima non esisteva nessun controllo di memoria: `CpuLoadCheck` era
 * registrato senza soglie (quindi sempre `ok`, anche a load 46 su 8 CPU) e
 * lo swap al 90% non compariva da nessuna parte.
 *
 * Lo swap usato da solo NON e' un guasto: Linux lascia in swap le pagine
 * fredde anche quando la RAM torna libera, quindi un tetto sul solo swap
 * terrebbe `/health` rosso per sempre dopo il primo picco. Il segnale vero
 * e' la combinazione con `MemAvailable`:
 *
 * - warning: swap usato oltre la soglia di attenzione E memoria disponibile
 *   sotto la soglia di attenzione (pressione reale, non residuo freddo);
 * - failed: memoria disponibile sotto la soglia critica, con o senza swap
 *   (prossimo passo: OOM killer), oppure swap quasi pieno con memoria
 *   disponibile gia' sotto la soglia di attenzione.
 *
 * Soglie in `config/health.php` (`memory_swap`), in percentuale. Su sistemi
 * senza `/proc/meminfo` (sviluppo non Linux) il controllo e' `ok` con
 * shortSummary esplicito, non un falso verde silenzioso: la meta dichiara
 * `supported: false`.
 */
class MemorySwapCheck extends Check
{
    /**
     * Percorso di meminfo, sostituibile nei test con una fixture.
     */
    public string $meminfoPath = '/proc/meminfo';

    public function run(): Result
    {
        $result = Result::make();

        $meminfo = $this->readMeminfo();
        if ($meminfo === null) {
            return $result->ok('Memoria non misurabile su questo sistema (niente /proc/meminfo).')
                ->shortSummary('non supportato')
                ->meta(['supported' => false]);
        }

        [$memTotalKb, $memAvailableKb, $swapTotalKb, $swapFreeKb] = $meminfo;

        $availablePercent = $memTotalKb > 0 ? $memAvailableKb / $memTotalKb * 100 : 100.0;
        $swapUsedPercent = $swapTotalKb > 0 ? ($swapTotalKb - $swapFreeKb) / $swapTotalKb * 100 : 0.0;

        $meta = [
            'supported' => true,
            'mem_total_mb' => intdiv($memTotalKb, 1024),
            'mem_available_mb' => intdiv($memAvailableKb, 1024),
            'mem_available_percent' => round($availablePercent, 1),
            'swap_total_mb' => intdiv($swapTotalKb, 1024),
            'swap_used_percent' => round($swapUsedPercent, 1),
        ];
        $summary = sprintf('RAM libera %.0f%%, swap %.0f%%', $availablePercent, $swapUsedPercent);

        $availableWarning = $this->threshold('available_warning_percent', 20.0);
        $availableFailed = $this->threshold('available_failed_percent', 10.0);
        $swapWarning = $this->threshold('swap_warning_percent', 50.0);
        $swapFailed = $this->threshold('swap_failed_percent', 90.0);

        if ($availablePercent < $availableFailed
            || ($swapUsedPercent >= $swapFailed && $availablePercent < $availableWarning)) {
            return $result->failed(sprintf(
                'Pressione di memoria critica: disponibile %.1f%% (soglia %.0f%%), swap usato %.1f%%. '
                .'Controllare i processi che consumano RAM prima che intervenga OOM killer.',
                $availablePercent,
                $availableFailed,
                $swapUsedPercent,
            ))->shortSummary($summary)->meta($meta);
        }

        if ($swapUsedPercent >= $swapWarning && $availablePercent < $availableWarning) {
            return $result->warning(sprintf(
                'Pressione di memoria: disponibile %.1f%% (soglia %.0f%%) con swap usato %.1f%%.',
                $availablePercent,
                $availableWarning,
                $swapUsedPercent,
            ))->shortSummary($summary)->meta($meta);
        }

        return $result->ok()->shortSummary($summary)->meta($meta);
    }

    /**
     * @return array{int, int, int, int}|null [MemTotal, MemAvailable, SwapTotal, SwapFree] in kB
     */
    private function readMeminfo(): ?array
    {
        if (! is_readable($this->meminfoPath)) {
            return null;
        }

        try {
            $contents = file_get_contents($this->meminfoPath);
        } catch (FilesystemException) {
            return null;
        }

        $values = [];
        foreach (['MemTotal', 'MemAvailable', 'SwapTotal', 'SwapFree'] as $key) {
            if (preg_match('/^'.$key.':\s+(\d+)\s+kB$/m', $contents, $matches) !== 1 || ! isset($matches[1])) {
                return null;
            }
            $values[] = (int) $matches[1];
        }

        return [$values[0], $values[1], $values[2], $values[3]];
    }

    /**
     * Una soglia di configurazione non valida ricade sul default: mai un
     * controllo cieco per un valore scritto male in `.env`.
     */
    private function threshold(string $key, float $default): float
    {
        $value = config('health.memory_swap.'.$key);

        return is_numeric($value) && (float) $value > 0 && (float) $value <= 100
            ? (float) $value
            : $default;
    }
}
