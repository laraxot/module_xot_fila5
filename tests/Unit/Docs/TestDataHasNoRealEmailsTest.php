<?php

declare(strict_types=1);

use Modules\Xot\Tests\TestCase;
use Symfony\Component\Finder\Finder;

use function Safe\preg_match;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * REQ-38 della gara Viveracqua (module_quaeris_fila5#172): niente dati personali reali negli
 * ambienti di sviluppo e test. Seeder e factory dei moduli usano solo i domini riservati agli
 * esempi (RFC 2606/6761: example.com/.net/.org, .test, .example, .invalid, .localhost).
 *
 * C'era un super-admin con l'email personale di uno sviluppatore in DemoUserSeeder.
 */
test('seeder e factory dei moduli non contengono indirizzi email veri', function (): void {
    $allowed = '/@([a-z0-9.-]+\.)?(example\.(com|net|org)|[a-z0-9-]+\.(test|example|invalid|localhost))\b/i';
    $offenders = [];

    $finder = (new Finder)
        ->files()
        ->name('*.php')
        ->in(base_path('Modules'))
        ->path('/database\/(seeders|factories)\//');

    foreach ($finder as $file) {
        preg_match_all('/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/', $file->getContents(), $matches);
        foreach ($matches[0] as $email) {
            if (preg_match($allowed, $email) !== 1) {
                $offenders[] = $file->getRelativePathname().': '.$email;
            }
        }
    }

    expect($offenders)->toBe([]);
});

/*
 * Anche i file di dati dei test (fixture CSV/JSON/SQL: dove finisce un estratto di produzione "per comodita'") seguono la
 * stessa regola. ADR Quaeris dati-di-test-solo-sintetici (module_quaeris_fila5#172). Ammesso in piu' dei domini riservati:
 * `example.it`, il dominio di prova gia' usato dalle fixture di import contatti; non e' riservato da RFC 2606, ma il nome dice
 * che e' un esempio. Ogni altro dominio in una fixture e' un indirizzo da giustificare o sostituire.
 */
test('le fixture di dati dei test non contengono indirizzi email veri', function (): void {
    $allowed = '/@([a-z0-9.-]+\.)?(example\.(com|net|org|it)|[a-z0-9-]+\.(test|example|invalid|localhost))\b/i';
    $offenders = [];

    $finder = (new Finder)
        ->files()
        ->name(['*.csv', '*.json', '*.sql', '*.ndjson', '*.txt', '*.xml', '*.tsv'])
        ->in(base_path('Modules'))
        ->path('/\/tests\/(Fixtures|fixtures)\//');

    foreach ($finder as $file) {
        preg_match_all('/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/', $file->getContents(), $matches);
        foreach ($matches[0] as $email) {
            if (preg_match($allowed, $email) !== 1) {
                $offenders[] = $file->getRelativePathname().': '.$email;
            }
        }
    }

    expect($offenders)->toBe([]);
});
