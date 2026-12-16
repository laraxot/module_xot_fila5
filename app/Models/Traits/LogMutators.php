<?php

declare(strict_types=1);

namespace Modules\Xot\Models\Traits;

use Safe\Exceptions\SafeExceptionInterface;

use function Safe\fclose;
use function Safe\filesize;
use function Safe\fopen;
use function Safe\realpath;
use function Safe\stream_get_contents;

trait LogMutators
{
    /** Tetto di lettura: si mostra la coda, mai il file intero in memoria. */
    private const int MAX_CONTENT_BYTES = 262144;

    public function getFileContentAttribute(?string $value): ?string
    {
        return $this->getFileContent();
    }

    /**
     * Contenuto (coda) del file `<id>.log` in `storage/logs`.
     *
     * L'id arriva dalla rotta: `basename` e il controllo `realpath` impediscono
     * di uscire dalla cartella dei log (`..`, link simbolici verso l'esterno),
     * come fa `GetLogFilePathAction` nella pagina canonica di Activity.
     * File assente o fuori perimetro: stringa vuota, nessun errore esposto.
     */
    public function getFileContent(): string
    {
        try {
            $logsDir = realpath(storage_path('logs'));
            $path = realpath($logsDir.DIRECTORY_SEPARATOR.basename((string) $this->id).'.log');

            if (dirname($path) !== $logsDir || ! is_file($path)) {
                return '';
            }

            $size = filesize($path);
            if ($size === 0) {
                return '';
            }

            $handle = fopen($path, 'rb');

            try {
                if ($size > self::MAX_CONTENT_BYTES) {
                    fseek($handle, $size - self::MAX_CONTENT_BYTES);
                }

                return stream_get_contents($handle);
            } finally {
                fclose($handle);
            }
        } catch (SafeExceptionInterface) {
            return '';
        }
    }
}
