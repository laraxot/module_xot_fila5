<?php

declare(strict_types=1);

use Modules\Xot\Logging\RedactSensitiveContextProcessor;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Guardia privacy error tracking (story 6217): ogni canale di log che scrive
 * su disco o invia a un collettore esterno deve mascherare segreti e dati
 * personali prima dell'uscita. Il canale Slack ne era privo: con
 * LOG_CHANNEL=slack (o slack nello stack) il contesto arrivava a un servizio
 * esterno senza redazione.
 *
 * Esclusi: `stack` (aggrega gli altri canali, gia' redatti), `null` (scarta)
 * ed `emergency` (fallback su file quando la configurazione e' rotta: Laravel
 * non gli applica i tap).
 */
test('ogni canale di log in uscita redige segreti e dati personali', function (): void {
    $channels = config('logging.channels');
    expect($channels)->toBeArray()->not->toBeEmpty();
    assert(is_array($channels));

    $excluded = ['stack', 'null', 'emergency'];

    foreach ($channels as $name => $channel) {
        if (in_array($name, $excluded, true) || ! is_array($channel)) {
            continue;
        }

        $guards = array_merge(
            is_array($channel['tap'] ?? null) ? $channel['tap'] : [],
            is_array($channel['processors'] ?? null) ? $channel['processors'] : [],
        );

        // `toContain()` e' variadico: un secondo argomento sarebbe un altro valore da cercare, non un messaggio.
        expect(in_array(RedactSensitiveContextProcessor::class, $guards, true))->toBeTrue("canale {$name} senza redazione");
    }
});
