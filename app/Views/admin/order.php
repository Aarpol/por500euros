<?php
$isTransfer = $order['payment_method'] === 'transferencia';
$statuses = order_statuses();
?>
<header class="admin-page-head">
    <div>
        <a class="admin-back" href="/admin/pedidos"><?= icon('arrow-left', 16) ?> Pedidos</a>
        <h1><?= e($order['number']) ?> <span class="status <?= e(order_status_class($order['status'])) ?>"><?= e(order_status_label($order['status'])) ?></span></h1>
        <p class="admin-muted">Creado el <?= e(date('d/m/Y \a \l\a\s H:i', strtotime($order['created_at']))) ?></p>
    </div>
    <div class="admin-page-head__actions">
        <a class="btn btn--outline btn--small" href="/pedido/<?= e($order['number']) ?>?token=<?= e($order['access_token']) ?>" target="_blank" rel="noopener">Ver como cliente <?= icon('external', 14) ?></a>
    </div>
</header>

<div class="admin-order-grid">
    <section class="admin-card admin-card--wide">
        <header class="admin-card__head">
            <h2>Artículos</h2>
            <span class="admin-muted"><?= array_sum(array_column($items, 'quantity')) ?> unidades</span>
        </header>
        <div class="admin-table-wrap">
            <table class="admin-table admin-table--items">
                <thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Total</th></tr></thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <div class="admin-product-cell">
                                    <img src="<?= e(safe_image($item['image'])) ?>" alt="" width="44" height="55" loading="lazy">
                                    <div>
                                        <span><?= e($item['product_name']) ?></span>
                                        <?php if (!empty($item['product_slug'])): ?>
                                            <span><a class="admin-muted" href="/producto/<?= e($item['product_slug']) ?>" target="_blank" rel="noopener">Ver ficha</a></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><?= e(money((int) $item['unit_price_cents'])) ?></td>
                            <td><?= (int) $item['quantity'] ?></td>
                            <td><strong><?= e(money((int) $item['line_total_cents'])) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <dl class="summary__rows summary__rows--admin">
            <div><dt>Subtotal</dt><dd><?= e(money((int) $order['subtotal_cents'])) ?></dd></div>
            <div><dt>Envío</dt><dd><?= (int) $order['shipping_cents'] === 0 ? 'Gratis' : e(money((int) $order['shipping_cents'])) ?></dd></div>
            <div class="summary__total"><dt>Total</dt><dd><?= e(money((int) $order['total_cents'])) ?></dd></div>
        </dl>
    </section>

    <aside class="admin-order-side">
        <section class="admin-card">
            <h2 class="admin-card__title">Estado del pedido</h2>
            <form action="/admin/pedidos/<?= (int) $order['id'] ?>/estado" method="post" class="admin-status-form">
                <?= csrf_field() ?>
                <label class="sr-only" for="status">Nuevo estado</label>
                <select id="status" name="status">
                    <?php foreach ($statuses as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $order['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn--ink btn--small">Actualizar</button>
            </form>
            <p class="field__hint">Al cancelar se devuelve el stock automáticamente.</p>
        </section>

        <section class="admin-card">
            <h2 class="admin-card__title">Cliente</h2>
            <p class="admin-strong"><?= e($order['customer_name']) ?></p>
            <p><a class="admin-link" href="mailto:<?= e($order['email']) ?>"><?= e($order['email']) ?></a></p>
            <?php if ($order['phone']): ?><p><a class="admin-link" href="tel:<?= e($order['phone']) ?>"><?= e($order['phone']) ?></a></p><?php endif; ?>
        </section>

        <section class="admin-card">
            <h2 class="admin-card__title">Envío</h2>
            <address class="admin-address">
                <?= e($order['address']) ?><br>
                <?php if ($order['address_extra']): ?><?= e($order['address_extra']) ?><br><?php endif; ?>
                <?= e($order['postal_code']) ?> <?= e($order['city']) ?><br>
                <?= e($order['province']) ?>, <?= e($order['country']) ?>
            </address>
            <?php if ($order['notes']): ?>
                <p class="admin-note"><strong>Notas:</strong> <?= nl2br(e($order['notes'])) ?></p>
            <?php endif; ?>
        </section>

        <section class="admin-card">
            <h2 class="admin-card__title">Pago</h2>
            <p><?= $isTransfer ? 'Transferencia bancaria' : 'Contra reembolso' ?></p>
            <?php if ($isTransfer): ?>
                <p class="admin-muted"><?= e($bank_holder ?: config('company_name')) ?></p>
                <p class="admin-iban"><?= e($bank_iban !== '' ? $bank_iban : 'IBAN no configurado en .env') ?></p>
            <?php endif; ?>
        </section>
    </aside>
</div>
