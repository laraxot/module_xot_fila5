<?php

declare(strict_types=1);

use Modules\Xot\Filament\Widgets\XotBaseTableWidget;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * `Widget::canView()` dice se il widget si vede, `Resource::canView($record)` se una riga si puo' aprire: hanno lo stesso
 * nome e `HasXotTable` li confondeva, quindi ogni tabella in un widget offriva un «Vedi» che apriva una finestra vuota
 * (quaeris-tv/base_quaeris_fila5#1368).
 */
it('non aggiunge «Vedi» alle tabelle dei widget', function (): void {
    $widget = new class extends XotBaseTableWidget
    {
    };

    expect($widget::canView())->toBeTrue()
        ->and($widget->getTableActions())->not->toHaveKey('view');
});
