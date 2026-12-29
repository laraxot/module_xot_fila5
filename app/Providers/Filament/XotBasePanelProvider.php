<?php

declare(strict_types=1);

namespace Modules\Xot\Providers\Filament;

use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Str;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Modules\User\Filament\Pages\Auth\ConfirmIdentity;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Filament\Pages\Auth\PasswordExpired;
use Modules\User\Http\Middleware\PasswordExpiryMiddleware;
use Modules\Xot\Actions\Filament\GetSidebarStateScriptAction;
use Modules\Xot\Actions\Panel\ApplyMetatagToPanelAction;
use Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction;
use Modules\Xot\Actions\Security\GetCspNonceAction;
use Modules\Xot\Datas\FilamentFeaturesData;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\AvatarProviders\InitialsAvatarProvider;
use Modules\Xot\Filament\GlobalSearch\PanelsGlobalSearchProvider;
use Modules\Xot\Filament\Pages\Auth\PanelLogin;
use Modules\Xot\Filament\Panels\XotPanel;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;
use Modules\Xot\Http\Middleware\SecurityHeadersMiddleware;
use Modules\Xot\Http\Middleware\SetPanelLocaleFromUserMiddleware;
use Modules\Xot\Http\Middleware\SetPermissionsTeamIdMiddleware;
use Webmozart\Assert\Assert;

use function Safe\preg_replace;

abstract class XotBasePanelProvider extends PanelProvider
{
    protected string $module;

    protected bool $topNavigation = false;

    protected bool $globalSearch = false;

    protected bool $navigation = true;

    /**
     * Id/path del panel. Di default derivano dal modulo ({modulo}::admin,
     * {modulo}/admin); i panel trasversali (operator, customer, supplier)
     * li sovrascrivono perché Filament vieta di ri-assegnare l'id dopo
     * la prima chiamata a ->id().
     */
    protected ?string $panelId = null;

    protected ?string $panelPath = null;

    /**
     * Scoperta automatica di resource, pagine, widget e cluster del modulo.
     *
     * I panel per utenti esterni (customer, supplier) la spengono: montano a mano
     * la manciata di schermate che quell'utente deve vedere, e non devono
     * ritrovarsi dentro le resource amministrative del modulo che li ospita solo
     * perche' stanno nella stessa cartella.
     */
    protected bool $discoverModuleComponents = true;

    /**
     * Sottocartella di `app/Filament` da cui scoprire i componenti.
     *
     * Null per il pannello admin del modulo (`app/Filament/Resources`, ...). Un pannello
     * trasversale ospitato dal modulo (es. 'Customer') scopre solo
     * `app/Filament/Customer/{Resources,Pages,Widgets,Clusters}`, cosi' non eredita le
     * resource amministrative e l'admin non eredita le sue.
     */
    protected ?string $componentsDirectory = null;

    /**
     * Tenancy Filament del pannello (https://filamentphp.com/docs/5.x/users/tenancy).
     *
     * Spenta per i pannelli di gestione; accesa per le aree in cui l'utente lavora
     * dentro un tenant (es. il cliente che vede solo i suoi dati). Il modello tenant
     * e' `XotData::getTenantClass()`, identificato nell'URL dallo slug.
     */
    protected bool $hasTenancy = false;

    /**
     * Potenza panel uniforme (audit back 2026-12-26): SPA, avviso modifiche
     * non salvate, gruppi collassabili e dark mode esplicita valgono per ogni
     * pannello modulo, come gia' per il pannello principale /admin.
     * Un pannello puo' spegnere la SPA se una sua pagina richiede reload pieni.
     */
    protected bool $spa = true;

    protected bool $unsavedChangesAlerts = true;

    /**
     * Campanella notifiche database: opt-in per pannello (es. Quaeris, dove
     * recapita l'export in coda). Mai accesa ovunque alla cieca: il polling
     * costa una richiesta al minuto per scheda aperta.
     */
    protected bool $databaseNotifications = false;

