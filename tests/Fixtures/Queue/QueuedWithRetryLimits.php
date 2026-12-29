<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Queue;

use Illuminate\Contracts\Queue\ShouldQueue;

/** Campione giusto per la guardia dei limiti in coda (#1343): tentativi e timeout come proprieta'. */
class QueuedWithRetryLimits implements ShouldQueue
{
    public int $tries = 2;

    public int $timeout = 30;
}
