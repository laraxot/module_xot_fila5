<?php

declare(strict_types=1);

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Modules\Xot\Actions\Security\GetCspNonceAction;
use Modules\Xot\Http\Middleware\SecurityHeadersMiddleware;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\HttpFoundation\Response;

use function Safe\preg_match;
use function Safe\tempnam;

/*
 * Header di sicurezza su pannelli e API (REQ-33 della gara Viveracqua, module_quaeris_fila5#76).
 * Prima SecurityMiddleware stava solo sul gruppo `web`: le pagine dei pannelli Filament (che
 * dichiarano la propria lista di middleware) e le API ne restavano senza.
 * Nonce CSP: ADR docs/architettura/adr/0001-csp-nonce-filament-livewire.md (#1295).
 */

uses(TestCase::class);

test('la firma di rinuncia non resta in cache e non passa nel referrer', function (): void {
    foreach (['GET', 'POST'] as $method) {
        $request = Request::create('/quaeris/opt-out/7/42?signature=prova', $method);
        $response = new Response;
        SecurityHeadersMiddleware::apply($response, $request);

        expect($response->headers->hasCacheControlDirective('no-store'))->toBeTrue()
            ->and($response->headers->get('Referrer-Policy'))->toBe('no-referrer');
    }
});

test('form-action ammette un altro host solo se la rotta lo dichiara, e mai altro che https e host', function (?string $target, string $expected): void {
    $request = Request::create('/pagina');
    $request->attributes->set(SecurityHeadersMiddleware::FORM_TARGET_ATTRIBUTE, $target);
    $response = new Response;
    SecurityHeadersMiddleware::apply($response, $request);

    expect($response->headers->get('Content-Security-Policy'))->toContain($expected.'; frame-ancestors');
})->with([
    'non dichiarato' => [null, "form-action 'self'"],
    'https' => ['https://questionari.example:8443/{survey_id}?token={token}', "form-action 'self' https://questionari.example:8443"],
    'http' => ['http://questionari.example/', "form-action 'self'"],
    'direttiva iniettata' => ['https://a.example;script-src *', "form-action 'self'"],
    'jolly' => ['https://*/', "form-action 'self'"],
]);

test('la pagina di login del pannello porta gli header di sicurezza', function (): void {
    $response = $this->get('/admin/login');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

    $csp = (string) $response->headers->get('Content-Security-Policy');
    expect($csp)->toContain("frame-ancestors 'none'")
        ->and($response->headers->has('Cross-Origin-Embedder-Policy'))->toBeFalse()
        ->and($response->headers->has('X-Powered-By'))->toBeFalse()
        ->and($csp)->toContain("'nonce-".Vite::cspNonce()."'")
        ->and($csp)->toContain("script-src-attr 'none'");
    // Enforcement: niente unsafe-inline in script-src (style-src lo tiene).
    $scriptSrc = explode(';', $csp)[1];
    expect($scriptSrc)->not->toContain("'unsafe-inline'");
});

test('anche una risposta delle API porta gli header, senza il controllo CSRF delle pagine', function (): void {
    Route::middleware('api')->post('/api/xot-security-headers-probe', static fn (): JsonResponse => response()->json(['ok' => true]));

    $this->postJson('/api/xot-security-headers-probe')
        ->assertOk()
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY');
});

test('su HTTPS il login del pannello porta HSTS e CSP completa, su HTTP niente HSTS', function (): void {
    config(['security.headers.hsts' => null]);
    $secure = $this->get('https://localhost/admin/login');

    $secure->assertOk()
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');

    $csp = (string) $secure->headers->get('Content-Security-Policy');
    expect($csp)->toContain("default-src 'self'")
        ->toContain("object-src 'none'")
        ->toContain("base-uri 'self'")
        ->toContain("form-action 'self'")
        ->toContain("worker-src 'self' blob:")
        ->toContain("manifest-src 'self'")
        ->toContain('upgrade-insecure-requests')
        ->toContain('https://unpkg.com/html5-qrcode@2.3.8/')
        ->not->toContain('https://unpkg.com ')
        ->toContain("'nonce-");

    $plain = $this->get('http://localhost/admin/login');
    $plain->assertOk();
    expect($plain->headers->has('Strict-Transport-Security'))->toBeFalse()
        ->and((string) $plain->headers->get('Content-Security-Policy'))->not->toContain('upgrade-insecure-requests');
});

test('permissions policy e HSTS si cambiano dalla configurazione del progetto', function (): void {
    config(['security.headers.permissions_policy' => null, 'security.headers.hsts' => null]);
    expect(SecurityHeadersMiddleware::permissionsPolicy())->toContain('camera=()')->toContain('fullscreen=(self)')
        ->and(SecurityHeadersMiddleware::strictTransportSecurity())->toBe('max-age=31536000; includeSubDomains; preload');

    config(['security.headers.permissions_policy' => ['camera' => '(self)']]);
    // Si sovrascrive solo la funzione indicata: le altre restano chiuse.
    expect(SecurityHeadersMiddleware::permissionsPolicy())->toContain('camera=(self)')->toContain('microphone=()');

    config(['security.headers.hsts' => ['max_age' => 600, 'include_subdomains' => false, 'preload' => false]]);
    expect(SecurityHeadersMiddleware::strictTransportSecurity())->toBe('max-age=600');

    config(['security.headers.hsts' => ['max_age' => 0]]);
    expect(SecurityHeadersMiddleware::strictTransportSecurity())->toBeNull();
});

