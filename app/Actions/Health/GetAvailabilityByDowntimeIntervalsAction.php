<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use DateTimeImmutable;
use Spatie\QueueableAction\QueueableAction;

/**
 * Il calcolo della disponibilita' dichiarata (REQ-29, module_quaeris_fila5#167), puro: riceve periodo, intervalli di
 * fermo misurati dal monitor esterno e finestre di manutenzione, non legge nulla. Il metodo scritto e' in
 * `docs/audit/metodo-calcolo-disponibilita.md`; qui sta la stessa regola in codice, cosi' il numero dichiarato si
 * ricalcola invece di fidarsi di una percentuale gia' fatta da qualcun altro.
 *
 * Una finestra di manutenzione si esclude solo se era comunicata preventivamente (almeno `$maintenanceLeadHours` prima
 * dell'inizio, 48 di difetto come da ADR manutenzione #171) e registrata nel registro delle manutenzioni: senza una
 * delle due prove il fermo dentro la finestra conta come fermo normale. Si esclude l'intervallo dichiarato, non
 * quello effettivo: il fermo che sfora oltre la fine della finestra conta. Le finestre escluse escono sia dal fermo
 * contato sia dal denominatore (il periodo considerato e' quello fuori dalle finestre escluse): e' la lettura piu'
 * stretta, quindi una percentuale conforme qui resta conforme anche con la lettura piu' larga.
 *
 * Fail-closed: periodo o intervalli non validi, o un periodo interamente coperto da manutenzione esclusa, non danno
 * una percentuale dichiarabile (`availability_percent` null), non un 100% di cortesia. La percentuale si tronca a due
 * decimali, non si arrotonda: 99,497% si dichiara 99,49% e non e' conforme alla soglia del 99,50%.
 */
final class GetAvailabilityByDowntimeIntervalsAction
{
    use QueueableAction;

    private const float THRESHOLD_PERCENT = 99.5;

    /**
     * @param  list<array{start: DateTimeImmutable, end: DateTimeImmutable}>  $downtimeIntervals  fermi misurati dal monitor esterno
     * @param  list<array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}>  $maintenanceWindows
     * @return array{ok: bool, compliant: bool, availability_percent: ?float, period_seconds: int, denominator_seconds: int, counted_downtime_seconds: int, excluded_maintenance_seconds: int, excluded_downtime_seconds: int, ineligible_maintenance_windows: int, problems: list<string>}
     */
    public function execute(
        DateTimeImmutable $periodStart,
        DateTimeImmutable $periodEnd,
        array $downtimeIntervals,
        array $maintenanceWindows,
        int $maintenanceLeadHours = 48,
    ): array {
        $problems = [];
        $periodSeconds = $periodEnd->getTimestamp() - $periodStart->getTimestamp();

        if ($periodSeconds <= 0) {
            $problems[] = 'Il periodo di misura non e\' valido: la fine non e\' dopo l\'inizio.';
        }

        if ($maintenanceLeadHours < 0) {
            $problems[] = 'L\'anticipo minimo di comunicazione della manutenzione non puo\' essere negativo.';
        }

        $downtime = $this->validIntervals($downtimeIntervals, 'fermo', $problems);
        $eligibleMaintenance = [];
        $ineligible = 0;

        foreach ($maintenanceWindows as $window) {
            if ($window['end']->getTimestamp() <= $window['start']->getTimestamp()) {
                $problems[] = 'Una finestra di manutenzione non e\' valida: la fine non e\' dopo l\'inizio.';

                continue;
            }

            if (! $this->isExcludable($window, $maintenanceLeadHours)) {
                $ineligible++;

                continue;
            }

            $eligibleMaintenance[] = [$window['start']->getTimestamp(), $window['end']->getTimestamp()];
        }

        $period = [$periodStart->getTimestamp(), $periodEnd->getTimestamp()];
        $excludedMaintenance = $this->mergedWithin($eligibleMaintenance, $period);
        $excludedMaintenanceSeconds = $this->totalSeconds($excludedMaintenance);
        $downtimeWithin = $this->mergedWithin($downtime, $period);
        $excludedDowntimeSeconds = $this->overlapSeconds($downtimeWithin, $excludedMaintenance);
        $countedDowntimeSeconds = $this->totalSeconds($downtimeWithin) - $excludedDowntimeSeconds;
        $denominatorSeconds = max(0, $periodSeconds) - $excludedMaintenanceSeconds;

        if ($problems === [] && $denominatorSeconds <= 0) {
            $problems[] = 'Il periodo considerato e\' vuoto: le finestre escluse coprono tutto il periodo, nessuna percentuale e\' dichiarabile.';
        }

        $percent = null;
        if ($problems === []) {
            $raw = ($denominatorSeconds - $countedDowntimeSeconds) / $denominatorSeconds * 100;
            $percent = floor($raw * 100) / 100;
        }

        return [
            'ok' => $problems === [],
            'compliant' => $percent !== null && $percent >= self::THRESHOLD_PERCENT,
            'availability_percent' => $percent,
            'period_seconds' => max(0, $periodSeconds),
            'denominator_seconds' => max(0, $denominatorSeconds),
            'counted_downtime_seconds' => $countedDowntimeSeconds,
            'excluded_maintenance_seconds' => $excludedMaintenanceSeconds,
            'excluded_downtime_seconds' => $excludedDowntimeSeconds,
            'ineligible_maintenance_windows' => $ineligible,
            'problems' => $problems,
        ];
    }

