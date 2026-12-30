<?php
declare(strict_types=1);

require_once '../includes/auth.php';
require_once '../config.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/patients.php');
    exit();
}

require_csrf('../pages/patients.php');

$idRaw = trim((string) ($_POST['id'] ?? ''));

if (!ctype_digit($idRaw) || (int) $idRaw <= 0) {
    set_flash('error', 'Invalid patient record ID.');
    header('Location: ../pages/patients.php');
    exit();
}

$id = (int) $idRaw;

try {
    $stmt = $conn->prepare('DELETE FROM patients WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $deleted = $stmt->affected_rows;
    $stmt->close();

    if ($deleted > 0) {
        set_flash('success', 'Patient record deleted.');
    } else {
        set_flash('warning', 'Patient record was not found.');
    }
} catch (mysqli_sql_exception $e) {
    error_log('Delete patient failed: ' . $e->getMessage());
    set_flash('error', 'Could not delete patient record.');
}

header('Location: ../pages/patients.php');
exit();
