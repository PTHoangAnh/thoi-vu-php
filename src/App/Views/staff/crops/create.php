<?php
/** @var array $types */
/** @var array $currentUser */
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 fw-bold mb-0"><i class="fas fa-plus-circle me-2" style="color:var(--primary);"></i>Thêm cây trồng mới</h1>
    <a href="<?= BASE_URL ?>/can-bo/cay-trong" class="btn btn-outline-custom btn-sm"><i class="fas fa-arrow-left me-1"></i>Quay lại</a>
</div>

<div class="card-custom">
    <div class="card-header-custom"><i class="fas fa-seedling me-1"></i> Thông tin cây trồng</div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/can-bo/cay-trong/luu" enctype="multipart/form-data" class="row g-3">
            <!-- Step 1: Basic Info -->
            <div class="col-12">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-success rounded-circle" style="width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-size:.75rem;">1</span>
                    <span class="fw-semibold" style="font-size:.9rem;">Thông tin cơ bản</span>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tên cây <span class="text-danger">*</span></label>
                <input type="text" name="ten_cay" class="form-control" placeholder="Ví dụ: Ngô, Mận hậu..." required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tên địa phương</label>
                <input type="text" name="ten_dia_phuong" class="form-control" placeholder="Tên gọi quen thuộc của địa phương">
            </div>
            <div class="col-md-6">
                <label class="form-label">Loại cây <span class="text-danger">*</span></label>
                <select name="id_loai" class="form-select" required>
                    <option value="">— Chọn loại cây —</option>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= (int)$type['id'] ?>"><?= htmlspecialchars($type['ten_loai']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Ảnh cây trồng</label>
                <div class="upload-zone" onclick="document.getElementById('crop-image-input').click();">
                    <i class="fas fa-cloud-upload-alt d-block"></i>
                    <p class="mb-0">Nhấn để chọn ảnh hoặc kéo thả vào đây</p>
                    <small>JPG, PNG, WebP — Tối đa 5MB</small>
                    <img id="crop-image-preview" class="upload-preview" alt="Preview">
                </div>
                <input type="file" name="anh_chinh" id="crop-image-input" accept="image/jpeg,image/png,image/webp" class="d-none"
                       onchange="let f=this.files[0];if(f){let r=new FileReader();r.onload=e=>{let p=document.getElementById('crop-image-preview');p.src=e.target.result;p.classList.add('has-image');};r.readAsDataURL(f);}">
            </div>

            <!-- Step 2: Description -->
            <div class="col-12 mt-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-success rounded-circle" style="width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-size:.75rem;">2</span>
                    <span class="fw-semibold" style="font-size:.9rem;">Mô tả chi tiết</span>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label">Mô tả</label>
                <textarea name="mo_ta" class="form-control" rows="3" placeholder="Mô tả chung về cây trồng, giá trị kinh tế..."></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Đặc điểm</label>
                <textarea name="dac_diem" class="form-control" rows="3" placeholder="Đặc điểm sinh trưởng, khí hậu phù hợp..."></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Điều kiện đất</label>
                <textarea name="dieu_kien_dat" class="form-control" rows="3" placeholder="Loại đất, pH, thoát nước..."></textarea>
            </div>

            <!-- Submit -->
            <div class="col-12 d-flex gap-2 pt-3 border-top mt-3">
                <button class="btn btn-primary-custom"><i class="fas fa-paper-plane me-1"></i>Lưu và gửi duyệt</button>
                <a href="<?= BASE_URL ?>/can-bo/cay-trong" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
