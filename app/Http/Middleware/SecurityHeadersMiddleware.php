<?php

declare(strict_types=1);

namespace Modules\Xot\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Vite;
use Modules\Xot\Actions\Security\GetCspNonceAction;
use Symfony\Component\HttpFoundation\Response;

use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Header di sicurezza (CSP, HSTS, X-Frame-Options, ...) su ogni risposta, e nient'altro.
 *
 * Separati da `SecurityMiddleware` perche' servono anche dove quella non puo' stare
 * (REQ-33 della gara Viveracqua, module_quaeris_fila5#76):
 * - i **pannelli Filament** dichiarano la propria lista di middleware, senza il gruppo `web`,
 *   quindi `SecurityMiddleware` registrata su `web` non arrivava alle loro pagine;
 * - le **rotte API**, dove `SecurityMiddleware` romperebbe tutto: impone il token CSRF sulle
 *   POST, che un client con `client_credentials` non ha.
 *
 * Niente `Cross-Origin-Embedder-Policy: require-corp`: blocca ogni immagine o font di un'altra
 * origine che non mandi `Cross-Origin-Resource-Policy`, cioe' proprio quello che la CSP ammette
 * (`img-src https:`), e serve solo a chi usa `SharedArrayBuffer`. Era il rischio segnalato in #76.
 *
 * CSP nonce: ADR docs/architettura/adr/0001-csp-nonce-filament-livewire.md (#1295).
 *
 * Il progetto puo' cambiare due header da `config/security.php`, senza toccare questa classe:
 * `headers.permissions_policy` (funzione => origini, es. `camera => '(self)'` per uno scanner QR) e `headers.hsts`
 * (`max_age`, `include_subdomains`, `preload`). Senza quelle chiavi valgono i valori di sempre.
 */
class SecurityHeadersMiddleware
{
    /**
     * Attributo della richiesta: URL https a cui un modulo della pagina porta dopo l'invio. Chromium applica
     * `form-action` anche ai reindirizzamenti, quindi con il solo 'self' il passaggio a un altro host si blocca (#1301).
     */
    public const string FORM_TARGET_ATTRIBUTE = 'quaeris.csp.form_target';

    /**
     * Origini script esterne ammesse, solo pacchetti pinnati con SRI nelle viste
     * (guard CdnPinningGuardTest) piu' l'host Matomo del gestore cablato nel
     * pannello admin in produzione (quaeris::matomo): senza, la CSP applicata
     * lo bloccava. Niente /npm/ generico: qualunque pacchetto pubblicato su
     * jsdelivr sarebbe stato script eseguibile qui (corsia C sicurezza 2026-12-27).
     * chartjs-plugin-datalabels senza slash finale: match esatto sul percorso
     * caricato dal widget Chart standalone.
     */
    private const string SCRIPT_HOSTS = 'https://cdn.jsdelivr.net/npm/alpinejs@3.17.6/ '
        .'https://cdn.jsdelivr.net/npm/chart.js@4.4.3/ '
        .'https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0 '
        .'https://cdn.jsdelivr.net/gh/livewire/sortable@v0.2.2/ '
        .'https://unpkg.com/html5-qrcode@2.3.8/ '
        .'https://stats.quaerisofficina.it';

    /**
     * @param  \Closure(Request): Response  $next
     */
    public function handle(Request $request, \Closure $next): Response
    {
        // Nonce prima del body cosi' Filament/Vite, i render hook e gli script inline
        // delle viste (nonce su tutti dal 2026-12-27, guard CspNonceGuardTest) leggono
        // lo stesso valore.
        app(GetCspNonceAction::class)->execute();

        $response = $next($request);
        self::apply($response, $request);

        return $response;
    }

    public static function apply(Response $response, Request $request): void
    {
        $secure = $request->secure();

        $formTarget = $request->attributes->get(self::FORM_TARGET_ATTRIBUTE);
        $formTarget = is_string($formTarget) ? $formTarget : null;
        // Stesso nonce gia' scritto sui tag da handle() prima del body; execute()
        // lo riusa, e lo genera solo se apply() e' chiamata fuori dal flusso.
        $nonce = app(GetCspNonceAction::class)->execute();
        $reportUri = self::validReportUri(config('xra.csp_report_uri'));
        $enforcement = self::nonceEnforcement();
        $response->headers->set('Content-Security-Policy', self::contentSecurityPolicy($secure, $formTarget, $enforcement ? $nonce : null, $enforcement ? $reportUri : null));
        if ($reportUri !== null && ! $request->is('api/*')) {
            $response->headers->set('Reporting-Endpoints', 'csp="'.$reportUri.'"');
        }

        // Kill-switch xra.csp_nonce_enforcement=false: la policy strict torna in
        // Report-Only (censimento senza blocchi, ADR 0001 fase 2) e quella
        // applicata riapre 'unsafe-inline'. E' la via di rientro immediata se un
        // pannello o una landing CAWI si rompe in produzione, senza deploy.
        // Sulle API non serve: niente HTML.
        if (! $enforcement && ! $request->is('api/*')) {
            $response->headers->set('Content-Security-Policy-Report-Only', self::reportOnlyContentSecurityPolicy($secure, $formTarget, $nonce, $reportUri));
        }

        // Solo su HTTPS: su HTTP il browser lo ignora, e dietro proxy aggressivi forzerebbe
        // comunque l'upgrade delle richieste.
        if ($secure) {
            $hsts = self::strictTransportSecurity();
            if ($hsts !== null) {
                $response->headers->set('Strict-Transport-Security', $hsts);
            }
        }

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        // La firma nell'URL di rinuncia non deve raggiungere neppure risorse della stessa origine.
        $optOut = $request->is('quaeris/opt-out/*');
        $response->headers->set('Referrer-Policy', $optOut ? 'no-referrer' : 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', self::permissionsPolicy());
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');

        // #1295: non esporre lo stack PHP/Laravel al client.
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('x-powered-by');

        // Risposte API autenticate (aggregati/avanzamento di un gestore,
        // #159/#76 sesto giro): mai in cache, ne' condivisa ne' del
        // browser. Il default `no-cache, private` lascia la copia su
        // disco del client e la rivalida. `no-store` la vieta.
        // CASI in sede (quaeris-tv/base_quaeris_fila5#121): tablet e totem
        // sono condivisi fra rispondenti, quindi landing, token di apertura
        // e consumo (questionario e sessione) non restano nella cache del
        // dispositivo per chi viene dopo.
        if ($optOut || $request->is('api/*', 'quaeris/casi/*')) {
            $response->headers->set('Cache-Control', 'no-store, private');
        }
    }

    /** Enforcement nonce attivo salvo kill-switch esplicito del gestore (ADR 0001 fase 2). */
    public static function nonceEnforcement(): bool
    {
        return config('xra.csp_nonce_enforcement', true) !== false;
    }

    public static function contentSecurityPolicy(bool $secure = false, ?string $formTarget = null, ?string $nonce = null, ?string $reportUri = null): string
    {
        // Enforcement (2026-12-27, corsia CSP+LCP): il censimento in codice e'
        // chiuso (guard CspNonceGuardTest: nonce su ogni script inline delle
        // viste, nessun handler on*=; Filament/Livewire leggono lo stesso nonce
        // da Vite) e la policy strict gia' viaggiava in Report-Only. Ora il
        // nonce sta nella policy applicata e 'unsafe-inline' esce da
        // script-src: uno script inline iniettato senza il nonce della request
        // e' bloccato. 'unsafe-eval' resta finche' Alpine non e' CSP-safe
        // (fase 3 ADR). Senza nonce esplicito si riusa/genera quello della
        // request, salvo kill-switch spento.
        if ($nonce === null && self::nonceEnforcement()) {
            $nonce = app(GetCspNonceAction::class)->execute();
            $reportUri ??= self::validReportUri(config('xra.csp_report_uri'));
        }

        return self::buildPolicy($secure, $formTarget, $nonce, $reportUri);
    }

    /** Policy strict in Report-Only: solo col kill-switch spento, per censire senza bloccare. */
    public static function reportOnlyContentSecurityPolicy(bool $secure, ?string $formTarget, string $nonce, ?string $reportUri = null): string
    {
        return self::buildPolicy($secure, $formTarget, $nonce, $reportUri);
    }

    private static function buildPolicy(bool $secure, ?string $formTarget, ?string $nonce, ?string $reportUri): string
    {
        $strict = $nonce !== null && $nonce !== '';
        $scriptSrc = $strict
            // unsafe-eval resta anche in strict: Alpine compila x-* con Function (fase 3 ADR).
            ? "script-src 'self' 'nonce-".$nonce."' 'unsafe-eval' ".self::SCRIPT_HOSTS
            : "script-src 'self' 'unsafe-inline' 'unsafe-eval' ".self::SCRIPT_HOSTS;
        $viteOrigin = self::viteDevOrigin();
        $vite = $viteOrigin === null ? '' : ' '.$viteOrigin;
        $csp = [
            "default-src 'self'",
            // CDN ammesse solo per percorso di pacchetto pinnato con SRI (SCRIPT_HOSTS,
            // guard CdnPinningGuardTest senza eccezioni dal 2026-12-27).
            $scriptSrc.$vite,
            // Leaflet CSS della mappa UI da unpkg, solo quel pacchetto e quella versione.
            // Font da Bunny (UE, nessun IP a Google): le viste lo usano gia', ma la CSP non lo
            // ammetteva e bloccava i layout che lo caricano (audit sicurezza 2026-12-26).
            // jsdelivr esce da style/font: nessuna vista web lo carica, solo un layout mail.
            "style-src 'self' 'unsafe-inline' https://fonts.bunny.net https://unpkg.com/leaflet@1.9.4/".$vite,
            "font-src 'self' https://fonts.bunny.net".$vite,
            "img-src 'self' data: https: blob:".$vite,
            "media-src 'self' blob:",
            // Solo stessa origine: tile e geocoding OSM passano dal proxy Geo (ADR Geo 0003),
            // Livewire/Reverb sono same-origin. https:/wss: nudi lasciavano esfiltrare a
            // qualunque host uno script iniettato (audit sicurezza/FO 2026-12-26 corsia B).
            // Matomo del gestore: tracker POST verso il suo host esatto, nient'altro.
            "connect-src 'self' https://stats.quaerisofficina.it".$vite.preg_replace('#^ http#', ' ws', $vite),
            "frame-src 'none'",
            "object-src 'none'",
            "base-uri 'self'",
            trim("form-action 'self' ".self::httpsOrigin($formTarget)),
            "frame-ancestors 'none'",
            "worker-src 'self' blob:",
            "manifest-src 'self'",
        ];

        if ($strict) {
            // Handler inline (onclick=...) fuori dalla policy strict: vanno in addEventListener/Alpine.
            $csp[] = "script-src-attr 'none'";
            if ($reportUri !== null) {
                $csp[] = 'report-uri '.$reportUri;
                $csp[] = 'report-to csp';
            }
        }

        // Solo in HTTPS: altrimenti il browser aggiornerebbe le sotto-risorse a https:// e il
        // server HTTP locale risponderebbe con connessione chiusa (ERR_CONNECTION_CLOSED).
        if ($secure) {
            $csp[] = 'upgrade-insecure-requests';
            $csp[] = 'block-all-mixed-content';
        }

        return implode('; ', $csp);
    }

    /**
     * Origine del server di sviluppo di Vite (`php artisan dev`), che serve stili e moduli da un'altra porta: senza, la
     * CSP li blocca e le pagine escono senza stili. Solo in locale, solo a Vite acceso e solo da questa macchina: un
     * file `hot` rimasto su un server non apre nulla.
     */
    private static function viteDevOrigin(): ?string
    {
        if (! app()->isLocal() || ! Vite::isRunningHot()) {
            return null;
        }

        $origin = trim(File::get(Vite::hotFile()));

        return preg_match('#^https?://(?:127\.0\.0\.1|localhost):\d+$#D', $origin) === 1 ? $origin : null;
    }

    /** Endpoint report CSP del gestore: solo https senza caratteri che aprirebbero direttive. */
    private static function validReportUri(mixed $uri): ?string
    {
        if (! is_string($uri) || preg_match('#^https://[a-z0-9.-]+(?::\d+)?(?:/[A-Za-z0-9._~!$&\'()*+,=:@%/-]*)?$#iD', trim($uri)) !== 1) {
            return null;
        }

        return trim($uri);
    }

    /** Solo schema, host e porta: nel resto dell'URL ci sono token, e un `;` aprirebbe un'altra direttiva. */
    private static function httpsOrigin(?string $url): string
    {
        preg_match('#^https://[a-z0-9.-]+(?::\d+)?(?=[/?\#]|$)#iD', (string) $url, $matches);

        return $matches[0] ?? '';
    }

    public static function permissionsPolicy(): string
    {
        $policy = [
            'camera' => '()',
            'microphone' => '()',
            'geolocation' => '(self)',
            'payment' => '()',
            'usb' => '()',
            'magnetometer' => '()',
            'gyroscope' => '()',
            'accelerometer' => '()',
            'autoplay' => '()',
            'display-capture' => '()',
            'fullscreen' => '(self)',
            'gamepad' => '()',
            'midi' => '()',
            'screen-wake-lock' => '()',
            'xr-spatial-tracking' => '()',
        ];

        foreach (Arr::wrap(config('security.headers.permissions_policy')) as $feature => $origins) {
            if (is_string($feature) && is_string($origins)) {
                $policy[$feature] = $origins;
            }
        }

        return implode(', ', array_map(
            static fn (string $feature, string $origins): string => $feature.'='.$origins,
            array_keys($policy),
            $policy,
        ));
    }

    /**
     * Valore di HSTS, o null se il progetto lo spegne con `max_age` 0. `includeSubDomains` e `preload` impegnano tutto
     * il dominio per mesi: chi non li vuole li mette a false in `security.headers.hsts`.
     */
    public static function strictTransportSecurity(): ?string
    {
        $maxAge = config()->integer('security.headers.hsts.max_age', 31536000);
        if ($maxAge <= 0) {
            return null;
        }

        return implode('; ', array_filter([
            'max-age='.$maxAge,
            config()->boolean('security.headers.hsts.include_subdomains', true) ? 'includeSubDomains' : null,
            config()->boolean('security.headers.hsts.preload', true) ? 'preload' : null,
        ]));
    }
}
