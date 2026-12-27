<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Panel;

use Filament\Panel;
use Illuminate\Support\Facades\Log;
use Modules\Xot\Datas\MetatagData;
use Spatie\QueueableAction\QueueableAction;

/**
 * Applica a un pannello Filament colori, logo (chiaro e scuro, `panel_logo*` se impostati, altrimenti quelli del sito),
 * nome e favicon (URL assoluto) letti da `MetatagData`; in caso di errore logga e restituisce il pannello.
 *
 * @see Modules/Xot/docs/panels-per-tenant.md
 */
class ApplyMetatagToPanelAction
{
    use QueueableAction;

    public function execute(Panel &$panel): Panel
    {
        try {
            $metatag = MetatagData::make();

            return $panel
                ->colors($metatag->getFilamentColors())
                ->brandLogo($metatag->getPanelBrandLogo())
                ->brandName($metatag->getBrandName())
                ->darkModeBrandLogo($metatag->getPanelDarkModeBrandLogo())
                ->brandLogoHeight($metatag->getPanelBrandLogoHeight())
                ->favicon($metatag->getFavicon());
        } catch (\Exception $e) {
            // Log l'errore ma non bloccare l'applicazione
            Log::error('Error applying metatag to panel: '.$e->getMessage());

            return $panel;
        }
    }
}
