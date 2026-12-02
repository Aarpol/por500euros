<?php
/** @var array<string, mixed> $cart */
$old = $old ?? [];
$errors = $errors ?? [];
$value = static fn (string $key, string $default = ''): string => (string) ($old[$key] ?? $default);
$error = static fn (string $key): string => isset($errors[$key]) ? 'is-invalid' : '';
?>
<section class="checkout">
    <div class="container">
        <nav class="breadcrumb" aria-label="Migas de pan">
            <a href="/">Inicio</a><span>/</span>
            <a href="/carrito">Carrito</a><span>/</span><span aria-current="page">Finalizar compra</span>
        </nav>

        <div class="checkout__head">
            <div>
                <p class="eyebrow">Casi tuyo</p>
                <h1 class="page-title">Finalizar<span class="accent-dot">.</span></h1>
            </div>
            <p class="checkout__secure"><?= icon('lock', 18) ?> Compra segura · datos cifrados</p>
        </div>

        <div class="checkout__layout">
            <form class="checkout__form" action="/checkout" method="post" novalidate>
                <?= csrf_field() ?>
                <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">

                <?php if (isset($errors['cart'])): ?>
                    <div class="form-alert"><?= e($errors['cart']) ?></div>
                <?php endif; ?>

                <fieldset class="form-section">
                    <legend><span>01</span> Contacto</legend>
                    <div class="form-grid">
                        <div class="field field--full <?= $error('customer_name') ?>">
                            <label for="customer_name">Nombre y apellidos *</label>
                            <input id="customer_name" type="text" name="customer_name" value="<?= e($value('customer_name')) ?>" autocomplete="name" required>
                            <?php if (isset($errors['customer_name'])): ?><p class="field__error"><?= e($errors['customer_name']) ?></p><?php endif; ?>
                        </div>
                        <div class="field <?= $error('email') ?>">
                            <label for="email">Email *</label>
                            <input id="email" type="email" name="email" value="<?= e($value('email')) ?>" autocomplete="email" required>
                            <?php if (isset($errors['email'])): ?><p class="field__error"><?= e($errors['email']) ?></p><?php endif; ?>
                        </div>
                        <div class="field <?= $error('phone') ?>">
                            <label for="phone">Teléfono *</label>
                            <input id="phone" type="tel" name="phone" value="<?= e($value('phone')) ?>" autocomplete="tel" required>
                            <?php if (isset($errors['phone'])): ?><p class="field__error"><?= e($errors['phone']) ?></p><?php endif; ?>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-section">
                    <legend><span>02</span> Envío</legend>
                    <div class="form-grid">
                        <div class="field field--full <?= $error('address') ?>">
                            <label for="address">Dirección *</label>
                            <input id="address" type="text" name="address" value="<?= e($value('address')) ?>" autocomplete="address-line1" required>
                            <?php if (isset($errors['address'])): ?><p class="field__error"><?= e($errors['address']) ?></p><?php endif; ?>
                        </div>
                        <div class="field field--full">
                            <label for="address_extra">Piso, puerta, escalera <span>(opcional)</span></label>
                            <input id="address_extra" type="text" name="address_extra" value="<?= e($value('address_extra')) ?>" autocomplete="address-line2">
                        </div>
                        <div class="field <?= $error('postal_code') ?>">
                            <label for="postal_code">Código postal *</label>
                            <input id="postal_code" type="text" name="postal_code" value="<?= e($value('postal_code')) ?>" autocomplete="postal-code" inputmode="numeric" required>
                            <?php if (isset($errors['postal_code'])): ?><p class="field__error"><?= e($errors['postal_code']) ?></p><?php endif; ?>
                        </div>
                        <div class="field <?= $error('city') ?>">
                            <label for="city">Ciudad *</label>
                            <input id="city" type="text" name="city" value="<?= e($value('city')) ?>" autocomplete="address-level2" required>
                            <?php if (isset($errors['city'])): ?><p class="field__error"><?= e($errors['city']) ?></p><?php endif; ?>
                        </div>
                        <div class="field <?= $error('province') ?>">
                            <label for="province">Provincia *</label>
                            <input id="province" type="text" name="province" value="<?= e($value('province')) ?>" autocomplete="address-level1" required>
                            <?php if (isset($errors['province'])): ?><p class="field__error"><?= e($errors['province']) ?></p><?php endif; ?>
                        </div>
                        <div class="field">
                            <label for="country">País</label>
                            <input id="country" type="text" value="España" readonly>
                        </div>
                        <div class="field field--full">
                            <label for="notes">Notas para la entrega <span>(opcional)</span></label>
                            <textarea id="notes" name="notes" rows="3" placeholder="Portal, horario, indicaciones…"><?= e($value('notes')) ?></textarea>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-section">
                    <legend><span>03</span> Pago</legend>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="transferencia" <?= $value('payment_method', 'transferencia') === 'transferencia' ? 'checked' : '' ?>>
                            <span class="payment-option__content">
                                <strong>Transferencia bancaria</strong>
                                <span>Recibirás los datos al confirmar. Preparamos el pedido al recibir el abono.</span>
                            </span>
                            <span class="payment-option__icon"><?= icon('lock', 20) ?></span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="contrareembolso" <?= $value('payment_method') === 'contrareembolso' ? 'checked' : '' ?>>
                            <span class="payment-option__content">
                                <strong>Contra reembolso</strong>
                                <span>Paga al repartidor en el momento de la entrega. España peninsular.</span>
                            </span>
                            <span class="payment-option__icon"><?= icon('box', 20) ?></span>
                        </label>
                        <?php if (isset($errors['payment_method'])): ?><p class="field__error"><?= e($errors['payment_method']) ?></p><?php endif; ?>
                    </div>

                    <label class="checkbox <?= isset($errors['terms']) ? 'is-invalid' : '' ?>">
                        <input type="checkbox" name="terms" value="1" <?= $value('terms') === '1' ? 'checked' : '' ?> required>
                        <span>He leído y acepto las <a href="/condiciones" target="_blank" rel="noopener">condiciones de venta</a> y la <a href="/privacidad" target="_blank" rel="noopener">política de privacidad</a>. *</span>
                    </label>
                    <?php if (isset($errors['terms'])): ?><p class="field__error"><?= e($errors['terms']) ?></p><?php endif; ?>
                </fieldset>

                <button type="submit" class="btn btn--ink btn--block btn--large">Confirmar pedido · <?= e($cart['total']) ?> <?= icon('arrow-right', 18) ?></button>
                <p class="checkout__legal">Al confirmar, se creará el pedido y recibirás un número de referencia. No se realizará ningún cargo automático.</p>
            </form>

            <aside class="checkout__summary" aria-labelledby="order-summary-title">
                <div class="summary summary--checkout">
                    <h2 class="summary__title" id="order-summary-title">Tu pedido</h2>
                    <ul class="summary__items">
                        <?php foreach ($cart['items'] as $item): ?>
                            <li>
                                <div class="summary__thumb">
                                    <img src="<?= e($item['image']) ?>" alt="" width="64" height="80" loading="lazy">
                                    <span><?= (int) $item['quantity'] ?></span>
                                </div>
                                <div class="summary__item-info">
                                    <p><?= e($item['name']) ?></p>
                                    <span><?= e($item['price']) ?></span>
                                </div>
                                <strong><?= e($item['line_total']) ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <dl class="summary__rows">
                        <div><dt>Subtotal</dt><dd><?= e($cart['subtotal']) ?></dd></div>
                        <div><dt>Envío</dt><dd class="is-free">Gratis</dd></div>
                        <div class="summary__total"><dt>Total</dt><dd><?= e($cart['total']) ?></dd></div>
                    </dl>
                    <p class="summary__tax">Todos los precios incluyen el IVA.</p>
                    <ul class="summary__trust summary__trust--stack">
                        <li><?= icon('truck', 16) ?> Envío gratis en 24/48 h</li>
                        <li><?= icon('return', 16) ?> 30 días para devoluciones</li>
                        <li><?= icon('shield', 16) ?> Garantía legal de 3 años</li>
                    </ul>
                </div>
                <p class="checkout__help">¿Necesitas ayuda? <a href="/contacto">Escríbenos</a>.</p>
            </aside>
        </div>
    </div>
</section>
