<?php
declare(strict_types=1);

require_once '../includes/auth.php';
require_once '../config.php';

require_login_json();

$patientRow = $conn->query(
    "SELECT COUNT(*) AS total, SUM(status = 'admitted') AS admitted, SUM(status = 'discharged') AS discharged FROM patients"
)->fetch_assoc();

$doctorRow = $conn->query(
    "SELECT COUNT(*) AS total, SUM(status = 'active') AS active FROM doctors"
)->fetch_assoc();

$data = [
    'patients' => (int) ($patientRow['total'] ?? 0),
    'admitted' => (int) ($patientRow['admitted'] ?? 0),
    'discharged' => (int) ($patientRow['discharged'] ?? 0),
    'doctors' => (int) ($doctorRow['total'] ?? 0),
    'active_doctors' => (int) ($doctorRow['active'] ?? 0),
    'updated_at' => gmdate('c'),
];

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode($data, JSON_THROW_ON_ERROR);
