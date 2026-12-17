<?php

declare(strict_types=1);

namespace Modules\Xot\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Safe\Exceptions\JsonException;
use Safe\Exceptions\UrlException;
use Symfony\Component\HttpFoundation\Response;
use Webmozart\Assert\Assert;

use function Safe\mb_convert_encoding;
use function Safe\parse_url;
use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Middleware di sicurezza avanzato.
 *
 * Implementa multiple layer di sicurezza per proteggere
 * l'applicazione da attacchi comuni e migliorare la sicurezza.
 */
class SecurityMiddleware
{
    /** Richieste al minuto per IP (pagine, Livewire, API). */
    private const int DEFAULT_LIMIT = 300;

    /** Invii al minuto per IP verso indirizzi sensibili. */
    private const array STRICT_LIMITS = [
        'api/tickets/create' => 20,
        'api/tickets/search' => 50,
        'api/tickets' => 100,
        'auth/login' => 10,
        'auth/register' => 5,
        'password/reset' => 5,
        // Rotte Volt reali (dodicesimo giro #76): senza bucket stretto
        // gli invii a forgot/reset-password cadevano nel limite generico.
        'forgot-password' => 5,
        'reset-password' => 5,
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, \Closure $next): Response
    {
        // 1. Rate Limiting avanzato
        $this->applyAdvancedRateLimiting($request);

        // 2. Validazione input e CSRF PRIMA di eseguire la richiesta.
        // Eseguiti dopo $next() erano inutili come protezione (l'azione era già avvenuta)
        // e rompevano il login: Filament rigenera sessione e token CSRF all'accesso,
        // quindi il confronto a posteriori falliva sempre con 419 "Page Expired".
        // NON spostarli dopo $next(): vedi Modules/Xot/docs/wiki/decisions/security-middleware-csrf-order.md
        $this->validateInputs($request);
        $this->enhanceCSRFProtection($request);

        // 3. Headers di sicurezza
        $response = $next($request);
        Assert::isInstanceOf($response, Response::class);
        $this->addSecurityHeaders($response, $request);

        // 4. Logging sicurezza
        $this->logSecurityEvents($request, $response);

        return $response;
    }

    /**
     * Rate limiting per IP e per gruppo di indirizzi (finestra fissa di 60 secondi).
     *
     * Prima c'erano tre contatori che bloccavano il sito intero (ADR security-middleware-rate-limit):
     * - per IP su tutte le pagine, ma con il limite dell'indirizzo richiesto: dopo 5 pagine
     *   qualsiasi, la pagina di accesso (limite 5) rispondeva 429;
     * - per User-Agent e per indirizzo, condivisi tra tutti i visitatori: 5 accessi al minuto
     *   in tutto il mondo bastavano a bloccare il login per chiunque;
     * - `cache()->put(+1, 60)` rinnovava la scadenza a ogni richiesta: il blocco non finiva mai.
     */
    private function applyAdvancedRateLimiting(Request $request): void
    {
        $this->checkIPRateLimit($request->ip() ?? 'unknown', $request->path(), $request->isMethodSafe());
    }

    /**
     * Controlla rate limit per IP sul gruppo dell'indirizzo (login, registrazione, … o "default").
     * I limiti stretti valgono solo per gli invii (POST, PUT, …): aprire la pagina non conta.
     */
    private function checkIPRateLimit(string $ip, string $endpoint, bool $safeMethod = true): void
    {
        [$bucket, $limit] = $this->getRateLimitBucket($endpoint, $safeMethod);
        $key = "security:rate_limit:{$bucket}:{$ip}";

        if (RateLimiter::tooManyAttempts($key, $limit)) {
            Log::warning('Rate limit exceeded for IP', [
                'ip' => $ip,
                'endpoint' => self::safePath($endpoint),
                'bucket' => $bucket,
                'limit' => $limit,
            ]);

            abort(429, 'Too Many Requests');
        }

        RateLimiter::hit($key, 60);
    }

