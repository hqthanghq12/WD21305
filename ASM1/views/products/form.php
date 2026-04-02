<?php
$isEdit       = !empty($product);
$pageTitle    = $isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới';
$pageSubtitle = $isEdit ? 'Chỉnh sửa thông tin sản phẩm' : 'Điền thông tin để thêm sản phẩm';

require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php?page=dashboard">🏠 Dashboard</a>
    <span class="breadcrumb-sep">›</span>
    <a href="<?= BASE_URL ?>/index.php?page=products">📦 Sản phẩm</a>
    <span class="breadcrumb-sep">›</span>
    <span><?= $isEdit ? 'Sửa sản phẩm' : 'Thêm mới' ?></span>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <span class="card-icon"><?= $isEdit ? '✏️' : '➕' ?></span>
            <?= $pageTitle ?>
        </div>
        <a href="<?= BASE_URL ?>/index.php?page=products" class="btn btn-outline btn-sm">← Quay lại</a>
    </div>

    <div class="form-card">
        <form method="POST" action="<?= BASE_URL ?>/index.php?page=products&action=product_save"
              enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $product['id'] ?? 0 ?>">
            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($product['hinh_anh'] ?? '') ?>">

            <div class="form-grid">
                <!-- Tên sản phẩm -->
                <div class="form-group">
                    <label class="form-label" for="ten_san_pham">
                        Tên sản phẩm <span class="required">*</span>
                    </label>
                    <input type="text" id="ten_san_pham" name="ten_san_pham" class="form-control"
                           placeholder="Nhập tên sản phẩm..."
                           value="<?= htmlspecialchars($product['ten_san_pham'] ?? '') ?>" required>
                </div>

                <!-- Giá -->
                <div class="form-group">
                    <label class="form-label" for="gia">
                        Giá (VNĐ) <span class="required">*</span>
                    </label>
                    <input type="number" id="gia" name="gia" class="form-control"
                           placeholder="Nhập giá sản phẩm..." min="0" step="1000"
                           value="<?= htmlspecialchars($product['gia'] ?? '0') ?>" required>
                </div>

                <!-- Số lượng -->
                <div class="form-group">
                    <label class="form-label" for="so_luong">
                        Số lượng <span class="required">*</span>
                    </label>
                    <input type="number" id="so_luong" name="so_luong" class="form-control"
                           placeholder="Nhập số lượng..." min="0"
                           value="<?= htmlspecialchars($product['so_luong'] ?? '0') ?>" required>
                </div>

                <!-- Hình ảnh -->
                <div class="form-group">
                    <label class="form-label">Hình ảnh sản phẩm</label>
                    <?php if (!empty($product['hinh_anh']) && file_exists(__DIR__ . '/../../' . $product['hinh_anh'])): ?>
                    <div style="margin-bottom:10px;">
                        <img src="<?= BASE_URL ?>/<?= htmlspecialchars($product['hinh_anh']) ?>"
                             alt="Ảnh hiện tại" id="imgPreview"
                             style="width:110px;height:110px;object-fit:cover;border-radius:10px;border:2px solid var(--border);">
                    </div>
                    <?php else: ?>
                    <img id="imgPreview" src="" alt="" class="img-preview"
                         style="width:110px;height:110px;object-fit:cover;border-radius:10px;border:2px solid var(--border);display:none;">
                    <?php endif; ?>
                    <div class="upload-area">
                        <div class="upload-icon">📷</div>
                        <div class="upload-text">Nhấn để chọn ảnh hoặc kéo thả vào đây</div>
                        <div class="upload-hint">Hỗ trợ: JPG, PNG, GIF, WebP — Tối đa 5MB</div>
                        <input type="file" name="hinh_anh" id="hinh_anh" accept="image/*"
                               onchange="previewImage(this, 'imgPreview')">
                    </div>
                </div>

                <!-- Mô tả -->
                <div class="form-group form-grid-full">
                    <label class="form-label" for="mo_ta">Mô tả sản phẩm</label>
                    <textarea id="mo_ta" name="mo_ta" class="form-control" rows="4"
                              placeholder="Nhập mô tả sản phẩm..."><?= htmlspecialchars($product['mo_ta'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? '💾 Cập nhật' : '➕ Thêm sản phẩm' ?>
                </button>
                <a href="<?= BASE_URL ?>/index.php?page=products" class="btn btn-outline">Hủy</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
