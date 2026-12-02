<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;
use RuntimeException;
use Throwable;

final class OrderRepository
{
    /**
     * Crea el pedido, descuenta stock y guarda las líneas dentro de una transacción.
     *
     * @param array<string, mixed> $order
     * @param array<int, array<string, mixed>> $items
     * @return array{id:int, number:string, token:string}
     */
    public function create(array $order, array $items): array
    {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO orders
                    (number, access_token, customer_name, email, phone, address, address_extra, city,
                     province, postal_code, country, notes, subtotal_cents, shipping_cents, total_cents,
                     payment_method, status, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $order['number'],
                $order['token'],
                $order['customer_name'],
                $order['email'],
                $order['phone'],
                $order['address'],
                $order['address_extra'],
                $order['city'],
                $order['province'],
                $order['postal_code'],
                $order['country'],
                $order['notes'],
                $order['subtotal_cents'],
                $order['shipping_cents'],
                $order['total_cents'],
                $order['payment_method'],
                'pendiente',
                $order['created_at'],
                $order['created_at'],
            ]);

            $orderId = (int) $pdo->lastInsertId();

            $decrement = $pdo->prepare(
                'UPDATE products SET stock = stock - ?, updated_at = ?
                 WHERE id = ? AND stock >= ?'
            );
            $insertItem = $pdo->prepare(
                'INSERT INTO order_items
                    (order_id, product_id, product_name, product_slug, image, unit_price_cents, quantity)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );

            foreach ($items as $item) {
                if ($item['product_id'] !== null) {
                    $decrement->execute([
                        $item['quantity'],
                        $order['created_at'],
                        $item['product_id'],
                        $item['quantity'],
                    ]);
                    if ($decrement->rowCount() === 0) {
                        throw new RuntimeException('Sin stock suficiente para «' . $item['product_name'] . '».');
                    }
                }

                $insertItem->execute([
                    $orderId,
                    $item['product_id'],
                    $item['product_name'],
                    $item['product_slug'],
                    $item['image'],
                    $item['unit_price_cents'],
                    $item['quantity'],
                ]);
            }

            $pdo->commit();

            return ['id' => $orderId, 'number' => $order['number'], 'token' => $order['token']];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function findByNumber(string $number, ?string $token = null): ?array
    {
        $stmt = db()->prepare('SELECT * FROM orders WHERE number = ? LIMIT 1');
        $stmt->execute([$number]);
        $order = $stmt->fetch();

        if (!$order) {
            return null;
        }

        if ($token !== null && !hash_equals((string) $order['access_token'], $token)) {
            return null;
        }

        $order['subtotal_cents'] = (int) $order['subtotal_cents'];
        $order['shipping_cents'] = (int) $order['shipping_cents'];
        $order['total_cents'] = (int) $order['total_cents'];

        return $order;
    }

    public function findById(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM orders WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $order = $stmt->fetch();

        if (!$order) {
            return null;
        }

        $order['subtotal_cents'] = (int) $order['subtotal_cents'];
        $order['shipping_cents'] = (int) $order['shipping_cents'];
        $order['total_cents'] = (int) $order['total_cents'];

        return $order;
    }

    public function items(int $orderId): array
    {
        $stmt = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC');
        $stmt->execute([$orderId]);
        $items = $stmt->fetchAll();

        return array_map(static function (array $item): array {
            $item['unit_price_cents'] = (int) $item['unit_price_cents'];
            $item['quantity'] = (int) $item['quantity'];
            $item['product_id'] = $item['product_id'] !== null ? (int) $item['product_id'] : null;
            $item['line_total_cents'] = $item['unit_price_cents'] * $item['quantity'];

            return $item;
        }, $items);
    }

    public function all(?string $status = null): array
    {
        $sql = 'SELECT o.*, (SELECT COALESCE(SUM(quantity), 0) FROM order_items WHERE order_id = o.id) AS units
                FROM orders o';
        $params = [];
        if ($status !== null && $status !== '') {
            $sql .= ' WHERE o.status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY o.created_at DESC, o.id DESC LIMIT 200';

        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        return array_map(static function (array $order): array {
            $order['total_cents'] = (int) $order['total_cents'];
            $order['units'] = (int) $order['units'];

            return $order;
        }, $stmt->fetchAll());
    }

    public function recent(int $limit = 5): array
    {
        $stmt = db()->query(
            'SELECT o.*, (SELECT COALESCE(SUM(quantity), 0) FROM order_items WHERE order_id = o.id) AS units
             FROM orders o ORDER BY o.created_at DESC, o.id DESC LIMIT ' . max(1, $limit)
        );

        return array_map(static function (array $order): array {
            $order['total_cents'] = (int) $order['total_cents'];
            $order['units'] = (int) $order['units'];

            return $order;
        }, $stmt->fetchAll());
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = db()->prepare('UPDATE orders SET status = ?, updated_at = ? WHERE id = ?');
        $stmt->execute([$status, date('Y-m-d H:i:s'), $id]);
    }

    public function stats(): array
    {
        $paidStatuses = "('pagado','preparando','enviado','entregado')";
        $revenue = (int) db()->query(
            "SELECT COALESCE(SUM(total_cents), 0) FROM orders WHERE status IN {$paidStatuses}"
        )->fetchColumn();
        $orders = (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
        $pending = (int) db()->query("SELECT COUNT(*) FROM orders WHERE status = 'pendiente'")->fetchColumn();
        $month = (int) db()->query(
            "SELECT COUNT(*) FROM orders WHERE created_at >= '" . date('Y-m-01') . " 00:00:00'"
        )->fetchColumn();

        return [
            'revenue_cents' => $revenue,
            'orders' => $orders,
            'pending' => $pending,
            'month_orders' => $month,
            'average_cents' => $orders > 0 ? (int) round($revenue / $orders) : 0,
        ];
    }
}
