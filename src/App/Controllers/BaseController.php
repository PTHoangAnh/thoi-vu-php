<?php
namespace App\Controllers;

use Core\Auth;

abstract class BaseController
{
    protected $auth;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->auth = new Auth();
    }

    public function view($view, $data = [], $layout = null)
    {
        $data['currentUser'] = [
            'isLoggedIn' => $this->auth->isLoggedIn(),
            'id' => $this->auth->getUserId(),
            'username' => $this->auth->getUsername(),
            'fullname' => $this->auth->getFullname(),
            'role' => $this->auth->getUserRole(),
            'avatar' => $this->auth->getAvatar(),
            'email' => $this->auth->getEmail(),
        ];

        extract($data);

        ob_start();
        require_once ROOT_PATH . "/src/App/Views/{$view}.php";
        $content = ob_get_clean();

        if ($layout) {
            // Xử lý nếu layout đã có .php extension
            $layoutFile = $layout;
            if (substr($layoutFile, -4) !== '.php') {
                $layoutFile .= '.php';
            }
            require_once ROOT_PATH . "/src/App/Views/layouts/{$layoutFile}";
        } else {
            // Xác định layout mặc định dựa vào prefix của view
            if (strpos($view, 'admin/') === 0) {
                $defaultLayout = 'layouts/admin_layout.php';
            } else if (strpos($view, 'staff/') === 0) {
                $defaultLayout = 'layouts/staff_layout.php';
            } else {
                // Member views và default views dùng chung default_layout
                $defaultLayout = 'layouts/default_layout.php';
            }
            require_once ROOT_PATH . "/src/App/Views/" . $defaultLayout;
        }
    }

    protected function json($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function jsonResponse($data, $statusCode = 200)
    {
        ob_clean();
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    protected function redirect($path)
    {
        // Nếu path là full URL (bắt đầu bằng http), redirect trực tiếp
        if (preg_match('/^https?:\/\//', $path)) {
            header("Location: " . $path);
            exit;
        }
        
        // Nếu không, thêm BASE_URL
        header("Location: " . BASE_URL . "/" . ltrim($path, '/'));
        exit;
    }

    protected function checkRole($allowedRoles)
    {
        if (!$this->auth->isLoggedIn()) {
            $this->redirect('dang-nhap');
        }

        $userRole = $this->auth->getUserRole();
        if (!in_array($userRole, $allowedRoles)) {
            $this->redirect('403');
        }

        if (in_array($userRole, ['admin', 'can_bo'], true) && $this->auth->requiresPasswordChange()) {
            $path = $_SERVER['REQUEST_URI'] ?? '';
            if (strpos($path, '/doi-mat-khau') === false) {
                $this->redirect('doi-mat-khau');
            }
        }
    }

    protected function setFlashMessage($message, $type = 'success')
    {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }

    protected function getFlashMessage()
    {
        $message = $_SESSION['flash_message'] ?? null;
        $type = $_SESSION['flash_type'] ?? 'info';
        
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        
        return $message ? ['message' => $message, 'type' => $type] : null;
    }

    protected function handleAvatarUpload(array $file)
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $this->setFlashMessage('Không thể tải ảnh đại diện.', 'danger');
            return false;
        }

        $config = require ROOT_PATH . '/config/config.php';
        $allowedTypes = $config['ALLOWED_IMAGE_TYPES'] ?? ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = $config['UPLOAD_MAX_SIZE'] ?? 5 * 1024 * 1024;

        if (($file['size'] ?? 0) > $maxSize) {
            $this->setFlashMessage('Ảnh đại diện quá lớn. Tối đa 5MB.', 'danger');
            return false;
        }

        if (!is_uploaded_file($file['tmp_name'] ?? '')) {
            $this->setFlashMessage('File upload không hợp lệ.', 'danger');
            return false;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        if (!in_array($mimeType, $allowedTypes, true)) {
            $this->setFlashMessage('Định dạng ảnh không hợp lệ.', 'danger');
            return false;
        }

        $ext = match ($mimeType) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $filename = 'avatar_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $uploadDir = ROOT_PATH . '/public/uploads/avatars';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $destination = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->setFlashMessage('Không thể lưu ảnh đại diện.', 'danger');
            return false;
        }

        return $filename;
    }
}
