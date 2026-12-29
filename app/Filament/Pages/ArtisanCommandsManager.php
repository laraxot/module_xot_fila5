<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Modules\Xot\Actions\ExecuteArtisanCommandAction;
use Modules\Xot\Actions\ExecuteComposerDumpAutoloadAction;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;

/**
 * Esegue migrate, passport:*, config:cache, composer dump-autoload: solo super-admin.
 */
class ArtisanCommandsManager extends XotBasePage
{
    use SuperAdminOnlyTrait;

    /** @var list<string> */
    public array $output = [];

    public string $currentCommand = '';

    public string $status = '';

    public bool $isRunning = false;

    /**
     * Livewire event listeners for this component.
     *
     * @var array<string, string>
     *
     * @phpstan-var array<string, string>
     */
    protected $listeners = [
        'refresh-component' => '$refresh',
    ];

    /**
     * `ExecuteArtisanCommandAction::execute()` è sincrona e bloccante: al suo
     * ritorno il comando è già completato per davvero. Prima leggevamo lo
     * stato finale da un giro di eventi Laravel (`Event::dispatch(...)`) che
     * questa pagina intercettava via `#[On(...)]`/`$listeners` — ma
     * `Illuminate\Support\Facades\Event` e il bus di eventi di Livewire sono
     * due sistemi distinti che non si parlano: nessun listener li riceveva
     * mai, quindi sul percorso di successo `isRunning`/`status`/`output`
     * restavano bloccati ai valori impostati qui sopra (mai "completato" né
     * mai un output popolato, a prescindere da quanto il comando reale fosse
     * andato a buon fine). Fix: leggere direttamente il valore di ritorno.
     */
    public function executeCommand(string $command): void
    {
        abort_unless(static::canAccess(), 403);

        $this->reset(['output', 'status']);
        $this->currentCommand = $command;
        $this->isRunning = true;

        try {
            $result = app(ExecuteArtisanCommandAction::class)->execute($command);

            $this->output = $result['output'];
            $this->status = $result['status'];
            $this->isRunning = false;

            $this->notifyCommandResult($command, $result['status']);
        } catch (\Exception $e) {
            $this->status = 'failed';
            $this->isRunning = false;

            Notification::make()
                ->title((string) __('xot::artisan-commands-manager.messages.command_failed'))
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    /**
     * Story xot-artisan-commands-manager-layout-and-composer-dump-autoload.md:
     * `composer dump-autoload` non è un comando artisan, non può passare da
     * `ExecuteArtisanCommandAction` (limitato a `php artisan ...`) — serve a
     * chi non ha accesso SSH e deve rigenerare l'autoloader dopo un deploy
     * che ha aggiunto classi nuove (sintomo: job in coda falliti con "Job is
     * incomplete class").
     */
    public function executeComposerDumpAutoload(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->reset(['output', 'status']);
        $this->currentCommand = 'composer dump-autoload';
        $this->isRunning = true;

        try {
            $result = app(ExecuteComposerDumpAutoloadAction::class)->execute();

            $this->output = $result['output'];
            $this->status = $result['status'];
            $this->isRunning = false;

            $this->notifyCommandResult($this->currentCommand, $result['status']);
        } catch (\Throwable $e) {
            $this->status = 'failed';
            $this->isRunning = false;

            Notification::make()
                ->title((string) __('xot::artisan-commands-manager.messages.command_failed'))
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    /**
     * @param  'completed'|'failed'  $status
     */
    private function notifyCommandResult(string $command, string $status): void
    {
        if ($status === 'completed') {
            Notification::make()
                ->title((string) __('xot::artisan-commands-manager.messages.command_completed'))
                ->body((string) __('xot::artisan-commands-manager.messages.command_completed_desc', ['command' => $command]))
                ->success()
                ->send();

            return;
        }

        Notification::make()
            ->title((string) __('xot::artisan-commands-manager.messages.command_failed'))
            ->body((string) __('xot::artisan-commands-manager.messages.command_failed_desc', ['command' => $command]))
            ->danger()
            ->send();
    }

    /**
     * Comandi tecnici: nessuno e' «l'azione della pagina», quindi tutti neutri, raccolti in due menu e con conferma.
     *
     * @return array<string, ActionGroup>
     *
     * @see Modules/UI/docs/linee-guida-interfaccia.md
     */
    protected function getHeaderActions(): array
    {
        return [
            'cache' => ActionGroup::make([
                $this->commandAction('filament_optimize', 'filament:optimize', 'heroicon-o-sparkles'),
                $this->commandAction('view_cache', 'view:cache', 'heroicon-o-eye'),
                $this->commandAction('config_cache', 'config:cache', 'heroicon-o-cog-6-tooth'),
                $this->commandAction('route_cache', 'route:cache', 'heroicon-o-map'),
                $this->commandAction('event_cache', 'event:cache', 'heroicon-o-bell'),
            ])
                ->label((string) __('xot::artisan-commands-manager.groups.cache'))
                ->icon('heroicon-o-bolt')
                ->button()
                ->color('gray'),
            'maintenance' => ActionGroup::make([
                $this->commandAction('migrate', 'migrate', 'heroicon-o-circle-stack'),
                $this->commandAction('filament_upgrade', 'filament:upgrade', 'heroicon-o-arrow-path'),
                $this->commandAction('queue_restart', 'queue:restart', 'heroicon-o-arrow-path'),
                $this->commandAction('composer_dump_autoload', 'composer dump-autoload', 'heroicon-o-cube')
                    ->action(fn () => $this->executeComposerDumpAutoload()),
                $this->commandAction('notify_migrate_themes_to_mail_templates', 'notify:migrate-themes-to-mail-templates', 'heroicon-o-envelope')
                    ->modalDescription((string) __('xot::artisan-commands-manager.commands.notify_migrate_themes_to_mail_templates.modal_description')),
            ])
                ->label((string) __('xot::artisan-commands-manager.groups.maintenance'))
                ->icon('heroicon-o-wrench-screwdriver')
                ->button()
                ->color('gray'),
        ];
    }

    /**
     * Voce di menu che esegue `$command` dopo conferma; la finestra mostra il comando esatto.
     */
    private function commandAction(string $name, string $command, string $icon): Action
    {
        return Action::make($name)
            ->label((string) __('xot::artisan-commands-manager.commands.'.$name.'.label'))
            ->icon($icon)
            ->color('gray')
            ->disabled(fn (): bool => $this->isRunning)
            ->requiresConfirmation()
            ->modalDescription((string) __('xot::artisan-commands-manager.messages.confirm', ['command' => $command]))
            ->action(fn () => $this->executeCommand($command));
    }
}
