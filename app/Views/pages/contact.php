<?php
$old = $old ?? [];
$errors = $errors ?? [];
$value = static fn (string $key): string => (string) ($old[$key] ?? '');
?>
<section class="page-hero page-hero--compact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Migas de pan">
            <a href="/">Inicio</a><span>/</span><span aria-current="page">Contacto</span>
        </nav>
        <div class="page-hero__grid">
            <div>
                <p class="eyebrow">Hablemos</p>
                <h1 class="page-title">Contacto<span class="accent-dot">.</span></h1>
            </div>
            <div class="page-hero__aside">
                <p>Dudas sobre una pieza, un envío o una devolución. Personas reales, respuestas claras.</p>
            </div>
        </div>
    </div>
</section>

<section class="contact">
    <div class="container contact__layout">
        <div class="contact__info">
            <div class="contact__block">
                <p class="eyebrow">Email</p>
                <a class="contact__email" href="mailto:<?= e(config('contact_email')) ?>"><?= e(config('contact_email')) ?></a>
                <p>Respondemos en menos de 24 h laborables. Si es sobre un pedido, incluye la referencia <em>P5-…</em> y seremos mucho más rápidos.</p>
            </div>
            <div class="contact__block">
                <p class="eyebrow">Antes de escribir</p>
                <ul class="contact__links">
                    <li><a href="/envios-devoluciones">Envíos y devoluciones <?= icon('arrow-up-right', 16) ?></a></li>
                    <li><a href="/condiciones">Condiciones de venta <?= icon('arrow-up-right', 16) ?></a></li>
                    <li><a href="/concepto">Cómo elegimos las piezas <?= icon('arrow-up-right', 16) ?></a></li>
                </ul>
            </div>
            <div class="contact__block contact__block--note">
                <p class="eyebrow">La letra pequeña, en grande</p>
                <p>No vendemos tus datos. No hacemos spam. No usamos chatbots para fingir que somos personas.</p>
            </div>
        </div>

        <div class="contact__form-wrap">
            <h2 class="contact__form-title">Escríbenos</h2>
            <form action="/contacto" method="post" class="contact__form" novalidate>
                <?= csrf_field() ?>
                <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div class="form-grid">
                    <div class="field <?= isset($errors['name']) ? 'is-invalid' : '' ?>">
                        <label for="name">Nombre *</label>
                        <input id="name" type="text" name="name" value="<?= e($value('name')) ?>" autocomplete="name" required>
                        <?php if (isset($errors['name'])): ?><p class="field__error"><?= e($errors['name']) ?></p><?php endif; ?>
                    </div>
                    <div class="field <?= isset($errors['email']) ? 'is-invalid' : '' ?>">
                        <label for="contact-email">Email *</label>
                        <input id="contact-email" type="email" name="email" value="<?= e($value('email')) ?>" autocomplete="email" required>
                        <?php if (isset($errors['email'])): ?><p class="field__error"><?= e($errors['email']) ?></p><?php endif; ?>
                    </div>
                    <div class="field field--full">
                        <label for="subject">Motivo</label>
                        <select id="subject" name="subject">
                            <option value="Pedido" <?= $value('subject') === 'Pedido' ? 'selected' : '' ?>>Un pedido</option>
                            <option value="Producto" <?= $value('subject') === 'Producto' ? 'selected' : '' ?>>Una pieza</option>
                            <option value="Devolución" <?= $value('subject') === 'Devolución' ? 'selected' : '' ?>>Una devolución</option>
                            <option value="Otro" <?= $value('subject') === 'Otro' ? 'selected' : '' ?>>Otra cosa</option>
                        </select>
                    </div>
                    <div class="field field--full <?= isset($errors['body']) ? 'is-invalid' : '' ?>">
                        <label for="body">Mensaje *</label>
                        <textarea id="body" name="body" rows="7" required placeholder="Cuéntanos…"><?= e($value('body')) ?></textarea>
                        <?php if (isset($errors['body'])): ?><p class="field__error"><?= e($errors['body']) ?></p><?php endif; ?>
                    </div>
                </div>
                <button type="submit" class="btn btn--ink">Enviar mensaje <?= icon('arrow-right', 18) ?></button>
                <p class="contact__privacy">Al enviar aceptas nuestra <a href="/privacidad">política de privacidad</a>.</p>
            </form>
        </div>
    </div>
</section>
