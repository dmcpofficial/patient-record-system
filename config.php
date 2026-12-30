<?php
declare(strict_types=1);

/**
 * Database configuration.
 *
 * Reads settings from environment variables or an optional local `.env` file,
 * falling back to standard localhost defaults (XAMPP / Laragon / WAMP).
 */

$envFile = __DIR__ . '/.env';
if (is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines !== false) {
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                continue;
            }
            [$key, $val] = explode('=', $trimmed, 2);
            $key = trim($key);
            $val = trim($val, " \t\n\r\0\x0B\"'");
            if ($key !== '' && getenv($key) === false) {
                putenv("{$key}={$val}");
                $_ENV[$key] = $val;
            }
        }
    }
}

$dbHost = getenv('DB_HOST') !== false ? (string) getenv('DB_HOST') : 'localhost';
$dbUser = getenv('DB_USER') !== false ? (string) getenv('DB_USER') : 'root';
$dbPass = getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '';
$dbName = getenv('DB_NAME') !== false ? (string) getenv('DB_NAME') : 'hospital_db';
$dbPort = getenv('DB_PORT') !== false ? (int) getenv('DB_PORT') : 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('Unable to connect to the database. Please verify your database server is running and that database.sql has been imported.');
}
