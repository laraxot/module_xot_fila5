<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Console\Command;
use Modules\Xot\Actions\Health\GetAvailabilityByDowntimeIntervalsAction;
use Safe\DateTimeImmutable as SafeDateTimeImmutable;

use function Safe\file_get_contents;
use function Safe\filesize;
use function Safe\json_decode;
use function Safe\preg_match;
use function Safe\preg_replace;
use function Safe\preg_split;

/**
 * Punto d'ingresso del calcolo di disponibilita' dichiarata (REQ-29, module_quaeris_fila5#167):
 * prende il report del monitor esterno (intervalli di fermo) e il registro delle manutenzioni in
 * un file JSON locale e stampa percentuale troncata, giorni di fermo contato (unita' della penale
 * dell'art. 12) e i totali. Il metodo e' `docs/audit/metodo-calcolo-disponibilita.md`; il calcolo
 * e' `GetAvailabilityByDowntimeIntervalsAction`. Senza questo comando la percentuale si otteneva
 * solo scrivendo codice sul momento, e i cinque giorni delle controdeduzioni si spendevano li'.
 *
 * Fail-closed sul report, perche' un report incompleto e' indistinguibile da un anno perfetto:
 * chiavi esatte (una chiave sbagliata non diventa un elenco vuoto), dichiarazione esplicita
 * `monitor_report_complete: true`, periodo gia' chiuso alla generazione del report, orari
 * ISO 8601 con fuso e precisione al secondo, manutenzione registrata solo con il riferimento
 * del registro. Nessun valore del file viene ristampato negli errori. Esce 1 se il report non e'
 * dichiarabile o se il dichiarato non e' conforme alla soglia del 99,50%: in automazione un
 * non conforme non deve sembrare un verde. Non misura niente: senza monitor esterno attivo e
 * storico, il numero resta quello del file che l'operatore gli passa, non una misura del servizio.
 *
 * QA avversaria quarto giro (#167): chiavi JSON duplicate rifiutate (`json_decode` terrebbe
 * l'ultima in silenzio, e un `monitor_report_complete: false` seguito da `true` diventava
 * un anno perfetto), periodo di esattamente 12 mesi di calendario nel fuso dichiarato
 * (il REQ-29 e' su base annua: un mese verde non e' un anno conforme), intervalli
 * interamente fuori periodo rifiutati invece di sparire nel ritaglio (un anno sbagliato
 * nelle date del monitor non deve produrre un 100%), generazione strettamente dopo la
 * fine del periodo e anticipo di manutenzione entro un anno bisestile di ore, cosi' un
 * valore assurdo non trabocca nel cast.
 *
 * QA avversaria quinto giro (#167): un report generato nel futuro dichiarava conforme un
 * anno non ancora accaduto; un riferimento di registro fatto di soli spazi Unicode
 * (NBSP, zero-width) o punteggiatura passava il `trim` e escludeva il fermo; i confini
 * del periodo con offset incoerente col fuso dichiarato (o con offset impossibile,
 * +14:59) spostavano il periodo contrattuale in silenzio; un oggetto JSON con chiavi
 * numeriche si travestiva da elenco di intervalli (`json_decode` associativo perde la
 * distinzione fra `{}`/`[]` e fra `{"0":...}`/`[...]`).
 *
 * Sesto giro QA avversaria (#167): un riferimento di registro segnaposto
 * (`todo`, `XXX`, `placeholder`, `n/a`, `test`) contiene lettere ma non e'
 * una registrazione: la finestra non si esclude.
 *
 * Decisioni D28 (#167): `--lead-hours` non scende sotto il pavimento
 * deciso di 48 ore (configurabile solo in su da
 * `continuity.monitor.maintenance_lead_hours`, come il comando
 * manutenzione #171 gia' imponeva): un anticipo di 1 ora escludeva
 * fermi comunicati 2 ore prima e dichiarava conforme. Senza flag
 * vale il pavimento. E i 12 mesi di periodo si aggiungono con clamp
 * a fine mese: 29 feb -> 1 mar anno dopo non e' un anno di calendario.
 *
 * Ottavo giro QA avversaria (#167): il segnaposto composto (`TODO-123`,
 * `test-2026`, `da compilare`, fullwidth) escludeva lo stesso; e l'esito
 * non diceva di quale periodo era il report, cosi' un report vecchio
 * conforme si leggeva come quello corrente: periodo e generazione si
 * stampano sempre accanto alla percentuale.
 *
 * Formato del file:
 * {
 *   "timezone": "Europe/Rome",
 *   "period_start": "2025-01-01T00:00:00+01:00",
 *   "period_end": "2026-01-01T00:00:00+01:00",
 *   "generated_at": "2026-01-02T00:00:00+01:00",
 *   "monitor_report_complete": true,
 *   "downtime_intervals": [{"start": "...", "end": "..."}],
 *   "maintenance_windows": [{"start": "...", "end": "...", "communicated_at": "..."|null,
 *                            "registered": true, "registration_reference": "..."}]
 * }
 */
