<?php

declare(strict_types=1);
use Modules\Xot\Tests\TestCase;

use function Safe\exec;

uses(TestCase::class);

/*
 * Guardia segreti hardcoded (story 6217): lo script a cricchetto deve passare
 * sul repo com'e' e fallire su un segreto nuovo. Qui si prova l'auto-test del
 * pattern; il censimento completo gira con lo script in CI locale.
 */

test('lo script guard segreti riconosce il pattern chiave Google', function (): void {
    $script = dirname(__DIR__, 6).'/.github/check-no-hardcoded-secrets.php';
    expect(is_file($script))->toBeTrue();

    exec('php '.escapeshellarg($script).' --self-test', $output, $exit);
    expect($exit)->toBe(0);
});
