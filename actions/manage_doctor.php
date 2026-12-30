<?php
declare(strict_types=1);

require_once '../includes/auth.php';
require_once '../config.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/doctors.php');
    exit();
}

require_csrf('../pages/doctors.php');

$action = trim((string) ($_POST['action'] ?? ''));

try {
    if ($action === 'create') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $specialization = trim((string) ($_POST['specialization'] ?? 'General Medicine'));
        $status = trim((string) ($_POST['status'] ?? 'active'));

        if ($specialization === '') {
            $specialization = 'General Medicine';
        }

        if ($name === '') {
            set_flash('error', 'Doctor name is required.');
            header('Location: ../pages/doctors.php');
            exit();
        }

        if (strlen($name) > 100 || strlen($specialization) > 100) {
            set_flash('error', 'Doctor name or specialization is too long.');
            header('Location: ../pages/doctors.php');
            exit();
        }

        if (!in_array($status, ['active', 'inactive'], true)) {
            set_flash('error', 'Invalid doctor status selected.');
            header('Location: ../pages/doctors.php');
            exit();
        }

        $stmt = $conn->prepare('INSERT INTO doctors (name, specialization, status) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $specialization, $status);
        $stmt->execute();
        $stmt->close();

        set_flash('success', "Doctor {$name} has been added.");
    } elseif ($action === 'toggle_status') {
        $idRaw = trim((string) ($_POST['id'] ?? ''));
        if (!ctype_digit($idRaw) || (int) $idRaw <= 0) {
            set_flash('error', 'Invalid doctor ID.');
            header('Location: ../pages/doctors.php');
            exit();
        }
        $id = (int) $idRaw;

        $stmt = $conn->prepare(
            "UPDATE doctors SET status = IF(status = 'active', 'inactive', 'active') WHERE id = ?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();

        set_flash('success', 'Doctor availability status updated.');
    } elseif ($action === 'delete') {
        $idRaw = trim((string) ($_POST['id'] ?? ''));
        if (!ctype_digit($idRaw) || (int) $idRaw <= 0) {
            set_flash('error', 'Invalid doctor ID.');
            header('Location: ../pages/doctors.php');
            exit();
        }
        $id = (int) $idRaw;

        $stmt = $conn->prepare('DELETE FROM doctors WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows;
        $stmt->close();

        if ($deleted > 0) {
            set_flash('success', 'Doctor removed. Any assigned patients were unassigned automatically.');
        } else {
            set_flash('warning', 'Doctor record was not found.');
        }
    } else {
        set_flash('error', 'Unsupported action.');
    }
} catch (mysqli_sql_exception $e) {
    error_log('Manage doctor failed: ' . $e->getMessage());
    set_flash('error', 'Could not complete doctor update. Please try again.');
}

header('Location: ../pages/doctors.php');
exit();
