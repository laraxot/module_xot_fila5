<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Seo;

use Illuminate\Http\Response;
use Spatie\QueueableAction\QueueableAction;

/**
 * robots.txt dinamico: le aree riservate non si indicizzano, allineato a
 * Modules\Cms\Actions\Head\GetRobotsPolicyAction::HIDDEN_SEGMENTS.
 */
final class GetRobotsTxtAction
{
    use QueueableAction;

    public function execute(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /api/',
        ];

        // Senza barra finale: `/*/dashboard/` non copre `/it/dashboard`. `auth` non c'e': login e recupero password
        // portano `noindex`, e il crawler lo legge solo se puo' aprire la pagina (#1297).
        foreach (['area-personale', 'coming-soon', 'dashboard', 'notifications', 'preview-content', 'profile'] as $segment) {
            $lines[] = 'Disallow: /*/'.$segment;
        }

        $lines[] = 'Allow: /';
        $lines[] = 'Sitemap: '.url('/sitemap.xml');

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