final class AvailabilityCalculateCommand extends Command
{
    protected $signature = 'xot:availability:calculate
                            {report : File JSON locale con intervalli del monitor esterno e registro manutenzioni}
                            {--lead-hours= : Anticipo minimo di comunicazione della manutenzione, in ore intere, mai sotto il pavimento deciso di 48}';

    protected $description = 'Calcola disponibilita dichiarata e giorni di fermo dal report del monitor esterno (REQ-29)';

    private const int MAX_REPORT_BYTES = 5_242_880;

    /** Un anno bisestile di ore: oltre, l'anticipo non e' un parametro ma un errore di battitura. */
    private const int MAX_LEAD_HOURS = 8784;

    /** @var list<string> */
    private const array REPORT_KEYS = [
        'timezone',
        'period_start',
        'period_end',
        'generated_at',
        'monitor_report_complete',
        'downtime_intervals',
        'maintenance_windows',
    ];

    public function handle(GetAvailabilityByDowntimeIntervalsAction $availabilityOf): int
    {
        $leadHours = $this->leadHours();
        $report = $this->report();
        if ($leadHours === null || $report === null) {
            return self::FAILURE;
        }

        $result = $availabilityOf->execute(
            $report['period_start'],
            $report['period_end'],
            $report['downtime_intervals'],
            $report['maintenance_windows'],
            $leadHours,
        );

        foreach ($result['problems'] as $problem) {
            $this->error($problem);
        }
        if (! $result['ok'] || $result['availability_percent'] === null) {
            return self::FAILURE;
        }

        $this->info(sprintf(
            'Report fornito: periodo %s..%s (%s), generato %s. La conformita vale per questo periodo, non per un altro.',
            $report['period_start']->format('Y-m-d'),
            $report['period_end']->format('Y-m-d'),
            $report['timezone'],
            $report['generated_at']->format('Y-m-d'),
        ));
        $this->info(sprintf('Disponibilita dichiarata: %.2f%% (soglia 99.50%%, anticipo manutenzione %d ore)', $result['availability_percent'], $leadHours));
        $this->info(sprintf('Giorni di fermo contato: %d', $result['counted_downtime_days']));
        $this->info(sprintf(
            'Fermo contato: %d secondi; fermo escluso in manutenzione: %d secondi; finestre non escludibili: %d',
            $result['counted_downtime_seconds'],
            $result['excluded_downtime_seconds'],
            $result['ineligible_maintenance_windows'],
        ));

        if (! $result['compliant']) {
            $this->error('Esito: non conforme alla soglia del 99,50%.');

            return self::FAILURE;
        }

        $this->info('Esito: conforme alla soglia del 99,50% sul report fornito.');

        return self::SUCCESS;
    }

    /** Pavimento deciso D28 (#167): 48 ore, configurabile solo in su. */
    private const int MIN_LEAD_HOURS = 48;

    private function leadHours(): ?int
    {
        // Il pavimento sale con la configurazione piu' severa, mai scende
        // sotto le 48 ore decise: un valore malformato non lo abbassa.
        $configured = config('continuity.monitor.maintenance_lead_hours');
        $floor = \is_int($configured) && $configured > self::MIN_LEAD_HOURS && $configured <= self::MAX_LEAD_HOURS
            ? $configured
            : self::MIN_LEAD_HOURS;

        $raw = $this->option('lead-hours');
        if ($raw === null || $raw === '') {
            return $floor;
        }
        if (! \is_string($raw) || preg_match('/^\d+$/', $raw) !== 1) {
            $this->error('--lead-hours deve essere un intero positivo di ore.');

            return null;
        }

        // Niente cast di una stringa di cifre enorme: saturerebbe in silenzio a PHP_INT_MAX.
        $digits = ltrim($raw, '0');
        if ($digits === '' || \strlen($digits) > 4 || (int) $digits > self::MAX_LEAD_HOURS) {
            $this->error('--lead-hours deve essere un intero positivo di ore, al massimo un anno bisestile di ore.');

            return null;
        }

        if ((int) $digits < $floor) {
            $this->error(sprintf('--lead-hours sotto il pavimento deciso di %d ore: una manutenzione comunicata con meno anticipo non si esclude dal fermo.', $floor));

            return null;
        }

        return (int) $digits;
    }

