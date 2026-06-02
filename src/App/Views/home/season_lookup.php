<?php
/** @var array $districts */
/** @var int|null $selectedUnitId */
/** @var array $seasons */
/** @var int $selectedSeason */
/** @var array $crops */
/** @var array $currentUser */
$monthNames = ['', 'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
?>
<div class="container py-4">

<div class="card-custom mb-4">
    <div class="card-header-custom">
        <i class="fas fa-calendar-alt me-1"></i> Tra cứu theo Vụ / Mùa
    </div>
    <div class="card-body">
        <form action="<?= BASE_URL ?>/tra-cuu/vu-mua" method="GET" class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Xã / Phường</label>
                <select class="form-select" name="don_vi">
                    <option value="0" <?= empty($selectedUnitId) ? 'selected' : '' ?>>Tất cả xã / phường</option>
                    <?php foreach ($districts as $district): ?>
                        <option value="<?= (int)$district['id'] ?>" <?= (int)$selectedUnitId === (int)$district['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($district['ten_don_vi']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Vụ / Mùa</label>
                <select class="form-select" name="vu">
                    <option value="">Tất cả vụ mùa</option>
                    <?php foreach ($seasons as $season): ?>
                        <option value="<?= (int)$season['id'] ?>" <?= (int)$selectedSeason === (int)$season['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($season['ten_vu']) ?> (T<?= (int)$season['thang_bat_dau'] ?>–T<?= (int)$season['thang_ket_thuc'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary-custom w-100"><i class="fas fa-search me-1"></i>Tra cứu</button>
            </div>
        </form>
    </div>
</div>

<!-- Season Overview -->
<?php if (!empty($seasons)): ?>
<div class="mb-4">
    <h3 class="section-title"><i class="fas fa-layer-group"></i> Các vụ mùa tại Sơn La</h3>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach ($seasons as $season): ?>
            <a href="<?= BASE_URL ?>/tra-cuu/vu-mua?don_vi=<?= (int)$selectedUnitId ?>&vu=<?= (int)$season['id'] ?>"
               class="season-chip <?= (int)$selectedSeason === (int)$season['id'] ? 'active' : '' ?> text-decoration-none">
                <i class="fas fa-leaf"></i>
                <?= htmlspecialchars($season['ten_vu']) ?>
                <small>(T<?= (int)$season['thang_bat_dau'] ?>–T<?= (int)$season['thang_ket_thuc'] ?>)</small>
            </a>
        <?php endforeach; ?>
    </div>
    <?php
    $selectedSeasonData = null;
    foreach ($seasons as $s) {
        if ((int)$selectedSeason === (int)$s['id']) { $selectedSeasonData = $s; break; }
    }
    if ($selectedSeasonData && !empty($selectedSeasonData['dac_thu_son_la'])): ?>
        <div class="alert alert-info mt-3 mb-0" style="font-size:.88rem;">
            <i class="fas fa-info-circle me-1"></i>
            <strong><?= htmlspecialchars($selectedSeasonData['ten_vu']) ?>:</strong>
            <?= htmlspecialchars($selectedSeasonData['dac_thu_son_la']) ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Results -->
<h3 class="section-title"><i class="fas fa-seedling"></i> Cây trồng phù hợp</h3>
<?php if (empty($crops)): ?>
    <div class="empty-state card-custom">
        <i class="fas fa-leaf d-block"></i>
        <p>Không có cây trồng phù hợp với bộ lọc hiện tại.<br>Hãy thử chọn vụ mùa hoặc đơn vị khác.</p>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($crops as $crop): ?>
            <div class="col-md-6 col-lg-4">
                <div class="crop-card">
                    <?php if (!empty($crop['anh_chinh'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($crop['anh_chinh']) ?>" class="rounded mb-2" style="width:100%;max-height:160px;object-fit:cover;" alt="<?= htmlspecialchars($crop['ten_cay']) ?>">
                    <?php endif; ?>
                    <div class="crop-name"><?= htmlspecialchars($crop['ten_cay']) ?></div>
                    <div class="crop-local-name"><?= htmlspecialchars($crop['ten_dia_phuong'] ?: 'Tên địa phương đang cập nhật') ?></div>
                    <span class="crop-type-badge"><i class="fas fa-tag"></i> <?= htmlspecialchars($crop['ten_loai']) ?></span>
                    <?php if (!empty($crop['dac_diem'])): ?>
                        <p class="small text-muted mt-2 mb-1"><i class="fas fa-clipboard-list me-1"></i><?= htmlspecialchars(mb_strlen($crop['dac_diem']) > 80 ? mb_substr($crop['dac_diem'], 0, 77) . '...' : $crop['dac_diem']) ?></p>
                    <?php endif; ?>
                    <?php
                    $summary = $crop['mo_ta'] ?? '';
                    $summary = mb_strlen($summary) > 100 ? mb_substr($summary, 0, 97) . '...' : $summary;
                    ?>
                    <p class="crop-desc"><?= htmlspecialchars($summary ?: 'Đang cập nhật mô tả') ?></p>
                    <a href="<?= BASE_URL ?>/cay-trong/<?= (int)$crop['id'] ?>?don_vi=<?= (int)$selectedUnitId ?>&ref=vu-mua&vu=<?= (int)$selectedSeason ?>" class="btn btn-outline-custom btn-sm mt-auto">
                        <i class="fas fa-arrow-right me-1"></i>Xem lịch và kỹ thuật
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include ROOT_PATH . '/src/App/Views/layouts/_pagination.php'; ?>
</div>
