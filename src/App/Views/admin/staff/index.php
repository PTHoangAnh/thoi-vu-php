<?php
/** @var array $staffList */
/** @var string $keyword */
/** @var string $status */
/** @var array $currentUser */
?>
<h1 class="h4 fw-bold mb-4"><i class="fas fa-users-cog me-2" style="color:var(--primary);"></i>Quản lý tài khoản cán bộ</h1>

<?php if (!empty($_SESSION['temp_staff_password'])): ?>
    <?php
    $temp = $_SESSION['temp_staff_password'];
    unset($_SESSION['temp_staff_password']);
    ?>
    <div class="alert alert-warning mb-4">
        <div class="fw-semibold mb-1">Mật khẩu tạm (chỉ hiển thị một lần)</div>
        <div>
            Cán bộ: <?= htmlspecialchars($temp['fullname'] ?? '') ?>
            (<?= htmlspecialchars($temp['username'] ?? '') ?>)
        </div>
        <div>Mật khẩu tạm: <code><?= htmlspecialchars($temp['password'] ?? '') ?></code></div>
        <div class="small text-muted mt-1">Hãy sao chép và gửi lại cho cán bộ. Mật khẩu này không được lưu dạng plain text.</div>
    </div>
<?php endif; ?>

<!-- Filter -->
<div class="card-custom mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/admin/can-bo" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="keyword" class="form-control" placeholder="Tìm theo tên, tên đăng nhập..."
                       value="<?= htmlspecialchars($keyword ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" <?= ($status ?? '') === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                    <option value="suspended" <?= ($status ?? '') === 'suspended' ? 'selected' : '' ?>>Đình chỉ</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-custom"><i class="fas fa-search me-1"></i>Lọc</button>
            </div>
            <div class="col-auto ms-auto">
                <a href="<?= BASE_URL ?>/admin/can-bo/tao" class="btn btn-primary-custom"><i class="fas fa-user-plus me-1"></i>Thêm cán bộ</a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="table-responsive">
    <table class="table table-hover text-nowrap mb-0">
            <thead>
                <tr>
                    <th>Họ tên</th>
                    <th>Tên đăng nhập</th>
                    <th>Đơn vị</th>
                    <th>Email</th>
                    <th>SĐT</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($staffList)): ?>
                    <tr><td colspan="5">
                        <div class="empty-state py-4">
                            <i class="fas fa-user-slash d-block"></i>
                            <p class="mb-0">Không tìm thấy cán bộ nào.</p>
                        </div>
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($staffList as $staff): ?>
                        <tr>
                            <td class="fw-semibold">
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (!empty($staff['avatar'])): ?>
                                        <img src="<?= BASE_URL ?>/uploads/avatars/<?= htmlspecialchars($staff['avatar']) ?>" class="avatar-sm" alt="Avatar">
                                    <?php else: ?>
                                        <span class="avatar-sm avatar-fallback"><i class="fas fa-user"></i></span>
                                    <?php endif; ?>
                                    <span><?= htmlspecialchars($staff['ho_ten']) ?></span>
                                </div>
                            </td>
                            <td><code><?= htmlspecialchars($staff['ten_dang_nhap']) ?></code></td>
                            <td><?= htmlspecialchars($staff['ten_don_vi'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($staff['email'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($staff['sdt'] ?? '—') ?></td>
                            <td>
                                <?php if (($staff['trang_thai'] ?? 'active') === 'suspended'): ?>
                                    <span class="status-badge status-rejected">Đình chỉ</span>
                                <?php else: ?>
                                    <span class="status-badge status-approved">Hoạt động</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <form method="POST" action="<?= BASE_URL ?>/admin/can-bo/reset-mat-khau/<?= (int)$staff['id'] ?>" class="d-inline"
                                      onsubmit="return confirm('Reset mật khẩu cho cán bộ này?');">
                                    <button class="btn btn-outline-custom btn-sm"><i class="fas fa-key me-1"></i>Reset</button>
                                </form>
                                <?php $isSuspended = (($staff['trang_thai'] ?? 'active') === 'suspended'); ?>
                                <button class="btn btn-outline-<?= $isSuspended ? 'success' : 'danger' ?> btn-sm" data-bs-toggle="modal" data-bs-target="#suspendStaffModal<?= (int)$staff['id'] ?>">
                                    <i class="fas <?= $isSuspended ? 'fa-unlock' : 'fa-ban' ?> me-1"></i><?= $isSuspended ? 'Bỏ đình chỉ' : 'Đình chỉ' ?>
                                </button>
                                <div class="modal fade" id="suspendStaffModal<?= (int)$staff['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST" action="<?= BASE_URL ?>/admin/can-bo/khoa/<?= (int)$staff['id'] ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"><?= $isSuspended ? 'Bỏ đình chỉ tài khoản' : 'Đình chỉ tài khoản' ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="mb-3">
                                                        <?= $isSuspended ? 'Nhập mật khẩu quản trị để bỏ đình chỉ tài khoản này.' : 'Nhập mật khẩu quản trị để đình chỉ tài khoản này.' ?>
                                                    </p>
                                                    <label class="form-label" for="admin-password-<?= (int)$staff['id'] ?>">Mật khẩu quản trị</label>
                                                    <input type="password" id="admin-password-<?= (int)$staff['id'] ?>" name="admin_password" class="form-control" required autocomplete="current-password">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                    <button class="btn btn-<?= $isSuspended ? 'success' : 'danger' ?>"><?= $isSuspended ? 'Xác nhận bỏ đình chỉ' : 'Xác nhận đình chỉ' ?></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
    </table>
</div>