    /**
     * @return ?array{period_start: DateTimeImmutable, period_end: DateTimeImmutable, generated_at: DateTimeImmutable, timezone: string, downtime_intervals: list<array{start: DateTimeImmutable, end: DateTimeImmutable}>, maintenance_windows: list<array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}>}
     */
    private function report(): ?array
    {
        $path = $this->argument('report');
        if (! \is_string($path) || ! is_file($path) || ! is_readable($path)) {
            $this->error('Il file del report non esiste o non e leggibile.');

            return null;
        }

        try {
            if (filesize($path) > self::MAX_REPORT_BYTES) {
                $this->error('Il file del report supera la dimensione massima ammessa.');

                return null;
            }
            $raw = file_get_contents($path);
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            $this->error('Il file del report non e leggibile o non e JSON valido.');

            return null;
        }

        if (! \is_array($decoded) || array_is_list($decoded)) {
            $this->error('Il report deve essere un oggetto JSON.');

            return null;
        }

        if ($this->hasDuplicateJsonKeys($raw)) {
            $this->error('Il report contiene chiavi JSON duplicate: non si dichiara scegliendo l ultima in silenzio.');

            return null;
        }

        $keys = array_keys($decoded);
        sort($keys);
        $expected = self::REPORT_KEYS;
        sort($expected);
        if ($keys !== $expected) {
            $this->error('Il report deve avere esattamente le chiavi previste: una chiave in piu o in meno lo rende non dichiarabile.');

            return null;
        }

        if (! $this->hasDeclaredJsonShape($raw)) {
            $this->error('Il report deve essere un oggetto JSON con downtime_intervals e maintenance_windows come elenchi di oggetti: un oggetto travestito da elenco non e dichiarabile.');

            return null;
        }

        if (($decoded['monitor_report_complete'] ?? null) !== true) {
            $this->error('Manca la dichiarazione esplicita che il report del monitor copre tutto il periodo (monitor_report_complete).');

            return null;
        }

        $timezoneName = $decoded['timezone'] ?? null;
        if (! \is_string($timezoneName) || ! \in_array($timezoneName, DateTimeZone::listIdentifiers(), true)) {
            $this->error('Il fuso del periodo non e valido.');

            return null;
        }
        $timezone = new DateTimeZone($timezoneName);

        $periodStart = $this->instant($decoded['period_start'] ?? null);
        $periodEnd = $this->instant($decoded['period_end'] ?? null);
        $generatedAt = $this->instant($decoded['generated_at'] ?? null);
        if ($periodStart === null || $periodEnd === null || $generatedAt === null) {
            $this->error('Periodo e generazione devono essere orari ISO 8601 con fuso e precisione al secondo.');

            return null;
        }

        if ($generatedAt->getTimestamp() <= $periodEnd->getTimestamp()) {
            $this->error('Il periodo non era ancora chiuso alla generazione del report: nessuna percentuale dichiarabile.');

            return null;
        }

        if ($generatedAt->getTimestamp() > time()) {
            $this->error('Il report risulta generato nel futuro: un anno non ancora accaduto non si dichiara conforme.');

            return null;
        }

        // I confini definiscono il periodo contrattuale nel fuso dichiarato: un offset
        // diverso da quello del fuso a quell'istante (o un'ora di parete che nel fuso non
        // esiste) sposta il periodo senza dirlo. Intervalli e generazione possono invece
        // arrivare in UTC dal monitor: li' conta l'istante, non la parete.
        if (! $this->offsetMatchesTimezone($decoded['period_start'] ?? null, $periodStart, $timezone)
            || ! $this->offsetMatchesTimezone($decoded['period_end'] ?? null, $periodEnd, $timezone)) {
            $this->error('I confini del periodo non sono coerenti col fuso dichiarato: nessuna conformita annuale dichiarabile.');

            return null;
        }

        // REQ-29 su base annua, metodo: 12 mesi contrattuali. Un periodo piu' corto (o piu'
        // lungo) non produce un esito di conformita' annuale, anche se la percentuale torna.
        $periodStartInTimezone = $periodStart->setTimezone($timezone);
        // D28 (#167): clamp a fine mese, `+12 months` da 29 feb trabocca
        // a 1 mar e allungava il periodo annuale di un giorno.
        $expectedEnd = self::addMonthsClamped($periodStartInTimezone, 12);
        if ($expectedEnd->getTimestamp() !== $periodEnd->getTimestamp()) {
            $this->error('Il periodo non e di dodici mesi di calendario nel fuso dichiarato: nessuna conformita annuale dichiarabile.');

            return null;
        }

        $downtime = $this->downtimeIntervals($decoded['downtime_intervals'] ?? null);
        $maintenance = $this->maintenanceWindows($decoded['maintenance_windows'] ?? null);
        if ($downtime === null || $maintenance === null) {
            return null;
        }

        foreach ([...$downtime, ...$maintenance] as $interval) {
            if ($interval['end']->getTimestamp() <= $periodStart->getTimestamp()
                || $interval['start']->getTimestamp() >= $periodEnd->getTimestamp()) {
                $this->error('Un intervallo cade interamente fuori dal periodo: il report non e coerente col periodo dichiarato.');

                return null;
            }
        }

        return [
            // Il giorno di calendario della penale si conta nel fuso dichiarato del periodo.
            'period_start' => $periodStart->setTimezone($timezone),
            'period_end' => $periodEnd->setTimezone($timezone),
            'generated_at' => $generatedAt->setTimezone($timezone),
            'timezone' => $timezoneName,
            'downtime_intervals' => $downtime,
            'maintenance_windows' => $maintenance,
        ];
    }

