<?php
declare(strict_types=1);

/**
 * Return the shared PDO connection, creating it only on first use.
 * XAMPP defaults are used unless DB_HOST, DB_NAME, DB_USER, and DB_PASSWORD
 * are set in the environment.
 */
function getPDOConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $database = getenv('DB_NAME') ?: 'foodreserve_db';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD');
    $password = $password === false ? '' : $password;
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $database);

    try {
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        error_log('FoodReserve database connection failed: ' . $exception->getMessage());
        throw new RuntimeException(
            'Could not connect to the FoodReserve database. Check that MySQL is running and the database settings are correct.',
            0,
            $exception
        );
    }

    return $pdo;
}
