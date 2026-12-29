<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\ModuleResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Modules\Xot\Models\Module;
use Override;

class ModulesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Module>
     */
    protected static string $model = Module::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'description' => TextColumn::make('description')->searchable()->wrap()->limit(100),
            'status' => IconColumn::make('status')->boolean()->sortable(),
            'priority' => TextColumn::make('priority')->numeric()->sortable(),
            'path' => TextColumn::make('path')->limit(60)->wrap()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('xot::modules.table.empty_heading'))
            ->emptyStateDescription(__('xot::modules.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'status' => TernaryFilter::make('status')
                ->label(__('xot::modules.filters.status.label')),
        ];
    }
}
