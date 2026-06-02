<?php

namespace App\Controllers;

use App\Services\MailService;
use App\Models\AdministrativeUnit;
use App\Models\CareStage;
use App\Models\Crop;
use App\Models\CropCalendar;
use App\Models\Alert;
use App\Models\SystemSettings;
use App\Models\User;

class AdminController extends BaseController
{
    private $userModel;
    private $cropModel;
    private $calendarModel;
    private $careStageModel;
    private $alertModel;
    private $unitModel;
    private $settingsModel;

    public function __construct()
    {
        parent::__construct();
        $this->checkRole(['admin']);

        $this->userModel = new User();
        $this->cropModel = new Crop();
        $this->calendarModel = new CropCalendar();
        $this->careStageModel = new CareStage();
        $this->alertModel = new Alert();
        $this->unitModel = new AdministrativeUnit();
        $this->settingsModel = new SystemSettings();
    }

    public function dashboard()
    {
        $pendingCrops = $this->cropModel->getPendingForApproval();
        $pendingCalendars = $this->calendarModel->getPendingForApproval();
        $pendingCareStages = $this->careStageModel->getPendingForApproval();
        $latestAlerts = $this->alertModel->getLatestPendingForApproval(6);

        $stats = [
            'total_staff' => $this->userModel->countByRole('can_bo'),
            'active_staff' => count($this->userModel->getStaffAccounts('', 'active')),
            'pending_crops' => count($pendingCrops),
            'pending_calendars' => count($pendingCalendars),
            'pending_care_stages' => count($pendingCareStages),
        ];

        $this->view('admin/dashboard', [
            'stats' => $stats,
            'pendingCrops' => array_slice($pendingCrops, 0, 6),
            'pendingCalendars' => array_slice($pendingCalendars, 0, 6),
            'pendingCareStages' => array_slice($pendingCareStages, 0, 6),
            'latestAlerts' => $latestAlerts,
            'title' => 'Bảng điều khiển quản trị',
        ]);
    }

    public function staffAccounts()
    {
        $keyword = trim($_GET['keyword'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $staffList = $this->userModel->getStaffAccounts($keyword, $status);

        $this->view('admin/staff/index', [
            'staffList' => $staffList,
            'keyword' => $keyword,
            'status' => $status,
            'title' => 'Quản lý tài khoản cán bộ',
        ]);
    }

    public function createStaff()
    {
        $units = $this->unitModel->getDistricts();

        $this->view('admin/staff/create', [
            'units' => $units,
            'title' => 'Tạo tài khoản cán bộ',
        ]);
    }

    public function storeStaff()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/can-bo/tao');
            return;
        }

        $config = require ROOT_PATH . '/config/config.php';
        $username = trim($_POST['ten_dang_nhap'] ?? '');
        $password = trim($_POST['mat_khau'] ?? '');
        $fullname = trim($_POST['ho_ten'] ?? '');
        $unitId = (int)($_POST['id_don_vi'] ?? 0);
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['sdt'] ?? '');
        $minLength = (int)($config['PASSWORD_MIN_LENGTH'] ?? 6);

        if ($username === '' || $password === '' || $fullname === '' || $unitId <= 0) {
            $this->setFlashMessage('Vui lòng nhập đầy đủ thông tin cán bộ.', 'danger');
            $this->redirect('admin/can-bo/tao');
            return;
        }

        if (strlen($password) < $minLength) {
            $this->setFlashMessage('Mật khẩu phải có ít nhất ' . $minLength . ' ký tự.', 'danger');
            $this->redirect('admin/can-bo/tao');
            return;
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlashMessage('Email không hợp lệ.', 'danger');
            $this->redirect('admin/can-bo/tao');
            return;
        }

        if ($phone !== '' && !preg_match('/^[0-9+\-\s]{9,20}$/', $phone)) {
            $this->setFlashMessage('Số điện thoại không hợp lệ.', 'danger');
            $this->redirect('admin/can-bo/tao');
            return;
        }

        if ($this->userModel->findByUsername($username)) {
            $this->setFlashMessage('Tên đăng nhập đã tồn tại.', 'danger');
            $this->redirect('admin/can-bo/tao');
            return;
        }

