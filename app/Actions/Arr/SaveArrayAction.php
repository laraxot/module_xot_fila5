<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Arr;

use Illuminate\Support\Str;
use RuntimeException;
use Spatie\QueueableAction\QueueableAction;

/**
 * Scrive un array su file PHP o JSON (sovrascrive).
 *
 * @see docs/contracts/save-array-action.md
 *
 * @contract docs/contracts/save-array-action.md
 */
class SaveArrayAction
{
    use QueueableAction;

    /**
     * @param  array<int|string, mixed>  $data
     */
    public function execute(array $data, string $filename, string $format = 'php'): bool
    {
        $this->assertNotWritingVersionedConfigDuringTests($filename);

        return match ($format) {
            'json' => app(SaveJsonArrayAction::class)->execute($data, $filename),
            'php' => app(SavePhpArrayAction::class)->execute($data, $filename),
            default => throw new \InvalidArgumentException("Formato non supportato: {$format}"),
        };
    }

    /**
     * In testing, vietato scrivere sotto `config/` (incluso `config/localhost/`).
     *
     * Motivo: i test che montano SettingPage/MetatagPage chiamano save e riscrivono
     * file versionati (password.php, metatag.php), sporcando l'albero e rendendo
     * la suite locale inconfrontabile con la CI (base_quaeris_fila5#290).
     */
    public static function assertNotWritingVersionedConfigDuringTests(string $filename): void
    {
        if (! function_exists('app') || ! app()->environment('testing')) {
            return;
        }

        $normalized = str_replace('\\', '/', $filename);
        // Percorsi assoluti e relativi: qualsiasi segmento `/config/` o che finisce in `/config`.
        // `Str::isMatch()` e non `preg_match()`: `preg_match` puo' restituire `false` e PHPStan la
        // segnala come unsafe, ma `Safe\preg_match` **non esiste su PHP 8.4** (verificato:
        // `function_exists('Safe\preg_match')` e' falso), e gli ignore a mano in `phpstan.neon`
        // sono vietati per regola. `Str::isMatch` accetta piu' pattern e restituisce `true` al
        // primo che combacia, cioe' esattamente l'OR che c'era qui.
        if (Str::isMatch([
            '#/(?:laravel/)?config(?:/|$)#',
            '#(?:^|/)config(?:/|$)#',
        ], $normalized)) {
            // Consenti solo path esplicitamente sotto sys_get_temp_dir o storage/framework/testing.
            $tmp = str_replace('\\', '/', sys_get_temp_dir());
            if (str_starts_with($normalized, $tmp)) {
                return;
            }
            if (str_contains($normalized, '/storage/framework/testing/')) {
                return;
            }

            throw new RuntimeException(
                "SaveArrayAction rifiuta scritture sotto config/ in environment testing (base_quaeris_fila5#290). Path: {$filename}"
            );
        }
    }
}
