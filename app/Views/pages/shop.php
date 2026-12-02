<?php
/** @var array<int, array<string, mixed>> $products */
/** @var array<int, array<string, mixed>> $categories */
/** @var array<string, mixed>|null $active_category */
/** @var string $category_slug */
/** @var string $search */
/** @var string $sort */
$heading = $active_category ? $active_category['name'] : 'La colección';
$subheading = $active_category
    ? (string) ($active_category['description'] ?? '')
    : 'Seis objetos elegidos uno a uno. Todos a 500 €.';
$count = count($products);
$sortLabels = [
    'destacados' => 'Destacados',
    'nuevos' => 'Novedades',
    'precio-asc' => 'Precio: menor a mayor',
    'precio-desc' => 'Precio: mayor a menor',
    'nombre' => 'Nombre A–Z',
];
$queryBase = array_filter([
    'q' => $search,
    'orden' => $sort !== 'destacados' ? $sort : '',
], static fn ($value) => $value !== '');
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Migas de pan">
            <a href="/">Inicio</a>
            <span>/</span>
            <a href="/tienda">Tienda</a>
            <?php if ($active_category): ?>
                <span>/</span>
                <span aria-current="page"><?= e($active_category['name']) ?></span>
            <?php endif; ?>
        </nav>

        <div class="page-hero__grid">
            <div>
                <p class="eyebrow">Colección 01 — Invierno 2026</p>
                <h1 class="page-title"><?= e($heading) ?><span class="accent-dot">.</span></h1>
            </div>
            <div class="page-hero__aside">
                <p><?= e($subheading) ?></p>
                <p class="page-hero__count"><strong><?= str_pad((string) $count, 2, '0', STR_PAD_LEFT) ?></strong> piezas disponibles</p>
            </div>
        </div>
    </div>
</section>

<section class="shop">
    <div class="container">
        <div class="shop__filters">
            <ul class="chips" aria-label="Filtrar por categoría">
                <li>
                    <a class="chip <?= $category_slug === '' ? 'is-active' : '' ?>"
                       href="/tienda<?= $queryBase ? '?' . http_build_query($queryBase) : '' ?>">Todo</a>
                </li>
                <?php foreach ($categories as $category): ?>
                    <?php
                    $chipQuery = $queryBase;
                    $chipQuery['categoria'] = $category['slug'];
                    ?>
                    <li>
                        <a class="chip <?= $category_slug === $category['slug'] ? 'is-active' : '' ?>"
                           href="/tienda?<?= e(http_build_query($chipQuery)) ?>">
                            <?= e($category['name']) ?> <span><?= (int) $category['product_count'] ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <form class="shop__search" id="buscador" action="/tienda" method="get" role="search">
                <?php if ($category_slug !== ''): ?>
                    <input type="hidden" name="categoria" value="<?= e($category_slug) ?>">
                <?php endif; ?>
                <label class="sr-only" for="search">Buscar en la colección</label>
                <input id="search" type="search" name="q" value="<?= e($search) ?>" placeholder="Buscar…" autocomplete="off">
                <button type="submit" class="icon-btn" aria-label="Buscar"><?= icon('search', 20) ?></button>
            </form>
        </div>

        <div class="shop__meta">
            <p>
                <?php if ($search !== ''): ?>
                    Resultados para «<?= e($search) ?>» · <?= $count ?>
                <?php else: ?>
                    <?= $count ?> <?= $count === 1 ? 'pieza' : 'piezas' ?>
                <?php endif; ?>
            </p>
            <form action="/tienda" method="get" class="shop__sort">
                <?php if ($category_slug !== ''): ?><input type="hidden" name="categoria" value="<?= e($category_slug) ?>"><?php endif; ?>
                <?php if ($search !== ''): ?><input type="hidden" name="q" value="<?= e($search) ?>"><?php endif; ?>
                <label for="sort">Ordenar por</label>
                <select id="sort" name="orden" data-auto-submit>
                    <?php foreach ($sortLabels as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $sort === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <?php if ($count === 0): ?>
            <div class="empty-state">
                <p class="eyebrow">Sin resultados</p>
                <h2>No hay ninguna pieza<br><em>con ese nombre.</em></h2>
                <p>Prueba con otra búsqueda o vuelve a la colección completa. Solo tenemos seis objetos, así que tampoco hay mucho donde perderse.</p>
                <a class="btn btn--ink" href="/tienda">Ver toda la colección <?= icon('arrow-right', 18) ?></a>
            </div>
        <?php else: ?>
            <div class="product-grid product-grid--shop">
                <?php foreach ($products as $i => $product): ?>
                    <?php $index = $i + 1; require VIEW_PATH . '/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="shop__note">
            <p class="hand-note">Todas las piezas cuestan 500 € · IVA incluido · Envío gratis</p>
        </div>
    </div>
</section>
