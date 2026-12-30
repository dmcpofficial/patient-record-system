<?php
declare(strict_types=1);

require_once '../includes/auth.php';
require_once '../config.php';

require_login();

$idRaw = trim((string) ($_GET['id'] ?? ''));
if (!ctype_digit($idRaw) || (int) $idRaw <= 0) {
    set_flash('error', 'Invalid patient ID.');
    header('Location: patients.php');
    exit();
}

$id = (int) $idRaw;

$stmt = $conn->prepare('SELECT id, pid, name, city, phone, doctor_id, status FROM patients WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($patient === null) {
    set_flash('error', 'Patient record not found.');
    header('Location: patients.php');
    exit();
}

$currentDoctorId = $patient['doctor_id'] !== null ? (int) $patient['doctor_id'] : 0;
$docStmt = $conn->prepare(
    "SELECT id, name, specialization, status FROM doctors WHERE status = 'active' OR id = ? ORDER BY name ASC"
);
$docStmt->bind_param('i', $currentDoctorId);
$docStmt->execute();
$doctors = $docStmt->get_result();

$activePage = 'edit_patient';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient | MedCore PRMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="app-body">
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/sidebar.php'; ?>

    <div class="app-shell">
        <main class="main-content">
            <?php include '../includes/flash.php'; ?>

            <div class="page-header">
                <div>
                    <h1>Edit Patient Record</h1>
                    <p class="subtitle">Updating record <span class="pid-badge"><?php echo e($patient['pid']); ?></span></p>
                </div>
                <div class="header-actions">
                    <a href="patients.php" class="btn btn-secondary">&larr; Back to Patients</a>
                </div>
            </div>

            <section class="card form-card">
                <form action="../actions/update_patient.php" method="POST" class="stack-form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo (int) $patient['id']; ?>">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="pid">Patient ID (PID)</label>
                            <input type="text" id="pid" value="<?php echo e($patient['pid']); ?>" readonly class="input-readonly">
                        </div>

                        <div class="form-group">
                            <label for="status">Admission Status</label>
                            <select id="status" name="status">
                                <option value="admitted" <?php echo $patient['status'] === 'admitted' ? 'selected' : ''; ?>>Admitted</option>
                                <option value="discharged" <?php echo $patient['status'] === 'discharged' ? 'selected' : ''; ?>>Discharged</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="name">Full Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" maxlength="100" value="<?php echo e($patient['name']); ?>" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City <span class="required">*</span></label>
                            <input type="text" id="city" name="city" maxlength="50" value="<?php echo e($patient['city']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" maxlength="25" value="<?php echo e((string) ($patient['phone'] ?? '')); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="doctor_id">Assign Doctor</label>
                        <select id="doctor_id" name="doctor_id">
                            <option value="">-- Unassigned --</option>
                            <?php while ($doc = $doctors->fetch_assoc()): ?>
                                <?php $selected = ((int) $doc['id'] === $currentDoctorId) ? 'selected' : ''; ?>
                                <option value="<?php echo (int) $doc['id']; ?>" <?php echo $selected; ?>>
                                    <?php echo e($doc['name']); ?> (<?php echo e($doc['specialization']); ?>)<?php echo $doc['status'] === 'inactive' ? ' [Inactive]' : ''; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-actions">
                        <a href="patients.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Patient</button>
                    </div>
                </form>
            </section>
        </main>

        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>
<?php $docStmt->close(); ?>
