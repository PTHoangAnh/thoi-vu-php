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
    <title><?= htmlspecialchars($title ?? 'Cán bộ kỹ thuật') ?> | Thời vụ Sơn La</title>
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
    <aside class="sidebar-app sidebar-staff">
        <div class="sidebar-header">
            <h5><i class="fas fa-user-tie me-2"></i>Cán bộ kỹ thuật</h5>
            <div class="sidebar-sub">Phụ trách nội dung theo địa bàn</div>
        </div>
        <nav class="sidebar-nav">
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/can-bo/dashboard') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/can-bo/dashboard">
                <i class="fas fa-tachometer-alt"></i> Bảng điều khiển
            </a>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/can-bo/ho-so') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/can-bo/ho-so">
                <i class="fas fa-id-badge"></i> Hồ sơ
            </a>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/can-bo/cay-trong') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/can-bo/cay-trong">
                <i class="fas fa-leaf"></i> Quản lý cây trồng
            </a>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/can-bo/lich-thoi-vu') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/can-bo/lich-thoi-vu">
                <i class="fas fa-calendar-alt"></i> Cập nhật lịch thời vụ
            </a>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/can-bo/ky-thuat') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/can-bo/ky-thuat">
                <i class="fas fa-book-open"></i> Soạn kỹ thuật chăm sóc
            </a>
            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/can-bo/canh-bao') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/can-bo/canh-bao">
                <i class="fas fa-exclamation-triangle"></i> Đăng cảnh báo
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
                <div class="user-name"><?= htmlspecialchars($currentUser['fullname'] ?? 'Cán bộ') ?></div>
                <div>Cán bộ kỹ thuật</div>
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
