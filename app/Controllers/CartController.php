<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Cart;

final class CartController
{
    public function index(): void
    {
        $cart = Cart::toArray();

        view('pages/cart', [
            'title' => 'Tu carrito — por500euros',
            'meta_description' => 'Revisa tu selección antes de finalizar la compra.',
            'body_class' => 'cart-page',
            'cart' => $cart,
            'noindex' => true,
        ]);
    }

    public function add(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        $result = Cart::add($productId, $quantity);

        if (wants_json()) {
            json_response([
                'ok' => $result['ok'],
                'message' => $result['message'],
                'cart' => Cart::toArray(),
            ], $result['ok'] ? 200 : 422);
        }

        flash($result['ok'] ? 'success' : 'error', $result['message']);

        $redirect = (string) ($_POST['redirect'] ?? '/carrito');
        if ($redirect === '' || $redirect[0] !== '/' || str_starts_with($redirect, '//')) {
            $redirect = '/carrito';
        }
        redirect($redirect);
    }

    public function update(): void
    {
        $quantities = $_POST['quantity'] ?? [];
        if (is_array($quantities)) {
            Cart::update($quantities);
            if (wants_json()) {
                json_response(['ok' => true, 'message' => 'Carrito actualizado.', 'cart' => Cart::toArray()]);
            }
            flash('success', 'Carrito actualizado.');
        }

        redirect('/carrito');
    }

    public function remove(): void
    {
        Cart::remove((int) ($_POST['product_id'] ?? 0));

        if (wants_json()) {
            json_response(['ok' => true, 'message' => 'Producto eliminado.', 'cart' => Cart::toArray()]);
        }

        flash('success', 'Producto eliminado del carrito.');

        redirect('/carrito');
    }

    public function api(): void
    {
        json_response(['ok' => true, 'cart' => Cart::toArray()]);
    }
}
