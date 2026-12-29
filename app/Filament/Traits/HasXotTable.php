<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Traits;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\AssociateAction;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Resource;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\ColumnGroup;
use Filament\Tables\Columns\Layout\Component as LayoutComponent;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Livewire\Component;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\UI\Filament\Traits\HasTableLayoutPage;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Actions\Filament\PlainTextFromFilamentValueAction;
use Modules\Xot\Actions\GetTransKeyAction;
use Modules\Xot\Actions\Model\ModelHasColumnAction;
use Modules\Xot\Datas\FilamentFeaturesData;
use Modules\Xot\Enums\RecordActionPlacementEnum;
use Modules\Xot\Filament\Actions\XotBaseAction;
use Modules\Xot\Filament\Links\RecordAnchor;
use Modules\Xot\Filament\Resources\XotBaseResource;
use ReflectionMethod;
use RuntimeException;
use Webmozart\Assert\Assert;

/**
 * Trait HasXotTable.
 *
 * Provides enhanced table functionality with translations and optimized structure.
 *
 * @property TableLayoutEnum $layoutView
 * @property string|null $tableSearch
 *
 * @SuppressWarnings("PHPMD.StaticAccess")
 * @SuppressWarnings("PHPMD.CyclomaticComplexity")
 * @SuppressWarnings("PHPMD.NPathComplexity")
 */
trait HasXotTable
{
    use HasTableLayoutPage;

    /**
     * Il componente Livewire che mostra la tabella, letto in table(): serve a pageHeaderHasCreateAction().
     */
    protected ?HasTable $xotTableLivewire = null;

    protected static bool $canReplicate = false;

    protected static bool $canView = true;

    protected static bool $canEdit = true;

    public function bootHasXotTable(): void
    {
        if (! $this instanceof Component) {
            return;
        }

        $this->mountTableLayoutFromSession();
    }

