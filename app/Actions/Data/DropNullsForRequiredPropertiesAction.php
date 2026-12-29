<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Data;

use ReflectionClass;
use Spatie\LaravelData\Data;
use Spatie\QueueableAction\QueueableAction;

/**
 * Toglie i valori vuoti che la Data non accetta, cosi' vale il suo valore predefinito.
 *
 * Un campo svuotato in una pagina di impostazioni arriva come `null`. Scritto nella configurazione del tenant faceva
 * fallire la Data a ogni lettura: con un campo vuoto dei metatag rispondeva 500 tutto il sito, con uno della pagina
 * Password nessuno poteva piu' scegliere una password (#1315).
 */
class DropNullsForRequiredPropertiesAction
{
    use QueueableAction;

    /**
     * @param  class-string<Data>  $dataClass
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    public function execute(string $dataClass, array $values): array
    {
        $class = new ReflectionClass($dataClass);

        return array_filter($values, static function (mixed $value, string $name) use ($class): bool {
            if ($value !== null || ! $class->hasProperty($name)) {
                return true;
            }

            return $class->getProperty($name)->getType()?->allowsNull() ?? true;
        }, ARRAY_FILTER_USE_BOTH);
    }
}
