<?php

declare(strict_types=1);

namespace Modules\Xot\Datas;

/**
 * Che cosa contiene un archivio di backup, misurato PRIMA di scrivere sul database.
 *
 * REQ-34 della gara Viveracqua (module_quaeris_fila5#169): un ripristino sbagliato fa piu' danno
 * del guasto che doveva riparare, quindi l'archivio si guarda prima e, se non e' leggibile, il
 * ripristino non parte. `problems` elenca i motivi per cui non e' ripristinabile: e' vuoto solo
 * quando ogni dump e' stato aperto e riconosciuto.
 */
final readonly class BackupArchiveData
{
    /**
     * @param  string  $path  percorso dell'archivio sul disco locale
     * @param  int  $size  byte dell'archivio
     * @param  bool  $encrypted  almeno una voce e' cifrata (BACKUP_ARCHIVE_PASSWORD)
     * @param  array<string, int>  $databaseDumps  nome della voce => byte non compressi del dump
     * @param  int  $fileCount  voci che non sono dump (i file di storage)
     * @param  list<string>  $problems  perche' l'archivio non e' ripristinabile
     */
    public function __construct(
        public string $path,
        public int $size,
        public bool $encrypted,
        public array $databaseDumps,
        public int $fileCount,
        public array $problems,
    ) {}

    public function isRestorable(): bool
    {
        return $this->databaseDumps !== [] && $this->problems === [];
    }

    /**
     * La voce del dump di una connessione, se una sola la nomina.
     *
     * spatie/laravel-backup scrive un file per connessione sotto `db-dumps/` e ne mette il nome
     * nel nome del file. Due voci che contengono lo stesso nome (`user` dentro `limesurvey_user`)
     * non si scelgono da sole: chi chiama deve passare la voce con `--dump`.
     */
    public function dumpFor(string $connection): ?string
    {
        $matches = array_values(array_filter(
            array_keys($this->databaseDumps),
            static fn (string $entry): bool => str_contains(basename($entry), $connection),
        ));

        return count($matches) === 1 ? $matches[0] : null;
    }
}
