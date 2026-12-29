<?php

declare(strict_types=1);

use Modules\Xot\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\preg_match_all;
use function Safe\preg_replace;

uses(TestCase::class);

/*
 * Guardia CSP fase 2 (ADR docs/architettura/adr/0001-csp-nonce-filament-livewire.md, corsia C
 * sicurezza 2026-12-27): ogni script inline delle viste porta il nonce della
 * request e nessun handler inline on*= resta, cosi' la policy strict in
 * Report-Only (nonce, script-src-attr 'none') puo' essere promossa a
 * enforcement dopo la prova browser su app allineata. Esclusi dichiarati:
 * ld+json (dati, non eseguiti), viste PDF interne (headless, CSP propria),
 * commenti Blade. Lo script Google Maps in Geo resta fuori dalla CSP: il
 * componente e' orfano (vista Livewire non risolta) e ammettere Google e'
 * una decisione privacy del gestore/DPO, non di questa guardia.
 */

test('ogni script inline nelle viste porta il nonce CSP', function (): void {
    $root = dirname(__DIR__, 5); // laravel/
    $violations = [];
    foreach (['Modules', 'Themes'] as $base) {
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$base));
        foreach ($iterator as $file) {
            if (! $file instanceof SplFileInfo || ! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }
            $path = str_replace($root.'/', '', $file->getPathname());
            if (str_contains($path, '/docs/') || str_contains($path, '/pdf/')) {
                continue;
            }
            $html = preg_replace('/\{\{--.*?--\}\}/s', '', file_get_contents($file->getPathname())) ?? '';
            preg_match_all('/<script(\s[^>]*)?>/', $html, $tags, PREG_SET_ORDER);
            foreach ($tags as $tag) {
                $attrs = $tag[1] ?? '';
                if (str_contains($attrs, 'src=') || str_contains($attrs, 'ld+json')) {
                    continue;
                }
                if (! str_contains($attrs, 'nonce="{{ \\Illuminate\\Support\\Facades\\Vite::cspNonce() }}"')) {
                    $violations[] = $path.': <script'.$attrs.'>';
                }
            }
        }
    }

    expect($violations)->toBe([]);
});

test('nessun handler inline on*= nelle viste', function (): void {
    $root = dirname(__DIR__, 5); // laravel/
    $violations = [];
    foreach (['Modules', 'Themes'] as $base) {
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$base));
        foreach ($iterator as $file) {
            if (! $file instanceof SplFileInfo || ! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }
            $path = str_replace($root.'/', '', $file->getPathname());
            if (str_contains($path, '/docs/')) {
                continue;
            }
            $html = preg_replace('/\{\{--.*?--\}\}/s', '', file_get_contents($file->getPathname())) ?? '';
            preg_match_all('/\son(click|submit|change|input|load|error|keyup|keydown|mouseover|mouseout|focus|blur)=/', $html, $handlers, PREG_SET_ORDER);
            foreach ($handlers as $handler) {
                $violations[] = $path.': on'.$handler[1].'=';
            }
        }
    }

    expect($violations)->toBe([]);
});
