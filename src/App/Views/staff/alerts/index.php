<?php
/** @var array $alerts */
/** @var array $crops */
/** @var array $currentUser */

function alertStatusBadge($status) {
    return match($status) {
        'nhap' => '<span class="status-badge status-pending">Đang chờ duyệt</span>',
        'hien_thi' => '<span class="status-badge status-approved">Đăng thành công</span>',
        'an' => '<span class="status-badge status-rejected">Không đăng thành công / Đã bị trả lại</span>',
        'het_han' => '<span class="status-badge status-hidden">Hết hạn</span>',
        default => '<span class="status-badge status-draft">' . htmlspecialchars((string)$status) . '</span>',
    };
}

function alertExcerpt($text, $max = 140) {
    $text = trim((string)$text);
    if ($text === '') {
        return '—';
    }
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $max, '...');
    }
    return strlen($text) > $max ? substr($text, 0, $max - 3) . '...' : $text;
}
?>
<h1 class="h4 fw-bold mb-4"><i class="fas fa-exclamation-triangle me-2" style="color:var(--danger);"></i>Đăng cảnh báo thời vụ</h1>

<!-- Add Form -->
<div class="card-custom mb-4">
    <div class="card-header-custom"><i class="fas fa-plus me-1"></i> Tạo cảnh báo mới</div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/can-bo/canh-bao/luu" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                <input type="text" name="tieu_de" class="form-control" placeholder="Ví dụ: Cảnh báo sương muối tại Mộc Châu" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Loại cảnh báo</label>
                <select class="form-select" name="loai_canh_bao">
                    <option value="thoi_tiet">Thời tiết</option>
                    <option value="sau_benh">Sâu bệnh</option>
                    <option value="thoi_vu">Thời vụ khẩn</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Cây liên quan</label>
                <select class="form-select" name="id_cay">
                    <option value="">Không chỉ định</option>
                    <?php foreach ($crops as $crop): ?>
                        <option value="<?= (int)$crop['id'] ?>"><?= htmlspecialchars($crop['ten_cay']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Thời gian bắt đầu <span class="text-danger">*</span></label>
                <input type="datetime-local" name="thoi_gian_bat_dau" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Thời gian kết thúc <span class="text-danger">*</span></label>
                <input type="datetime-local" name="thoi_gian_ket_thuc" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Nội dung cảnh báo <span class="text-danger">*</span></label>
                <textarea name="noi_dung" class="form-control" rows="3" placeholder="Mô tả chi tiết tình hình, khuyến cáo cho nông dân..." required></textarea>
            </div>
            <div class="col-12">
                <button class="btn btn-primary-custom"><i class="fas fa-bullhorn me-1"></i>Đăng cảnh báo</button>
            </div>
        </form>
    </div>
</div>

<!-- List -->
<h3 class="section-title"><i class="fas fa-list"></i> Cảnh báo đã đăng</h3>
<?php if (empty($alerts)): ?>
    <div class="empty-state card-custom">
        <i class="fas fa-bell-slash d-block"></i>
        <p>Bạn chưa đăng cảnh báo nào.</p>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($alerts as $alert): ?>
            <?php
            $alertClass = match($alert['loai_canh_bao']) {
                'thoi_tiet' => 'alert-weather',
                'sau_benh' => 'alert-pest',
                default => '',
            };
            $typeName = match($alert['loai_canh_bao']) {
                'thoi_tiet' => 'Thời tiết',
                'sau_benh' => 'Sâu bệnh',
                'thoi_vu' => 'Thời vụ khẩn',
                default => $alert['loai_canh_bao'],
            };
            ?>
            <div class="col-md-6">
                <div class="alert-card <?= $alertClass ?> h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="alert-title"><?= htmlspecialchars($alert['tieu_de']) ?></div>
                        <span class="alert-type-badge bg-danger bg-opacity-10 text-danger"><?= htmlspecialchars($typeName) ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <?= alertStatusBadge($alert['trang_thai'] ?? '') ?>
                        <span class="small text-muted"><i class="fas fa-clock me-1"></i><?= htmlspecialchars($alert['ngay_tao'] ?? '') ?></span>
                    </div>
                    <p class="small mb-2"><?= nl2br(htmlspecialchars(alertExcerpt($alert['noi_dung'] ?? ''))) ?></p>
                    <div class="small text-muted">
                        <i class="fas fa-clock me-1"></i>Từ <?= htmlspecialchars($alert['thoi_gian_bat_dau']) ?>
                        đến <?= htmlspecialchars($alert['thoi_gian_ket_thuc']) ?>
                    </div>
                    <?php if (!empty($alert['ten_cay'])): ?>
                        <div class="small text-muted mt-1"><i class="fas fa-leaf me-1"></i><?= htmlspecialchars($alert['ten_cay']) ?></div>
                    <?php endif; ?>

                    <?php if (($alert['trang_thai'] ?? '') === 'an' && !empty($alert['ghi_chu_duyet'])): ?>
                        <div class="mt-2 p-2 rounded" style="background: rgba(255,193,7,.15); font-size:.85rem;">
                            <strong>Lý do trả lại:</strong><br>
                            <?= nl2br(htmlspecialchars($alert['ghi_chu_duyet'])) ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2 mt-3">
                        <?php if (($alert['trang_thai'] ?? '') !== 'hien_thi'): ?>
                            <a href="<?= BASE_URL ?>/can-bo/canh-bao/sua/<?= (int)$alert['id'] ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-edit me-1"></i>Sửa
                            </a>
                            <?php if (($alert['trang_thai'] ?? '') === 'an'): ?>
                                <form method="POST" action="<?= BASE_URL ?>/can-bo/canh-bao/gui-duyet/<?= (int)$alert['id'] ?>" class="d-inline">
                                    <button class="btn btn-outline-success btn-sm" title="Gửi lại duyệt"><i class="fas fa-paper-plane me-1"></i>Gửi lại</button>
                                </form>
                            <?php endif; ?>
                            <form method="POST" action="<?= BASE_URL ?>/can-bo/canh-bao/xoa/<?= (int)$alert['id'] ?>" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa cảnh báo này?');">
                                <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash me-1"></i>Xóa</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted small">Cảnh báo đang hiển thị</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
