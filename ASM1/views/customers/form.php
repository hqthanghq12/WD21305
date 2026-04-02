<?php
$isEdit       = !empty($customer);
$pageTitle    = $isEdit ? 'Sửa khách hàng' : 'Thêm khách hàng mới';
$pageSubtitle = $isEdit ? 'Chỉnh sửa thông tin khách hàng' : 'Điền thông tin để thêm khách hàng';

require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php?page=dashboard">🏠 Dashboard</a>
    <span class="breadcrumb-sep">›</span>
    <a href="<?= BASE_URL ?>/index.php?page=customers">👥 Khách hàng</a>
    <span class="breadcrumb-sep">›</span>
    <span><?= $isEdit ? 'Sửa khách hàng' : 'Thêm mới' ?></span>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <span class="card-icon"><?= $isEdit ? '✏️' : '➕' ?></span>
            <?= $pageTitle ?>
        </div>
        <a href="<?= BASE_URL ?>/index.php?page=customers" class="btn btn-outline btn-sm">← Quay lại</a>
    </div>

    <div class="form-card">
        <form method="POST" action="<?= BASE_URL ?>/index.php?page=customers&action=customer_save"
              enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $customer['id'] ?? 0 ?>">
            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($customer['hinh_anh'] ?? '') ?>">

            <div class="form-grid">
                <!-- Tên khách hàng -->
                <div class="form-group">
                    <label class="form-label" for="ten_khach_hang">
                        Tên khách hàng <span class="required">*</span>
                    </label>
                    <input type="text" id="ten_khach_hang" name="ten_khach_hang" class="form-control"
                           placeholder="Nhập tên khách hàng..."
                           value="<?= htmlspecialchars($customer['ten_khach_hang'] ?? '') ?>" required>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">
                        Email <span class="required">*</span>
                    </label>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="Nhập địa chỉ email..."
                           value="<?= htmlspecialchars($customer['email'] ?? '') ?>" required>
                </div>

                <!-- Số điện thoại -->
                <div class="form-group">
                    <label class="form-label" for="so_dien_thoai">Số điện thoại</label>
                    <input type="tel" id="so_dien_thoai" name="so_dien_thoai" class="form-control"
                           placeholder="VD: 0901234567"
                           value="<?= htmlspecialchars($customer['so_dien_thoai'] ?? '') ?>">
                </div>

                <!-- Hình ảnh -->
                <div class="form-group">
                    <label class="form-label">Ảnh đại diện</label>
                    <?php if (!empty($customer['hinh_anh']) && file_exists(__DIR__ . '/../../' . $customer['hinh_anh'])): ?>
                    <div style="margin-bottom:10px;">
                        <img src="<?= BASE_URL ?>/<?= htmlspecialchars($customer['hinh_anh']) ?>"
                             alt="Ảnh hiện tại" id="imgPreview"
                             style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid var(--border);">
                    </div>
                    <?php else: ?>
                    <img id="imgPreview" src="" alt="" class="img-preview"
                         style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid var(--border);display:none;">
                    <?php endif; ?>
                    <div class="upload-area">
                        <div class="upload-icon">🤳</div>
                        <div class="upload-text">Nhấn để chọn ảnh đại diện</div>
                        <div class="upload-hint">JPG, PNG, GIF, WebP — Tối đa 5MB</div>
                        <input type="file" name="hinh_anh" id="hinh_anh" accept="image/*"
                               onchange="previewImage(this, 'imgPreview')">
                    </div>
                </div>

                <!-- Địa chỉ -->
                <div class="form-group form-grid-full">
                    <label class="form-label" for="dia_chi">Địa chỉ</label>
                    <textarea id="dia_chi" name="dia_chi" class="form-control" rows="3"
                              placeholder="Nhập địa chỉ khách hàng..."><?= htmlspecialchars($customer['dia_chi'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? '💾 Cập nhật' : '➕ Thêm khách hàng' ?>
                </button>
                <a href="<?= BASE_URL ?>/index.php?page=customers" class="btn btn-outline">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
