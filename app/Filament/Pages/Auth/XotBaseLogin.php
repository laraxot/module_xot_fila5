<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages\Auth;

use Filament\Auth\Pages\Login;
use Illuminate\Support\Str;

/**
 * Login dei pannelli Filament.
 *
 * Filament limita i tentativi a 5 al minuto **per indirizzo IP**, contando anche gli accessi riusciti.
 * In un locale tutto il personale esce dallo stesso IP (wifi del ristorante): al cambio turno il
 * sesto cameriere che entra nello stesso minuto si vedeva "Troppi tentativi di accesso".
 * La chiave qui unisce IP ed email, come fa Laravel Fortify: ogni account ha i suoi 5 tentativi al
 * minuto da quell'IP, e chi prova password a caso su un account resta bloccato lo stesso.
 */
abstract class XotBaseLogin extends Login
{
    /**
     * @param  string|null  $method
     * @param  string|null  $component
     */
    protected function getRateLimitKey($method, $component = null): string
    {
        $method ??= 'authenticate';
        $component ??= static::class;
        $email = is_array($this->data) ? ($this->data['email'] ?? '') : '';
        $email = is_string($email) ? Str::lower(trim($email)) : '';

        return 'livewire-rate-limiter:'.sha1($component.'|'.$method.'|'.request()->ip().'|'.$email);
    }
}
