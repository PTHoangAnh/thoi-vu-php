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
    <title><?= htmlspecialchars($title ?? 'Tra cứu lịch thời vụ Sơn La') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/app.css?v=<?= filemtime(ROOT_PATH . '/public/css/app.css') ?>">
</head>
<body class="layout-public">
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-app">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>/">
                <span class="brand-icon"><i class="fas fa-seedling"></i></span>
                Thời vụ Sơn La
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?= ($_SERVER['REQUEST_URI'] === BASE_URL . '/' || $_SERVER['REQUEST_URI'] === BASE_URL) ? 'active' : '' ?>" href="<?= BASE_URL ?>/">
                            <i class="fas fa-home me-1"></i>Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/tra-cuu/vu-mua') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/tra-cuu/vu-mua">
                            <i class="fas fa-calendar-alt me-1"></i>Tra cứu theo vụ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/tra-cuu/cay-trong') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/tra-cuu/cay-trong">
                            <i class="fas fa-leaf me-1"></i>Tra cứu theo cây
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/ky-thuat-cham-soc') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/ky-thuat-cham-soc">
                            <i class="fas fa-hand-holding-seedling me-1"></i>Kỹ thuật chăm sóc
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/canh-bao') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/canh-bao">
                            <i class="fas fa-exclamation-triangle me-1"></i>Cảnh báo
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav align-items-center gap-2">
                    <?php if (!empty($currentUser['isLoggedIn'])): ?>
                        <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                            <li class="nav-item">
                                <a class="btn-management" href="<?= BASE_URL ?>/admin/dashboard">
                                    <i class="fas fa-cog me-1"></i>Trang quản trị
                                </a>
                            </li>
                        <?php elseif (($currentUser['role'] ?? '') === 'can_bo'): ?>
                            <li class="nav-item">
                                <a class="btn-management" href="<?= BASE_URL ?>/can-bo/dashboard">
                                    <i class="fas fa-user-cog me-1"></i>Trang quản lý
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/dang-xuat">
                                <i class="fas fa-sign-out-alt me-1"></i>Đăng xuất
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn-management" href="<?= BASE_URL ?>/dang-nhap">
                                <i class="fas fa-sign-in-alt me-1"></i>Đăng nhập
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main>
        <?php
        $flash = $_SESSION['flash_message'] ?? null;
        $flashType = $_SESSION['flash_type'] ?? 'info';
        if ($flash):
            unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        ?>
            <div class="container mt-3">
                <div class="alert alert-<?= htmlspecialchars($flashType) ?> alert-dismissible fade show flash-message" role="alert">
                    <?= htmlspecialchars($flash) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <!-- FOOTER (always at bottom) -->
    <footer class="footer-app">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="footer-brand">
                        <i class="fas fa-seedling"></i>
                        Thời vụ Sơn La
                    </div>
                    <p class="footer-desc">Hệ thống tra cứu lịch thời vụ, kỹ thuật canh tác và cảnh báo nông nghiệp tỉnh Sơn La. Hỗ trợ nông dân sản xuất hiệu quả.</p>
                </div>
                <div class="col-lg-3">
                    <div class="footer-title">Tra cứu nhanh</div>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>/tra-cuu/vu-mua"><i class="fas fa-chevron-right"></i>Tra cứu theo vụ mùa</a></li>
                        <li><a href="<?= BASE_URL ?>/tra-cuu/cay-trong"><i class="fas fa-chevron-right"></i>Tra cứu theo cây trồng</a></li>
                        <li><a href="<?= BASE_URL ?>/canh-bao"><i class="fas fa-chevron-right"></i>Cảnh báo thời vụ</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <div class="footer-title">Thông tin</div>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-building"></i>Thời vụ tỉnh Sơn La</a></li>
                        <li><a href="#"><i class="fas fa-phone"></i>Hotline: 0212.xxx.xxx</a></li>
                        <li><a href="#"><i class="fas fa-envelope"></i>Email: adminthoivu@gmail.com</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; 2026 Hệ thống Tra cứu Lịch thời vụ tỉnh Sơn La</span>
                <span>Powered by Open-Meteo Weather API</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>document.querySelectorAll('.flash-message').forEach(function(el){setTimeout(function(){el.classList.remove('show');setTimeout(function(){el.remove();},300);},2000);});</script>
</body>
</html>
