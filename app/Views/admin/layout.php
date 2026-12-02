<?php
/** @var string $content */
/** @var string $title */
$adminUser = current_admin();
$unreadCount = (new App\Repositories\AdminRepository())->unreadMessageCount();
$current = current_path();
$adminTitle = $title ?? 'Panel — por500euros';
?>
<!doctype html>
<html lang="es" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($adminTitle) ?></title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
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
</head>
<body class="admin-body">
<div class="admin">
    <aside class="admin-side" aria-label="Navegación del panel">
        <a class="admin-brand" href="/admin/panel">
            <span>por<span>500</span>€</span>
            <small>panel</small>
        </a>

        <nav class="admin-nav">
            <p class="admin-nav__label">Gestión</p>
            <a class="<?= $current === '/admin/panel' || $current === '/admin' ? 'is-active' : '' ?>" href="/admin/panel">
                <?= icon('box', 18) ?> Resumen
            </a>
            <a class="<?= nav_active('/admin/productos') ?>" href="/admin/productos">
                <?= icon('spark', 18) ?> Productos
            </a>
            <a class="<?= nav_active('/admin/pedidos') ?>" href="/admin/pedidos">
                <?= icon('cart', 18) ?> Pedidos
            </a>
            <a class="<?= nav_active('/admin/mensajes') ?>" href="/admin/mensajes">
                <?= icon('mail', 18) ?> Mensajes
                <?php if ($unreadCount > 0): ?><span class="admin-nav__badge"><?= $unreadCount ?></span><?php endif; ?>
            </a>
            <p class="admin-nav__label">Sistema</p>
            <a class="<?= nav_active('/admin/cuenta') ?>" href="/admin/cuenta">
                <?= icon('lock', 18) ?> Mi cuenta
            </a>
            <a href="/" target="_blank" rel="noopener">
                <?= icon('external', 18) ?> Ver tienda
            </a>
        </nav>

        <div class="admin-side__foot">
            <?php if ($adminUser): ?>
                <p><?= e($adminUser['name']) ?><br><span><?= e($adminUser['email']) ?></span></p>
            <?php endif; ?>
            <form action="/admin/logout" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="admin-logout">Cerrar sesión <?= icon('arrow-right', 16) ?></button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <a class="admin-brand admin-brand--mobile" href="/admin/panel">por<span>500</span>€</a>
            <a class="btn btn--outline btn--small" href="/" target="_blank" rel="noopener">Ver tienda <?= icon('arrow-up-right', 14) ?></a>
        </header>

        <?php require VIEW_PATH . '/partials/flashes.php'; ?>

        <?php if ($adminUser && (int) $adminUser['must_change_password'] === 1): ?>
            <div class="admin-banner">
                <?= icon('lock', 18) ?>
                <p>Estás usando la contraseña inicial. <a href="/admin/cuenta">Cámbiala ahora</a> para proteger la tienda.</p>
            </div>
        <?php endif; ?>

        <div class="admin-content">
            <?= $content ?>
        </div>
    </div>
</div>
<script src="<?= e(asset('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
