<?php
// Login page - no layout wrapper needed
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập | ASM1 Admin</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="login-page">
    <div class="login-box">
        <div class="login-header">
            <div class="login-logo">🛡️</div>
            <h1>ASM1 Admin</h1>
            <p>Đăng nhập để quản lý hệ thống</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger">
            <span class="alert-icon">⚠️</span>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=login&action=do_login" class="login-form">
            <div class="form-group">
                <label class="form-label" for="username">Tên đăng nhập</label>
                <input type="text" id="username" name="username" class="form-control"
                       placeholder="Nhập tên đăng nhập..." autocomplete="username" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="Nhập mật khẩu..." autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary login-btn">
                🔐 Đăng nhập
            </button>
        </form>

        <div class="login-demo">
            Demo: <code>admin</code> / <code>admin123</code>
        </div>
    </div>
</div>
</body>
</html>
