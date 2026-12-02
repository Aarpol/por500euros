<header class="admin-page-head">
    <div>
        <p class="eyebrow">Ventas</p>
        <h1>Pedidos <span class="admin-count"><?= count($orders) ?></span></h1>
    </div>
</header>

<nav class="admin-tabs" aria-label="Filtrar pedidos por estado">
    <a class="<?= $status === '' ? 'is-active' : '' ?>" href="/admin/pedidos">Todos</a>
    <?php foreach (order_statuses() as $key => $label): ?>
        <a class="<?= $status === $key ? 'is-active' : '' ?>" href="/admin/pedidos?estado=<?= e($key) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>

<section class="admin-card">
    <?php if ($orders === []): ?>
        <p class="admin-empty">No hay pedidos<?= $status !== '' ? ' con este estado' : '' ?>. Cuando llegue el primero aparecerá aquí.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Unidades</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><a class="admin-link" href="/admin/pedidos/<?= (int) $order['id'] ?>"><?= e($order['number']) ?></a></td>
                            <td>
                                <?= e($order['customer_name']) ?><br>
                                <span class="admin-muted"><?= e($order['email']) ?></span>
                            </td>
                            <td><?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
                            <td><?= (int) $order['units'] ?></td>
                            <td><strong><?= e(money((int) $order['total_cents'])) ?></strong></td>
                            <td><span class="status <?= e(order_status_class($order['status'])) ?>"><?= e(order_status_label($order['status'])) ?></span></td>
                            <td><a class="icon-btn" href="/admin/pedidos/<?= (int) $order['id'] ?>" aria-label="Ver pedido <?= e($order['number']) ?>"><?= icon('arrow-right', 16) ?></a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
