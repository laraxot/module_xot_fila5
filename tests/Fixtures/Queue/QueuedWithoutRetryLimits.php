<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Queue;

use Illuminate\Contracts\Queue\ShouldQueue;

/** Campione sbagliato per la guardia dei limiti in coda (#1343): in coda, senza tentativi ne' timeout. */
final class QueuedWithoutRetryLimits implements ShouldQueue
{
    // ...
}
