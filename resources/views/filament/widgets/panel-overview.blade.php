<?php

declare(strict_types=1);
?>
<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <x-heroicon-o-squares-2x2 class="h-5 w-5" aria-hidden="true" />
                {{ __('xot::widgets.panel_overview.title') }}
            </div>
        </x-slot>

        <x-slot name="description">
            {{ __('xot::widgets.panel_overview.description') }}
        </x-slot>

        @php
            $entries = $this->getEntries();
        @endphp

        @if(count($entries) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
                @foreach($entries as $entry)
                    <a
                        href="{{ $entry['url'] }}"
                        class="group block p-3 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-primary-300 dark:hover:border-primary-600 hover:shadow-sm focus-visible:ring-2 focus-visible:ring-primary-500 transition-all duration-150"
                    >
                        <div class="flex items-center gap-2">
                            <x-dynamic-component :component="$entry['icon']" class="h-5 w-5 shrink-0 text-primary-600 dark:text-primary-400" aria-hidden="true" />
                            <span class="text-sm font-medium text-gray-900 dark:text-gray-100 group-hover:text-primary-600 dark:group-hover:text-primary-400 break-words min-w-0">
                                {{ $entry['label'] }}
                            </span>
                        </div>
                        @if($entry['group'] !== '')
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400 break-words min-w-0">{{ $entry['group'] }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <x-heroicon-o-squares-2x2 class="mx-auto h-12 w-12 text-gray-400" aria-hidden="true" />
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                    {{ __('xot::widgets.panel_overview.empty.title') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('xot::widgets.panel_overview.empty.description') }}
                </p>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
