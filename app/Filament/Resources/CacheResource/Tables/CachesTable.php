<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\CacheResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Modules\Xot\Models\Cache;
use Override;

class CachesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Cache>
     */
    protected static string $model = Cache::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'key' => TextColumn::make('key')->searchable()->sortable()->wrap(),
            'expiration' => TextColumn::make('expiration')
                ->since()
                ->dateTimeTooltip()
                ->badge()
                ->color(static fn (int $state): string => Carbon::createFromTimestamp($state)->isPast() ? 'danger' : 'success')
                ->sortable(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('xot::caches.table.empty_heading'))
            ->emptyStateDescription(__('xot::caches.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
