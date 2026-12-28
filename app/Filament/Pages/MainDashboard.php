<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconPosition;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Xot\Actions\Filament\GetAccessibleModulePanelsAction;
use Modules\Xot\Datas\ModulePanelData;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Hub del pannello principale `/admin`: una scheda per ogni pannello di modulo che l'utente può aprire,
 * con il nome del lavoro e una riga di descrizione presi dalle traduzioni del modulo.
 *
 * Nessun pannello: home pubblica (se esiste) o spiegazione. Un solo pannello: si va diretti lì.
 *
 * @see ../../../docs/filament/main-panel-hub.md
 */
class MainDashboard extends XotBaseDashboard
{
    protected static ?int $navigationSort = 1;

    /** @var list<ModulePanelData>|null */
    private ?array $modulePanels = null;

    /**
     * Use the canonical slug so Filament resolves the home link to this page
     * at route name `filament.{panel}.pages.dashboard`.
     */
    public static function getSlug(?Panel $panel = null): string
    {
        unset($panel);

        return 'dashboard';
    }

    public static function getNavigationLabel(): string
    {
        return self::translated('navigation.label');
    }

    public function getTitle(): string|Htmlable
    {
        return self::translated('title');
    }

    public function mount(): void
    {
        $panels = $this->getModulePanels();

        if ($panels === []) {
            // Pannello aggregato (es. Fabrino): le risorse dei
            // moduli stanno nel menu di questo pannello e l'utente
            // ha un ruolo applicativo dichiarato dalla base: resta
            // qui, non viene buttato sulla home pubblica.
            if ($this->isAggregatedPanelUser()) {
                return;
            }

            $url = '/'.app()->getLocale();
            if ($this->isRoutable($url)) {
                redirect($url);
            }

            return;
        }

        if (count($panels) === 1) {
            redirect($panels[0]->url);
        }
    }

    public function getSubheading(): ?string
    {
        if ($this->getModulePanels() !== []) {
            return __('xot::main_dashboard.subheading');
        }

        // Pannello aggregato: dire «Nessun modulo da mostrare» al
        // titolare che ha menu e widget pieni e' falso e spaventa
        // (screenshot Fabrino 27/12/2026). Nessun sottotitolo: a
        // parlare sono i widget della giornata, non un avviso.
        if ($this->isAggregatedPanelUser()) {
            return null;
        }

        return __('xot::main_dashboard.sections.no_modules.description');
    }

    /**
     * Utente di un pannello aggregato: nessun pannello di modulo da
     * aprire, ma un ruolo applicativo dichiarato dalla base in
     * config('permission.panel_admin_roles'). Le risorse stanno nel
     * menu di questo stesso pannello, quindi dashboard e widget
     * sono la sua home vera, non una pagina vuota.
     */
    private function isAggregatedPanelUser(): bool
    {
        $user = auth()->user();
        $panelRoles = config('permission.panel_admin_roles', []);

        return $user !== null && method_exists($user, 'hasAnyRole')
            && is_array($panelRoles) && $panelRoles !== []
            && $user->hasAnyRole($panelRoles);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(['default' => 1, 'md' => 2, 'xl' => 3])
                ->schema(array_map($this->modulePanelCard(...), $this->getModulePanels())),
            $this->getWidgetsContentComponent(),
        ]);
    }

    /**
     * @return list<ModulePanelData>
     */
    protected function getModulePanels(): array
    {
        return $this->modulePanels ??= app(GetAccessibleModulePanelsAction::class)->execute();
    }

    private function modulePanelCard(ModulePanelData $panel): Section
    {
        $openLabel = __('xot::main_dashboard.actions.open_panel.label', ['name' => $panel->name]);

        return Section::make($panel->name)
            ->key('panel-'.$panel->module)
            ->description($panel->description !== '' ? $panel->description : null)
            ->icon($panel->icon)
            ->afterHeader([
                Action::make('open_'.$panel->module)
                    ->label(__('xot::main_dashboard.actions.open.label'))
                    ->color('gray')
                    ->outlined()
                    ->url($panel->url)
                    ->icon('heroicon-m-arrow-right')
                    ->iconPosition(IconPosition::After)
                    ->extraAttributes(['aria-label' => \is_string($openLabel) ? $openLabel : $panel->name]),
            ]);
    }

    private static function translated(string $key): string
    {
        $value = __('xot::main_dashboard.'.$key);

        return \is_string($value) ? $value : $key;
    }

    /**
     * La home pubblica `/{lingua}` esiste solo nei progetti con un front office: in PTVX chi non ha moduli finiva su una
     * 404 subito dopo il login.
     */
    private function isRoutable(string $url): bool
    {
        try {
            Route::getRoutes()->match(Request::create($url));
        } catch (NotFoundHttpException|MethodNotAllowedHttpException) {
            return false;
        }

        return true;
    }

    /**
     * Widget della dashboard: quelli registrati nel pannello.
     *
     * Prima restituiva sempre []: content() includeva il componente
     * widget ma la lista era vuota per costruzione, quindi i widget
     * scoperti dalla base (es. Fabrino «Oggi» e sezioni) non
     * comparivano mai e il titolare vedeva una pagina bianca con
     * «Nessun modulo da mostrare». Comportamento Filament standard:
     * i widget del pannello corrente, ognuno gated dal suo canView.
     *
     * @return array<int, class-string>
     */
    public function getWidgets(): array
    {
        return Filament::getWidgets();
    }

    /**
     * Ottiene il numero di colonne per i widget.
     *
     * @return int|array<string, int|string|null>
     */
    public function getColumns(): int|array
    {
        return 1;
    }
}
