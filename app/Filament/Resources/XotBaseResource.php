<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources;

use Filament\Facades\Filament;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\RelationManagers\RelationGroup;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Resources\RelationManagers\RelationManagerConfiguration;
use Filament\Resources\Resource as FilamentResource;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Components\Component;
use Filament\Support\Contracts\HasLabel;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Modules\Media\Actions\GetAttachmentsSchemaAction;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Actions\Filament\GetResourceClassNameByModelClassAction;
use Modules\Xot\Actions\GetTransKeyAction;
use Modules\Xot\Actions\Number\FormatNumberAction;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Webmozart\Assert\Assert;

use function Safe\glob;

/**
 * @method static string getUrl(?string $name = null, array<string, mixed> $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?\Illuminate\Database\Eloquent\Model $tenant = null, bool $shouldGuessMissingParameters = false, ?string $configuration = null)
 */
abstract class XotBaseResource extends FilamentResource
{
    use NavigationLabelTrait;

    private const int NAVIGATION_BADGE_SECONDS = 300;

    protected static ?string $model = null;

    /**
     * Nome del modello dal file lingua della Resource (`<modulo>::<risorsa>.model.label`, es. «segnalazione»).
     * Senza la chiave resta il comportamento di Filament (nome della classe, «Ticket»), che finiva nei titoli
     * («Visualizza Ticket») anche dove il pannello dice «Segnalazioni» (audit laraxot/base_fixcity_fila5#783).
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md (Etichette e titoli di Filament dai file lingua)
     */
    public static function getModelLabel(): string
    {
        $key = static::getKeyTrans('model.label');
        $label = trans($key);

        // «<risorsa>.model» e' il valore di comodo che il vecchio salvataggio automatico scriveva: non e' un'etichetta.
        return is_string($label) && $label !== $key && $label !== '' && ! str_ends_with($label, '.model') ? $label : parent::getModelLabel();
    }

    /**
     * Titolo dell'elenco e briciole: `<risorsa>.model.plural` se tradotto («Contatti»), altrimenti la voce di menu
     * (che in molti file di lingua e' al singolare o e' un titolo di sezione, es. «Gestione Notifiche»).
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    #[\Override]
    public static function getPluralModelLabel(): string
    {
        $key = static::getKeyTrans('model.plural');
        $label = trans($key);

        return is_string($label) && $label !== $key && $label !== '' ? $label : static::getNavigationLabel();
    }

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    /**
     * Filament mette in maiuscolo l'iniziale di ogni parola di titoli, briciole e menu
     * (`ucwords_for_locale`), in qualunque lingua: «Regole Di Benchmarking». In italiano,
     * come in tedesco e spagnolo, l'etichetta tradotta e' gia' scritta come va mostrata.
     */
    protected static bool $hasTitleCaseModelLabel = false;

    /**
     * @param  array<string, bool|float|int|string|null>  $params
     */
    public static function trans(string $key, bool $exceptionIfNotExist = false, array $params = []): string
    {
        $tmp = static::getKeyTrans($key);
        $res = trans($tmp, $params);

        if (is_string($res)) {
            if ($exceptionIfNotExist && $res === $tmp) {
                throw new \Exception('['.__LINE__.']['.class_basename(self::class).']');
            }

            return $res;
        }

        if (is_array($res)) {
            $first = current($res);
            if (is_string($first) || is_numeric($first)) {
                return is_string($first) ? $first : ((string) $first);
            }
        }

        return 'fix:'.$tmp;
    }

