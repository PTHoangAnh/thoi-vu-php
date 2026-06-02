<?php
/** @var array $crop */
/** @var array $types */
/** @var array $currentUser */
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 fw-bold mb-0"><i class="fas fa-edit me-2" style="color:var(--primary);"></i>Cập nhật cây trồng</h1>
    <a href="<?= BASE_URL ?>/can-bo/cay-trong" class="btn btn-outline-custom btn-sm"><i class="fas fa-arrow-left me-1"></i>Quay lại</a>
</div>

<?php if (($crop['trang_thai'] ?? '') === 'tra_lai' && !empty($crop['ghi_chu_duyet'])): ?>
    <div class="alert alert-warning d-flex align-items-start gap-2 mb-4">
        <i class="fas fa-comment-dots mt-1"></i>
        <div>
            <strong>Lý do trả lại:</strong><br>
            <?= nl2br(htmlspecialchars($crop['ghi_chu_duyet'])) ?>
        </div>
    </div>
<?php endif; ?>

<div class="card-custom">
    <div class="card-header-custom"><i class="fas fa-seedling me-1"></i> Thông tin cây trồng</div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/can-bo/cay-trong/cap-nhat/<?= (int)$crop['id'] ?>" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tên cây <span class="text-danger">*</span></label>
                <input type="text" name="ten_cay" class="form-control" required value="<?= htmlspecialchars($crop['ten_cay']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tên địa phương</label>
                <input type="text" name="ten_dia_phuong" class="form-control" value="<?= htmlspecialchars($crop['ten_dia_phuong'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Loại cây <span class="text-danger">*</span></label>
                <select name="id_loai" class="form-select" required>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= (int)$type['id'] ?>" <?= (int)$crop['id_loai'] === (int)$type['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($type['ten_loai']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Ảnh cây trồng</label>
                <?php if (!empty($crop['anh_chinh'])): ?>
                    <div class="mb-2">
                        <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($crop['anh_chinh']) ?>" class="rounded" style="max-height:120px;" alt="Ảnh hiện tại">
                    </div>
                <?php endif; ?>
                <input type="file" name="anh_chinh" accept="image/jpeg,image/png,image/webp" class="form-control">
                <div class="form-text">Để trống nếu không muốn thay đổi ảnh</div>
            </div>
            <div class="col-12">
                <label class="form-label">Mô tả</label>
                <textarea name="mo_ta" class="form-control" rows="3"><?= htmlspecialchars($crop['mo_ta'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Đặc điểm</label>
                <textarea name="dac_diem" class="form-control" rows="3"><?= htmlspecialchars($crop['dac_diem'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Điều kiện đất</label>
                <textarea name="dieu_kien_dat" class="form-control" rows="3"><?= htmlspecialchars($crop['dieu_kien_dat'] ?? '') ?></textarea>
            </div>
            <div class="col-12 d-flex gap-2 pt-3 border-top mt-3">
                <button class="btn btn-primary-custom"><i class="fas fa-paper-plane me-1"></i>Cập nhật và gửi duyệt</button>
                <a href="<?= BASE_URL ?>/can-bo/cay-trong" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
