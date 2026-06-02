<?php
/** @var array $crops */
/** @var array $records */
/** @var array $currentUser */
function csStatusBadge($status) {
    return match($status) {
        'da_duyet' => '<span class="status-badge status-approved">Đã duyệt</span>',
        'cho_duyet' => '<span class="status-badge status-pending">Chờ duyệt</span>',
        'tra_lai' => '<span class="status-badge status-rejected">Đã bị trả lại</span>',
        'an' => '<span class="status-badge status-hidden">Không đăng thành công</span>',
        default => '<span class="status-badge status-draft">' . htmlspecialchars($status) . '</span>',
    };
}

// Group records by crop
$groupedByCrop = [];
foreach ($records as $row) {
    $groupedByCrop[(int)$row['id_cay']]['ten_cay'] = $row['ten_cay'];
    $groupedByCrop[(int)$row['id_cay']]['stages'][] = $row;
}
?>

<h1 class="h4 fw-bold mb-4"><i class="fas fa-book-open me-2" style="color:var(--primary);"></i>Soạn kỹ thuật chăm sóc</h1>

<!-- Add Form -->
<div class="card-custom mb-4">
    <div class="card-header-custom"><i class="fas fa-plus me-1"></i> Soạn bản kỹ thuật chăm sóc mới</div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/can-bo/ky-thuat/luu" id="careForm">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Cây trồng <span class="text-danger">*</span></label>
                    <select class="form-select" name="id_cay" required>
                        <option value="">— Chọn cây trồng —</option>
                        <?php foreach ($crops as $crop): ?>
                            <option value="<?= (int)$crop['id'] ?>"><?= htmlspecialchars($crop['ten_cay']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <h6 class="fw-bold mb-3"><i class="fas fa-list-ol me-1 text-primary"></i>Các giai đoạn chăm sóc</h6>

            <div id="stepsContainer">
                <!-- Step 1 (default) -->
                <div class="step-block card-custom mb-3" data-step="1">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-primary rounded-pill px-3 py-2">Bước 1</span>
                            <button type="button" class="btn btn-outline-danger btn-sm remove-step" style="display:none;" title="Xóa bước này">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tên giai đoạn <span class="text-danger">*</span></label>
                                <input type="text" name="steps[0][ten_giai_doan]" class="form-control" placeholder="VD: Làm đất và xuống giống" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Thời gian kể từ gieo</label>
                                <input type="text" name="steps[0][thoi_gian_ke_tu_gieo]" class="form-control" placeholder="VD: Tuần 1–2">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Nội dung kỹ thuật <span class="text-danger">*</span></label>
                                <textarea name="steps[0][noi_dung_ky_thuat]" class="form-control" rows="2" placeholder="Hướng dẫn chi tiết thao tác kỹ thuật..." required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tưới nước</label>
                                <textarea name="steps[0][tuoi_nuoc]" class="form-control" rows="2" placeholder="Hướng dẫn tưới..."></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Bón phân</label>
                                <textarea name="steps[0][bon_phan]" class="form-control" rows="2" placeholder="Loại phân, liều lượng..."></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Sâu bệnh thường gặp</label>
                                <textarea name="steps[0][sau_benh_thuong_gap]" class="form-control" rows="2" placeholder="Các loại sâu bệnh..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mb-4">
                <button type="button" id="addStepBtn" class="btn btn-outline-custom">
                    <i class="fas fa-plus me-1"></i>Thêm giai đoạn
                </button>
            </div>

            <div class="border-top pt-3">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="fas fa-paper-plane me-1"></i>Lưu bản kỹ thuật và gửi duyệt
                </button>
            </div>
        </form>
    </div>
</div>

<!-- List grouped by crop -->
<h3 class="section-title"><i class="fas fa-list"></i> Danh sách kỹ thuật đã soạn</h3>
<?php if (empty($groupedByCrop)): ?>
    <div class="card-custom">
        <div class="card-body">
            <div class="empty-state py-4">
                <i class="fas fa-book d-block"></i>
                <p class="mb-0">Chưa có hướng dẫn kỹ thuật nào.</p>
            </div>
        </div>
    </div>
<?php else: ?>
    <?php foreach ($groupedByCrop as $cropId => $group): ?>
        <div class="card-custom mb-3">
            <div class="card-header-custom">
                <i class="fas fa-seedling me-1"></i> <?= htmlspecialchars($group['ten_cay']) ?>
                <span class="badge bg-light text-dark ms-2"><?= count($group['stages']) ?> giai đoạn</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover text-nowrap mb-0">
                        <thead>
                            <tr>
                                <th style="width:60px;">TT</th>
                                <th>Giai đoạn</th>
                                <th>Thời gian</th>
                                <th>Trạng thái</th>
                                <th style="min-width:260px;">Lý do trả lại</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($group['stages'] as $row): ?>
                                <tr>
                                    <td><span class="badge bg-secondary"><?= (int)$row['thu_tu'] ?></span></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['ten_giai_doan']) ?></td>
                                    <td class="text-muted small"><?= htmlspecialchars($row['thoi_gian_ke_tu_gieo'] ?? '—') ?></td>
                                    <td><?= csStatusBadge($row['trang_thai']) ?></td>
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
                                        <a href="<?= BASE_URL ?>/can-bo/ky-thuat/sua/<?= (int)$row['id'] ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit me-1"></i>Sửa
                                        </a>
                                        <?php if (($row['trang_thai'] ?? '') === 'tra_lai'): ?>
                                            <form method="POST" action="<?= BASE_URL ?>/can-bo/ky-thuat/gui-duyet/<?= (int)$row['id'] ?>" class="d-inline">
                                                <button class="btn btn-outline-success btn-sm" title="Gửi lại duyệt"><i class="fas fa-paper-plane me-1"></i>Gửi lại</button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if (($row['trang_thai'] ?? '') !== 'da_duyet'): ?>
                                            <form method="POST" action="<?= BASE_URL ?>/can-bo/ky-thuat/xoa/<?= (int)$row['id'] ?>" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa giai đoạn kỹ thuật này?');">
                                                <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash me-1"></i>Xóa</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<script>
