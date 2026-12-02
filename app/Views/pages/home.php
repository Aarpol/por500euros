<?php
/** @var array<int, array<string, mixed>> $products */
/** @var array<int, array<string, mixed>> $categories */
/** @var int $total_products */
$heroProduct = $products[1] ?? $products[0] ?? null;
$heroImage = $heroProduct['image'] ?? '/assets/img/products/lampara-halo.jpg';
$heroName = $heroProduct['name'] ?? 'Lámpara Halo';
?>
<section class="hero">
    <div class="container hero__inner">
        <div class="hero__copy">
            <p class="eyebrow" data-reveal>Colección 01 — Invierno 2026</p>
            <h1 class="hero__title">
                <span class="hero__line" data-reveal>Todo lo que</span>
                <span class="hero__line" data-reveal>ves cuesta</span>
                <span class="hero__line hero__line--last" data-reveal><em>500&nbsp;€</em><span class="hero__dot">.</span></span>
            </h1>
            <div class="hero__bottom">
                <p class="hero__lede" data-reveal>Seis objetos excepcionales, elegidos uno a uno. Sin descuentos eternos ni infinitas opciones. Si está aquí, es porque vale la pena.</p>
                <div class="hero__actions" data-reveal>
                    <a class="btn btn--ink" href="/tienda">Ver la colección <?= icon('arrow-right', 18) ?></a>
                    <a class="link-arrow" href="/concepto">Nuestra idea <?= icon('arrow-up-right', 16) ?></a>
                </div>
            </div>
        </div>

        <figure class="hero__media" data-reveal>
            <div class="hero__media-frame">
                <img src="<?= e(safe_image($heroImage)) ?>" alt="<?= e($heroName) ?>" width="900" height="1125" fetchpriority="high" decoding="async">
            </div>
            <figcaption class="hero__caption">
                <span><?= e($heroName) ?></span>
                <span><?= e(money((int) ($heroProduct['price_cents'] ?? 50000))) ?></span>
            </figcaption>
            <div class="hero__sticker" aria-hidden="true">
                <span class="hero__sticker-top">Un solo precio</span>
                <strong>500<sup>€</sup></strong>
                <span class="hero__sticker-bottom">6 piezas</span>
            </div>
        </figure>
    </div>

    <div class="container hero__foot">
        <p class="hero__scroll"><span class="hero__scroll-line"></span> Desliza para ver la selección</p>
        <ul class="hero__assurances">
            <li><?= icon('truck', 18) ?> Envío gratis 24/48 h</li>
            <li><?= icon('return', 18) ?> 30 días para devolver</li>
            <li><?= icon('shield', 18) ?> Garantía de 3 años</li>
        </ul>
    </div>
</section>

<div class="ticker" aria-hidden="true">
    <div class="ticker__track">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <span>Una pieza</span><span>✳</span><span>Un precio</span><span>✳</span><span>500 €</span><span>✳</span>
        <?php endfor; ?>
    </div>
</div>

<section class="section selection" aria-labelledby="selection-title">
    <div class="container">
        <header class="section-head">
            <div>
                <p class="eyebrow">01 — La selección</p>
                <h2 class="section-title" id="selection-title">Objetos que<br><em>se quedan.</em></h2>
            </div>
            <div class="section-head__aside">
                <p>Cada temporada elegimos seis piezas. Ni una más. Cuando se agotan, esperamos a la siguiente.</p>
                <a class="link-arrow" href="/tienda">Ver las <?= $total_products ?> piezas <?= icon('arrow-right', 16) ?></a>
            </div>
        </header>

        <div class="product-grid">
            <?php foreach ($products as $i => $product): ?>
                <?php $index = $i + 1; require VIEW_PATH . '/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>

        <div class="selection__foot">
            <p class="hand-note">Todas las piezas · 500 € · IVA incluido</p>
            <a class="btn btn--outline" href="/tienda">Explorar la colección <?= icon('arrow-up-right', 18) ?></a>
        </div>
    </div>
</section>

