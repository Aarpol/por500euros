<?php
$isEdit = $product !== null;
$old = $old ?? [];
$errors = $errors ?? [];
$hasOld = $old !== [];
$val = static function (string $key, mixed $fallback = '') use ($old, $hasOld): mixed {
    if ($hasOld && array_key_exists($key, $old)) {
        return $old[$key];
    }

    return $fallback;
};
$priceDisplay = $hasOld
    ? (string) ($old['price'] ?? '')
    : ($isEdit ? number_format($product['price_cents'] / 100, 2, ',', '') : '500,00');
$compareDisplay = $hasOld
    ? (string) ($old['compare_at'] ?? '')
    : ($isEdit && $product['compare_at_cents'] ? number_format($product['compare_at_cents'] / 100, 2, ',', '') : '');
$currentImage = $val('image', $isEdit ? $product['image'] : '');
$featuredChecked = $hasOld ? (($old['featured'] ?? '') === '1') : ($isEdit ? $product['featured'] : false);
$activeChecked = $hasOld ? (($old['active'] ?? '') === '1') : ($isEdit ? $product['active'] : true);
?>
<header class="admin-page-head">
    <div>
        <a class="admin-back" href="/admin/productos"><?= icon('arrow-left', 16) ?> Productos</a>
        <h1><?= $isEdit ? 'Editar producto' : 'Nuevo producto' ?></h1>
    </div>
    <?php if ($isEdit): ?>
        <a class="btn btn--outline btn--small" href="/producto/<?= e($product['slug']) ?>" target="_blank" rel="noopener">Ver en tienda <?= icon('arrow-up-right', 14) ?></a>
    <?php endif; ?>
</header>

