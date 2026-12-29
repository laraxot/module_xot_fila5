<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Filament;

use PHPUnit\Framework\Assert;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

use function Safe\file_get_contents;

/*
 * Guardia #1315 (audit backoffice 2026-12-25): le liste secondarie fuori
 * da Quaeris e dalle 30 principali (PrincipalTablesFiltersEmptyStateTest)
 * devono arrivare a filtri reali + empty state da lang it/en, stesso
 * prototipo delle principali. Finche' non sono implementate stanno in
 * questa allowlist esplicita: la guardia blocca NUOVE liste senza empty
 * state e segnala le voci allowlist diventate stale (implementate o
 * rimosse), cosi' il residuo si restringe e non ricresce in silenzio.
 *
 * Censimento completato 2026-12-26 (search_code pagine 1-2, 98 tabelle
 * concrete): 0 liste secondarie residue (9 implementate 2026-12-26 Lane A, le restanti 28 implementate 2026-12-26 Lane A2; la copia radice SsoProvider e' duplicata ritirata, fuori guardia come le altre 9); le 3 Job (Jobs, JobManagers,
 * Schedules) hanno gia' empty state e sono fuori allowlist.
 * Fuori guardia: Quaeris (HasQuaerisTableUx), principali, Job con empty
 * gia' presente, astratte Base*, duplicate ritirate in radice User
 * (ADR 0249, fuori navigazione canAccess falso).
 */

/**
 * @return list<string> path relativi a Modules/
 */
function secondaryTablesResiduiAllowlist(): array
{
    return [
    ];
}

test('nessuna nuova lista secondaria senza empty state fuori allowlist residui (#1315)', function (): void {
    $modulesDir = \dirname(__DIR__, 4);
    $allowlist = secondaryTablesResiduiAllowlist();
    $retiredRoot = [
        'User/app/Filament/Resources/ClientResource/',
        'User/app/Filament/Resources/OauthAccessTokenResource/',
        'User/app/Filament/Resources/OauthAuthCodeResource/',
        'User/app/Filament/Resources/OauthClientResource/',
        'User/app/Filament/Resources/OauthPersonalAccessClientResource/',
        'User/app/Filament/Resources/OauthRefreshTokenResource/',
        'User/app/Filament/Resources/PersonalAccessTokenResource/',
        'User/app/Filament/Resources/SocialProviderResource/',
        'User/app/Filament/Resources/SocialiteUserResource/',
        'User/app/Filament/Resources/SsoProviderResource/',
    ];

    $scanned = 0;
    $withoutEmpty = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($modulesDir, RecursiveDirectoryIterator::SKIP_DOTS),
    );
    /** @var SplFileInfo $file */
    foreach ($iterator as $file) {
        if (! $file->isFile() || $file->getExtension() !== 'php') {
            continue;
        }
        $relative = str_replace($modulesDir.'/', '', $file->getPathname());
        if (! str_contains($relative, '/app/') || ! str_contains($relative, '/Tables/')) {
            continue;
        }
        $contents = file_get_contents($file->getPathname());
        if (! str_contains($contents, 'extends XotBaseResourceTable')) {
            continue;
        }
        $scanned++;
        if (str_starts_with($relative, 'Quaeris/')
            || str_contains($contents, 'emptyStateHeading')
            || str_contains($contents, 'HasQuaerisTableUx')
            || str_contains($relative, '/BaseUserResource/')
            || str_contains($relative, '/BaseProfileResource/')) {
            continue;
        }
        foreach ($retiredRoot as $prefix) {
            if (str_starts_with($relative, $prefix)) {
                continue 2;
            }
        }
        $withoutEmpty[] = $relative;
    }

    // Anti-vuoto: censimento #1315, almeno 80 tabelle concrete note.
    Assert::assertGreaterThanOrEqual(80, $scanned, 'Scansione tabelle sospetta: '.$scanned);

    $new = array_values(array_diff($withoutEmpty, $allowlist));
    Assert::assertSame([], $new, "Liste senza empty state fuori allowlist residui (#1315):\n- ".implode("\n- ", $new));

    $stale = array_values(array_diff($allowlist, $withoutEmpty));
    Assert::assertSame([], $stale, "Allowlist residui stale, rimuovere le voci implementate/rimosse (#1315):\n- ".implode("\n- ", $stale));
});
