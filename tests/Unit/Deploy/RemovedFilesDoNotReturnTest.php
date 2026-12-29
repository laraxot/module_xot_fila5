<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

/*
 * quaeris-tv/base_quaeris_fila5#1311 — i file tolti di proposito non tornano con la sincronizzazione dei moduli.
 *
 * Si esegue lo script vero (.github/check-file-tornati.php) su un repository sintetico sotto laravel/storage.
 */
final class RemovedFilesRepository
{
    public readonly string $root;

    public function __construct()
    {
        $this->root = dirname(__DIR__, 5).'/storage/framework/testing/file-tornati-1311-'.bin2hex(random_bytes(6));
        (new Filesystem)->ensureDirectoryExists($this->root);
        $this->git('init', '--quiet', '--initial-branch=dev');
        $this->commit(['a.php' => 'uno', 'con spazio e à.php' => 'due', 'resta.php' => 'tre']);
        $this->commit(['a.php' => null, 'con spazio e à.php' => null]);
        $this->git('tag', 'partenza');
    }

    /** @param array<string, string|null> $files contenuto, oppure null per togliere il file */
    public function commit(array $files): void
    {
        $filesystem = new Filesystem;
        foreach ($files as $path => $content) {
            $target = $this->root.'/'.$path;
            if ($content === null) {
                $filesystem->delete($target);

                continue;
            }
            $filesystem->ensureDirectoryExists(dirname($target));
            $filesystem->put($target, $content);
        }
        $this->git('add', '--all');
        $this->git('-c', 'user.name=Prova', '-c', 'user.email=prova@example.test', '-c', 'commit.gpgsign=false', 'commit', '--quiet', '-m', 'prova');
    }

    public function git(string ...$arguments): void
    {
        (new Process(['git', ...$arguments], $this->root))->mustRun();
    }

    /** @return array{int|null, string} */
    public function check(string ...$arguments): array
    {
        $process = new Process([PHP_BINARY, dirname(__DIR__, 6).'/.github/check-file-tornati.php', ...$arguments], $this->root);
        $process->run();

        return [$process->getExitCode(), $process->getOutput().$process->getErrorOutput()];
    }

    public function delete(): void
    {
        (new Filesystem)->deleteDirectory($this->root);
    }
}

test('un file tolto che torna identico ferma la pubblicazione e nomina il commit', function (): void {
    $repository = new RemovedFilesRepository;
    try {
        $repository->commit(['a.php' => 'uno', 'con spazio e à.php' => 'due', 'nuovo.php' => 'quattro']);
        [$exit, $output] = $repository->check('partenza', 'HEAD');

        expect($exit)->toBe(1)
            ->and($output)->toContain('tornano identici: 2')
            ->and($output)->toContain('a.php')
            ->and($output)->toContain('con spazio e à.php')
            ->and($output)->not->toContain('nuovo.php');
    } finally {
        $repository->delete();
    }
});

test('un file riscritto da capo avvisa, e con --rigoroso ferma', function (): void {
    $repository = new RemovedFilesRepository;
    try {
        $repository->commit(['a.php' => 'riscritto']);

        expect($repository->check('partenza', 'HEAD')[0])->toBe(0)
            ->and($repository->check('partenza', 'HEAD')[1])->toContain('contenuto nuovo: 1')
            ->and($repository->check('--rigoroso', 'partenza', 'HEAD')[0])->toBe(1);
    } finally {
        $repository->delete();
    }
});

test('un ritorno dichiarato con il motivo passa, senza motivo il controllo si ferma', function (): void {
    $repository = new RemovedFilesRepository;
    try {
        $repository->commit(['a.php' => 'uno', '.github/file-tornati-ammessi.txt' => "a.php # serve ancora alla stampa\n"]);
        expect($repository->check('partenza', 'HEAD')[0])->toBe(0);

        $repository->commit(['.github/file-tornati-ammessi.txt' => "a.php\n"]);
        expect($repository->check('partenza', 'HEAD')[0])->toBe(2);
    } finally {
        $repository->delete();
    }
});

test('torna una versione piu\' vecchia di quella tolta: e\' comunque un ritorno', function (): void {
    $repository = new RemovedFilesRepository;
    try {
        $repository->commit(['b.php' => 'prima']);
        $repository->commit(['b.php' => 'seconda']);
        $repository->commit(['b.php' => null]);
        $repository->git('tag', 'dopo');
        $repository->commit(['b.php' => 'prima']);

        expect($repository->check('dopo', 'HEAD')[0])->toBe(1);
    } finally {
        $repository->delete();
    }
});

test('una dichiarazione vecchia non copre un nuovo ritorno', function (): void {
    $repository = new RemovedFilesRepository;
    try {
        $repository->commit(['a.php' => 'uno', '.github/file-tornati-ammessi.txt' => "a.php # serve ancora alla stampa\n"]);
        $repository->commit(['a.php' => null]);
        $repository->git('tag', 'dopo');
        $repository->commit(['a.php' => 'uno']);

        expect($repository->check('dopo', 'HEAD')[0])->toBe(1);
    } finally {
        $repository->delete();
    }
});

test('un riferimento che non esiste non da\' mai verde', function (): void {
    $repository = new RemovedFilesRepository;
    try {
        [$exit, $output] = $repository->check('inesistente', 'HEAD');

        expect($exit)->toBe(2)->and($output)->toContain('Controllo impossibile');
    } finally {
        $repository->delete();
    }
});
