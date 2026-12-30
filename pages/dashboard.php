<?php
declare(strict_types=1);

require_once '../includes/auth.php';
require_once '../config.php';

require_login();

$patientRow = $conn->query(
    "SELECT COUNT(*) AS total, SUM(status = 'admitted') AS admitted, SUM(status = 'discharged') AS discharged FROM patients"
)->fetch_assoc();

$doctorRow = $conn->query(
    "SELECT COUNT(*) AS total, SUM(status = 'active') AS active FROM doctors"
)->fetch_assoc();

$patientsCount = (int) ($patientRow['total'] ?? 0);
$admittedCount = (int) ($patientRow['admitted'] ?? 0);
$dischargedCount = (int) ($patientRow['discharged'] ?? 0);
$doctorsCount = (int) ($doctorRow['total'] ?? 0);
$activeDoctorsCount = (int) ($doctorRow['active'] ?? 0);

$recentPatients = $conn->query(
    'SELECT p.id, p.pid, p.name, p.city, p.status, p.created_at, d.name AS doctor_name
     FROM patients p
     LEFT JOIN doctors d ON p.doctor_id = d.id
     ORDER BY p.id DESC
     LIMIT 6'
);

$activePage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MedCore PRMS</title>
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
                    <h1>Hospital Dashboard</h1>
                    <p class="subtitle">Real-time overview of patient admissions and medical staff.</p>
                </div>
                <div class="header-actions">
                    <span class="live-badge" id="stats-sync-status">Live sync active</span>
                    <a href="add_patient.php" class="btn btn-primary">+ Add Patient</a>
                </div>
            </div>

            <section class="stats-grid" aria-label="Hospital statistics">
                <article class="stat-card stat-blue">
                    <span class="stat-label">Total Patients</span>
                    <strong class="stat-value" id="count-patients"><?php echo $patientsCount; ?></strong>
                    <span class="stat-meta"><span id="count-discharged"><?php echo $dischargedCount; ?></span> discharged</span>
                </article>

                <article class="stat-card stat-rose">
                    <span class="stat-label">Currently Admitted</span>
                    <strong class="stat-value" id="count-admitted"><?php echo $admittedCount; ?></strong>
                    <span class="stat-meta">Active inpatient care</span>
                </article>

                <article class="stat-card stat-teal">
                    <span class="stat-label">Total Doctors</span>
                    <strong class="stat-value" id="count-doctors"><?php echo $doctorsCount; ?></strong>
                    <span class="stat-meta">Registered specialists</span>
                </article>

                <article class="stat-card stat-amber">
                    <span class="stat-label">Active Doctors</span>
                    <strong class="stat-value" id="count-active"><?php echo $activeDoctorsCount; ?></strong>
                    <span class="stat-meta">Available for assignment</span>
                </article>
            </section>

            <section class="card">
                <div class="card-header">
                    <div>
                        <h2>Recent Patient Records</h2>
                        <p class="subtitle">Latest patients registered in the system.</p>
                    </div>
                    <a href="patients.php" class="btn btn-secondary btn-sm">View all patients</a>
                </div>

                <?php if ($recentPatients->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Patient ID</th>
                                    <th>Full Name</th>
                                    <th>City</th>
                                    <th>Assigned Doctor</th>
                                    <th>Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recentPatients->fetch_assoc()): ?>
                                    <tr>
                                        <td><span class="pid-badge"><?php echo e($row['pid']); ?></span></td>
                                        <td class="font-medium"><?php echo e($row['name']); ?></td>
                                        <td><?php echo e($row['city']); ?></td>
                                        <td><?php echo $row['doctor_name'] ? e($row['doctor_name']) : '<span class="muted">Unassigned</span>'; ?></td>
                                        <td>
                                            <span class="status-pill status-<?php echo e($row['status']); ?>">
                                                <?php echo e(ucfirst($row['status'])); ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <a href="edit_patient.php?id=<?php echo (int) $row['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <p>No patient records yet.</p>
                        <a href="add_patient.php" class="btn btn-primary">Add your first patient</a>
                    </div>
                <?php endif; ?>
            </section>
        </main>

        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>
