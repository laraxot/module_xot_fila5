<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Security;

use Illuminate\Support\Facades\Vite;
use Spatie\QueueableAction\QueueableAction;

/**
 * Un solo nonce CSP per richiesta HTTP (#1295, ADR 0001).
 *
 * Scrive su Vite così @vite e Filament::cspNonce leggono lo stesso valore.
 */
final class GetCspNonceAction
{
    use QueueableAction;

    public function execute(): string
    {
        $existing = Vite::cspNonce();
        if (is_string($existing) && $existing !== '') {
            return $existing;
        }

        $nonce = base64_encode(random_bytes(16));
        Vite::useCspNonce($nonce);

        return $nonce;
    }
}
