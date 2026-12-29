<?php

declare(strict_types=1);

namespace Modules\Xot\Datas;

use Modules\Xot\Actions\Gateways\Concerns\ReadsGatewaySchema;
use Spatie\LaravelData\Data;

/**
 * Regole degli adapter gateway che sono del progetto ospite, non dei moduli: ruoli riconosciuti e chiavi vietate nel
 * payload. Il progetto le dichiara nel file tenant `config/local/{tenant}/xra.php`, chiave `gateway`:
 *
 *     'gateway' => [
 *         'roles' => [
 *             'owner' => ['titolare', 'admin'],   // ruolo canonico => alias accettati nel payload
 *             'worker' => ['operaio'],
 *         ],
 *         'forbidden_payload_keys' => ['price', 'cost'],
 *     ],
 *
 * Default vuoto = fail-closed: senza ruoli dichiarati nessun ruolo e' riconosciuto e gli adapter che chiedono un ruolo
 * rispondono vuoto. Le chiavi vietate negano tutta la richiesta: chi dichiara i ruoli dichiari anche quelle.
 *
 * @see ReadsGatewaySchema
 * @see Modules/Xot/docs/actions-and-contracts.md
 */
final class GatewayPolicyData extends Data
{
    /**
     * @param  array<string, list<string>>  $roles  ruolo canonico => alias (il canonico vale anche da solo)
     * @param  list<string>  $forbiddenPayloadKeys  una sola di queste chiavi nel payload nega la richiesta
     */
    public function __construct(
        public array $roles = [],
        public array $forbiddenPayloadKeys = [],
    ) {
    }

    /** Dalla configurazione `xra.gateway`; voci di forma sbagliata scartate (mai un ruolo indovinato). */
    public static function make(): self
    {
        $config = config('xra.gateway', []);
        $config = is_array($config) ? $config : [];

        return new self(
            roles: self::normalizeRoles($config['roles'] ?? []),
            forbiddenPayloadKeys: self::stringList($config['forbidden_payload_keys'] ?? []),
        );
    }

    /**
     * Ruolo canonico del campo `role` del payload; null se assente o non dichiarato dal progetto.
     *
     * @param  array<string, mixed>  $payload
     */
    public function roleOf(array $payload): ?string
    {
        $role = $payload['role'] ?? null;
        if (! is_string($role) || $role === '') {
            return null;
        }
        foreach ($this->roles as $canonical => $aliases) {
            if ($role === $canonical || in_array($role, $aliases, true)) {
                return $canonical;
            }
        }

        return null;
    }

    /**
     * Vero se il ruolo del payload e' riconosciuto e, con `$allowed` non vuoto, e' tra i canonici ammessi.
     *
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $allowed
     */
    public function allowsRole(array $payload, array $allowed = []): bool
    {
        $canonical = $this->roleOf($payload);

        return $canonical !== null && ($allowed === [] || in_array($canonical, $allowed, true));
    }

    /** @param array<string, mixed> $payload */
    public function hasForbiddenKeys(array $payload): bool
    {
        return array_intersect($this->forbiddenPayloadKeys, array_keys($payload)) !== [];
    }

    /** @return array<string, list<string>> */
    private static function normalizeRoles(mixed $roles): array
    {
        if (! is_array($roles)) {
            return [];
        }
        $normalized = [];
        foreach ($roles as $canonical => $aliases) {
            if (is_string($canonical) && $canonical !== '') {
                $normalized[$canonical] = self::stringList($aliases);
            }
        }

        return $normalized;
    }

    /** @return list<string> */
    private static function stringList(mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        return array_values(array_filter($values, static fn ($value): bool => is_string($value) && $value !== ''));
    }
}
