<?php
/** @var array $districts */
/** @var int|null $selectedUnitId */
/** @var array $alerts */
/** @var array|null $weather */
/** @var array $currentUser */
?>
<div class="container py-4">
<div class="card-custom mb-4">
    <div class="card-header-custom">
        <i class="fas fa-exclamation-triangle me-1"></i> Cảnh báo thời vụ và sâu bệnh
    </div>
    <div class="card-body">
        <form action="<?= BASE_URL ?>/canh-bao" method="GET" class="row g-3">
            <div class="col-md-10">
                <label class="form-label">Chọn xã / phường</label>
                <select class="form-select" name="don_vi" onchange="this.form.submit()">
                    <?php foreach ($districts as $district): ?>
                        <option value="<?= (int)$district['id'] ?>" <?= (int)$selectedUnitId === (int)$district['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($district['ten_don_vi']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary-custom w-100"><i class="fas fa-filter me-1"></i>Lọc</button>
            </div>
        </form>
    </div>
</div>

<!-- Auto Weather Alerts -->
<?php if (!empty($weather['alerts'])): ?>
    <div class="card-custom mb-4">
        <div class="card-header-custom" style="background:var(--warning-50); color:var(--warning);">
            <i class="fas fa-cloud-sun-rain me-1"></i> Cảnh báo tự động từ thời tiết
        </div>
        <div class="card-body p-0">
            <?php foreach ($weather['alerts'] as $warning): ?>
                <div class="px-3 py-2 border-bottom d-flex align-items-start gap-2" style="font-size:.88rem;">
                    <i class="fas fa-exclamation-circle text-warning mt-1"></i>
                    <span><?= htmlspecialchars($warning) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Manual Alerts -->
<h3 class="section-title"><i class="fas fa-bell"></i> Cảnh báo từ cán bộ kỹ thuật</h3>
<?php if (empty($alerts)): ?>
    <div class="empty-state card-custom">
        <i class="fas fa-shield-alt d-block"></i>
        <p>Không có cảnh báo đang hiệu lực cho khu vực này.<br>Hệ thống sẽ tự động cập nhật khi có thông tin mới.</p>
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
            $typeColor = match($alert['loai_canh_bao']) {
                'thoi_tiet' => 'bg-info bg-opacity-10 text-info',
                'sau_benh' => 'bg-warning bg-opacity-10 text-warning',
                default => 'bg-danger bg-opacity-10 text-danger',
            };
            ?>
            <div class="col-md-6">
                <div class="alert-card <?= $alertClass ?> h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="alert-title"><?= htmlspecialchars($alert['tieu_de']) ?></div>
                        <span class="alert-type-badge <?= $typeColor ?>"><?= htmlspecialchars($typeName) ?></span>
                    </div>
                    <div class="small text-muted mb-2">
                        <i class="fas fa-map-pin me-1"></i>Phạm vi: <?= htmlspecialchars($alert['ten_don_vi'] ?? 'Toàn tỉnh') ?>
                        <?php if (!empty($alert['ten_cay'])): ?>
                            · <i class="fas fa-leaf me-1"></i><?= htmlspecialchars($alert['ten_cay']) ?>
                        <?php endif; ?>
                    </div>
                    <p class="small mb-2"><?= nl2br(htmlspecialchars($alert['noi_dung'])) ?></p>
                    <div class="small text-muted">
                        <i class="fas fa-clock me-1"></i>Hiệu lực đến: <?= htmlspecialchars($alert['thoi_gian_ket_thuc']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
</div>
