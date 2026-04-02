<?php
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CustomerModel.php';

$productModel  = new ProductModel();
$customerModel = new CustomerModel();

$totalProducts  = $productModel->count();
$totalCustomers = $customerModel->count();

$pageTitle    = 'Dashboard';
$pageSubtitle = 'Tổng quan hệ thống';

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

require_once __DIR__ . '/layouts/header.php';
?>

<?php if ($success): ?>
<div class="alert alert-success"><span class="alert-icon">✅</span><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert alert-danger"><span class="alert-icon">⚠️</span><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- Stat Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple">📦</div>
        <div class="stat-info">
            <div class="stat-val"><?= number_format($totalProducts) ?></div>
            <div class="stat-label">Tổng sản phẩm</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">👥</div>
        <div class="stat-info">
            <div class="stat-val"><?= number_format($totalCustomers) ?></div>
            <div class="stat-label">Tổng khách hàng</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div class="stat-info">
            <div class="stat-val">3</div>
            <div class="stat-label">Chức năng hoạt động</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">🔐</div>
        <div class="stat-info">
            <div class="stat-val">1</div>
            <div class="stat-label">Admin đang hoạt động</div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="card">
    <div class="card-header">
        <div class="card-title">🚀 Truy cập nhanh</div>
    </div>
    <div class="card-body" style="padding:20px;display:flex;gap:12px;flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/index.php?page=products" class="btn btn-primary">
            📦 Quản lý sản phẩm
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=products&action=product_form" class="btn btn-success">
            ➕ Thêm sản phẩm mới
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=customers" class="btn btn-primary">
            👥 Quản lý khách hàng
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=customers&action=customer_form" class="btn btn-success">
            ➕ Thêm khách hàng mới
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
