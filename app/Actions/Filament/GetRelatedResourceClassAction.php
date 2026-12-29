<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Filament;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Spatie\QueueableAction\QueueableAction;

use function Safe\class_parents;

/**
 * Risolve la XotBaseResource del model MOSTRATO da una pagina
 * XotBaseManageRelatedRecords (il model della relazione, mai quello della
 * Resource proprietaria della pagina).
 *
 * Perche' non riusa GetResourceClassNameByModelClassAction: quella usa
 * Filament::getModelResource(), scoped al pannello corrente — verificato dal
 * vivo che torna NULL per model di un altro modulo, e per QuestionChart
 * risolverebbe una Resource diversa da quella che la pagina dichiara
 * esplicitamente in $relatedResource.
 *
 * Perche' non riusa XotBaseRelationManager::getResourceClass(): quel metodo
 * deriva la Resource dal namespace del RelationManager stesso, che per
 * convenzione vive dentro {RelatedResource}\RelationManagers\. Una pagina
 * XotBaseManageRelatedRecords vive invece dentro {OwnerResource}\Pages\:
 * applicare la stessa risalita di namespace risolverebbe la Resource
 * proprietaria, non quella della relazione.
 *
 * @see Modules/Xot/docs/xotbase-extension-rules.md
 */
class GetRelatedResourceClassAction
{
    use QueueableAction;

    /**
     * @return class-string<XotBaseResource>|null
     */
    public function execute(object $page): ?string
    {
        if (method_exists($page, 'getRelatedResource')) {
            /** @var class-string<XotBaseResource>|null $relatedResource */
            $relatedResource = $page::getRelatedResource();
            if ($relatedResource !== null) {
                return $relatedResource;
            }
        }

        if (! method_exists($page, 'getModelClass')) {
            return null;
        }

        /** @var class-string<Model> $modelClass */
        $modelClass = $page->getModelClass();
        if (! class_exists($modelClass)) {
            return null;
        }
        $modelName = class_basename($modelClass);

        // Il model della relazione puo' essere la sottoclasse di progetto di un
        // model di modulo: l'utente autenticato e' la classe User del modulo
        // principale (config auth), ma la sua Resource vive nel modulo User.
        // Cercare solo nel modulo del model dava null e la pagina degli utenti
        // del gestore moriva in Assert in getRelatedResourceClass().
        // Ordine: prima il modulo del model (comportamento storico, invariato
        // per le pagine che gia' risolvono), poi i moduli delle classi antenate
        // con lo stesso nome di model. Mai il nome dell'antenato: per User
        // darebbe la Resource base astratta, che non e' la Resource utente.
        $candidates = [$modelClass, ...array_values(class_parents($modelClass))];

        foreach ($candidates as $candidate) {
            $moduleName = Str::between($candidate, 'Modules\\', '\Models\\');
            if ($moduleName === '' || str_contains($moduleName, '\\')) {
                continue;
            }

            $guess = 'Modules\\'.$moduleName.'\Filament\Resources\\'.$modelName.'Resource';

            if (class_exists($guess) && is_subclass_of($guess, XotBaseResource::class)) {
                /** @var class-string<XotBaseResource> $guess */
                return $guess;
            }
        }

        return null;
    }
}
