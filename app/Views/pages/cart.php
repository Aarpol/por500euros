<?php
/** @var array<string, mixed> $cart */
$items = $cart['items'];
?>
<section class="page-hero page-hero--compact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Migas de pan">
            <a href="/">Inicio</a><span>/</span><span aria-current="page">Carrito</span>
        </nav>
        <div class="page-hero__grid">
            <div>
                <p class="eyebrow">Tu selección</p>
                <h1 class="page-title">Carrito<span class="accent-dot">.</span></h1>
            </div>
            <div class="page-hero__aside">
                <p class="page-hero__count"><strong><?= (int) $cart['count'] ?></strong> <?= $cart['count'] === 1 ? 'pieza' : 'piezas' ?> · <?= e($cart['subtotal']) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="cart section--tight">
    <div class="container">
        <?php if ($items === []): ?>
            <div class="empty-state empty-state--cart">
                <p class="eyebrow">Todavía nada</p>
                <h2>Tu carrito está<br><em>esperando.</em></h2>
                <p>Seis objetos, un precio y ninguna prisa. Empieza por el que te haya llamado la atención.</p>
                <a class="btn btn--ink" href="/tienda">Ver la colección <?= icon('arrow-right', 18) ?></a>
            </div>
        <?php else: ?>
            <form id="cart-update" action="/carrito/actualizar" method="post" class="cart__form">
                <?= csrf_field() ?>
            </form>

            <div class="cart__layout">
                <div class="cart__items">
                    <div class="cart__thead">
                        <span>Pieza</span>
                        <span>Cantidad</span>
                        <span>Total</span>
                    </div>

                    <?php foreach ($items as $item): ?>
                        <article class="cart-line">
                            <a class="cart-line__media" href="<?= e($item['url']) ?>">
                                <img src="<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>" width="160" height="200" loading="lazy">
                            </a>
                            <div class="cart-line__info">
                                <p class="cart-line__cat"><?= e($item['category_name'] ?? 'Selección') ?></p>
                                <h2><a href="<?= e($item['url']) ?>"><?= e($item['name']) ?></a></h2>
                                <p class="cart-line__unit"><?= e($item['price']) ?> · IVA incluido</p>
                                <p class="cart-line__stock"><?= icon('check', 14) ?> En stock · envío 24/48 h</p>
                            </div>
                            <div class="cart-line__qty">
                                <label class="sr-only" for="qty-<?= (int) $item['product_id'] ?>">Cantidad de <?= e($item['name']) ?></label>
                                <input
                                    id="qty-<?= (int) $item['product_id'] ?>"
                                    form="cart-update"
                                    type="number"
                                    name="quantity[<?= (int) $item['product_id'] ?>]"
                                    value="<?= (int) $item['quantity'] ?>"
                                    min="1" max="<?= (int) $item['stock'] ?>"
                                    inputmode="numeric"
                                    data-cart-qty>
                            </div>
                            <p class="cart-line__total"><?= e($item['line_total']) ?></p>
                            <form action="/carrito/eliminar" method="post" class="cart-line__remove">
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                <button type="submit" class="link-muted" aria-label="Eliminar <?= e($item['name']) ?>"><?= icon('trash', 16) ?> Eliminar</button>
                            </form>
                        </article>
                    <?php endforeach; ?>

                    <div class="cart__actions">
                        <a class="link-arrow" href="/tienda"><?= icon('arrow-left', 16) ?> Seguir explorando</a>
                        <button type="submit" form="cart-update" class="btn btn--outline btn--small">Actualizar carrito</button>
                    </div>
                </div>

                <aside class="cart__summary" aria-labelledby="summary-title">
                    <div class="summary">
                        <h2 class="summary__title" id="summary-title">Resumen</h2>
                        <dl class="summary__rows">
                            <div><dt>Subtotal</dt><dd><?= e($cart['subtotal']) ?></dd></div>
                            <div><dt>Envío</dt><dd class="is-free">Gratis</dd></div>
                            <div class="summary__total"><dt>Total</dt><dd><?= e($cart['total']) ?></dd></div>
                        </dl>
                        <p class="summary__tax">IVA incluido. Envío gratuito en España peninsular.</p>
                        <a class="btn btn--ink btn--block" href="/checkout">Finalizar compra <?= icon('arrow-right', 18) ?></a>
                        <ul class="summary__trust">
                            <li><?= icon('lock', 16) ?> Pago seguro</li>
                            <li><?= icon('truck', 16) ?> Entrega 24/48 h</li>
                            <li><?= icon('return', 16) ?> 30 días de devolución</li>
                        </ul>
                        <div class="summary__payments">
                            <span>Transferencia bancaria</span>
                            <span>Contra reembolso</span>
                        </div>
                    </div>
                    <p class="cart__help">¿Dudas con tu pedido? <a href="/contacto">Escríbenos</a>.</p>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>
