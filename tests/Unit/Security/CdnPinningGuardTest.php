<?php

declare(strict_types=1);

use Modules\Xot\Http\Middleware\SecurityHeadersMiddleware;
use Modules\Xot\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\preg_match;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * Guardia CDN/CSP (story 6217): ogni script o foglio di stile caricato da una
 * CDN nelle viste deve essere pinnato a una versione esatta e portare SRI,
 * cosi' una CDN compromessa o un aggiornamento silenzioso non eseguono codice
 * nuovo nelle pagine. Eccezioni dichiarate sotto con il motivo: sono un debito
 * visibile, non un silenzio, e la guardia fallisce se ne nasce una nuova.
 */

/**
 * Nessuna eccezione dal 2026-12-27 (corsia C CSP): alpinejs pinnato 3.17.6 con SRI.
 *
 * @return list<string>
 */
function cdnPinningExceptions(): array
{
    return [];
}

test('ogni risorsa CDN nelle viste e pinnata con SRI, salvo eccezioni dichiarate', function (): void {
    $root = dirname(__DIR__, 5); // laravel/
    $violations = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/Modules'));
    $themeIterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/Themes'));
    foreach ($iterator as $file) {
        if (! $file instanceof SplFileInfo || ! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }
        $path = str_replace($root.'/', '', $file->getPathname());
        if (str_contains($path, '/docs/') || in_array($path, cdnPinningExceptions(), true)) {
            continue;
        }
        $html = file_get_contents($file->getPathname());
        preg_match_all('/<(?:script|link)\b[^>]*(?:src|href)="(https:\/\/(?:cdn\.jsdelivr\.net|unpkg\.com|cdnjs\.cloudflare\.com)[^"]*)"[^>]*>/i', $html, $tags, PREG_SET_ORDER);
        foreach ($tags as $tag) {
            $url = $tag[1];
            $pinned = preg_match('/@v?\d+\.\d+\.\d+/', $url) === 1;
            $sri = str_contains($tag[0], 'integrity="sha384-');
            if (! $pinned || ! $sri) {
                $violations[] = $path.': '.$url.($pinned ? '' : ' [non pinnata]').($sri ? '' : ' [senza SRI]');
            }
        }
    }

    foreach ($themeIterator as $file) {
        if (! $file instanceof SplFileInfo || ! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }
        $path = str_replace($root.'/', '', $file->getPathname());
        if (str_contains($path, '/docs/')) {
            continue;
        }
        $html = file_get_contents($file->getPathname());
        preg_match_all('/<(?:script|link)\b[^>]*(?:src|href)="(https:\/\/(?:cdn\.jsdelivr\.net|unpkg\.com|cdnjs\.cloudflare\.com)[^"]*)"[^>]*>/i', $html, $tags, PREG_SET_ORDER);
        foreach ($tags as $tag) {
            $url = $tag[1];
            $pinned = preg_match('/@v?\d+\.\d+\.\d+/', $url) === 1;
            $sri = str_contains($tag[0], 'integrity="sha384-');
            if (! $pinned || ! $sri) {
                $violations[] = $path.': '.$url.($pinned ? '' : ' [non pinnata]').($sri ? '' : ' [senza SRI]');
            }
        }
    }

    expect($violations)->toBe([]);
});

test('la CSP ammette le CDN solo per percorso di pacchetto, mai per host intero', function (): void {
    $csp = SecurityHeadersMiddleware::contentSecurityPolicy(true);

    expect($csp)->not->toContain('https://cdn.jsdelivr.net;')
        ->not->toContain('https://cdn.jsdelivr.net ')
        ->not->toContain('https://unpkg.com;')
        ->not->toContain('https://unpkg.com ')
        ->not->toContain('cdnjs.cloudflare.com')
        ->toContain('https://unpkg.com/html5-qrcode@2.3.8/')
        ->toContain('https://unpkg.com/leaflet@1.9.4/')
        // Pacchetti esatti, mai /npm/ generico (corsia C CSP 2026-12-27).
        ->not->toContain('https://cdn.jsdelivr.net/npm/ ')
        ->not->toContain('https://cdn.jsdelivr.net/npm/;')
        ->toContain('https://cdn.jsdelivr.net/npm/alpinejs@3.17.6/')
        ->toContain('https://cdn.jsdelivr.net/npm/chart.js@4.4.3/')
        ->toContain('https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0 ');
});

test('finestre di sessione sensibile corte: password 15 minuti, ricordami 7 giorni', function (): void {
    $passwordTimeout = config('auth.password_timeout');
    $rememberDuration = config('auth.remember_duration');
    expect(is_numeric($passwordTimeout) ? (int) $passwordTimeout : PHP_INT_MAX)->toBeLessThanOrEqual(900)
        ->and(is_numeric($rememberDuration) ? (int) $rememberDuration : PHP_INT_MAX)->toBeLessThanOrEqual(10080)
        ->and(is_numeric($rememberDuration) ? (int) $rememberDuration : 0)->toBeGreaterThan(0);
});
