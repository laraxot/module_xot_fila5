<?php

declare(strict_types=1);
/**
 * @see https://coderflex.com/blog/create-advanced-filters-with-filament
 */

namespace Modules\Xot\Filament\Actions\Header;

// Header actions must be an instance of Filament\Actions\Action, or Filament\Actions\ActionGroup.
// use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Actions\String\SanitizeAction;
use Modules\Xot\Filament\Actions\XotBaseAction;
use Webmozart\Assert\Assert;

class SanitizeFieldsHeaderAction extends XotBaseAction
{
    /** @var list<string> */
    public array $fields = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->translateLabel()
            ->tooltip('sanitize')
            ->icon('heroicon-o-shield-exclamation')
            ->action(function (ListRecords $livewire): void {
                $resource = $livewire->getResource();
                Assert::subclassOf($resource, Resource::class);
                $c = 0;
                // Query della risorsa, non del modello nudo: getEloquentQuery() porta
                // scope tenant/gestore e filtri della pagina, $modelClass::query() li
                // saltava e sanitizzava (salvando) i record di tutti i gestori.
                // chunkById: prima ->get() caricava l'intera tabella in memoria e un
                // campo null faceva fallire tutta l'azione con Assert::string.
                // (Audit backoffice 2026-12-25; nessun chiamante attuale nel codice.)
                $resource::getEloquentQuery()->chunkById(500, function ($rows) use (&$c): void {
                    foreach ($rows as $row) {
                        Assert::isInstanceOf($row, Model::class);
                        $save = false;
                        foreach ($this->fields as $field) {
                            $item = $row->{$field};
                            if (! is_string($item)) {
                                continue;
                            }
                            $string = app(SanitizeAction::class)->execute($item);
                            if ($string !== $item) {
                                $row->{$field} = $string;
                                $save = true;
                                $c++;
                            }
                        }
                        if ($save) {
                            $row->save();
                        }
                    }
                });
                Notification::make()
                    ->title(''.$c.' record sanitized')
                    ->success()
                    ->send();
            });
    }

    /**
     * @param  list<string>  $fields
     */
    public function setFields(array $fields): self
    {
        $this->fields = $fields;

        return $this;
    }

    public static function getDefaultName(): ?string
    {
        return 'sanitize-fields-header';
    }
}
