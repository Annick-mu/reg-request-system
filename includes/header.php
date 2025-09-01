<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Determine if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['name'] : '';
$userRole = $isLoggedIn ? $_SESSION['role'] : '';

// Function to check if current page matches the given path
function isCurrentPage($path) {
    return (basename($_SERVER['PHP_SELF']) === $path) ? 'active' : '';
}

// Get the base URL of the application
function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $script = $_SERVER['SCRIPT_NAME'];
    $dir = str_replace('\\', '/', dirname($script));
    $dir = rtrim($dir, '/');

    $depth = substr_count($dir, '/');
    for ($i = 0; $i < $depth; $i++) {
        $lastSlashPos = strrpos($dir, '/');
        if ($lastSlashPos !== false) {
            $dir = substr($dir, 0, $lastSlashPos);
        }
    }

    return $protocol . '://' . $host . $dir . '/';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>AI-Based Request Management System</title>
    <link rel="stylesheet" href="<?= getBaseUrl(); ?>assets/css/style.css">
    <?php if (isset($extraCss)): ?>
        <link rel="stylesheet" href="<?= getBaseUrl(); ?>assets/css/<?= htmlspecialchars($extraCss); ?>">
    <?php endif; ?>
</head>
<body>
<header>
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <h1><a href="<?= getBaseUrl(); ?>index.php">REG Request System</a></h1>
            </div>
            <nav>
                <ul>
                    <?php if ($isLoggedIn): ?>
                        <?php if ($userRole === 'admin' || $userRole === 'staff'): ?>
                            <li><a href="<?= getBaseUrl(); ?>dashboard/staff_dashboard.php" class="<?= isCurrentPage('staff_dashboard.php'); ?>">Dashboard</a></li>
                        <?php else: ?>
                            <li><a href="<?= getBaseUrl(); ?>dashboard/user_home.php" class="<?= isCurrentPage('user_home.php'); ?>">My Requests</a></li>
                            <li><a href="<?= getBaseUrl(); ?>dashboard/submit_request.php" class="<?= isCurrentPage('submit_request.php'); ?>">New Request</a></li>
                        <?php endif; ?>
                        <li><a href="<?= getBaseUrl(); ?>auth/logout.php">Logout (<?= htmlspecialchars($userName); ?>)</a></li>
                    <?php else: ?>
                        <li><a href="<?= getBaseUrl(); ?>auth/login.php" class="<?= isCurrentPage('login.php'); ?>">Login</a></li>
                        <li><a href="<?= getBaseUrl(); ?>auth/register.php" class="<?= isCurrentPage('register.php'); ?>">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>
</header>

<div class="message-container container">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="message success"><?= htmlspecialchars($_SESSION['success']); ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="message error"><?= htmlspecialchars($_SESSION['error']); ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['warning'])): ?>
        <div class="message warning"><?= htmlspecialchars($_SESSION['warning']); ?></div>
        <?php unset($_SESSION['warning']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['info'])): ?>
        <div class="message info"><?= htmlspecialchars($_SESSION['info']); ?></div>
        <?php unset($_SESSION['info']); ?>
    <?php endif; ?>
</div>

<main class="container">
