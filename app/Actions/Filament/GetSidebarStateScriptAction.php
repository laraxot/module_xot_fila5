<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Filament;

use Composer\InstalledVersions;
use Spatie\QueueableAction\QueueableAction;

/**
 * Script di avvio per lo store `sidebar` di Filament 5.10.3.
 *
 * Lo store parte con `collapsedGroups = null` e chiama `.includes()` senza
 * controllo: al primo accesso di un browser (chiave assente in localStorage)
 * tutti i gruppi della sidebar falliscono e il menu dei moduli non si vede.
 * Lo script scrive `[]` solo quando il valore manca o e' `null`, cosi' le
 * preferenze gia' salvate dall'utente restano intatte.
 *
 * Da Filament 5.12 lo store gestisce da solo `null` e, quando la chiave manca, chiude i gruppi dichiarati
 * `collapsed()`: scrivere `[]` prima glielo impediva e il menu partiva sempre tutto aperto.
 */
class GetSidebarStateScriptAction
{
    use QueueableAction;

    public function execute(): string
    {
        $version = InstalledVersions::getVersion('filament/filament');
        if ($version !== null && version_compare($version, '5.12.0', '>=')) {
            return '';
        }

        return <<<'HTML'
            <script>
                (function () {
                    try {
                        var stored = window.localStorage.getItem('filament:sidebar:collapsed_groups');
                        if (stored === null || stored === 'null') {
                            window.localStorage.setItem('filament:sidebar:collapsed_groups', '[]');
                        }
                    } catch (error) {
                        // localStorage bloccato (modalita' privata, cookie disabilitati):
                        // lo store non e' persistente e il problema non si presenta.
                    }
                })();
            </script>
            HTML;
    }
}
