<?php

declare(strict_types=1);

use Modules\Xot\Actions\Health\GetContinuityAlertingProblemsAction;

/*
 * module_quaeris_fila5#167 (REQ-29) e #73 (REQ-31/32). I valori di difetto di `config/health.php` e
 * `config/backup.php` sono `ops@example.com`, e `BACKUP_DISK_DRIVER` e' `local`: in produzione sono
 * tre guasti silenziosi, perche' un avviso che non recapita non produce nessun sintomo, e un backup
 * sul disco del server si perde insieme al server.
 *
 * Azione pura: nessuna applicazione, nessun database.
 */

/** La configurazione corretta di produzione, da cui ogni caso cambia un valore solo. */
function continuitaBuona(): GetContinuityAlertingProblemsAction
{
    return new GetContinuityAlertingProblemsAction;
}

test('una configurazione di produzione corretta non ha problemi', function (): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toBe([]);
});

test('l indirizzo di esempio dei controlli di salute e un problema', function (): void {
    $problemi = continuitaBuona()->execute('ops@example.com', 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('HEALTH_ALERT_EMAIL');
});

test('l indirizzo di esempio degli avvisi di backup e un problema', function (): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'ops@example.com', 's3');

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('BACKUP_ALERT_EMAIL');
});

test('il backup sul disco del server e un problema', function (): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'continuita@gestore-reale.it', 'local');

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('BACKUP_DISK_DRIVER');
});

test('un disco backup senza driver e un problema', function (): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'continuita@gestore-reale.it', null);

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('non ha un driver');
});

test('un indirizzo mancante e un problema distinto da quello di esempio', function (): void {
    $problemi = continuitaBuona()->execute('   ', 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('non e\' impostata');
});

test('un indirizzo che non e un indirizzo e un problema', function (): void {
    $problemi = continuitaBuona()->execute('continuita@gestore-reale.it', 'ops', 's3');

    expect($problemi)->toHaveCount(1);
    expect($problemi[0])->toContain('non e\' un indirizzo valido');
});

test('i problemi si elencano tutti, non ci si ferma al primo', function (): void {
    $problemi = continuitaBuona()->execute('ops@example.com', 'ops@example.com', 'local');

    expect($problemi)->toHaveCount(3);
});

/*
 * I domini riservati non sono solo `example.com`: `.test`, `.invalid`, `.localhost` e `.example`
 * (RFC 2606 e 6761) non recapitano allo stesso modo, e un `admin@quaeris.test` sembra vero a colpo
 * d'occhio.
 */
test('riconosce tutti i domini riservati, non solo example.com', function (string $indirizzo): void {
    $problemi = continuitaBuona()->execute($indirizzo, 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toHaveCount(1, $indirizzo.' dovrebbe essere riconosciuto come di esempio');
})->with([
    'ops@example.com',
    'ops@example.net',
    'ops@example.org',
    'ops@quaeris.test',
    'ops@quaeris.invalid',
    'ops@quaeris.localhost',
    'ops@sub.example.com',
]);

/*
 * Il contrario: un dominio vero che somiglia a uno riservato non deve far fallire il check. Se
 * `example-srl.it` fosse letto come riservato, un gestore con quel dominio non riceverebbe mai un
 * avviso e il check direbbe che va tutto bene.
 */
test('non scambia per riservato un dominio vero che gli somiglia', function (string $indirizzo): void {
    $problemi = continuitaBuona()->execute($indirizzo, 'continuita@gestore-reale.it', 's3');

    expect($problemi)->toBe([], $indirizzo.' e\' un dominio vero');
})->with([
    'ops@example-srl.it',
    'ops@testsrl.it',
    'ops@viveracqua.it',
    'ops@example.com.gestore.it',
]);
