<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

use function Safe\file_get_contents;

/*
 * quaeris-tv/base_quaeris_fila5#1326 (Q6) — registro delle lavorazioni: scadenza, perimetri
 * sovrapposti, prenota e rilascia. Si esegue lo script vero (.github/check-coordinamento.php)
 * su un registro sintetico sotto laravel/storage, mai su docs/coordinamento-agenti.md.
 */

/** @param list<string> $args */
function coordinationRun(array $args): Process
{
    $repo = dirname(__DIR__, 6);
    $process = new Process(['php', $repo.'/.github/check-coordinamento.php', ...$args], $repo);
    $process->run();

    return $process;
}

function coordinationRegistry(): string
{
    $path = dirname(__DIR__, 5).'/storage/framework/testing/coordinamento-1326-'.bin2hex(random_bytes(6)).'.md';
    (new Filesystem)->ensureDirectoryExists(dirname($path));
    (new Filesystem)->put($path, "# R\n\n## In corso\n\n| Data | Chi | Cosa | Perimetro file | Stato |\n|---|---|---|---|---|\n"
        ."| 2026-12-25 | alfa | lavoro | `laravel/Modules/User/app/Foo.php` | in corso |\n"
        ."| 2026-12-01 | vecchio | dimenticato | `docs/a.md` | in corso |\n"
        ."| 2026-12-25 | chiuso | finito | `docs/a.md` | conclusa 2026-12-25: fatto |\n"
        ."\n## Concluse\n\n| Lavorazione | Issue | Esito | Chiusa |\n|---|---|---|---|\n");

    return $path;
}

test('i casi interni dello script passano (--self-test)', function (): void {
    $process = coordinationRun(['--self-test']);

    expect($process->getExitCode())->toBe(0, $process->getOutput().$process->getErrorOutput())
        ->and($process->getOutput())->toContain('SELF-TEST OK');
});

test('la prenotazione su un perimetro altrui valido e\' rifiutata e il registro non cambia', function (): void {
    $registry = coordinationRegistry();
    $before = file_get_contents($registry);

    $process = coordinationRun(['prenota', '--registro='.$registry, '--oggi=2026-12-25', '--chi=beta', '--cosa=altro', '--file=Modules/User/app/Foo.php']);

    expect($process->getExitCode())->toBe(1)
        ->and($process->getErrorOutput())->toContain('alfa')
        ->and(file_get_contents($registry))->toBe($before);
    (new Filesystem)->delete($registry);
});

test('una prenotazione scaduta non blocca, si segnala, e prenota/rilascia scrivono il registro', function (): void {
    $registry = coordinationRegistry();

    $check = coordinationRun(['--registro='.$registry, '--oggi=2026-12-25']);
    expect($check->getExitCode())->toBe(0)
        ->and($check->getOutput())->toContain('SCADUTA (2026-12-01)')
        ->and($check->getOutput())->not->toContain('SCADUTA (2026-12-25): chiuso')
        ->and($check->getOutput())->toContain("1 gia' chiuse")
        ->and($check->getOutput())->toContain('0 sovrapposizioni');

    $mie = coordinationRun(['--registro='.$registry, '--oggi=2026-12-25', '--chi=vecchio']);
    expect($mie->getOutput())->toContain('tue (vecchio): 0 prenotazioni valide, 1 scadute');

    expect(coordinationRun(['--registro='.$registry, '--oggi=2026-12-25', '--rigido'])->getExitCode())->toBe(1);

    expect(coordinationRun(['prenota', '--registro='.$registry, '--oggi=2026-12-25', '--chi=beta', '--cosa=doc', '--file=docs/a.md'])->getExitCode())->toBe(0);
    expect(file_get_contents($registry))->toContain('| 2026-12-25 | beta | doc | `docs/a.md` | in corso |');

    expect(coordinationRun(['rilascia', '--registro='.$registry, '--oggi=2026-12-26', '--chi=beta', '--cosa=doc', '--esito=fatto'])->getExitCode())->toBe(0);
    $text = file_get_contents($registry);
    expect($text)->toContain('| concluso il 2026-12-26: fatto |')
        ->and(substr($text, 0, (int) strpos($text, '## Concluse')))->not->toContain('| beta |');
    (new Filesystem)->delete($registry);
});