    /**
     * Il pannello non si registra se il tenant lo elenca in `xra.disabled_panels`: il modulo resta installato, ma niente
     * rotte, voce di menu, scheda nell'hub o link. L'id si calcola senza costruire il pannello (stessa regola di `panel()`).
     * Il pannello e' un `XotPanel`, che sa togliere i componenti di `xra.hidden_panel_components`.
     *
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    #[\Override]
    public function register(): void
    {
        if (! isset($this->module)) {
            return;
        }
        if (\in_array($this->getPanelId(), XotData::make()->disabled_panels, true)) {
            return;
        }

        Filament::registerPanel(fn (): Panel => $this->panel(XotPanel::make()));
    }

    /**
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    public function getPanelId(): string
    {
        return $this->panelId ?? Str::lower($this->module).'::admin';
    }

    /**
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    public function panel(Panel $panel): Panel
    {
        $moduleNamespace = $this->getModuleNamespace();
        $moduleLow = Str::lower($this->module);
        $xot = XotData::make();
        $mainModuleLow = Str::lower($xot->main_module);
        $default = $mainModuleLow === $moduleLow;

        $panel = $panel
            ->default($default)
            // limite tentativi per IP + email, non solo per IP (personale sullo stesso wifi)
            ->login(PanelLogin::class)
            // MFA: non qui ma con ApplyMultiFactorAuthenticationToPanelAction piu' sotto, che legge la
            // modalita' dal dominio (default Required = obbligatoria, REQ-02 module_quaeris_fila5#118).
            // ->registration()
            ->passwordReset()
            // ->emailVerification()
            // Pagina profilo: e' dove l'utente gestisce il secondo fattore (attivazione, codici
            // di recupero, cambio telefono). Senza, l'MFA obbligatoria non aveva una superficie
            // di gestione (module_quaeris_fila5#118, REQ-02). Una sola pagina per tutti i pannelli.
            // In un pannello con tenancy la rotta del profilo sta fuori dal tenant: con il layout completo il menu chiede
            // l'URL di un tenant che non c'e' e la pagina risponde 500. Li' serve il layout semplice (default di Filament).
            ->profile(EditProfile::class, isSimple: $this->hasTenancy)
            // avatar predefinito generato in locale: il provider di Filament carica ui-avatars.com a ogni pagina (DCP-139)
            ->defaultAvatarProvider(InitialsAvatarProvider::class)
            // Il nonce della CSP (#1295, ADR 0001) non si passa al pannello: Filament e Livewire lo leggono da Vite::cspNonce().
            ->sidebarFullyCollapsibleOnDesktop()
            ->collapsibleNavigationGroups()
            // Dark mode dichiarata, non ereditata per caso dal default Filament:
            // logo dark e palette PA la supportano (ApplyMetatagToPanelAction).
            ->darkMode()
            ->spa($this->spa)
            // Modifiche non salvate: avvisa prima di lasciare la pagina.
            ->unsavedChangesAlerts($this->unsavedChangesAlerts);

        // MFA scelta dal dominio (xra.php `multi_factor_authentication`): vedi Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
        $panel = app(ApplyMultiFactorAuthenticationToPanelAction::class)->execute($panel, $xot->multi_factor_authentication);
        $panel = app(ApplyMetatagToPanelAction::class)->execute(panel: $panel);
        // ---------------------
        $panel->maxContentWidth('full')
            ->topNavigation($this->topNavigation)
            ->globalSearch($this->globalSearch)
            ->readOnlyRelationManagersOnResourceViewPagesByDefault(false)
            ->navigation($this->navigation)
            ->id($this->getPanelId())
            ->path($this->panelPath ?? $moduleLow.'/admin')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                // Header di sicurezza (CSP, HSTS, X-Frame-Options): i pannelli non usano il
                // gruppo `web`, quindi SecurityMiddleware non li raggiungeva (REQ-33, #76).
                SecurityHeadersMiddleware::class,
                // Ditta corrente per ruoli Spatie: prima di Authenticate.
                SetPermissionsTeamIdMiddleware::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            // Lingua preferita dell'utente (users.lang): persistente, vale anche per le richieste Livewire.
            ->authMiddleware([
                SetPanelLocaleFromUserMiddleware::class,
                // Chi ha l'MFA attiva entra solo dopo il codice, da qualunque login arrivi (ADR Xot 0049).
                EnsureMultiFactorChallengePassedMiddleware::class,
            ], isPersistent: true)
            // Password scaduta o OTP da sostituire: si entra, e si viene portati al cambio
            // password invece di trovare la porta chiusa (module_quaeris_fila5#119, REQ-01).
            // Pagina e middleware vanno insieme: il middleware rimanda alla pagina solo se il
            // pannello la registra.
            ->pages([
                PasswordExpired::class,
                ConfirmIdentity::class,
            ])
            ->authMiddleware([
                PasswordExpiryMiddleware::class,
            ])
            // Fix "This page has expired" (Livewire) sulla pagina di login:
            // bfcache/indietro dopo rigenerazione sessione. Cache-Control non basta su Chrome:
            // forziamo reload. Vedi Modules/Xot/docs/stories/login-page-expired-investigation-2026-09-11.story.md
            // Nonce obbligatorio (ADR 0001): Filament non lo mette sugli hook.
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                static function (): string {
                    $nonce = e(app(GetCspNonceAction::class)->execute());

                    return <<<HTML
                    <script nonce="{$nonce}">
                        window.addEventListener('pageshow', function (event) {
                            if (event.persisted) {
                                window.location.reload();
                            }
                        });
                    </script>
                    HTML;
                },
                // Filament confronta lo scope con la classe esatta della pagina, non con le classi padre:
                // deve essere la stessa passata a ->login(), altrimenti lo script non esce mai.
                scopes: PanelLogin::class,
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                static function (): string {
                    $script = app(GetSidebarStateScriptAction::class)->execute();
                    $nonce = e(app(GetCspNonceAction::class)->execute());

                    // Se l'action gia' restituisce un tag script, inietta il nonce; altrimenti wrappa.
                    if (str_contains($script, '<script')) {
                        return preg_replace(
                            '/<script\b(?![^>]*\bnonce=)/i',
                            '<script nonce="'.$nonce.'"',
                            $script,
                            1,
                        );
                    }

                    return '<script nonce="'.$nonce.'">'.$script.'</script>';
                },
            );

        if ($this->hasTenancy) {
            $panel->tenant(XotData::make()->getTenantClass(), slugAttribute: 'slug');
        }

        $panel = $this->applyFeatures($panel, FilamentFeaturesData::make());

        if ($this->discoverModuleComponents) {
            $path = base_path('Modules/'.$this->module.'/app/Filament');
            $namespace = $moduleNamespace.'\\Filament';
            if ($this->componentsDirectory !== null) {
                $path .= '/'.$this->componentsDirectory;
                $namespace .= '\\'.$this->componentsDirectory;
            }

            $panel
                ->discoverResources($path.'/Resources', $namespace.'\\Resources')
                ->discoverPages($path.'/Pages', $namespace.'\\Pages')
                ->discoverWidgets($path.'/Widgets', $namespace.'\\Widgets')
                ->discoverClusters($path.'/Clusters', $namespace.'\\Clusters');
        }

        // Pagine di prova e integrazioni di altri progetti tolte per questo tenant (xra.hidden_panel_components).
        $hidden = $xot->hidden_panel_components[$this->getPanelId()] ?? [];
        if ($hidden !== [] && $panel instanceof XotPanel) {
            $panel->hiddenComponents($hidden);
        }

        return $panel;
    }

    /**
     * Funzioni di Filament scelte dal progetto (`xra.filament`, vedi FilamentFeaturesData): campanella delle notifiche,
     * avviso di modifiche non salvate, SPA, scorciatoia della ricerca globale. Il progetto puo' solo accendere: cio' che il
     * pannello accende da se' (`$spa`, `$unsavedChangesAlerts`, `$databaseNotifications`) resta acceso.
     * Un pannello cambia una scelta sovrascrivendo il metodo `has*()`/`get*()` corrispondente.
     */
    protected function applyFeatures(Panel $panel, FilamentFeaturesData $features): Panel
    {
        if ($this->hasDatabaseNotifications()) {
            $panel->databaseNotifications()
                ->databaseNotificationsPollingInterval($features->database_notifications_polling);
        }

        if ($features->unsaved_changes_alerts) {
            $panel->unsavedChangesAlerts();
        }
        if ($features->spa) {
            $panel->spa();
        }
        $panel->spaUrlExceptions(fn (): array => [...$features->spa_url_exceptions, ...$this->getSpaUrlExceptions()]);

        if ($this->globalSearch || $features->global_search) {
            $panel->globalSearch($features->global_search_panels === [] ? true : PanelsGlobalSearchProvider::class);
            if ($features->global_search_key_bindings !== []) {
                $panel->globalSearchKeyBindings($features->global_search_key_bindings)
                    ->globalSearchFieldKeyBindingSuffix();
            }
        }

        return $panel;
    }

    /**
     * Campanella delle notifiche nel database: accesa dal pannello (`$databaseNotifications`) o, per tutti, quando il
     * progetto mette `disable_database_notifications` a
     * `false` in `xra.php`. Prima la montava solo il pannello Notify, con un render hook globale; ora ogni pannello la
     * dichiara con l'API di Filament (tabella `notifications` della migrazione di Notify).
     */
    protected function hasDatabaseNotifications(): bool
    {
        return $this->databaseNotifications || ! XotData::make()->disable_database_notifications;
    }

    /**
     * Pagine del pannello da aprire sempre a pagina intera con la SPA accesa: quelle che caricano script propri in
     * `<head>` o aspettano `load`/`alpine:init` (es. una pagina con fotocamera). Accetta `*` come `Str::is()`.
     *
     * @return list<string>
     */
    protected function getSpaUrlExceptions(): array
    {
        return [];
    }

    protected function getModuleNamespace(): string
    {
        Assert::string($ns = config('modules.namespace'));

        return $ns.'\\'.$this->module;
    }
}
