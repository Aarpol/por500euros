<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CatalogRepository;

final class HomeController
{
    public function index(): void
    {
        $catalog = new CatalogRepository();
        $products = $catalog->featured(3);

        if (count($products) < 3) {
            $products = $catalog->all(null, '', 'destacados');
        }

        view('pages/home', [
            'title' => 'por500euros — Seis objetos. Un precio: 500 €',
            'meta_description' => 'Una selección de seis objetos excepcionales, todos a 500 €. Menos opciones, mejores cosas. Envío y devolución gratis en España.',
            'body_class' => 'home',
            'products' => array_slice($products, 0, 3),
            'categories' => $catalog->categoriesWithCount(),
            'total_products' => $catalog->countActive(),
            'canonical' => url('/'),
        ]);
    }
}
