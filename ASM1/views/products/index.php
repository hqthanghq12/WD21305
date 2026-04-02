<?php
$pageTitle    = 'Quản lý sản phẩm';
$pageSubtitle = 'Danh sách tất cả sản phẩm';

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

$search = $_GET['search'] ?? '';

require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php?page=dashboard">🏠 Dashboard</a>
    <span class="breadcrumb-sep">›</span>
    <span>Sản phẩm</span>
</div>

<?php if ($success): ?><div class="alert alert-success"><span class="alert-icon">✅</span><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"><span class="alert-icon">⚠️</span><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
    <div class="card-header">
        <div class="card-title"><span class="card-icon">📦</span> Danh sách sản phẩm
            <span class="id-badge"><?= count($products) ?> sản phẩm</span>
        </div>
        <div class="filter-bar">
            <!-- Search -->
            <form method="GET" action="<?= BASE_URL ?>/index.php" style="display:contents">
                <input type="hidden" name="page" value="products">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" name="search" placeholder="Tìm sản phẩm..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <button type="submit" class="btn btn-outline btn-sm">Tìm</button>
                <?php if ($search): ?>
                <a href="<?= BASE_URL ?>/index.php?page=products" class="btn btn-outline btn-sm">✕ Xóa lọc</a>
                <?php endif; ?>
            </form>
            <a href="<?= BASE_URL ?>/index.php?page=products&action=product_form" class="btn btn-primary btn-sm">
                ➕ Thêm sản phẩm
            </a>
        </div>
    </div>

    <div class="card-body">
        <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>Chưa có sản phẩm nào</h3>
            <p><?= $search ? 'Không tìm thấy sản phẩm phù hợp.' : 'Bắt đầu bằng cách thêm sản phẩm đầu tiên.' ?></p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Mô tả</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><span class="id-badge">#<?= $p['id'] ?></span></td>
                        <td>
                            <?php if ($p['hinh_anh'] && file_exists(__DIR__ . '/../../' . $p['hinh_anh'])): ?>
                                <img src="<?= BASE_URL ?>/<?= htmlspecialchars($p['hinh_anh']) ?>"
                                     alt="<?= htmlspecialchars($p['ten_san_pham']) ?>" class="thumb">
                            <?php else: ?>
                                <div class="thumb-placeholder">📦</div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold"><?= htmlspecialchars($p['ten_san_pham']) ?></td>
                        <td class="price-text"><?= number_format($p['gia'], 0, ',', '.') ?>₫</td>
                        <td>
                            <span class="qty-badge <?= $p['so_luong'] < 10 ? 'low' : 'ok' ?>">
                                <?= $p['so_luong'] < 10 ? '⚠️' : '✅' ?> <?= $p['so_luong'] ?>
                            </span>
                        </td>
                        <td>
                            <span class="text-muted truncate" title="<?= htmlspecialchars($p['mo_ta']) ?>">
                                <?= htmlspecialchars(mb_substr($p['mo_ta'] ?? '', 0, 50)) ?><?= mb_strlen($p['mo_ta'] ?? '') > 50 ? '...' : '' ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="<?= BASE_URL ?>/index.php?page=products&action=product_form&id=<?= $p['id'] ?>"
                                   class="btn btn-warning btn-xs">✏️ Sửa</a>
                                <form method="POST" action="<?= BASE_URL ?>/index.php?page=products&action=product_delete"
                                      onsubmit="return confirmDelete(event, '<?= htmlspecialchars($p['ten_san_pham']) ?>')">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-xs">🗑️ Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination">
            <span class="text-muted">Hiển thị <?= count($products) ?> sản phẩm</span>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
