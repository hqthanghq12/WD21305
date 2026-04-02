<?php
// Header partial: outputs <head> + opens sidebar+wrapper
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin Panel') ?> | ASM1 Admin</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛡️</text></svg>">
</head>
<body>
<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$currentAction = $_GET['action'] ?? '';
?>
<div class="admin-wrapper">
    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">🛡️</div>
            <span>Admin Panel</span>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Tổng quan</div>
            <div class="nav-item">
                <a href="<?= BASE_URL ?>/index.php?page=dashboard"
                   class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                    <span class="nav-icon">🏠</span>
                    Dashboard
                </a>
            </div>

            <div class="nav-label">Quản lý</div>
            <div class="nav-item">
                <a href="<?= BASE_URL ?>/index.php?page=products"
                   class="<?= $currentPage === 'products' ? 'active' : '' ?>">
                    <span class="nav-icon">📦</span>
                    Sản phẩm
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= BASE_URL ?>/index.php?page=customers"
                   class="<?= $currentPage === 'customers' ? 'active' : '' ?>">
                    <span class="nav-icon">👥</span>
                    Khách hàng
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <a href="<?= BASE_URL ?>/index.php?page=logout" class="sidebar-user">
                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?>
                </div>
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></div>
                    <div class="user-role">Đăng xuất →</div>
                </div>
            </a>
        </div>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-title">
                <?= htmlspecialchars($pageTitle ?? 'Dashboard') ?>
                <small><?= htmlspecialchars($pageSubtitle ?? '') ?></small>
            </div>
            <div class="topbar-actions">
                <button class="btn-icon" title="Thông báo">🔔</button>
                <button class="btn-icon" title="Cài đặt">⚙️</button>
            </div>
        </header>

        <div class="page-content">
