<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\ExtraResource\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class ExtraForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, Component>
     */
    public function getFormSchema(): array
    {
        return [
            'model_type' => TextInput::make('model_type')->required()->maxLength(255),
            'model_id' => TextInput::make('model_id')->required()->maxLength(36),
            'extra_attributes' => KeyValue::make('extra_attributes')
                ->columnSpanFull(),
        ];
    }
}
