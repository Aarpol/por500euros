<?php
$cartCount = App\Cart::count();
$current = current_path();
?>
<header class="site-header" id="site-header">
    <div class="container site-header__inner">
        <button type="button" class="icon-btn site-header__menu-btn" data-menu-open aria-label="Abrir menú" aria-controls="mobile-menu" aria-expanded="false">
            <?= icon('menu', 24) ?>
        </button>

        <a class="brand" href="/" aria-label="por500euros, inicio">
            <span class="brand__word">por<span class="brand__num">500</span><span class="brand__euro">€</span></span>
            <span class="brand__tag">objetos que valen la pena</span>
        </a>

        <nav class="site-nav" aria-label="Navegación principal">
            <a class="<?= nav_active('/tienda') ?>" href="/tienda">Tienda</a>
            <a class="<?= nav_active('/concepto') ?>" href="/concepto">La idea</a>
            <a class="<?= nav_active('/contacto') ?>" href="/contacto">Contacto</a>
        </nav>

        <div class="site-header__actions">
            <a class="icon-btn site-header__search" href="/tienda#buscador" aria-label="Buscar productos">
                <?= icon('search', 21) ?>
            </a>
            <button type="button" class="icon-btn theme-toggle" data-theme-toggle aria-label="Cambiar tema claro u oscuro">
                <span class="theme-toggle__sun"><?= icon('sun', 21) ?></span>
                <span class="theme-toggle__moon"><?= icon('moon', 21) ?></span>
            </button>
            <button type="button" class="cart-trigger" data-cart-open aria-label="Abrir carrito, <?= $cartCount ?> artículos" aria-controls="cart-drawer">
                <span class="cart-trigger__label">Carrito</span>
                <span class="cart-trigger__count" data-cart-count><?= $cartCount ?></span>
            </button>
        </div>
    </div>
</header>
