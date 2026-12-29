<?php

declare(strict_types=1);

namespace Modules\Xot\Logging;

use Safe\Exceptions\UrlException;

use function Safe\parse_url;
use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Politica fail-closed per l'error tracking esterno (Sentry/GlitchTip,
 * protocollo DSN dell'SDK sentry/sentry-laravel).
 *
 * Il collettore resta spento finche' non sono vere TUTTE le condizioni:
 * attivazione esplicita da ambiente (ERROR_TRACKING_ENABLED=true), DSN
 * https valido solo da ambiente e host del DSN in allowlist esplicita
 * (ERROR_TRACKING_ALLOWED_HOSTS). Senza una delle tre, config/sentry.php
 * espone dsn=null, il service provider dell'SDK non registra listener ne'
 * middleware e nessun evento lascia l'applicazione. Stesso principio gia'
 * applicato al controllo Flare in GetHealthChecksAction.
 *
 * Questa classe non invia nulla e non dipende dall'SDK: decide se si puo'
 * inviare e ripulisce il payload. L'adattatore SentryBeforeSend la applica
 * agli oggetti Event/Breadcrumb dell'SDK prima di ogni invio.
 *
 * Mai loggare o esporre il DSN intero: contiene la chiave pubblica del
 * progetto. Per diagnostica si espone solo l'host (dsnHost()).
 */
final class ErrorTrackingPolicy
{
    public const string MASK = '[redatto]';

    /** Sezioni rimosse per intero dal payload, a qualunque profondita'. */
    private const array DROP_KEYS = [
        'user', 'request', 'cookies', 'cookie', 'headers', 'header',
        'query_string', 'query', 'body', 'form', 'files', 'server_name',
        'ip_address', 'username', 'email', 'phone', 'fiscal_code',
        'codice_fiscale',
    ];

    private const string SENSITIVE_KEY = '/(password|passwd|secret|token|authorization|cookie|session|dsn|webhook|api[_-]?key|otp|two[_-]?factor|remember|signature|private[_-]?key|client[_-]?secret|credit[_-]?card|iban|cvv)/i';

    /** @var list<array{0: string, 1: string}> */
    private const array VALUE_PATTERNS = [
        ['/AIza[0-9A-Za-z_-]{20,}/', self::MASK],
        ['/\bBearer\s+[A-Za-z0-9._~+\/=-]+/i', 'Bearer '.self::MASK],
        // JWT (token Passport/OAuth incollati in messaggi o URL).
        ['/\beyJ[A-Za-z0-9_-]{10,}\.[A-Za-z0-9_-]{10,}\.[A-Za-z0-9_-]{10,}\b/', self::MASK],
        ['/\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}\b/', self::MASK],
        ['/\b[A-Z]{6}\d{2}[A-EHLMPR-T]\d{2}[A-Z]\d{3}[A-Z]\b/i', self::MASK],
        ['/(?<!\d)(?:\+39[\s.-]?)?3\d{2}[\s.-]?\d{6,7}(?!\d)/', self::MASK],
        // Cookie e sessioni dentro una stringa (header, URL, messaggio).
        ['/\b(?:laravel_session|xsrf-token|session_id|sessionid|phpsessid|cookie)\s*=\s*[^;\s&]+/i', self::MASK],
        // Parametri sensibili in query string.
        ['/([?&](?:token|api[_-]?key|secret|password|signature|dsn|code|otp)=)[^&\s]+/i', '$1'.self::MASK],
        // Credenziali incorporate in URL e DSN incollato in un messaggio.
        ['#\b[a-z][a-z0-9+.-]*://[^\s/@:]+:[^\s/@]+@#i', self::MASK.'@'],
        ['#\bhttps://[a-f0-9]{16,}@[a-z0-9.-]+#i', self::MASK],
    ];

    /** @var list<string> */
    private readonly array $allowedHosts;

