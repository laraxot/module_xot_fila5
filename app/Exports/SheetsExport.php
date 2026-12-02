<?php

declare(strict_types=1);

namespace Modules\Xot\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Un file con piu' fogli, uno per gruppo di righe che condividono le stesse colonne.
 */
final class SheetsExport implements Export, WithMultipleSheets
{
    /**
     * @param  list<TitledCollectionExport>  $sheets
     */
    public function __construct(private readonly array $sheets) {}

    /**
     * @return list<TitledCollectionExport>
     */
    public function sheets(): array
    {
        return $this->sheets;
    }
}
