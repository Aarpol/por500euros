<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\OrderRepository;

final class OrderController
{
    public function show(string $number): void
    {
        $token = (string) q('token', '');
        $repo = new OrderRepository();
        $order = $token !== '' ? $repo->findByNumber($number, $token) : null;

        if ($order === null) {
            http_response_code(404);
            view('pages/404', [
                'title' => 'Pedido no encontrado',
                'message' => 'No encontramos este pedido. Si crees que es un error, escríbenos y lo revisamos.',
            ]);
            return;
        }

        view('pages/order', [
            'title' => 'Pedido ' . $order['number'] . ' — por500euros',
            'meta_description' => 'Confirmación de tu pedido en por500euros.',
            'body_class' => 'order-page',
            'order' => $order,
            'items' => $repo->items((int) $order['id']),
            'bank_iban' => config('bank_iban'),
            'bank_holder' => config('bank_holder'),
            'noindex' => true,
        ]);
    }
}