    /**
     * Etichetta di «Nuovo …» della risorsa (`<modulo>::<risorsa>.actions.create.label`), o `null` per usare quella
     * di Filament. Una sola regola per il pulsante dell'intestazione dell'elenco e per lo stato vuoto della tabella.
     *
     * Chiave mancante: trans() restituisce la chiave stessa (contiene "::"), un segnaposto "fix:" o il nome della
     * chiave scritto da AutoLabelAction ('create'): in tutti i casi vale l'etichetta di Filament ("Nuovo ...").
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    public static function createActionLabel(): ?string
    {
        // `model.create` per il genere giusto («Nuova pagina»: Filament direbbe «Nuovo Pagina»), poi `actions.create.label`.
        foreach (['model.create', 'actions.create.label'] as $key) {
            $label = static::trans($key);
            $isPlaceholder = $label === '' || str_contains($label, '::') || str_starts_with($label, 'fix:')
                || in_array(mb_strtolower($label), ['create', 'crea', 'new', 'nuovo'], true);
            if (! $isPlaceholder) {
                return $label;
            }
        }

        return null;
    }

    public static function getModuleName(): string
    {
        return Str::before(Str::after(static::class, 'Modules\\'), '\\');
    }

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }

    /**
     * Modelli derivati dal nome della Resource, memoizzati per classe.
     *
     * La property `$model` di Filament e' dichiarata sul parent: una Resource che non la
     * ridichiara scrive nello slot condiviso da tutte le altre nella stessa condizione
     * (457 su 571 in questo progetto), e la prima risolta detta il modello a tutte.
     * La mappa indicizzata per `static::class` memoizza senza contaminare.
     *
     * @var array<class-string, class-string<Model>>
     */
    private static array $resolvedModels = [];

    /**
     * @return class-string<Model>
     */
    public static function getModel(): string
    {
        if (static::$model !== null) {
            $res = static::$model;
            Assert::subclassOf(
                $res,
                Model::class,
                \sprintf('Class %s must extend Eloquent Model', $res),
            );

            return $res;
        }
        if (isset(self::$resolvedModels[static::class])) {
            return self::$resolvedModels[static::class];
        }

        $moduleName = static::getModuleName();
        $modelName = Str::before(class_basename(static::class), 'Resource');
        $res = 'Modules\\'.$moduleName.'\Models\\'.$modelName;
        Assert::classExists($res, \sprintf('Model class %s does not exist', $res));
        Assert::subclassOf(
            $res,
            Model::class,
            \sprintf('Class %s must extend Eloquent Model', $res),
        );
        self::$resolvedModels[static::class] = $res;

        return $res;
    }

    /**
     * @return array<int|string, \Filament\Schemas\Components\Component>
     *                                                                   DEVE ESSERE FINAL !!
     */
    final public function getFormSchema(): array
    {
        return [];
    }

    /**
     * Bridge di migrazione — schema form ancora sulla Resource.
     * La classe `{Model}Form` è **obbligatoria** ({@see static::getFormClass()}):
     * se manca si solleva errore. Old serve solo a spostare il contenuto dentro
     * `Schemas\{Model}Form::getFormSchema()`; a migrazione chiusa si rimuove.
     *
     * ATTENZIONE: NON rendere `getFormSchema()` astratto senza prima migrare i
     * ~100 consumer che ancora implementano solo `getFormSchemaOld()` (grep
     * `getFormSchemaOld` su `Modules/*`) — vedi docs/rendicontazione/chat/STOP-*-getformschema-*.md.
     *
     * NON final: ~55 Resource in Modules/* sovrascrivono questo metodo durante
     * la migrazione. Con `final` ogni override fallisce al bootstrap
     * ("Cannot override final method") e blocca anche PHPStan.
     *
     * @return array<int|string, \Filament\Schemas\Components\Component>
     */
    public function getFormSchemaOld(): array
    {
        return [];
    }

    /**
     * @return class-string<XotBaseResourceForm>
     */
    public static function getFormClass(): string
    {
        // return AuthorForm::configure($schema); -- esempio della doc Filament, tenuto come riferimento.
        $resource = static::getResourceBaseName();

        return static::resolveResourcePartClass(
            folder: 'Schemas',
            byModel: class_basename(static::getModel()).'Form',
            byResource: $resource.'Form',
            baseClass: XotBaseResourceForm::class,
        );
    }

    final public static function form(Schema $schema): Schema
    {
        $class = static::getFormClass();
        $configured = $class::configure($schema);
        Assert::isInstanceOf($configured, Schema::class);

        return $configured;
    }

