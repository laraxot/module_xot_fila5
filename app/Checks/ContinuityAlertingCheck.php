<?php

declare(strict_types=1);

namespace Modules\Xot\Checks;

use Modules\Xot\Actions\Health\GetContinuityAlertingProblemsAction;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

/**
 * In produzione: gli avvisi di continuita' arrivano a qualcuno, e il backup non sta sul server che copre.
 *
 * REQ-29 e REQ-31/32 della gara Viveracqua (module_quaeris_fila5#167, #73). I tre valori stanno in
 * variabili d'ambiente del server, fuori dal repository: nessun test del codice puo' accorgersi che in
 * produzione sono rimasti quelli di esempio. L'unico posto da cui si vedono e' l'applicazione in
 * esecuzione, e per questo e' un health check e non un test.
 *
 * Il giudizio e' in `GetContinuityAlertingProblemsAction` (pura); qui si legge solo la configurazione.
 *
 * Fuori dalla produzione e' `ok`: in sviluppo `local` e un indirizzo di esempio sono la configurazione
 * giusta, e un check che fallisse sempre terrebbe `/health` a 503, togliendo al monitor esterno la
 * capacita' di distinguere un guasto da una configurazione che non lo riguarda.
 */
class ContinuityAlertingCheck extends Check
{
    public function run(): Result
    {
        $result = Result::make();

        if (! app()->environment('production')) {
            return $result->ok('Non applicabile: la configurazione di esempio vale solo in produzione.')
                ->shortSummary('fuori produzione');
        }

        // I primi due si passano **grezzi**: `mail.to` di Spatie Health e di laravel-backup accetta
        // sia una stringa sia un elenco, e ridurlo a stringa perderebbe proprio il secondo
        // destinatario, quello aggiunto perche' il primo non bastava. Il driver del disco e' invece
        // una stringa per contratto.
        $problemi = app(GetContinuityAlertingProblemsAction::class)->execute(
            config('health.notifications.mail.to'),
            config('backup.notifications.mail.to'),
            $this->stringaDiConfigurazione('filesystems.disks.backup.driver'),
        );

        if ($problemi === []) {
            return $result->ok('Avvisi recapitabili e backup fuori dal server.')->shortSummary('ok');
        }

        return $result
            ->failed(implode(' ', $problemi))
            ->shortSummary(\count($problemi).' da correggere')
            ->meta(['problemi' => $problemi]);
    }

    private function stringaDiConfigurazione(string $chiave): ?string
    {
        $valore = config($chiave);

        return \is_string($valore) ? $valore : null;
    }
}
