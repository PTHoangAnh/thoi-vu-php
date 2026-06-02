<?php
/** @var array $districts */
/** @var int|null $selectedUnitId */
/** @var array $crop */
/** @var array $calendars */
/** @var array $careStages */
/** @var array $alerts */
/** @var array|null $weather */
/** @var array $currentUser */
$selectedName = '';
foreach ($districts as $d) {
    if ((int)$d['id'] === (int)$selectedUnitId) { $selectedName = $d['ten_don_vi']; break; }
}
$monthNames = ['', 'T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'];

// Build timeline data
$calendarMonths = [];
foreach ($calendars as $row) {
    $calendarMonths[(int)$row['thang_xuat_hien']] = $row['giai_doan'];
}
?>
<div class="container py-4">

<!-- Back navigation -->
<?php
$ref = $_GET['ref'] ?? '';
if ($ref === 'vu-mua') {
    $backUrl = BASE_URL . '/tra-cuu/vu-mua?don_vi=' . (int)$selectedUnitId . '&vu=' . (int)($_GET['vu'] ?? 0);
    $backLabel = 'Quay lại tra cứu theo vụ';
} elseif ($ref === 'cay-trong') {
    $backUrl = BASE_URL . '/tra-cuu/cay-trong?don_vi=' . (int)$selectedUnitId;
    $backLabel = 'Quay lại tra cứu theo cây';
} else {
    $backUrl = BASE_URL . '/';
    $backLabel = 'Quay lại trang chủ';
}
?>
<div class="mb-3">
    <a href="<?= $backUrl ?>" class="btn btn-outline-custom btn-sm">
        <i class="fas fa-arrow-left me-1"></i><?= $backLabel ?>
    </a>
</div>

<!-- Crop Header -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card-custom h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <div>
                        <h1 class="h3 fw-bold mb-1" style="color:var(--primary-dark);"><?= htmlspecialchars($crop['ten_cay']) ?></h1>
                        <div class="text-muted"><?= htmlspecialchars($crop['ten_dia_phuong'] ?: 'Tên địa phương đang cập nhật') ?></div>
                    </div>
                    <span class="crop-type-badge" style="font-size:.85rem; padding:.35rem .85rem;">
                        <i class="fas fa-tag"></i> <?= htmlspecialchars($crop['ten_loai']) ?>
                    </span>
                </div>

                <?php if (!empty($crop['anh_chinh'])): ?>
                    <div class="mb-3">
                        <button type="button" class="btn p-0 border-0 w-100" data-bs-toggle="modal" data-bs-target="#cropImageModal">
                            <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($crop['anh_chinh']) ?>" class="rounded-3 w-100" style="max-height:260px;object-fit:cover;" alt="<?= htmlspecialchars($crop['ten_cay']) ?>">
                        </button>
                    </div>
                    <div class="modal fade" id="cropImageModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Ảnh cây trồng</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($crop['anh_chinh']) ?>" class="w-100" style="max-height:80vh;object-fit:contain;" alt="<?= htmlspecialchars($crop['ten_cay']) ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="p-3 rounded-3" style="background:var(--primary-50);">
                            <h6 class="fw-bold mb-2"><i class="fas fa-info-circle text-primary me-1"></i>Mô tả</h6>
                            <p class="mb-0" style="font-size:.9rem;"><?= nl2br(htmlspecialchars($crop['mo_ta'] ?: 'Đang cập nhật')) ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100">
                            <h6 class="fw-bold mb-2"><i class="fas fa-clipboard-list text-success me-1"></i>Đặc điểm</h6>
                            <p class="mb-0 small"><?= nl2br(htmlspecialchars($crop['dac_diem'] ?: 'Đang cập nhật')) ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100">
                            <h6 class="fw-bold mb-2"><i class="fas fa-mountain text-warning me-1"></i>Điều kiện đất</h6>
                            <p class="mb-0 small"><?= nl2br(htmlspecialchars($crop['dieu_kien_dat'] ?: 'Đang cập nhật')) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Weather -->
    <div class="col-lg-4">
        <?php if (!empty($weather)): ?>
            <div class="weather-widget mb-3">
                <div class="small opacity-75 mb-2"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($selectedName) ?></div>
                <div class="weather-temp"><?= htmlspecialchars((string)($weather['current']['temperature'] ?? '--')) ?>°C</div>
                <div class="weather-desc mt-1"><?= htmlspecialchars($weather['current']['description'] ?? 'Không xác định') ?></div>
                <div class="d-flex gap-3 mt-2">
                    <div class="weather-detail"><i class="fas fa-tint me-1"></i><?= htmlspecialchars((string)($weather['current']['precipitation'] ?? '--')) ?> mm</div>
                    <div class="weather-detail"><i class="fas fa-wind me-1"></i><?= htmlspecialchars((string)($weather['current']['wind_speed'] ?? '--')) ?> km/h</div>
                </div>
            </div>
            <?php if (!empty($weather['alerts'])): ?>
                <div class="card-custom">
                    <div class="card-body p-0">
                        <?php foreach ($weather['alerts'] as $wa): ?>
                            <div class="px-3 py-2 border-bottom" style="font-size:.85rem;">
                                <i class="fas fa-exclamation-triangle text-warning me-1"></i><?= htmlspecialchars($wa) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="card-custom">
                <div class="card-body text-center text-muted">
                    <i class="fas fa-cloud d-block mb-2" style="font-size:2rem; opacity:.3;"></i>
                    Không có dữ liệu thời tiết.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Timeline Bar -->
