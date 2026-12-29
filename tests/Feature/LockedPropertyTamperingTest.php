<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Un aggiornamento Livewire su una proprieta' #[Locked] arriva solo da una richiesta manomessa (scanner). Livewire 4 la chiude da
 * solo quando il debug e' spento: 419 senza corpo e nessuna riga nel log. Prima: 500 e ~40 righe ERROR al giorno. Il test ferma un
 * aggiornamento di Livewire, o un gestore in bootstrap/app.php, che riporti l'errore.
 */
it('chiude la richiesta manomessa senza errore 500 e senza scrivere nel log', function (): void {
    config(['app.debug' => false]);
    $log = Log::spy();
    Route::post('/_test/locked-property', static function (): never {
        throw new CannotUpdateLockedPropertyException('pageSlug');
    });

    $response = $this->postJson('/_test/locked-property');

    $response->assertStatus(419);
    expect($response->getContent())->toBe('');
    $log->shouldNotHaveReceived('error');
});
