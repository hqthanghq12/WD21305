<?php
$pageTitle    = 'Quản lý khách hàng';
$pageSubtitle = 'Danh sách tất cả khách hàng';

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
    <span>Khách hàng</span>
</div>

<?php if ($success): ?><div class="alert alert-success"><span class="alert-icon">✅</span><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"><span class="alert-icon">⚠️</span><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
    <div class="card-header">
        <div class="card-title"><span class="card-icon">👥</span> Danh sách khách hàng
            <span class="id-badge"><?= count($customers) ?> khách hàng</span>
        </div>
        <div class="filter-bar">
            <form method="GET" action="<?= BASE_URL ?>/index.php" style="display:contents">
                <input type="hidden" name="page" value="customers">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" name="search" placeholder="Tìm khách hàng, email, SĐT..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <button type="submit" class="btn btn-outline btn-sm">Tìm</button>
                <?php if ($search): ?>
                <a href="<?= BASE_URL ?>/index.php?page=customers" class="btn btn-outline btn-sm">✕ Xóa lọc</a>
                <?php endif; ?>
            </form>
            <a href="<?= BASE_URL ?>/index.php?page=customers&action=customer_form" class="btn btn-primary btn-sm">
                ➕ Thêm khách hàng
            </a>
        </div>
    </div>

    <div class="card-body">
        <?php if (empty($customers)): ?>
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <h3>Chưa có khách hàng nào</h3>
            <p><?= $search ? 'Không tìm thấy khách hàng phù hợp.' : 'Bắt đầu bằng cách thêm khách hàng đầu tiên.' ?></p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tên khách hàng</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $c): ?>
                    <tr>
                        <td><span class="id-badge">#<?= $c['id'] ?></span></td>
                        <td>
                            <?php if ($c['hinh_anh'] && file_exists(__DIR__ . '/../../' . $c['hinh_anh'])): ?>
                                <img src="<?= BASE_URL ?>/<?= htmlspecialchars($c['hinh_anh']) ?>"
                                     alt="<?= htmlspecialchars($c['ten_khach_hang']) ?>"
                                     class="thumb" style="border-radius:50%;">
                            <?php else: ?>
                                <div class="thumb-placeholder" style="border-radius:50%;">
                                    <?= mb_strtoupper(mb_substr($c['ten_khach_hang'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold"><?= htmlspecialchars($c['ten_khach_hang']) ?></td>
                        <td>
                            <a href="mailto:<?= htmlspecialchars($c['email']) ?>"
                               style="color:var(--primary);">
                                <?= htmlspecialchars($c['email']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($c['so_dien_thoai'] ?? '—') ?></td>
                        <td>
                            <span class="text-muted truncate" title="<?= htmlspecialchars($c['dia_chi']) ?>">
                                <?= htmlspecialchars(mb_substr($c['dia_chi'] ?? '', 0, 40)) ?><?= mb_strlen($c['dia_chi'] ?? '') > 40 ? '...' : '' ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="<?= BASE_URL ?>/index.php?page=customers&action=customer_form&id=<?= $c['id'] ?>"
                                   class="btn btn-warning btn-xs">✏️ Sửa</a>
                                <form method="POST" action="<?= BASE_URL ?>/index.php?page=customers&action=customer_delete"
                                      onsubmit="return confirmDelete(event, '<?= htmlspecialchars($c['ten_khach_hang']) ?>')">
                                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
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
            <span class="text-muted">Hiển thị <?= count($customers) ?> khách hàng</span>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
