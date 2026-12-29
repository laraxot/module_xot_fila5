<?php

declare(strict_types=1);

namespace Modules\Xot\Settings;

/**
 * Impostazioni applicative da config (chiavi puntate, es.
 * accounting.hourly_labour_cost_cents, billing.einvoice.provider).
 * Sostituisce il riferimento morto Modules\Platform\Settings:
 * Platform non e' un mattone Laraxot, le impostazioni trasversali
 * stanno in Xot e i valori veri in config della base/env.
 * Chiave assente = default dichiarato dal chiamante, mai inventato.
 */
final class SettingsRepository
{
    public function getString(string $key, string $default = ''): string
    {
        $value = config($key, $default);

        return is_string($value) ? $value : $default;
    }

    public function getInt(string $key, int $default = 0): int
    {
        $value = config($key, $default);

        return is_numeric($value) ? (int) $value : $default;
    }

    public function getBool(string $key, bool $default = false): bool
    {
        $value = config($key, $default);

        return is_bool($value) ? $value : $default;
    }
}
