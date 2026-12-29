<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\CacheResource\Pages;

use Filament\Actions\ActionGroup;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Actions\Header\ArtisanHeaderAction;
use Modules\Xot\Filament\Resources\CacheResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

/**
 * @see CacheResource
 */
class ListCaches extends XotBaseListRecords
{
    public TableLayoutEnum $layoutView = TableLayoutEnum::LIST;

    protected static string $resource = CacheResource::class;

    public function getHeaderWidgets(): array
    {
        return [
            // Clock::make(),
        ];
    }

    /**
     * Comandi tecnici sulla cache: un solo menu neutro invece di quattro pulsanti pieni.
     *
     * @return array<string, ActionGroup>
     */
    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            'commands' => ActionGroup::make([
                ArtisanHeaderAction::make('route:list'),
                ArtisanHeaderAction::make('icons:cache'),
                ArtisanHeaderAction::make('filament:cache-components'),
                ArtisanHeaderAction::make('filament:clear-cached-components')->requiresConfirmation(),
            ])
                ->label(__('xot::cache.groups.commands'))
                ->icon('heroicon-o-command-line')
                ->button()
                ->color('gray'),
        ];
    }
}
