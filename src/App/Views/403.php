<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Không có quyền truy cập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/auth-error.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
    <div class="text-center">
        <div style="font-size:5rem; color:#e74c3c;"><i class="fas fa-lock"></i></div>
        <h1 class="display-4 fw-bold text-danger">403</h1>
        <p class="lead text-muted">Bạn không có quyền truy cập trang này.</p>
        <a href="<?= BASE_URL ?>/" class="btn btn-outline-primary mt-3"><i class="fas fa-home me-1"></i>Về trang chủ</a>
    </div>
</body>
</html>
