<?php

declare(strict_types=1);

use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\Xot\Providers\Filament\XotBaseMainPanelProvider;

use function Safe\class_parents;
use function Safe\file_get_contents;

/*
 * MFA facoltativa: il pannello principale applica la modalita' del dominio e il profilo la rende attivabile.
 * Test puro (lettura sorgente + reflection), nessun DB.
 *
 * @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
 */

test('the main panel applies the domain MFA mode like the module panels', function (): void {
    $source = file_get_contents((string) (new ReflectionClass(XotBaseMainPanelProvider::class))->getFileName());

    expect($source)
        ->toContain('ApplyMultiFactorAuthenticationToPanelAction::class')
        ->toContain('XotData::make()->multi_factor_authentication');
})->group('XOT-MFA-OPTIONAL-INV-1');

test('the root admin panel uses the MFA-aware login even when Cms is installed', function (): void {
    $source = file_get_contents((string) (new ReflectionClass(XotBaseMainPanelProvider::class))->getFileName());

    expect($source)
        ->toContain('->login(PanelLogin::class)')
        ->not->toContain('if (! $hasCms)');
})->group('XOT-MFA-CHALLENGE-INV-1');

test('the root panel registers the canonical EditProfile profile page', function (): void {
    $source = file_get_contents((string) (new ReflectionClass(XotBaseMainPanelProvider::class))->getFileName());

    expect($source)
        ->toContain('->profile(EditProfile::class, isSimple: false)')
        ->not->toContain('->profile(null')
        // Nessuna voce profilo manuale: la aggiunge Filament, senza duplicati.
        ->not->toContain("Action::make('profile')");

    expect(class_parents(EditProfile::class))->toContain(Filament\Auth\Pages\EditProfile::class);
})->group('XOT-MFA-OPTIONAL-INV-2');

const PERSONALE2022_XRA = __DIR__.'/../../../../../config/local/tv/prov/personale2022/xra.php';

const TECHPLANNER_XRA = __DIR__.'/../../../../../config/local/techplanner/xra.php';

test('the personale2022 domain declares optional MFA in its xra.php', function (): void {
    /** @var array<string, mixed> $xra */
    $xra = require PERSONALE2022_XRA;

    expect($xra['multi_factor_authentication'] ?? null)->toBe('optional');
})
    // Xot e' condiviso: il dominio esiste solo nel progetto che lo serve.
    ->skip(! is_file(PERSONALE2022_XRA), 'dominio personale2022 non presente in questo progetto')
    ->group('XOT-MFA-OPTIONAL-INV-3');

test('the TechPlanner domain declares optional MFA in its xra.php', function (): void {
    /** @var array<string, mixed> $xra */
    $xra = require TECHPLANNER_XRA;

    expect($xra['multi_factor_authentication'] ?? null)->toBe('optional');
})
    ->skip(! is_file(TECHPLANNER_XRA), 'dominio techplanner non presente in questo progetto')
    ->group('XOT-MFA-OPTIONAL-INV-4');
