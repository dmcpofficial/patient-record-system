<?php
declare(strict_types=1);

require_once '../includes/auth.php';
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

require_csrf('../index.php');

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    set_flash('error', 'Please enter both username and password.');
    header('Location: ../index.php');
    exit();
}

$stmt = $conn->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$authenticated = false;
$needsHashUpgrade = false;

if ($user !== null) {
    $storedPassword = (string) $user['password'];
    $hashInfo = password_get_info($storedPassword);

    if ($hashInfo['algo'] !== null) {
        if (password_verify($password, $storedPassword)) {
            $authenticated = true;
            if (password_needs_rehash($storedPassword, PASSWORD_DEFAULT)) {
                $needsHashUpgrade = true;
            }
        }
    } elseif (hash_equals($storedPassword, $password)) {
        // Legacy plaintext seed row: authenticate and upgrade immediately to a secure hash
        $authenticated = true;
        $needsHashUpgrade = true;
    }
}

if (!$authenticated || $user === null) {
    set_flash('error', 'Invalid username or password.');
    header('Location: ../index.php');
    exit();
}

if ($needsHashUpgrade) {
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $updateStmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
    $userId = (int) $user['id'];
    $updateStmt->bind_param('si', $newHash, $userId);
    $updateStmt->execute();
    $updateStmt->close();
}

session_regenerate_id(true);
$_SESSION['logged_in'] = true;
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['username'] = (string) $user['username'];
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

set_flash('success', 'Welcome back, ' . (string) $user['username'] . '!');
header('Location: ../pages/dashboard.php');
exit();
