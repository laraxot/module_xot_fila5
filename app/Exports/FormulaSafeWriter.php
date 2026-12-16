<?php

declare(strict_types=1);

namespace Modules\Xot\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Files\TemporaryFile;
use Maatwebsite\Excel\Writer;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Iterator;

use function Safe\preg_match;

/**
 * Writer di Laravel Excel con le formule neutralizzate nei CSV. Il CSV non ha tipi: un testo che comincia per
 * = + - @, tab o CR viene eseguito da chi apre il file. `XotServiceProvider` lo lega al posto di quello di serie, che
 * download, salvataggi e job in coda risolvono dal container. Per XLSX basta il tipo della cella:
 * {@see FormulaSafeValueBinder}.
 */
class FormulaSafeWriter extends Writer
{
    /**
     * La regola, una sola: la usano anche i CSV scritti con `fputcsv`. L'apostrofo rende il testo testo; i numeri,
     * negativi compresi, restano numeri, e così i telefoni `+39 333 1234567`: con sole cifre e spazi non si
     * chiama nulla, e un apostrofo resterebbe nel contatto reimportato.
     */
    public static function neutralise(string $text): string
    {
        $trimmed = ltrim($text, " \t\r");
        $formula = $trimmed !== '' && \in_array($trimmed[0], ['=', '+', '-', '@'], true) && ! is_numeric($trimmed)
            && preg_match('/^\+\d[\d ]*$/D', $trimmed) !== 1;

        return $formula || str_starts_with($text, "\t") || str_starts_with($text, "\r") ? "'".$text : $text;
    }

    #[\Override]
    public function write(Export $export, TemporaryFile $temporaryFile, string $writerType): TemporaryFile
    {
        // `$this->spreadsheet` e' nullable sul Writer di Maatwebsite: a questo punto del flusso e'
        // sempre valorizzato, ma se non lo fosse non ci sarebbe nessuna cella da neutralizzare, e
        // iterare su null sarebbe un errore invece che un non-fare-niente.
        if ($writerType === Excel::CSV && $this->spreadsheet instanceof Spreadsheet) {
            foreach (new Iterator($this->spreadsheet) as $sheet) {
                foreach ($sheet->getCellCollection()->getCoordinates() as $coordinate) {
                    $cell = $sheet->getCell($coordinate);
                    $value = $cell->getValue();
                    $text = $value instanceof RichText ? $value->getPlainText() : $value;
                    if (\is_string($text) && ($safe = self::neutralise($text)) !== $text) {
                        $cell->setValueExplicit($safe, DataType::TYPE_STRING);
                    }
                }
            }
        }

        return parent::write($export, $temporaryFile, $writerType);
    }
}
