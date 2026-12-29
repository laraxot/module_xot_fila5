<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Widgets;

use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;

/**
 * Widget di test per verificare la registrazione Livewire.
 */
class TestWidget extends XotBaseWidget
{
    use SuperAdminOnlyTrait;

    protected int|string|array $columnSpan = 'full';

    /**
     * Determina se il widget deve essere visibile.
     */
    public static function canView(): bool
    {
        return app()->isLocal() && static::canAccess();
    }
}
