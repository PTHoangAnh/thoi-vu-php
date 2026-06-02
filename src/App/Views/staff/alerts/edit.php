<?php
/** @var array $alert */
/** @var array $crops */
/** @var array $currentUser */

function toDatetimeLocal($value) {
    if (empty($value)) {
        return '';
    }
    $ts = strtotime((string)$value);
    if (!$ts) {
        return '';
    }
    return date('Y-m-d\TH:i', $ts);
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 fw-bold mb-0"><i class="fas fa-edit me-2" style="color:var(--primary);"></i>Sửa cảnh báo thời vụ</h1>
    <a href="<?= BASE_URL ?>/can-bo/canh-bao" class="btn btn-outline-custom btn-sm"><i class="fas fa-arrow-left me-1"></i>Quay lại</a>
</div>

<?php if (($alert['trang_thai'] ?? '') === 'an' && !empty($alert['ghi_chu_duyet'])): ?>
    <div class="alert alert-warning d-flex align-items-start gap-2 mb-4">
        <i class="fas fa-comment-dots mt-1"></i>
        <div>
            <strong>Lý do trả lại:</strong><br>
            <?= nl2br(htmlspecialchars($alert['ghi_chu_duyet'])) ?>
        </div>
    </div>
<?php endif; ?>

<div class="card-custom">
    <div class="card-header-custom"><i class="fas fa-bell me-1"></i> Nội dung cảnh báo</div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/can-bo/canh-bao/cap-nhat/<?= (int)$alert['id'] ?>" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                <input type="text" name="tieu_de" class="form-control" required value="<?= htmlspecialchars($alert['tieu_de']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Loại cảnh báo</label>
                <select class="form-select" name="loai_canh_bao">
                    <?php
                    $types = [
                        'thoi_tiet' => 'Thời tiết',
                        'sau_benh' => 'Sâu bệnh',
                        'thoi_vu' => 'Thời vụ khẩn',
                    ];
                    foreach ($types as $key => $label):
                    ?>
                        <option value="<?= htmlspecialchars($key) ?>" <?= ($alert['loai_canh_bao'] ?? '') === $key ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Cây liên quan</label>
                <select class="form-select" name="id_cay">
                    <option value="">Không chỉ định</option>
                    <?php foreach ($crops as $crop): ?>
                        <option value="<?= (int)$crop['id'] ?>" <?= !empty($alert['id_cay']) && (int)$alert['id_cay'] === (int)$crop['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($crop['ten_cay']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Thời gian bắt đầu <span class="text-danger">*</span></label>
                <input type="datetime-local" name="thoi_gian_bat_dau" class="form-control" required value="<?= htmlspecialchars(toDatetimeLocal($alert['thoi_gian_bat_dau'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Thời gian kết thúc <span class="text-danger">*</span></label>
                <input type="datetime-local" name="thoi_gian_ket_thuc" class="form-control" required value="<?= htmlspecialchars(toDatetimeLocal($alert['thoi_gian_ket_thuc'] ?? '')) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Nội dung cảnh báo <span class="text-danger">*</span></label>
                <textarea name="noi_dung" class="form-control" rows="4" required><?= htmlspecialchars($alert['noi_dung']) ?></textarea>
            </div>

            <div class="col-12 d-flex gap-2 pt-3 border-top mt-3">
                <button class="btn btn-primary-custom"><i class="fas fa-paper-plane me-1"></i>Cập nhật và gửi duyệt lại</button>
                <a href="<?= BASE_URL ?>/can-bo/canh-bao" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
