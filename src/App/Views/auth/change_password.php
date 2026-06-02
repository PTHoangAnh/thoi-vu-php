<?php
$minLength = (int)($passwordMinLength ?? 6);
$maxLength = $passwordMaxLength !== null ? (int)$passwordMaxLength : null;
$isAdmin = !empty($isAdmin);
$recommendation = 'Khuyến khích có chữ hoa, chữ thường, số, ký tự đặc biệt.';
$passwordHint = $isAdmin
    ? 'Tối thiểu ' . $minLength . '-' . $maxLength . ' ký tự. ' . $recommendation
    : 'Tối thiểu ' . $minLength . '-' . $maxLength . ' ký tự. ' . $recommendation;
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                     style="width:72px;height:72px;background:linear-gradient(135deg,var(--primary),var(--primary-light));box-shadow:0 8px 24px rgba(22,163,74,.3);">
                    <i class="fas fa-user-shield text-white" style="font-size:1.6rem;"></i>
                </div>
                <h4 class="fw-bold mb-1" style="color:var(--primary-dark);">Đổi mật khẩu</h4>
                <p class="text-muted small mb-0">Bạn cần đổi mật khẩu trước khi tiếp tục sử dụng hệ thống.</p>
            </div>

            <div class="card-custom">
                <div class="card-body p-4">
                    <form action="<?= BASE_URL ?>/doi-mat-khau/luu" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mật khẩu hiện tại</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" id="current-password" name="current_password" class="form-control" required autocomplete="current-password">
                                <button type="button" class="btn btn-outline-secondary password-toggle" data-target="current-password" aria-label="Hiển thị mật khẩu">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mật khẩu mới</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="password" id="new-password" name="new_password" class="form-control" placeholder="<?= htmlspecialchars($passwordHint) ?>" required autocomplete="new-password" <?= $maxLength ? 'maxlength="' . $maxLength . '"' : '' ?>>
                                <button type="button" class="btn btn-outline-secondary password-toggle" data-target="new-password" aria-label="Hiển thị mật khẩu">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-text text-muted mt-1"><?= htmlspecialchars($passwordHint) ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Xác nhận mật khẩu mới</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-check"></i></span>
                                <input type="password" id="confirm-password" name="confirm_password" class="form-control" required autocomplete="new-password" <?= $maxLength ? 'maxlength="' . $maxLength . '"' : '' ?>>
                                <button type="button" class="btn btn-outline-secondary password-toggle" data-target="confirm-password" aria-label="Hiển thị mật khẩu">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-save me-2"></i>Đổi mật khẩu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.password-toggle').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var targetId = btn.getAttribute('data-target');
        var input = document.getElementById(targetId);
        if (!input) {
            return;
        }
        var isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        var icon = btn.querySelector('i');
        if (icon) {
            icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
        }
    });
});
</script>
