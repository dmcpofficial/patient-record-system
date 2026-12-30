<?php
declare(strict_types=1);

require_once '../includes/auth.php';
require_once '../config.php';

require_login();

$doctors = $conn->query(
    'SELECT d.id, d.name, d.specialization, d.status, COUNT(p.id) AS patient_count
     FROM doctors d
     LEFT JOIN patients p ON p.doctor_id = d.id
     GROUP BY d.id, d.name, d.specialization, d.status
     ORDER BY d.id DESC'
);

$activePage = 'doctors';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors | MedCore PRMS</title>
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
                    <h1>Manage Doctors</h1>
                    <p class="subtitle">Add medical staff, toggle availability, and monitor patient caseloads.</p>
                </div>
            </div>

            <section class="card">
                <div class="card-header">
                    <h2>Add New Doctor</h2>
                </div>
                <form method="POST" action="../actions/manage_doctor.php" class="inline-form-grid">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="create">

                    <div class="form-group">
                        <label for="doc-name">Doctor Name <span class="required">*</span></label>
                        <input type="text" id="doc-name" name="name" maxlength="100" placeholder="e.g., Dr. Amal Perera" required>
                    </div>

                    <div class="form-group">
                        <label for="doc-spec">Specialization</label>
                        <input type="text" id="doc-spec" name="specialization" maxlength="100" placeholder="e.g., Cardiology" value="General Medicine">
                    </div>

                    <div class="form-group">
                        <label for="doc-status">Status</label>
                        <select id="doc-status" name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="form-group form-group-submit">
                        <button type="submit" class="btn btn-primary">+ Save Doctor</button>
                    </div>
                </form>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2>Medical Staff Directory</h2>
                </div>

                <?php if ($doctors->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Specialization</th>
                                    <th>Assigned Patients</th>
                                    <th>Status</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($doc = $doctors->fetch_assoc()): ?>
                                    <tr>
                                        <td><span class="muted">#<?php echo (int) $doc['id']; ?></span></td>
                                        <td class="font-medium"><?php echo e($doc['name']); ?></td>
                                        <td><?php echo e($doc['specialization']); ?></td>
                                        <td><?php echo (int) $doc['patient_count']; ?></td>
                                        <td>
                                            <span class="status-pill status-<?php echo e($doc['status']); ?>">
                                                <?php echo e(ucfirst($doc['status'])); ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <div class="row-actions">
                                                <form action="../actions/manage_doctor.php" method="POST" class="inline-form">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    <input type="hidden" name="id" value="<?php echo (int) $doc['id']; ?>">
                                                    <button type="submit" class="btn btn-secondary btn-sm">
                                                        <?php echo $doc['status'] === 'active' ? 'Set Inactive' : 'Set Active'; ?>
                                                    </button>
                                                </form>
                                                <form
                                                    action="../actions/manage_doctor.php"
                                                    method="POST"
                                                    class="inline-form"
                                                    data-confirm="Remove <?php echo e($doc['name']); ?>? Any assigned patients will be unassigned."
                                                >
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo (int) $doc['id']; ?>">
                                                    <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <p>No doctors registered yet. Use the form above to add one.</p>
                    </div>
                <?php endif; ?>
            </section>
        </main>

        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>
