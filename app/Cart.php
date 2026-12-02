<?php

declare(strict_types=1);

namespace App;

use App\Repositories\CatalogRepository;

final class Cart
{
    private const KEY = 'cart';

    public static function raw(): array
    {
        $cart = $_SESSION[self::KEY] ?? [];
        if (!is_array($cart)) {
            return [];
        }

        $clean = [];
        foreach ($cart as $id => $qty) {
            $id = (int) $id;
            $qty = (int) $qty;
            if ($id > 0 && $qty > 0) {
                $clean[$id] = $qty;
            }
        }

        return $clean;
    }

    public static function add(int $productId, int $quantity = 1): array
    {
        $product = (new CatalogRepository())->findById($productId, true);
        if (!$product) {
            return ['ok' => false, 'message' => 'Este producto ya no está disponible.'];
        }
        if ($product['stock'] < 1) {
            return ['ok' => false, 'message' => 'Sin stock disponible.'];
        }

        $quantity = max(1, min(10, $quantity));
        $cart = self::raw();
        $current = $cart[$productId] ?? 0;
        $next = min($product['stock'], $current + $quantity);

        if ($next === $current) {
            return ['ok' => false, 'message' => 'Ya tienes todas las unidades disponibles en el carrito.'];
        }

        $cart[$productId] = $next;
        $_SESSION[self::KEY] = $cart;

        return ['ok' => true, 'message' => '«' . $product['name'] . '» se ha añadido al carrito.'];
    }

    public static function update(array $quantities): void
    {
        $cart = self::raw();
        $catalog = new CatalogRepository();

        foreach ($quantities as $id => $qty) {
            $id = (int) $id;
            $qty = (int) $qty;
            if ($qty <= 0) {
                unset($cart[$id]);
                continue;
            }
            $product = $catalog->findById($id, true);
            if (!$product) {
                unset($cart[$id]);
                continue;
            }
            $cart[$id] = min($qty, max(1, $product['stock']));
        }

        $_SESSION[self::KEY] = $cart;
    }

    public static function remove(int $productId): void
    {
        $cart = self::raw();
        unset($cart[$productId]);
        $_SESSION[self::KEY] = $cart;
    }

    public static function clear(): void
    {
        unset($_SESSION[self::KEY]);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    public static function items(): array
    {
        $cart = self::raw();
        if ($cart === []) {
            return [];
        }

        $catalog = new CatalogRepository();
        $items = [];

        foreach ($cart as $id => $qty) {
            $product = $catalog->findById($id, true);
            if (!$product || $product['stock'] < 1) {
                continue;
            }

            $quantity = min($qty, $product['stock']);
            $items[] = [
                'product_id' => $product['id'],
                'name' => $product['name'],
                'slug' => $product['slug'],
                'image' => $product['image'],
                'price_cents' => $product['price_cents'],
                'quantity' => $quantity,
                'stock' => $product['stock'],
                'line_total_cents' => $product['price_cents'] * $quantity,
                'category_name' => $product['category_name'] ?? null,
            ];
        }

        return $items;
    }

    public static function subtotal(): int
    {
        return array_sum(array_column(self::items(), 'line_total_cents'));
    }

    public static function shipping(): int
    {
        return (bool) config('free_shipping', true) ? 0 : (self::subtotal() >= 10000 ? 0 : 495);
    }

    public static function total(): int
    {
        return self::subtotal() + self::shipping();
    }

    public static function toArray(): array
    {
        $items = self::items();
        $subtotal = array_sum(array_column($items, 'line_total_cents'));
        $shipping = (bool) config('free_shipping', true) ? 0 : ($subtotal >= 10000 ? 0 : 495);

        return [
            'count' => array_sum(array_column($items, 'quantity')),
            'subtotal_cents' => $subtotal,
            'subtotal' => money($subtotal),
            'shipping_cents' => $shipping,
            'shipping' => $shipping === 0 ? 'Gratis' : money($shipping),
            'total_cents' => $subtotal + $shipping,
            'total' => money($subtotal + $shipping),
            'free_shipping' => $shipping === 0,
            'items' => array_map(static function (array $item): array {
                $item['price'] = money($item['price_cents']);
                $item['line_total'] = money($item['line_total_cents']);
                $item['image'] = safe_image($item['image']);
                $item['url'] = '/producto/' . $item['slug'];

                return $item;
            }, $items),
        ];
    }
}
