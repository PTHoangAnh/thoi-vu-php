<?php
/** @var array $pendingCrops */
/** @var array $pendingCalendars */
/** @var array $pendingCareStages */
/** @var array $pendingAlerts */
/** @var array $currentUser */
?>
<h1 class="h4 fw-bold mb-4"><i class="fas fa-clipboard-check me-2" style="color:var(--primary);"></i>Duyệt nội dung</h1>

<!-- Pending Crops -->
<h3 class="section-title"><i class="fas fa-leaf"></i> Cây trồng chờ duyệt</h3>
<div class="table-responsive mb-4">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Tên cây</th>
                    <th>Loại cây</th>
                    <th>Người gửi</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingCrops)): ?>
                    <tr><td colspan="4"><div class="empty-state py-3"><p class="mb-0 small">Không có cây trồng chờ duyệt</p></div></td></tr>
                <?php else: ?>
                    <?php foreach ($pendingCrops as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['ten_cay']) ?></td>
                            <td><?= htmlspecialchars($row['ten_loai'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['ten_can_bo']) ?></td>
                            <td class="text-end">
                                <form method="POST" action="<?= BASE_URL ?>/admin/duyet/cay-trong/<?= (int)$row['id'] ?>" class="d-inline">
                                    <button class="btn btn-success btn-sm"><i class="fas fa-check me-1"></i>Duyệt</button>
                                </form>
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#cropDetailModal<?= (int)$row['id'] ?>">
                                    <i class="fas fa-eye me-1"></i>Xem chi tiết
                                </button>
                                <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectCropModal<?= (int)$row['id'] ?>">
                                    <i class="fas fa-times me-1"></i>Trả lại
                                </button>
                                <!-- Detail Modal -->
                                <div class="modal fade" id="cropDetailModal<?= (int)$row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Chi tiết cây trồng</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-lg-7">
                                                    <div class="card-custom detail-section mb-3">
                                                        <div class="card-header-custom"><i class="fas fa-info-circle me-1"></i>Thông tin chung</div>
                                                        <div class="card-body">
                                                            <div class="row g-2">
                                                                <div class="col-12">
                                                                    <div class="info-box">
                                                                        <div class="small text-muted">Tên cây</div>
                                                                        <div class="fw-bold"><?= htmlspecialchars($row['ten_cay']) ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="info-box h-100">
                                                                        <div class="small text-muted">Loại cây</div>
                                                                        <div><?= htmlspecialchars($row['ten_loai'] ?? '—') ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="info-box h-100">
                                                                        <div class="small text-muted">Người gửi</div>
                                                                        <div><?= htmlspecialchars($row['ten_can_bo'] ?? '—') ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="info-box h-100">
                                                                        <div class="small text-muted">Đơn vị</div>
                                                                        <div><?= htmlspecialchars($row['ten_don_vi'] ?? '—') ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="info-box h-100">
                                                                        <div class="small text-muted">Tên địa phương</div>
                                                                        <div><?= htmlspecialchars($row['ten_dia_phuong'] ?: 'Đang cập nhật') ?></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="card-custom detail-section mb-3">
                                                        <div class="card-header-custom"><i class="fas fa-align-left me-1"></i>Mô tả</div>
                                                        <div class="card-body">
                                                            <div class="detail-text detail-scroll"><?= nl2br(htmlspecialchars($row['mo_ta'] ?: 'Đang cập nhật')) ?></div>
                                                        </div>
                                                    </div>

                                                    <div class="card-custom detail-section">
                                                        <div class="card-header-custom"><i class="fas fa-seedling me-1"></i>Đặc điểm &amp; điều kiện đất</div>
                                                        <div class="card-body">
                                                            <div class="row g-2">
                                                                <div class="col-md-6">
                                                                    <div class="info-box h-100">
                                                                        <div class="small text-muted mb-1">Đặc điểm</div>
                                                                        <div class="detail-text detail-scroll"><?= nl2br(htmlspecialchars($row['dac_diem'] ?: 'Đang cập nhật')) ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="info-box h-100">
                                                                        <div class="small text-muted mb-1">Điều kiện đất</div>
                                                                        <div class="detail-text detail-scroll"><?= nl2br(htmlspecialchars($row['dieu_kien_dat'] ?: 'Đang cập nhật')) ?></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-5">
                                                    <div class="card-custom detail-section h-100">
                                                        <div class="card-header-custom"><i class="fas fa-image me-1"></i>Ảnh minh họa</div>
                                                        <div class="card-body">
                                                            <div class="detail-image">
                                                                <?php if (!empty($row['anh_chinh'])): ?>
                                                                    <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($row['anh_chinh']) ?>" class="img-fluid rounded detail-image-img" alt="<?= htmlspecialchars($row['ten_cay']) ?>">
                                                                <?php else: ?>
                                                                    <div class="text-muted detail-placeholder">Chưa có ảnh minh họa.</div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                        </div>
                                    </div></div>
                                </div>
                                <!-- Reject Modal -->
                                <div class="modal fade" id="rejectCropModal<?= (int)$row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog"><div class="modal-content">
                                        <form method="POST" action="<?= BASE_URL ?>/admin/tra-lai/cay-trong/<?= (int)$row['id'] ?>">
                                            <div class="modal-header"><h5 class="modal-title">Trả lại cây trồng</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <label class="form-label">Ghi chú cho cán bộ</label>
                                                <textarea name="ghi_chu" class="form-control" rows="3" placeholder="Lý do trả lại..."></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                <button class="btn btn-danger">Xác nhận trả lại</button>
                                            </div>
                                        </form>
                                    </div></div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>

<!-- Pending Calendars -->
<h3 class="section-title"><i class="fas fa-calendar-alt"></i> Lịch thời vụ chờ duyệt</h3>
<div class="table-responsive mb-4">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Cây trồng</th>
                    <th>Vụ</th>
                    <th>Tháng</th>
                    <th>Giai đoạn</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingCalendars)): ?>
                    <tr><td colspan="5"><div class="empty-state py-3"><p class="mb-0 small">Không có lịch chờ duyệt</p></div></td></tr>
                <?php else: ?>
                    <?php foreach ($pendingCalendars as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['ten_cay']) ?></td>
                            <td><span class="season-chip" style="font-size:.78rem; padding:.2rem .5rem;"><?= htmlspecialchars($row['ten_vu']) ?></span></td>
                            <td>T<?= (int)$row['thang_xuat_hien'] ?></td>
                            <td><?= htmlspecialchars($row['giai_doan']) ?></td>
                            <td class="text-end">
                                <form method="POST" action="<?= BASE_URL ?>/admin/duyet/lich/<?= (int)$row['id'] ?>" class="d-inline">
                                    <button class="btn btn-success btn-sm"><i class="fas fa-check me-1"></i>Duyệt</button>
                                </form>
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#calendarDetailModal<?= (int)$row['id'] ?>">
                                    <i class="fas fa-eye me-1"></i>Xem chi tiết
                                </button>
                                <form method="POST" action="<?= BASE_URL ?>/admin/tra-lai/lich/<?= (int)$row['id'] ?>" class="d-inline"
                                      onsubmit="return confirm('Xác nhận trả lại bản ghi này?')">
                                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-times me-1"></i>Trả lại</button>
                                </form>
                                <!-- Detail Modal -->
                                <div class="modal fade" id="calendarDetailModal<?= (int)$row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Chi tiết lịch thời vụ</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-lg-5">
                                                    <div class="card-custom detail-section h-100">
                                                        <div class="card-header-custom"><i class="fas fa-info-circle me-1"></i>Thông tin chung</div>
                                                        <div class="card-body">
                                                            <div class="row g-2">
                                                                <div class="col-12">
                                                                    <div class="info-box">
                                                                        <div class="small text-muted">Cây trồng</div>
                                                                        <div class="fw-bold"><?= htmlspecialchars($row['ten_cay']) ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="info-box">
                                                                        <div class="small text-muted">Người gửi</div>
                                                                        <div><?= htmlspecialchars($row['ten_can_bo'] ?? '—') ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="info-box">
                                                                        <div class="small text-muted">Đơn vị</div>
                                                                        <div><?= htmlspecialchars($row['ten_don_vi'] ?? '—') ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="info-box h-100">
                                                                        <div class="small text-muted">Vụ</div>
                                                                        <div><?= htmlspecialchars($row['ten_vu']) ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="info-box h-100">
                                                                        <div class="small text-muted">Tháng</div>
                                                                        <div>T<?= (int)$row['thang_xuat_hien'] ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="info-box">
                                                                        <div class="small text-muted">Giai đoạn</div>
                                                                        <div class="detail-text detail-scroll"><?= htmlspecialchars($row['giai_doan']) ?></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-7">
                                                    <div class="card-custom detail-section mb-3">
                                                        <div class="card-header-custom"><i class="fas fa-tasks me-1"></i>Việc cần làm</div>
                                                        <div class="card-body">
                                                            <div class="detail-text detail-scroll"><?= nl2br(htmlspecialchars($row['viec_can_lam'] ?? '—')) ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="card-custom detail-section">
                                                        <div class="card-header-custom"><i class="fas fa-sticky-note me-1"></i>Lưu ý</div>
                                                        <div class="card-body">
                                                            <div class="detail-text detail-scroll"><?= nl2br(htmlspecialchars($row['luu_y'] ?: '—')) ?></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                        </div>
                                    </div></div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>

