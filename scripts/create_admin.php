<?php
declare(strict_types=1);

/**
 * CLI utility to create a new staff user or update an existing user's password
 * using PHP's password_hash(PASSWORD_DEFAULT).
 *
 * Usage:
 *   php scripts/create_admin.php <username> <password>
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.');
}

if ($argc < 3) {
    fwrite(STDERR, "Usage: php scripts/create_admin.php <username> <password>\n");
    exit(1);
}

$username = trim($argv[1]);
$password = $argv[2];

if ($username === '' || strlen($username) > 50) {
    fwrite(STDERR, "Error: Username must be between 1 and 50 characters.\n");
    exit(1);
}

if (strlen($password) < 8) {
    fwrite(STDERR, "Error: Password must be at least 8 characters long.\n");
    exit(1);
}

require_once __DIR__ . '/../config.php';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    'INSERT INTO users (username, password) VALUES (?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password)'
);
$stmt->bind_param('ss', $username, $hash);
$stmt->execute();
$stmt->close();

fwrite(STDOUT, "User \"{$username}\" saved with a secure password hash.\n");
