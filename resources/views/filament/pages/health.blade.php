<?php

declare(strict_types=1);
?>
<x-filament-panels::page>


    @if ($lastRanAt)
        <div
            class="{{ $lastRanAt->diffInMinutes() > 5 ? 'text-danger-700 dark:text-danger-400' : 'text-gray-600 dark:text-gray-200' }} text-base text-center font-medium">
            {{ __('xot::health.page.last_check.label') }}
            {{ $lastRanAt->diffForHumans() }}
        </div>
    @else
        <x-filament::section>
            <x-slot name="heading">{{ __('xot::health.page.never_run.heading') }}</x-slot>
            <p>{{ __('xot::health.page.never_run.description') }}</p>
        </x-filament::section>
    @endif

</x-filament-panels::page>
