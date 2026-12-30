<?php
declare(strict_types=1);

require_once '../includes/auth.php';
require_once '../config.php';

require_login();

$doctors = $conn->query(
    "SELECT id, name, specialization FROM doctors WHERE status = 'active' ORDER BY name ASC"
);

$activePage = 'add_patient';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient | MedCore PRMS</title>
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
                    <h1>Add New Patient</h1>
                    <p class="subtitle">Register a patient and optionally assign an active doctor.</p>
                </div>
                <div class="header-actions">
                    <a href="patients.php" class="btn btn-secondary">&larr; Back to Patients</a>
                </div>
            </div>

            <section class="card form-card">
                <form action="../actions/create_patient.php" method="POST" class="stack-form">
                    <?php echo csrf_field(); ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="pid">Patient ID (PID) <span class="required">*</span></label>
                            <input type="text" id="pid" name="pid" maxlength="20" placeholder="e.g., P-1006" required>
                        </div>

                        <div class="form-group">
                            <label for="status">Admission Status</label>
                            <select id="status" name="status">
                                <option value="admitted">Admitted</option>
                                <option value="discharged">Discharged</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="name">Full Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" maxlength="100" placeholder="e.g., Kasun Perera" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City <span class="required">*</span></label>
                            <input type="text" id="city" name="city" maxlength="50" placeholder="e.g., Colombo" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" maxlength="25" placeholder="e.g., +94 77 123 4567">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="doctor_id">Assign Doctor</label>
                        <select id="doctor_id" name="doctor_id">
                            <option value="">-- Unassigned --</option>
                            <?php while ($doc = $doctors->fetch_assoc()): ?>
                                <option value="<?php echo (int) $doc['id']; ?>">
                                    <?php echo e($doc['name']); ?> (<?php echo e($doc['specialization']); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-actions">
                        <a href="patients.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Patient</button>
                    </div>
                </form>
            </section>
        </main>

        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>
