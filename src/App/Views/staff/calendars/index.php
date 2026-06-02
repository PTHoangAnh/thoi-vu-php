<?php
/** @var array $crops */
/** @var array $seasons */
/** @var array $records */
/** @var array $currentUser */
function calStatusBadge($status) {
    return match($status) {
        'da_duyet' => '<span class="status-badge status-approved">Đã duyệt</span>',
        'cho_duyet' => '<span class="status-badge status-pending">Chờ duyệt</span>',
        'tra_lai' => '<span class="status-badge status-rejected">Đã bị trả lại</span>',
        'an' => '<span class="status-badge status-hidden">Không đăng thành công</span>',
        default => '<span class="status-badge status-draft">' . htmlspecialchars($status) . '</span>',
    };
}
?>

<h1 class="h4 fw-bold mb-4"><i class="fas fa-calendar-alt me-2" style="color:var(--primary);"></i>Cập nhật lịch thời vụ</h1>

<!-- Add Form -->
<div class="card-custom mb-4">
    <div class="card-header-custom"><i class="fas fa-plus me-1"></i> Thêm lịch thời vụ mới</div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/can-bo/lich-thoi-vu/luu" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Cây trồng <span class="text-danger">*</span></label>
                <select class="form-select" name="id_cay" required>
                    <option value="">— Chọn cây —</option>
                    <?php foreach ($crops as $crop): ?>
                        <option value="<?= (int)$crop['id'] ?>"><?= htmlspecialchars($crop['ten_cay']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Vụ mùa <span class="text-danger">*</span></label>
                <select class="form-select" name="id_vu" required>
                    <option value="">— Chọn vụ —</option>
                    <?php foreach ($seasons as $season): ?>
                        <option value="<?= (int)$season['id'] ?>"><?= htmlspecialchars($season['ten_vu']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tháng <span class="text-danger">*</span></label>
                <input type="number" min="1" max="12" name="thang_xuat_hien" class="form-control" placeholder="1–12" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Giai đoạn <span class="text-danger">*</span></label>
                <input type="text" name="giai_doan" class="form-control" placeholder="Làm đất, Gieo, Thu hoạch..." required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Việc cần làm <span class="text-danger">*</span></label>
                <textarea name="viec_can_lam" class="form-control" rows="2" placeholder="Mô tả các công việc cần thực hiện..." required></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Lưu ý</label>
                <textarea name="luu_y" class="form-control" rows="2" placeholder="Những điểm cần chú ý đặc biệt..."></textarea>
            </div>
            <div class="col-12">
                <button class="btn btn-primary-custom"><i class="fas fa-save me-1"></i>Thêm lịch và gửi duyệt</button>
            </div>
        </form>
    </div>
</div>

<!-- List -->
<h3 class="section-title"><i class="fas fa-list"></i> Danh sách lịch thời vụ đã tạo</h3>
<div class="table-responsive">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Cây trồng</th>
                    <th>Vụ</th>
                    <th>Tháng</th>
                    <th>Giai đoạn</th>
                    <th>Trạng thái</th>
                    <th style="min-width:260px;">Lý do trả lại</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($records)): ?>
                    <tr><td colspan="7">
                        <div class="empty-state py-4">
                            <i class="fas fa-calendar-times d-block"></i>
                            <p class="mb-0">Chưa có bản ghi lịch thời vụ.</p>
                        </div>
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($records as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['ten_cay']) ?></td>
                            <td><span class="season-chip" style="font-size:.78rem; padding:.2rem .5rem;"><?= htmlspecialchars($row['ten_vu']) ?></span></td>
                            <td><strong style="color:var(--primary);">T<?= (int)$row['thang_xuat_hien'] ?></strong></td>
                            <td><?= htmlspecialchars($row['giai_doan']) ?></td>
                            <td><?= calStatusBadge($row['trang_thai']) ?></td>
                            <td>
                                <?php if (($row['trang_thai'] ?? '') === 'tra_lai' && !empty($row['ghi_chu_duyet'])): ?>
                                    <div class="small">
                                        <strong>Lý do trả lại:</strong><br>
                                        <?= nl2br(htmlspecialchars($row['ghi_chu_duyet'])) ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= BASE_URL ?>/can-bo/lich-thoi-vu/sua/<?= (int)$row['id'] ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-edit me-1"></i>Sửa
                                </a>
                                <?php if (($row['trang_thai'] ?? '') === 'tra_lai'): ?>
                                    <form method="POST" action="<?= BASE_URL ?>/can-bo/lich-thoi-vu/gui-duyet/<?= (int)$row['id'] ?>" class="d-inline">
                                        <button class="btn btn-outline-success btn-sm" title="Gửi lại duyệt"><i class="fas fa-paper-plane me-1"></i>Gửi lại</button>
                                    </form>
                                <?php endif; ?>
                                <?php if (($row['trang_thai'] ?? '') !== 'da_duyet'): ?>
                                    <form method="POST" action="<?= BASE_URL ?>/can-bo/lich-thoi-vu/xoa/<?= (int)$row['id'] ?>" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa bản ghi lịch thời vụ này?');">
                                        <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash me-1"></i>Xóa</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>
