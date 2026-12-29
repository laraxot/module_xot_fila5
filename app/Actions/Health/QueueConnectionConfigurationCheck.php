<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

/**
 * Controllo di salute: in produzione la coda predefinita non e' `sync` (#1310).
 *
 * Con `sync` il lavoro accodato si esegue dentro la richiesta: il recupero password torna a durare di piu' per gli
 * indirizzi che hanno un account, e la durata li rivela. `QueueCheck` con `sync` non viene registrato (nessun worker
 * puo' dare il battito), quindi senza questo controllo `/health` resta verde. E' un avviso, non un errore: il sito
 * funziona, e un monitor che lo spegnesse farebbe piu' danno.
 */
final class QueueConnectionConfigurationCheck extends Check
{
    public function run(): Result
    {
        $result = Result::make();

        if (! app()->isProduction()) {
            return $result->shortSummary('non produzione')->ok();
        }

        $connection = config('queue.default');
        $driver = \is_string($connection) ? config("queue.connections.{$connection}.driver", $connection) : null;
        if ($driver !== 'sync') {
            return $result->shortSummary('ok')->ok();
        }

        return $result->shortSummary('coda sync')->warning('La coda predefinita e\' sync: i lavori girano dentro la richiesta e la durata del recupero password rivela gli account (QUEUE_CONNECTION=database o redis, con un worker attivo).');
    }
}