    /**
     * @return class-string<XotBaseResourceTable>
     */
    public static function getTableClass(): string
    {
        $resource = static::getResourceBaseName();

        return static::resolveResourcePartClass(
            folder: 'Tables',
            byModel: Str::plural(class_basename(static::getModel())).'Table',
            byResource: Str::plural($resource).'Table',
            baseClass: XotBaseResourceTable::class,
        );
    }

    public static function table(Table $table): Table
    {
        $class = static::getTableClass();
        $configured = $class::configure($table);
        Assert::isInstanceOf($configured, Table::class);

        return $configured;
    }

    public static function getFormColumns(): int
    {
        return 1;
    }

    /**
     * Schema dell'infolist: tutte le risorse devono delegare qui.
     *
     * @return array<string, \Filament\Schemas\Components\Component>
     */
    public function getInfolistSchema(): array
    {
        return [];
    }

    /**
     * @return class-string<XotBaseResourceInfolist>
     */
    public static function getInfolistClass(): string
    {
        // return AuthorForm::configure($schema); -- esempio della doc Filament, tenuto come riferimento.
        $resource = static::getResourceBaseName();

        return static::resolveResourcePartClass(
            folder: 'Schemas',
            byModel: class_basename(static::getModel()).'Infolist',
            byResource: $resource.'Infolist',
            baseClass: XotBaseResourceInfolist::class,
        );
    }

    /**
     * Unico punto di risoluzione di Form, Table e Infolist di una Resource. Tre tentativi:
     *
     * 1. nome dal modello: `{Resource}\Tables\{ModelPlurale}Table` (regola storica);
     * 2. nome dalla Resource: `SchedaPoResource` => `SchedaPoForm`, `SchedaPosTable`. Serve quando
     *    piu' Resource condividono un modello (le varianti Progressioni di `Scheda`): il nome dal
     *    modello sarebbe uguale per tutte;
     * 3. la Resource registrata per il modello (`Filament::getModelResource()`), cioe' la prima
     *    in ordine di discovery.
     *
     * Prima mancava il passo 2: le varianti finivano al passo 3, che restituiva `SchedaDipResource`
     * anche per `SchedaPoResource`, e la pagina si fermava su un Assert.
     *
     * @see Modules/Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#resource-part-class-by-resource-name-story-2d60d4c9ca
     *
     * @template TPart of object
     *
     * @param  class-string<TPart>  $baseClass
     * @return class-string<TPart>
     */
    protected static function resolveResourcePartClass(string $folder, string $byModel, string $byResource, string $baseClass): string
    {
        foreach ([$byModel, $byResource] as $name) {
            $class = static::class.'\\'.$folder.'\\'.$name;
            if (class_exists($class)) {
                Assert::subclassOf($class, $baseClass);

                /** @var class-string<TPart> $class */
                return $class;
            }
        }

        $resource = app(GetResourceClassNameByModelClassAction::class)->execute(static::getModel());
        $class = $resource.'\\'.$folder.'\\'.$byModel;
        Assert::subclassOf($class, $baseClass);

        /** @var class-string<TPart> $class */
        return $class;
    }

    /**
     * `SchedaPoResource` => `SchedaPo`.
     */
    protected static function getResourceBaseName(): string
    {
        return Str::beforeLast(class_basename(static::class), 'Resource');
    }

    /**
     * Metodo finale: obbliga l'uso di getInfolistSchema().
     */
    final public static function infolist(Schema $schema): Schema
    {
        $class = static::getInfolistClass();
        $configured = $class::configure($schema);
        Assert::isInstanceOf($configured, Schema::class);

        return $configured;
    }

    /**
     * @return array<string, mixed>
     */
    public static function extendTableCallback(): array
    {
        return [];
    }

    /**
     * Get form extension callbacks.
     *
     * @return array<string, mixed>
     */
    public static function extendFormCallback(): array
    {
        return [];
    }