    /** Aggiunta di mesi con clamp a fine mese (D28 #167): mai trabocco nel mese dopo. */
    private static function addMonthsClamped(DateTimeImmutable $date, int $months): DateTimeImmutable
    {
        $target = $date->modify('first day of this month')->modify('+'.$months.' months');
        $day = min((int) $date->format('d'), (int) $target->format('t'));

        return $target->setDate((int) $target->format('Y'), (int) $target->format('m'), $day);
    }

    /**
     * Riferimento di registro segnaposto, anche composto (`TODO-123`,
     * `da compilare`, fullwidth): contiene lettere ma non registra niente.
     * D36 (#167): anche sole cifre («0», «12345») e negazioni («non
     * registrato», «assente», «n.d.») non registrano niente.
     */
    private static function isPlaceholderReference(string $reference): bool
    {
        if (preg_match('/[\\p{L}\\p{N}]/u', $reference) !== 1) {
            return true;
        }
        // D36 (#167): sole cifre non sono un riferimento di registro.
        if (preg_match('/\\p{L}/u', $reference) !== 1) {
            return true;
        }
        $normalized = $reference;
        if (class_exists(\Normalizer::class)) {
            $unicode = \Normalizer::normalize($normalized, \Normalizer::FORM_KC);
            $normalized = \is_string($unicode) && $unicode !== '' ? $unicode : $normalized;
        }
        // Cluster AN: zero-width, accenti combinanti e omoglifi cirillici
        // dentro «todo» non lo rendono un riferimento vero.
        $normalized = strtr($normalized, [
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o', "\u{0440}" => 'p',
            "\u{0441}" => 'c', "\u{0445}" => 'x', "\u{0443}" => 'y', "\u{0456}" => 'i',
            "\u{0410}" => 'A', "\u{0415}" => 'E', "\u{041E}" => 'O', "\u{0420}" => 'P',
            "\u{0421}" => 'C', "\u{0425}" => 'X', "\u{0423}" => 'Y', "\u{0406}" => 'I',
            // Cluster BD: cirillico te e omoglifi greci.
            "\u{0442}" => 't', "\u{0422}" => 'T',
            "\u{03BF}" => 'o', "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03C1}" => 'p',
            "\u{03C7}" => 'x', "\u{03C5}" => 'y', "\u{03B9}" => 'i', "\u{03BA}" => 'k',
            "\u{03BD}" => 'v', "\u{03C4}" => 't', "\u{039F}" => 'O', "\u{0391}" => 'A',
        ]);
        if (class_exists(\Normalizer::class)) {
            $decomposed = \Normalizer::normalize($normalized, \Normalizer::FORM_KD);
            $normalized = \is_string($decomposed) && $decomposed !== '' ? $decomposed : $normalized;
        }
        try {
            $normalized = preg_replace('/[\\p{Cf}\\p{M}]/u', '', $normalized);
        } catch (\Throwable) {
            // Riferimento non UTF-8: resta com'e', lo giudicano i token sotto.
        }
        $normalized = mb_strtolower(trim($normalized));
        // Cluster BD: da-registrare/in_attesa sono le stesse frasi con spazio.
        // D93 (#167): ogni separatore equivalente (punto, barra, due
        // punti, tab, spazi multipli) e' lo stesso spazio nelle frasi
        // segnaposto: «da.registrare» non registra piu' di «da
        // registrare». La barra resta per «n/a»; «n.d.» diventa «n d»,
        // riconosciuto dalla negazione sotto.
        $normalized = preg_replace('/[^\\p{L}\\p{N}\/]+/u', ' ', $normalized) ?? $normalized;
        // D93 (#167): anche la barra e' un separatore («da/registrare»),
        // tranne in «n/a» che resta riconosciuta come tale.
        $normalized = preg_replace('/\/(?!a(?:\s|$))/u', ' ', $normalized) ?? $normalized;
        $normalized = trim($normalized);
        if (str_contains($normalized, 'placeholder')
            || str_contains($normalized, 'da compilare')
            || str_contains($normalized, 'da definire')
            || str_contains($normalized, 'da assegnare')
            || str_contains($normalized, 'da completare')
            || str_contains($normalized, 'da registrare')
            // D65 (#167): «da effettuare/annotare/inserire», «in fase/
            // via di registrazione» e le forme inglesi pending/
            // awaiting/to be registered dichiarano la stessa assenza.
            || str_contains($normalized, 'da effettuare')
            || str_contains($normalized, 'da annotare')
            || str_contains($normalized, 'da inserire')
            || str_contains($normalized, 'in fase di registrazione')
            || str_contains($normalized, 'in via di registrazione')
            || str_contains($normalized, 'pending registration')
            || str_contains($normalized, 'registration pending')
            || str_contains($normalized, 'awaiting registration')
            || str_contains($normalized, 'to be registered')
            // D79 (#167): «da fare/eseguire/formalizzare/protocollare/
            // archiviare/comunicare/fornire/indicare», «in preparazione/
            // elaborazione/approvazione/definizione» e le negazioni
            // inglesi dichiarano la stessa registrazione assente.
            || str_contains($normalized, 'da fare')
            || str_contains($normalized, 'da eseguire')
            || str_contains($normalized, 'da formalizzare')
            || str_contains($normalized, 'da protocollare')
            || str_contains($normalized, 'da archiviare')
            || str_contains($normalized, 'da comunicare')
            || str_contains($normalized, 'da fornire')
            || str_contains($normalized, 'da indicare')
            || str_contains($normalized, 'in preparazione')
            || str_contains($normalized, 'in elaborazione')
            || str_contains($normalized, 'in approvazione')
            || str_contains($normalized, 'in definizione')
            || str_contains($normalized, 'not yet registered')
            || str_contains($normalized, 'unregistered')
            || str_contains($normalized, 'no registration')
            || str_contains($normalized, 'registration missing')
            || str_contains($normalized, 'registration absent')
            || str_contains($normalized, 'registration unknown')
            // D93 (#167): «da creare/aprire/produrre/redigere/
            // sottoscrivere/firmare/validare/confermare/approvare/
            // presentare/inviare/trasmettere/caricare/salvare» e le
            // forme inglesi cancelled/revoked/rejected/withdrawn/
            // deleted/expired/invalid/incomplete, draft e to be
            // filed/submitted/created/completed/done, forthcoming/
            // planned/scheduled dichiarano la stessa assenza.
            || str_contains($normalized, 'da creare')
            || str_contains($normalized, 'da aprire')
            || str_contains($normalized, 'da produrre')
            || str_contains($normalized, 'da redigere')
            || str_contains($normalized, 'da sottoscrivere')
            || str_contains($normalized, 'da firmare')
            || str_contains($normalized, 'da validare')
            || str_contains($normalized, 'da confermare')
            || str_contains($normalized, 'da approvare')
            || str_contains($normalized, 'da presentare')
            || str_contains($normalized, 'da inviare')
            || str_contains($normalized, 'da trasmettere')
            || str_contains($normalized, 'da caricare')
            || str_contains($normalized, 'da salvare')
            || str_contains($normalized, 'registration cancelled')
            || str_contains($normalized, 'registration canceled')
            || str_contains($normalized, 'registration revoked')
            || str_contains($normalized, 'registration rejected')
            || str_contains($normalized, 'registration withdrawn')
            || str_contains($normalized, 'registration deleted')
            || str_contains($normalized, 'registration expired')
            || str_contains($normalized, 'registration invalid')
            || str_contains($normalized, 'registration incomplete')
            || str_contains($normalized, 'cancelled registration')
            || str_contains($normalized, 'draft registration')
            || str_contains($normalized, 'registration draft')
            || str_contains($normalized, 'to be filed')
            || str_contains($normalized, 'to be submitted')
            || str_contains($normalized, 'to be created')
            || str_contains($normalized, 'to be completed')
            || str_contains($normalized, 'to be done')
            || str_contains($normalized, 'registration forthcoming')
            || str_contains($normalized, 'registration planned')
            || str_contains($normalized, 'registration scheduled')
            // D102 (#167): not/never registered, forme rovesciate
            // (revoked/rejected/expired registration), da emettere/
            // generare/rilasciare/ottenere/richiedere/predisporre e
            // outstanding/awaited/to follow/overdue/unfiled
            // dichiarano la stessa registrazione assente.
            || str_contains($normalized, 'not registered')
            || str_contains($normalized, 'never registered')
            || str_contains($normalized, 'not filed')
            || str_contains($normalized, 'revoked registration')
            || str_contains($normalized, 'rejected registration')
            || str_contains($normalized, 'expired registration')
            || str_contains($normalized, 'invalid registration')
            || str_contains($normalized, 'incomplete registration')
            || str_contains($normalized, 'withdrawn registration')
            || str_contains($normalized, 'deleted registration')
            || str_contains($normalized, 'da emettere')
            || str_contains($normalized, 'da generare')
            || str_contains($normalized, 'da rilasciare')
            || str_contains($normalized, 'da ottenere')
            || str_contains($normalized, 'da richiedere')
            || str_contains($normalized, 'da predisporre')
            || str_contains($normalized, 'da preparare')
            || str_contains($normalized, 'da recuperare')
            || str_contains($normalized, 'da cercare')
            || str_contains($normalized, 'registration outstanding')
            || str_contains($normalized, 'registration awaited')
            || str_contains($normalized, 'registration to follow')
            || str_contains($normalized, 'registration overdue')
            || str_contains($normalized, 'registration unfiled')
            || str_contains($normalized, 'in attesa')
            || preg_match('/(^|[^\\p{L}\\p{N}])n\\/a([^\\p{L}\\p{N}]|$)/u', $normalized) === 1) {
            return true;
        }
        /** @var list<string> $tokens */
        $tokens = preg_split('/[^\\p{L}\\p{N}]+/u', $normalized) ?: [];
        // Cluster BD: prova2026/todo123 (cifre concatenate) e t0d0/pr0va
        // (leetspeak) sono lo stesso segnaposto con separatore.
        $tokens = array_map(static function (string $token): string {
            if (preg_match('/^\d+$/', $token) === 1) {
                return '';
            }
            $leet = ['0' => 'o', '1' => 'i', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't'];
            $stripped = preg_replace('/\d+$/', '', $token) ?? $token;
            $formA = strtr($stripped, $leet);
            $formB = preg_replace('/\d+$/', '', strtr($token, $leet)) ?? $token;
            $known = ['todo', 'tbd', 'xxx', 'placeholder', 'test', 'changeme', 'prova', 'esempio', 'bozza', 'demo', 'pending', 'dummy', 'fake', 'mock', 'sample'];

            return \in_array($formB, $known, true) && ! \in_array($formA, $known, true) ? $formB : $formA;
        }, $tokens);
        // D36/D51 (#167): la negazione dichiara che la registrazione
        // non c'e', in ogni genere e numero: «non registrato»,
        // «assente/assenti», «sconosciuta», «ignota», «mancanti»,
        // «anonima», «inesistente», «vuota», «n.d.» non escludono.
        // D60 (#167): anche «senza riferimento», «privo/sprovvista di
        // registrazione», «manca la registrazione», «nessune
        // registrazioni», «registrazione pendente» e «in corso di
        // registrazione» dichiarano che la registrazione non c'e'
        // (ancora): escludevano il fermo come un riferimento vero.
        // D65 (#167): anche «registrazione rinviata/rimandata/
        // provvisoria/futura/sospesa» e «riferimento provvisorio»:
        // una registrazione non definitiva non esclude il fermo.
        // D79 (#167): anche annullata/revocata/cancellata/respinta/
        // decaduta/posticipata/differita/invalidata/scaduta: una
        // registrazione annullata non esclude niente.
        // D93 (#167): anche rifiutata/rigettata/ritirata/eliminata/
        // rimossa/incompleta/parziale/inefficace/nulla e «n d» (ex
        // «n.d.» dopo la normalizzazione dei separatori).
        if (preg_match('/(^|[^\\p{L}\\p{N}])(non|mai|senza|nessun[oaie]?|assent[ei]|mancant[ei]|manca|mancano|sconosciut[oaie]|ignot[oaie]|anonim[oaie]|inesistent[ei]|vuot[oaie]|irreperibil[ei]|priv[oaie]|sprovvist[oaie]|pendent[ei]|rinviat[oaie]|rimandat[oaie]|provvisori[oaie]|futur[oaie]|sospes[oaie]|annullat[oaie]|revocat[oaie]|cancellat[oaie]|respint[oaie]|decadut[oaie]|posticipat[oaie]|differit[oaie]|invalidat[oaie]|scadut[oaie]|rifiutat[oaie]|rigettat[oaie]|ritirat[oaie]|eliminat[oaie]|rimoss[oaie]|incomplet[oaie]|parzial[ei]|inefficac[ei]|null[oaie]|in corso|n d|n\\.\\s?d\\.?)([^\\p{L}\\p{N}]|$)/u', $normalized) === 1) {
            return true;
        }
        foreach ($tokens as $token) {
            if (\in_array($token, ['todo', 'tbd', 'tbc', 'tba', 'wip', 'unknown', 'missing', 'unavailable', 'xxx', 'placeholder', 'test', 'changeme', 'none', 'null', 'na', 'nd'], true)
                || preg_match('/^x{2,}$/', $token) === 1) {
                return true;
            }
        }
        // Segnaposto italiani composti (prova-2026, bozza-1): segnaposto solo
        // se ogni token alfabetico lo e'; «registro ... prova» resta vero.
        $alphaTokens = array_filter($tokens, static fn (mixed $token): bool => \is_string($token) && preg_match('/\\p{L}/u', $token) === 1);
        if ($alphaTokens !== []) {
            $placeholderTokens = ['prova', 'esempio', 'bozza', 'demo', 'fittizio', 'fittizia', 'simulazione', 'segnaposto', 'temporaneo', 'temporanea', 'pending', 'dummy', 'fake', 'mock', 'sample', 'attesa', 'registrare', 'draft'];
            $allPlaceholder = true;
            foreach ($alphaTokens as $token) {
                if (! \in_array($token, $placeholderTokens, true)) {
                    $allPlaceholder = false;
                    break;
                }
            }
            if ($allPlaceholder) {
                return true;
            }
        }

        return false;
    }

