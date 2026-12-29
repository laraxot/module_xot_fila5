<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Gateways\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Datas\GatewayPolicyData;

use function Safe\preg_match;

/**
 * Lettura schema-aware e fail-closed per gli adapter gateway dei moduli condivisi.
 *
 * Un adapter gateway espone un'operazione di un modulo (es. disponibilita' di magazzino) a un progetto ospite che la
 * chiama con un payload `array<string, mixed>`. I moduli servono piu' progetti con schemi diversi, quindi le colonne
 * non si inventano: ogni campo si legge solo se la colonna esiste davvero nella tabella del modello, sulla sua
 * connection (candidati in ordine di preferenza). Modello, colonna tenant o campo obbligatorio assenti = risposta
 * vuota/false, che il progetto mostra come "da collegare".
 *
 * Qui solo lettura di schema e payload: nessun ruolo, nessuna regola di progetto. Ruoli e chiavi vietate del payload
 * sono configurazione del progetto ({@see GatewayPolicyData}).
 *
 * @see Modules/Xot/docs/actions-and-contracts.md
 */
trait ReadsGatewaySchema
{
    /** @var list<string> colonne tenant riconosciute, in ordine */
    private const GATEWAY_TENANT_COLUMNS = ['team_id', 'tenant_id', 'company_id'];

    /**
     * La prima colonna dei candidati che esiste nella tabella del modello; null se nessuna o se la classe non e' un
     * modello Eloquent (la tabella si chiede al modello, mai a una classe qualsiasi).
     *
     * @param  list<string>  $candidates
     */
    protected function column(string $modelClass, array $candidates): ?string
    {
        if (! is_a($modelClass, Model::class, true)) {
            return null;
        }
        $model = new $modelClass;
        foreach ($candidates as $candidate) {
            if ($this->modelHasColumn($model, $candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    protected function tenantColumn(string $modelClass): ?string
    {
        return $this->column($modelClass, self::GATEWAY_TENANT_COLUMNS);
    }

    /**
     * Filtra per tenant; false se il modello non dichiara il tenant o il tenant non e' valido (mai rispondere con dati
     * di un altro tenant).
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     */
    protected function scopeTenant(Builder $query, string $modelClass, int $teamId): bool
    {
        $column = $this->tenantColumn($modelClass);
        if ($column === null || $teamId < 1) {
            return false;
        }
        $query->where($column, $teamId);

        return true;
    }

    protected function tenantMatches(Model $model, int $teamId): bool
    {
        $column = $this->tenantColumn($model::class);

        return $column !== null && $this->positiveInt($model->getAttribute($column)) === $teamId;
    }

    /**
     * Primo valore testuale non vuoto (anche da enum) tra le colonne candidate esistenti.
     *
     * @param  list<string>  $candidates
     */
    protected function stringAttribute(Model $model, array $candidates): ?string
    {
        foreach ($this->existingColumns($model, $candidates) as $candidate) {
            $value = $model->getAttribute($candidate);
            if ($value instanceof \BackedEnum) {
                $value = $value->value;
            }
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return null;
    }

    /**
     * Primo intero (anche negativo, anche come stringa di cifre) tra le colonne candidate esistenti.
     *
     * @param  list<string>  $candidates
     */
    protected function intAttribute(Model $model, array $candidates): ?int
    {
        foreach ($this->existingColumns($model, $candidates) as $candidate) {
            $value = $model->getAttribute($candidate);
            if (is_int($value)) {
                return $value;
            }
            if (is_string($value) && preg_match('/^-?\d+$/', $value) === 1) {
                return (int) $value;
            }
        }

        return null;
    }

    /**
     * Intero positivo del payload (id di tenant, utente, record); null se assente o non valido.
     *
     * @param  array<string, mixed>  $payload
     */
    protected function payloadInt(array $payload, string $key): ?int
    {
        return $this->positiveInt($payload[$key] ?? null);
    }

    /**
     * Id utente del payload: testo, perche' gli utenti Laraxot hanno chiavi UUID; null se assente o non valido.
     *
     * @param  array<string, mixed>  $payload
     */
    protected function payloadUserId(array $payload): ?string
    {
        $value = $payload['user_id'] ?? null;
        if (is_int($value) && $value > 0) {
            return (string) $value;
        }

        return is_string($value) && preg_match('/^[A-Za-z0-9-]{1,36}$/', $value) === 1 && $value !== '0' ? $value : null;
    }

    /**
     * Testo non vuoto del payload, ripulito, al massimo `$max` caratteri; null altrimenti (mai troncato in silenzio).
     *
     * @param  array<string, mixed>  $payload
     */
    protected function payloadString(array $payload, string $key, int $max = 1000): ?string
    {
        $value = $payload[$key] ?? null;

        return is_string($value) && trim($value) !== '' && mb_strlen($value) <= $max
            ? trim($value)
            : null;
    }

    /**
     * Il primo modello Eloquent dei candidati che esiste davvero, in ordine di preferenza (un modulo puo' non montarlo).
     *
     * @param  list<string>  $candidates
     * @return class-string<Model>|null
     */
    protected function firstExistingModel(array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            if (is_a($candidate, Model::class, true)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * @param  list<string>  $candidates
     * @return list<string>
     */
    private function existingColumns(Model $model, array $candidates): array
    {
        return array_values(array_filter(
            $candidates,
            fn (string $candidate): bool => $this->modelHasColumn($model, $candidate),
        ));
    }

    private function modelHasColumn(Model $model, string $column): bool
    {
        return Schema::connection($model->getConnectionName())->hasColumn($model->getTable(), $column);
    }

    /** `mixed` perche' arriva da payload e attributi Eloquent, che sono `mixed` all'origine. */
    private function positiveInt(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value > 0 ? $value : null;
        }

        return is_string($value) && ctype_digit($value) && (int) $value > 0 ? (int) $value : null;
    }
}
