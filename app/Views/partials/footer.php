<?php
$footerCategories = (new App\Repositories\CatalogRepository())->categoriesWithCount();
?>
<footer class="site-footer">
    <div class="container">
        <div class="site-footer__top">
            <div class="site-footer__brand">
                <p class="site-footer__statement">Menos objetos.<br><em>Mejor elegidos.</em></p>
                <a class="site-footer__mail" href="mailto:<?= e(config('contact_email')) ?>"><?= e(config('contact_email')) ?></a>
            </div>
            <div class="site-footer__cols">
                <div class="footer-col">
                    <h2 class="footer-col__title">Tienda</h2>
                    <ul>
                        <li><a href="/tienda">Toda la colección</a></li>
                        <?php foreach ($footerCategories as $category): ?>
                            <li><a href="/tienda?categoria=<?= e($category['slug']) ?>"><?= e($category['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="footer-col">
                    <h2 class="footer-col__title">Ayuda</h2>
                    <ul>
                        <li><a href="/envios-devoluciones">Envíos y devoluciones</a></li>
                        <li><a href="/condiciones">Condiciones de venta</a></li>
                        <li><a href="/contacto">Contacto</a></li>
                        <li><a href="/admin">Acceso administración</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h2 class="footer-col__title">Legal</h2>
                    <ul>
                        <li><a href="/aviso-legal">Aviso legal</a></li>
                        <li><a href="/privacidad">Privacidad</a></li>
                        <li><a href="/cookies">Cookies</a></li>
                        <li><a href="/sitemap.xml">Sitemap</a></li>
                    </ul>
                </div>
                <div class="footer-col footer-col--newsletter">
                    <h2 class="footer-col__title">La próxima selección</h2>
                    <p>Seis piezas nuevas, cuatro veces al año. Sin ruido.</p>
                    <form action="/newsletter" method="post" class="footer-newsletter">
                        <?= csrf_field() ?>
                        <label class="sr-only" for="footer-email">Tu email</label>
                        <input id="footer-email" type="email" name="email" placeholder="tu@email.com" required autocomplete="email">
                        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <button type="submit" class="btn btn--circle" aria-label="Suscribirme"><?= icon('arrow-right', 20) ?></button>
                    </form>
                </div>
            </div>
        </div>

        <div class="site-footer__wordmark" aria-hidden="true">por500<span>€</span></div>

        <div class="site-footer__bottom">
            <p>© <?= date('Y') ?> por500euros · Todos los precios incluyen IVA</p>
            <p class="site-footer__trust">
                <span><?= icon('truck', 16) ?> Envío gratis</span>
                <span><?= icon('return', 16) ?> 30 días</span>
                <span><?= icon('shield', 16) ?> Pago seguro</span>
            </p>
        </div>
    </div>
</footer>
