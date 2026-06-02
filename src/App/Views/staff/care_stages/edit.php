<?php
/** @var array $record */
/** @var array|null $crop */
/** @var array $currentUser */
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 fw-bold mb-0"><i class="fas fa-edit me-2" style="color:var(--primary);"></i>Sửa kỹ thuật chăm sóc</h1>
    <a href="<?= BASE_URL ?>/can-bo/ky-thuat" class="btn btn-outline-custom btn-sm"><i class="fas fa-arrow-left me-1"></i>Quay lại</a>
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
    <div class="card-header-custom"><i class="fas fa-book-open me-1"></i> <?= htmlspecialchars($crop['ten_cay'] ?? 'Cây trồng') ?> — Giai đoạn #<?= (int)$record['thu_tu'] ?></div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/can-bo/ky-thuat/cap-nhat/<?= (int)$record['id'] ?>" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tên giai đoạn <span class="text-danger">*</span></label>
                <input type="text" name="ten_giai_doan" class="form-control" required value="<?= htmlspecialchars($record['ten_giai_doan']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Thời gian kể từ gieo</label>
                <input type="text" name="thoi_gian_ke_tu_gieo" class="form-control" value="<?= htmlspecialchars($record['thoi_gian_ke_tu_gieo'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Nội dung kỹ thuật <span class="text-danger">*</span></label>
                <textarea name="noi_dung_ky_thuat" class="form-control" rows="4" required><?= htmlspecialchars($record['noi_dung_ky_thuat']) ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tưới nước</label>
                <textarea name="tuoi_nuoc" class="form-control" rows="3"><?= htmlspecialchars($record['tuoi_nuoc'] ?? '') ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Bón phân</label>
                <textarea name="bon_phan" class="form-control" rows="3"><?= htmlspecialchars($record['bon_phan'] ?? '') ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Sâu bệnh thường gặp</label>
                <textarea name="sau_benh_thuong_gap" class="form-control" rows="3"><?= htmlspecialchars($record['sau_benh_thuong_gap'] ?? '') ?></textarea>
            </div>
            <div class="col-12 d-flex gap-2 pt-3 border-top mt-3">
                <button class="btn btn-primary-custom"><i class="fas fa-paper-plane me-1"></i>Cập nhật và gửi duyệt lại</button>
                <a href="<?= BASE_URL ?>/can-bo/ky-thuat" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
