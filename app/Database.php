<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $driver = (string) env('DB_DRIVER', 'mysql');
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        if ($driver === 'sqlite') {
            $path = (string) env('DB_SQLITE_PATH', 'storage/database.sqlite');
            if (!str_starts_with($path, '/')) {
                $path = ROOT_PATH . '/' . ltrim($path, '/');
            }

            $directory = dirname($path);
            if (!is_dir($directory)) {
                @mkdir($directory, 0775, true);
            }

            try {
                self::$connection = new PDO('sqlite:' . $path, null, null, $options);
                self::$connection->exec('PRAGMA foreign_keys = ON');
                self::$connection->exec('PRAGMA journal_mode = WAL');
                self::$connection->exec('PRAGMA busy_timeout = 5000');
            } catch (PDOException $e) {
                throw new RuntimeException('No se pudo abrir la base de datos SQLite: ' . $e->getMessage(), 0, $e);
            }

            return self::$connection;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            (string) env('DB_HOST', 'localhost'),
            (string) env('DB_PORT', '3306'),
            (string) env('DB_NAME', 'por500')
        );

        try {
            self::$connection = new PDO(
                $dsn,
                (string) env('DB_USER', 'root'),
                (string) env('DB_PASS', ''),
                $options
            );
        } catch (PDOException $e) {
            throw new RuntimeException('No se pudo conectar con MySQL. Revisa las credenciales del archivo .env.', 0, $e);
        }

        return self::$connection;
    }
}
