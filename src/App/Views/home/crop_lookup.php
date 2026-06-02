<?php
/** @var array $districts */
/** @var int|null $selectedUnitId */
/** @var array $types */
/** @var array $filters */
/** @var array $crops */
/** @var array $currentUser */
?>
<div class="container py-4">
<div class="card-custom mb-4">
    <div class="card-header-custom">
        <i class="fas fa-leaf me-1"></i> Tra cứu theo Cây trồng
    </div>
    <div class="card-body">
        <form action="<?= BASE_URL ?>/tra-cuu/cay-trong" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Từ khóa</label>
                <input class="form-control" type="text" name="keyword" value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>" placeholder="Ví dụ: Ngô, Mận hậu, Nhãn...">
            </div>
            <div class="col-md-3">
                <label class="form-label">Loại cây</label>
                <select class="form-select" name="loai">
                    <option value="0">Tất cả loại</option>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= (int)$type['id'] ?>" <?= (int)($filters['id_loai'] ?? 0) === (int)$type['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($type['ten_loai']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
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
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary-custom w-100"><i class="fas fa-search me-1"></i>Tìm</button>
            </div>
        </form>
    </div>
</div>

<!-- Category Icons -->
<div class="mb-4">
    <h3 class="section-title"><i class="fas fa-th-large"></i> Nhóm cây trồng Sơn La</h3>
    <div class="row g-3">
        <?php
        $typeIcons = [
            'Cây lương thực' => ['fas fa-wheat-awn', '#f4a261'],
            'Cây ăn quả đặc sản' => ['fas fa-apple-whole', '#e76f51'],
            'Cây công nghiệp' => ['fas fa-industry', '#264653'],
            'Rau màu' => ['fas fa-carrot', '#2a9d8f'],
        ];
        foreach ($types as $type):
            $icon = $typeIcons[$type['ten_loai']] ?? ['fas fa-seedling', '#40916c'];
            $isActive = (int)($filters['id_loai'] ?? 0) === (int)$type['id'];
        ?>
            <div class="col-6 col-md-3">
                <a href="<?= BASE_URL ?>/tra-cuu/cay-trong?loai=<?= (int)$type['id'] ?>&don_vi=<?= (int)$selectedUnitId ?>"
                   class="text-decoration-none d-block text-center p-3 rounded-3 border <?= $isActive ? 'border-success bg-success bg-opacity-10' : '' ?>"
                   style="transition: all .2s;">
                    <i class="<?= $icon[0] ?> d-block mb-2" style="font-size:1.8rem; color:<?= $icon[1] ?>;"></i>
                    <div class="fw-semibold" style="font-size:.85rem; color:var(--text);"><?= htmlspecialchars($type['ten_loai']) ?></div>
                    <div class="text-muted" style="font-size:.75rem;"><?= htmlspecialchars($type['mo_ta'] ?? '') ?></div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Results -->
<h3 class="section-title"><i class="fas fa-list"></i> Danh sách cây trồng</h3>
<div class="table-responsive">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Cây trồng</th>
                    <th>Tên địa phương</th>
                    <th>Loại</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($crops)): ?>
                    <tr><td colspan="4">
                        <div class="empty-state py-4">
                            <i class="fas fa-search d-block"></i>
                            <p class="mb-0">Không có dữ liệu phù hợp. Hãy thử từ khóa hoặc bộ lọc khác.</p>
                        </div>
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($crops as $crop): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (!empty($crop['anh_chinh'])): ?>
                                        <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($crop['anh_chinh']) ?>" class="rounded" style="width:40px;height:40px;object-fit:cover;" alt="">
                                    <?php else: ?>
                                        <div class="rounded d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:var(--primary-50);color:var(--primary);"><i class="fas fa-seedling"></i></div>
                                    <?php endif; ?>
                                    <div class="fw-semibold"><?= htmlspecialchars($crop['ten_cay']) ?></div>
                                </div>
                            </td>
                            <td class="text-muted"><?= htmlspecialchars($crop['ten_dia_phuong'] ?: '—') ?></td>
                            <td><span class="crop-type-badge"><i class="fas fa-tag"></i> <?= htmlspecialchars($crop['ten_loai']) ?></span></td>
                            <td class="text-end">
                                <a class="btn btn-outline-custom btn-sm" href="<?= BASE_URL ?>/cay-trong/<?= (int)$crop['id'] ?>?don_vi=<?= (int)$selectedUnitId ?>&ref=cay-trong">
                                    <i class="fas fa-eye me-1"></i>Xem chi tiết
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>

<?php include ROOT_PATH . '/src/App/Views/layouts/_pagination.php'; ?>
</div>
