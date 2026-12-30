<?php
declare(strict_types=1);
$current = $activePage ?? basename($_SERVER['PHP_SELF'], '.php');
?>
<div class="sidebar-backdrop" id="sidebar-backdrop"></div>
<aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <nav class="sidebar-nav">
        <div class="nav-section-label">Overview</div>
        <a href="dashboard.php" class="nav-link <?php echo $current === 'dashboard' ? 'active' : ''; ?>">
            <span class="nav-icon" aria-hidden="true">&#9638;</span>
            <span>Dashboard</span>
        </a>

        <div class="nav-section-label">Records</div>
        <a href="patients.php" class="nav-link <?php echo in_array($current, ['patients', 'edit_patient'], true) ? 'active' : ''; ?>">
            <span class="nav-icon" aria-hidden="true">&#9776;</span>
            <span>Patients</span>
        </a>
        <a href="add_patient.php" class="nav-link <?php echo $current === 'add_patient' ? 'active' : ''; ?>">
            <span class="nav-icon" aria-hidden="true">&#43;</span>
            <span>Add Patient</span>
        </a>
        <a href="doctors.php" class="nav-link <?php echo $current === 'doctors' ? 'active' : ''; ?>">
            <span class="nav-icon" aria-hidden="true">&#9877;</span>
            <span>Doctors</span>
        </a>
    </nav>
</aside>
