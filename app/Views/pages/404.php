<?php
$code = $code ?? '404';
$heading = $code === '419' ? 'Sesión caducada' : 'Esta página no existe';
?>
<section class="error-page">
    <div class="container error-page__inner">
        <p class="error-page__code" aria-hidden="true"><?= e($code) ?></p>
        <div class="error-page__text">
            <p class="eyebrow">Error <?= e($code) ?></p>
            <h1><?= e($heading) ?><span class="accent-dot">.</span></h1>
            <p><?= e($message ?? 'Puede que el enlace haya cambiado o que la pieza ya no esté con nosotros. Tenemos seis objetos esperándote.') ?></p>
            <div class="error-page__actions">
                <a class="btn btn--ink" href="/tienda">Ver la colección <?= icon('arrow-right', 18) ?></a>
                <a class="btn btn--outline" href="/">Volver al inicio</a>
            </div>
        </div>
    </div>
</section>
