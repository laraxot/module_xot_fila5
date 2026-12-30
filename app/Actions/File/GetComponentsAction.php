<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\File;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Xot\Datas\ComponentFileData;
use Safe\Exceptions\JsonException;
use Spatie\LaravelData\DataCollection;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

use function Safe\json_decode;
use function Safe\json_encode;
use function Safe\touch;

/**
 * Scansiona una cartella di classi componente, ne ricava nome, classe e namespace, e li salva in
 * `_components.json` come cache.
 */
class GetComponentsAction
{
    use QueueableAction;

    /**
     * Undocumented function.
     *
     * @return DataCollection<int, ComponentFileData>
     */
    public function execute(
        string $path,
        string $namespace,
        string $prefix,
        bool $force_recreate = false,
    ): DataCollection {
        Assert::string(
            $namespace = Str::replace('/', '\\', $namespace),
            '['.__LINE__.']['.class_basename(static::class).']',
        );
        $components_json = $path.'/_components.json';
        $components_json = app(FixPathAction::class)->execute($components_json);

        $path = app(FixPathAction::class)->execute($path);

        if (! File::exists($path)) {
            if (Str::startsWith($path, base_path('Modules'))) {
                File::makeDirectory($path, 0o755, true, true);
            }
        }

        $exists = File::exists($components_json);

        // La cache va rifatta se nella cartella c'e' un file piu' recente: prima un comando o un componente nuovo
        // restava invisibile finche' qualcuno non cancellava a mano _components.json (es. predict:ai-* non
        // registrati e quindi mai eseguiti dallo scheduler; audit di rilascio 17/11/2026).
        if ($exists && $this->isStale($path, $components_json)) {
            $force_recreate = true;
        }

        $cached = $exists ? $this->readCache($components_json) : [];

        if ($exists && ! $force_recreate) {
            /** @var array<int, array<string, mixed>> $comps */
            $comps = array_values($cached);

            // Un elenco vuoto non basta: un provider col namespace sbagliato ne ha salvato uno in Xot e 18 comandi sono spariti.
            // Rileggere la cartella costa poco proprio quando e' vuota davvero.
            if ($comps !== [] && $this->hasCurrentSchema($comps)) {
                return ComponentFileData::collection($comps);
            }

            // Cache scritta da uno schema precedente (name/class/ns rinominati o
            // mancanti): rigenerare invece di far fallire il boot dell'app con
            // "Typed property ...::$name must not be accessed before
            // initialization" alla prima lettura di un DTO incompleto.
        }

        $files = File::allFiles($path);
        $comps = [];

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $class_name = $file->getFilenameWithoutExtension();
            $relative_path = $file->getRelativePath();
            Assert::string(
                $relative_path = Str::replace('/', '\\', $relative_path),
                '['.__LINE__.']['.class_basename(static::class).']',
            );

            $comp_name = Str::slug(Str::snake(Str::replace('\\', ' ', $class_name)));
            $comp_name = $prefix.$comp_name;
            $comp_ns = $namespace.'\\'.$class_name;

            if ($relative_path !== '') {
                $piece = collect(explode('\\', $relative_path))
                    ->map(fn (string $item) => Str::slug(Str::snake($item)))
                    ->implode('.');

                $comp_name = $prefix.$piece.'.'.Str::slug(Str::snake(Str::replace('\\', ' ', $class_name)));
                $comp_ns = $namespace.'\\'.$relative_path.'\\'.$class_name;
                $class_name = $relative_path.'\\'.$class_name;
            }

            // Il namespace reale sta nel file: la cartella puo' appartenere a un altro modulo
            // (es. Styles in Modules/Comment registrato come Modules\Xot\...).
            $contents = (string) file_get_contents($file->getPathname());
            if (preg_match('/^namespace\s+([^;]+);/m', $contents, $m) === 1) {
                $comp_ns = trim($m[1]).'\\'.basename(str_replace('\\', '/', $comp_ns));
            }

            // Un file che non dichiara la classe attesa (copia, prova, namespace sbagliato) si salta con un avviso:
            // prima l'eccezione fermava l'avvio di tutta l'applicazione (sito e artisan in 500).
            if (! class_exists($comp_ns)) {
                Log::warning('GetComponentsAction: classe non trovata, file ignorato', ['class' => $comp_ns, 'file' => $file->getPathname()]);

                continue;
            }

            /** @var class-string<object> $comp_ns */
            $reflection = new \ReflectionClass($comp_ns);
            if ($reflection->isAbstract()) {
                continue;
            }

            $comps[] = ComponentFileData::from([
                'name' => $comp_name,
                'class' => $class_name,
                'ns' => $comp_ns,
            ])->toArray();
        }

        // Si confronta l'elenco, non il testo ne' l'ordine: una cache versionata con gli a capo veniva riscritta su una riga e
        // risultava sempre modificata in git. Se l'elenco e' lo stesso si aggiorna solo la data: senza, `isStale()` resterebbe
        // vero e la cartella si rileggerebbe per intero a ogni richiesta.
        if ($exists && $this->byNamespace($cached) === $this->byNamespace($comps)) {
            if (is_writable($components_json)) {
                touch($components_json);
            }
        } else {
            File::put($components_json, json_encode($comps, JSON_THROW_ON_ERROR));
        }

        return ComponentFileData::collection($comps);
    }

    /**
     * Il contenuto della cache, vuoto se il file non e' JSON valido (scrittura interrotta, marcatori di conflitto): si rigenera
     * invece di fermare l'avvio di sito e artisan.
     *
     * @return array<array-key, mixed>
     */
    private function readCache(string $componentsJson): array
    {
        try {
            $decoded = json_decode(File::get($componentsJson), true);
        } catch (JsonException) {
            Log::warning('GetComponentsAction: cache non leggibile, la rigenero', ['file' => $componentsJson]);

            return [];
        }

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * L'elenco indicizzato per classe e ordinato, per confrontarne due senza guardare come sono scritti.
     *
     * @param  array<array-key, mixed>  $comps
     * @return array<array-key, mixed>
     */
    private function byNamespace(array $comps): array
    {
        $indexed = array_column($comps, null, 'ns');
        ksort($indexed);

        return $indexed;
    }

    /**
     * @param  array<int, array<string, mixed>>  $comps
     */
    private function hasCurrentSchema(array $comps): bool
    {
        foreach ($comps as $comp) {
            if (
                ! isset($comp['name'], $comp['class'], $comp['ns'])
                || ! is_string($comp['name']) || $comp['name'] === ''
                || ! is_string($comp['class']) || $comp['class'] === ''
                || ! is_string($comp['ns']) || $comp['ns'] === ''
            ) {
                return false;
            }
        }

        return true;
    }

    /**
     * Cache vecchia se la cartella (o una sua sottocartella diretta) e' cambiata dopo: aggiungere, togliere o
     * rinominare un file cambia la data della cartella. Poche chiamate stat a ogni avvio, nessuna lettura di file.
     */
    private function isStale(string $path, string $componentsJson): bool
    {
        $cacheTime = File::lastModified($componentsJson);
        foreach ([$path, ...File::directories($path)] as $dir) {
            if (! \is_string($dir)) {
                continue;
            }
            if (File::lastModified($dir) > $cacheTime) {
                return true;
            }
        }

        return false;
    }
}
