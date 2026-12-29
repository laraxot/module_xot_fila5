<?php

declare(strict_types=1);

use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Modules\Xot\Filament\Widgets\XotBaseTableWidget;
use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * `Widget::canView()` dice se il widget si vede, `Resource::canView($record)` se una riga si puo' aprire: hanno lo stesso
 * nome e `HasXotTable` li confondeva, quindi ogni tabella in un widget offriva un «Vedi» generico che apriva una finestra
 * vuota (quaeris-tv/base_quaeris_fila5#1368).
 *
 * La regola non e' «mai Vedi nei widget»: e' «mai il Vedi generico senza contenuto». Un widget che dichiara da se' un
 * `ViewAction` con uno schema esplicito (Completa, Alert e Contatti, guida #1279 difetto 6) lo mostra, e la scheda ha
 * contenuto. I due casi vanno tenuti insieme, altrimenti un domani si toglie il pulsante buono o si rimette quello vuoto.
 */
it('non aggiunge il «Vedi» generico alle tabelle dei widget', function (): void {
    $widget = new class extends XotBaseTableWidget
    {
    };

    expect($widget::canView())->toBeTrue()
        ->and($widget->getTableActions())->not->toHaveKey('view');
});

it('ammette il «Vedi» dichiarato dal widget con uno schema esplicito', function (): void {
    $widget = new class extends XotBaseTableWidget
    {
        /**
         * @return array<string, ViewAction>
         */
        public function getTableActions(): array
        {
            return [
                'view' => ViewAction::make()
                    ->schema([
                        TextEntry::make('id'),
                    ]),
            ];
        }
    };

    $actions = $widget->getTableActions();

    expect($actions)->toHaveKey('view');

    $view = $actions['view'];
    Assert::isInstanceOf($view, ViewAction::class);

    $infolist = $view->getSchema(Schema::make($widget));
    Assert::notNull($infolist);

    $names = [];
    foreach ($infolist->getComponents() as $entry) {
        if (is_object($entry) && method_exists($entry, 'getName')) {
            $names[] = $entry->getName();
        }
    }

    expect($names)->toBe(['id']);
});
