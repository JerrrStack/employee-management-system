<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if (substr($baseUrl, -6) === '/views' || substr($baseUrl, -12) === '/controllers') {
    $baseUrl = dirname($baseUrl);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/public/assets/css/style.css">
</head>
<body>

<header class="navbar">
    <h2>EMS</h2>

    <nav>
        <?php if (isset($_SESSION['user_id'])): ?>
            <span>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="<?= htmlspecialchars($baseUrl) ?>/controllers/AuthController.php?action=logout">Logout</a>
        <?php else: ?>
            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main>
