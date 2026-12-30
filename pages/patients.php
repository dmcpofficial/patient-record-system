<?php
declare(strict_types=1);

require_once '../includes/auth.php';
require_once '../config.php';

require_login();

$search = trim((string) ($_GET['q'] ?? ''));
$statusFilter = trim((string) ($_GET['status'] ?? ''));
if (!in_array($statusFilter, ['', 'admitted', 'discharged'], true)) {
    $statusFilter = '';
}

$sql = 'SELECT p.id, p.pid, p.name, p.city, p.phone, p.status, p.created_at, d.name AS doctor_name
        FROM patients p
        LEFT JOIN doctors d ON p.doctor_id = d.id
        WHERE 1 = 1';

$params = [];
$types = '';

if ($search !== '') {
    $sql .= ' AND (p.pid LIKE ? OR p.name LIKE ? OR p.city LIKE ? OR p.phone LIKE ? OR d.name LIKE ?)';
    $like = '%' . $search . '%';
    $params = array_merge($params, [$like, $like, $like, $like, $like]);
    $types .= 'sssss';
}

if ($statusFilter !== '') {
    $sql .= ' AND p.status = ?';
    $params[] = $statusFilter;
    $types .= 's';
}

$sql .= ' ORDER BY p.id DESC';

$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$patients = $stmt->get_result();
$totalShown = $patients->num_rows;

$activePage = 'patients';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients | MedCore PRMS</title>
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
                    <h1>Patients Directory</h1>
                    <p class="subtitle">Showing <?php echo $totalShown; ?> patient record<?php echo $totalShown === 1 ? '' : 's'; ?>.</p>
                </div>
                <div class="header-actions">
                    <a href="add_patient.php" class="btn btn-primary">+ Add Patient</a>
                </div>
            </div>

            <section class="card">
                <form method="GET" action="patients.php" class="filter-bar">
                    <input
                        type="search"
                        name="q"
                        value="<?php echo e($search); ?>"
                        placeholder="Search by PID, name, city, phone, or doctor..."
                        aria-label="Search patients"
                    >
                    <select name="status" aria-label="Filter by status">
                        <option value="">All Statuses</option>
                        <option value="admitted" <?php echo $statusFilter === 'admitted' ? 'selected' : ''; ?>>Admitted</option>
                        <option value="discharged" <?php echo $statusFilter === 'discharged' ? 'selected' : ''; ?>>Discharged</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <?php if ($search !== '' || $statusFilter !== ''): ?>
                        <a href="patients.php" class="btn btn-secondary">Reset</a>
                    <?php endif; ?>
                </form>

                <?php if ($totalShown > 0): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Patient ID</th>
                                    <th>Full Name</th>
                                    <th>City</th>
                                    <th>Phone</th>
                                    <th>Assigned Doctor</th>
                                    <th>Status</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $patients->fetch_assoc()): ?>
                                    <tr>
                                        <td><span class="pid-badge"><?php echo e($row['pid']); ?></span></td>
                                        <td class="font-medium"><?php echo e($row['name']); ?></td>
                                        <td><?php echo e($row['city']); ?></td>
                                        <td><?php echo !empty($row['phone']) ? e($row['phone']) : '<span class="muted">&mdash;</span>'; ?></td>
                                        <td><?php echo !empty($row['doctor_name']) ? e($row['doctor_name']) : '<span class="muted">Unassigned</span>'; ?></td>
                                        <td>
                                            <span class="status-pill status-<?php echo e($row['status']); ?>">
                                                <?php echo e(ucfirst($row['status'])); ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <div class="row-actions">
                                                <a href="edit_patient.php?id=<?php echo (int) $row['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                                <form
                                                    action="../actions/delete_patient.php"
                                                    method="POST"
                                                    class="inline-form"
                                                    data-confirm="Delete patient <?php echo e($row['name']); ?> (<?php echo e($row['pid']); ?>)? This action cannot be undone."
                                                >
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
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
                        <p>No patients matched your criteria.</p>
                        <?php if ($search !== '' || $statusFilter !== ''): ?>
                            <a href="patients.php" class="btn btn-secondary">Clear filters</a>
                        <?php else: ?>
                            <a href="add_patient.php" class="btn btn-primary">+ Add Patient</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </section>
        </main>

        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>
<?php $stmt->close(); ?>
