<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;

/** Tabella creata dal test di ReadsGatewaySchema, solo dentro la sua transazione. */
class GatewaySchemaFixtureModel extends Model
{
    protected $table = 'gateway_schema_fixtures';

    protected $guarded = [];

    public $timestamps = false;
}
