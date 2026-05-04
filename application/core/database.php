<?php

class Database {
    private static ?PDO $connection = null;

    public static function connection(): PDO {
        if (self::$connection === null) {
            if (!in_array('pgsql', PDO::getAvailableDrivers(), true)) {
                throw new RuntimeException('Не найден драйвер PDO PostgreSQL. Установите и включите расширение pdo_pgsql.');
            }

            $host = getenv('DB_HOST') ?: '127.0.0.1';
            $port = getenv('DB_PORT') ?: '5432';
            $database = getenv('DB_NAME') ?: 'project_output';
            $user = getenv('DB_USER') ?: 'postgres';
            $password = getenv('DB_PASSWORD') ?: 'postgres';
            $dsn = "pgsql:host={$host};port={$port};dbname={$database}";

            try {
                self::$connection = new PDO($dsn, $user, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                throw new RuntimeException('Не удалось подключиться к PostgreSQL. Проверьте DB_HOST, DB_PORT, DB_NAME, DB_USER и DB_PASSWORD.');
            }
        }

        return self::$connection;
    }
}