    /**
     * @param  list<string>  $allowedHosts  host ammessi per il DSN, senza schema
     */
    public function __construct(
        private readonly bool $explicitlyEnabled,
        private readonly ?string $dsn,
        array $allowedHosts,
        private readonly int $retentionDays = 30,
    ) {
        $this->allowedHosts = array_values(array_filter(array_map(
            static fn (string $host): string => strtolower(trim($host)),
            $allowedHosts,
        )));
    }

    /**
     * Costruisce la policy dai valori di config/error_tracking.php,
     * tollerando tipi inattesi da ambiente: qualunque dubbio = spento.
     *
     * @param  array<string, mixed>  $config
     */
    public static function fromConfig(array $config): self
    {
        $enabled = $config['enabled'] ?? false;
        $dsn = $config['dsn'] ?? null;
        $hosts = $config['allowed_hosts'] ?? [];
        $retention = $config['retention_days'] ?? 30;

        return new self(
            $enabled === true,
            is_string($dsn) && trim($dsn) !== '' ? trim($dsn) : null,
            is_array($hosts) ? array_values(array_filter($hosts, 'is_string')) : [],
            is_int($retention) ? $retention : 0,
        );
    }

    public function enabled(): bool
    {
        $host = $this->dsnHost();

        return $this->explicitlyEnabled
            && $this->retentionDays > 0
            && $host !== null
            && in_array($host, $this->allowedHosts, true);
    }

    /** Solo l'host del DSN, mai la chiave. Null se il DSN non e' valido. */
    public function dsnHost(): ?string
    {
        if ($this->dsn === null || trim($this->dsn) === '') {
            return null;
        }

        try {
            $parts = parse_url(trim($this->dsn));
        } catch (UrlException) {
            return null;
        }

        if (! is_array($parts)
            || ($parts['scheme'] ?? null) !== 'https'
            || ! isset($parts['host'], $parts['user'], $parts['path'])
            || $parts['user'] === ''
            || isset($parts['pass'])
            || preg_match('#^/\d+$#', $parts['path']) !== 1
        ) {
            return null;
        }

        return strtolower($parts['host']);
    }

    public function retentionDays(): int
    {
        return $this->retentionDays;
    }

    /**
     * Ripulisce un payload evento prima dell'invio: rimuove le sezioni con
     * dati personali (user/request/cookie/header/body/query), maschera
     * chiavi sensibili e valori riconoscibili (email, codice fiscale,
     * telefono, bearer, JWT, DSN) a qualunque profondita'. Stesse regole
     * del RedactSensitiveContextProcessor dei log (story 6217).
     *
     * @param  array<array-key, mixed>  $payload
     * @return array<array-key, mixed>
     */
    public function scrub(array $payload): array
    {
        $clean = [];

        foreach ($payload as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), self::DROP_KEYS, true)) {
                continue;
            }

            if (is_string($key) && preg_match(self::SENSITIVE_KEY, $key) === 1) {
                $clean[$key] = self::MASK;
            } elseif (is_array($value)) {
                $clean[$key] = $this->scrub($value);
            } elseif (is_string($value)) {
                $clean[$key] = $this->scrubString($value);
            } elseif (is_scalar($value) || $value === null) {
                $clean[$key] = $value;
            } else {
                // Oggetti e risorse non sono mai serializzati verso il collettore.
                $clean[$key] = self::MASK;
            }
        }

        return $clean;
    }

    public function scrubString(string $value): string
    {
        foreach (self::VALUE_PATTERNS as [$pattern, $replacement]) {
            $value = preg_replace($pattern, $replacement, $value);
        }

        return $value;
    }

    /** URL senza query ne' frammento: la query puo' contenere token e PII. */
    public function scrubUrl(string $url): string
    {
        try {
            $parts = parse_url($url);
        } catch (UrlException) {
            return self::MASK;
        }

        if (! is_array($parts) || ! isset($parts['host'])) {
            return self::MASK;
        }

        $scheme = $parts['scheme'] ?? 'https';
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';
        $path = $parts['path'] ?? '/';

        return $this->scrubString($scheme.'://'.$parts['host'].$port.$path);
    }
}