    /**
     * La pagina di elenco mostra gia' un CreateAction in testata?
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md (Etichette e titoli di Filament dai file lingua)
     */
    protected function pageHeaderHasCreateAction(): bool
    {
        // La tabella di una Resource (XotBaseResourceTable) non e' la pagina: la pagina e' il componente Livewire che la
        // mostra, salvato in table().
        $page = $this instanceof ListRecords ? $this : $this->xotTableLivewire;
        if (! $page instanceof ListRecords) {
            return false;
        }

        foreach ($page->getCachedHeaderActions() as $action) {
            if ($action instanceof CreateAction) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get table header actions.
     *
     * CRITICO: Deve essere public perché viene chiamato da Filament/Livewire dall'esterno.
     * Filament\Tables\Concerns\InteractsWithTable richiede visibilità PUBLIC.
     * Vedi: Modules/Xot/docs/filament/widget-method-visibility-rules.md
     *
     * @return array<int|string, Action|ActionGroup>
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    public function getTableHeaderActions(): array
    {
        $resource = $this;
        if ($this instanceof ListRecords) {
            $resourceClass = $this->getResource();
            Assert::string($resourceClass);
            $resource = app($resourceClass);
        }

        // dddx(method_exists($resource, 'canAttach'));

        $actions = [];
        // Niente "Nuovo" se la risorsa non ha la pagina `create` (es. moderazione commenti):
        // il pulsante portava a una rotta inesistente.
        $createPageResource = $this->getCreatePageResource();
        // Niente secondo "Nuovo" se la pagina lo ha gia' in testata (XotBaseListRecords::getHeaderActions()): sulle liste
        // comparivano due pulsanti identici uno sopra l'altro (audit UI/UX, laraxot/base_fixcity_fila5#783).
        if (! $this->pageHeaderHasCreateAction()
            && ($createPageResource === null || array_key_exists('create', $createPageResource::getPages()))) {
            // Rispetta canCreate() della risorsa (es. registri in sola lettura): prima il pulsante compariva
            // sempre e portava a una pagina 403.
            $actions[] = CreateAction::make()
                ->visible(static fn (): bool => $createPageResource === null || $createPageResource::canCreate());
        }

        if ($this->shouldShowAssociateAction()) {
            $actions[] = AssociateAction::make()
                ->label('')
                ->icon('heroicon-o-paper-clip');
        }

        if (is_object($resource) && method_exists($resource, 'canAttach')) {
            $actions[] = AttachAction::make()
                ->icon('heroicon-o-link')
                ->iconButton()
                ->visible(static fn (): bool => (bool) $resource->canAttach());
        }

        return $actions;
    }

    /**
     * Azioni della barra della tabella che non agiscono sui record selezionati: stanno accanto a ricerca, filtri e
     * colonne, non in un riquadro d'intestazione proprio.
     *
     * Il selettore lista/griglia stava tra le azioni d'intestazione: dove era l'unica (quasi ovunque, perche' "Nuovo"
     * e' nell'intestazione della pagina) Filament disegnava una card vuota sopra i filtri, e sul telefono era il primo
     * elemento della pagina (audit UI/UX Roosko, base_roosko_fila5#35).
     *
     * @return array<int|string, Action|ActionGroup>
     */
    public function getTableToolbarActions(): array
    {
        return [
            'layout' => TableLayoutToggleTableAction::make('layout'),
        ];
    }

    /**
     * Get grid table columns.
     *
     * In content-grid ogni riga mostra label e valore sulla stessa linea (es. «Ente: 123»).
     *
     * @return array<int, Column|ColumnGroup|LayoutComponent>
     */
    public function getGridTableColumns(): array
    {
        $columns = [];

        foreach (array_values($this->getTableColumns()) as $column) {
            if ($column instanceof ColumnGroup) {
                // Stack::make() non accetta ColumnGroup: nella vista a griglia le colonne
                // raggruppate non hanno un layout sensato, quindi vengono saltate.
                continue;
            }

            if (! $column instanceof Column && ! $column instanceof LayoutComponent) {
                // getTableColumns() può restituire, in alcuni contesti, elementi non tipizzati
                // (fallback deprecato di Filament): si scartano per restare coerenti col
                // tipo atteso da Stack::make().
                continue;
            }

            $gridColumn = clone $column;

            if ($gridColumn instanceof TextColumn) {
                $labelText = PlainTextFromFilamentValueAction::cast($gridColumn->getLabel());

                $gridColumn->formatStateUsing(
                    static function (mixed $state) use ($labelText): string {
                        if ($state === null || $state === '') {
                            return $labelText.': —';
                        }

                        return $labelText.': '.PlainTextFromFilamentValueAction::cast($state);
                    },
                );
            }

            $columns[] = $gridColumn;
        }

        return [
            Stack::make($columns)->space(1),
        ];
    }

    /**
     * Se i filtri vanno applicati solo dopo il bottone "Applica filtri" (default Filament)
     * oppure a ogni modifica del campo.
     *
     * Filament rende il bottone nel piede del form dei filtri, quindi occupa sempre una riga
     * propria: una tabella che vuole i filtri su una riga sola deve rinunciare al bottone e
     * applicare al volo. Il default `true` conserva il comportamento di tutte le tabelle
     * esistenti; si sovrascrive solo dove serve.
     */
    public function shouldDeferTableFilters(): bool
    {
        return true;
    }

    /**
     * Get table filters form columns.
     */
    public function getTableFiltersFormColumns(): int
    {
        $count = count($this->getTableFilters());

        // Nel pannello a comparsa due colonne al massimo, altrimenti esce dallo schermo.
        return $this->getTableFiltersLayout() === FiltersLayout::Dropdown
            ? min(max($count, 1), 2)
            : min($count + 1, 6);
    }

    /**
     * Get table record title attribute.
     */
    public function getTableRecordTitleAttribute(): string
    {
        return 'name';
    }

    /**
     * Configura una tabella Filament.
     *
     * Nota: Questo metodo è stato modificato per risolvere l'errore
     * "Method Filament\Actions\Action::table does not exist" in Filament 3.
     * La soluzione verifica l'esistenza dei metodi getTableHeaderActions(),
     * getTableActions() e getTableBulkActions() prima di chiamarli,
     * garantendo la compatibilità con diverse versioni di Filament.
     *
     * Problema: Il trait chiamava direttamente metodi che potrebbero non esistere
     * nelle classi che lo utilizzano, causando errori in Filament 3.
     *
     * Soluzione: Verifica condizionale dell'esistenza dei metodi prima di chiamarli,
     * mantenendo la retrocompatibilità e prevenendo errori.
     *
     * Ultimo aggiornamento: 10/2023
     */
    public function table(Table $table): Table
    {
        /*
        $modelClass = $this->getModelClass();
        if (! app(TableExistsByModelClassActions::class)->execute($modelClass)) {
            $this->notifyTableMissing();

            return $this->configureEmptyTable($table);
        }

        //  @var Model $model
        $model = app($modelClass);
        Assert::isInstanceOf($model, Model::class);
        */
        // Configurazione base della tabella
        // getTableColumns() può restituire, in alcuni contesti, elementi non tipizzati
        // (fallback deprecato di Filament): si filtrano per restare coerenti col tipo
        // atteso da TableLayoutEnum::getTableColumns().
        // Le Resource costruiscono la tabella da un'istanza della `*Table` class, che non e' un
        // componente Livewire: bootHasXotTable() non scatta e $layoutView resterebbe sempre LIST.
        // Qui si legge la scelta dell'utente (griglia per il cellulare) dalla sessione.
        if (! $this instanceof Component) {
            $this->mountTableLayoutFromSession();
        }

        $tableColumns = array_values(array_filter(
            $this->getTableColumns(),
            static fn (mixed $column): bool => $column instanceof Column || $column instanceof ColumnGroup || $column instanceof LayoutComponent,
        ));

        $mobileColumns = $this->layoutView->isListLayout() ? $this->getTableMobileColumns() : [];
        if ($mobileColumns !== []) {
            $tableColumns = self::keepColumnsOnMobile($tableColumns, $mobileColumns);
        }

        $columns = $this->layoutView->getTableColumns($tableColumns, $this->getGridTableColumns());

        // Prima di getTableHeaderActions(), che guarda la testata della pagina.
        $this->xotTableLivewire = $table->getLivewire();

        // Il cambio griglia/elenco sta nella barra della ricerca (getTableToolbarActions()): da solo nell'intestazione
        // apriva una riga vuota. Le tabelle che lo mettono ancora tra le azioni d'intestazione non lo mostrano due volte.
        $headerActions = array_filter(
            $this->getTableHeaderActions(),
            static fn (mixed $action): bool => ! $action instanceof TableLayoutToggleTableAction,
        );

        $table = $table
            ->recordTitleAttribute($this->getTableRecordTitleAttribute())
            ->heading($this->getTableHeading())
            ->headerActions($headerActions)
            ->columns($columns)
            ->contentGrid($this->layoutView->getTableContentGrid())
            ->filters($this->getTableFilters())
            ->filtersLayout($this->getTableFiltersLayout())
            ->filtersFormColumns($this->getTableFiltersFormColumns())
            ->deferFilters($this->shouldDeferTableFilters())
            // «Reimposta» dei filtri: Filament lo colora `danger`, il colore delle eliminazioni, per un'azione che
            // non distrugge nulla. Grigio, come il trigger dei filtri e lo «x» dei filtri attivi.
            ->filtersResetAction(static fn (Action $action): Action => $action->color('gray'))
            // Il trigger porta sempre il numero dei filtri attivi (Filament lo scrive anche quando e' 0): grigio a
            // riposo, colore primario solo quando la lista e' davvero filtrata.
            ->filtersTriggerAction(static fn (Action $action): Action => $action->badgeColor(static fn (): string => $table->isFiltered() ? 'primary' : 'gray'))
            ->persistFiltersInSession($this->shouldPersistTableFiltersInSession())
            ->recordActions($this->normalizeTableRecordActions($this->getTableActions()))
            ->toolbarActions([...$this->getTableToolbarActions(), ...$this->getTableBulkActions()])
            ->recordActionsPosition($this->getTableRecordActionsPosition())
            // Azioni allineate a sinistra (default): l'icona primaria resta nella stessa colonna anche nelle righe dove
            // il menu "⋮" non c'e' (nessuna azione secondaria permessa), invece di spostarsi a destra.
            ->recordActionsAlignment($this->getTableRecordActionsAlignment())
            ->emptyStateIcon($this->getTableEmptyStateIcon())
            ->emptyStateHeading(fn (): string => $this->isTableNarrowed($table)
                ? __('xot::table.empty_state.filtered.heading')
                : ($this->getTableEmptyStateHeading() ?? __('xot::table.empty_state.heading', ['label' => $table->getPluralModelLabel()])))
            ->emptyStateDescription(fn (): string => $this->isTableNarrowed($table)
                ? __('xot::table.empty_state.filtered.description')
                : ($this->getTableEmptyStateDescription() ?? __('xot::table.empty_state.description')))
            ->emptyStateActions($this->getTableEmptyStateActions())
            ->striped($this->isTableStriped())
            // Mobile: sotto `sm` (640 px) ogni riga diventa una card con etichetta + valore per
            // cella, ordinamento in un select e "seleziona tutti" nell'intestazione: niente scroll
            // orizzontale. Da `sm` in su la tabella resta identica. Vedi
            // Modules/UI/docs/stories/mobile-ux-pass.story.md
            ->stackedOnMobile()
            ->paginated($this->getTablePaginated());

        if ($mobileColumns !== []) {
            // Riga compatta sotto `sm` (resources/css/panel-shell.css): codice, stato e azioni sulla prima riga, il
            // resto (gia' ridotto da getTableMobileColumns()) sulla seconda.
            $table = $table->extraAttributes(['class' => 'fi-ta-compact-on-mobile'], merge: true);
        }

        // Configurazioni opzionali personalizzabili
        $sortColumn = $this->getDefaultTableSortColumn();
        $sortDirection = $this->getDefaultTableSortDirection();
        if ($sortColumn !== null && $sortDirection !== null) {
            $table = $table->defaultSort($sortColumn, $sortDirection);
        }

        $pollInterval = $this->getTablePollInterval();
        if ($pollInterval !== null) {
            $table = $table->poll($pollInterval);
        }

        $table = $this->applyReorderable($table);

        return $table;
    }

    /**
     * Restituisce questo oggetto come `object` generico.
     *
     * I check di duck-typing del trait (getResource/getRelationship/getModel/
     * tableSearch) dipendono dall'host reale a runtime: pagine ListRecords,
     * RelationManager, XotBaseResourceTable, widget. Senza questo confine di
     * tipo PHPStan valuta `method_exists($this, ...)` su ogni classe concreta
     * che usa il trait e segnala i check come sempre veri o sempre falsi.
     */
    private function xotTableHostAsObject(): object
    {
        return $this;
    }

    /**
     * Get table filters.
     *
     * CRITICO: Deve essere public perché viene chiamato da Filament/Livewire dall'esterno.
     * Filament\Tables\Concerns\InteractsWithTable richiede visibilità PUBLIC.
     * Vedi: Modules/Xot/docs/filament/widget-method-visibility-rules.md
     *
     * @return array<string|int, Filter|TernaryFilter|BaseFilter>
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    public function getTableFilters(): array
    {
        return [];
    }

    /**
     * Get table actions.
     *
     * CRITICO: Deve essere public perché viene chiamato da Filament/Livewire dall'esterno.
     * Vedi: Modules/Xot/docs/filament/widget-method-visibility-rules.md
     *
     * @return array<int|string, Action|ActionGroup>
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    public function getTableActions(): array
    {
        $actions = [];
        $resource = $this;
        // Ripristinato a method_exists() il 2026-09-11: un giro precedente
        // aveva ristretto questo controllo a `$this instanceof ListRecords`,
        // pensato per le pagine, ma XotBaseResourceTable::getTableActions()
        // (usato da OGNI {Model}sTable.php del repo, non solo dalle pagine
        // ListRecords) espone `getResource()` senza essere una ListRecords —
        // verificato dal vivo: la versione ristretta faceva sparire
        // view/edit/delete di default per tutte quelle tabelle (es.
        // ChartsTable::getTableActions() tornava [] invece di
        // view/edit/delete), zero errori, nessuna eccezione. Nessuna
        // giustificazione trovata per la versione ristretta (nessuna story
        // la documenta); il controllo ampio e' quello verificato corretto
        // per il resto di questa sessione.
        // L'host del trait e' ignoto a compile-time (pagine, RelationManager,
        // XotBaseResourceTable, widget): il check gira sull'oggetto generico
        // perche' PHPStan non possa provarne l'esito su ogni classe concreta.
        $tableHost = $this->xotTableHostAsObject();
        if (method_exists($tableHost, 'getResource')) {
            $resourceClass = $tableHost->getResource();
            Assert::string($resourceClass);
            $resource = app($resourceClass);
        }
        Assert::object($resource);

        // Le tabelle con record array (`->records()`, es. riepiloghi nei widget) non hanno un modello da
        // autorizzare: con `Model $record` la closure lanciava TypeError e la pagina andava in 500.
        //
        // In un widget `canView()` dice se il widget si vede, non se una riga si puo' aprire: preso per il permesso sulla
        // riga aggiungeva un «Vedi» che apriva una finestra vuota (quaeris-tv/base_quaeris_fila5#1368).
        if (! $resource instanceof Widget && method_exists($resource, 'canView')) {
            $actions['view'] = self::withRecordReturnTo(
                ViewAction::make()
                    ->iconButton()
                    ->tooltip((string) __('filament-actions::view.single.label'))
                    ->visible(static fn (mixed $record): bool => $record instanceof Model && (bool) $resource->canView($record)),
                isAnchor: true,
            );
        }

        if (method_exists($resource, 'canEdit')) {
            $actions['edit'] = self::withRecordReturnTo(
                EditAction::make()
                    ->iconButton()
                    ->tooltip((string) __('filament-actions::edit.single.label'))
                    ->visible(static fn (mixed $record): bool => $record instanceof Model && (bool) $resource->canEdit($record)),
                isAnchor: ! isset($actions['view']),
            );
        }

        if (method_exists($resource, 'canDelete')) {
            $actions['delete'] = DeleteAction::make()
                ->iconButton()
                ->tooltip((string) __('filament-actions::delete.single.label'))
                ->visible(static fn (mixed $record): bool => $record instanceof Model && (bool) $resource->canDelete($record));
        }

        if ($this->shouldShowReplicateAction()) {
            $actions['replicate'] = ReplicateAction::make()
                ->iconButton()
                ->tooltip((string) __('filament-actions::replicate.single.label'));
        }

        // Check if class has the getRelationship method
        // Note: In some contexts (ListRecords), getRelationship() may not exist
        $tableHost = $this->xotTableHostAsObject();
        if ($this->shouldShowDetachAction() && method_exists($tableHost, 'getRelationship')) {
            $relationship = $tableHost->getRelationship();

            if ($relationship instanceof BelongsToMany) {
                $actions['detach'] = DetachAction::make()
                    ->iconButton()
                    ->tooltip((string) __('user::actions.detach'));
            }
        }

        return $actions;
    }

    /**
     * Variante piu' stretta del vocabolario di riga, per le tabelle con molte azioni di dominio: restano in vista solo le
     * azioni `$primary` (di norma `edit`, grigia) e tutte le altre, di dominio comprese, vanno nel menu "⋮". Le azioni
     * raggruppate tornano alla vista di voce di menu (etichetta e icona) anche se erano `iconButton()`.
     *
     * Si compone con `normalizeTableRecordActions()`, che gira comunque su `getTableActions()`: l'azione primaria
     * diventa l'icona con tooltip e il menu, gia' fatto, resta com'e'. Il menu e' lo stesso dei due percorsi
     * (`recordActionsMenu()`).
     *
     * @param  array<int|string, Action|ActionGroup>  $actions
     * @param  list<string>  $primary  chiavi delle azioni che restano visibili sulla riga
     * @return array<int|string, Action|ActionGroup>
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    public static function groupSecondaryRecordActions(array $actions, array $primary = ['edit']): array
    {
        $visible = array_map(
            // Matita grigia: sulla riga il colore primario segnala solo cio' che va fatto, non ogni comando.
            static fn (Action|ActionGroup $action): Action|ActionGroup => $action instanceof Action ? $action->color('gray') : $action,
            array_intersect_key($actions, array_flip($primary)),
        );
        $grouped = [];
        foreach (array_diff_key($actions, $visible) as $action) {
            $grouped[] = $action instanceof Action ? $action->grouped() : $action;
        }

        if ($grouped === []) {
            return $visible;
        }

        return [...$visible, 'more' => self::recordActionsMenu($grouped)];
    }

    /**
     * Il menu "⋮" delle azioni di riga, uguale per `normalizeTableRecordActions()` e `groupSecondaryRecordActions()`:
     * icona grigia con etichetta e tooltip tradotti (`xot::actions.more`).
     *
     * @param  array<int|string, Action|ActionGroup>  $grouped
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    private static function recordActionsMenu(array $grouped): ActionGroup
    {
        return ActionGroup::make($grouped)
            ->icon('heroicon-m-ellipsis-vertical')
            ->label((string) __('xot::actions.more'))
            ->tooltip((string) __('xot::actions.more'))
            ->color('gray')
            ->iconButton();
    }

    /**
     * Azione di riga con `return_to`: dalla pagina view/edit si torna all'elenco sulla stessa riga
     * (`#record-N`, vedi IDColumn). L'URL di destinazione e' quello che Filament assegnerebbe
     * comunque; dove non ce n'e' uno (modale, widget) resta `null`.
     *
     * `$isAnchor`: l'ancora `record-N` sta sull'azione quando nessuna IDColumn e' visibile. Una colonna
     * nascosta di default (la regola nei `*Table` del repo) non entra nel DOM, e senza bersaglio il ritorno
     * non troverebbe la riga. Con l'ID visibile resta lo `<span>` della colonna: mai due `id` uguali.
     */
    private static function withRecordReturnTo(Action $action, bool $isAnchor): Action
    {
        $action->url(static function (Action $action): ?string {
            $url = $action->getHasActionsLivewire()?->getDefaultActionUrl($action);
            $record = $action->getRecord();
            $key = $record instanceof Model ? $record->getKey() : null;

            return $url === null || (! is_int($key) && ! is_string($key))
                ? $url
                : RecordAnchor::appendReturnTo($url, RecordAnchor::currentUrl(), $key);
        });

        if (! $isAnchor) {
            return $action;
        }

        return $action->extraAttributes(static function (Action $action, Model $record): array {
            $key = $record->getKey();

            return (! is_int($key) && ! is_string($key)) || self::hasVisibleIdColumn($action)
                ? []
                : ['id' => RecordAnchor::id($key)];
        });
    }

    /**
     * Un solo vocabolario per le azioni di riga di tutte le tabelle XotBase (audit UI/UX Roosko, base_roosko_fila5#35):
     * - l'azione primaria (vedi, altrimenti modifica) e' un'icona con tooltip;
     * - le altre azioni CRUD (modifica, elimina, ripristina, duplica, scollega) stanno in un menu "⋮": niente
     *   cestino rosso ripetuto su ogni riga, e la conferma dell'eliminazione resta quella di Filament;
     * - le azioni di dominio scritte dalle singole tabelle restano come sono, tra l'icona e il menu, a meno che non
     *   dichiarino la loro posizione (XotBaseAction + HasRecordActionPlacement): `inRecordActionsMenu()` le mette nel
     *   menu, in una sezione sopra modifica/elimina; `primaryRecordAction()` ne fa l'icona primaria al posto di
     *   «vedi»/«modifica», che restano icona sulle righe dove l'azione di dominio non e' visibile e voce di menu sulle
     *   altre (al massimo un'icona primaria per riga).
     *
     * Vale anche per le tabelle che ridefiniscono `getTableActions()` con `EditAction::make()` e `DeleteAction::make()`:
     * prima ognuna le disegnava a modo suo (pulsanti pieni «Modifica»/«Elimina», icone colorate, «Vedi»). Una tabella
     * che ha davvero bisogno di un altro schema spegne la regola con `shouldNormalizeTableRecordActions()`.
     *
     * @param  array<int|string, Action|ActionGroup>  $actions
     * @return array<int|string, Action|ActionGroup>
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    protected function normalizeTableRecordActions(array $actions): array
    {
        if (! $this->shouldNormalizeTableRecordActions()) {
            return $actions;
        }

        $crudPrimaryKey = self::primaryRecordActionKey($actions);
        $domainPrimary = self::domainPrimaryRecordAction($actions);
        $primary = [];
        $inline = [];
        $domainMenu = [];
        $crudMenu = [];

        foreach ($actions as $key => $action) {
            if ($action === $domainPrimary) {
                $primary = [$key => self::asPrimaryRecordAction($action), ...$primary];

                continue;
            }

            if ($key === $crudPrimaryKey && $action instanceof Action) {
                if (! $domainPrimary instanceof Action) {
                    $primary[$key] = self::asPrimaryRecordAction($action);

                    continue;
                }

                // Con un'azione primaria di dominio «vedi»/«modifica» resta l'icona solo sulle righe dove quella non
                // c'e' (es. «Riprova» solo sulle trasmissioni fallite); sulle altre righe passa nel menu.
                $crudMenu[] = $action->getClone()
                    ->grouped()
                    ->hidden(static fn (mixed $record): bool => ! self::isRecordActionVisibleFor($domainPrimary, $record));
                $primary[$key] = self::asPrimaryRecordAction($action)
                    ->hidden(static fn (mixed $record): bool => self::isRecordActionVisibleFor($domainPrimary, $record));

                continue;
            }

            if ($action instanceof XotBaseAction && $action->getRecordActionPlacement() === RecordActionPlacementEnum::MENU) {
                $domainMenu[] = $action->grouped();

                continue;
            }

            if (self::isSecondaryCrudAction($action)) {
                $crudMenu[] = $action->grouped();

                continue;
            }

            $inline[$key] = $action;
        }

        $result = [...$primary, ...$inline];
        $grouped = ($domainMenu !== [] && $crudMenu !== [])
            // Due sezioni separate da una riga: prima le azioni di dominio, poi modifica/elimina.
            ? [ActionGroup::make($domainMenu)->dropdown(false), ActionGroup::make($crudMenu)->dropdown(false)]
            : [...$domainMenu, ...$crudMenu];

        if ($grouped !== []) {
            $result['xot_record_actions'] = self::recordActionsMenu($grouped);
        }

        return $result;
    }

    /**
     * Icona con tooltip (l'etichetta dell'azione): la forma dell'azione primaria di riga.
     */
    private static function asPrimaryRecordAction(Action $action): Action
    {
        return $action->iconButton()
            ->tooltip(static fn (Action $action): string => PlainTextFromFilamentValueAction::cast($action->getLabel()));
    }

    /**
     * La prima azione che si dichiara primaria (HasRecordActionPlacement::primaryRecordAction()).
     *
     * @param  array<int|string, Action|ActionGroup>  $actions
     */
    private static function domainPrimaryRecordAction(array $actions): ?Action
    {
        foreach ($actions as $action) {
            if ($action instanceof XotBaseAction && $action->getRecordActionPlacement() === RecordActionPlacementEnum::PRIMARY) {
                return $action;
            }
        }

        return null;
    }

    /**
     * L'azione e' visibile (e permessa) per questa riga? Si valuta su una copia, come fa Filament per ogni riga
     * (`getClone()->record($record)`), per non toccare lo stato dell'azione registrata nella tabella. Le righe senza
     * modello (`->records()` con array) non hanno azioni di dominio da autorizzare: li' resta «vedi».
     */
    private static function isRecordActionVisibleFor(Action $action, mixed $record): bool
    {
        if (! $record instanceof Model) {
            return false;
        }

        $probe = $action->getClone();
        $probe->record($record);

        return ! $probe->isHidden();
    }

    /**
     * Tabelle che disegnano da se' le azioni di riga (es. un flusso con un pulsante «Conferma» per riga).
     */
    protected function shouldNormalizeTableRecordActions(): bool
    {
        return true;
    }

    /**
     * La chiave dell'azione primaria: la prima «vedi», altrimenti la prima «modifica».
     *
     * @param  array<int|string, Action|ActionGroup>  $actions
     */
    private static function primaryRecordActionKey(array $actions): int|string|null
    {
        foreach ([ViewAction::class, EditAction::class] as $class) {
            foreach ($actions as $key => $action) {
                if ($action instanceof $class) {
                    return $key;
                }
            }
        }

        return null;
    }

    /**
     * @phpstan-assert-if-true Action $action
     */
    private static function isSecondaryCrudAction(Action|ActionGroup $action): bool
    {
        foreach ([ViewAction::class, EditAction::class, DeleteAction::class, ForceDeleteAction::class, RestoreAction::class, ReplicateAction::class, DetachAction::class, DissociateAction::class] as $class) {
            if ($action instanceof $class) {
                return true;
            }
        }

        return false;
    }

    /**
     * Le colonne che restano sul telefono (sotto `sm`, 640 px), per nome: di norma codice, stato e quantita' o
     * posizione. Le altre si vedono da `sm` in su e nella pagina di dettaglio. Vuoto (default): la scheda impilata di
     * `stackedOnMobile()` con tutte le colonne, come prima.
     *
     * L'ordine resta quello della tabella: la prima colonna rimasta e' il titolo della riga compatta, i badge le stanno
     * accanto, le altre vanno a capo con la loro etichetta. Una colonna che ha gia' `visibleFrom()`/`hiddenFrom()` resta com'e'.
     *
     * @return list<string>
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    protected function getTableMobileColumns(): array
    {
        return [];
    }

    /**
     * @param  list<Column|ColumnGroup|LayoutComponent>  $columns
     * @param  list<string>  $mobileColumns
     * @return list<Column|ColumnGroup|LayoutComponent>
     */
    private static function keepColumnsOnMobile(array $columns, array $mobileColumns): array
    {
        foreach ($columns as $column) {
            if ($column instanceof Column
                && ! in_array($column->getName(), $mobileColumns, true)
                && $column->getVisibleFrom() === null
                && $column->getHiddenFrom() === null) {
                $column->visibleFrom('sm');
            }
        }

        return $columns;
    }

    /**
     * Lista ristretta da ricerca o filtri: lo stato vuoto parla dei filtri, non della lista.
     */
    private function isTableNarrowed(Table $table): bool
    {
        $livewire = $table->getLivewire();

        return $table->isFiltered()
            || $livewire->hasTableSearch()
            || $livewire->getTableColumnSearchIndicators() !== [];
    }

    private static function hasVisibleIdColumn(Action $action): bool
    {
        foreach ($action->getTable()?->getVisibleColumns() ?? [] as $column) {
            if ($column instanceof IDColumn) {
                return true;
            }
        }

        return false;
    }

    /**
     * Regola per record dell'azione di eliminazione di gruppo (audit DCP-181, A-1): come Filament, un modello SENZA policy resta consentito (la
     * stringa `'delete'` lo negherebbe: `Gate::inspect` senza policy dice no); con una policy decide `delete()` su ogni record.
     *
     * @return \Closure(Model): bool
     */
    public static function bulkDeleteRecordAuthorization(): \Closure
    {
        return static fn (Model $record): bool => Gate::getPolicyFor($record) === null
            || Gate::allows('delete', $record);
    }

    /**
     * Get table bulk actions.
     *
     * CRITICO: Deve essere public perché viene chiamato da Filament/Livewire dall'esterno.
     * Filament\Tables\Concerns\InteractsWithTable richiede visibilità PUBLIC.
     * Vedi: Modules/Xot/docs/filament/widget-method-visibility-rules.md
     *
     * @return array<int|string, BulkAction>
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    public function getTableBulkActions(): array
    {
        return [
            // Etichetta di Filament («Elimina selezionati»): senza testo il menu mostrava solo un cestino.
            'delete' => DeleteBulkAction::make()
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation(),
        ];
    }

    /**
     * Get model class.
     *
     *
     * @return class-string<Model>
     *
     * @phpstan-return class-string<Model>
     *
     * @throws \Exception Se non viene trovata una classe modello valida
     */
    public function getModelClass(): string
    {
        // Su pagine "related records" / relation manager, getModel() risale al
        // model della Resource proprietaria (es. SurveyPdf), non al model della
        // relazione mostrata in tabella (es. Contact): va usato getRelationship().
        $tableHost = $this->xotTableHostAsObject();
        if (method_exists($tableHost, 'getRelationship')) {
            $relationship = $tableHost->getRelationship();
            Assert::isInstanceOfAny($relationship, [Relation::class, Builder::class]);
            $related = $relationship instanceof Builder ? $relationship->getModel() : $relationship->getRelated();
            if ($related instanceof Model) {
                /** @var class-string<Model> $relatedClass */
                $relatedClass = get_class($related);

                return $relatedClass;
            }
        }

        if (method_exists($tableHost, 'getModel')) {
            $model = $tableHost->getModel();
            Assert::string($model);
            if (! is_a($model, Model::class, true)) {
                throw new RuntimeException('Invalid model class '.$model);
            }

            return $model;
        }

        throw new RuntimeException('No model found in '.class_basename(self::class).'::'.__FUNCTION__);
    }

    /**
     * Get table search query.
     *
     * CRITICO: Deve essere public per rispettare il contratto ListRecords.
     */
    public function getTableSearch(): ?string
    {
        $tableHost = $this->xotTableHostAsObject();
        if (! property_exists($tableHost, 'tableSearch')) {
            return null;
        }

        $tableSearch = $tableHost->tableSearch;

        if (! filled($tableSearch)) {
            return null;
        }

        $trimmed = Str::trim(SafeStringCastAction::cast($tableSearch));

        return $trimmed !== '' ? $trimmed : null;
    }

    /**
     * Get list table columns.
     *
     * @return array<string, Column|ColumnGroup|LayoutComponent>
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    abstract protected function getTableColumns(): array;

    /**
     * Get table heading.
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    protected function getTableHeading(): ?string
    {
        return $this->translateTableKey('table.heading');
    }

    /**
     * Testo dal file di lingua della tabella (`<modulo>::<tabella>.<suffisso>`), o `null` se la chiave manca.
     */
    private function translateTableKey(string $suffix): ?string
    {
        /** @var string $transKey */
        $transKey = app(GetTransKeyAction::class)->execute(static::class);
        $key = Str::of($transKey)
            ->append('.'.$suffix)
            ->replace('.cluster.pages.', '.')
            ->toString();

        if (Str::startsWith($key, 'edit_')) {
            $key = Str::after($key, 'edit_');
        }

        if (Str::endsWith($key, '_widget')) {
            $key = Str::beforeLast($key, '_widget');
        }

        $trans = trans($key);

        if (! is_string($trans)) {
            return null;
        }

        return $trans !== $key ? $trans : null;
    }

    /**
     * Azioni dello stato vuoto: con ricerca o filtri attivi «Azzera filtri e ricerca»; a lista davvero vuota il «Nuovo …»
     * della risorsa, se l'utente puo' creare e la risorsa ha la pagina di creazione.
     *
     * @return array<int|string, Action>
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    protected function getTableEmptyStateActions(): array
    {
        $actions = [
            'reset' => Action::make('resetTableFromEmptyState')
                ->label(__('xot::table.empty_state.filtered.action'))
                ->icon('heroicon-o-x-mark')
                ->color('gray')
                ->visible(fn (Table $table): bool => $this->isTableNarrowed($table))
                ->action(static function (HasTable $livewire): void {
                    $livewire->resetTableSearch();
                    // Metodi di InteractsWithTable, non del contratto HasTable.
                    if (method_exists($livewire, 'resetTableColumnSearches')) {
                        $livewire->resetTableColumnSearches();
                    }
                    if (method_exists($livewire, 'removeTableFilters')) {
                        $livewire->removeTableFilters();
                    }
                }),
        ];

        $resource = $this->getCreatePageResource();
        // La risorsa correlata puo' stare in un altro pannello (temi e modelli di Notify aperti da un'indagine): li' la
        // rotta di creazione non esiste e l'elenco vuoto rispondeva 500.
        if ($resource !== null && array_key_exists('create', $resource::getPages()) && Route::has($resource::getRouteBaseName().'.create')) {
            $create = CreateAction::make('createFromEmptyState')
                ->icon('heroicon-o-plus')
                ->visible(fn (Table $table): bool => ! $this->isTableNarrowed($table) && $resource::canCreate())
                ->url(static fn (): string => RecordAnchor::appendReturnTo($resource::getUrl('create', shouldGuessMissingParameters: true), RecordAnchor::currentUrl()));
            $label = is_subclass_of($resource, XotBaseResource::class) ? $resource::createActionLabel() : null;
            if ($label !== null) {
                $create->label($label);
            }
            $actions['create'] = $create;
        }

        return $actions;
    }

    /**
     * Titolo dello stato vuoto a lista davvero vuota: dal file di lingua della tabella
     * (`<modulo>::<tabella>.table.empty_state.heading`), altrimenti «Nessun elemento in «<etichetta>»».
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    protected function getTableEmptyStateHeading(): ?string
    {
        return $this->translateTableKey('table.empty_state.heading');
    }

    /**
     * Spiegazione di dominio a lista vuota (es. «I formulari nascono dai conferimenti e dalle uscite»): dal file di
     * lingua della tabella (`<modulo>::<tabella>.table.empty_state.description`), altrimenti un testo generico.
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    protected function getTableEmptyStateDescription(): ?string
    {
        return $this->translateTableKey('table.empty_state.description');
    }

    /**
     * Icona dello stato vuoto: un vassoio, non la «x» di Filament che sembra un errore.
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    protected function getTableEmptyStateIcon(): string
    {
        return 'heroicon-o-inbox';
    }

    protected function shouldShowAssociateAction(): bool
    {
        return false;
    }

    /**
     * La Resource le cui pagine dicono se il pulsante "Nuovo" porta da qualche parte.
     *
     * Vale per le pagine ListRecords e per le classi Table con `getResource()` statico
     * (XotBaseResourceTable). I RelationManager restano fuori di proposito: il loro
     * `getResource()` d'istanza restituisce la Resource dell'owner, le cui pagine non dicono
     * nulla sulla creazione di un record della relazione. `null` = nessuna Resource da
     * interrogare, quindi "Nuovo" resta visibile.
     *
     * @return class-string<resource>|null
     */
    private function getCreatePageResource(): ?string
    {
        $resourceClass = null;
        $tableHost = $this->xotTableHostAsObject();
        if ($this instanceof ListRecords) {
            $resourceClass = $this->getResource();
        } elseif (method_exists($tableHost, 'getResource') && (new ReflectionMethod($tableHost, 'getResource'))->isStatic()) {
            $resourceClass = $tableHost->getResource();
        }

        return is_string($resourceClass) && is_a($resourceClass, Resource::class, true) ? $resourceClass : null;
    }

    protected function shouldShowAttachAction(): bool
    {
        return method_exists($this->xotTableHostAsObject(), 'getRelationship');
    }

    protected function shouldShowDetachAction(): bool
    {
        return method_exists($this->xotTableHostAsObject(), 'getRelationship');
    }

    protected function shouldShowReplicateAction(): bool
    {
        return static::$canReplicate;
    }

    protected function shouldShowViewAction(): bool
    {
        return static::$canView;
    }

    protected function shouldShowEditAction(): bool
    {
        return static::$canEdit;
    }

    /**
     * Get header actions.
     *
     * @return array<string, Action>
     */
    protected function getHeaderActions(): array
    {
        $create = CreateAction::make()->icon('heroicon-o-plus');

        return ['create' => $create];
    }

    /**
     * Filtri nel pannello del pulsante «Filtra», accanto alla ricerca: i dati partono subito sotto il
     * titolo e i filtri attivi restano visibili come etichette. Il riquadro sempre aperto occupava circa
     * 200 px in ogni elenco. Chi lo vuole aperto ridefinisce il metodo con `AboveContent`.
     *
     * @see Modules/UI/docs/linee-guida-interfaccia.md
     */
    protected function getTableFiltersLayout(): FiltersLayout
    {
        return FilamentFeaturesData::make()->tableFiltersLayout();
    }

    /**
     * Get table record actions position.
     */
    protected function getTableRecordActionsPosition(): RecordActionsPosition
    {
        return RecordActionsPosition::BeforeColumns;
    }

    /**
     * Allineamento delle azioni di riga (`start`, `center`, `end`, ... di `Alignment`).
     */
    protected function getTableRecordActionsAlignment(): string
    {
        return 'start';
    }

    /**
     * Whether table rows are striped.
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    protected function isTableStriped(): bool
    {
        return true;
    }

    /**
     * Whether table filters persist in session.
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }

    /**
     * Get table pagination options.
     * Can return bool (true/false) or array of page sizes [10, 25, 50, 100].
     *
     * @return bool|array<int, int|string>
     */
    protected function getTablePaginated(): bool|array
    {
        return true;
    }

    /**
     * Get default table sort column.
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    protected function getDefaultTableSortColumn(): ?string
    {
        try {
            $modelClass = $this->getModelClass();
            /** @var Model $model */
            $model = app($modelClass);
            Assert::isInstanceOf($model, Model::class);

            // Non tutte le tabelle hanno `id` (cache e cache_locks usano `key`): con la colonna fissa l'elenco dava 500.
            return $model->getQualifiedKeyName();
        } catch (\Throwable) {
            // modello non ricavabile (es. relation manager senza record proprietario): nessun ordinamento di default,
            // non un errore. Prima catturava solo \Exception e un \Error di PHP rompeva la configurazione della tabella.
            return null;
        }
    }

