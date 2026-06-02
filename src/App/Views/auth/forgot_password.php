<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                     style="width:72px;height:72px;background:linear-gradient(135deg,var(--primary),var(--primary-light));box-shadow:0 8px 24px rgba(22,163,74,.3);">
                    <i class="fas fa-unlock-alt text-white" style="font-size:1.8rem;"></i>
                </div>
                <h4 class="fw-bold mb-1" style="color:var(--primary-dark);">Quên mật khẩu</h4>
                <p class="text-muted small mb-0">Nhập email để nhận mật khẩu mới từ hệ thống</p>
            </div>

            <div class="card-custom">
                <div class="card-body p-4">
                    <form action="<?= BASE_URL ?>/auth/quen-mat-khau" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email nhận mật khẩu mới</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="ten@email.com" required autofocus>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary-custom px-4 py-2">
                                <i class="fas fa-paper-plane me-2"></i>Gửi mật khẩu mới
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="<?= BASE_URL ?>/dang-nhap" class="small text-decoration-none" style="color:var(--primary);">
                    <i class="fas fa-arrow-left me-1"></i>Quay về đăng nhập
                </a>
            </div>
        </div>
    </div>
</div>
