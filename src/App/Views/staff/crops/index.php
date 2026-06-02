<?php
/** @var array $crops */
/** @var array $currentUser */
function cropStatusBadge($status) {
    return match($status) {
        'da_duyet' => '<span class="status-badge status-approved">Đã duyệt</span>',
        'cho_duyet' => '<span class="status-badge status-pending">Chờ duyệt</span>',
        'tra_lai' => '<span class="status-badge status-rejected">Đã bị trả lại</span>',
        'nhap' => '<span class="status-badge status-draft">Bản nháp</span>',
        'an' => '<span class="status-badge status-hidden">Không đăng thành công</span>',
        default => '<span class="status-badge status-draft">' . htmlspecialchars($status) . '</span>',
    };
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 fw-bold mb-0"><i class="fas fa-leaf me-2" style="color:var(--primary);"></i>Quản lý cây trồng</h1>
    <a href="<?= BASE_URL ?>/can-bo/cay-trong/tao" class="btn btn-primary-custom">
        <i class="fas fa-plus me-1"></i>Thêm cây trồng
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Tên cây</th>
                    <th>Loại</th>
                    <th>Trạng thái</th>
                    <th style="min-width:260px;">Lý do trả lại</th>
                    <th>Ngày tạo</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($crops)): ?>
                    <tr><td colspan="6">
                        <div class="empty-state py-4">
                            <i class="fas fa-seedling d-block"></i>
                            <p class="mb-0">Bạn chưa tạo cây trồng nào. Hãy bắt đầu bằng nút "Thêm cây trồng".</p>
                        </div>
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($crops as $crop): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($crop['ten_cay']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($crop['ten_dia_phuong'] ?: '—') ?></div>
                            </td>
                            <td><span class="crop-type-badge"><i class="fas fa-tag"></i> <?= htmlspecialchars($crop['ten_loai']) ?></span></td>
                            <td><?= cropStatusBadge($crop['trang_thai']) ?></td>
                            <td>
                                <?php if (($crop['trang_thai'] ?? '') === 'tra_lai' && !empty($crop['ghi_chu_duyet'])): ?>
                                    <div class="small">
                                        <strong>Lý do trả lại:</strong><br>
                                        <?= nl2br(htmlspecialchars($crop['ghi_chu_duyet'])) ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted" style="font-size:.85rem;"><?= htmlspecialchars($crop['ngay_tao']) ?></td>
                            <td class="text-end">
                                <a href="<?= BASE_URL ?>/can-bo/cay-trong/sua/<?= (int)$crop['id'] ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-edit me-1"></i>Sửa
                                </a>
                                <form method="POST" action="<?= BASE_URL ?>/can-bo/cay-trong/xoa/<?= (int)$crop['id'] ?>" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa cây trồng này?');">
                                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash me-1"></i>Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>
