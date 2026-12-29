<?php

declare(strict_types=1);
?>
<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm" role="status" aria-live="polite">
                {{ __('xot::widgets.clock.server_time') }}: <strong>{{ $start }}</strong>
            </p>
            <x-filament::button wire:click="begin" wire:loading.attr="disabled" wire:target="begin">
                {{ __('xot::widgets.clock.refresh') }}
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
