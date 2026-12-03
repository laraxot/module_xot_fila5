<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * REQ-28 della gara Viveracqua (module_quaeris_fila5#166): i dati restano in ambito UE. Le
 * regioni AWS di difetto erano `us-east-1`, il valore del template Laravel: un ambiente che
 * dimentica AWS_DEFAULT_REGION finiva negli Stati Uniti senza che nessuno lo decidesse.
 */
test('nessuna configurazione AWS ricade su una regione fuori dall\'UE', function (string $file): void {
    // `File::get()` e non `file_get_contents()`: la seconda puo' restituire `false`, e la
    // variante di `thecodingmachine/safe` che PHPStan suggerisce **non esiste su PHP 8.4**
    // (verificato: `function_exists('Safe\file_get_contents')` e' falso). L'helper di Laravel
    // lancia `FileNotFoundException` da se', che in un test e' esattamente il comportamento
    // voluto: se il file di configurazione non c'e', il test deve fallire dicendolo.
    $source = File::get(config_path($file));

    expect($source)->not->toContain('us-east-1')
        ->and($source)->not->toMatch('/AWS_DEFAULT_REGION\'\s*,\s*\'(us|ap|sa|ca|me|af)-/');
})->with(['cache.php', 'queue.php', 'services.php', 'filesystems.php']);

test('anche il file di esempio dell\'ambiente propone una regione UE', function (): void {
    expect(File::get(base_path('.env.example')))->toContain('AWS_DEFAULT_REGION=eu-');
});
