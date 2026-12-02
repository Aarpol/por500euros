<?php
/** @var array<string, mixed> $product */
/** @var array<int, array<string, mixed>> $related */
$outOfStock = (int) $product['stock'] < 1;
$lowStock = !$outOfStock && (int) $product['stock'] <= 3;
$gallery = $product['gallery'] ?? [];
$absoluteImage = config('url') . safe_image($product['image']);
?>
<section class="product">
    <div class="container">
        <nav class="breadcrumb" aria-label="Migas de pan">
            <a href="/">Inicio</a><span>/</span>
            <a href="/tienda">Tienda</a><span>/</span>
            <?php if (!empty($product['category_slug'])): ?>
                <a href="/tienda?categoria=<?= e($product['category_slug']) ?>"><?= e($product['category_name']) ?></a><span>/</span>
            <?php endif; ?>
            <span aria-current="page"><?= e($product['name']) ?></span>
        </nav>

        <div class="product__grid">
            <div class="product__gallery">
                <figure class="product__main-image">
                    <img src="<?= e(safe_image($product['image'])) ?>" alt="<?= e($product['name']) ?>" width="1000" height="1250" fetchpriority="high" decoding="async">
                    <span class="product__badge"><?= e($product['category_name'] ?? 'Selección') ?></span>
                </figure>
                <?php if ($gallery !== []): ?>
                    <div class="product__thumbs">
                        <?php foreach (array_slice($gallery, 0, 4) as $image): ?>
                            <img src="<?= e(safe_image((string) $image)) ?>" alt="Detalle de <?= e($product['name']) ?>" loading="lazy">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <p class="product__image-note">Pieza física · Fotografía real del producto</p>
            </div>

            <div class="product__info">
                <div class="product__heading">
                    <p class="eyebrow"><?= e($product['category_name'] ?? 'La colección') ?> · <?= e($product['sku'] ?? '') ?></p>
                    <h1><?= e($product['name']) ?></h1>
                    <?php if (!empty($product['tagline'])): ?>
                        <p class="product__tagline"><?= e($product['tagline']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="product__price-row">
                    <p class="product__price"><?= e(money((int) $product['price_cents'])) ?></p>
                    <p class="product__tax">IVA incluido · Envío gratis</p>
                </div>

                <div class="product__stock <?= $lowStock ? 'is-low' : '' ?>">
                    <?php if ($outOfStock): ?>
                        <span class="stock-dot"></span> Agotado temporalmente
                    <?php elseif ($lowStock): ?>
                        <span class="stock-dot"></span> Quedan <?= (int) $product['stock'] ?> piezas
                    <?php else: ?>
                        <span class="stock-dot"></span> Disponible · listo para enviar
                    <?php endif; ?>
                </div>

                <p class="product__description"><?= nl2br(e((string) $product['description'])) ?></p>

                <?php if ($outOfStock): ?>
                    <div class="product__soldout">
                        <p>Esta pieza se ha agotado. La próxima selección llegará pronto.</p>
                        <a class="btn btn--outline" href="/newsletter">Avísame cuando vuelva</a>
                    </div>
                <?php else: ?>
                    <form class="product__form js-add-to-cart" action="/carrito/anadir" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <input type="hidden" name="redirect" value="/carrito">
                        <div class="qty" data-qty>
                            <button type="button" class="qty__btn" data-qty-minus aria-label="Quitar una unidad"><?= icon('minus', 16) ?></button>
                            <label class="sr-only" for="quantity">Cantidad</label>
                            <input id="quantity" type="number" name="quantity" value="1" min="1" max="<?= (int) $product['stock'] ?>" inputmode="numeric">
                            <button type="button" class="qty__btn" data-qty-plus aria-label="Añadir una unidad"><?= icon('plus', 16) ?></button>
                        </div>
                        <button type="submit" class="btn btn--ink btn--grow">
                            Añadir al carrito · <?= e(money((int) $product['price_cents'])) ?>
                        </button>
                    </form>
                <?php endif; ?>

                <ul class="product__perks">
                    <li><?= icon('truck', 18) ?><span><strong>Envío gratis</strong> 24/48 h en península</span></li>
                    <li><?= icon('return', 18) ?><span><strong>30 días</strong> para devolverlo sin complicaciones</span></li>
                    <li><?= icon('shield', 18) ?><span><strong>3 años de garantía</strong> y soporte real</span></li>
                </ul>

                <div class="product__accordions">
                    <details open>
                        <summary>Detalles <span class="details-icon"><?= icon('plus', 18) ?></span></summary>
                        <ul class="product__details">
                            <?php foreach ($product['details'] as $detail): ?>
                                <li><?= e($detail) ?></li>
                            <?php endforeach; ?>
                            <?php if ($product['details'] === []): ?>
                                <li>Seleccionado por por500euros.</li>
                            <?php endif; ?>
                        </ul>
                    </details>
                    <details>
                        <summary>Envío y devoluciones <span class="details-icon"><?= icon('plus', 18) ?></span></summary>
                        <div class="product__details-text">
                            <p>Preparamos tu pedido en 24 h laborables. Entrega en 24/48 h en España peninsular, con seguimiento incluido. Envío gratuito.</p>
                            <p>Si no es para ti, tienes 30 días para devolverlo en su embalaje original. Te explicamos cómo <a href="/envios-devoluciones">aquí</a>.</p>
                        </div>
                    </details>
                    <details>
                        <summary>Pago seguro <span class="details-icon"><?= icon('plus', 18) ?></span></summary>
                        <div class="product__details-text">
                            <p>Aceptamos transferencia bancaria y pago contra reembolso. Recibirás las instrucciones al confirmar el pedido. No almacenamos datos bancarios.</p>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($related !== []): ?>
    <section class="section related" aria-labelledby="related-title">
        <div class="container">
            <header class="section-head section-head--compact">
                <div>
                    <p class="eyebrow">Misma familia</p>
                    <h2 class="section-title section-title--sm" id="related-title">También te puede<br><em>gustar.</em></h2>
                </div>
                <a class="link-arrow" href="/tienda">Ver toda la colección <?= icon('arrow-right', 16) ?></a>
            </header>
            <div class="product-grid">
                <?php foreach ($related as $i => $item): ?>
                    <?php $product = $item; $index = null; require VIEW_PATH . '/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product['name'],
    'description' => strip_tags((string) $product['description']),
    'image' => [$absoluteImage],
    'sku' => $product['sku'],
    'brand' => ['@type' => 'Brand', 'name' => 'por500euros'],
    'offers' => [
        '@type' => 'Offer',
        'url' => config('url') . '/producto/' . $product['slug'],
        'priceCurrency' => 'EUR',
        'price' => number_format($product['price_cents'] / 100, 2, '.', ''),
        'availability' => $outOfStock ? 'https://schema.org/OutOfStock' : 'https://schema.org/InStock',
        'itemCondition' => 'https://schema.org/NewCondition',
        'seller' => ['@type' => 'Organization', 'name' => 'por500euros'],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
