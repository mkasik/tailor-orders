<?php
$__page = basename($_SERVER['SCRIPT_NAME'], '.php');
$__user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Lato:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
<div id="toastWrap" style="position:fixed;top:20px;right:20px;z-index:2000;"></div>
<div class="atelier-shell">
    <aside class="atelier-sidebar" id="sidebar">
        <div class="atelier-brand">
            <div class="brand-mark"><i class="fas fa-cut"></i></div>
            <h1>Atelier Orders</h1>
            <span>Tailoring Studio</span>
        </div>
        <nav class="atelier-nav">
            <a href="<?= SITE_URL ?>/dashboard.php" class="<?= $__page === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <a href="<?= SITE_URL ?>/customers.php" class="<?= $__page === 'customers' ? 'active' : '' ?>"><i class="fas fa-user-friends"></i> Customers</a>
            <a href="<?= SITE_URL ?>/orders.php" class="<?= $__page === 'orders' ? 'active' : '' ?>"><i class="fas fa-tape"></i> Orders</a>
            <a href="<?= SITE_URL ?>/reports.php" class="<?= $__page === 'reports' ? 'active' : '' ?>"><i class="fas fa-scroll"></i> Reports</a>
            <?php if (isAdmin()): ?>
            <a href="<?= SITE_URL ?>/users.php" class="<?= $__page === 'users' ? 'active' : '' ?>"><i class="fas fa-user-lock"></i> Users</a>
            <?php endif; ?>
        </nav>
        <div class="atelier-user">
            <div class="u-name"><?= htmlspecialchars($__user['fullname']) ?></div>
            <div class="u-role"><?= htmlspecialchars($__user['role']) ?></div>
            <a href="<?= SITE_URL ?>/logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Sign out</a>
        </div>
    </aside>
    <main class="atelier-main">
        <button class="atelier-nav-toggle" id="navToggle"><i class="fas fa-bars"></i></button>
