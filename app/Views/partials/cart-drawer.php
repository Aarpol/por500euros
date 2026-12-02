<div class="drawer-overlay" data-cart-close hidden></div>
<aside class="cart-drawer" id="cart-drawer" aria-labelledby="cart-drawer-title" aria-hidden="true">
    <div class="cart-drawer__head">
        <div>
            <p class="eyebrow">Tu selección</p>
            <h2 id="cart-drawer-title">Carrito <span data-cart-count><?= App\Cart::count() ?></span></h2>
        </div>
        <button type="button" class="icon-btn" data-cart-close aria-label="Cerrar carrito"><?= icon('close', 22) ?></button>
    </div>

    <div class="cart-drawer__body" data-cart-body>
        <div class="cart-drawer__loading" data-cart-loading>
            <span class="spinner" aria-hidden="true"></span>
            <p>Cargando tu selección…</p>
        </div>
    </div>

    <div class="cart-drawer__foot" data-cart-foot hidden>
        <div class="cart-drawer__total">
            <span>Subtotal</span>
            <strong data-cart-subtotal>—</strong>
        </div>
        <p class="cart-drawer__note"><?= icon('truck', 16) ?> Envío gratuito · IVA incluido</p>
        <a class="btn btn--block btn--ink" href="/checkout">Finalizar compra <?= icon('arrow-right', 18) ?></a>
        <a class="link-underline cart-drawer__link" href="/carrito">Ver carrito completo</a>
    </div>

    <noscript>
        <div class="cart-drawer__noscript">
            <p>Activa JavaScript para usar el carrito rápido o visita <a href="/carrito">la página del carrito</a>.</p>
        </div>
    </noscript>
</aside>