(function() {
    let stepIndex = 1;
    const container = document.getElementById('stepsContainer');
    const addBtn = document.getElementById('addStepBtn');

    function updateRemoveButtons() {
        const blocks = container.querySelectorAll('.step-block');
        blocks.forEach((block, i) => {
            const btn = block.querySelector('.remove-step');
            btn.style.display = blocks.length > 1 ? '' : 'none';
            block.querySelector('.badge').textContent = 'Bước ' + (i + 1);
        });
    }

    addBtn.addEventListener('click', function() {
        const idx = stepIndex++;
        const html = `
        <div class="step-block card-custom mb-3" data-step="${idx}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-primary rounded-pill px-3 py-2">Bước</span>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-step" title="Xóa bước này">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tên giai đoạn <span class="text-danger">*</span></label>
                        <input type="text" name="steps[${idx}][ten_giai_doan]" class="form-control" placeholder="VD: Chăm sóc cây con" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Thời gian kể từ gieo</label>
                        <input type="text" name="steps[${idx}][thoi_gian_ke_tu_gieo]" class="form-control" placeholder="VD: Tuần 3–4">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nội dung kỹ thuật <span class="text-danger">*</span></label>
                        <textarea name="steps[${idx}][noi_dung_ky_thuat]" class="form-control" rows="2" placeholder="Hướng dẫn chi tiết..." required></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tưới nước</label>
                        <textarea name="steps[${idx}][tuoi_nuoc]" class="form-control" rows="2" placeholder="Hướng dẫn tưới..."></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bón phân</label>
                        <textarea name="steps[${idx}][bon_phan]" class="form-control" rows="2" placeholder="Loại phân, liều lượng..."></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sâu bệnh thường gặp</label>
                        <textarea name="steps[${idx}][sau_benh_thuong_gap]" class="form-control" rows="2" placeholder="Các loại sâu bệnh..."></textarea>
                    </div>
                </div>
            </div>
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
        updateRemoveButtons();
    });

    container.addEventListener('click', function(e) {
        const btn = e.target.closest('.remove-step');
        if (btn) {
            btn.closest('.step-block').remove();
            updateRemoveButtons();
        }
    });
})();
</script>
