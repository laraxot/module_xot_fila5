<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Queue;

/** Campione giusto per eredita' (#1343): i limiti arrivano dalla classe madre. */
final class QueuedInheritingRetryLimits extends QueuedWithRetryLimits
{
    // ...
}
