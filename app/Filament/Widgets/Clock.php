<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Widgets;

class Clock extends XotBaseWidget
{
    public string $start = '';

    public function mount(): void
    {
        $this->begin();
    }

    public function begin(): void
    {
        $this->start = now()->format('Y-m-d H:i:s');
    }
}
