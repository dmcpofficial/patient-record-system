<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: pages/dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | MedCore Patient Record System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <main class="login-card">
        <div class="login-brand">
            <span class="brand-mark brand-mark-lg">+</span>
            <h1>MedCore PRMS</h1>
            <p>Patient Record Management System</p>
        </div>

        <?php include __DIR__ . '/includes/flash.php'; ?>

        <form action="actions/login.php" method="POST" class="stack-form" autocomplete="on">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>

        <div class="login-hint">
            Default local login: <code>admin</code> / <code>password123</code>
        </div>
    </main>
    <script src="assets/js/main.js"></script>
</body>
</html>
