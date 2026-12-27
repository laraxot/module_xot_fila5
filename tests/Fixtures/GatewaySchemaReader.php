<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Actions\Gateways\Concerns\ReadsGatewaySchema;

/** Espone i metodi protetti di ReadsGatewaySchema al test. */
final class GatewaySchemaReader
{
    use ReadsGatewaySchema {
        column as public;
        tenantColumn as public;
        tenantMatches as public;
        stringAttribute as public;
        intAttribute as public;
        payloadInt as public;
        payloadString as public;
        firstExistingModel as public;
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     */
    public function scope(Builder $query, string $modelClass, int $teamId): bool
    {
        return $this->scopeTenant($query, $modelClass, $teamId);
    }
}
