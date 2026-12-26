<?php

namespace App\Http\Controllers;

// Ce que les moteurs de recherche ont le droit de visiter
class ReferencementController extends Controller
{
    private const PAGES = ['accueil', 'confidentialite', 'conditions'];

    public function robots()
    {
        // Seules les pages publiques sont ouvertes. La boutique installée sur un PC n'a rien à montrer à Google.
        $lignes = config('boutique.pc')
            ? ['User-agent: *', 'Disallow: /']
            : ['User-agent: *', 'Allow: /$', 'Allow: /confidentialite', 'Allow: /conditions', 'Allow: /css/', 'Allow: /js/', 'Allow: /img/',
                'Allow: /sitemap.xml', 'Disallow: /', '', 'Sitemap: ' . route('sitemap')];

        return response(implode("\n", $lignes) . "\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap()
    {
        $adresses = implode('', array_map(fn ($page) => '  <url><loc>' . e(route($page)) . "</loc></url>\n", self::PAGES));

        return response('<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n{$adresses}</urlset>\n")
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
