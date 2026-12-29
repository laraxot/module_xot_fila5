<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Queue;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

/**
 * Export Laravel Excel in coda che dichiara tentativi e timeout (#1343): serve a provare che i job di
 * Laravel Excel non li leggono.
 */
final class ExcelExportDeclaringRetryLimits implements FromCollection, ShouldQueue
{
    public int $tries = 2;

    public int $timeout = 100;

    /** @return Collection<int, array<int, string>> */
    public function collection(): Collection
    {
        return new Collection([['a']]);
    }
}
