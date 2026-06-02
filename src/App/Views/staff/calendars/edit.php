<?php
/** @var array $record */
/** @var array $crops */
/** @var array $seasons */
/** @var array $currentUser */
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 fw-bold mb-0"><i class="fas fa-edit me-2" style="color:var(--primary);"></i>Sửa lịch thời vụ</h1>
    <a href="<?= BASE_URL ?>/can-bo/lich-thoi-vu" class="btn btn-outline-custom btn-sm"><i class="fas fa-arrow-left me-1"></i>Quay lại</a>
</div>

<?php if (($record['trang_thai'] ?? '') === 'tra_lai' && !empty($record['ghi_chu_duyet'])): ?>
    <div class="alert alert-warning d-flex align-items-start gap-2 mb-4">
        <i class="fas fa-comment-dots mt-1"></i>
        <div>
            <strong>Lý do trả lại:</strong><br>
            <?= nl2br(htmlspecialchars($record['ghi_chu_duyet'])) ?>
        </div>
    </div>
<?php endif; ?>

<div class="card-custom">
    <div class="card-header-custom"><i class="fas fa-calendar-alt me-1"></i> Thông tin lịch thời vụ</div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/can-bo/lich-thoi-vu/cap-nhat/<?= (int)$record['id'] ?>" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Cây trồng <span class="text-danger">*</span></label>
                <select class="form-select" name="id_cay" required>
                    <?php foreach ($crops as $crop): ?>
                        <option value="<?= (int)$crop['id'] ?>" <?= (int)$record['id_cay'] === (int)$crop['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($crop['ten_cay']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Vụ mùa <span class="text-danger">*</span></label>
                <select class="form-select" name="id_vu" required>
                    <?php foreach ($seasons as $season): ?>
                        <option value="<?= (int)$season['id'] ?>" <?= (int)$record['id_vu'] === (int)$season['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($season['ten_vu']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tháng <span class="text-danger">*</span></label>
                <input type="number" min="1" max="12" name="thang_xuat_hien" class="form-control" required value="<?= (int)$record['thang_xuat_hien'] ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Giai đoạn <span class="text-danger">*</span></label>
                <input type="text" name="giai_doan" class="form-control" required value="<?= htmlspecialchars($record['giai_doan']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Việc cần làm <span class="text-danger">*</span></label>
                <textarea name="viec_can_lam" class="form-control" rows="3" required><?= htmlspecialchars($record['viec_can_lam']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Lưu ý</label>
                <textarea name="luu_y" class="form-control" rows="3"><?= htmlspecialchars($record['luu_y'] ?? '') ?></textarea>
            </div>
            <div class="col-12 d-flex gap-2 pt-3 border-top mt-3">
                <button class="btn btn-primary-custom"><i class="fas fa-paper-plane me-1"></i>Cập nhật và gửi duyệt lại</button>
                <a href="<?= BASE_URL ?>/can-bo/lich-thoi-vu" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
