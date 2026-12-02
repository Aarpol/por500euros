<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CatalogRepository;

final class SitemapController
{
    public function index(): void
    {
        $base = (string) config('url');
        $products = (new CatalogRepository())->all();

        $urls = [
            ['loc' => $base . '/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => $base . '/tienda', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => $base . '/concepto', 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => $base . '/contacto', 'priority' => '0.5', 'changefreq' => 'yearly'],
            ['loc' => $base . '/envios-devoluciones', 'priority' => '0.4', 'changefreq' => 'yearly'],
            ['loc' => $base . '/aviso-legal', 'priority' => '0.2', 'changefreq' => 'yearly'],
            ['loc' => $base . '/privacidad', 'priority' => '0.2', 'changefreq' => 'yearly'],
            ['loc' => $base . '/cookies', 'priority' => '0.2', 'changefreq' => 'yearly'],
            ['loc' => $base . '/condiciones', 'priority' => '0.2', 'changefreq' => 'yearly'],
        ];

        foreach ($products as $product) {
            $urls[] = [
                'loc' => $base . '/producto/' . $product['slug'],
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => substr((string) $product['updated_at'], 0, 10) ?: null,
            ];
        }

        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $entry) {
            echo "  <url>\n";
            echo '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1) . "</loc>\n";
            if (!empty($entry['lastmod'])) {
                echo '    <lastmod>' . e($entry['lastmod']) . "</lastmod>\n";
            }
            echo '    <changefreq>' . $entry['changefreq'] . "</changefreq>\n";
            echo '    <priority>' . $entry['priority'] . "</priority>\n";
            echo "  </url>\n";
        }
        echo '</urlset>';
    }
}
