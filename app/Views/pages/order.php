<?php
/** @var array<string, mixed> $order */
/** @var array<int, array<string, mixed>> $items */
$isTransfer = $order['payment_method'] === 'transferencia';
?>
<section class="order">
    <div class="container order__container">
        <div class="order__success" data-reveal>
            <span class="order__check"><?= icon('check', 28) ?></span>
            <p class="eyebrow">Pedido recibido</p>
            <h1>Gracias, <?= e(explode(' ', trim((string) $order['customer_name']))[0]) ?>.<br><em>Has elegido bien.</em></h1>
            <p class="order__intro">Hemos registrado tu pedido <strong><?= e($order['number']) ?></strong>. Te hemos enviado una confirmación a <strong><?= e($order['email']) ?></strong>.</p>
        </div>

        <?php if ($isTransfer): ?>
            <div class="order__payment">
                <div class="order__payment-head">
                    <span class="order__payment-icon"><?= icon('lock', 20) ?></span>
                    <div>
                        <h2>Pago por transferencia</h2>
                        <p>Realiza la transferencia por <strong><?= e(money((int) $order['total_cents'])) ?></strong> indicando el número de pedido <strong><?= e($order['number']) ?></strong>. Prepararemos el envío al recibir el abono.</p>
                    </div>
                </div>
                <dl class="order__bank">
                    <div><dt>Beneficiario</dt><dd><?= e($bank_holder ?: config('company_name')) ?></dd></div>
                    <div><dt>IBAN</dt><dd class="order__iban"><?= e($bank_iban !== '' ? $bank_iban : 'Te enviaremos los datos por email') ?></dd></div>
                    <div><dt>Concepto</dt><dd><?= e($order['number']) ?></dd></div>
                    <div><dt>Importe</dt><dd><?= e(money((int) $order['total_cents'])) ?></dd></div>
                </dl>
            </div>
        <?php else: ?>
            <div class="order__payment order__payment--cod">
                <div class="order__payment-head">
                    <span class="order__payment-icon"><?= icon('box', 20) ?></span>
                    <div>
                        <h2>Pago contra reembolso</h2>
                        <p>Pagarás <strong><?= e(money((int) $order['total_cents'])) ?></strong> al repartidor en el momento de la entrega. Prepara el importe exacto si puedes.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="order__layout">
            <div class="order__items">
                <h2 class="order__section-title">Tu pedido</h2>
                <ul class="order-items">
                    <?php foreach ($items as $item): ?>
                        <li>
                            <img src="<?= e(safe_image($item['image'])) ?>" alt="<?= e($item['product_name']) ?>" width="80" height="100" loading="lazy">
                            <div>
                                <p><?= e($item['product_name']) ?></p>
                                <span><?= (int) $item['quantity'] ?> × <?= e(money((int) $item['unit_price_cents'])) ?></span>
                            </div>
                            <strong><?= e(money((int) $item['line_total_cents'])) ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <dl class="summary__rows summary__rows--order">
                    <div><dt>Subtotal</dt><dd><?= e(money((int) $order['subtotal_cents'])) ?></dd></div>
                    <div><dt>Envío</dt><dd class="is-free"><?= (int) $order['shipping_cents'] === 0 ? 'Gratis' : e(money((int) $order['shipping_cents'])) ?></dd></div>
                    <div class="summary__total"><dt>Total</dt><dd><?= e(money((int) $order['total_cents'])) ?></dd></div>
                </dl>
            </div>

            <aside class="order__details">
                <div class="order__detail-card">
                    <h2 class="order__section-title">Envío</h2>
                    <address>
                        <?= e($order['customer_name']) ?><br>
                        <?= e($order['address']) ?><?php if ($order['address_extra']): ?><br><?= e($order['address_extra']) ?><?php endif; ?><br>
                        <?= e($order['postal_code']) ?> <?= e($order['city']) ?><br>
                        <?= e($order['province']) ?>, <?= e($order['country']) ?>
                    </address>
                    <p class="order__detail-meta"><?= icon('truck', 16) ?> Entrega estimada: <?= e(date('d/m/Y', strtotime($order['created_at'] . ' +3 weekdays'))) ?></p>
                </div>
                <div class="order__detail-card">
                    <h2 class="order__section-title">Estado</h2>
                    <p><span class="status <?= e(order_status_class($order['status'])) ?>"><?= e(order_status_label($order['status'])) ?></span></p>
                    <p class="order__detail-meta">Guardamos este pedido. Si necesitas cambiarlo, escríbenos indicando la referencia <strong><?= e($order['number']) ?></strong>.</p>
                </div>
            </aside>
        </div>

        <div class="order__actions">
            <a class="btn btn--ink" href="/tienda">Seguir explorando <?= icon('arrow-right', 18) ?></a>
            <a class="btn btn--outline" href="/contacto">Contactar</a>
            <button type="button" class="btn btn--ghost" data-print><?= icon('external', 16) ?> Imprimir</button>
        </div>
    </div>
</section>