    /**
     * Chiavi duplicate in un oggetto JSON, a qualunque profondita': `json_decode` terrebbe
     * l'ultima occorrenza in silenzio. Il JSON e' gia' stato validato da `json_decode`, qui
     * si scandiscono solo le stringhe: una stringa seguita da `:` e' una chiave dell'oggetto
     * corrente, e le chiavi si confrontano decodificate (`\u0061` e' `a`).
     */
    private function hasDuplicateJsonKeys(string $json): bool
    {
        /** @var list<array<string, true>|null> $stack */
        $stack = [];
        $length = \strlen($json);
        $i = 0;

        while ($i < $length) {
            $char = $json[$i];

            if ($char === '{') {
                $stack[] = [];
                $i++;

                continue;
            }

            if ($char === '[') {
                $stack[] = null;
                $i++;

                continue;
            }

            if ($char === '}' || $char === ']') {
                array_pop($stack);
                $i++;

                continue;
            }

            if ($char !== '"') {
                $i++;

                continue;
            }

            $start = $i;
            $i++;
            while ($i < $length) {
                if ($json[$i] === '\\') {
                    $i += 2;

                    continue;
                }
                if ($json[$i] === '"') {
                    $i++;

                    break;
                }
                $i++;
            }

            $next = $i;
            while ($next < $length && ctype_space($json[$next])) {
                $next++;
            }

            if ($next < $length && $json[$next] === ':' && $stack !== []) {
                $top = \count($stack) - 1;
                if ($stack[$top] !== null) {
                    try {
                        $key = json_decode(substr($json, $start, $i - $start), true, 512, JSON_THROW_ON_ERROR);
                    } catch (\Throwable) {
                        return true;
                    }
                    if (! \is_string($key) || isset($stack[$top][$key])) {
                        return true;
                    }
                    $stack[$top][$key] = true;
                }
            }
        }

        return false;
    }

