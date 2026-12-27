<?php

declare(strict_types=1);

use Filament\Support\Contracts\HasLabel;
use Illuminate\Support\Facades\Lang;
use Modules\Xot\Tests\Fixtures\Enums\TestEnum;
use Modules\Xot\Tests\Fixtures\Filament\Resources\ProbeResource;
use Modules\Xot\Tests\XotBaseTestCase;

uses(XotBaseTestCase::class)->group('no-db');

/*
 * XotBaseResource::globalSearchDetails(): dettagli dei risultati della ricerca globale con le etichette del file lingua
 * della risorsa (`fields.<campo>.label`), senza valori vuoti. Vedi Modules/Xot/docs/wiki/filament-panel-features.md.
 */

enum GlobalSearchDetailsStatusEnum: string implements HasLabel
{
    case OPEN = 'open';

    public function getLabel(): string
    {
        return 'Aperta';
    }
}

it('labels the details from the resource lang file and skips empty values', function (): void {
    app()->setLocale('it');
    $prefix = str_replace('.fields.code.label', '', ProbeResource::callGetKeyTrans('fields.code.label'));
    [$namespace, $group] = explode('::', $prefix);
    Lang::addLines([
        $group.'.fields.code.label' => 'Codice',
        $group.'.fields.status.label' => 'Stato',
        $group.'.fields.kind.label' => 'Tipo',
        $group.'.fields.weight.label' => 'Peso',
    ], 'it', $namespace);

    expect(ProbeResource::globalSearchDetails([
        'code' => 'AB-1',
        'status' => GlobalSearchDetailsStatusEnum::OPEN,
        'kind' => TestEnum::ALPHA,
        'weight' => 12,
        'plate' => null,
        'notes' => '',
    ]))->toBe([
        'Codice' => 'AB-1',
        'Stato' => 'Aperta',
        'Tipo' => 'alpha',
        'Peso' => '12',
    ]);
});
