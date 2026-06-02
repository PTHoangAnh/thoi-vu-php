<?php

namespace App\Controllers;

use App\Models\User;

class ProfileController extends BaseController
{
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->checkRole(['admin', 'can_bo']);
        $this->userModel = new User();
    }

    public function show()
    {
        $userId = (int)$this->auth->getUserId();
        $user = $this->userModel->findById($userId);
        if (!$user) {
            $this->setFlashMessage('Không tìm thấy thông tin tài khoản.', 'danger');
            $this->redirect('dang-nhap');
            return;
        }

        $view = $this->auth->isAdmin() ? 'admin/profile' : 'staff/profile';

        $this->view($view, [
            'user' => $user,
            'title' => 'Hồ sơ cá nhân',
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect($this->auth->isAdmin() ? 'admin/ho-so' : 'can-bo/ho-so');
            return;
        }

        $userId = (int)$this->auth->getUserId();
        $user = $this->userModel->findById($userId);
        if (!$user) {
            $this->setFlashMessage('Không tìm thấy thông tin tài khoản.', 'danger');
            $this->redirect('dang-nhap');
            return;
        }

        $fullname = trim($_POST['ho_ten'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['sdt'] ?? '');

        if ($fullname === '') {
            $this->setFlashMessage('Họ tên là bắt buộc.', 'danger');
            $this->redirect($this->auth->isAdmin() ? 'admin/ho-so' : 'can-bo/ho-so');
            return;
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlashMessage('Email không hợp lệ.', 'danger');
            $this->redirect($this->auth->isAdmin() ? 'admin/ho-so' : 'can-bo/ho-so');
            return;
        }

        if ($phone !== '' && !preg_match('/^[0-9+\-\s]{9,20}$/', $phone)) {
            $this->setFlashMessage('Số điện thoại không hợp lệ.', 'danger');
            $this->redirect($this->auth->isAdmin() ? 'admin/ho-so' : 'can-bo/ho-so');
            return;
        }

        if ($email !== '') {
            $existing = $this->userModel->findByEmail($email);
            if ($existing && (int)$existing['id'] !== $userId) {
                $this->setFlashMessage('Email đã được sử dụng.', 'danger');
                $this->redirect($this->auth->isAdmin() ? 'admin/ho-so' : 'can-bo/ho-so');
                return;
            }
        }

        $data = [
            'ho_ten' => $fullname,
            'email' => $email !== '' ? $email : null,
            'sdt' => $phone !== '' ? $phone : null,
        ];

        if (!empty($_FILES['avatar']['tmp_name'])) {
            $avatarName = $this->handleAvatarUpload($_FILES['avatar']);
            if ($avatarName === false) {
                $this->redirect($this->auth->isAdmin() ? 'admin/ho-so' : 'can-bo/ho-so');
                return;
            }
            $data['avatar'] = $avatarName;
            $_SESSION['avatar'] = $avatarName;
        }

        $this->userModel->updateProfile($userId, $data);

        $_SESSION['fullname'] = $fullname;
        $_SESSION['email'] = $email !== '' ? $email : null;

        $this->setFlashMessage('Đã cập nhật hồ sơ.', 'success');
        $this->redirect($this->auth->isAdmin() ? 'admin/ho-so' : 'can-bo/ho-so');
    }
}
