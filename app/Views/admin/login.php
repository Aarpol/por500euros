<!doctype html>
<html lang="es" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? 'Acceso — por500euros') ?></title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('/assets/css/app.css')) ?>">
    <script>
        try {
            var saved = localStorage.getItem('por500-theme');
            var theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.dataset.theme = theme;
        } catch (e) {}
    </script>
</head>
<body class="admin-login-body">
<?php require VIEW_PATH . '/partials/flashes.php'; ?>
<main class="admin-login">
    <div class="admin-login__visual" aria-hidden="true">
        <div class="admin-login__visual-inner">
            <p class="eyebrow eyebrow--light">Panel de control</p>
            <p class="admin-login__statement">Todo lo que<br>ves cuesta<br><em>500 €.</em></p>
            <p class="admin-login__stamp">por500€</p>
        </div>
        <img src="/assets/img/products/lampara-halo.jpg" alt="">
    </div>

    <div class="admin-login__panel">
        <div class="admin-login__box">
            <a class="brand brand--login" href="/">
                <span class="brand__word">por<span class="brand__num">500</span><span class="brand__euro">€</span></span>
                <span class="brand__tag">objetos que valen la pena</span>
            </a>
            <div class="admin-login__head">
                <p class="eyebrow">Administración</p>
                <h1>Hola otra vez.</h1>
                <p>Accede para gestionar productos, pedidos y mensajes.</p>
            </div>

            <form action="/admin/login" method="post" class="admin-login__form">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" autocomplete="username" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Contraseña</label>
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn--ink btn--block">Entrar <?= icon('arrow-right', 18) ?></button>
            </form>

            <p class="admin-login__foot"><a href="/"><?= icon('arrow-left', 16) ?> Volver a la tienda</a></p>
        </div>
    </div>
</main>
<script src="<?= e(asset('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