    /**
     * @return array{0: string, 1: int} gruppo e limite al minuto
     */
    private function getRateLimitBucket(string $endpoint, bool $safeMethod): array
    {
        if (! $safeMethod) {
            // Forma canonica del percorso (dodicesimo giro #76):
            // `AUTH/LOGIN`, `auth//login` e `auth/./login` sono lo
            // stesso invio sensibile e aggiravano il bucket stretto.
            // D75 (#76): forma canonica anche per backslash/slash
            // codificati, doppia codifica, slash fullwidth e
            // zero-width interni: stesso invio sensibile, stesso bucket.
            $normalized = strtolower(self::canonicalPathText($endpoint));
            $normalized = preg_replace('#/+#', '/', $normalized) ?? $normalized;
            $normalized = preg_replace('#(?:^|/)\./#', '/', $normalized) ?? $normalized;
            // D89 (#76): separatore equivalente fra le parti sensibili
            // (`auth-login`, `auth_login`, `auth.login`) e' lo stesso
            // invio: confronto anche sulla forma compatta senza
            // punteggiatura, come gia' per i marcatori di redazione.
            $compact = preg_replace('/[^a-z0-9]+/', '', $normalized) ?? $normalized;
            foreach (self::STRICT_LIMITS as $pattern => $limit) {
                $compactPattern = preg_replace('/[^a-z0-9]+/', '', $pattern) ?? $pattern;
                if (str_contains($normalized, $pattern) || str_contains($compact, $compactPattern)) {
                    return [$pattern, $limit];
                }
            }
        }

        return ['default', self::DEFAULT_LIMIT];
    }

    /**
     * Header di sicurezza: stanno in `SecurityHeadersMiddleware`, che li applica anche ai
     * pannelli e alle API dove questo middleware non puo' stare (module_quaeris_fila5#76).
     */
    private function addSecurityHeaders(Response $response, Request $request): void
    {
        SecurityHeadersMiddleware::apply($response, $request);
    }

    /**
     * Log eventi di sicurezza.
     */
    private function logSecurityEvents(Request $request, Response $response): void
    {
        // Mai session_id ne' URL completa nel log (quinto giro #76): chi
        // legge o esporta i log otterrebbe una sessione viva e i token
        // che viaggiano in query o nel percorso (reset password, link
        // firmati). Restano percorso ripulito, metodo, stato e IP.
        $securityData = [
            'ip' => $request->ip(),
            'user_agent' => self::safeUserAgent($request->userAgent()),
            'method' => $request->method(),
            'url' => self::safePath($request->path()),
            'route' => $request->route()?->getName(),
            'status_code' => $response->getStatusCode(),
            'timestamp' => now(),
            'user_id' => auth()->id(),
            'referer_host' => self::refererHost($request->header('referer')),
            // Settimo giro #76: header grezzi nel log sono forgiabili da
            // chiunque (attribuzione falsa, righe finte): restano solo
            // valori che sono davvero indirizzi IP.
            'x_forwarded_for' => self::safeIpList($request->header('x-forwarded-for')),
            'x_real_ip' => self::safeIpList($request->header('x-real-ip')),
        ];

        // Log solo eventi sospetti
        if ($this->isSuspiciousRequest($request)) {
            Log::warning('Suspicious request detected', $securityData);
        }

        // Log tentativi di accesso falliti
        if ($response->getStatusCode() === 401 || $response->getStatusCode() === 403) {
            Log::warning('Failed access attempt', $securityData);
        }

        // Log errori server
        if ($response->getStatusCode() >= 500) {
            Log::error('Server error', $securityData);
        }
    }