<!-- Pending Care Stages -->
<h3 class="section-title"><i class="fas fa-book-open"></i> Kỹ thuật chăm sóc chờ duyệt</h3>
<div class="table-responsive">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Cây trồng</th>
                    <th>Thứ tự</th>
                    <th>Giai đoạn</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingCareStages)): ?>
                    <tr><td colspan="4"><div class="empty-state py-3"><p class="mb-0 small">Không có kỹ thuật chờ duyệt</p></div></td></tr>
                <?php else: ?>
                    <?php foreach ($pendingCareStages as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['ten_cay']) ?></td>
                            <td><span class="badge bg-secondary"><?= (int)$row['thu_tu'] ?></span></td>
                            <td><?= htmlspecialchars($row['ten_giai_doan']) ?></td>
                            <td class="text-end">
                                <form method="POST" action="<?= BASE_URL ?>/admin/duyet/ky-thuat/<?= (int)$row['id'] ?>" class="d-inline">
                                    <button class="btn btn-success btn-sm"><i class="fas fa-check me-1"></i>Duyệt</button>
                                </form>
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#careStageDetailModal<?= (int)$row['id'] ?>">
                                    <i class="fas fa-eye me-1"></i>Xem chi tiết
                                </button>
                                <form method="POST" action="<?= BASE_URL ?>/admin/tra-lai/ky-thuat/<?= (int)$row['id'] ?>" class="d-inline"
                                      onsubmit="return confirm('Xác nhận trả lại bản ghi này?')">
                                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-times me-1"></i>Trả lại</button>
                                </form>
                                <!-- Detail Modal -->
                                <div class="modal fade" id="careStageDetailModal<?= (int)$row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Chi tiết kỹ thuật chăm sóc</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="card-custom detail-section mb-3">
                                                <div class="card-header-custom"><i class="fas fa-info-circle me-1"></i>Thông tin chung</div>
                                                <div class="card-body">
                                                    <div class="row g-2">
                                                        <div class="col-md-6">
                                                            <div class="info-box h-100">
                                                                <div class="small text-muted">Cây trồng</div>
                                                                <div class="fw-bold"><?= htmlspecialchars($row['ten_cay']) ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="info-box h-100">
                                                                <div class="small text-muted">Người gửi</div>
                                                                <div><?= htmlspecialchars($row['ten_can_bo'] ?? '—') ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="info-box h-100">
                                                                <div class="small text-muted">Thứ tự</div>
                                                                <div><?= (int)$row['thu_tu'] ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="info-box h-100">
                                                                <div class="small text-muted">Giai đoạn</div>
                                                                <div><?= htmlspecialchars($row['ten_giai_doan']) ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="info-box h-100">
                                                                <div class="small text-muted">Thời gian kể từ gieo</div>
                                                                <div><?= htmlspecialchars($row['thoi_gian_ke_tu_gieo'] ?: 'Đang cập nhật') ?></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="card-custom detail-section mb-3">
                                                <div class="card-header-custom"><i class="fas fa-cog me-1"></i>Nội dung kỹ thuật</div>
                                                <div class="card-body">
                                                    <div class="detail-text detail-scroll"><?= nl2br(htmlspecialchars($row['noi_dung_ky_thuat'] ?: 'Đang cập nhật')) ?></div>
                                                </div>
                                            </div>

                                            <div class="card-custom detail-section">
                                                <div class="card-header-custom"><i class="fas fa-leaf me-1"></i>Hướng dẫn chăm sóc</div>
                                                <div class="card-body">
                                                    <div class="row g-2">
                                                        <div class="col-md-4">
                                                            <div class="info-box h-100">
                                                                <div class="small text-muted">Tưới nước</div>
                                                                <div class="detail-text detail-scroll"><?= nl2br(htmlspecialchars($row['tuoi_nuoc'] ?: 'Đang cập nhật')) ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="info-box h-100">
                                                                <div class="small text-muted">Bón phân</div>
                                                                <div class="detail-text detail-scroll"><?= nl2br(htmlspecialchars($row['bon_phan'] ?: 'Đang cập nhật')) ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="info-box h-100">
                                                                <div class="small text-muted">Sâu bệnh thường gặp</div>
                                                                <div class="detail-text detail-scroll"><?= nl2br(htmlspecialchars($row['sau_benh_thuong_gap'] ?: 'Đang cập nhật')) ?></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                        </div>
                                    </div></div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>