<div class="card-custom mb-4">
    <div class="card-header-custom"><i class="fas fa-calendar-alt me-1"></i> Lịch thời vụ theo tháng</div>
    <div class="card-body">
        <?php if (empty($calendars)): ?>
            <div class="empty-state py-3">
                <i class="fas fa-calendar-times d-block"></i>
                <p class="mb-0">Chưa có lịch thời vụ được duyệt cho đơn vị này.</p>
            </div>
        <?php else: ?>
            <!-- Visual Timeline -->
            <div class="mb-4">
                <div class="timeline-bar">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <div class="month-cell <?= isset($calendarMonths[$m]) ? 'active' : '' ?>" title="<?= isset($calendarMonths[$m]) ? htmlspecialchars($calendarMonths[$m]) : '' ?>">
                            <?= $monthNames[$m] ?>
                        </div>
                    <?php endfor; ?>
                </div>
                <div class="d-flex gap-3 mt-2" style="font-size:.78rem;">
                    <span><span class="d-inline-block rounded" style="width:12px;height:12px;background:var(--primary);vertical-align:middle;"></span> Có hoạt động</span>
                    <span><span class="d-inline-block rounded" style="width:12px;height:12px;background:#e9ecef;vertical-align:middle;"></span> Không có hoạt động</span>
                </div>
            </div>

            <!-- Detail Table -->
            <div class="table-responsive">
                <table class="table table-hover text-nowrap mb-0">
                        <thead>
                            <tr>
                                <th style="width:80px;">Tháng</th>
                                <th>Vụ</th>
                                <th>Giai đoạn</th>
                                <th>Việc cần làm</th>
                                <th>Lưu ý</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($calendars as $row): ?>
                                <tr>
                                    <td><span class="fw-bold" style="color:var(--primary);">T<?= (int)$row['thang_xuat_hien'] ?></span></td>
                                    <td><span class="season-chip" style="font-size:.78rem; padding:.2rem .6rem;"><?= htmlspecialchars($row['ten_vu']) ?></span></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['giai_doan']) ?></td>
                                    <td style="font-size:.88rem;"><?= nl2br(htmlspecialchars($row['viec_can_lam'])) ?></td>
                                    <td class="text-muted" style="font-size:.85rem;"><?= nl2br(htmlspecialchars($row['luu_y'] ?: '—')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Care Stages -->
<div class="card-custom mb-4">
    <div class="card-header-custom"><i class="fas fa-book-open me-1"></i> Kỹ thuật chăm sóc theo giai đoạn</div>
    <div class="card-body">
        <?php if (empty($careStages)): ?>
            <div class="empty-state py-3">
                <i class="fas fa-book d-block"></i>
                <p class="mb-0">Chưa có hướng dẫn kỹ thuật được duyệt.</p>
            </div>
        <?php else: ?>
            <div class="care-stepper">
                <?php foreach ($careStages as $stage): ?>
                    <div class="care-step">
                        <div class="step-title">
                            Bước <?= (int)$stage['thu_tu'] ?> — <?= htmlspecialchars($stage['ten_giai_doan']) ?>
                        </div>
                        <div class="step-time"><i class="fas fa-clock me-1"></i><?= htmlspecialchars($stage['thoi_gian_ke_tu_gieo'] ?: 'Đang cập nhật') ?></div>
                        <div class="step-content">
                            <p><strong><i class="fas fa-cog me-1"></i>Nội dung kỹ thuật:</strong><br><?= nl2br(htmlspecialchars($stage['noi_dung_ky_thuat'])) ?></p>
                            <p><strong><i class="fas fa-tint me-1"></i>Tưới nước:</strong><br><?= nl2br(htmlspecialchars($stage['tuoi_nuoc'] ?: 'Đang cập nhật')) ?></p>
                            <p><strong><i class="fas fa-flask me-1"></i>Bón phân:</strong><br><?= nl2br(htmlspecialchars($stage['bon_phan'] ?: 'Đang cập nhật')) ?></p>
                            <p><strong><i class="fas fa-bug me-1"></i>Sâu bệnh thường gặp:</strong><br><?= nl2br(htmlspecialchars($stage['sau_benh_thuong_gap'] ?: 'Đang cập nhật')) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Related Alerts -->
<div class="card-custom">
    <div class="card-header-custom"><i class="fas fa-bell me-1"></i> Cảnh báo liên quan</div>
    <div class="card-body">
        <?php if (empty($alerts)): ?>
            <div class="text-center text-muted py-3">
                <i class="fas fa-check-circle text-success me-1"></i>Chưa có cảnh báo liên quan đến cây trồng này.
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
                        'thoi_vu' => 'Thời vụ',
                        default => $alert['loai_canh_bao'],
                    };
                    ?>
                    <div class="col-md-6">
                        <div class="alert-card <?= $alertClass ?> h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="alert-title"><?= htmlspecialchars($alert['tieu_de']) ?></div>
                                <span class="alert-type-badge bg-danger bg-opacity-10 text-danger"><?= htmlspecialchars($typeName) ?></span>
                            </div>
                            <p class="small mb-1"><?= nl2br(htmlspecialchars($alert['noi_dung'])) ?></p>
                            <div class="small text-muted">
                                <i class="fas fa-clock me-1"></i>Hiệu lực đến: <?= htmlspecialchars($alert['thoi_gian_ket_thuc']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</div>
