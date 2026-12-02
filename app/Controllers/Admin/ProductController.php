<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Repositories\CatalogRepository;
use RuntimeException;

final class ProductController
{
    public function index(): void
    {
        require_admin();
        $catalog = new CatalogRepository();

        view('admin/products', [
            'title' => 'Productos — por500euros',
            'products' => $catalog->allForAdmin(),
        ]);
    }

    public function create(): void
    {
        require_admin();
        $catalog = new CatalogRepository();

        view('admin/product-form', [
            'title' => 'Nuevo producto — por500euros',
            'product' => null,
            'categories' => $catalog->categories(),
        ]);
    }

    public function edit(string $id): void
    {
        require_admin();
        $catalog = new CatalogRepository();
        $product = $catalog->findById((int) $id);

        if ($product === null) {
            http_response_code(404);
            view('pages/404', ['title' => 'Producto no encontrado']);
            return;
        }

        view('admin/product-form', [
            'title' => 'Editar ' . $product['name'] . ' — por500euros',
            'product' => $product,
            'categories' => $catalog->categories(),
        ]);
    }

    public function save(): void
    {
        require_admin();
        $catalog = new CatalogRepository();

        $id = (int) input('id', 0);
        $existing = $id > 0 ? $catalog->findById($id) : null;
        if ($id > 0 && $existing === null) {
            flash('error', 'El producto no existe.');
            redirect('/admin/productos');
        }

        $name = (string) input('name');
        $slugInput = (string) input('slug');
        $priceInput = (string) input('price');
        $stock = (int) input('stock', 0);
        $categoryId = (int) input('category_id', 0);
        $validCategory = false;
        foreach ($catalog->categories() as $category) {
            if ((int) $category['id'] === $categoryId) {
                $validCategory = true;
                break;
            }
        }

        $errors = [];
        if (mb_strlen($name) < 2) {
            $errors['name'] = 'El nombre es obligatorio.';
        }

        $priceCents = $this->parsePrice($priceInput);
        if ($priceCents <= 0) {
            $errors['price'] = 'Indica un precio válido en euros.';
        }
        if ($stock < 0) {
            $errors['stock'] = 'El stock no puede ser negativo.';
        }
        if (!$validCategory) {
            $errors['category_id'] = 'Elige una categoría.';
        }

        $image = $existing['image'] ?? null;
        $imageInput = (string) input('image');
        if ($imageInput !== '') {
            $image = $imageInput;
        }
        if ((string) input('remove_image') === '1') {
            $image = null;
        }

        try {
            if ($errors === []) {
                $uploaded = $this->handleUpload();
                if ($uploaded !== null) {
                    $image = $uploaded;
                }
            }
        } catch (RuntimeException $e) {
            $errors['image_file'] = $e->getMessage();
        }

        if ($errors !== []) {
            set_errors($errors, $_POST);
            flash('error', 'Revisa los campos marcados.');
            redirect($id > 0 ? '/admin/productos/' . $id . '/editar' : '/admin/productos/nuevo');
        }

        $slug = slugify($slugInput !== '' ? $slugInput : $name);
        $baseSlug = $slug;
        $suffix = 2;
        while ($catalog->slugExists($slug, $id > 0 ? $id : null)) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        $details = preg_split('/\r\n|\r|\n/', (string) input('details')) ?: [];
        $details = array_values(array_filter(array_map('trim', $details)));

        $gallery = preg_split('/\r\n|\r|\n/', (string) input('gallery')) ?: [];
        $gallery = array_values(array_filter(array_map('trim', $gallery)));

        $compareAt = $this->parsePrice((string) input('compare_at'));

        $data = [
            'category_id' => $categoryId,
            'name' => $name,
            'slug' => $slug,
            'tagline' => (string) input('tagline'),
            'description' => (string) input('description'),
            'details' => json_encode($details, JSON_UNESCAPED_UNICODE),
            'price_cents' => $priceCents,
            'compare_at_cents' => $compareAt > 0 ? $compareAt : null,
            'stock' => $stock,
            'sku' => (string) input('sku'),
            'image' => $image,
            'gallery' => json_encode($gallery, JSON_UNESCAPED_UNICODE),
            'featured' => (string) input('featured') === '1' ? 1 : 0,
            'active' => (string) input('active') === '1' ? 1 : 0,
            'created_at' => $existing['created_at'] ?? date('Y-m-d H:i:s'),
        ];

        if ($id > 0) {
            $catalog->update($id, $data);
            flash('success', 'Producto actualizado.');
        } else {
            $catalog->create($data);
            flash('success', 'Producto creado.');
        }

        redirect('/admin/productos');
    }

    public function delete(string $id): void
    {
        require_admin();
        $catalog = new CatalogRepository();
        $product = $catalog->findById((int) $id);

        if ($product === null) {
            flash('error', 'El producto no existe.');
            redirect('/admin/productos');
        }

        $catalog->delete((int) $id);
        flash('success', 'Producto eliminado. Los pedidos existentes conservan su copia.');
        redirect('/admin/productos');
    }

    private function parsePrice(string $value): int
    {
        $value = trim(str_replace(['€', ' '], '', $value));
        if ($value === '') {
            return 0;
        }
        if (str_contains($value, ',') && str_contains($value, '.')) {
            $value = str_replace('.', '', $value);
        }
        $value = str_replace(',', '.', $value);

        return (int) round((float) $value * 100);
    }

    private function handleUpload(): ?string
    {
        if (!isset($_FILES['image_file']) || ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES['image_file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('No se pudo subir la imagen. Inténtalo de nuevo.');
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException('La imagen no puede superar 5 MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/avif' => 'avif',
        ];
        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Formato no permitido. Usa JPG, PNG, WebP o AVIF.');
        }
        if (@getimagesize($file['tmp_name']) === false) {
            throw new RuntimeException('El archivo no parece una imagen válida.');
        }

        $dir = PUBLIC_PATH . '/uploads/products';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $name = 'producto-' . date('Ymd') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
            throw new RuntimeException('No se pudo guardar la imagen en el servidor.');
        }

        return '/uploads/products/' . $name;
    }
}