<section class="section concept" id="concepto" aria-labelledby="concept-title">
    <div class="container">
        <div class="concept__grid">
            <div class="concept__claim" data-reveal>
                <p class="eyebrow eyebrow--light">02 — La idea</p>
                <h2 id="concept-title">Menos opciones.<br><em>Mejores objetos.</em></h2>
                <p class="concept__intro">No creemos en llenar armarios. Creemos en elegir bien una vez. Por eso cada pieza pasa por el mismo filtro: materiales honestos, diseño honesto, precio honesto.</p>
                <a class="link-arrow link-arrow--light" href="/concepto">Leer el manifiesto <?= icon('arrow-up-right', 16) ?></a>
            </div>

            <figure class="concept__image" data-reveal>
                <img src="/assets/img/concepto.jpg" alt="Bodegón de objetos cotidianos sobre una mesa clara" width="800" height="1100" loading="lazy" decoding="async">
                <figcaption>Una mesa, tres objetos, cero ruido.</figcaption>
            </figure>

            <div class="concept__stats" data-reveal>
                <div class="stat">
                    <strong>01</strong>
                    <span>Precio único, siempre 500 €</span>
                </div>
                <div class="stat">
                    <strong>06</strong>
                    <span>Piezas por temporada</span>
                </div>
                <div class="stat">
                    <strong>30</strong>
                    <span>Días para cambiarla de idea</span>
                </div>
            </div>

            <div class="concept__note" data-reveal>
                <p>«Lo suficientemente bueno para durar toda una vida, lo suficientemente sencillo para no cansarte de él.»</p>
                <span>El criterio por500euros</span>
            </div>
        </div>
    </div>
</section>

<section class="section categories" aria-labelledby="categories-title">
    <div class="container">
        <div class="categories__head">
            <h2 class="section-title section-title--sm" id="categories-title">Explora por<br><em>categoría.</em></h2>
            <p class="eyebrow">03 — El índice</p>
        </div>
        <ul class="category-list">
            <?php foreach ($categories as $category): ?>
                <li>
                    <a href="/tienda?categoria=<?= e($category['slug']) ?>" class="category-row" data-reveal>
                        <span class="category-row__index"><?= str_pad((string) ($category['position'] ?? 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <span class="category-row__name"><?= e($category['name']) ?></span>
                        <span class="category-row__desc"><?= e($category['description'] ?? '') ?></span>
                        <span class="category-row__count"><?= str_pad((string) $category['product_count'], 2, '0', STR_PAD_LEFT) ?> piezas</span>
                        <span class="category-row__arrow"><?= icon('arrow-up-right', 24) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="section process" aria-labelledby="process-title">
    <div class="container">
        <p class="eyebrow">04 — Cómo funciona</p>
        <h2 class="section-title section-title--sm" id="process-title">Fácil por<br><em>fuera. Serio por dentro.</em></h2>
        <ol class="process__steps">
            <li data-reveal>
                <span class="process__number">01</span>
                <h3>Elige una pieza</h3>
                <p>Seis opciones, todas a 500 €. Sin comparar precios, sin esperar rebajas.</p>
            </li>
            <li data-reveal>
                <span class="process__number">02</span>
                <h3>La preparamos</h3>
                <p>Embalaje protector, seguimiento y entrega en 24/48 h en península.</p>
            </li>
            <li data-reveal>
                <span class="process__number">03</span>
                <h3>Vive con ella</h3>
                <p>30 días para devolverla. Tres años de garantía. Y ningún arrepentimiento.</p>
            </li>
        </ol>
    </div>
</section>

<section class="newsletter-band" aria-labelledby="newsletter-title">
    <div class="container newsletter-band__inner">
        <div>
            <p class="eyebrow">Lista de espera</p>
            <h2 id="newsletter-title">La próxima selección,<br><em>antes que nadie.</em></h2>
        </div>
        <div class="newsletter-band__form">
            <p>Seis piezas nuevas, cuatro veces al año. Un email. Nada más.</p>
            <form action="/newsletter" method="post" class="newsletter-form">
                <?= csrf_field() ?>
                <label class="sr-only" for="newsletter-email">Tu email</label>
                <input id="newsletter-email" type="email" name="email" placeholder="tu@email.com" required autocomplete="email">
                <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                <button type="submit" class="btn btn--ink">Apuntarme <?= icon('arrow-right', 18) ?></button>
            </form>
            <p class="newsletter-band__small">Sin spam. Baja en un clic. <a href="/privacidad">Privacidad</a>.</p>
        </div>
    </div>
</section>