<!-- Pending Alerts (placed last for easier scanning) -->
<h3 class="section-title" id="pending-alerts"><i class="fas fa-bell"></i> Cảnh báo thời vụ chờ duyệt</h3>
<div class="table-responsive mb-4">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Tiêu đề</th>
                    <th>Loại</th>
                    <th>Phạm vi</th>
                    <th>Hiệu lực</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingAlerts)): ?>
                    <tr><td colspan="5"><div class="empty-state py-3"><p class="mb-0 small">Không có cảnh báo chờ duyệt</p></div></td></tr>
                <?php else: ?>
                    <?php foreach ($pendingAlerts as $row): ?>
                        <?php
                        $typeName = match($row['loai_canh_bao']) {
                            'thoi_tiet' => 'Thời tiết',
                            'sau_benh' => 'Sâu bệnh',
                            'thoi_vu' => 'Thời vụ khẩn',
                            default => $row['loai_canh_bao'],
                        };
                        $unitName = $row['ten_don_vi'] ?? 'Toàn tỉnh';
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['tieu_de']) ?></td>
                            <td><?= htmlspecialchars($typeName) ?></td>
                            <td>
                                <div><?= htmlspecialchars($unitName) ?></div>
                                <?php if (!empty($row['ten_cay'])): ?>
                                    <div class="small text-muted"><i class="fas fa-leaf me-1"></i><?= htmlspecialchars($row['ten_cay']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="small text-muted">Từ <?= htmlspecialchars($row['thoi_gian_bat_dau']) ?></div>
                                <div class="small text-muted">Đến <?= htmlspecialchars($row['thoi_gian_ket_thuc']) ?></div>
                            </td>
                            <td class="text-end">
                                <form method="POST" action="<?= BASE_URL ?>/admin/duyet/canh-bao/<?= (int)$row['id'] ?>" class="d-inline">
                                    <button class="btn btn-success btn-sm"><i class="fas fa-check me-1"></i>Duyệt</button>
                                </form>
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#alertDetailModal<?= (int)$row['id'] ?>">
                                    <i class="fas fa-eye me-1"></i>Xem chi tiết
                                </button>
                                <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectAlertModal<?= (int)$row['id'] ?>">
                                    <i class="fas fa-times me-1"></i>Trả lại
                                </button>
                                <!-- Detail Modal -->
                                <div class="modal fade" id="alertDetailModal<?= (int)$row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Chi tiết cảnh báo</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-lg-5">
                                                    <div class="card-custom detail-section h-100">
                                                        <div class="card-header-custom"><i class="fas fa-info-circle me-1"></i>Thông tin chung</div>
                                                        <div class="card-body">
                                                            <div class="row g-2">
                                                                <div class="col-12">
                                                                    <div class="info-box">
                                                                        <div class="small text-muted">Tiêu đề</div>
                                                                        <div class="fw-bold"><?= htmlspecialchars($row['tieu_de']) ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="info-box">
                                                                        <div class="small text-muted">Loại cảnh báo</div>
                                                                        <div><?= htmlspecialchars($typeName) ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="info-box">
                                                                        <div class="small text-muted">Phạm vi</div>
                                                                        <div><?= htmlspecialchars($unitName) ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="info-box">
                                                                        <div class="small text-muted">Cây liên quan</div>
                                                                        <div><?= htmlspecialchars($row['ten_cay'] ?? 'Không chỉ định') ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="info-box">
                                                                        <div class="small text-muted">Người gửi</div>
                                                                        <div><?= htmlspecialchars($row['ten_can_bo'] ?? '—') ?></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-7">
                                                    <div class="card-custom detail-section mb-3">
                                                        <div class="card-header-custom"><i class="fas fa-clock me-1"></i>Thời gian hiệu lực</div>
                                                        <div class="card-body">
                                                            <div class="info-box mb-2">
                                                                <div class="small text-muted">Bắt đầu</div>
                                                                <div><?= htmlspecialchars($row['thoi_gian_bat_dau']) ?></div>
                                                            </div>
                                                            <div class="info-box">
                                                                <div class="small text-muted">Kết thúc</div>
                                                                <div><?= htmlspecialchars($row['thoi_gian_ket_thuc']) ?></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-custom detail-section">
                                                        <div class="card-header-custom"><i class="fas fa-align-left me-1"></i>Nội dung cảnh báo</div>
                                                        <div class="card-body">
                                                            <div class="detail-text detail-scroll"><?= nl2br(htmlspecialchars($row['noi_dung'])) ?></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                        </div>
                                    </div></div>
                                </div>
                                <!-- Reject Modal -->
                                <div class="modal fade" id="rejectAlertModal<?= (int)$row['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog"><div class="modal-content">
                                        <form method="POST" action="<?= BASE_URL ?>/admin/tra-lai/canh-bao/<?= (int)$row['id'] ?>">
                                            <div class="modal-header"><h5 class="modal-title">Trả lại cảnh báo</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <label class="form-label">Ghi chú cho cán bộ</label>
                                                <textarea name="ghi_chu" class="form-control" rows="3" placeholder="Lý do trả lại..."></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                <button class="btn btn-danger">Xác nhận trả lại</button>
                                            </div>
                                        </form>
                                    </div></div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>
