<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Repositories\OrderRepository;
use Throwable;

final class OrderController
{
    public function index(): void
    {
        require_admin();
        $status = (string) q('estado', '');
        $allowed = array_keys(order_statuses());
        if ($status !== '' && !in_array($status, $allowed, true)) {
            $status = '';
        }

        $orders = (new OrderRepository())->all($status !== '' ? $status : null);

        view('admin/orders', [
            'title' => 'Pedidos — por500euros',
            'orders' => $orders,
            'status' => $status,
        ]);
    }

    public function show(string $id): void
    {
        require_admin();
        $repo = new OrderRepository();
        $order = $repo->findById((int) $id);

        if ($order === null) {
            http_response_code(404);
            view('pages/404', ['title' => 'Pedido no encontrado']);
            return;
        }

        view('admin/order', [
            'title' => 'Pedido ' . $order['number'] . ' — por500euros',
            'order' => $order,
            'items' => $repo->items((int) $order['id']),
            'bank_iban' => config('bank_iban'),
            'bank_holder' => config('bank_holder'),
        ]);
    }

    public function updateStatus(string $id): void
    {
        require_admin();
        $repo = new OrderRepository();
        $order = $repo->findById((int) $id);
        $status = (string) input('status');
        $allowed = array_keys(order_statuses());

        if ($order === null) {
            flash('error', 'El pedido no existe.');
            redirect('/admin/pedidos');
        }
        if (!in_array($status, $allowed, true)) {
            flash('error', 'Estado no válido.');
            redirect('/admin/pedidos/' . $id);
        }
        if ($order['status'] === 'cancelado' && $status !== 'cancelado') {
            flash('error', 'Un pedido cancelado no se puede reactivar. Crea uno nuevo si es necesario.');
            redirect('/admin/pedidos/' . $id);
        }

        try {
            if ($status === 'cancelado' && $order['status'] !== 'cancelado') {
                $pdo = db();
                $pdo->beginTransaction();
                $items = $repo->items((int) $order['id']);
                $restock = $pdo->prepare(
                    'UPDATE products SET stock = stock + ?, updated_at = ? WHERE id = ?'
                );
                foreach ($items as $item) {
                    if ($item['product_id'] !== null) {
                        $restock->execute([$item['quantity'], date('Y-m-d H:i:s'), $item['product_id']]);
                    }
                }
                $repo->updateStatus((int) $order['id'], $status);
                $pdo->commit();
            } else {
                $repo->updateStatus((int) $order['id'], $status);
            }
        } catch (Throwable $e) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            error_log('Order status error: ' . $e->getMessage());
            flash('error', 'No se pudo actualizar el pedido.');
            redirect('/admin/pedidos/' . $id);
        }

        flash('success', 'Estado actualizado a «' . order_status_label($status) . '».');
        redirect('/admin/pedidos/' . $id);
    }
}