    /**
     * @param  array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}  $window
     */
    private function isExcludable(array $window, int $leadHours): bool
    {
        $communicatedAt = $window['communicated_at'];

        return $window['registered']
            && $communicatedAt !== null
            && $communicatedAt->getTimestamp() <= $window['start']->getTimestamp() - $leadHours * 3600;
    }

    /**
     * @param  list<array{start: DateTimeImmutable, end: DateTimeImmutable}>  $intervals
     * @param  list<string>  $problems
     * @return list<array{0: int, 1: int}>
     */
    private function validIntervals(array $intervals, string $label, array &$problems): array
    {
        $valid = [];
        foreach ($intervals as $interval) {
            if ($interval['end']->getTimestamp() <= $interval['start']->getTimestamp()) {
                $problems[] = sprintf('Un intervallo di %s non e\' valido: la fine non e\' dopo l\'inizio.', $label);

                continue;
            }

            $valid[] = [$interval['start']->getTimestamp(), $interval['end']->getTimestamp()];
        }

        return $valid;
    }

    /**
     * Ritaglia gli intervalli sul periodo e fonde quelli che si toccano o si sovrappongono: un fermo contato due
     * volte (due punti di osservazione, finestre sovrapposte) non deve pesare doppio.
     *
     * @param  list<array{0: int, 1: int}>  $intervals
     * @param  array{0: int, 1: int}  $period
     * @return list<array{0: int, 1: int}>
     */
    private function mergedWithin(array $intervals, array $period): array
    {
        $clipped = [];
        foreach ($intervals as [$start, $end]) {
            $start = max($start, $period[0]);
            $end = min($end, $period[1]);
            if ($end > $start) {
                $clipped[] = [$start, $end];
            }
        }

        usort($clipped, static fn (array $a, array $b): int => $a[0] <=> $b[0]);

        $merged = [];
        foreach ($clipped as [$start, $end]) {
            $last = count($merged) - 1;
            if ($last >= 0 && $start <= $merged[$last][1]) {
                $merged[$last][1] = max($merged[$last][1], $end);

                continue;
            }

            $merged[] = [$start, $end];
        }

        return $merged;
    }

    /**
     * @param  list<array{0: int, 1: int}>  $intervals
     */
    private function totalSeconds(array $intervals): int
    {
        $total = 0;
        foreach ($intervals as [$start, $end]) {
            $total += $end - $start;
        }

        return $total;
    }

    /**
     * @param  list<array{0: int, 1: int}>  $a
     * @param  list<array{0: int, 1: int}>  $b
     */
    private function overlapSeconds(array $a, array $b): int
    {
        $total = 0;
        foreach ($a as [$aStart, $aEnd]) {
            foreach ($b as [$bStart, $bEnd]) {
                $total += max(0, min($aEnd, $bEnd) - max($aStart, $bStart));
            }
        }

        return $total;
    }
}
