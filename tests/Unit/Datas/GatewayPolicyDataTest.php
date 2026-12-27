<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Datas;

use Modules\Xot\Datas\GatewayPolicyData;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('senza configurazione nessun ruolo e nessuna chiave: fail-closed', function (): void {
    config(['xra.gateway' => null]);
    $policy = GatewayPolicyData::make();

    Assert::assertNull($policy->roleOf(['role' => 'owner']));
    Assert::assertFalse($policy->allowsRole(['role' => 'admin']));
    Assert::assertFalse($policy->hasForbiddenKeys(['price' => 1]));
});

test('ruoli dal file del tenant: canonico e alias, esatti', function (): void {
    config(['xra.gateway.roles' => ['owner' => ['titolare'], 'worker' => ['operaio']]]);
    $policy = GatewayPolicyData::make();

    Assert::assertSame('owner', $policy->roleOf(['role' => 'owner']));
    Assert::assertSame('owner', $policy->roleOf(['role' => 'titolare']));
    Assert::assertSame('worker', $policy->roleOf(['role' => 'operaio']));
    Assert::assertNull($policy->roleOf(['role' => 'Titolare']));
    Assert::assertNull($policy->roleOf(['role' => 7]));
    Assert::assertNull($policy->roleOf([]));
    Assert::assertTrue($policy->allowsRole(['role' => 'operaio']));
    Assert::assertTrue($policy->allowsRole(['role' => 'operaio'], ['worker']));
    Assert::assertFalse($policy->allowsRole(['role' => 'operaio'], ['owner']));
});

test('chiavi vietate del payload negano la richiesta', function (): void {
    config(['xra.gateway.forbidden_payload_keys' => ['price', 'cost']]);
    $policy = GatewayPolicyData::make();

    Assert::assertTrue($policy->hasForbiddenKeys(['query' => 'vite', 'cost' => null]));
    Assert::assertFalse($policy->hasForbiddenKeys(['query' => 'vite']));
});

test('voci di forma sbagliata scartate, mai un ruolo indovinato', function (): void {
    config(['xra.gateway' => ['roles' => ['owner' => 'titolare', 0 => ['x'], 'worker' => ['operaio', 3, '']], 'forbidden_payload_keys' => 'price']]);
    $policy = GatewayPolicyData::make();

    Assert::assertSame(['owner' => [], 'worker' => ['operaio']], $policy->roles);
    Assert::assertSame([], $policy->forbiddenPayloadKeys);
    Assert::assertNull($policy->roleOf(['role' => 'titolare']));
    Assert::assertNull($policy->roleOf(['role' => 'x']));
});
