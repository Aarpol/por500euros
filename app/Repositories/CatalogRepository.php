<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class CatalogRepository
{
    public function featured(int $limit = 3): array
    {
        $stmt = db()->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.active = 1 AND p.featured = 1
             ORDER BY p.created_at DESC
             LIMIT ' . max(1, $limit)
        );
        $stmt->execute();

        return array_map([$this, 'normalise'], $stmt->fetchAll());
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(?int $categoryId = null, string $search = '', string $sort = 'destacados'): array
    {
        $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.active = 1';
        $params = [];

        if ($categoryId !== null) {
            $sql .= ' AND p.category_id = ?';
            $params[] = $categoryId;
        }

        if ($search !== '') {
            $sql .= ' AND (p.name LIKE ? OR p.tagline LIKE ? OR p.description LIKE ?)';
            $term = '%' . $search . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        $sql .= match ($sort) {
            'precio-asc' => ' ORDER BY p.price_cents ASC, p.name ASC',
            'precio-desc' => ' ORDER BY p.price_cents DESC, p.name ASC',
            'nuevos' => ' ORDER BY p.created_at DESC',
            'nombre' => ' ORDER BY p.name ASC',
            default => ' ORDER BY p.featured DESC, p.created_at DESC',
        };

        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        return array_map([$this, 'normalise'], $stmt->fetchAll());
    }

    public function findBySlug(string $slug, bool $activeOnly = true): ?array
    {
        $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.slug = ?';
        if ($activeOnly) {
            $sql .= ' AND p.active = 1';
        }
        $sql .= ' LIMIT 1';

        $stmt = db()->prepare($sql);
        $stmt->execute([$slug]);
        $row = $stmt->fetch();

        return $row ? $this->normalise($row) : null;
    }

    public function findById(int $id, bool $activeOnly = false): ?array
    {
        $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.id = ?';
        if ($activeOnly) {
            $sql .= ' AND p.active = 1';
        }
        $sql .= ' LIMIT 1';

        $stmt = db()->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? $this->normalise($row) : null;
    }

    public function related(int $categoryId, int $excludeId, int $limit = 3): array
    {
        $stmt = db()->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.active = 1 AND p.category_id = ? AND p.id <> ?
             ORDER BY p.featured DESC, p.created_at DESC
             LIMIT ' . max(1, $limit)
        );
        $stmt->execute([$categoryId, $excludeId]);

        return array_map([$this, 'normalise'], $stmt->fetchAll());
    }

    public function categoriesWithCount(): array
    {
        $stmt = db()->query(
            'SELECT c.id, c.name, c.slug, c.description, c.position, COUNT(p.id) AS product_count
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id AND p.active = 1
             GROUP BY c.id, c.name, c.slug, c.description, c.position
             ORDER BY c.position ASC, c.name ASC'
        );

        return array_map(static function (array $row): array {
            $row['product_count'] = (int) $row['product_count'];

            return $row;
        }, $stmt->fetchAll());
    }

    public function categories(): array
    {
        return db()->query('SELECT * FROM categories ORDER BY position ASC, name ASC')->fetchAll();
    }

    public function categoryBySlug(string $slug): ?array
    {
        $stmt = db()->prepare('SELECT * FROM categories WHERE slug = ? LIMIT 1');
        $stmt->execute([$slug]);

        return $stmt->fetch() ?: null;
    }

    public function allForAdmin(): array
    {
        $stmt = db()->query(
            'SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             ORDER BY p.active DESC, p.created_at DESC'
        );

        return array_map([$this, 'normalise'], $stmt->fetchAll());
    }

    public function create(array $data): int
    {
        $stmt = db()->prepare(
            'INSERT INTO products
                (category_id, name, slug, tagline, description, details, price_cents, compare_at_cents,
                 stock, sku, image, gallery, featured, active, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['category_id'],
            $data['name'],
            $data['slug'],
            $data['tagline'],
            $data['description'],
            $data['details'],
            $data['price_cents'],
            $data['compare_at_cents'],
            $data['stock'],
            $data['sku'],
            $data['image'],
            $data['gallery'],
            $data['featured'],
            $data['active'],
            $data['created_at'],
            $data['created_at'],
        ]);

        return (int) db()->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = db()->prepare(
            'UPDATE products SET
                category_id = ?, name = ?, slug = ?, tagline = ?, description = ?, details = ?,
                price_cents = ?, compare_at_cents = ?, stock = ?, sku = ?, image = ?, gallery = ?,
                featured = ?, active = ?, updated_at = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['category_id'],
            $data['name'],
            $data['slug'],
            $data['tagline'],
            $data['description'],
            $data['details'],
            $data['price_cents'],
            $data['compare_at_cents'],
            $data['stock'],
            $data['sku'],
            $data['image'],
            $data['gallery'],
            $data['featured'],
            $data['active'],
            date('Y-m-d H:i:s'),
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = db()->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE slug = ?';
        $params = [$slug];
        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function lowStock(int $threshold = 2): array
    {
        $stmt = db()->prepare(
            'SELECT id, name, stock, image, slug FROM products
             WHERE active = 1 AND stock <= ?
             ORDER BY stock ASC, name ASC'
        );
        $stmt->execute([$threshold]);

        return $stmt->fetchAll();
    }

    public function countActive(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM products WHERE active = 1')->fetchColumn();
    }

    private function normalise(array $row): array
    {
        $row['id'] = (int) $row['id'];
        $row['category_id'] = $row['category_id'] !== null ? (int) $row['category_id'] : null;
        $row['price_cents'] = (int) $row['price_cents'];
        $row['compare_at_cents'] = $row['compare_at_cents'] !== null ? (int) $row['compare_at_cents'] : null;
        $row['stock'] = (int) $row['stock'];
        $row['featured'] = (bool) $row['featured'];
        $row['active'] = (bool) $row['active'];

        $gallery = json_decode((string) ($row['gallery'] ?? '[]'), true);
        $row['gallery'] = is_array($gallery) ? array_values(array_filter($gallery)) : [];

        $details = json_decode((string) ($row['details'] ?? '[]'), true);
        if (!is_array($details)) {
            $details = preg_split('/\r\n|\r|\n/', (string) ($row['details'] ?? '')) ?: [];
        }
        $row['details'] = array_values(array_filter(array_map('trim', $details)));

        return $row;
    }
}
