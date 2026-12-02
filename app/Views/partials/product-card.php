<?php
/** @var array<string, mixed> $product */
$index = $index ?? null;
$outOfStock = (int) $product['stock'] < 1;
?>
<article class="product-card<?= $outOfStock ? ' is-sold-out' : '' ?>">
    <div class="product-card__media">
        <a class="product-card__link" href="/producto/<?= e($product['slug']) ?>" aria-label="Ver <?= e($product['name']) ?>">
            <img
                src="<?= e(safe_image($product['image'])) ?>"
                alt="<?= e($product['name']) ?>"
                width="800" height="1000"
                loading="lazy" decoding="async">
            <?php if ($index !== null): ?>
                <span class="product-card__index"><?= str_pad((string) $index, 2, '0', STR_PAD_LEFT) ?></span>
            <?php endif; ?>
            <?php if ($outOfStock): ?>
                <span class="product-card__soldout">Agotado</span>
            <?php else: ?>
                <span class="product-card__view">Ver pieza <?= icon('arrow-up-right', 16) ?></span>
            <?php endif; ?>
        </a>
        <?php if (!$outOfStock): ?>
            <form class="quick-add js-add-to-cart" action="/carrito/anadir" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <input type="hidden" name="quantity" value="1">
                <input type="hidden" name="redirect" value="/carrito">
                <button type="submit" class="quick-add__btn" aria-label="Añadir <?= e($product['name']) ?> al carrito">
                    <?= icon('plus', 18) ?>
                </button>
            </form>
        <?php endif; ?>
    </div>
    <div class="product-card__row">
        <div class="product-card__text">
            <p class="product-card__cat"><?= e($product['category_name'] ?? 'Selección') ?></p>
            <h3 class="product-card__name">
                <a href="/producto/<?= e($product['slug']) ?>"><?= e($product['name']) ?></a>
            </h3>
        </div>
        <p class="product-card__price"><?= e(money((int) $product['price_cents'])) ?></p>
    </div>
</article>
