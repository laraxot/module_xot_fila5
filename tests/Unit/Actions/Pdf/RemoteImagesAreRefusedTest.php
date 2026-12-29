<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Xot\Tests\TestCase;
use Spipu\Html2Pdf\Exception\HtmlParsingException;
use Spipu\Html2Pdf\Html2Pdf;

use function Safe\preg_match;

uses(TestCase::class);

/*
 * TCPDF 6 segue i redirect verso host qualsiasi (GHSA-w76r-cf73-c2vx) e html2pdf non accetta ancora la 7. L'avviso e'
 * ignorato in composer.json solo perche' html2pdf rifiuta ogni host remoto prima di arrivare a TCPDF: qui si prova.
 */
test('html2pdf rifiuta le immagini remote prima di passarle a TCPDF', function (string $source): void {
    expect(static fn () => (new Html2Pdf('P', 'A4', 'it'))->writeHTML('<img src="'.$source.'">'))
        ->toThrow(HtmlParsingException::class);
})->with(['http://127.0.0.1/a.png', 'https://example.test/a.png', '*http://127.0.0.1/a.png']);

test('nessun modulo riapre gli host remoti o usa TCPDF senza html2pdf', function (): void {
    $offenders = [];
    foreach (File::allFiles(base_path('Modules')) as $file) {
        if ($file->getExtension() !== 'php' || ! str_contains($file->getRelativePathname(), '/app/')) {
            continue;
        }
        if (preg_match('/addAllowedHost|disableCheckAllowedHosts|setSecurityService|new \\\\?TCPDF\b|extends \\\\?TCPDF\b/', $file->getContents()) === 1) {
            $offenders[] = $file->getRelativePathname();
        }
    }

    expect($offenders)->toBe([]);
});
