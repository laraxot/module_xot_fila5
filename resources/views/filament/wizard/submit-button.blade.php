<?php

declare(strict_types=1);
?>
@if (\Illuminate\Support\Facades\View::exists('pub_theme::filament.wizard.submit-button'))
    @include('pub_theme::filament.wizard.submit-button')
@else
    <x-filament::button type="submit">
        {{ __('xot::xot_base_resource_form.actions.submit.label') }}
    </x-filament::button>
@endif
