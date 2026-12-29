<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Correzioni WCAG 2.2 AA dei pannelli (#1315): il foglio e' registrato e i selettori sono ancora quelli di Filament.
 * Se un aggiornamento di Filament rinomina una classe il foglio smette di agire senza errori: qui si vede.
 */
test('il foglio accessibility e\' servito ai pannelli e punta a classi che Filament usa ancora', function (): void {
    $sheet = File::get(module_path('Xot', 'public/css/accessibility.css'));
    $provider = File::get(module_path('Xot', 'app/Providers/Filament/AdminPanelProvider.php'));
    $filament = File::get(public_path('css/filament/filament/app.css'));

    expect($provider)->toContain("'accessibility'");

    foreach (['fi-btn', 'fi-outlined', 'fi-input-wrp-label', 'fi-select-input-value-remove-btn', '--dark-bg', '--dark-hover-bg'] as $name) {
        expect($sheet)->toContain($name)->and($filament)->toContain($name);
    }
});
