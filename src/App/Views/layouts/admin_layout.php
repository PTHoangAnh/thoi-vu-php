<?php
/** @var string $title */
/** @var string $content */
/** @var array $currentUser */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Quản trị hệ thống') ?> | Thời vụ Sơn La</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css?v=<?= filemtime(ROOT_PATH . '/public/css/app.css') ?>">
</head>
<body class="layout-panel">
    <!-- Mobile sidebar toggle -->
    <button class="sidebar-toggle" onclick="document.querySelector('.sidebar-app').classList.toggle('show');document.querySelector('.sidebar-overlay').classList.toggle('show');">
        <i class="fas fa-bars"></i>
    </button>
    <div class="sidebar-overlay" onclick="document.querySelector('.sidebar-app').classList.remove('show');this.classList.remove('show');"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar-app sidebar-admin">
        <div class="sidebar-header">
            <h5><i class="fas fa-shield-alt me-2"></i>Quản trị viên</h5>
            <div class="sidebar-sub">Quản lý toàn bộ hệ thống</div>
        </div>
        <nav class="sidebar-nav">
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/dashboard">
                <i class="fas fa-tachometer-alt"></i> Bảng điều khiển
            </a>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/ho-so') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/ho-so">
                <i class="fas fa-id-badge"></i> Hồ sơ
            </a>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/can-bo') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/can-bo">
                <i class="fas fa-users"></i> Tài khoản cán bộ
            </a>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/duyet-noi-dung') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/duyet-noi-dung">
                <i class="fas fa-check-circle"></i> Duyệt nội dung
            </a>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/don-vi') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/don-vi">
                <i class="fas fa-map-marker-alt"></i> Danh mục đơn vị
            </a>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/cau-hinh-thoi-tiet') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/cau-hinh-thoi-tiet">
                <i class="fas fa-cloud-sun"></i> Cấu hình thời tiết
            </a>
            <hr class="sidebar-divider">
            <a class="nav-link" href="<?= BASE_URL ?>/">
                <i class="fas fa-globe"></i> Trang chủ
            </a>
            <a class="nav-link" href="<?= BASE_URL ?>/dang-xuat">
                <i class="fas fa-sign-out-alt"></i> Đăng xuất
            </a>
        </nav>
        <div class="sidebar-user">
            <div class="user-avatar">
                <?php if (!empty($currentUser['avatar'])): ?>
                    <img src="<?= BASE_URL ?>/uploads/avatars/<?= htmlspecialchars($currentUser['avatar']) ?>" class="avatar-sm" alt="Avatar">
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <div class="user-name"><?= htmlspecialchars($currentUser['fullname'] ?? 'Admin') ?></div>
                <div>Quản trị viên</div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-panel">
        <div class="panel-body">
            <?php
            $flash = $_SESSION['flash_message'] ?? null;
            $flashType = $_SESSION['flash_type'] ?? 'info';
            if ($flash):
                unset($_SESSION['flash_message'], $_SESSION['flash_type']);
            ?>
                <div class="alert alert-<?= htmlspecialchars($flashType) ?> alert-dismissible fade show flash-message mb-4">
                    <?= htmlspecialchars($flash) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>document.querySelectorAll('.flash-message').forEach(function(el){setTimeout(function(){el.classList.remove('show');setTimeout(function(){el.remove();},300);},2000);});</script>
</body>
</html>
