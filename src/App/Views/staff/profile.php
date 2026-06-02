<?php
/** @var array $user */
$hasAvatar = !empty($user['avatar']);
$avatarUrl = $hasAvatar ? BASE_URL . '/uploads/avatars/' . $user['avatar'] : '';
?>
<h1 class="h4 fw-bold mb-4"><i class="fas fa-id-badge me-2" style="color:var(--primary);"></i>Hồ sơ cán bộ</h1>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-custom h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <button type="button" class="profile-avatar" data-bs-toggle="modal" data-bs-target="#staff-avatar-actions" aria-label="Quan ly anh dai dien">
                        <img id="staff-avatar-image" src="<?= htmlspecialchars($avatarUrl) ?>" class="avatar-lg <?= $hasAvatar ? '' : 'd-none' ?>" alt="Avatar">
                        <span id="staff-avatar-fallback" class="avatar-lg avatar-fallback <?= $hasAvatar ? 'd-none' : '' ?>">
                            <i class="fas fa-user"></i>
                        </span>
                        <span class="avatar-badge"><i class="fas fa-pen"></i></span>
                    </button>
                </div>
                <h5 class="fw-semibold mb-1"><?= htmlspecialchars($user['ho_ten'] ?? '') ?></h5>
                <div class="text-muted small">Cán bộ kỹ thuật</div>
                <div class="mt-3 small text-muted">
                    <div><i class="fas fa-envelope me-1"></i><?= htmlspecialchars($user['email'] ?? 'Chưa cập nhật') ?></div>
                    <div><i class="fas fa-phone me-1"></i><?= htmlspecialchars($user['sdt'] ?? 'Chưa cập nhật') ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header-custom"><i class="fas fa-pen me-1"></i> Cập nhật thông tin</div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/can-bo/ho-so/luu" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="ho_ten" class="form-control" value="<?= htmlspecialchars($user['ho_ten'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" placeholder="canbo@sonla.gov.vn">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="sdt" class="form-control" value="<?= htmlspecialchars($user['sdt'] ?? '') ?>" placeholder="0987 654 321">
                    </div>
                    <input type="file" name="avatar" id="staff-profile-avatar-input" accept="image/jpeg,image/png,image/gif,image/webp" class="d-none">
                    <div class="col-12 d-flex gap-2 pt-2">
                        <button class="btn btn-primary-custom"><i class="fas fa-save me-1"></i>Lưu thay đổi</button>
                        <a href="<?= BASE_URL ?>/can-bo/dashboard" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="staff-avatar-actions" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Anh dai dien</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-grid gap-2">
                <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#staff-avatar-view" <?= $hasAvatar ? '' : 'disabled' ?>>
                    <i class="fas fa-eye me-2"></i>Xem anh dai dien
                </button>
                <button type="button" class="btn btn-primary-custom" data-bs-dismiss="modal" onclick="document.getElementById('staff-profile-avatar-input').click();">
                    <i class="fas fa-image me-2"></i>Thay doi anh dai dien
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="staff-avatar-view" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Anh dai dien</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="staff-avatar-view-image" src="<?= htmlspecialchars($avatarUrl) ?>" class="avatar-view <?= $hasAvatar ? '' : 'd-none' ?>" alt="Avatar">
                <div id="staff-avatar-view-fallback" class="avatar-view avatar-fallback <?= $hasAvatar ? 'd-none' : '' ?>">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var input = document.getElementById('staff-profile-avatar-input');
    if (!input) {
        return;
    }
    input.addEventListener('change', function() {
        var file = input.files[0];
        if (!file) {
            return;
        }
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('staff-avatar-image');
            var fallback = document.getElementById('staff-avatar-fallback');
            var viewImg = document.getElementById('staff-avatar-view-image');
            var viewFallback = document.getElementById('staff-avatar-view-fallback');
            if (img) {
                img.src = e.target.result;
                img.classList.remove('d-none');
            }
            if (fallback) {
                fallback.classList.add('d-none');
            }
            if (viewImg) {
                viewImg.src = e.target.result;
                viewImg.classList.remove('d-none');
            }
            if (viewFallback) {
                viewFallback.classList.add('d-none');
            }
        };
        reader.readAsDataURL(file);
    });
})();
</script>
