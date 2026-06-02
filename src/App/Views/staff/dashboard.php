<?php
/** @var array $stats */
/** @var array $recentCrops */
/** @var array $recentCalendars */
/** @var array $recentCareStages */
/** @var array $currentUser */
function staffStatusBadge($status) {
    return match($status) {
        'da_duyet' => '<span class="status-badge status-approved">Đã duyệt</span>',
        'cho_duyet' => '<span class="status-badge status-pending">Chờ duyệt</span>',
        'tra_lai' => '<span class="status-badge status-rejected">Đã bị trả lại</span>',
        'nhap' => '<span class="status-badge status-draft">Bản nháp</span>',
        'an' => '<span class="status-badge status-hidden">Không đăng thành công</span>',
        default => '<span class="status-badge status-draft">' . htmlspecialchars($status) . '</span>',
    };
}

function staffExcerpt($text, $max = 120) {
    $text = (string)$text;
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $max, '...');
    }
    return strlen($text) > $max ? substr($text, 0, $max - 3) . '...' : $text;
}
?>

<h1 class="h4 fw-bold mb-4"><i class="fas fa-tachometer-alt me-2" style="color:var(--primary);"></i>Bảng điều khiển cán bộ</h1>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card stat-green">
            <div class="stat-icon bg-green"><i class="fas fa-leaf"></i></div>
            <div class="stat-value"><?= (int)$stats['total_crops'] ?></div>
            <div class="stat-label">Cây trồng đã tạo</div>
            <div class="stat-sub">Chờ duyệt: <?= (int)$stats['pending_crops'] ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-blue">
            <div class="stat-icon bg-blue"><i class="fas fa-calendar-alt"></i></div>
            <div class="stat-value"><?= (int)$stats['total_calendars'] ?></div>
            <div class="stat-label">Lịch thời vụ</div>
            <div class="stat-sub">Chờ duyệt: <?= (int)$stats['pending_calendars'] ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-orange">
            <div class="stat-icon bg-orange"><i class="fas fa-book-open"></i></div>
            <div class="stat-value"><?= (int)$stats['total_care_stages'] ?></div>
            <div class="stat-label">Kỹ thuật chăm sóc</div>
            <div class="stat-sub">Chờ duyệt: <?= (int)$stats['pending_care_stages'] ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-red">
            <div class="stat-icon bg-red"><i class="fas fa-bell"></i></div>
            <div class="stat-value"><?= (int)$stats['active_alerts'] ?></div>
            <div class="stat-label">Cảnh báo đang hiển thị</div>
            <div class="stat-sub">Đang hoạt động</div>
        </div>
    </div>
</div>

<!-- Recent Data -->
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-custom h-100">
            <div class="card-header-custom"><i class="fas fa-leaf me-1"></i> Cây trồng gần đây</div>
            <div class="card-body p-0">
                <?php if (empty($recentCrops)): ?>
                    <div class="empty-state py-4"><p class="mb-0">Chưa có dữ liệu</p></div>
                <?php else: ?>
                    <?php foreach ($recentCrops as $item): ?>
                        <div class="px-3 py-2 border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold" style="font-size:.88rem;"><?= htmlspecialchars($item['ten_cay']) ?></span>
                                <?= staffStatusBadge($item['trang_thai']) ?>
                            </div>
                            <?php if (($item['trang_thai'] ?? '') === 'tra_lai' && !empty($item['ghi_chu_duyet'])): ?>
                                <div class="small text-muted mt-1"><strong>Lý do trả lại:</strong> <?= htmlspecialchars(staffExcerpt($item['ghi_chu_duyet'], 120)) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-custom h-100">
            <div class="card-header-custom"><i class="fas fa-calendar-alt me-1"></i> Lịch thời vụ gần đây</div>
            <div class="card-body p-0">
                <?php if (empty($recentCalendars)): ?>
                    <div class="empty-state py-4"><p class="mb-0">Chưa có dữ liệu</p></div>
                <?php else: ?>
                    <?php foreach ($recentCalendars as $item): ?>
                        <div class="px-3 py-2 border-bottom">
                            <div class="fw-semibold" style="font-size:.88rem;"><?= htmlspecialchars($item['ten_cay']) ?></div>
                            <div class="small text-muted">T<?= (int)$item['thang_xuat_hien'] ?> — <?= htmlspecialchars($item['giai_doan']) ?></div>
                            <?php if (($item['trang_thai'] ?? '') === 'tra_lai' && !empty($item['ghi_chu_duyet'])): ?>
                                <div class="small text-muted mt-1"><strong>Lý do trả lại:</strong> <?= htmlspecialchars(staffExcerpt($item['ghi_chu_duyet'], 120)) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-custom h-100">
            <div class="card-header-custom"><i class="fas fa-book-open me-1"></i> Kỹ thuật gần đây</div>
            <div class="card-body p-0">
                <?php if (empty($recentCareStages)): ?>
                    <div class="empty-state py-4"><p class="mb-0">Chưa có dữ liệu</p></div>
                <?php else: ?>
                    <?php foreach ($recentCareStages as $item): ?>
                        <div class="px-3 py-2 border-bottom">
                            <div class="fw-semibold" style="font-size:.88rem;"><?= htmlspecialchars($item['ten_cay']) ?></div>
                            <div class="small text-muted">Bước <?= (int)$item['thu_tu'] ?> — <?= htmlspecialchars($item['ten_giai_doan']) ?></div>
                            <?php if (($item['trang_thai'] ?? '') === 'tra_lai' && !empty($item['ghi_chu_duyet'])): ?>
                                <div class="small text-muted mt-1"><strong>Lý do trả lại:</strong> <?= htmlspecialchars(staffExcerpt($item['ghi_chu_duyet'], 120)) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
