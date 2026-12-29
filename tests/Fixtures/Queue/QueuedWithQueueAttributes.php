<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Queue;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\Timeout;
use Illuminate\Queue\Attributes\Tries;

/** Campione giusto con gli attributi di Laravel invece delle proprieta' (#1343). */
#[Tries(2)]
#[Timeout(30)]
final class QueuedWithQueueAttributes implements ShouldQueue
{
    // ...
}
