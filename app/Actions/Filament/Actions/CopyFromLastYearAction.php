<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Filament\Actions;

use Modules\Xot\Actions\ModelClass\CopyFromLastYearAction as ModelCopyAction;
use Modules\Xot\Filament\Actions\XotBaseAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Action for copying data from the previous year in Filament.
 */
class CopyFromLastYearAction extends XotBaseAction
{
    use QueueableAction;

    /**
     * Create a new instance of the action.
     */
    public static function make(?string $name = null): static
    {
        $action = parent::make($name ?? 'copy_from_last_year');

        return $action
            ->label(__('xot::hardcoded_ui.copy_from_last_year'))
            ->icon('heroicon-o-arrow-path')
            ->requiresConfirmation()
            ->modalHeading(__('xot::hardcoded_ui.copy_data_from_last_year'))
            ->modalDescription(__('xot::hardcoded_ui.copy_data_confirm'))
            ->action(function (array $arguments, array $data) use ($action): void {
                $action->execute(
                    self::normalizeStringKeyArray($arguments),
                    self::normalizeStringKeyArray($data),
                );
            });
    }

    /**
     * @param  array<array-key, mixed>  $input
     * @return array<string, mixed>
     */
    private static function normalizeStringKeyArray(array $input): array
    {
        /** @var array<string, mixed> $normalized */
        $normalized = [];

        foreach ($input as $key => $value) {
            if (! is_string($key)) {
                continue;
            }

            $normalized[$key] = $value;
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @param  array<string, mixed>  $data
     */
    public function execute(array $arguments, array $data): void
    {
        $modelClass = $arguments['model_class'] ?? null;
        $fieldName = $arguments['field_name'] ?? null;
        $year = $arguments['year'] ?? null;

        if (! is_string($modelClass) || ! is_string($fieldName)) {
            return;
        }

        if (! is_string($year) && $year !== null) {
            return;
        }

        app(ModelCopyAction::class)->execute($modelClass, $fieldName, $year);
    }
}
