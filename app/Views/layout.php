<?php
/** @var string $content */
/** @var string $title */
/** @var string $meta_description */
$bodyClass = $body_class ?? '';
$canonicalUrl = $canonical ?? null;
$ogImage = isset($og_image) && $og_image ? safe_image($og_image) : null;
$ogImageUrl = $ogImage ? (preg_match('#^https?://#i', $ogImage) ? $ogImage : config('url') . $ogImage) : null;
$pageTitle = $title ?? 'por500euros';
$description = $meta_description ?? 'Seis objetos seleccionados. Un único precio: 500 €.';
$cartCount = App\Cart::count();
$isHome = current_path() === '/';
?>
<!doctype html>
<html lang="es" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <meta name="theme-color" content="#F2EFE8" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#12110E" media="(prefers-color-scheme: dark)">
    <?php if ($canonicalUrl): ?>
        <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <?php endif; ?>
    <?php if (!empty($noindex)): ?>
        <meta name="robots" content="noindex, nofollow">
    <?php else: ?>
        <meta name="robots" content="index, follow">
    <?php endif; ?>

    <meta property="og:type" content="<?= (($body_class ?? '') === 'product-page') ? 'product' : 'website' ?>">
    <meta property="og:site_name" content="por500euros">
    <meta property="og:locale" content="es_ES">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <?php if ($canonicalUrl): ?><meta property="og:url" content="<?= e($canonicalUrl) ?>"><?php endif; ?>
    <?php if ($ogImageUrl): ?><meta property="og:image" content="<?= e($ogImageUrl) ?>"><?php endif; ?>
    <meta name="twitter:card" content="<?= $ogImageUrl ? 'summary_large_image' : 'summary' ?>">

    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/favicon.svg">
    <link rel="preload" href="/assets/fonts/instrument-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/instrument-serif-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('/assets/css/app.css')) ?>">

    <script>
        try {
            var saved = localStorage.getItem('por500-theme');
            var theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.dataset.theme = theme;
            document.documentElement.classList.add('js');
        } catch (e) {}
    </script>

    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'por500euros',
        'url' => config('url'),
        'logo' => config('url') . '/favicon.svg',
        'email' => config('contact_email'),
        'sameAs' => [],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip-link" href="#main">Saltar al contenido</a>

<div class="announcement" aria-label="Información de la tienda">
    <div class="announcement__track">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <span>Envío gratis en España</span><span aria-hidden="true">✳</span>
            <span>30 días para devolver</span><span aria-hidden="true">✳</span>
            <span>Piezas limitadas</span><span aria-hidden="true">✳</span>
        <?php endfor; ?>
    </div>
</div>

<?php require VIEW_PATH . '/partials/header.php'; ?>

<main id="main" class="site-main">
    <?php require VIEW_PATH . '/partials/flashes.php'; ?>
    <?= $content ?>
</main>

<?php require VIEW_PATH . '/partials/footer.php'; ?>
<?php require VIEW_PATH . '/partials/cart-drawer.php'; ?>

<div class="toast-region" id="toast-region" aria-live="polite" aria-atomic="true"></div>

<div class="cookie-banner" id="cookie-banner" hidden>
    <p>Solo usamos cookies técnicas para que el carrito y la sesión funcionen. <a href="/cookies">Más información</a>.</p>
    <button type="button" class="btn btn--small btn--ink" data-cookie-accept>Entendido</button>
</div>

<div class="mobile-menu" id="mobile-menu" hidden>
    <div class="mobile-menu__head">
        <span class="eyebrow">Menú</span>
        <button type="button" class="icon-btn" data-menu-close aria-label="Cerrar menú"><?= icon('close', 24) ?></button>
    </div>
    <nav class="mobile-menu__nav" aria-label="Navegación móvil">
        <a href="/tienda">Tienda</a>
        <a href="/concepto">La idea</a>
        <a href="/contacto">Contacto</a>
    </nav>
    <div class="mobile-menu__foot">
        <a href="/carrito">Carrito (<?= $cartCount ?>)</a>
        <a href="/envios-devoluciones">Envíos y devoluciones</a>
    </div>
</div>

<script src="<?= e(asset('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
