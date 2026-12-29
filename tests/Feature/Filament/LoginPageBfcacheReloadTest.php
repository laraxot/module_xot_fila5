<?php

declare(strict_types=1);

use Modules\Xot\Tests\TestCase;

use function Safe\preg_match;

uses(TestCase::class);

/*
 * "This page has expired" al login: tornando indietro dopo la rigenerazione della sessione il browser riprende la
 * pagina dalla bfcache, e lo script la ricarica. Lo scope del render hook si confronta con la classe esatta della
 * pagina: con `Login::class` e PanelLogin come pagina lo script non usciva mai. Qui si legge l'HTML servito.
 */
test('la pagina di login ricarica dalla bfcache con uno script ammesso dalla CSP', function (string $path): void {
    $response = $this->get($path)->assertOk();
    $html = (string) $response->getContent();

    expect(preg_match('/<script nonce="([^"]+)">\s*window\.addEventListener\(\'pageshow\'/', $html, $matches))->toBe(1);
    expect((string) $response->headers->get('Content-Security-Policy'))
        ->toContain("'nonce-".html_entity_decode($matches[1] ?? '')."'");
})->with([
    'pannello principale' => '/admin/login',
    'pannello modulo' => '/notify/admin/login',
]);

// Da Filament 5.12 lo script non esce piu' (GetSidebarStateScriptAction): se torna, deve portare il nonce.
test('lo script della sidebar non esce mai senza il nonce della CSP', function (string $path): void {
    $html = (string) $this->get($path)->assertOk()->getContent();

    expect(preg_match('/<script(?! nonce="[^"]+")[^>]*>\s*\(function \(\) \{\s*try \{\s*var stored/', $html))->toBe(0);
})->with(['/admin/login', '/notify/admin/login']);
