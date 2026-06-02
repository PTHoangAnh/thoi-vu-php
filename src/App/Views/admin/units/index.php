<?php
/** @var array $units */
/** @var array $allUnits */
/** @var array $currentUser */

$capLabels = [
    'tinh' => 'Tỉnh',
    'xa' => 'Xã',
    'phuong' => 'Phường',
    'dac_khu' => 'Đặc khu',
];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 fw-bold mb-0"><i class="fas fa-map-marker-alt me-2" style="color:var(--primary);"></i>Đơn vị hành chính</h1>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUnitModal">
        <i class="fas fa-plus me-1"></i>Thêm đơn vị
    </button>
</div>

<div class="table-responsive">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tên đơn vị</th>
                    <th>Cấp</th>
                    <th>Trực thuộc</th>
                    <th>Tọa độ</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($units)): ?>
                    <tr><td colspan="6">
                        <div class="empty-state py-4">
                            <i class="fas fa-map d-block"></i>
                            <p class="mb-0">Không có đơn vị nào.</p>
                        </div>
                    </td></tr>
                <?php else: ?>
                    <?php $i = 1; foreach ($units as $unit): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($unit['ten_don_vi']) ?></td>
                            <td>
                                <?php if (($unit['cap_don_vi'] ?? '') === 'tinh'): ?>
                                    <span class="badge bg-primary">Tỉnh</span>
                                <?php elseif (($unit['cap_don_vi'] ?? '') === 'phuong'): ?>
                                    <span class="badge bg-info text-dark">Phường</span>
                                <?php elseif (($unit['cap_don_vi'] ?? '') === 'dac_khu'): ?>
                                    <span class="badge bg-warning text-dark">Đặc khu</span>
                                <?php elseif (($unit['cap_don_vi'] ?? '') === 'xa'): ?>
                                    <span class="badge bg-secondary">Xã</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($unit['cap_don_vi'] ?? '—') ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($unit['ten_cap_tren'] ?? '—') ?></td>
                            <td>
                                <?php if (!empty($unit['vi_do']) && !empty($unit['kinh_do'])): ?>
                                    <small class="text-muted"><?= $unit['vi_do'] ?>, <?= $unit['kinh_do'] ?></small>
                                <?php else: ?>
                                    <small class="text-muted">—</small>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editUnitModal<?= (int)$unit['id'] ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteUnitModal<?= (int)$unit['id'] ?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>

<!-- Add Unit Modal -->
<div class="modal fade" id="addUnitModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= BASE_URL ?>/admin/don-vi/luu">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus me-1"></i>Thêm đơn vị hành chính</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tên đơn vị <span class="text-danger">*</span></label>
                        <input type="text" name="ten_don_vi" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cấp đơn vị <span class="text-danger">*</span></label>
                        <select name="cap_don_vi" class="form-select" required>
                            <option value="">-- Chọn cấp --</option>
                            <?php foreach ($capLabels as $val => $label): ?>
                                <option value="<?= $val ?>"><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trực thuộc</label>
                        <select name="id_cha" class="form-select">
                            <option value="">-- Không --</option>
                            <?php foreach ($allUnits as $pu): ?>
                                <option value="<?= (int)$pu['id'] ?>"><?= htmlspecialchars($pu['ten_don_vi']) ?> (<?= $capLabels[$pu['cap_don_vi']] ?? $pu['cap_don_vi'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Vĩ độ</label>
                            <input type="number" step="any" name="vi_do" class="form-control" placeholder="VD: 20.45">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Kinh độ</label>
                            <input type="number" step="any" name="kinh_do" class="form-control" placeholder="VD: 106.34">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit & Delete Modals -->
<?php if (!empty($units)): ?>
    <?php foreach ($units as $unit): ?>
        <!-- Edit Modal -->
        <div class="modal fade" id="editUnitModal<?= (int)$unit['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="<?= BASE_URL ?>/admin/don-vi/cap-nhat/<?= (int)$unit['id'] ?>">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-edit me-1"></i>Sửa đơn vị</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Tên đơn vị <span class="text-danger">*</span></label>
                                <input type="text" name="ten_don_vi" class="form-control" value="<?= htmlspecialchars($unit['ten_don_vi']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Cấp đơn vị <span class="text-danger">*</span></label>
                                <select name="cap_don_vi" class="form-select" required>
                                    <?php foreach ($capLabels as $val => $label): ?>
                                        <option value="<?= $val ?>" <?= ($unit['cap_don_vi'] === $val) ? 'selected' : '' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Trực thuộc</label>
                                <select name="id_cha" class="form-select">
                                    <option value="">-- Không --</option>
                                    <?php foreach ($allUnits as $pu): ?>
                                        <?php if ((int)$pu['id'] === (int)$unit['id']) continue; ?>
                                        <option value="<?= (int)$pu['id'] ?>" <?= ((int)($unit['id_cha'] ?? 0) === (int)$pu['id']) ? 'selected' : '' ?>><?= htmlspecialchars($pu['ten_don_vi']) ?> (<?= $capLabels[$pu['cap_don_vi']] ?? $pu['cap_don_vi'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Vĩ độ</label>
                                    <input type="number" step="any" name="vi_do" class="form-control" value="<?= htmlspecialchars((string)($unit['vi_do'] ?? '')) ?>">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">Kinh độ</label>
                                    <input type="number" step="any" name="kinh_do" class="form-control" value="<?= htmlspecialchars((string)($unit['kinh_do'] ?? '')) ?>">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteUnitModal<?= (int)$unit['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <form method="POST" action="<?= BASE_URL ?>/admin/don-vi/xoa/<?= (int)$unit['id'] ?>">
                        <div class="modal-header">
                            <h5 class="modal-title text-danger"><i class="fas fa-trash me-1"></i>Xác nhận xóa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Bạn có chắc muốn xóa đơn vị <strong><?= htmlspecialchars($unit['ten_don_vi']) ?></strong>?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash me-1"></i>Xóa</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
