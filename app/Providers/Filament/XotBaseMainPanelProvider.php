<?php

declare(strict_types=1);

namespace Modules\Xot\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Modules\User\Filament\Pages\Auth\ConfirmIdentity;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Filament\Pages\Auth\PasswordExpired;
use Modules\User\Filament\Pages\MyProfilePage;
use Modules\User\Http\Middleware\PasswordExpiryMiddleware;
use Modules\Xot\Actions\Filament\GetModulesNavigationItems;
use Modules\Xot\Actions\Filament\GetSidebarStateScriptAction;
use Modules\Xot\Actions\Panel\ApplyMetatagToPanelAction;
use Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction;
use Modules\Xot\Actions\Security\GetCspNonceAction;
use Modules\Xot\Adapters\Filament\PanelModuleAdapter;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\AvatarProviders\InitialsAvatarProvider;
use Modules\Xot\Filament\Pages\Auth\PanelLogin;
use Modules\Xot\Filament\Pages\MainDashboard;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;
use Modules\Xot\Http\Middleware\SecurityHeadersMiddleware;
use Modules\Xot\Http\Middleware\SetPanelLocaleFromUserMiddleware;
use Modules\Xot\Http\Middleware\SetPermissionsTeamIdMiddleware;

class XotBaseMainPanelProvider extends PanelProvider
{
    protected bool $topNavigation = false;

    public function register(): void
    {
        // La discovery Coolsam registra anche questa base: astratta
        // causava 500 (Cannot instantiate abstract class), concreta
        // senza guard registrerebbe un panel duplicato.
        if (static::class === self::class) {
            return;
        }

        parent::register();
    }

    public function panel(Panel $panel): Panel
    {
        $panel->id('admin')
            ->path('admin')
            // Anche il panel root deve segnare la sessione dopo la challenge MFA.
            // Il panel CMS ha id/percorso propri e non sostituisce il login di /admin.
            ->login(PanelLogin::class);

        $panel = $panel
            ->passwordReset()
            // avatar predefinito generato in locale: il provider di Filament carica ui-avatars.com a ogni pagina (DCP-139)
            ->defaultAvatarProvider(InitialsAvatarProvider::class)
            ->sidebarFullyCollapsibleOnDesktop()
            ->collapsibleNavigationGroups()
            ->darkMode()
            ->spa()
            ->unsavedChangesAlerts()
            // Ricerca globale spenta in modo esplicito, come nei pannelli modulo:
            // nessuna resource dichiara attributi ricercabili tenant-scoped (#361),
            // accenderla ora cercherebbe sui soli titoli di default.
            ->globalSearch(false)
            // Stessa campanella dei pannelli modulo: una notifica database
            // (es. export pronto) si vede anche restando su /admin.
            ->databaseNotifications()
            ->databaseNotificationsPollingInterval('60s')
            ->registration(null)
            // Profilo unico canonico, come i pannelli modulo (XotBasePanelProvider):
            // /admin/profile (filament.admin.auth.profile). Con profile(null) il
            // middleware MFA privilegiati non aveva URL profilo (getProfileUrl null)
            // e rimandava al login; MyProfilePage resta solo redirect dai vecchi link.
            ->profile(EditProfile::class, isSimple: false);

        // Stessa modalita' MFA del dominio dei pannelli modulo: qui c'e' il profilo, da cui la si attiva se facoltativa.
        // @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
        // @see Modules/Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#0211-mfa-facoltativa-personale2022-story-b4589d2d6e
        $panel = app(ApplyMultiFactorAuthenticationToPanelAction::class)
            ->execute($panel, XotData::make()->multi_factor_authentication);

        $panel = app(ApplyMetatagToPanelAction::class)->execute(panel: $panel);

        // Discovery sicura: verifica che le directory esistano
        $resourcesPath = app_path('Filament/Resources');
        $pagesPath = app_path('Filament/Pages');
        $widgetsPath = app_path('Filament/Widgets');

        if (is_dir($resourcesPath)) {
            $panel = $panel->discoverResources(
                in: $resourcesPath,
                for: 'App\\Filament\\Resources',
            );
        }

        if (is_dir($pagesPath)) {
            $panel = $panel->discoverPages(
                in: $pagesPath,
                for: 'App\\Filament\\Pages',
            );
        }

        $panel = $panel->pages([
            MainDashboard::class,
            // Solo compatibilita': /admin/my-profile-page reindirizza a /admin/profile.
            MyProfilePage::class,
            PasswordExpired::class,
            ConfirmIdentity::class,
        ]);

        if (is_dir($widgetsPath)) {
            $panel = $panel->discoverWidgets(
                in: $widgetsPath,
                for: 'App\\Filament\\Widgets',
            );
        }
        $panel = $panel
            ->widgets([
                // Widgets\AccountWidget::class,
            ])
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
                // Questo provider non estende XotBasePanelProvider: il panel id `admin`
                // va elencato qui, nello stesso punto dei pannelli modulo.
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
                PasswordExpiryMiddleware::class,
            ], isPersistent: true)
            // Fix "This page has expired" (Livewire) sulla pagina di login del
            // panel admin principale: vedi spiegazione e riproduzione in
            // Modules/Xot/docs/stories/login-page-expired-investigation-2026-09-11.story.md
            // (stessa causa/fix di XotBasePanelProvider — questa classe non lo
            // estende, e' un provider separato per il panel 'admin' root).
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                static function (): string {
                    // Nonce obbligatorio (ADR 0001): senza, la CSP applicata blocca lo script.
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
                // La stessa classe passata a ->login(): Filament non guarda le classi padre.
                scopes: PanelLogin::class,
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => app(GetSidebarStateScriptAction::class)->execute(),
            );
        // Hook, non chiamata diretta all'action: le basi figlie filtrano i moduli tecnici sovrascrivendolo.
        $navs = $this->getModulesNavigationItems();
        /*  4 debug
        $navs=[
            NavigationItem::make('Analytics')
                ->url('https://filament.pirsch.io', shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedPresentationChartLine)
                ->group('Reports')
                ->sort(3),
            NavigationItem::make('dashboard')
                ->label(fn (): string => __('filament-panels::pages/dashboard.title'))
                ->url(fn (): string => Dashboard::getUrl())
                ->isActiveWhen(fn () => original_request()->routeIs('filament.admin.pages.dashboard')),
            // ...
        ];
         */
        // Gruppi del menu moduli in ordine governato (#1315 lotto A):
        // operativita', contenuti e dati, sistema. Prima un solo gruppo
        // inglese "Modules" con ordine casuale.
        $panel->navigationGroups(array_map(
            static fn (string $group): NavigationGroup => NavigationGroup::make()
                ->label(PanelModuleAdapter::groupLabel($group)),
            PanelModuleAdapter::NAVIGATION_GROUPS,
        ));
        $panel->navigationItems($navs);

        // Nessuna voce profilo manuale nel menu utente: con ->profile(EditProfile)
        // la aggiunge Filament (come nei pannelli modulo); una Action 'profile'
        // qui la duplicherebbe/sostituirebbe con l'URL della vecchia pagina.

        return $panel;
    }

    /**
     * Voci di menu verso i pannelli dei moduli: punto di estensione per le basi, che lo sovrascrivono per filtrare o
     * raggruppare. Default: tutte quelle accessibili all'utente secondo GetModulesNavigationItems.
     *
     * @return array<int, NavigationItem>
     */
    protected function getModulesNavigationItems(): array
    {
        return app(GetModulesNavigationItems::class)->execute();
    }
}
