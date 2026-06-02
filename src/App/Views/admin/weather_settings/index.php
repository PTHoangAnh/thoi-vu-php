<?php
/** @var array $settings */
/** @var array $currentUser */
?>
<h1 class="h4 fw-bold mb-4"><i class="fas fa-cloud-sun me-2" style="color:var(--primary);"></i>Cấu hình cảnh báo thời tiết</h1>

<div class="card-custom">
    <div class="card-header-custom"><i class="fas fa-sliders-h me-1"></i> Ngưỡng cảnh báo tự động</div>
    <div class="card-body">
        <p class="text-muted mb-4">Thiết lập ngưỡng để hệ thống tự động tạo cảnh báo khi điều kiện thời tiết vượt mức cho phép.</p>
        <form method="POST" action="<?= BASE_URL ?>/admin/cau-hinh-thoi-tiet/luu" class="row g-3">
            <div class="col-md-6">
                <label class="form-label"><i class="fas fa-snowflake text-info me-1"></i>Ngưỡng sương muối (°C)</label>
                <input type="number" step="0.1" name="frost_threshold" class="form-control"
                       value="<?= htmlspecialchars($settings['frost_threshold'] ?? '2') ?>" placeholder="2">
                <div class="form-text">Nhiệt độ ≤ giá trị này sẽ cảnh báo sương muối</div>
            </div>
            <div class="col-md-6">
                <label class="form-label"><i class="fas fa-temperature-low text-primary me-1"></i>Ngưỡng rét đậm (°C)</label>
                <input type="number" step="0.1" name="cold_threshold" class="form-control"
                       value="<?= htmlspecialchars($settings['cold_threshold'] ?? '10') ?>" placeholder="10">
                <div class="form-text">Nhiệt độ ≤ giá trị này sẽ cảnh báo rét đậm</div>
            </div>
            <div class="col-md-6">
                <label class="form-label"><i class="fas fa-cloud-showers-heavy text-danger me-1"></i>Ngưỡng mưa lớn (mm/ngày)</label>
                <input type="number" step="0.1" name="heavy_rain_threshold" class="form-control"
                       value="<?= htmlspecialchars($settings['heavy_rain_threshold'] ?? '50') ?>" placeholder="50">
                <div class="form-text">Lượng mưa ≥ giá trị này sẽ cảnh báo mưa lớn</div>
            </div>
            <div class="col-md-6">
                <label class="form-label"><i class="fas fa-clock text-secondary me-1"></i>Thời gian cache (phút)</label>
                <input type="number" step="1" name="weather_cache_minutes" class="form-control"
                       value="<?= htmlspecialchars($settings['weather_cache_minutes'] ?? '180') ?>" placeholder="180">
                <div class="form-text">Thời gian lưu cache dữ liệu thời tiết từ API</div>
            </div>
            <div class="col-12 pt-2">
                <button class="btn btn-primary-custom"><i class="fas fa-save me-1"></i>Lưu cấu hình</button>
            </div>
        </form>
    </div>
</div>

<div class="card-custom mt-4">
    <div class="card-body text-muted small">
        <i class="fas fa-info-circle me-1"></i>
        Dữ liệu thời tiết được lấy từ API Open-Meteo (miễn phí). Hệ thống sẽ tự động đối chiếu dự báo thời tiết 7 ngày với ngưỡng cấu hình
        để tạo cảnh báo cho nông dân trên trang chủ.
    </div>
</div>
