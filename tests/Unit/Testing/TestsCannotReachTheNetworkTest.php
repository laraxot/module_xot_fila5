<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use Safe\Exceptions\CurlException;

use function Safe\curl_exec;
use function Safe\curl_init;
use function Safe\curl_setopt;

/*
 * I test non devono poter spedire SMS o messaggi Telegram veri: `phpunit.xml` manda ogni richiesta HTTP del processo a
 * un proxy su una porta chiusa (#1313). Il nome `.invalid` non esiste (RFC 2606): senza il blocco il test fallisce
 * comunque senza contattare nessuno, perche' l'errore sarebbe di risoluzione del nome e non di connessione al proxy.
 */

test('a Guzzle client created outside the Http facade is stopped', function (): void {
    expect(fn () => (new Client(['timeout' => 2]))->get('https://fornitore-sms.invalid'))
        ->toThrow(ConnectException::class, '127.0.0.1');
});

test('a plain cURL request is stopped', function (): void {
    $handle = curl_init('https://fornitore-sms.invalid');
    curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($handle, CURLOPT_TIMEOUT, 2);

    expect(fn () => curl_exec($handle))->toThrow(CurlException::class, '127.0.0.1');
});
