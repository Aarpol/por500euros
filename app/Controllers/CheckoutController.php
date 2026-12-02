<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Cart;
use App\Repositories\OrderRepository;
use RuntimeException;
use Throwable;

final class CheckoutController
{
    public function index(): void
    {
        $cart = Cart::toArray();

        if ($cart['count'] === 0) {
            flash('info', 'Tu carrito está vacío. Elige una pieza para continuar.');
            redirect('/tienda');
        }

        view('pages/checkout', [
            'title' => 'Finalizar compra — por500euros',
            'meta_description' => 'Finaliza tu pedido de forma segura.',
            'body_class' => 'checkout-page',
            'cart' => $cart,
            'bank_iban' => config('bank_iban'),
            'bank_holder' => config('bank_holder'),
            'noindex' => true,
        ]);
    }

    public function store(): void
    {
        $data = [
            'customer_name' => input('customer_name'),
            'email' => mb_strtolower((string) input('email')),
            'phone' => input('phone'),
            'address' => input('address'),
            'address_extra' => input('address_extra'),
            'city' => input('city'),
            'province' => input('province'),
            'postal_code' => input('postal_code'),
            'country' => 'España',
            'notes' => input('notes'),
            'payment_method' => input('payment_method', 'transferencia'),
            'terms' => (string) input('terms'),
        ];

        if ((string) input('website') !== '') {
            redirect('/checkout');
        }

        $errors = $this->validate($data);

        if ((string) input('terms') !== '1') {
            $errors['terms'] = 'Debes aceptar las condiciones de venta.';
        }

        $cart = Cart::toArray();
        if ($cart['count'] === 0) {
            $errors['cart'] = 'Tu carrito está vacío.';
        }

        if ($errors !== []) {
            set_errors($errors, $data);
            flash('error', 'Revisa los campos marcados para continuar.');
            redirect('/checkout');
        }

        $number = $this->uniqueNumber();
        $token = bin2hex(random_bytes(16));

        $order = [
            'number' => $number,
            'token' => $token,
            'customer_name' => $data['customer_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'address_extra' => $data['address_extra'],
            'city' => $data['city'],
            'province' => $data['province'],
            'postal_code' => $data['postal_code'],
            'country' => $data['country'],
            'notes' => $data['notes'],
            'subtotal_cents' => $cart['subtotal_cents'],
            'shipping_cents' => $cart['shipping_cents'],
            'total_cents' => $cart['total_cents'],
            'payment_method' => $data['payment_method'],
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $items = array_map(static fn (array $item): array => [
            'product_id' => $item['product_id'],
            'product_name' => $item['name'],
            'product_slug' => $item['slug'],
            'image' => $item['image'],
            'unit_price_cents' => $item['price_cents'],
            'quantity' => $item['quantity'],
        ], $cart['items']);

        try {
            (new OrderRepository())->create($order, $items);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage() . ' Actualiza el carrito e inténtalo de nuevo.');
            redirect('/carrito');
        } catch (Throwable $e) {
            error_log('Checkout error: ' . $e->getMessage());
            flash('error', 'No hemos podido crear el pedido. Inténtalo de nuevo en unos minutos.');
            redirect('/checkout');
        }

        Cart::clear();
        flash('success', 'Pedido recibido. Gracias por elegir bien.');

        redirect('/pedido/' . urlencode($number) . '?token=' . $token);
    }

    private function validate(array $data): array
    {
        $errors = [];

        if (mb_strlen($data['customer_name']) < 2 || mb_strlen($data['customer_name']) > 120) {
            $errors['customer_name'] = 'Escribe tu nombre completo.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'El email no es válido.';
        }
        if (!preg_match('/^[+0-9\s().-]{6,25}$/', $data['phone'])) {
            $errors['phone'] = 'Escribe un teléfono de contacto válido.';
        }
        if (mb_strlen($data['address']) < 5 || mb_strlen($data['address']) > 255) {
            $errors['address'] = 'Escribe tu dirección completa.';
        }
        if (mb_strlen($data['city']) < 2) {
            $errors['city'] = 'Indica tu ciudad.';
        }
        if (mb_strlen($data['province']) < 2) {
            $errors['province'] = 'Indica tu provincia.';
        }
        if (!preg_match('/^[0-9]{5}$/', $data['postal_code'])) {
            $errors['postal_code'] = 'El código postal debe tener 5 dígitos.';
        }
        if (!in_array($data['payment_method'], ['transferencia', 'contrareembolso'], true)) {
            $errors['payment_method'] = 'Elige un método de pago.';
        }

        return $errors;
    }

    private function uniqueNumber(): string
    {
        $repo = new OrderRepository();

        for ($i = 0; $i < 8; $i++) {
            $number = 'P5-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
            if ($repo->findByNumber($number) === null) {
                return $number;
            }
        }

        return 'P5-' . date('ymdHis') . '-' . strtoupper(bin2hex(random_bytes(2)));
    }
}