    /**
     * Verifica se la richiesta è sospetta.
     */
    private function isSuspiciousRequest(Request $request): bool
    {
        // Pattern sospetti negli URL
        $suspiciousPatterns = [
            '/\.\.\//',           // Directory traversal
            '/<script/i',         // XSS attempts
            '/union\s+select/i',  // SQL injection
            '/eval\s*\(/i',       // Code injection
            '/base64_decode/i',   // PHP code injection
            '/system\s*\(/i',     // Command injection
            '/exec\s*\(/i',       // Command injection
            '/shell_exec/i',      // Command injection
        ];

        $url = $request->fullUrl();
        $input = $request->all();

        // Settimo giro #76: Safe\json_encode su UTF-8 invalido lanciava
        // dopo la risposta e la trasformava in 500. Qui serve solo
        // cercare pattern: i byte invalidi si sostituiscono.
        try {
            $jsonInput = \Safe\json_encode($input, JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (JsonException) {
            $jsonInput = '';
        }
        foreach ($suspiciousPatterns as $pattern) {
            if (preg_match($pattern, $url) || preg_match($pattern, $jsonInput)) {
                return true;
            }
        }

        // User Agent sospetti
        $userAgent = $request->userAgent();
        $suspiciousUserAgents = [
            'sqlmap',
            'nikto',
            'nmap',
            'masscan',
            'zap',
            'burp',
            'w3af',
            'acunetix',
            'nessus',
            'openvas',
        ];

        foreach ($suspiciousUserAgents as $suspicious) {
            if ($userAgent !== null && stripos($userAgent, $suspicious) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Valida input avanzata.
     */
    private function validateInputs(Request $request): void
    {
        $inputs = $request->all();

        foreach ($inputs as $key => $value) {
            if ($value !== null && is_string($value)) {
                $this->validateStringInput($key, $value);
            } elseif (is_array($value)) {
                $this->validateArrayInput($key, $value);
            }
        }
    }

    /**
     * Valida input stringa.
     */
    private function validateStringInput(string $key, string $value): void
    {
        // Controlla lunghezza eccessiva
        if (strlen($value) > 10000) {
            Log::warning('Suspicious input length', [
                // D89 (#76): la chiave e' input attaccante, nel log va
                // ripulita come lo User-Agent (a-capo/invisibili/tetto).
                'key' => self::safeUserAgent($key),
                'length' => strlen($value),
            ]);
            abort(400, 'Input too long');
        }

        // Controlla caratteri sospetti
        $suspiciousChars = ['<', '>', '"', "'", '&', ';', '(', ')', '{', '}', '[', ']'];
        $suspiciousCount = 0;

        foreach ($suspiciousChars as $char) {
            $suspiciousCount += substr_count($value, $char);
        }

        if ($suspiciousCount > 10) {
            Log::warning('Suspicious input characters', [
                'key' => self::safeUserAgent($key),
                'suspicious_count' => $suspiciousCount,
            ]);
        }
    }

    /**
     * Valida input array.
     *
     * @param  array<array-key, mixed>  $value
     */
    private function validateArrayInput(string $key, array $value): void
    {
        // Controlla profondità array
        if ($this->getArrayDepth($value) > 10) {
            Log::warning('Suspicious array depth', [
                'key' => $key,
                'depth' => $this->getArrayDepth($value),
            ]);
            abort(400, 'Array too deep');
        }

        // Controlla dimensione array
        if (count($value) > 1000) {
            Log::warning('Suspicious array size', [
                'key' => $key,
                'size' => count($value),
            ]);
            abort(400, 'Array too large');
        }

        // Settimo giro #76: il tetto di lunghezza valeva solo per le
        // stringhe di primo livello; annidata in un array una stringa
        // enorme passava. La discesa e' limitata dalla profondita' sopra.
        foreach ($value as $nestedKey => $nested) {
            if (is_string($nested)) {
                $this->validateStringInput($key.'.'.$nestedKey, $nested);
            } elseif (is_array($nested)) {
                $this->validateArrayInput($key.'.'.$nestedKey, $nested);
            }
        }
    }

    /**
     * Ottieni profondità array.
     *
     * @param  array<array-key, mixed>  $array
     */
    private function getArrayDepth(array $array): int
    {
        $maxDepth = 1;

        foreach ($array as $value) {
            if (is_array($value)) {
                $depth = $this->getArrayDepth($value) + 1;
                if ($depth > $maxDepth) {
                    $maxDepth = $depth;
                }
            }
        }

        return $maxDepth;
    }

    /**
     * Migliora protezione CSRF.
     */
    private function enhanceCSRFProtection(Request $request): void
    {
        // Verifica token CSRF per richieste POST/PUT/DELETE
        if (in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH'])) {
            $token = $request->header('X-CSRF-TOKEN') ?: $request->input('_token');

            if (! $token || ! hash_equals(session()->token(), SafeStringCastAction::cast($token))) {
                Log::warning('CSRF token mismatch', [
                    'ip' => $request->ip(),
                    'method' => $request->method(),
                    'url' => self::safePath($request->path()),
                    'user_id' => auth()->id(),
                ]);

                abort(419, 'CSRF token mismatch');
            }
        }

        // Verifica referer per richieste sensibili
        if (in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH'])) {
            $referer = $request->header('referer');
            $host = $request->getHost();

            // Confronto esatto su scheme/host/porta, non sul prefisso:
            // `https://host.evil.example/` e `https://host@evil.example/`
            // iniziavano come `https://host` e passavano (#76). Referer
            // assente resta ammesso: la protezione vera e' il token CSRF.
            if ($referer && ! $this->refererIsSameOrigin($request, $referer)) {
                Log::warning('Suspicious referer', [
                    'ip' => $request->ip(),
                    'referer_host' => self::refererHost($referer),
                    'host' => $host,
                ]);

                abort(403, 'Invalid referer');
            }
        }
    }

    /**
     * Percorso senza query e senza segmenti-segreto: il segmento dopo
     * reset/token/verify e qualunque segmento lungo da token diventano
     * `{redacted}`, cosi' il log resta utile senza diventare credenziale.
     */
    private static function safePath(string $path): string
    {
        $segments = explode('/', trim($path, '/'));
        // Settimo giro #76: le rotte vere sono reset-password/{token},
        // verify-email/{id}/{hash}, inbound/{provider}/{token}: il
        // marcatore puo' stare due segmenti prima del segreto, in
        // maiuscolo o percent-encoded. Da un segmento che nomina un
        // segreto in poi si redige tutto il resto del percorso.
        $secretFromHere = false;
        foreach ($segments as $index => $segment) {
            // D75 (#76): decodifica ripetuta (doppia codifica), NFKC
            // (fullwidth) e caratteri di formato via, prima di cercare
            // marcatori e forme chiave=valore.
            $decoded = strtolower(self::canonicalPathText($segment));
            $compact = preg_replace('/[^a-z0-9]+/', '', $decoded) ?? $decoded;
            // Dodicesimo giro #76: segreto nella stessa forma
            // chiave=valore (`token=...`, `api_key=...`, matrix
            // `;jsessionid=...`) ed email nel percorso finivano interi
            // nel log: resta la chiave, il valore e' redatto.
            if (preg_match('/^([^=:;]*?(?:token|password|secret|api[-_]?key|signature|session|auth|code|key)[^=:;]*)[:=]/i', $decoded) === 1
                || preg_match('/;[^=;]*?(?:token|password|secret|session|auth|code|key)[^=;]*=/i', $decoded) === 1) {
                // D75 (#76): anche `token:segreto` (due punti codificati
                // compresi) e' chiave=valore nello stesso segmento.
                $segments[$index] = str_contains($decoded, ';')
                    ? explode(';', $decoded, 2)[0].';{redacted}'
                    : (preg_split('/[:=]/', $decoded, 2)[0] ?? '').'={redacted}';
                $secretFromHere = true;

                continue;
            }
            if (str_contains($decoded, '@')) {
                $segments[$index] = '{redacted}';

                continue;
            }
            // Undicesimo giro #76: un segmento lungo e' da token in
            // qualunque alfabeto (base64 con +/= sfuggiva al charset).
            $hasMarker = preg_match('/(?:reset|token|verify|verification|signature|invite|invitation|confirm|inbound|password|activate|activation|unsubscribe|magic|otp|signed|download|share|callback|webhook|sso)/', $compact) === 1;
            // D89 (#76): segreto nello stesso segmento dopo qualunque
            // separatore equivalente (`callback-segreto`, `token_x`,
            // `webhook.segreto`, `sso+segreto`, parentesi, pipe): se
            // tolti marcatori e parole composte note resta altro
            // contenuto alfanumerico, quel resto e' il segreto e il
            // segmento intero si redige. `reset-password` e
            // `verify-email` restano leggibili: resto vuoto o noto.
            $markerRest = $hasMarker
                ? (preg_replace('/(?:reset|token|verify|verification|signature|invite|invitation|confirm|inbound|password|activate|activation|unsubscribe|magic|otp|signed|download|share|callback|webhook|sso|email|link|account|user|url)/', '', $compact) ?? '')
                : '';
            if ($secretFromHere || strlen($segment) >= 32 || strlen($decoded) >= 32
                || ($hasMarker && $markerRest !== '' && preg_match('/[^a-z0-9]/', $decoded) === 1)
                // D75 (#76): segreto nello stesso segmento del marcatore
                // dopo slash/backslash codificato (`callback%2Fsegreto`):
                // il segmento intero si redige, non solo il successivo.
                || ($hasMarker && preg_match('#[/\\\\:=;]#', $decoded) === 1)) {
                $segments[$index] = '{redacted}';
            }
            // Marcatori che portano un segreto nel segmento dopo:
            // password/activate/unsubscribe/invitation/magic-link/otp/
            // signed/download/share/email-verification lasciavano un
            // token corto intero nel log (undicesimo giro #76).
            // D56 (#76): anche callback (ritorno SSO), webhook e sso portano
            // un segreto nel segmento dopo; un codice corto finiva nel log.
            // D75 (#76): marcatore con separatori (`call-back`,
            // `web_hook`, `s.s.o`) e' lo stesso marcatore: confronto
            // sulla forma compatta senza punteggiatura.
            if ($hasMarker) {
                $secretFromHere = true;
            }
        }

        // Tetto al percorso nel log (dodicesimo giro #76): segmenti
        // corti senza limite gonfiavano ogni riga come gli IP prima.
        $path = '/'.implode('/', $segments);

        return strlen($path) > 512 ? substr($path, 0, 512) : $path;
    }

    /**
     * Percorso in forma canonica per confronti di sicurezza (D75 #76):
     * decodifica percentuale ripetuta con tetto (doppia codifica), NFKC
     * (fullwidth = stessi caratteri), caratteri di formato rimossi,
     * backslash come slash. Solo per decidere bucket e redazione: nel
     * log resta il segmento originale o `{redacted}`.
     */
    private static function canonicalPathText(string $value): string
    {
        for ($i = 0; $i < 3; $i++) {
            $decoded = rawurldecode($value);
            if ($decoded === $value) {
                break;
            }
            $value = $decoded;
        }
        if (mb_check_encoding($value, 'UTF-8') && class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($value, \Normalizer::FORM_KC);
            if (is_string($normalized)) {
                $value = $normalized;
            }
            $value = preg_replace('/\\p{Cf}+/u', '', $value) ?? $value;
            // D89 (#76): omoglifi cirillici/greci, small caps e accenti
            // combinanti sono lo stesso marcatore per chi legge: NFKC
            // non li ripiega e aggiravano redazione e bucket stretto.
            $value = strtr($value, self::equivalentLetters());
            $decomposed = \Normalizer::normalize($value, \Normalizer::FORM_D);
            $value = is_string($decomposed) ? $decomposed : $value;
            $value = preg_replace('/\p{Mn}+/u', '', $value) ?? $value;
        }

        return str_replace('\\', '/', $value);
    }

    /**
     * Lettere equivalenti per confronti di sicurezza (D89 #76):
     * omoglifi cirillici/greci e small caps ripiegati ad ASCII.
     * Solo per decidere bucket e redazione, mai per riscrivere dati.
     *
     * @return array<string, string>
     */
    private static function equivalentLetters(): array
    {
        return [
            "\u{0410}" => 'A', "\u{0412}" => 'B', "\u{0415}" => 'E', "\u{041A}" => 'K',
            "\u{041C}" => 'M', "\u{041D}" => 'H', "\u{041E}" => 'O', "\u{0420}" => 'P',
            "\u{0421}" => 'C', "\u{0422}" => 'T', "\u{0425}" => 'X',
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o', "\u{0440}" => 'p',
            "\u{0441}" => 'c', "\u{0443}" => 'y', "\u{0445}" => 'x', "\u{0456}" => 'i',
            "\u{0458}" => 'j', "\u{0455}" => 's', "\u{04BB}" => 'h',
            "\u{0391}" => 'A', "\u{0392}" => 'B', "\u{0395}" => 'E', "\u{0397}" => 'H',
            "\u{0399}" => 'I', "\u{039A}" => 'K', "\u{039C}" => 'M', "\u{039D}" => 'N',
            "\u{039F}" => 'O', "\u{03A1}" => 'P', "\u{03A4}" => 'T', "\u{03A7}" => 'X',
            "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03B9}" => 'i', "\u{03BA}" => 'k',
            "\u{03BC}" => 'u', "\u{03BD}" => 'v', "\u{03BF}" => 'o', "\u{03C1}" => 'p',
            "\u{03C4}" => 't', "\u{03C7}" => 'x',
            "\u{1D00}" => 'a', "\u{0299}" => 'b', "\u{1D04}" => 'c', "\u{1D05}" => 'd',
            "\u{1D07}" => 'e', "\u{A730}" => 'f', "\u{0262}" => 'g', "\u{029C}" => 'h',
            "\u{026A}" => 'i', "\u{1D0A}" => 'j', "\u{1D0B}" => 'k', "\u{029F}" => 'l',
            "\u{1D0D}" => 'm', "\u{0274}" => 'n', "\u{1D0F}" => 'o', "\u{1D18}" => 'p',
            "\u{0280}" => 'r', "\u{A731}" => 's', "\u{1D1B}" => 't', "\u{1D1C}" => 'u',
            "\u{1D20}" => 'v', "\u{1D21}" => 'w', "\u{028F}" => 'y', "\u{1D22}" => 'z',
        ];
    }

    /** User-Agent senza controlli ne' a-capo, tagliato: non forgia righe di log. */
    private static function safeUserAgent(?string $userAgent): ?string
    {
        if ($userAgent === null) {
            return null;
        }
        // Byte invalidi sostituiti prima dei pattern Unicode: con
        // Safe\\preg_replace un pattern /u su UTF-8 invalido lancerebbe
        // dopo la risposta (dodicesimo giro #76).
        $converted = mb_convert_encoding($userAgent, 'UTF-8', 'UTF-8');
        $clean = is_string($converted) ? $converted : '';
        // Anche C1, separatori di riga Unicode e override bidi
        // forgiavano la lettura della riga di log.
        $clean = preg_replace('/[\x00-\x1F\x7F\x{0080}-\x{009F}\x{2028}\x{2029}\x{202A}-\x{202E}\x{2066}-\x{2069}]+/u', ' ', $clean);
        // D89 (#76): zero-width, tag Unicode, selettori di variazione e
        // CGJ restavano invisibili nella riga di log e la forgiavano
        // alla lettura: via come i caratteri di formato.
        $clean = preg_replace('/[\p{Cf}\x{034F}\x{FE00}-\x{FE0F}\x{E0100}-\x{E01EF}]+/u', '', $clean) ?? $clean;
        // Taglio a caratteri, non a byte: substr spezzava un carattere
        // multibyte al confine e il contesto del log diventava UTF-8
        // invalido (undicesimo giro #76).

        $clean = mb_substr(trim($clean), 0, 255);

        return $clean === '' ? null : $clean;
    }

    /** Solo indirizzi IP veri separati da virgola; il resto non entra nel log. */
    private static function safeIpList(mixed $value): ?string
    {
        if (! is_string($value) || $value === '') {
            return null;
        }
        $ips = array_filter(
            array_map(trim(...), explode(',', $value)),
            static fn (string $ip): bool => filter_var($ip, FILTER_VALIDATE_IP) !== false,
        );
        // Tetto alla lista: un header con migliaia di IP veri gonfiava
        // ogni riga di log (undicesimo giro #76).
        $ips = array_slice(array_values($ips), 0, 10);

        return $ips === [] ? null : implode(', ', $ips);
    }

    private static function refererHost(?string $referer): ?string
    {
        if ($referer === null || $referer === '') {
            return null;
        }
        try {
            $host = parse_url($referer)['host'] ?? null;
        } catch (UrlException) {
            return null;
        }

        if (! \is_string($host)) {
            return null;
        }
        // Host in forma canonica e con tetto (dodicesimo giro #76):
        // maiuscole e punto finale sono lo stesso host nei log.
        $host = rtrim(strtolower(trim($host)), '.');

        return $host !== '' && strlen($host) <= 253
            && preg_match('/^[a-z0-9._\[\]:-]+$/', $host) === 1 ? $host : null;
    }

    private function refererIsSameOrigin(Request $request, string $referer): bool
    {
        try {
            $parts = parse_url($referer);
        } catch (UrlException) {
            return false;
        }
        if (isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }

        $scheme = $parts['scheme'] ?? null;
        $refererHost = $parts['host'] ?? null;
        if (! \is_string($scheme) || ! \is_string($refererHost)) {
            return false;
        }

        $defaultPort = $scheme === 'https' ? 443 : 80;
        $refererPort = $parts['port'] ?? $defaultPort;

        return $scheme === $request->getScheme()
            && strcasecmp($refererHost, $request->getHost()) === 0
            && $refererPort === $request->getPort();
    }
}