    /**
     * Get default table sort direction.
     *
     * @not-deprecated Hook di progetto, non il metodo deprecato omonimo di Filament.
     */
    protected function getDefaultTableSortDirection(): ?string
    {
        return 'desc';
    }

    /**
     * Get table polling interval.
     * Returns null to disable polling, or a string like '30s' to enable.
     */
    protected function getTablePollInterval(): ?string
    {
        return null;
    }

    /**
     * Notify that table is missing.
     */
    protected function notifyTableMissing(): void
    {
        $modelClass = $this->getModelClass();
        /** @var Model $model */
        $model = app($modelClass);
        Assert::isInstanceOf($model, Model::class);

        Notification::make()
            ->title((string) __('user::notifications.table_missing.title'))
            ->body((string) __('user::notifications.table_missing.body', [
                'table' => $model->getTable(),
            ]))
            ->persistent()
            ->warning()
            ->send();
    }

    /**
     * Configure empty table.
     */
    protected function configureEmptyTable(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                static fn (Builder $query): Builder => $query->whereNull('id')
            )
            ->columns([
                TextColumn::make('message')
                    ->default(__('user::fields.message.default'))
                    ->html(),
            ])
            ->headerActions([])
            ->recordActions([]);
    }

    /**
     * Get searchable columns.
     *
     * @return array<string>
     */
    protected function getSearchableColumns(): array
    {
        return ['id', 'name'];
    }

    /**
     * Check if search is enabled.
     */
    protected function hasSearch(): bool
    {
        return true;
    }

    /**
     * Check if model has a specific column via schema introspection.
     * Generic, reusable method for any column check.
     */
    protected function hasColumn(string $column): bool
    {
        try {
            $modelClass = $this->getModelClass();
        } catch (RuntimeException) {
            // Widget tabella senza model dichiarato (es. ContactWidget Quaeris,
            // che interroga via getTableQuery()): nessuna colonna nota, quindi
            // niente riordino. Prima l'eccezione saliva da applyReorderable()
            // e la pagina rispondeva 500 a ogni caricamento Livewire.
            return false;
        }
        $model = app($modelClass);
        Assert::isInstanceOf($model, Model::class);

        // Cache per connessione.tabella.colonna ora in ModelHasColumnAction, condivisa con i componenti
        // Filament che si nascondono dove la colonna manca.
        return app(ModelHasColumnAction::class)->execute($model, $column);
    }

    /**
     * Get the column name used for table reordering.
     * Returns 'order_column' if it exists in the model's table, null otherwise.
     */
    protected function getOrderColumn(): ?string
    {
        if ($this->hasColumn('order_column')) {
            return 'order_column';
        }

        return null;
    }

    /**
     * Apply reorderable to table if order column is available.
     */
    protected function applyReorderable(Table $table): Table
    {
        $orderColumn = $this->getOrderColumn();

        if ($orderColumn !== null) {
            return $table->reorderable($orderColumn);
        }

        return $table;
    }
}
