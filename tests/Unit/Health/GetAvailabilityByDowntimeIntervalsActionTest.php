<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use DateTimeImmutable;
use Modules\Xot\Actions\Health\GetAvailabilityByDowntimeIntervalsAction;
use Safe\DateTimeImmutable as SafeDateTimeImmutable;

/*
 * module_quaeris_fila5#167 (REQ-29): la manutenzione comunicata si esclude dal 99,5%, quella non comunicata o non
 * registrata no, e lo sforamento oltre la finestra dichiarata conta come fermo. Azione pura: nessun monitor, nessuna
 * applicazione. Le date sono inventate e servono solo a provare il calcolo di docs/audit/metodo-calcolo-disponibilita.md.
 */

function availabilityAt(string $when): DateTimeImmutable
{
    return new SafeDateTimeImmutable($when, new \DateTimeZone('Europe/Rome'));
}

/**
 * @return array{start: DateTimeImmutable, end: DateTimeImmutable}
 */
function downtime(string $start, string $end): array
{
    return ['start' => availabilityAt($start), 'end' => availabilityAt($end)];
}

/**
 * @return array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}
 */
function maintenance(string $start, string $end, ?string $communicatedAt, bool $registered = true): array
{
    return [
        'start' => availabilityAt($start),
        'end' => availabilityAt($end),
        'communicated_at' => $communicatedAt === null ? null : availabilityAt($communicatedAt),
        'registered' => $registered,
    ];
}

test('esempio del metodo pubblicato: 99,60% dichiarato e conforme', function (): void {
    // Periodo 365 giorni, fermo 2.400 minuti di cui 300 in finestra escludibile.
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2028-01-01 00:00'),
        [downtime('2027-03-01 00:00', '2027-03-01 05:00'), downtime('2027-06-01 00:00', '2027-06-02 11:00')],
        [maintenance('2027-03-01 00:00', '2027-03-01 05:00', '2027-02-20 00:00')],
    );

    expect($result['ok'])->toBeTrue()
        ->and($result['counted_downtime_seconds'])->toBe(2100 * 60)
        ->and($result['excluded_downtime_seconds'])->toBe(300 * 60)
        ->and($result['availability_percent'])->toBe(99.6)
        ->and($result['compliant'])->toBeTrue();
});

test('il fermo dentro una finestra comunicata e registrata non conta', function (): void {
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-11 00:00'),
        [downtime('2027-01-05 01:00', '2027-01-05 03:00')],
        [maintenance('2027-01-05 00:00', '2027-01-05 04:00', '2027-01-02 00:00')],
    );

    expect($result['counted_downtime_seconds'])->toBe(0)
        ->and($result['availability_percent'])->toBe(100.0)
        ->and($result['compliant'])->toBeTrue();
});

test('lo sforamento oltre la finestra dichiarata conta come fermo', function (): void {
    // Finestra fino alle 02:00, servizio di nuovo su alle 03:10: 70 minuti contano.
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-11 00:00'),
        [downtime('2027-01-05 00:00', '2027-01-05 03:10')],
        [maintenance('2027-01-05 00:00', '2027-01-05 02:00', '2027-01-02 00:00')],
    );

    expect($result['counted_downtime_seconds'])->toBe(70 * 60)
        ->and($result['excluded_downtime_seconds'])->toBe(120 * 60);
});

test('manutenzione non comunicata, comunicata tardi o non registrata non si esclude', function (): void {
    $action = new GetAvailabilityByDowntimeIntervalsAction;
    $period = [availabilityAt('2027-01-01 00:00'), availabilityAt('2027-01-11 00:00')];
    $down = [downtime('2027-01-05 01:00', '2027-01-05 03:00')];

    $notCommunicated = $action->execute($period[0], $period[1], $down, [maintenance('2027-01-05 00:00', '2027-01-05 04:00', null)]);
    $tooLate = $action->execute($period[0], $period[1], $down, [maintenance('2027-01-05 00:00', '2027-01-05 04:00', '2027-01-04 12:00')]);
    $notRegistered = $action->execute($period[0], $period[1], $down, [maintenance('2027-01-05 00:00', '2027-01-05 04:00', '2027-01-02 00:00', false)]);
    $exactlyLead = $action->execute($period[0], $period[1], $down, [maintenance('2027-01-05 00:00', '2027-01-05 04:00', '2027-01-03 00:00')]);

    expect($notCommunicated['counted_downtime_seconds'])->toBe(120 * 60)
        ->and($notCommunicated['ineligible_maintenance_windows'])->toBe(1)
        ->and($tooLate['counted_downtime_seconds'])->toBe(120 * 60)
        ->and($notRegistered['counted_downtime_seconds'])->toBe(120 * 60)
        ->and($exactlyLead['counted_downtime_seconds'])->toBe(0);
});

test('fermi e finestre sovrapposti non pesano doppio e si ritagliano sul periodo', function (): void {
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-11 00:00'),
        [
            downtime('2026-12-31 23:00', '2027-01-01 01:00'),
            downtime('2027-01-01 00:30', '2027-01-01 02:00'),
            downtime('2027-01-05 01:00', '2027-01-05 03:00'),
        ],
        [
            maintenance('2027-01-05 00:00', '2027-01-05 02:00', '2027-01-02 00:00'),
            maintenance('2027-01-05 01:00', '2027-01-05 04:00', '2027-01-02 00:00'),
        ],
    );

    // Fermo contato: 00:00-02:00 del 1 gennaio (120 minuti); quello del 5 e' tutto in finestra.
    expect($result['counted_downtime_seconds'])->toBe(120 * 60)
        ->and($result['excluded_maintenance_seconds'])->toBe(240 * 60);
});

test('la percentuale si tronca a due decimali: 99,497% non e conforme', function (): void {
    // Periodo 1.000.000 di secondi, fermo contato 5.030 secondi: 99,497%.
    $start = availabilityAt('2027-01-01 00:00:00');
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        $start,
        $start->modify('+1000000 seconds'),
        [['start' => $start, 'end' => $start->modify('+5030 seconds')]],
        [],
    );

    expect($result['availability_percent'])->toBe(99.49)
        ->and($result['compliant'])->toBeFalse();
});

test('periodo o intervalli non validi non danno una percentuale dichiarabile', function (): void {
    $action = new GetAvailabilityByDowntimeIntervalsAction;

    $badPeriod = $action->execute(availabilityAt('2027-01-02 00:00'), availabilityAt('2027-01-01 00:00'), [], []);
    $badDowntime = $action->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-11 00:00'),
        [downtime('2027-01-05 03:00', '2027-01-05 01:00')],
        [],
    );
    $allMaintenance = $action->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-02 00:00'),
        [],
        [maintenance('2027-01-01 00:00', '2027-01-02 00:00', '2026-12-29 00:00')],
    );

    expect($badPeriod['ok'])->toBeFalse()->and($badPeriod['availability_percent'])->toBeNull()
        ->and($badDowntime['ok'])->toBeFalse()->and($badDowntime['availability_percent'])->toBeNull()
        ->and($allMaintenance['ok'])->toBeFalse()->and($allMaintenance['availability_percent'])->toBeNull()
        ->and($allMaintenance['compliant'])->toBeFalse();
});

test('senza fermi e senza manutenzione la disponibilita e 100%', function (): void {
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2028-01-01 00:00'),
        [],
        [],
    );

    expect($result['availability_percent'])->toBe(100.0)->and($result['compliant'])->toBeTrue();
});