    /**
     * Numero di record come badge della voce di menu, solo se ce n'e' almeno uno: un badge "0" non segnala niente e
     * aggiunge rumore (dieci voci su tredici nel pannello Utenti).
     *
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    public static function getNavigationBadge(): ?string
    {
        try {
            // Pannello con tenancy (es. ristoratore): si contano solo i record del tenant corrente,
            // con la query della risorsa.
            // Senza tenancy: stessa query, quindi lo stesso perimetro della lista, tenuta per pochi minuti. Prima il
            // numero veniva contato una volta sola nella vita dell'installazione e non cambiava piu' (#1315).
            $tenant = Filament::getTenant();
            $badgeKey = 'navigation-badge:'
                .SafeStringCastAction::cast(Filament::getCurrentPanel()?->getId()).':'
                .SafeStringCastAction::cast($tenant?->getKey()).':'
                .SafeStringCastAction::cast(auth()->id()).':'
                .static::class;
            $count = Cache::remember(
                $badgeKey,
                self::NAVIGATION_BADGE_SECONDS,
                static fn (): int => static::getEloquentQuery()->count(),
            );

            // Alcuni store cache restituiscono il conteggio come stringa numerica:
            // Number::format() accetta solo int|float, quindi normalizza prima.
            if (! is_numeric($count)) {
                Cache::forget($badgeKey);
                $count = static::getEloquentQuery()->count();
                Cache::put($badgeKey, $count, self::NAVIGATION_BADGE_SECONDS);
            }

            return app(FormatNumberAction::class)->execute(is_string($count) ? $count : (int) $count);
        } catch (\Throwable $e) {
            if (Cache::add('navigation-badge-error:'.hash('sha256', static::class), true, 3600)) {
                report($e);
            }

            return '--';
        }
    }

    /** Il modello ha un filtro globale diverso dal cestino (SoftDeletes). */
    protected static function modelHasRowScope(): bool
    {
        $model = static::getModel();

        return array_diff(array_keys((new $model)->getGlobalScopes()), [SoftDeletingScope::class]) !== [];
    }

    /**
     * Grigio: il conteggio e' un'informazione, non un avviso. Il colore primario (rosso in molti marchi) sembrava
     * un errore; una resource che vuole segnalare qualcosa da fare lo sovrascrive (`warning`, `danger`).
     *
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'gray';
    }

    /**
     * Dettagli di un risultato della ricerca globale ({@see getGlobalSearchResultDetails()}) con le etichette del file
     * lingua della risorsa (`fields.<campo>.label`), le stesse delle colonne della tabella. I valori vuoti si saltano:
     * un dettaglio «Targa: » senza targa è solo rumore nel menu dei risultati. Gli enum mostrano la loro etichetta.
     *
     *     return static::globalSearchDetails(['fir_number' => $record->fir?->number, 'status' => $record->status]);
     *
     * @param  array<string, \BackedEnum|\Stringable|string|int|float|null>  $values  campo => valore
     * @return array<string, string> etichetta tradotta => valore
     */
    public static function globalSearchDetails(array $values): array
    {
        $details = [];
        foreach ($values as $field => $value) {
            $text = match (true) {
                $value instanceof HasLabel => $value->getLabel(),
                $value instanceof \BackedEnum => (string) $value->value,
                default => $value === null ? null : (string) $value,
            };
            $text = $text instanceof Htmlable ? $text->toHtml() : $text;
            if ($text !== null && $text !== '') {
                $details[static::trans('fields.'.$field.'.label')] = $text;
            }
        }

        return $details;
    }

    /**
     * @return array<string, PageRegistration>
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    public static function getPages(): array
    {
        $prefix = static::class.'\Pages\\';
        $name = Str::of(class_basename(static::class))->before('Resource')->toString();
        $plural = Str::of($name)->plural()->toString();
        $index = Str::of($prefix)->append('List'.$plural)->toString();
        $create = Str::of($prefix)->append('Create'.$name.'')->toString();
        $edit = Str::of($prefix)->append('Edit'.$name.'')->toString();
        $view = Str::of($prefix)->append('View'.$name.'')->toString();

        /** @var class-string<Page> $index */
        $index = $index;
        /** @var class-string<Page> $create */
        $create = $create;
        /** @var class-string<Page> $edit */
        $edit = $edit;
        /** @var class-string<Page> $view */
        $view = $view;

