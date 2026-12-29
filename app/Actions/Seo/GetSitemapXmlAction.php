<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Seo;

use Illuminate\Http\Response;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\Xot\Datas\XotData;
use Spatie\QueueableAction\QueueableAction;

/**
 * sitemap.xml dinamica con il dominio reale della richiesta (mai un dominio inventato).
 *
 * Dove il tema pubblico e' attivo (`register_pub_theme`) contiene le pagine pubbliche in ogni lingua. Altrove
 * l'unico URL pubblico e' la vetrina localizzata (D1, Marco 2026-12-25): la root vi rimanda e in sitemap
 * stanno solo indirizzi finali. Mai pagine riservate, segnaposto legali o scaffold.
 */
final class GetSitemapXmlAction
{
    use QueueableAction;

    /** Pagine pubbliche, senza prefisso lingua. */
    private const array PUBLIC_PATHS = ['', '/cookie-policy'];

    public function execute(): Response
    {
        $urls = '';
        foreach ($this->urls() as $url) {
            $urls .= '  <url><loc>'.htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc></url>'."\n";
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n"
            .$urls
            .'</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /** @return list<string> */
    private function urls(): array
    {
        if (! XotData::make()->register_pub_theme) {
            $locale = config('app.locale', 'it');

            return [url('/'.(is_string($locale) && $locale !== '' ? $locale : 'it'))];
        }

        $urls = [];
        foreach (array_filter(LaravelLocalization::getSupportedLanguagesKeys(), is_string(...)) as $locale) {
            foreach (self::PUBLIC_PATHS as $path) {
                $urls[] = url('/'.$locale.$path);
            }
        }

        return $urls;
    }
}