        if ($email !== '' && $this->userModel->findByEmail($email)) {
            $this->setFlashMessage('Email đã được sử dụng.', 'danger');
            $this->redirect('admin/can-bo/tao');
            return;
        }

        $avatarName = null;
        if (!empty($_FILES['avatar']['tmp_name'])) {
            $avatarName = $this->handleAvatarUpload($_FILES['avatar']);
            if ($avatarName === false) {
                $this->redirect('admin/can-bo/tao');
                return;
            }
        }

        $this->userModel->create([
            'ho_ten' => $fullname,
            'ten_dang_nhap' => $username,
            'mat_khau_hash' => $this->userModel->hashPassword($password),
            'vai_tro' => 'can_bo',
            'id_don_vi' => $unitId,
            'trang_thai' => 'active',
            'email' => $email !== '' ? $email : null,
            'sdt' => $phone !== '' ? $phone : null,
            'avatar' => $avatarName,
        ]);

        $this->setFlashMessage('Đã tạo tài khoản cán bộ thành công.', 'success');
        $this->redirect('admin/can-bo');
    }

    public function suspendStaff($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/can-bo');
            return;
        }

        $adminId = $this->auth->getUserId();
        $adminPassword = trim($_POST['admin_password'] ?? '');
        if (!$adminId || $adminPassword === '') {
            $this->setFlashMessage('Vui lòng nhập mật khẩu quản trị để xác nhận.', 'danger');
            $this->redirect('admin/can-bo');
            return;
        }

        $admin = $this->userModel->findById($adminId);
        if (!$admin || !$this->userModel->verifyPassword($adminPassword, $admin['mat_khau_hash'] ?? '')) {
            $this->setFlashMessage('Mật khẩu quản trị không đúng.', 'danger');
            $this->redirect('admin/can-bo');
            return;
        }

        $staff = $this->userModel->findById($id);
        if (!$staff || $staff['vai_tro'] !== 'can_bo') {
            $this->setFlashMessage('Không tìm thấy tài khoản cán bộ.', 'danger');
            $this->redirect('admin/can-bo');
            return;
        }

        $newStatus = $staff['trang_thai'] === 'active' ? 'suspended' : 'active';
        $this->userModel->update($id, ['trang_thai' => $newStatus]);

        $this->setFlashMessage('Đã cập nhật trạng thái tài khoản.', 'success');
        $this->redirect('admin/can-bo');
    }

    public function resetStaffPassword($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/can-bo');
            return;
        }

        $staff = $this->userModel->findById($id);
        if (!$staff || $staff['vai_tro'] !== 'can_bo') {
            $this->setFlashMessage('Không tìm thấy tài khoản cán bộ.', 'danger');
            $this->redirect('admin/can-bo');
            return;
        }

        $tempPassword = $this->generateTemporaryPassword(8);
        $this->userModel->updatePasswordWithForce((int)$staff['id'], $tempPassword, true);

        $_SESSION['temp_staff_password'] = [
            'username' => $staff['ten_dang_nhap'],
            'fullname' => $staff['ho_ten'],
            'password' => $tempPassword,
        ];

        $mailer = new MailService();
        $hasEmail = !empty($staff['email']) && filter_var($staff['email'], FILTER_VALIDATE_EMAIL);
        if ($hasEmail && $mailer->isConfigured()) {
            $sent = $mailer->sendPasswordReset(
                (string)$staff['email'],
                (string)($staff['ho_ten'] ?? $staff['ten_dang_nhap'] ?? 'Ban'),
                $tempPassword
            );
            if ($sent) {
                $this->setFlashMessage('Đã reset mật khẩu và gửi email cho cán bộ.', 'success');
                $this->redirect('admin/can-bo');
                return;
            }
        }

        $this->setFlashMessage('Đã reset mật khẩu cán bộ. Mật khẩu tạm chỉ hiển thị 1 lần.', 'warning');
        $this->redirect('admin/can-bo');
    }

    private function generateTemporaryPassword(int $length = 8): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
        $maxIndex = strlen($chars) - 1;
        $password = '';

        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, $maxIndex)];
        }

        return $password;
    }

    public function approvals()
    {
        $this->view('admin/approvals/index', [
            'pendingCrops' => $this->cropModel->getPendingForApproval(),
            'pendingCalendars' => $this->calendarModel->getPendingForApproval(),
            'pendingCareStages' => $this->careStageModel->getPendingForApproval(),
            'pendingAlerts' => $this->alertModel->getPendingForApproval(),
            'title' => 'Duyệt nội dung',
        ]);
    }

    public function approveCrop($id)
    {
        $this->cropModel->update($id, ['trang_thai' => 'da_duyet', 'ghi_chu_duyet' => null]);
        $this->setFlashMessage('Đã duyệt cây trồng.', 'success');
        $this->redirect('admin/duyet-noi-dung');
    }

    public function rejectCrop($id)
    {
        $note = trim($_POST['ghi_chu'] ?? 'Cán bộ vui lòng bổ sung thông tin để duyệt lại.');
        $this->cropModel->update($id, ['trang_thai' => 'tra_lai', 'ghi_chu_duyet' => $note]);
        $this->setFlashMessage('Đã trả lại nội dung cây trồng.', 'warning');
        $this->redirect('admin/duyet-noi-dung');
    }

    public function approveCalendar($id)
    {
        $this->calendarModel->update($id, ['trang_thai' => 'da_duyet', 'ghi_chu_duyet' => null]);
        $this->setFlashMessage('Đã duyệt lịch thời vụ.', 'success');
        $this->redirect('admin/duyet-noi-dung');
    }

    public function rejectCalendar($id)
    {
        $note = trim($_POST['ghi_chu'] ?? 'Cán bộ vui lòng điều chỉnh lịch theo điều kiện thực tế.');
        $this->calendarModel->update($id, ['trang_thai' => 'tra_lai', 'ghi_chu_duyet' => $note]);
        $this->setFlashMessage('Đã trả lại lịch thời vụ.', 'warning');
        $this->redirect('admin/duyet-noi-dung');
    }

    public function approveCareStage($id)
    {
        $this->careStageModel->update($id, ['trang_thai' => 'da_duyet', 'ghi_chu_duyet' => null]);
        $this->setFlashMessage('Đã duyệt kỹ thuật chăm sóc.', 'success');
        $this->redirect('admin/duyet-noi-dung');
    }

    public function rejectCareStage($id)
    {
        $note = trim($_POST['ghi_chu'] ?? 'Cán bộ vui lòng viết rõ hơn hướng dẫn thao tác.');
        $this->careStageModel->update($id, ['trang_thai' => 'tra_lai', 'ghi_chu_duyet' => $note]);
        $this->setFlashMessage('Đã trả lại hướng dẫn kỹ thuật.', 'warning');
        $this->redirect('admin/duyet-noi-dung');
    }

    public function approveAlert($id)
    {
        $this->alertModel->update($id, ['trang_thai' => 'hien_thi', 'ghi_chu_duyet' => null]);
        $this->setFlashMessage('Đã duyệt cảnh báo thời vụ.', 'success');
        $this->redirect('admin/duyet-noi-dung');
    }

    public function rejectAlert($id)
    {
        $note = trim($_POST['ghi_chu'] ?? 'Cán bộ vui lòng bổ sung thông tin cảnh báo.');
        $this->alertModel->update($id, ['trang_thai' => 'an', 'ghi_chu_duyet' => $note]);
        $this->setFlashMessage('Đã trả lại cảnh báo thời vụ.', 'warning');
        $this->redirect('admin/duyet-noi-dung');
    }

    public function units()
    {
        $units = $this->unitModel->getAllWithParent();
        $allUnits = $this->unitModel->getAll();

        $this->view('admin/units/index', [
            'units' => $units,
            'allUnits' => $allUnits,
            'title' => 'Danh mục đơn vị hành chính',
        ]);
    }

    public function storeUnit()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/don-vi');
            return;
        }

        $tenDonVi = trim($_POST['ten_don_vi'] ?? '');
        $capDonVi = trim($_POST['cap_don_vi'] ?? '');
        $idCha = !empty($_POST['id_cha']) ? (int)$_POST['id_cha'] : null;
        $viDo = !empty($_POST['vi_do']) ? (float)$_POST['vi_do'] : null;
        $kinhDo = !empty($_POST['kinh_do']) ? (float)$_POST['kinh_do'] : null;

        if (empty($tenDonVi) || empty($capDonVi)) {
            $this->setFlashMessage('Vui lòng điền đầy đủ thông tin bắt buộc.', 'danger');
            $this->redirect('admin/don-vi');
            return;
        }

        $validLevels = ['tinh', 'xa', 'phuong', 'dac_khu'];
        if (!in_array($capDonVi, $validLevels)) {
            $this->setFlashMessage('Cấp đơn vị không hợp lệ.', 'danger');
            $this->redirect('admin/don-vi');
            return;
        }

        $data = [
            'ten_don_vi' => $tenDonVi,
            'cap_don_vi' => $capDonVi,
            'id_cha' => $idCha,
            'vi_do' => $viDo,
            'kinh_do' => $kinhDo,
        ];

        $this->unitModel->create($data);
        $this->setFlashMessage('Đã thêm đơn vị hành chính thành công.', 'success');
        $this->redirect('admin/don-vi');
    }

    public function updateUnit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/don-vi');
            return;
        }

        $tenDonVi = trim($_POST['ten_don_vi'] ?? '');
        $capDonVi = trim($_POST['cap_don_vi'] ?? '');
        $idCha = !empty($_POST['id_cha']) ? (int)$_POST['id_cha'] : null;
        $viDo = !empty($_POST['vi_do']) ? (float)$_POST['vi_do'] : null;
        $kinhDo = !empty($_POST['kinh_do']) ? (float)$_POST['kinh_do'] : null;

        if (empty($tenDonVi) || empty($capDonVi)) {
            $this->setFlashMessage('Vui lòng điền đầy đủ thông tin bắt buộc.', 'danger');
            $this->redirect('admin/don-vi');
            return;
        }

        $validLevels = ['tinh', 'xa', 'phuong', 'dac_khu'];
        if (!in_array($capDonVi, $validLevels)) {
            $this->setFlashMessage('Cấp đơn vị không hợp lệ.', 'danger');
            $this->redirect('admin/don-vi');
            return;
        }

        $data = [
            'ten_don_vi' => $tenDonVi,
            'cap_don_vi' => $capDonVi,
            'id_cha' => $idCha,
            'vi_do' => $viDo,
            'kinh_do' => $kinhDo,
        ];

        $this->unitModel->update((int)$id, $data);
        $this->setFlashMessage('Đã cập nhật đơn vị hành chính.', 'success');
        $this->redirect('admin/don-vi');
    }

    public function deleteUnit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/don-vi');
            return;
        }

        $this->unitModel->delete((int)$id);
        $this->setFlashMessage('Đã xóa đơn vị hành chính.', 'success');
        $this->redirect('admin/don-vi');
    }

    public function weatherSettings()
    {
        $settings = [
            'frost_threshold' => $this->settingsModel->getSetting('frost_threshold', '2'),
            'cold_threshold' => $this->settingsModel->getSetting('cold_threshold', '10'),
            'heavy_rain_threshold' => $this->settingsModel->getSetting('heavy_rain_threshold', '50'),
            'weather_cache_minutes' => $this->settingsModel->getSetting('weather_cache_minutes', '180'),
        ];

        $this->view('admin/weather_settings/index', [
            'settings' => $settings,
            'title' => 'Cấu hình cảnh báo thời tiết',
        ]);
    }

    public function saveWeatherSettings()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/cau-hinh-thoi-tiet');
            return;
        }

        $mapping = [
            'frost_threshold' => 'Ngưỡng cảnh báo sương muối',
            'cold_threshold' => 'Ngưỡng cảnh báo rét đậm',
            'heavy_rain_threshold' => 'Ngưỡng cảnh báo mưa lớn',
            'weather_cache_minutes' => 'Thời gian cache dữ liệu thời tiết',
        ];

        foreach ($mapping as $key => $desc) {
            if (isset($_POST[$key])) {
                $this->settingsModel->setSetting($key, trim((string)$_POST[$key]), $desc);
            }
        }

        $this->setFlashMessage('Đã cập nhật cấu hình thời tiết.', 'success');
        $this->redirect('admin/cau-hinh-thoi-tiet');
    }
}
