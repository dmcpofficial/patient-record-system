<?php
declare(strict_types=1);

require_once '../includes/auth.php';
require_once '../config.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/add_patient.php');
    exit();
}

require_csrf('../pages/add_patient.php');

$pid = strtoupper(trim((string) ($_POST['pid'] ?? '')));
$name = trim((string) ($_POST['name'] ?? ''));
$city = trim((string) ($_POST['city'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$doctorRaw = trim((string) ($_POST['doctor_id'] ?? ''));
$status = trim((string) ($_POST['status'] ?? 'admitted'));

if ($pid === '' || $name === '' || $city === '') {
    set_flash('error', 'Patient ID, full name, and city are required.');
    header('Location: ../pages/add_patient.php');
    exit();
}

if (strlen($pid) > 20 || strlen($name) > 100 || strlen($city) > 50 || strlen($phone) > 25) {
    set_flash('error', 'One or more fields exceed the allowed length.');
    header('Location: ../pages/add_patient.php');
    exit();
}

if (!in_array($status, ['admitted', 'discharged'], true)) {
    set_flash('error', 'Invalid patient status selected.');
    header('Location: ../pages/add_patient.php');
    exit();
}

$doctorId = null;
if ($doctorRaw !== '') {
    if (!ctype_digit($doctorRaw) || (int) $doctorRaw <= 0) {
        set_flash('error', 'Invalid doctor selected.');
        header('Location: ../pages/add_patient.php');
        exit();
    }
    $doctorId = (int) $doctorRaw;
}

$phoneValue = $phone !== '' ? $phone : null;

try {
    $stmt = $conn->prepare(
        'INSERT INTO patients (pid, name, city, phone, doctor_id, status) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssssis', $pid, $name, $city, $phoneValue, $doctorId, $status);
    $stmt->execute();
    $stmt->close();

    set_flash('success', "Patient {$name} ({$pid}) has been added.");
    header('Location: ../pages/patients.php');
    exit();
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
        set_flash('error', "A patient with ID \"{$pid}\" already exists. Please use a unique Patient ID.");
    } else {
        error_log('Create patient failed: ' . $e->getMessage());
        set_flash('error', 'Could not save patient record. Please check the assigned doctor and try again.');
    }
    header('Location: ../pages/add_patient.php');
    exit();
}
