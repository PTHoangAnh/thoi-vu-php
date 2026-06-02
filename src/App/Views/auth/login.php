<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                     style="width:72px;height:72px;background:linear-gradient(135deg,var(--primary),var(--primary-light));box-shadow:0 8px 24px rgba(22,163,74,.3);">
                    <i class="fas fa-seedling text-white" style="font-size:1.8rem;"></i>
                </div>
                <h4 class="fw-bold mb-1" style="color:var(--primary-dark);">Đăng nhập hệ thống</h4>
                <p class="text-muted small mb-0">Dành cho quản trị viên và cán bộ kỹ thuật tỉnh Sơn La</p>
            </div>

            <div class="card-custom">
                <div class="card-body p-4">
                    <form action="<?= BASE_URL ?>/auth/login" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tên đăng nhập</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Nhập tên đăng nhập" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Mật khẩu</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" id="login-password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
                                <button type="button" class="btn btn-outline-secondary password-toggle" data-target="login-password" aria-label="Hiển thị mật khẩu">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="d-flex justify-content-end mt-2">
                                <a class="btn btn-link p-0 text-decoration-none small" href="<?= BASE_URL ?>/quen-mat-khau">
                                    Quên mật khẩu?
                                </a>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary-custom px-5 py-2">
                                <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <div class="text-center mt-3">
                <a href="<?= BASE_URL ?>/" class="small text-decoration-none" style="color:var(--primary);">
                    <i class="fas fa-arrow-left me-1"></i>Quay về trang chủ
                </a>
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
