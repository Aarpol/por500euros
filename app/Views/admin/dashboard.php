<header class="admin-page-head">
    <div>
        <p class="eyebrow"><?= e(fecha_larga()) ?></p>
        <h1>Resumen</h1>
    </div>
    <div class="admin-page-head__actions">
        <a class="btn btn--outline btn--small" href="/admin/productos/nuevo"><?= icon('plus', 16) ?> Nuevo producto</a>
    </div>
</header>

<?php
$legalIncomplete = trim((string) config('company_nif')) === ''
    || trim((string) config('company_address')) === ''
    || str_contains((string) config('bank_iban'), '0000 0000');
?>
<?php if ($legalIncomplete): ?>
    <div class="admin-banner admin-banner--inline">
        <?= icon('shield', 18) ?>
        <p>
            <strong>Antes de publicar:</strong> completa los datos fiscales y bancarios en el archivo
            <code>.env</code> del servidor (<code>COMPANY_*</code> y <code>BANK_*</code>). Aparecen en las
            páginas legales y en la confirmación de los pedidos.
        </p>
    </div>
<?php endif; ?>

<div class="admin-stats">
    <article class="admin-stat">
        <p class="admin-stat__label">Ingresos cobrados</p>
        <p class="admin-stat__value"><?= e(money((int) $stats['revenue_cents'])) ?></p>
        <p class="admin-stat__meta"><?= (int) $stats['orders'] ?> pedidos · ticket medio <?= e(money((int) $stats['average_cents'])) ?></p>
    </article>
    <article class="admin-stat">
        <p class="admin-stat__label">Pedidos este mes</p>
        <p class="admin-stat__value"><?= (int) $stats['month_orders'] ?></p>
        <p class="admin-stat__meta"><?= (int) $stats['pending'] ?> pendientes de pago</p>
    </article>
    <article class="admin-stat">
        <p class="admin-stat__label">Productos activos</p>
        <p class="admin-stat__value"><?= (int) $product_count ?></p>
        <p class="admin-stat__meta"><?= count($low_stock) ?> con stock bajo</p>
    </article>
    <article class="admin-stat">
        <p class="admin-stat__label">Lista de correo</p>
        <p class="admin-stat__value"><?= (int) $subscribers ?></p>
        <p class="admin-stat__meta"><?= (int) $unread ?> mensajes sin leer</p>
    </article>
</div>

<div class="admin-grid">
    <section class="admin-card" aria-labelledby="recent-title">
        <header class="admin-card__head">
            <h2 id="recent-title">Últimos pedidos</h2>
            <a class="link-arrow" href="/admin/pedidos">Ver todos <?= icon('arrow-right', 14) ?></a>
        </header>
        <?php if ($recent === []): ?>
            <p class="admin-empty">Todavía no hay pedidos. Cuando llegue el primero, aparecerá aquí.</p>
        <?php else: ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr><th>Pedido</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent as $order): ?>
                            <tr>
                                <td><a class="admin-link" href="/admin/pedidos/<?= (int) $order['id'] ?>"><?= e($order['number']) ?></a></td>
                                <td><?= e($order['customer_name']) ?></td>
                                <td><?= e(date('d/m/Y', strtotime($order['created_at']))) ?></td>
                                <td><?= e(money((int) $order['total_cents'])) ?></td>
                                <td><span class="status <?= e(order_status_class($order['status'])) ?>"><?= e(order_status_label($order['status'])) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <aside class="admin-card" aria-labelledby="stock-title">
        <header class="admin-card__head">
            <h2 id="stock-title">Stock bajo</h2>
            <a class="link-arrow" href="/admin/productos">Gestionar <?= icon('arrow-right', 14) ?></a>
        </header>
        <?php if ($low_stock === []): ?>
            <p class="admin-empty">Todo el catálogo tiene stock suficiente.</p>
        <?php else: ?>
            <ul class="stock-list">
                <?php foreach ($low_stock as $product): ?>
                    <li>
                        <img src="<?= e(safe_image($product['image'])) ?>" alt="" width="48" height="60" loading="lazy">
                        <div>
                            <p><?= e($product['name']) ?></p>
                            <span><?= (int) $product['stock'] ?> unidades</span>
                        </div>
                        <a class="icon-btn" href="/admin/productos/<?= (int) $product['id'] ?>/editar" aria-label="Editar <?= e($product['name']) ?>"><?= icon('arrow-right', 16) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>
</div>

<section class="admin-card admin-card--messages" aria-labelledby="help-title">
    <div>
        <h2 id="help-title">Todo bajo control</h2>
        <p>Los pedidos se guardan en la base de datos y el stock se descuenta automáticamente. Revisa los pedidos pendientes de pago cada mañana.</p>
    </div>
    <div class="admin-card__actions">
        <a class="btn btn--outline btn--small" href="/admin/pedidos?estado=pendiente">Pendientes (<?= (int) $stats['pending'] ?>)</a>
        <a class="btn btn--outline btn--small" href="/admin/mensajes">Mensajes (<?= (int) $unread ?>)</a>
    </div>
</section>
