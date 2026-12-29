<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Laravel\Passport\Passport;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

use function Safe\filesize;

/**
 * Controllo di salute: le chiavi di firma di Passport ci sono (OWASP Top 10:2025 A10).
 *
 * Senza chiavi la guardia `api` non riesce nemmeno a dire «non autenticato»: ogni richiesta
 * all'API, anche senza token, risponde 500 «Invalid key supplied» invece di 401, e i client
 * dei gestori vedono un guasto del server (#1315, story 6215). Le chiavi arrivano da
 * PASSPORT_PRIVATE_KEY / PASSPORT_PUBLIC_KEY oppure dai file di `passport:keys`.
 */
final class PassportKeysCheck extends Check
{
    public function run(): Result
    {
        $result = Result::make();

        if (! class_exists(Passport::class)) {
            return $result->shortSummary('passport assente')->ok();
        }

        $missing = [];
        foreach (['private', 'public'] as $type) {
            if (! $this->hasKey($type)) {
                $missing[] = $type;
            }
        }

        if ($missing === []) {
            return $result->shortSummary('ok')->ok();
        }

        if (! app()->isProduction()) {
            return $result->shortSummary('chiavi assenti, non produzione')->warning(
                'Chiavi Passport assenti ('.implode(', ', $missing).'): l\'API risponde 500. In sviluppo: php artisan passport:keys.'
            );
        }

        return $result->shortSummary('chiavi assenti')->failed(
            'Chiavi Passport assenti ('.implode(', ', $missing).'): ogni richiesta all\'API risponde 500 invece di 401. '
            .'Impostare PASSPORT_PRIVATE_KEY e PASSPORT_PUBLIC_KEY oppure eseguire php artisan passport:keys.'
        );
    }

    private function hasKey(string $type): bool
    {
        $inline = config('passport.'.$type.'_key');
        if (is_string($inline) && trim($inline) !== '') {
            return true;
        }

        $path = Passport::keyPath('oauth-'.$type.'.key');

        return is_file($path) && is_readable($path) && filesize($path) > 0;
    }
}
