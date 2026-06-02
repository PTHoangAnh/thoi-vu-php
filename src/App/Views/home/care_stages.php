<?php
/** @var string $keyword */
/** @var array $crops */
/** @var \Core\Pagination $pagination */
/** @var array $currentUser */
?>
<div class="container py-4">

<div class="card-custom mb-4">
    <div class="card-header-custom">
        <i class="fas fa-hand-holding-seedling me-1"></i> Kỹ thuật chăm sóc cây trồng
    </div>
    <div class="card-body">
        <form action="<?= BASE_URL ?>/ky-thuat-cham-soc" method="GET" class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Tìm kiếm cây trồng</label>
                <input class="form-control" type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="Nhập tên cây trồng...">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary-custom w-100"><i class="fas fa-search me-1"></i>Tìm kiếm</button>
            </div>
        </form>
    </div>
</div>

<?php if (empty($crops)): ?>
    <div class="empty-state card-custom">
        <i class="fas fa-seedling d-block"></i>
        <p>Chưa có dữ liệu kỹ thuật chăm sóc<?= !empty($keyword) ? ' cho từ khóa "' . htmlspecialchars($keyword) . '"' : '' ?>.</p>
    </div>
<?php else: ?>
    <?php foreach ($crops as $crop): ?>
        <div class="card-custom mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <?php if (!empty($crop['anh_chinh'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($crop['anh_chinh']) ?>" class="rounded" style="width:56px;height:56px;object-fit:cover;" alt="">
                    <?php else: ?>
                        <div class="rounded d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:var(--primary-50);color:var(--primary);font-size:1.5rem;">
                            <i class="fas fa-seedling"></i>
                        </div>
                    <?php endif; ?>
                    <div>
                        <h3 class="h5 fw-bold mb-1">
                            <a href="<?= BASE_URL ?>/cay-trong/<?= (int)$crop['id'] ?>" class="text-decoration-none">
                                <?= htmlspecialchars($crop['ten_cay']) ?>
                            </a>
                        </h3>
                        <span class="badge bg-success bg-opacity-10 text-success"><i class="fas fa-tag me-1"></i><?= htmlspecialchars($crop['ten_loai']) ?></span>
                    </div>
                </div>

                <?php if (!empty($crop['stages'])): ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover text-nowrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px;">TT</th>
                                    <th>Giai đoạn</th>
                                    <th>Thời gian</th>
                                    <th>Kỹ thuật chăm sóc</th>
                                    <th>Tưới nước</th>
                                    <th>Bón phân</th>
                                    <th>Sâu bệnh thường gặp</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($crop['stages'] as $stage): ?>
                                    <tr>
                                        <td class="text-center"><?= (int)$stage['thu_tu'] ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($stage['ten_giai_doan']) ?></td>
                                        <td><small><?= htmlspecialchars($stage['thoi_gian_ke_tu_gieo'] ?? '—') ?></small></td>
                                        <td><small><?= nl2br(htmlspecialchars($stage['noi_dung_ky_thuat'] ?? '—')) ?></small></td>
                                        <td><small><?= htmlspecialchars($stage['tuoi_nuoc'] ?? '—') ?></small></td>
                                        <td><small><?= htmlspecialchars($stage['bon_phan'] ?? '—') ?></small></td>
                                        <td><small><?= htmlspecialchars($stage['sau_benh_thuong_gap'] ?? '—') ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0"><em>Chưa có dữ liệu giai đoạn chăm sóc.</em></p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Pagination -->
    <?php if ($pagination->getPages() > 1): ?>
        <?= $pagination->render() ?>
    <?php endif; ?>
<?php endif; ?>

</div>
