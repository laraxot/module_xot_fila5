<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Xot\Tests\TestCase;

use function Safe\glob;
use function Safe\preg_match;

uses(TestCase::class);

/*
 * Testi italiani del back office con gli accenti giusti (#1315, story 6273).
 * Controlla solo forme che in italiano sono sempre sbagliate: "piu", "puo", "gia", "perche", e le parole tronche
 * scritte con l'apostrofo ("localita'", "e'"). La "e" senza accento non e' controllata: quasi sempre e' una congiunzione.
 * Guarda i valori, non le chiavi: 'puo' come chiave di un array va bene.
 */
test('i testi italiani dei moduli non usano l\'apostrofo o la vocale nuda al posto dell\'accento', function (): void {
    $wrong = "/(?i)\\b(?:piu|puo|gia|perche|poiche|cosi)\\b(?!\\w)|\\b(?:e|piu|puo|gia|perche|citta|attivita|qualita|priorita|modalita|funzionalita|localita|validita|identita|proprieta|disponibilita)\\\\?'(?=[\\s.,;:)]|$)/";
    $offenders = [];

    foreach (glob(base_path('Modules/*/lang/it')) as $dir) {
        foreach (File::allFiles($dir) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            foreach (explode("\n", File::get($file->getPathname())) as $n => $line) {
                // solo il valore a destra di '=>', fra apici singoli o doppi
                if (preg_match('/=>\s*([\'"])(.*)\1\s*,?\s*(?:\/\/.*)?$/', $line, $m) !== 1) {
                    continue;
                }
                $value = $m[2] ?? '';
                if (preg_match($wrong, $value) === 1) {
                    $offenders[] = $file->getRelativePathname().':'.($n + 1).' '.$value;
                }
            }
        }
    }

    expect($offenders)->toBe([]);
});