test('anche il pannello admin principale porta gli header sulla pagina di login', function (): void {
    config(['security.headers.hsts' => null]);
    $this->get('https://localhost/admin/login')
        ->assertOk()
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
});

test('apply rimuove X-Powered-By se presente sulla risposta', function (): void {
    $request = Request::create('/admin/login', 'GET');
    $response = new Response('ok');
    $response->headers->set('X-Powered-By', 'PHP/8.4');

    SecurityHeadersMiddleware::apply($response, $request);

    expect($response->headers->has('X-Powered-By'))->toBeFalse();
});

test('la CSP applicata dichiara il nonce della request e chiude gli handler inline', function (): void {
    $nonce = app(GetCspNonceAction::class)->execute();
    $request = Request::create('/admin/login', 'GET');
    $response = new Response('ok');

    SecurityHeadersMiddleware::apply($response, $request);

    $csp = (string) $response->headers->get('Content-Security-Policy');
    // Enforcement ADR 0001 fase 2: script inline senza questo nonce bloccati,
    // handler on*= chiusi; unsafe-eval resta per Alpine (fase 3).
    $scriptSrc = explode(';', $csp)[1];
    expect($scriptSrc)->toContain("'nonce-".$nonce."'")
        ->toContain("'unsafe-eval'")
        ->not->toContain("'unsafe-inline'")
        ->and($csp)->toContain("script-src-attr 'none'")
        ->and($response->headers->has('Content-Security-Policy-Report-Only'))->toBeFalse();
});

test('kill-switch spento: strict in Report-Only e applicata con unsafe-inline', function (): void {
    config(['xra.csp_nonce_enforcement' => false]);
    $response = new Response('ok');
    SecurityHeadersMiddleware::apply($response, Request::create('/it'));

    $csp = (string) $response->headers->get('Content-Security-Policy');
    $reportOnly = (string) $response->headers->get('Content-Security-Policy-Report-Only');
    expect(explode(';', $csp)[1])->toContain("'unsafe-inline'")->not->toContain("'nonce-")
        ->and($reportOnly)->toContain("'nonce-".Vite::cspNonce()."'")
        ->and(explode(';', $reportOnly)[1])->not->toContain("'unsafe-inline'");
});

test('gli script del pannello portano lo stesso nonce della request', function (): void {
    $html = (string) $this->get('https://localhost/admin/login')->assertOk()->getContent();

    expect($html)->toContain('nonce="'.Vite::cspNonce().'"');
});

test('GetCspNonceAction riusa lo stesso valore nella request', function (): void {
    $first = app(GetCspNonceAction::class)->execute();
    $second = app(GetCspNonceAction::class)->execute();

    expect($first)->toBe($second)
        ->and($first)->not->toBe('')
        ->and(Vite::cspNonce())->toBe($first);
});

test('la CSP ammette i font Bunny e non piu\' Google Fonts', function (): void {
    $request = Request::create('/admin/login');
    $response = new Response('ok');

    SecurityHeadersMiddleware::apply($response, $request);

    $csp = (string) $response->headers->get('Content-Security-Policy');
    // Google Fonts trasmette IP/UA/referer del visitatore a Google senza necessita'
    // (font ospitabili altrove): le viste usano Bunny, la CSP deve ammetterlo e
    // non deve piu' aprire googleapis/gstatic (audit sicurezza 2026-12-26).
    expect($csp)->toContain('https://fonts.bunny.net')
        ->not->toContain('fonts.googleapis.com')
        ->not->toContain('fonts.gstatic.com');
});

test('la CSP strict col nonce e applicata e connect-src e stessa origine piu host Matomo', function (): void {
    $request = Request::create('/it');
    $response = new Response('ok');

    SecurityHeadersMiddleware::apply($response, $request);

    $csp = (string) $response->headers->get('Content-Security-Policy');
    $reportOnly = (string) $response->headers->get('Content-Security-Policy-Report-Only');

    // Applicata strict (enforcement): nonce, niente unsafe-inline in script-src.
    expect(explode(';', $csp)[1])->not->toContain("'unsafe-inline'")
        ->and($csp)->toContain("'nonce-".Vite::cspNonce()."'")
        ->and($csp)->toContain("connect-src 'self' https://stats.quaerisofficina.it;")
        ->and($csp)->not->toContain('connect-src \'self\' https:;')
        // Matomo cablato in produzione nel pannello admin: host esatto ammesso,
        // prima la CSP applicata lo bloccava (corsia C CSP 2026-12-27).
        ->and($csp)->toContain('https://stats.quaerisofficina.it')
        ->and($csp)->toContain('https://cdn.jsdelivr.net/npm/alpinejs@3.17.6/')
        ->and($csp)->not->toContain('https://cdn.jsdelivr.net/npm/ ');

    // Niente Report-Only duplicata in enforcement: i report vanno sulla
    // policy applicata quando il gestore configura l'endpoint.
    expect($reportOnly)->toBe('')
        ->and($csp)->toContain("script-src-attr 'none'");
});

