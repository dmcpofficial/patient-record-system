<?php
declare(strict_types=1);
$username = current_username();
?>
<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">
            &#9776;
        </button>
        <a href="dashboard.php" class="brand">
            <span class="brand-mark">+</span>
            <span>MedCore PRMS</span>
        </a>
    </div>
    <div class="topbar-right">
        <span class="user-chip" title="Signed in account">
            <span class="user-avatar"><?php echo e(strtoupper(substr($username, 0, 1))); ?></span>
            <span><?php echo e($username); ?></span>
        </span>
        <form action="../actions/logout.php" method="POST" class="inline-form">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-danger-outline btn-sm">Sign out</button>
        </form>
    </div>
</header>
