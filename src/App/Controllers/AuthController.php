<?php

namespace App\Controllers;

use App\Services\MailService;
use App\Models\User;

class AuthController extends BaseController
{
    private const ADMIN_PASSWORD_MIN = 8;
    private const ADMIN_PASSWORD_MAX = 24;
    private const ADMIN_WEAK_PASSWORDS = [
        '12345678',
        'password',
        'admin123',
        'qwerty',
        '11111111',
    ];
    private const STAFF_PASSWORD_MIN = 8;
    private const STAFF_PASSWORD_MAX = 24;
    private const STAFF_WEAK_PASSWORDS = [
        '12345678',
        'password',
        'admin123',
        'qwerty',
        '11111111',
    ];

    private $userModel;
    private $config;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
        $this->config = require ROOT_PATH . '/config/config.php';
    }

    public function showLogin()
    {
        if ($this->auth->isLoggedIn()) {
            if ($this->auth->requiresPasswordChange()) {
                $this->redirect('doi-mat-khau');
                return;
            }
            $this->redirectByRole($this->auth->getUserRole());
            return;
        }

        $this->view('auth/login', [], 'default_layout.php');
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('dang-nhap');
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->setFlashMessage('Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.', 'danger');
            $this->redirect('dang-nhap');
            return;
        }

        if (!preg_match('/^[^\s]{1,50}$/', $username)) {
            $this->setFlashMessage('Tên đăng nhập không hợp lệ.', 'danger');
            $this->redirect('dang-nhap');
            return;
        }

        $user = $this->userModel->findByUsername($username);
        if (!$user || !$this->userModel->verifyPassword($password, $user['mat_khau_hash'])) {
            $this->setFlashMessage('Thông tin đăng nhập không đúng.', 'danger');
            $this->redirect('dang-nhap');
            return;
        }

        if ($user['trang_thai'] !== 'active') {
            $this->setFlashMessage('Tài khoản đang tạm khóa. Vui lòng liên hệ quản trị viên.', 'danger');
            $this->redirect('dang-nhap');
            return;
        }

        $this->userModel->updateLastLogin($user['id']);

        $this->auth->login(
            $user['id'],
            $user['ten_dang_nhap'],
            $user['ho_ten'],
            $user['email'] ?? null,
            $user['vai_tro'],
            $user['avatar'] ?? null,
            false,
            !empty($user['force_change_password'])
        );

        if (in_array($user['vai_tro'], ['admin', 'can_bo'], true) && !empty($user['force_change_password'])) {
            $this->redirect('doi-mat-khau');
            return;
        }

        $this->redirectByRole($user['vai_tro']);
    }

    public function logout()
    {
        $this->auth->logout();
        $this->redirect('dang-nhap');
    }

    public function showForgotPassword()
    {
        if ($this->auth->isLoggedIn()) {
            $this->redirectByRole($this->auth->getUserRole());
            return;
        }

        $this->view('auth/forgot_password', ['title' => 'Quên mật khẩu'], 'default_layout.php');
    }

    public function forgotPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('quen-mat-khau');
            return;
        }

        $email = trim($_POST['email'] ?? '');
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlashMessage('Vui lòng nhập email hợp lệ.', 'danger');
            $this->redirect('quen-mat-khau');
            return;
        }

        $user = $this->userModel->findByEmail($email);
        $mailer = new MailService();
        if (!$mailer->isConfigured()) {
            $this->setFlashMessage('Chưa cấu hình gửi email. Vui lòng liên hệ quản trị.', 'danger');
            $this->redirect('quen-mat-khau');
            return;
        }

        if (!$user) {
            $this->setFlashMessage('Nếu email tồn tại trong hệ thống, mật khẩu mới đã được gửi.', 'success');
            $this->redirect('dang-nhap');
            return;
        }

        $tempPassword = $this->generateTemporaryPassword(10);
        $this->userModel->updatePasswordWithForce((int)$user['id'], $tempPassword, true);

        $sent = $mailer->sendPasswordReset(
            (string)$user['email'],
            (string)($user['ho_ten'] ?? $user['ten_dang_nhap'] ?? 'Ban'),
            $tempPassword
        );

        if (!$sent) {
            $this->setFlashMessage('Không thể gửi email. Vui lòng thử lại sau.', 'danger');
            $this->redirect('quen-mat-khau');
            return;
        }

        $this->setFlashMessage('Mật khẩu mới đã được gửi về email của bạn.', 'success');
        $this->redirect('dang-nhap');
    }

    public function showChangePassword()
    {
        $this->checkRole(['admin', 'can_bo']);

        $role = $this->auth->getUserRole();
        $isAdmin = $role === 'admin';
        if ($role === 'can_bo') {
            $minLength = self::STAFF_PASSWORD_MIN;
            $maxLength = self::STAFF_PASSWORD_MAX;
        } else {
            $minLength = self::ADMIN_PASSWORD_MIN;
            $maxLength = self::ADMIN_PASSWORD_MAX;
        }

        $this->view('auth/change_password', [
            'title' => 'Đổi mật khẩu',
            'isAdmin' => $isAdmin,
            'passwordMinLength' => $minLength,
            'passwordMaxLength' => $maxLength,
        ], 'default_layout.php');
    }

    public function changePassword()
    {
        $this->checkRole(['admin', 'can_bo']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('doi-mat-khau');
            return;
        }

        $currentPassword = trim($_POST['current_password'] ?? '');
        $newPassword = trim($_POST['new_password'] ?? '');
        $confirm = trim($_POST['confirm_password'] ?? '');
        $role = $this->auth->getUserRole();

        if ($currentPassword === '' || $newPassword === '' || $confirm === '') {
            $this->setFlashMessage('Vui lòng nhập đầy đủ thông tin.', 'danger');
            $this->redirect('doi-mat-khau');
            return;
        }

        $userId = (int)$this->auth->getUserId();
        $user = $this->userModel->findById($userId);
        if (!$user || !$this->userModel->verifyPassword($currentPassword, $user['mat_khau_hash'])) {
            $this->setFlashMessage('Mật khẩu hiện tại không đúng.', 'danger');
            $this->redirect('doi-mat-khau');
            return;
        }

        if ($this->userModel->verifyPassword($newPassword, $user['mat_khau_hash'])) {
            $this->setFlashMessage('Mật khẩu mới không được trùng với mật khẩu cũ.', 'danger');
            $this->redirect('doi-mat-khau');
            return;
        }

        // Áp dụng chính sách mật khẩu khác nhau cho quản trị viên và cán bộ.
        if ($role === 'admin') {
            $validationError = $this->validateAdminPassword($newPassword, $confirm);
            if ($validationError !== null) {
                $this->setFlashMessage($validationError, 'danger');
                $this->redirect('doi-mat-khau');
                return;
            }
        } elseif ($role === 'can_bo') {
            $validationError = $this->validateStaffPassword($newPassword, $confirm);
            if ($validationError !== null) {
                $this->setFlashMessage($validationError, 'danger');
                $this->redirect('doi-mat-khau');
                return;
            }
        } else {
            $minLength = (int)($this->config['PASSWORD_MIN_LENGTH'] ?? 6);
            if (strlen($newPassword) < $minLength) {
                $this->setFlashMessage('Mật khẩu mới phải có ít nhất ' . $minLength . ' ký tự.', 'danger');
                $this->redirect('doi-mat-khau');
                return;
            }

            if ($newPassword !== $confirm) {
                $this->setFlashMessage('Mật khẩu xác nhận không khớp.', 'danger');
                $this->redirect('doi-mat-khau');
                return;
            }
        }

        $this->userModel->updatePasswordWithForce($userId, $newPassword, false);
        $this->auth->clearPasswordChangeFlag();

        $this->setFlashMessage('Đổi mật khẩu thành công. Bạn có thể tiếp tục sử dụng hệ thống.', 'success');
        $this->redirect($role === 'admin' ? 'admin/dashboard' : 'can-bo/dashboard');
    }

    private function validateAdminPassword(string $newPassword, string $confirm): ?string
    {
        $length = strlen($newPassword);
        if ($length < self::ADMIN_PASSWORD_MIN || $length > self::ADMIN_PASSWORD_MAX) {
            return 'Mật khẩu phải có độ dài từ ' . self::ADMIN_PASSWORD_MIN . ' đến ' . self::ADMIN_PASSWORD_MAX . ' ký tự.';
        }

        if ($newPassword !== $confirm) {
            return 'Mật khẩu xác nhận không khớp.';
        }

        $lower = strtolower($newPassword);
        if (in_array($lower, self::ADMIN_WEAK_PASSWORDS, true)) {
            return 'Mật khẩu quá yếu. Vui lòng chọn mật khẩu khác mạnh hơn.';
        }

        return null;
    }

    private function validateStaffPassword(string $newPassword, string $confirm): ?string
    {
        $length = strlen($newPassword);
        if ($length < self::STAFF_PASSWORD_MIN || $length > self::STAFF_PASSWORD_MAX) {
            return 'Mật khẩu phải có độ dài từ ' . self::STAFF_PASSWORD_MIN . ' đến ' . self::STAFF_PASSWORD_MAX . ' ký tự.';
        }

        if ($newPassword !== $confirm) {
            return 'Mật khẩu xác nhận không khớp.';
        }

        $lower = strtolower($newPassword);
        if (in_array($lower, self::STAFF_WEAK_PASSWORDS, true)) {
            return 'Mật khẩu quá yếu. Vui lòng chọn mật khẩu khác mạnh hơn.';
        }

        return null;
    }

    private function generateTemporaryPassword(int $length = 10): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
        $maxIndex = strlen($chars) - 1;
        $password = '';

        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, $maxIndex)];
        }

        return $password;
    }

    private function redirectByRole($role)
    {
        if ($role === 'admin') {
            $this->redirect('admin/dashboard');
            return;
        }

        if ($role === 'can_bo') {
            $this->redirect('can-bo/dashboard');
            return;
        }

        $this->redirect('');
    }
}