        $pages = [];
        $pages['index'] = $index::route('/');
        // Solo le pagine la cui classe esiste: una risorsa in sola lettura (registri) toglie Create/Edit e non ha ne'
        // rotta ne' pulsante (vedi Modules/Xot/docs/back-office-internal-pages.md).
        if (class_exists($create)) {
            $pages['create'] = $create::route('/create');
        }
        if (class_exists($edit)) {
            $pages['edit'] = $edit::route('/{record}/edit');
        }

        if (class_exists($view)) {
            $pages['view'] = $view::route('/{record}');
        }

        return $pages;
    }

    /**
     * @return array<class-string<RelationManager>|RelationGroup|RelationManagerConfiguration>
     */
    public static function getRelations(): array
    {
        $reflector = new \ReflectionClass(static::class);
        $filename = $reflector->getFileName();
        Assert::string($filename, __FILE__.':'.__LINE__.' - '.class_basename(self::class));

        $path = Str::of($filename)
            ->before('.php')
            ->append(\DIRECTORY_SEPARATOR)
            ->append('RelationManagers')
            ->toString();

        $filesResult = glob($path.\DIRECTORY_SEPARATOR.'*RelationManager.php');

        // PHPStan: glob() with valid pattern returns array
        if ($filesResult === []) {
            return [];
        }

        /** @var array<class-string<RelationManager>> $res */
        $res = [];
        foreach ($filesResult as $file) {
            if (! \is_string($file)) {
                continue;
            }
            $className = Str::of($file)
                ->after('RelationManagers'.\DIRECTORY_SEPARATOR)
                ->before('.php')
                ->prepend(static::class.'\RelationManagers\\')
                ->toString();

            if (class_exists($className)) {
                Assert::subclassOf($className, RelationManager::class);
                $res[] = $className;
            }
        }

        return $res;
    }

    public static function getWizardSubmitAction(): Htmlable
    {
        /** @var view-string $submit_view */
        $submit_view = 'pub_theme::filament.wizard.submit-button';
        if (! View::exists($submit_view)) {
            throw new \Exception("View {$submit_view} does not exist");
        }
        $render = View::make($submit_view)->render();

        return new HtmlString($render);
    }

    /**
     * Get attachments schema for forms.
     *
     * @return array<int, Component>
     */
    public static function getAttachmentsSchema(bool $multiple = true): array
    {
        $model = static::getModel();
        if (! method_exists($model, 'getAttachments')) {
            return [];
        }
        $attachments = $model::getAttachments();
        if (! \is_array($attachments)) {
            return [];
        }

        /** @var array<int, string> $safeAttachments */
        $safeAttachments = array_values(array_filter($attachments, 'is_string'));

        $disk = 'attachments';

        /** @var array<int, Component> $schema */
        $schema = app(GetAttachmentsSchemaAction::class)->execute($safeAttachments, $disk);

        return $schema;
    }

    protected static function getKeyTrans(string $key): string
    {
        /** @var string */
        $transKey = app(GetTransKeyAction::class)->execute(static::class);

        $key = $transKey.'.'.$key;
        $key = Str::of($key)->replace('.cluster.pages.', '.')->toString();
        if (Str::startsWith($key, 'edit_')) {
            $key = Str::after($key, 'edit_');
        }
        if (Str::endsWith($key, '_widget')) {
            $key = Str::beforeLast($key, '_widget');
        }

        return $key;
    }

    protected static function getStepByName(string $name): Step
    {
        $methodName = Str::of($name)
            ->snake()
            ->studly()
            ->prepend('get')
            ->append('Schema')
            ->toString();

        if (method_exists(static::class, $methodName)) {
            $schemaResult = static::$methodName();
            /** @var array<Htmlable|string> $schemaComponents */
            $schemaComponents = \is_array($schemaResult) ? array_values($schemaResult) : [];

            return Step::make($name)->schema($schemaComponents);
        }

        return Step::make($name)->schema([]);
    }
}
