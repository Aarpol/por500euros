<?php

declare(strict_types=1);

namespace App\Repositories;

use PDOException;

final class AdminRepository
{
    public function findByEmail(string $email): ?array
    {
        $stmt = db()->prepare('SELECT * FROM admin_users WHERE email = ? LIMIT 1');
        $stmt->execute([mb_strtolower($email)]);

        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM admin_users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function touchLogin(int $id): void
    {
        $stmt = db()->prepare('UPDATE admin_users SET last_login_at = ? WHERE id = ?');
        $stmt->execute([date('Y-m-d H:i:s'), $id]);
    }

    public function updatePassword(int $id, string $hash): void
    {
        $stmt = db()->prepare(
            'UPDATE admin_users SET password_hash = ?, must_change_password = 0 WHERE id = ?'
        );
        $stmt->execute([$hash, $id]);
    }

    public function subscribe(string $email): bool
    {
        try {
            $stmt = db()->prepare('INSERT INTO newsletter_subscribers (email, created_at) VALUES (?, ?)');
            $stmt->execute([mb_strtolower($email), date('Y-m-d H:i:s')]);

            return true;
        } catch (PDOException) {
            return false;
        }
    }

    public function subscribers(): array
    {
        return db()->query(
            'SELECT * FROM newsletter_subscribers ORDER BY created_at DESC LIMIT 500'
        )->fetchAll();
    }

    public function subscriberCount(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM newsletter_subscribers')->fetchColumn();
    }

    public function createMessage(array $data): void
    {
        $stmt = db()->prepare(
            'INSERT INTO messages (name, email, subject, body, is_read, created_at)
             VALUES (?, ?, ?, ?, 0, ?)'
        );
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['subject'],
            $data['body'],
            date('Y-m-d H:i:s'),
        ]);
    }

    public function messages(): array
    {
        return db()->query('SELECT * FROM messages ORDER BY is_read ASC, created_at DESC LIMIT 300')->fetchAll();
    }

    public function unreadMessageCount(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
    }

    public function markMessageRead(int $id, bool $read = true): void
    {
        $stmt = db()->prepare('UPDATE messages SET is_read = ? WHERE id = ?');
        $stmt->execute([$read ? 1 : 0, $id]);
    }

    public function deleteMessage(int $id): void
    {
        $stmt = db()->prepare('DELETE FROM messages WHERE id = ?');
        $stmt->execute([$id]);
    }
}
