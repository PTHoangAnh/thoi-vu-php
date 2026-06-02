<?php
/** @var array $districts */
/** @var int|null $selectedUnitId */
/** @var int $weatherUnitId */
/** @var int $month */
/** @var array|null $weather */
/** @var array $activeSeasons */
/** @var array $recommendedCrops */
/** @var array $alerts */
/** @var array $newCrops */
/** @var array $currentUser */
$weatherUnitId = $weatherUnitId ?? ($selectedUnitId ?: 2);
$monthNames = ['', 'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
$selectedName = 'Tất cả';
foreach ($districts as $d) {
    if (!empty($selectedUnitId) && (int)$d['id'] === (int)$selectedUnitId) { $selectedName = $d['ten_don_vi']; break; }
}
?>

<!-- HERO SECTION -->
<div class="hero-section">
    <div class="container position-relative">
        <i class="fas fa-cloud-sun-rain hero-icon-float"></i>
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1><i class="fas fa-seedling me-2"></i>Tra cứu Lịch thời vụ tỉnh Sơn La</h1>
                <p class="mb-4">Hỗ trợ nông dân tra cứu lịch mùa vụ, kỹ thuật chăm sóc cây trồng và cảnh báo thời tiết theo từng xã/phường.</p>
                <form action="<?= BASE_URL ?>/" method="GET" class="d-flex gap-2" style="max-width:440px;">
                    <select class="form-select" name="don_vi" onchange="this.form.submit()">
                        <option value="0" <?= empty($selectedUnitId) ? 'selected' : '' ?>>Tất cả xã / phường</option>
                        <?php foreach ($districts as $district): ?>
                            <option value="<?= (int)$district['id'] ?>" <?= (int)$selectedUnitId === (int)$district['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($district['ten_don_vi']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-light px-4" type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
<div class="row g-4">
    <!-- LEFT: Season Info + Recommended Crops -->
    <div class="col-lg-8">
        <!-- Current Season -->
        <div class="card-custom mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-title mb-0"><i class="fas fa-calendar-check"></i> <?= $monthNames[$month] ?? '' ?> — Vụ đang diễn ra</h2>
                    <span class="text-muted" style="font-size:.85rem;"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($selectedName) ?></span>
                </div>
                <?php if (!empty($activeSeasons)): ?>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($activeSeasons as $season): ?>
                            <span class="season-chip active">
                                <i class="fas fa-leaf"></i>
                                <?= htmlspecialchars($season['ten_vu']) ?>
                                <small class="opacity-75">(T<?= (int)$season['thang_bat_dau'] ?>–T<?= (int)$season['thang_ket_thuc'] ?>)</small>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Chưa có thông tin vụ mùa cho tháng hiện tại.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recommended Crops -->
        <h3 class="section-title"><i class="fas fa-lightbulb"></i> Mùa này nên trồng gì?</h3>
        <?php if (empty($recommendedCrops)): ?>
            <div class="empty-state card-custom">
                <i class="fas fa-seedling d-block"></i>
                <p>Chưa có dữ liệu gợi ý cho tháng này tại khu vực đã chọn.</p>
            </div>
        <?php else: ?>
            <div class="row g-3 mb-4">
                <?php foreach ($recommendedCrops as $crop): ?>
                    <div class="col-md-6">
                        <div class="crop-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (!empty($crop['anh_chinh'])): ?>
                                        <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($crop['anh_chinh']) ?>" class="rounded" style="width:48px;height:48px;object-fit:cover;" alt="">
                                    <?php else: ?>
                                        <div class="rounded d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:var(--primary-50);color:var(--primary);"><i class="fas fa-seedling"></i></div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="crop-name"><?= htmlspecialchars($crop['ten_cay']) ?></div>
                                        <div class="crop-local-name"><?= htmlspecialchars($crop['ten_dia_phuong'] ?: 'Tên phổ thông') ?></div>
                                    </div>
                                </div>
                                <span class="crop-type-badge"><i class="fas fa-tag"></i> <?= htmlspecialchars($crop['ten_loai']) ?></span>
                            </div>
                            <a class="btn btn-outline-custom btn-sm mt-auto" href="<?= BASE_URL ?>/cay-trong/<?= (int)$crop['id'] ?>?don_vi=<?= (int)$selectedUnitId ?>">
                                <i class="fas fa-arrow-right me-1"></i>Xem chi tiết
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- New Crops -->
        <?php if (!empty($newCrops)): ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="section-title mb-0"><i class="fas fa-seedling"></i> Cây trồng mới cập nhật</h3>
                <a href="<?= BASE_URL ?>/tra-cuu/cay-trong?don_vi=<?= (int)$selectedUnitId ?>" class="btn btn-outline-custom btn-sm">Xem danh sách</a>
            </div>
            <div class="row g-3 mb-4">
                <?php foreach (array_slice($newCrops, 0, 4) as $crop): ?>
                    <div class="col-md-6">
                        <div class="crop-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (!empty($crop['anh_chinh'])): ?>
                                        <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($crop['anh_chinh']) ?>" class="rounded" style="width:48px;height:48px;object-fit:cover;" alt="">
                                    <?php else: ?>
                                        <div class="rounded d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:var(--primary-50);color:var(--primary);"><i class="fas fa-seedling"></i></div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="crop-name"><?= htmlspecialchars($crop['ten_cay']) ?></div>
                                        <div class="crop-local-name"><?= htmlspecialchars($crop['ten_dia_phuong'] ?: 'Tên phổ thông') ?></div>
                                    </div>
                                </div>
                                <span class="crop-type-badge"><i class="fas fa-tag"></i> <?= htmlspecialchars($crop['ten_loai']) ?></span>
                            </div>
                            <a class="btn btn-outline-custom btn-sm mt-auto" href="<?= BASE_URL ?>/cay-trong/<?= (int)$crop['id'] ?>?don_vi=<?= (int)$selectedUnitId ?>">
                                <i class="fas fa-arrow-right me-1"></i>Xem chi tiết
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Alerts -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="section-title mb-0"><i class="fas fa-bell"></i> Cảnh báo thời vụ nổi bật</h3>
            <a href="<?= BASE_URL ?>/canh-bao?don_vi=<?= (int)$selectedUnitId ?>" class="btn btn-outline-custom btn-sm">Xem tất cả</a>
        </div>
        <?php if (empty($alerts)): ?>
            <div class="alert-card alert-weather mb-3">
                <div class="alert-title"><i class="fas fa-check-circle text-success me-1"></i>Không có cảnh báo</div>
                <p class="small text-muted mb-0">Hiện chưa có cảnh báo đang hiệu lực cho khu vực này.</p>
            </div>
        <?php else: ?>
            <div class="row g-3 mb-4">
                <?php foreach ($alerts as $alert): ?>
                    <?php
                    $alertClass = 'alert-card';
                    if ($alert['loai_canh_bao'] === 'thoi_tiet') $alertClass .= ' alert-weather';
                    elseif ($alert['loai_canh_bao'] === 'sau_benh') $alertClass .= ' alert-pest';
                    $typeName = match($alert['loai_canh_bao']) {
                        'thoi_tiet' => 'Thời tiết',
                        'sau_benh' => 'Sâu bệnh',
                        'thoi_vu' => 'Thời vụ',
                        default => $alert['loai_canh_bao'],
                    };
                    ?>
                    <div class="col-md-6">
                        <div class="<?= $alertClass ?> h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="alert-title"><?= htmlspecialchars($alert['tieu_de']) ?></div>
                                <span class="alert-type-badge bg-danger bg-opacity-10 text-danger"><?= htmlspecialchars($typeName) ?></span>
                            </div>
                            <p class="small mb-1"><?= nl2br(htmlspecialchars($alert['noi_dung'])) ?></p>
                            <div class="small text-muted">
                                <i class="fas fa-map-pin me-1"></i><?= htmlspecialchars($alert['ten_don_vi'] ?? 'Toàn tỉnh') ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- RIGHT: Weather Widget -->
    <div class="col-lg-4">
        <?php if (!empty($weather)): ?>
            <?php
            $wCode = (int)($weather['current']['weather_code'] ?? 0);
            $weatherIcon = match(true) {
                $wCode === 0 => 'fa-sun text-warning',
                $wCode <= 3 => 'fa-cloud-sun text-info',
                $wCode <= 48 => 'fa-smog text-secondary',
                $wCode <= 57 => 'fa-cloud-rain text-info',
                $wCode <= 67 => 'fa-cloud-showers-heavy text-primary',
                $wCode <= 77 => 'fa-snowflake text-info',
                $wCode <= 82 => 'fa-cloud-showers-heavy text-primary',
                default => 'fa-bolt text-warning',
            };
            ?>
            <div class="weather-widget mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0"><i class="fas fa-location-dot me-1"></i><?php
                        $weatherName = 'Thành phố Sơn La';
                        foreach ($districts as $d) {
                            if ((int)$d['id'] === (int)$weatherUnitId) { $weatherName = $d['ten_don_vi']; break; }
                        }
                        echo htmlspecialchars($weatherName);
                    ?></h6>
                </div>
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="weather-temp"><?= htmlspecialchars((string)($weather['current']['temperature'] ?? '--')) ?>°C</div>
                        <div class="weather-desc mt-1"><?= htmlspecialchars($weather['current']['description'] ?? 'Không xác định') ?></div>
                        <?php if (isset($weather['current']['apparent_temperature'])): ?>
                            <div class="text-muted" style="font-size:.8rem;">Cảm giác: <?= htmlspecialchars((string)$weather['current']['apparent_temperature']) ?>°C</div>
                        <?php endif; ?>
                    </div>
                    <div class="text-end">
                        <i class="fas <?= $weatherIcon ?>" style="font-size:2.5rem; opacity:.7;"></i>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <div class="weather-detail"><i class="fas fa-droplet me-1"></i>Độ ẩm: <?= htmlspecialchars((string)($weather['current']['humidity'] ?? '--')) ?>%</div>
                    <div class="weather-detail"><i class="fas fa-tint me-1"></i>Mưa: <?= htmlspecialchars((string)($weather['current']['precipitation'] ?? '0')) ?> mm</div>
                    <div class="weather-detail"><i class="fas fa-wind me-1"></i>Gió: <?= htmlspecialchars((string)($weather['current']['wind_speed'] ?? '--')) ?> km/h</div>
                    <?php if (isset($weather['current']['cloud_cover'])): ?>
                        <div class="weather-detail"><i class="fas fa-cloud me-1"></i>Mây: <?= htmlspecialchars((string)$weather['current']['cloud_cover']) ?>%</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Weather Alerts -->
            <?php if (!empty($weather['alerts'])): ?>
                <div class="card-custom mb-4">
                    <div class="card-header-custom">
                        <i class="fas fa-exclamation-triangle text-warning me-1"></i> Cảnh báo thời tiết tự động
                    </div>
                    <div class="card-body p-0">
                        <?php foreach ($weather['alerts'] as $wa): ?>
                            <div class="px-3 py-2 border-bottom" style="font-size:.87rem;">
                                <i class="fas fa-chevron-right text-warning me-1" style="font-size:.7rem;"></i>
                                <?= htmlspecialchars($wa) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 7 Day Forecast -->
            <?php if (!empty($weather['forecast'])): ?>
                <div class="card-custom">
                    <div class="card-header-custom"><i class="fas fa-calendar-week me-1"></i> Dự báo 7 ngày tới</div>
                    <div class="card-body p-0">
                        <?php
                        $dayNames = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
                        foreach ($weather['forecast'] as $day):
                            $dayOfWeek = isset($day['date']) ? $dayNames[(int)date('w', strtotime($day['date']))] : '';
                            $dateFormatted = isset($day['date']) ? date('d/m', strtotime($day['date'])) : '';
                        ?>
                            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom" style="font-size:.85rem;">
                                <div style="min-width:80px;">
                                    <strong><?= $dayOfWeek ?></strong> <span class="text-muted"><?= $dateFormatted ?></span>
                                    <div class="text-muted" style="font-size:.75rem;"><?= htmlspecialchars($day['description']) ?></div>
                                </div>
                                <div class="text-end">
                                    <span class="text-danger fw-semibold"><?= htmlspecialchars((string)($day['temp_max'] ?? '--')) ?>°</span>
                                    <span class="text-muted">/</span>
                                    <span class="text-primary"><?= htmlspecialchars((string)($day['temp_min'] ?? '--')) ?>°</span>
                                    <?php if (($day['rain'] ?? 0) > 0): ?>
                                        <div class="text-info" style="font-size:.75rem;"><i class="fas fa-tint"></i> <?= htmlspecialchars((string)$day['rain']) ?>mm<?php if (!empty($day['rain_probability'])): ?> (<?= (int)$day['rain_probability'] ?>%)<?php endif; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="card-custom">
                <div class="card-body empty-state">
                    <i class="fas fa-cloud d-block"></i>
                    <p>Không lấy được dữ liệu thời tiết.<br>Hệ thống sẽ sử dụng dữ liệu cache nếu có.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
</div>
