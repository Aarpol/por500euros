<?php
$errors = $errors ?? [];
?>
<header class="admin-page-head">
    <div>
        <p class="eyebrow">Seguridad</p>
        <h1>Mi cuenta</h1>
    </div>
</header>

<div class="admin-account-grid">
    <section class="admin-card">
        <h2 class="admin-card__title">Datos de acceso</h2>
        <div class="admin-account-data">
            <div><span>Nombre</span><strong><?= e($admin['name']) ?></strong></div>
            <div><span>Email</span><strong><?= e($admin['email']) ?></strong></div>
            <div><span>Último acceso</span><strong><?= $admin['last_login_at'] ? e(date('d/m/Y H:i', strtotime($admin['last_login_at']))) : '—' ?></strong></div>
        </div>
    </section>

    <section class="admin-card">
        <h2 class="admin-card__title">Cambiar contraseña</h2>
        <?php if ((int) $admin['must_change_password'] === 1): ?>
            <div class="admin-banner admin-banner--inline">
                <?= icon('lock', 18) ?>
                <p>Estás usando la contraseña inicial. Cámbiala para continuar con seguridad.</p>
            </div>
        <?php endif; ?>

        <form action="/admin/cuenta" method="post" class="admin-password-form">
            <?= csrf_field() ?>
            <div class="field <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>">
                <label for="current_password">Contraseña actual</label>
                <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>
                <?php if (isset($errors['current_password'])): ?><p class="field__error"><?= e($errors['current_password']) ?></p><?php endif; ?>
            </div>
            <div class="form-grid form-grid--2">
                <div class="field <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>">
                    <label for="new_password">Nueva contraseña</label>
                    <input id="new_password" type="password" name="new_password" autocomplete="new-password" minlength="10" required>
                    <?php if (isset($errors['new_password'])): ?><p class="field__error"><?= e($errors['new_password']) ?></p><?php endif; ?>
                </div>
                <div class="field <?= isset($errors['new_password_confirm']) ? 'is-invalid' : '' ?>">
                    <label for="new_password_confirm">Repite la contraseña</label>
                    <input id="new_password_confirm" type="password" name="new_password_confirm" autocomplete="new-password" minlength="10" required>
                    <?php if (isset($errors['new_password_confirm'])): ?><p class="field__error"><?= e($errors['new_password_confirm']) ?></p><?php endif; ?>
                </div>
            </div>
            <p class="field__hint">Mínimo 10 caracteres. Usa una contraseña única que no uses en otros sitios.</p>
            <button type="submit" class="btn btn--ink">Guardar contraseña <?= icon('arrow-right', 18) ?></button>
        </form>
    </section>

    <section class="admin-card admin-card--tip">
        <h2 class="admin-card__title">Buenas prácticas</h2>
        <ul class="admin-tips">
            <li>Cambia la contraseña inicial el primer día.</li>
            <li>No compartas el acceso al panel por email ni por mensajería.</li>
            <li>Activa HTTPS en IONOS y mantén el certificado renovado.</li>
            <li>Haz copias de seguridad de la base de datos cada semana.</li>
            <li>Cierra sesión cuando termines, sobre todo en ordenadores compartidos.</li>
        </ul>
    </section>
</div>
