<?php

declare(strict_types=1);

use Filament\Support\Colors\Color;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Mockery\MockInterface;
use Modules\Xot\Actions\PaDesignColorsAction;
use Modules\Xot\Filament\Resources\CacheLockResource\Tables\CacheLocksTable;
use Modules\Xot\Filament\Resources\CacheResource\Tables\CachesTable;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Scelte comuni a tutti gli elenchi e ai pulsanti del back office.
 *
 * @see Modules/UI/docs/linee-guida-interfaccia.md
 */

test('il pulsante primario puo usare testo bianco sul verde del marchio', function (): void {
    $primary = app(PaDesignColorsAction::class)->filamentPalette()['primary'];

    foreach ([500, 600] as $shade) {
        Assert::assertGreaterThanOrEqual(
            Color::WCAG_AA_TEXT,
            Color::calculateContrastRatio($primary[$shade], 'oklch(1 0 0)'),
            "tonalita {$shade}",
        );
    }
    Assert::assertSame('rgb(0, 122, 82)', Color::convertToRgb($primary[500]));
});

test('reimpostare i filtri non ha l aspetto di un azione che cancella', function (): void {
    /** @var HasTable&MockInterface $livewire */
    $livewire = Mockery::mock(HasTable::class);
    $table = Table::make($livewire)->filters([Filter::make('prova')]);

    Assert::assertSame('gray', $table->getFiltersResetAction()->getColor());
});

test('gli elenchi ordinano sulla chiave primaria del modello', function (string $tableClass, string $expected): void {
    $method = new ReflectionMethod($tableClass, 'getDefaultTableSortColumn');

    $table = app($tableClass);
    Assert::assertIsObject($table);
    Assert::assertSame($expected, $method->invoke($table));
})->with([
    'cache' => [CachesTable::class, 'cache.key'],
    'cache_locks' => [CacheLocksTable::class, 'cache_locks.key'],
]);
