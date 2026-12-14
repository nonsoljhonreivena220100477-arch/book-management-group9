<?php
// Database connection (PDO). The host is "db" (the Docker service name), not localhost.
// Credentials come from environment variables loaded from .env via docker compose.

function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: 'db';
    $name = getenv('DB_NAME') ?: 'book_management';
    $user = getenv('DB_USER') ?: 'bookuser';
    $pass = getenv('DB_PASSWORD') ?: '';
    $dsn = "mysql:host=$host;dbname=$name;charset=utf8mb4";

    // MySQL may take a few seconds to accept connections on first start.
    $attempts = 0;
    while (true) {
        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            if (++$attempts >= 15) {
                http_response_code(500);
                die('Database connection failed. Is the db container running?');
            }
            sleep(2);
        }
    }
}