/**
 * CSP di una pagina con il file `hot` di Vite indicato, nell'ambiente indicato.
 */
function cspWithViteHotFile(string $environment, string $hot): string
{
    $hotFile = tempnam(sys_get_temp_dir(), 'vite-hot-');
    File::put($hotFile, $hot);
    // Il Vite finto di withoutVite() (setUp) ignora useHotFile(): qui serve quello vero.
    Vite::swap(new Illuminate\Foundation\Vite);
    $previousEnvironment = app()->environment();
    // La base dei test sostituisce Vite con un finto che ignora il file hot: qui serve quello vero.
    $fakeVite = Vite::getFacadeRoot();
    Vite::swap(new Illuminate\Foundation\Vite);

    try {
        app()->detectEnvironment(static fn (): string => $environment);
        Vite::useHotFile($hotFile);
        $response = new Response('ok');
        SecurityHeadersMiddleware::apply($response, Request::create('/it'));

        return (string) $response->headers->get('Content-Security-Policy');
    } finally {
        app()->detectEnvironment(static fn (): string => $previousEnvironment);
        Vite::swap($fakeVite);
        File::delete($hotFile);
    }
}

test('con `php artisan dev` in locale la CSP ammette il server di Vite, che serve gli stili da un\'altra porta', function (): void {
    $csp = cspWithViteHotFile('local', "http://127.0.0.1:5173\n");

    foreach (['script-src', 'style-src', 'font-src', 'img-src', 'connect-src'] as $directive) {
        expect(preg_match('#(?:^|; )'.$directive.' [^;]* http://127\.0\.0\.1:5173(?: |;)#', $csp))->toBe(1, $directive);
    }
    // Ricarica a caldo: Vite usa un WebSocket sulla stessa porta.
    expect($csp)->toContain(' ws://127.0.0.1:5173;')
        ->and(explode(';', $csp)[1])->not->toContain("'unsafe-inline'");
});

test('un file hot non apre la CSP fuori dal locale, ne\' verso un altro host', function (string $environment, string $hot): void {
    expect(cspWithViteHotFile($environment, $hot))
        ->not->toContain('5173')
        ->not->toContain('ws:')
        ->toContain("connect-src 'self' https://stats.quaerisofficina.it;");
})->with([
    'produzione' => ['production', 'http://127.0.0.1:5173'],
    'staging' => ['staging', 'http://localhost:5173'],
    'altro host' => ['local', 'http://vite.example.test:5173'],
    'host che inizia come il locale' => ['local', 'http://localhost.example.test:5173'],
    'direttiva iniettata' => ['local', 'http://127.0.0.1:5173; script-src *'],
    'seconda riga' => ['local', "http://127.0.0.1:5173\nhttps://example.test"],
    'vuoto' => ['local', ''],
]);

test('endpoint report CSP solo da config https valida, mai direttive iniettate', function (): void {
    config(['xra.csp_report_uri' => 'https://report.example.test/csp']);
    $response = new Response('ok');
    SecurityHeadersMiddleware::apply($response, Request::create('/it'));

    expect((string) $response->headers->get('Content-Security-Policy'))
        ->toContain('report-uri https://report.example.test/csp')
        ->toContain('report-to csp')
        ->and($response->headers->get('Reporting-Endpoints'))->toBe('csp="https://report.example.test/csp"');

    config(['xra.csp_report_uri' => 'https://report.example.test/csp;script-src *']);
    $response = new Response('ok');
    SecurityHeadersMiddleware::apply($response, Request::create('/it'));

    expect((string) $response->headers->get('Content-Security-Policy'))
        ->not->toContain('report-uri')
        ->and($response->headers->has('Reporting-Endpoints'))->toBeFalse();
});

test('le API non portano la CSP Report-Only', function (): void {
    $response = new Response('ok');
    SecurityHeadersMiddleware::apply($response, Request::create('/api/prova'));

    expect($response->headers->has('Content-Security-Policy-Report-Only'))->toBeFalse();
});

test('la home FO stampa sugli script inline lo stesso nonce della CSP applicata', function (): void {
    // Regressione enforcement 2026-12-27: SecurityMiddleware generava il nonce
    // solo in apply() dopo la view, le viste FO stampavano nonce="" e il
    // browser bloccava dark-mode/cookiebar/filamentData.
    $response = $this->get('/it');
    $response->assertOk();

    $csp = (string) $response->headers->get('Content-Security-Policy');
    expect(preg_match("/'nonce-([^']+)'/", $csp, $m))->toBe(1);
    $nonce = $m[1] ?? '';
    expect($nonce)->not->toBe('');

    $html = (string) $response->getContent();
    expect($html)->toContain('nonce="'.$nonce.'"')
        ->not->toContain('nonce=""');
});
