<?php
/** @var array $units */
/** @var array $currentUser */
?>
<h1 class="h4 fw-bold mb-4"><i class="fas fa-user-plus me-2" style="color:var(--primary);"></i>Thêm tài khoản cán bộ</h1>

<div class="card-custom">
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/admin/can-bo/luu" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                <input type="text" name="ho_ten" class="form-control" placeholder="Nguyễn Văn A" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tên đăng nhập <span class="text-danger">*</span></label>
                <input type="text" name="ten_dang_nhap" class="form-control" placeholder="canbo_mocchau" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                <input type="password" name="mat_khau" class="form-control" minlength="6" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Đơn vị hành chính <span class="text-danger">*</span></label>
                <select name="id_don_vi" class="form-select" required>
                    <option value="">— Chọn xã/phường —</option>
                    <?php foreach ($units as $unit): ?>
                        <option value="<?= (int)$unit['id'] ?>"><?= htmlspecialchars($unit['ten_don_vi']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="canbo@sonla.gov.vn">
            </div>
            <div class="col-12">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="sdt" class="form-control" placeholder="0987 654 321">
            </div>
            <div class="col-12">
                <label class="form-label">Ảnh đại diện</label>
                <div class="upload-zone" onclick="document.getElementById('staff-avatar-input').click();">
                    <i class="fas fa-cloud-upload-alt d-block"></i>
                    <p class="mb-0">Nhấn để chọn ảnh hoặc kéo thả vào đây</p>
                    <small>JPG, PNG, GIF, WebP — Tối đa 5MB</small>
                    <img id="staff-avatar-preview" class="upload-preview" alt="Preview">
                </div>
                <input type="file" name="avatar" id="staff-avatar-input" accept="image/jpeg,image/png,image/gif,image/webp" class="d-none"
                       onchange="let f=this.files[0];if(f){let r=new FileReader();r.onload=e=>{let p=document.getElementById('staff-avatar-preview');p.src=e.target.result;p.classList.add('has-image');};r.readAsDataURL(f);} ">
            </div>
            <div class="col-12 d-flex gap-2 pt-2">
                <button class="btn btn-primary-custom"><i class="fas fa-user-plus me-1"></i>Tạo tài khoản</button>
                <a href="<?= BASE_URL ?>/admin/can-bo" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
