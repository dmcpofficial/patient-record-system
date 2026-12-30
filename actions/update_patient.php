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
$name = trim((string) ($_POST['name'] ?? ''));
$city = trim((string) ($_POST['city'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$doctorRaw = trim((string) ($_POST['doctor_id'] ?? ''));
$status = trim((string) ($_POST['status'] ?? 'admitted'));

if (!ctype_digit($idRaw) || (int) $idRaw <= 0) {
    set_flash('error', 'Invalid patient record ID.');
    header('Location: ../pages/patients.php');
    exit();
}

$id = (int) $idRaw;

if ($name === '' || $city === '') {
    set_flash('error', 'Full name and city are required.');
    header('Location: ../pages/edit_patient.php?id=' . $id);
    exit();
}

if (strlen($name) > 100 || strlen($city) > 50 || strlen($phone) > 25) {
    set_flash('error', 'One or more fields exceed the allowed length.');
    header('Location: ../pages/edit_patient.php?id=' . $id);
    exit();
}

if (!in_array($status, ['admitted', 'discharged'], true)) {
    set_flash('error', 'Invalid patient status selected.');
    header('Location: ../pages/edit_patient.php?id=' . $id);
    exit();
}

$doctorId = null;
if ($doctorRaw !== '') {
    if (!ctype_digit($doctorRaw) || (int) $doctorRaw <= 0) {
        set_flash('error', 'Invalid doctor selected.');
        header('Location: ../pages/edit_patient.php?id=' . $id);
        exit();
    }
    $doctorId = (int) $doctorRaw;
}

$phoneValue = $phone !== '' ? $phone : null;

try {
    $stmt = $conn->prepare(
        'UPDATE patients SET name = ?, city = ?, phone = ?, doctor_id = ?, status = ? WHERE id = ?'
    );
    $stmt->bind_param('sssisi', $name, $city, $phoneValue, $doctorId, $status, $id);
    $stmt->execute();
    $stmt->close();

    set_flash('success', "Patient record for {$name} was updated.");
    header('Location: ../pages/patients.php');
    exit();
} catch (mysqli_sql_exception $e) {
    error_log('Update patient failed: ' . $e->getMessage());
    set_flash('error', 'Could not update patient record. Please try again.');
    header('Location: ../pages/edit_patient.php?id=' . $id);
    exit();
}
