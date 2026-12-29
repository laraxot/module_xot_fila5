<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

class Test extends XotBasePage
{
    /**
     * Pagina di prova/sviluppo: solo in ambiente locale. In produzione non compare nel menu e l'indirizzo
     * risponde 403 (audit di rilascio 17/11/2026: la pagina andava in errore 500 o, per EnvPage, permetteva
     * di toccare il file .env dal pannello).
     */
    public static function canAccess(): bool
    {
        return app()->isLocal() && parent::canAccess();
    }

    /** Pagina vuota: resta raggiungibile all'indirizzo, ma non occupa il menu. */
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'xot::filament.pages.simple';
}
