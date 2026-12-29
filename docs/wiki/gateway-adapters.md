---
title: Adapter gateway dei moduli condivisi
updated: 2026-12-27
issues:
  - laraxot/module_warehouse_fila5#8
  - laraxot/base_roosko_fila5#35
---

# Adapter gateway dei moduli condivisi

Un **adapter gateway** e' una Action di un modulo condiviso (Warehouse, Media, ...) che un progetto ospite chiama con un
payload `array<string, mixed>` per leggere o scrivere dati del modulo, ad esempio
`WarehouseStockAvailabilityGatewayAction::execute(['team_id' => 1, 'user_id' => 7, 'role' => 'operaio', 'query' => 'vite'])`.
Il progetto ospite sceglie quale classe chiamare (nella base Fabrino: env `FABRINO_GATEWAY_*_ACTION`, spente di
default); il modulo non sa chi lo chiama.

Decisione di Marco (27/12/2026, warehouse#8): nei moduli condivisi **solo la lettura dello schema, fail-closed**. Ruoli
e regole di un progetto stanno nella configurazione di quel progetto.

## Cosa sta in Xot

| Pezzo | Ruolo |
| --- | --- |
| `Modules\Xot\Actions\Gateways\Concerns\ReadsGatewaySchema` | trait agnostico: colonne che esistono davvero (sulla connection del modello), colonna e filtro tenant (`team_id`, `tenant_id`, `company_id`), attributi tipizzati, lettura del payload, primo modello Eloquent esistente |
| `Modules\Xot\Datas\GatewayPolicyData` | regole del progetto lette da `xra.gateway`: ruoli riconosciuti (canonico => alias) e chiavi vietate nel payload |

Test: `Modules/Xot/tests/Unit/Actions/Gateways/ReadsGatewaySchemaTest.php`, `Modules/Xot/tests/Unit/Datas/GatewayPolicyDataTest.php`.

## Regole del trait

- Una colonna si legge solo se esiste nella tabella del modello (candidati in ordine). Mai colonne inventate.
- Tenant assente o non valido = nessun dato (`scopeTenant()` restituisce `false`, l'adapter risponde vuoto).
- Testo del payload oltre il limite = `null`, mai troncato in silenzio.
- Nessun ruolo e nessuna regola di progetto nel trait.

## Dove un progetto dichiara ruoli e chiavi vietate

Nel file tenant `config/local/{tenant}/xra.php` (letto come `config('xra')`), chiave `gateway`:

```php
'gateway' => [
    // ruolo canonico => alias accettati nel campo `role` del payload; il canonico vale anche da solo
    'roles' => [
        'owner' => ['titolare'],
    ],
    // una sola di queste chiavi nel payload nega tutta la richiesta
    'forbidden_payload_keys' => ['price'],
],
```

- **Default vuoto = fail-closed**: senza `roles` nessun ruolo e' riconosciuto e gli adapter che chiedono un ruolo
  rispondono vuoto. Un progetto che non usa gli adapter non scrive nulla.
- Confronto esatto (maiuscole comprese); voci di forma sbagliata scartate, mai un ruolo indovinato.
- Chi dichiara i ruoli dichiara anche le chiavi vietate: senza, nessuna chiave e' vietata.

Uso in un adapter:

```php
$policy = GatewayPolicyData::make();
if (! $policy->allowsRole($payload) || $policy->hasForbiddenKeys($payload)) {
    return [];
}
// $policy->allowsRole($payload, ['owner']) per ammettere solo alcuni ruoli canonici
```

## Valori di Fabrino (da incollare nel tenant di Fabrino)

Sono i valori che prima erano scritti nei trait `MapsGatewaySchema` di Warehouse e Media (ruoli front di
`config/fabrino.php`, regola prezzi ADR-008 di Fabrino). Vanno nel file tenant di Fabrino, `config/local/<tenant>/xra.php`
di base_fabrino_fila5, **non** in Roosko ne' in un modulo condiviso:

```php
'gateway' => [
    'roles' => [
        'owner' => ['titolare', 'admin', 'super_admin'],
        'team_lead' => ['capo_squadra', 'capo'],
        'worker' => ['operaio', 'tecnico'],
    ],
    'forbidden_payload_keys' => [
        'price', 'price_cents', 'unit_price', 'cost', 'cost_cents', 'margin',
        'total', 'total_cents', 'amount', 'amount_cents', 'hourly_cost', 'salary',
    ],
],
```

Con questi valori gli adapter rispondono come prima (prova: `Modules/Warehouse/tests/Feature/Gateways/GatewayRolesFromProjectConfigTest.php`,
che passa anche sul codice precedente); senza, rispondono vuoto.

## Adapter che usano questo schema

- Warehouse: `WarehouseMissingMaterialsGatewayAction`, `WarehouseStockAvailabilityGatewayAction` (ruolo + chiavi vietate).
- Media: `RecordDocumentSignatureGatewayAction`, `GetDocumentSignatureStatusGatewayAction` (solo schema e tenant, nessun ruolo).
