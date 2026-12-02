<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Cart;
use App\Repositories\CatalogRepository;

final class ProductController
{
    public function show(string $slug): void
    {
        $catalog = new CatalogRepository();
        $product = $catalog->findBySlug($slug);

        if ($product === null) {
            http_response_code(404);
            view('pages/404', ['title' => 'Producto no encontrado']);
            return;
        }

        $related = $product['category_id'] !== null
            ? $catalog->related((int) $product['category_id'], $product['id'], 3)
            : [];

        view('pages/product', [
            'title' => $product['name'] . ' — por500euros',
            'meta_description' => excerpt((string) $product['description'], 155),
            'body_class' => 'product-page',
            'product' => $product,
            'related' => $related,
            'cart_count' => Cart::count(),
            'canonical' => url('/producto/' . $product['slug']),
            'og_image' => $product['image'],
        ]);
    }
}
