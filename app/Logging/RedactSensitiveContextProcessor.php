<?php

declare(strict_types=1);

namespace Modules\Xot\Logging;

use Illuminate\Log\Logger as IlluminateLogger;
use Monolog\LogRecord;

use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Error tracking privacy-safe (story 6217): prima che un log arrivi su disco o a
 * un collettore esterno (Sentry/Flare/slack/syslog), segreti e dati personali
 * nel contesto e nel messaggio vengono mascherati.
 *
 * Doppio uso, come vuole Laravel: come `tap` riceve il logger e si registra come
 * processor Monolog; come processor riceve il LogRecord e lo restituisce redatto.
 *
 * Non redige gli identificativi tecnici (id utente, id richiesta): servono a
 * correlare l'errore e non sono segreti. Redige invece chiavi sensibili a
 * qualunque profondita' e, nelle stringhe, chiavi Google, bearer token, email,
 * codice fiscale e numeri di telefono italiani.
 */
final class RedactSensitiveContextProcessor
{
    private const string MASK = '[redatto]';

    private const string SENSITIVE_KEY = '/(password|passwd|secret|token|authorization|cookie|session|dsn|webhook|api[_-]?key|otp|two[_-]?factor|remember|signature|private[_-]?key|client[_-]?secret)/i';

    /** @var list<array{0: string, 1: string}> */
    private const array VALUE_PATTERNS = [
        ['/AIza[0-9A-Za-z_-]{20,}/', self::MASK],
        ['/\bBearer\s+[A-Za-z0-9._~+\/=-]+/i', 'Bearer '.self::MASK],
        ['/\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}\b/', self::MASK],
        ['/\b[A-Z]{6}\d{2}[A-EHLMPR-T]\d{2}[A-Z]\d{3}[A-Z]\b/i', self::MASK],
        ['/(?<!\d)(?:\+39[\s.-]?)?3\d{2}[\s.-]?\d{6,7}(?!\d)/', self::MASK],
        // Cookie e sessioni dentro una stringa (header, URL, messaggio di
        // errore): la chiave di contesto era gia' redatta, il valore no.
        ['/\b(?:laravel_session|xsrf-token|session_id|sessionid|phpsessid|cookie)\s*=\s*[^;\s&]+/i', self::MASK],
        // Parametri sensibili in query string e credenziali incorporate in URL/DSN.
        ['/([?&](?:token|api[_-]?key|secret|password|signature|dsn)=)[^&\s]+/i', '$1'.self::MASK],
        ['#\b[a-z][a-z0-9+.-]*://[^\s/@:]+:[^\s/@]+@#i', self::MASK.'@'],
        ['#\bhttps://[a-f0-9]{16,}@[a-z0-9.-]+#i', self::MASK],
    ];

    public function __invoke(mixed $record): mixed
    {
        if ($record instanceof IlluminateLogger) {
            $record->pushProcessor($this);

            return $record;
        }

        if (! $record instanceof LogRecord) {
            return $record;
        }

        return $record->with(
            message: $this->redactString($record->message),
            context: $this->redactArray($record->context),
            extra: $this->redactArray($record->extra),
        );
    }

    /**
     * @param  array<array-key, mixed>  $values
     * @return array<array-key, mixed>
     */
    private function redactArray(array $values): array
    {
        foreach ($values as $key => $value) {
            if (is_string($key) && preg_match(self::SENSITIVE_KEY, $key) === 1) {
                $values[$key] = self::MASK;
            } elseif (is_array($value)) {
                $values[$key] = $this->redactArray($value);
            } elseif (is_string($value)) {
                $values[$key] = $this->redactString($value);
            }
        }

        return $values;
    }

    private function redactString(string $value): string
    {
        foreach (self::VALUE_PATTERNS as [$pattern, $replacement]) {
            $value = preg_replace($pattern, $replacement, $value);
        }

        return $value;
    }
}
