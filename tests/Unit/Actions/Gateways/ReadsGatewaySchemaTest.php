<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Actions\Gateways;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Tests\Fixtures\GatewaySchemaFixtureModel;
use Modules\Xot\Tests\Fixtures\GatewaySchemaReader;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

beforeEach(function (): void {
    $connection = (new GatewaySchemaFixtureModel)->getConnectionName();
    Schema::connection($connection)->dropIfExists('gateway_schema_fixtures');
    Schema::connection($connection)->create('gateway_schema_fixtures', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('tenant_id')->nullable();
        $table->string('label')->nullable();
        $table->string('code')->nullable();
        $table->string('qty')->nullable();
    });
});

test('legge solo colonne che esistono davvero, nell\'ordine dei candidati', function (): void {
    $reader = new GatewaySchemaReader;

    Assert::assertSame('label', $reader->column(GatewaySchemaFixtureModel::class, ['name', 'label', 'code']));
    Assert::assertNull($reader->column(GatewaySchemaFixtureModel::class, ['name', 'title']));
    Assert::assertNull($reader->column(\stdClass::class, ['label']), 'mai la tabella di una classe che non e\' un modello');
    Assert::assertSame('tenant_id', $reader->tenantColumn(GatewaySchemaFixtureModel::class));
});

test('filtra per tenant e nega senza tenant valido', function (): void {
    $reader = new GatewaySchemaReader;
    GatewaySchemaFixtureModel::query()->create(['tenant_id' => 1, 'label' => 'A']);
    GatewaySchemaFixtureModel::query()->create(['tenant_id' => 2, 'label' => 'B']);

    $query = GatewaySchemaFixtureModel::query();
    Assert::assertTrue($reader->scope($query, GatewaySchemaFixtureModel::class, 2));
    Assert::assertSame(['B'], $query->pluck('label')->all());
    Assert::assertFalse($reader->scope(GatewaySchemaFixtureModel::query(), GatewaySchemaFixtureModel::class, 0));

    $first = GatewaySchemaFixtureModel::query()->where('label', 'A')->firstOrFail();
    Assert::assertTrue($reader->tenantMatches($first, 1));
    Assert::assertFalse($reader->tenantMatches($first, 2));
});

test('attributi tipizzati: primo valore valido tra le colonne esistenti', function (): void {
    $reader = new GatewaySchemaReader;
    $row = GatewaySchemaFixtureModel::query()->create(['tenant_id' => 1, 'label' => '  ', 'code' => ' V-12 ', 'qty' => '-7']);

    Assert::assertSame('V-12', $reader->stringAttribute($row, ['missing', 'label', 'code']));
    Assert::assertSame(-7, $reader->intAttribute($row, ['missing', 'qty']));
    Assert::assertNull($reader->intAttribute($row, ['code']));
});

test('payload: interi positivi e testi entro il limite, altrimenti null', function (): void {
    $reader = new GatewaySchemaReader;
    $payload = ['a' => 5, 'b' => '12', 'c' => 0, 'd' => '-3', 'e' => ' vite ', 'f' => str_repeat('x', 11), 'g' => '  '];

    Assert::assertSame(5, $reader->payloadInt($payload, 'a'));
    Assert::assertSame(12, $reader->payloadInt($payload, 'b'));
    Assert::assertNull($reader->payloadInt($payload, 'c'));
    Assert::assertNull($reader->payloadInt($payload, 'd'));
    Assert::assertNull($reader->payloadInt($payload, 'missing'));
    Assert::assertSame('vite', $reader->payloadString($payload, 'e'));
    Assert::assertNull($reader->payloadString($payload, 'f', 10), 'mai troncato in silenzio');
    Assert::assertNull($reader->payloadString($payload, 'g'));
});

test('primo modello Eloquent esistente tra i candidati', function (): void {
    $reader = new GatewaySchemaReader;

    Assert::assertSame(
        GatewaySchemaFixtureModel::class,
        $reader->firstExistingModel(['Modules\Xot\Models\DoesNotExist', \stdClass::class, GatewaySchemaFixtureModel::class]),
    );
    Assert::assertNull($reader->firstExistingModel(['Modules\Xot\Models\DoesNotExist']));
});
