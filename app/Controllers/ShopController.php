<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CatalogRepository;

final class ShopController
{
    public function index(): void
    {
        $catalog = new CatalogRepository();
        $categories = $catalog->categoriesWithCount();

        $categorySlug = (string) q('categoria', '');
        $search = mb_substr((string) q('q', ''), 0, 80);
        $sort = (string) q('orden', 'destacados');
        $allowedSorts = ['destacados', 'precio-asc', 'precio-desc', 'nuevos', 'nombre'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'destacados';
        }

        $activeCategory = null;
        if ($categorySlug !== '') {
            $activeCategory = $catalog->categoryBySlug($categorySlug);
            if ($activeCategory === null) {
                http_response_code(404);
                view('pages/404', ['title' => 'Categoría no encontrada']);
                return;
            }
        }

        $products = $catalog->all(
            $activeCategory ? (int) $activeCategory['id'] : null,
            $search,
            $sort
        );

        $title = $activeCategory ? $activeCategory['name'] . ' — por500euros' : 'La colección — por500euros';
        if ($search !== '') {
            $title = 'Buscar «' . $search . '» — por500euros';
        }

        view('pages/shop', [
            'title' => $title,
            'meta_description' => 'La colección completa de por500euros: objetos seleccionados para durar, todos a 500 €.',
            'body_class' => 'shop-page',
            'products' => $products,
            'categories' => $categories,
            'active_category' => $activeCategory,
            'category_slug' => $categorySlug,
            'search' => $search,
            'sort' => $sort,
            'canonical' => url('/tienda'),
        ]);
    }
}
