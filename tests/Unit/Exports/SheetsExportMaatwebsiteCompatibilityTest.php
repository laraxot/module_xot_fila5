<?php

declare(strict_types=1);

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Modules\Xot\Exports\SheetsExport;

use function Safe\class_implements;
use function Safe\exec;

/*
 * SheetsExport deve caricarsi con maatwebsite/excel 4.x (Concerns\Export esiste) e 3.x (non esiste).
 * Test puro, nessun DB; la 3.x e' simulata in un processo separato con un autoloader che non trova Export.
 *
 * @see Modules/Xot/docs/bmad/stories/0184-sheets-export-maatwebsite-3x.story.md
 */

test('with maatwebsite/excel 4.x the multi-sheet export is an Export', function (): void {
    $implements = class_implements(SheetsExport::class);

    expect($implements)
        ->toHaveKey(Export::class)
        ->toHaveKey(WithMultipleSheets::class);
})->group('XOT-SHEETS-EXPORT-COMPAT-INV-1');

test('with maatwebsite/excel 3.x, where Concerns\Export is missing, the class still loads', function (): void {
    $code = <<<'PHP'
        $loader = require getcwd().'/vendor/autoload.php';
        $loader->unregister();
        spl_autoload_register(static function (string $class) use ($loader): void {
            if ($class === 'Maatwebsite\Excel\Concerns\Export') {
                return;
            }
            $loader->loadClass($class);
        });
        $export = new Modules\Xot\Exports\SheetsExport([]);
        echo $export instanceof Maatwebsite\Excel\Concerns\WithMultipleSheets ? 'OK' : 'KO';
        PHP;

    /** @var list<string> $output */
    $output = [];
    $status = 1;
    $last = exec(escapeshellarg(PHP_BINARY).' -r '.escapeshellarg($code).' 2>&1', $output, $status);

    expect($status)->toBe(0)
        ->and($last)->toBe('OK');
})->group('XOT-SHEETS-EXPORT-COMPAT-INV-2');