    private function instant(mixed $value): ?DateTimeImmutable
    {
        if (! \is_string($value)
            || preg_match('/^\d{4}-\d{2}-\d{2}T([01]\d|2[0-3]):[0-5]\d:[0-5]\d(Z|[+-](0\d|1[0-4]):[0-5]\d)$/', $value) !== 1) {
            return null;
        }

        if (! $this->isRealWorldOffset($value)) {
            return null;
        }

        try {
            $instant = new SafeDateTimeImmutable($value);
        } catch (\Throwable) {
            return null;
        }

        // Date impossibili (31 febbraio) PHP le sposta in silenzio: il giro di andata e ritorno
        // deve restituire la stessa data dichiarata.
        $declaredDate = substr($value, 0, 10);
        $roundTrip = str_ends_with($value, 'Z')
            ? $instant->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d')
            : $instant->format('Y-m-d');

        return $roundTrip === $declaredDate ? $instant : null;
    }

    /**
     * L'offset dichiarato deve esistere nel mondo reale: fra -12:00 e +14:00, a quarti
     * d'ora. `+14:59` o `-14:00` non sono fusi, sono alias che spostano l'istante senza
     * che la data dichiarata se ne accorga; `-00:00` in RFC 3339 vuol dire «offset
     * ignoto», non UTC.
     */
    private function isRealWorldOffset(string $value): bool
    {
        if (str_ends_with($value, 'Z')) {
            return true;
        }

        $offset = substr($value, -6);
        if ($offset === '-00:00' || preg_match('/^([+-])(\d{2}):(\d{2})$/', $offset, $matches) !== 1
            || ! isset($matches[1], $matches[2], $matches[3])) {
            return false;
        }

        $minutes = (int) $matches[3];
        $total = ((int) $matches[2] * 60 + $minutes) * ($matches[1] === '-' ? -1 : 1);

        return \in_array($minutes, [0, 15, 30, 45], true) && $total >= -720 && $total <= 840;
    }

