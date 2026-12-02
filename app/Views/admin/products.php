<header class="admin-page-head">
    <div>
        <p class="eyebrow">Catálogo</p>
        <h1>Productos <span class="admin-count"><?= count($products) ?></span></h1>
    </div>
    <div class="admin-page-head__actions">
        <a class="btn btn--ink btn--small" href="/admin/productos/nuevo"><?= icon('plus', 16) ?> Nuevo producto</a>
    </div>
</header>

<section class="admin-card">
    <?php if ($products === []): ?>
        <p class="admin-empty">No hay productos todavía. Crea el primero para empezar.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table admin-table--products">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <div class="admin-product-cell">
                                    <img src="<?= e(safe_image($product['image'])) ?>" alt="" width="52" height="65" loading="lazy">
                                    <div>
                                        <a class="admin-link" href="/admin/productos/<?= (int) $product['id'] ?>/editar"><?= e($product['name']) ?></a>
                                        <span><?= e($product['sku'] ?: 'Sin SKU') ?><?= $product['featured'] ? ' · Destacado' : '' ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><?= e($product['category_name'] ?? '—') ?></td>
                            <td><?= e(money((int) $product['price_cents'])) ?></td>
                            <td>
                                <span class="stock-pill <?= (int) $product['stock'] <= 2 ? 'is-low' : '' ?>"><?= (int) $product['stock'] ?> uds.</span>
                            </td>
                            <td>
                                <span class="status <?= $product['active'] ? 'is-done' : 'is-cancelled' ?>"><?= $product['active'] ? 'Visible' : 'Oculto' ?></span>
                            </td>
                            <td>
                                <div class="admin-row-actions">
                                    <a class="icon-btn" href="/admin/productos/<?= (int) $product['id'] ?>/editar" aria-label="Editar <?= e($product['name']) ?>"><?= icon('arrow-up-right', 16) ?></a>
                                    <form action="/admin/productos/<?= (int) $product['id'] ?>/eliminar" method="post" data-confirm="¿Eliminar «<?= e($product['name']) ?>»? Esta acción no se puede deshacer.">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="icon-btn icon-btn--danger" aria-label="Eliminar <?= e($product['name']) ?>"><?= icon('trash', 16) ?></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<p class="admin-hint">Los productos ocultos no aparecen en la tienda, pero conservan su historial de pedidos.</p>
