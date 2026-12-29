<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources;

use Modules\Xot\Filament\Resources\CacheResource\Pages\ListCaches;
use Modules\Xot\Filament\Traits\RequiresExistingTableTrait;
use Modules\Xot\Models\Cache;

class CacheResource extends XotBaseResource
{
    use RequiresExistingTableTrait;

    protected static ?string $model = Cache::class;

    #[\Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListCaches::route('/'),
        ];
    }
}