    private function offsetMatchesTimezone(mixed $declared, DateTimeImmutable $instant, DateTimeZone $timezone): bool
    {
        if (! \is_string($declared)) {
            return false;
        }

        $declaredOffset = str_ends_with($declared, 'Z') ? '+00:00' : substr($declared, -6);

        return $declaredOffset === $instant->setTimezone($timezone)->format('P');
    }

    /**
     * La distinzione oggetto/elenco che `json_decode` associativo perde: il report e le
     * finestre sono oggetti, `downtime_intervals` e `maintenance_windows` sono elenchi.
     * Un `{"0": {...}}` non e' un elenco e un `{}` non e' un elenco vuoto.
     */
    private function hasDeclaredJsonShape(string $raw): bool
    {
        try {
            $shape = json_decode($raw, false, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            return false;
        }

        if (! $shape instanceof \stdClass
            || ! \is_array($shape->downtime_intervals ?? null)
            || ! \is_array($shape->maintenance_windows ?? null)) {
            return false;
        }

        foreach ([...$shape->downtime_intervals, ...$shape->maintenance_windows] as $interval) {
            if (! $interval instanceof \stdClass) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return ?list<array{start: DateTimeImmutable, end: DateTimeImmutable}>
     */
    private function downtimeIntervals(mixed $value): ?array
    {
        if (! \is_array($value) || ! array_is_list($value)) {
            $this->error('downtime_intervals deve essere un elenco di intervalli.');

            return null;
        }

        $intervals = [];
        foreach ($value as $interval) {
            if (! \is_array($interval) || array_is_list($interval)) {
                $this->error('Ogni intervallo di fermo deve essere un oggetto con start ed end.');

                return null;
            }
            $keys = array_keys($interval);
            sort($keys);
            $start = $this->instant($interval['start'] ?? null);
            $end = $this->instant($interval['end'] ?? null);
            if ($keys !== ['end', 'start'] || $start === null || $end === null) {
                $this->error('Ogni intervallo di fermo deve avere esattamente start ed end ISO 8601 con fuso.');

                return null;
            }
            $intervals[] = ['start' => $start, 'end' => $end];
        }

        return $intervals;
    }

    /**
     * @return ?list<array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}>
     */
    private function maintenanceWindows(mixed $value): ?array
    {
        if (! \is_array($value) || ! array_is_list($value)) {
            $this->error('maintenance_windows deve essere un elenco di finestre.');

            return null;
        }

        $windows = [];
        foreach ($value as $window) {
            if (! \is_array($window) || array_is_list($window)) {
                $this->error('Ogni finestra di manutenzione deve essere un oggetto.');

                return null;
            }
            $keys = array_keys($window);
            sort($keys);
            $expected = ['communicated_at', 'end', 'registered', 'registration_reference', 'start'];
            sort($expected);
            $start = $this->instant($window['start'] ?? null);
            $end = $this->instant($window['end'] ?? null);
            $communicatedAt = ($window['communicated_at'] ?? null) === null
                ? null
                : $this->instant($window['communicated_at']);
            $registered = $window['registered'] ?? null;
            $reference = $window['registration_reference'] ?? null;

            if ($keys !== $expected || $start === null || $end === null
                || (($window['communicated_at'] ?? null) !== null && $communicatedAt === null)
                || ! \is_bool($registered)
                || ! \is_string($reference)
                || ($registered && self::isPlaceholderReference($reference))) {
                $this->error('Ogni finestra deve dichiarare start, end, communicated_at, registered e, se registrata, il riferimento del registro.');

                return null;
            }

            $windows[] = [
                'start' => $start,
                'end' => $end,
                'communicated_at' => $communicatedAt,
                'registered' => $registered,
            ];
        }

        return $windows;
    }
}