<form action="/admin/productos/guardar" method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $isEdit ? (int) $product['id'] : 0 ?>">

    <div class="admin-form__layout">
        <div class="admin-form__main">
            <section class="admin-card">
                <h2 class="admin-card__title">Información</h2>
                <div class="field <?= isset($errors['name']) ? 'is-invalid' : '' ?>">
                    <label for="name">Nombre *</label>
                    <input id="name" type="text" name="name" value="<?= e($val('name', $isEdit ? $product['name'] : '')) ?>" required>
                    <?php if (isset($errors['name'])): ?><p class="field__error"><?= e($errors['name']) ?></p><?php endif; ?>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="slug">URL amigable</label>
                        <input id="slug" type="text" name="slug" value="<?= e($val('slug', $isEdit ? $product['slug'] : '')) ?>" placeholder="se-genera-solo">
                        <p class="field__hint">Solo minúsculas, números y guiones.</p>
                    </div>
                    <div class="field">
                        <label for="sku">SKU</label>
                        <input id="sku" type="text" name="sku" value="<?= e($val('sku', $isEdit ? $product['sku'] : '')) ?>" placeholder="P5-AUD-01">
                    </div>
                </div>

                <div class="field">
                    <label for="tagline">Frase corta</label>
                    <input id="tagline" type="text" name="tagline" value="<?= e($val('tagline', $isEdit ? $product['tagline'] : '')) ?>" placeholder="Una línea que lo resuma." maxlength="200">
                </div>

                <div class="field">
                    <label for="description">Descripción</label>
                    <textarea id="description" name="description" rows="6"><?= e($val('description', $isEdit ? $product['description'] : '')) ?></textarea>
                </div>

                <div class="field">
                    <label for="details">Detalles técnicos</label>
                    <textarea id="details" name="details" rows="6" placeholder="Un detalle por línea"><?= e($val('details', $isEdit ? implode("\n", $product['details']) : '')) ?></textarea>
                    <p class="field__hint">Un detalle por línea. Se muestran como lista en la ficha.</p>
                </div>

                <div class="field">
                    <label for="gallery">Galería adicional</label>
                    <textarea id="gallery" name="gallery" rows="3" placeholder="Una URL de imagen por línea"><?= e($val('gallery', $isEdit ? implode("\n", $product['gallery']) : '')) ?></textarea>
                    <p class="field__hint">Opcional. URLs o rutas como <code>/uploads/products/foto.jpg</code>.</p>
                </div>
            </section>
        </div>

        <aside class="admin-form__side">
            <section class="admin-card">
                <h2 class="admin-card__title">Publicación</h2>
                <div class="field <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>">
                    <label for="category_id">Categoría *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Selecciona…</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= (int) $val('category_id', $isEdit ? $product['category_id'] : 0) === (int) $category['id'] ? 'selected' : '' ?>>
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category_id'])): ?><p class="field__error"><?= e($errors['category_id']) ?></p><?php endif; ?>
                </div>

                <div class="form-grid form-grid--2">
                    <div class="field <?= isset($errors['price']) ? 'is-invalid' : '' ?>">
                        <label for="price">Precio (€) *</label>
                        <input id="price" type="text" name="price" value="<?= e($priceDisplay) ?>" inputmode="decimal" required>
                        <?php if (isset($errors['price'])): ?><p class="field__error"><?= e($errors['price']) ?></p><?php endif; ?>
                    </div>
                    <div class="field">
                        <label for="compare_at">Precio anterior (€)</label>
                        <input id="compare_at" type="text" name="compare_at" value="<?= e($compareDisplay) ?>" inputmode="decimal">
                    </div>
                </div>

                <div class="field <?= isset($errors['stock']) ? 'is-invalid' : '' ?>">
                    <label for="stock">Stock *</label>
                    <input id="stock" type="number" name="stock" value="<?= e($val('stock', $isEdit ? $product['stock'] : 0)) ?>" min="0" required>
                    <?php if (isset($errors['stock'])): ?><p class="field__error"><?= e($errors['stock']) ?></p><?php endif; ?>
                </div>

                <label class="switch">
                    <input type="checkbox" name="featured" value="1" <?= $featuredChecked ? 'checked' : '' ?>>
                    <span class="switch__track" aria-hidden="true"></span>
                    <span>Destacar en la home</span>
                </label>
                <label class="switch">
                    <input type="checkbox" name="active" value="1" <?= $activeChecked ? 'checked' : '' ?>>
                    <span class="switch__track" aria-hidden="true"></span>
                    <span>Visible en la tienda</span>
                </label>
            </section>

            <section class="admin-card">
                <h2 class="admin-card__title">Imagen principal</h2>
                <?php if ($currentImage): ?>
                    <div class="admin-image-preview">
                        <img src="<?= e(safe_image((string) $currentImage)) ?>" alt="Imagen actual">
                    </div>
                <?php endif; ?>
                <div class="field">
                    <label for="image_file">Subir imagen</label>
                    <input id="image_file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/avif">
                    <p class="field__hint">JPG, PNG, WebP o AVIF. Máximo 5 MB.</p>
                    <?php if (isset($errors['image_file'])): ?><p class="field__error"><?= e($errors['image_file']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="image">O usar una URL / ruta</label>
                    <input id="image" type="text" name="image" value="<?= e((string) $currentImage) ?>" placeholder="/assets/img/products/…">
                </div>
                <?php if ($currentImage): ?>
                    <label class="checkbox checkbox--danger">
                        <input type="checkbox" name="remove_image" value="1">
                        <span>Quitar la imagen actual</span>
                    </label>
                <?php endif; ?>
            </section>

            <div class="admin-form__actions">
                <button type="submit" class="btn btn--ink btn--block"><?= $isEdit ? 'Guardar cambios' : 'Crear producto' ?> <?= icon('arrow-right', 18) ?></button>
                <a class="btn btn--ghost btn--block" href="/admin/productos">Cancelar</a>
            </div>
        </aside>
    </div>
</form>

<?php if ($isEdit): ?>
    <form action="/admin/productos/<?= (int) $product['id'] ?>/eliminar" method="post" class="admin-delete-form" data-confirm="¿Eliminar «<?= e($product['name']) ?>» definitivamente?">
        <?= csrf_field() ?>
        <button type="submit" class="link-muted"><?= icon('trash', 16) ?> Eliminar este producto</button>
    </form>
<?php endif; ?>
