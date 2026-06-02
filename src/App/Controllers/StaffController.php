<?php

namespace App\Controllers;

use App\Models\Alert;
use App\Models\CareStage;
use App\Models\Crop;
use App\Models\CropCalendar;
use App\Models\CropType;
use App\Models\Season;
use App\Models\User;

class StaffController extends BaseController
{
    private $cropModel;
    private $cropTypeModel;
    private $seasonModel;
    private $calendarModel;
    private $careStageModel;
    private $alertModel;
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->checkRole(['can_bo', 'admin']);

        $this->cropModel = new Crop();
        $this->cropTypeModel = new CropType();
        $this->seasonModel = new Season();
        $this->calendarModel = new CropCalendar();
        $this->careStageModel = new CareStage();
        $this->alertModel = new Alert();
        $this->userModel = new User();
    }

    public function dashboard()
    {
        $staffId = (int)$this->auth->getUserId();

        $myCrops = $this->cropModel->getByCreator($staffId);
        $myCalendars = $this->calendarModel->getByStaff($staffId);
        $myCareStages = $this->careStageModel->getByStaff($staffId);
        $myAlerts = $this->alertModel->getByStaff($staffId);

        $stats = [
            'total_crops' => count($myCrops),
            'pending_crops' => count(array_filter($myCrops, fn($item) => $item['trang_thai'] === 'cho_duyet')),
            'total_calendars' => count($myCalendars),
            'pending_calendars' => count(array_filter($myCalendars, fn($item) => $item['trang_thai'] === 'cho_duyet')),
            'total_care_stages' => count($myCareStages),
            'pending_care_stages' => count(array_filter($myCareStages, fn($item) => $item['trang_thai'] === 'cho_duyet')),
            'active_alerts' => count(array_filter($myAlerts, fn($item) => $item['trang_thai'] === 'hien_thi')),
        ];

        $this->view('staff/dashboard', [
            'stats' => $stats,
            'recentCrops' => array_slice($myCrops, 0, 8),
            'recentCalendars' => array_slice($myCalendars, 0, 8),
            'recentCareStages' => array_slice($myCareStages, 0, 8),
            'title' => 'Bảng điều khiển cán bộ kỹ thuật',
        ]);
    }

    public function crops()
    {
        $staffId = (int)$this->auth->getUserId();
        $crops = $this->cropModel->getByCreator($staffId);

        $this->view('staff/crops/index', [
            'crops' => $crops,
            'title' => 'Quản lý cây trồng',
        ]);
    }

    public function createCrop()
    {
        $types = $this->cropTypeModel->findAll();

        $this->view('staff/crops/create', [
            'types' => $types,
            'title' => 'Thêm cây trồng',
        ]);
    }

    public function storeCrop()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/cay-trong/tao');
            return;
        }

        $name = trim($_POST['ten_cay'] ?? '');
        $typeId = (int)($_POST['id_loai'] ?? 0);

        if ($name === '' || $typeId <= 0) {
            $this->setFlashMessage('Tên cây và loại cây là bắt buộc.', 'danger');
            $this->redirect('can-bo/cay-trong/tao');
            return;
        }

        // Handle image upload
        $imageName = null;
        if (!empty($_FILES['anh_chinh']['tmp_name']) && $_FILES['anh_chinh']['error'] === UPLOAD_ERR_OK) {
            $imageName = $this->handleCropImageUpload($_FILES['anh_chinh']);
            if ($imageName === false) {
                $this->redirect('can-bo/cay-trong/tao');
                return;
            }
        }

        $data = [
            'ten_cay' => $name,
            'ten_dia_phuong' => trim($_POST['ten_dia_phuong'] ?? ''),
            'id_loai' => $typeId,
            'mo_ta' => trim($_POST['mo_ta'] ?? ''),
            'dac_diem' => trim($_POST['dac_diem'] ?? ''),
            'dieu_kien_dat' => trim($_POST['dieu_kien_dat'] ?? ''),
            'trang_thai' => 'cho_duyet',
            'id_nguoi_tao' => (int)$this->auth->getUserId(),
        ];
        if ($imageName !== null) {
            $data['anh_chinh'] = $imageName;
        }

        $this->cropModel->create($data);

        $this->setFlashMessage('Đã tạo cây trồng và gửi vào danh sách chờ duyệt.', 'success');
        $this->redirect('can-bo/cay-trong');
    }

    public function editCrop($id)
    {
        $crop = $this->cropModel->findById($id);
        if (!$crop || (int)$crop['id_nguoi_tao'] !== (int)$this->auth->getUserId()) {
            $this->setFlashMessage('Bạn không có quyền sửa bản ghi này.', 'danger');
            $this->redirect('can-bo/cay-trong');
            return;
        }

        $types = $this->cropTypeModel->findAll();

        $this->view('staff/crops/edit', [
            'crop' => $crop,
            'types' => $types,
            'title' => 'Cập nhật cây trồng',
        ]);
    }

    public function updateCrop($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/cay-trong');
            return;
        }

        $crop = $this->cropModel->findById($id);
        if (!$crop || (int)$crop['id_nguoi_tao'] !== (int)$this->auth->getUserId()) {
            $this->setFlashMessage('Bạn không có quyền cập nhật bản ghi này.', 'danger');
            $this->redirect('can-bo/cay-trong');
            return;
        }

        $this->cropModel->update($id, [
            'ten_cay' => trim($_POST['ten_cay'] ?? ''),
            'ten_dia_phuong' => trim($_POST['ten_dia_phuong'] ?? ''),
            'id_loai' => (int)($_POST['id_loai'] ?? $crop['id_loai']),
            'mo_ta' => trim($_POST['mo_ta'] ?? ''),
            'dac_diem' => trim($_POST['dac_diem'] ?? ''),
            'dieu_kien_dat' => trim($_POST['dieu_kien_dat'] ?? ''),
            'trang_thai' => 'cho_duyet',
            'ghi_chu_duyet' => null,
        ]);

        // Handle image upload
        if (!empty($_FILES['anh_chinh']['tmp_name']) && $_FILES['anh_chinh']['error'] === UPLOAD_ERR_OK) {
            $imageName = $this->handleCropImageUpload($_FILES['anh_chinh']);
            if ($imageName !== false) {
                $this->cropModel->update($id, ['anh_chinh' => $imageName]);
            }
        }

        $this->setFlashMessage('Đã cập nhật và gửi lại duyệt cho cây trồng.', 'success');
        $this->redirect('can-bo/cay-trong');
    }

    public function submitCrop($id)
    {
        $crop = $this->cropModel->findById($id);
        if (!$crop || (int)$crop['id_nguoi_tao'] !== (int)$this->auth->getUserId()) {
            $this->setFlashMessage('Bạn không có quyền gửi duyệt bản ghi này.', 'danger');
            $this->redirect('can-bo/cay-trong');
            return;
        }

        $this->cropModel->update($id, [
            'trang_thai' => 'cho_duyet',
            'ghi_chu_duyet' => null,
        ]);

        $this->setFlashMessage('Đã gửi duyệt thành công.', 'success');
        $this->redirect('can-bo/cay-trong');
    }

    public function deleteCrop($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/cay-trong');
            return;
        }

        $crop = $this->cropModel->findById($id);
        if (!$crop || (int)$crop['id_nguoi_tao'] !== (int)$this->auth->getUserId()) {
            $this->setFlashMessage('Bạn không có quyền xóa bản ghi này.', 'danger');
            $this->redirect('can-bo/cay-trong');
            return;
        }

        $this->cropModel->delete($id);
        $this->setFlashMessage('Đã xóa cây trồng thành công.', 'success');
        $this->redirect('can-bo/cay-trong');
    }

    public function calendars()
    {
        $staffId = (int)$this->auth->getUserId();
        $crops = $this->cropModel->getByCreator($staffId);
        $seasons = $this->seasonModel->findAll();
        $records = $this->calendarModel->getByStaff($staffId);

        $this->view('staff/calendars/index', [
            'crops' => $crops,
            'seasons' => $seasons,
            'records' => $records,
            'title' => 'Cập nhật lịch thời vụ',
        ]);
    }

    public function editCalendar($id)
    {
        $staffId = (int)$this->auth->getUserId();
        $record = $this->calendarModel->findById((int)$id);

        if (!$record || (int)$record['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền sửa bản ghi này.', 'danger');
            $this->redirect('can-bo/lich-thoi-vu');
            return;
        }

        $crops = $this->cropModel->getByCreator($staffId);
        $seasons = $this->seasonModel->findAll();

        $this->view('staff/calendars/edit', [
            'record' => $record,
            'crops' => $crops,
            'seasons' => $seasons,
            'title' => 'Sửa lịch thời vụ',
        ]);
    }

    public function updateCalendar($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/lich-thoi-vu');
            return;
        }

        $staffId = (int)$this->auth->getUserId();
        $record = $this->calendarModel->findById((int)$id);
        if (!$record || (int)$record['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền cập nhật bản ghi này.', 'danger');
            $this->redirect('can-bo/lich-thoi-vu');
            return;
        }

        $this->calendarModel->update((int)$id, [
            'id_cay' => (int)($_POST['id_cay'] ?? $record['id_cay']),
            'id_vu' => (int)($_POST['id_vu'] ?? $record['id_vu']),
            'thang_xuat_hien' => (int)($_POST['thang_xuat_hien'] ?? $record['thang_xuat_hien']),
            'giai_doan' => trim($_POST['giai_doan'] ?? ''),
            'viec_can_lam' => trim($_POST['viec_can_lam'] ?? ''),
            'luu_y' => trim($_POST['luu_y'] ?? ''),
            'trang_thai' => 'cho_duyet',
            'ghi_chu_duyet' => null,
        ]);

        $this->setFlashMessage('Đã cập nhật và gửi lại duyệt lịch thời vụ.', 'success');
        $this->redirect('can-bo/lich-thoi-vu');
    }

    public function submitCalendar($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/lich-thoi-vu');
            return;
        }

        $staffId = (int)$this->auth->getUserId();
        $record = $this->calendarModel->findById((int)$id);
        if (!$record || (int)$record['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền gửi duyệt bản ghi này.', 'danger');
            $this->redirect('can-bo/lich-thoi-vu');
            return;
        }

        $this->calendarModel->update((int)$id, [
            'trang_thai' => 'cho_duyet',
            'ghi_chu_duyet' => null,
        ]);

        $this->setFlashMessage('Đã gửi lại duyệt thành công.', 'success');
        $this->redirect('can-bo/lich-thoi-vu');
    }

    public function deleteCalendar($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/lich-thoi-vu');
            return;
        }

        $staffId = (int)$this->auth->getUserId();
        $record = $this->calendarModel->findById((int)$id);
        if (!$record || (int)$record['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền xóa bản ghi này.', 'danger');
            $this->redirect('can-bo/lich-thoi-vu');
            return;
        }

        if (($record['trang_thai'] ?? '') === 'da_duyet') {
            $this->setFlashMessage('Bản ghi đã được duyệt nên không thể xóa.', 'warning');
            $this->redirect('can-bo/lich-thoi-vu');
            return;
        }

        $this->calendarModel->delete((int)$id);
        $this->setFlashMessage('Đã xóa bản ghi lịch thời vụ.', 'success');
        $this->redirect('can-bo/lich-thoi-vu');
    }

    public function storeCalendar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/lich-thoi-vu');
            return;
        }

        $this->calendarModel->create([
            'id_cay' => (int)($_POST['id_cay'] ?? 0),
            'id_vu' => (int)($_POST['id_vu'] ?? 0),
            'id_don_vi' => $this->getAssignedUnitId(),
            'thang_xuat_hien' => (int)($_POST['thang_xuat_hien'] ?? 1),
            'giai_doan' => trim($_POST['giai_doan'] ?? ''),
            'viec_can_lam' => trim($_POST['viec_can_lam'] ?? ''),
            'luu_y' => trim($_POST['luu_y'] ?? ''),
            'trang_thai' => 'cho_duyet',
            'id_can_bo' => (int)$this->auth->getUserId(),
        ]);

        $this->setFlashMessage('Đã thêm lịch thời vụ mới và gửi duyệt.', 'success');
        $this->redirect('can-bo/lich-thoi-vu');
    }

    public function careStages()
    {
        $staffId = (int)$this->auth->getUserId();
        $crops = $this->cropModel->getByCreator($staffId);
        $records = $this->careStageModel->getByStaff($staffId);

        $this->view('staff/care_stages/index', [
            'crops' => $crops,
            'records' => $records,
            'title' => 'Soạn kỹ thuật chăm sóc',
        ]);
    }

    public function editCareStage($id)
    {
        $staffId = (int)$this->auth->getUserId();
        $record = $this->careStageModel->findById((int)$id);

        if (!$record || (int)$record['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền sửa bản ghi này.', 'danger');
            $this->redirect('can-bo/ky-thuat');
            return;
        }

        $crop = $this->cropModel->findById((int)$record['id_cay']);

        $this->view('staff/care_stages/edit', [
            'record' => $record,
            'crop' => $crop,
            'title' => 'Sửa kỹ thuật chăm sóc',
        ]);
    }

    public function updateCareStage($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/ky-thuat');
            return;
        }

        $staffId = (int)$this->auth->getUserId();
        $record = $this->careStageModel->findById((int)$id);
        if (!$record || (int)$record['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền cập nhật bản ghi này.', 'danger');
            $this->redirect('can-bo/ky-thuat');
            return;
        }

        $this->careStageModel->update((int)$id, [
            'ten_giai_doan' => trim($_POST['ten_giai_doan'] ?? ''),
            'thoi_gian_ke_tu_gieo' => trim($_POST['thoi_gian_ke_tu_gieo'] ?? ''),
            'noi_dung_ky_thuat' => trim($_POST['noi_dung_ky_thuat'] ?? ''),
            'tuoi_nuoc' => trim($_POST['tuoi_nuoc'] ?? ''),
            'bon_phan' => trim($_POST['bon_phan'] ?? ''),
            'sau_benh_thuong_gap' => trim($_POST['sau_benh_thuong_gap'] ?? ''),
            'trang_thai' => 'cho_duyet',
            'ghi_chu_duyet' => null,
        ]);

        $this->setFlashMessage('Đã cập nhật và gửi lại duyệt kỹ thuật chăm sóc.', 'success');
        $this->redirect('can-bo/ky-thuat');
    }

    public function submitCareStage($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/ky-thuat');
            return;
        }

        $staffId = (int)$this->auth->getUserId();
        $record = $this->careStageModel->findById((int)$id);
        if (!$record || (int)$record['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền gửi duyệt bản ghi này.', 'danger');
            $this->redirect('can-bo/ky-thuat');
            return;
        }

        $this->careStageModel->update((int)$id, [
            'trang_thai' => 'cho_duyet',
            'ghi_chu_duyet' => null,
        ]);

        $this->setFlashMessage('Đã gửi lại duyệt thành công.', 'success');
        $this->redirect('can-bo/ky-thuat');
    }

    public function deleteCareStage($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/ky-thuat');
            return;
        }

        $staffId = (int)$this->auth->getUserId();
        $record = $this->careStageModel->findById((int)$id);
        if (!$record || (int)$record['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền xóa bản ghi này.', 'danger');
            $this->redirect('can-bo/ky-thuat');
            return;
        }

        if (($record['trang_thai'] ?? '') === 'da_duyet') {
            $this->setFlashMessage('Bản ghi đã được duyệt nên không thể xóa.', 'warning');
            $this->redirect('can-bo/ky-thuat');
            return;
        }

        $this->careStageModel->delete((int)$id);
        $this->setFlashMessage('Đã xóa giai đoạn kỹ thuật.', 'success');
        $this->redirect('can-bo/ky-thuat');
    }

    public function storeCareStage()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/ky-thuat');
            return;
        }

        $cropId = (int)($_POST['id_cay'] ?? 0);
        $steps = $_POST['steps'] ?? [];

        if ($cropId <= 0 || empty($steps)) {
            $this->setFlashMessage('Vui lòng chọn cây trồng và thêm ít nhất một giai đoạn.', 'danger');
            $this->redirect('can-bo/ky-thuat');
            return;
        }

        $staffId = (int)$this->auth->getUserId();
        $order = 1;

        try {
            $this->careStageModel->beginTransaction();

            foreach ($steps as $step) {
                $name = trim($step['ten_giai_doan'] ?? '');
                $content = trim($step['noi_dung_ky_thuat'] ?? '');
                if ($name === '' || $content === '') {
                    continue;
                }

                $this->careStageModel->create([
                    'id_cay' => $cropId,
                    'thu_tu' => $order++,
                    'ten_giai_doan' => $name,
                    'thoi_gian_ke_tu_gieo' => trim($step['thoi_gian_ke_tu_gieo'] ?? ''),
                    'noi_dung_ky_thuat' => $content,
                    'tuoi_nuoc' => trim($step['tuoi_nuoc'] ?? ''),
                    'bon_phan' => trim($step['bon_phan'] ?? ''),
                    'sau_benh_thuong_gap' => trim($step['sau_benh_thuong_gap'] ?? ''),
                    'trang_thai' => 'cho_duyet',
                    'id_can_bo' => $staffId,
                ]);
            }

            $this->careStageModel->commit();
            $this->setFlashMessage('Đã lưu bản kỹ thuật chăm sóc (' . ($order - 1) . ' giai đoạn) và gửi duyệt.', 'success');
        } catch (\Exception $e) {
            $this->careStageModel->rollBack();
            $this->setFlashMessage('Có lỗi xảy ra khi lưu. Vui lòng thử lại.', 'danger');
        }

        $this->redirect('can-bo/ky-thuat');
    }

    public function staffAlerts()
    {
        $staffId = (int)$this->auth->getUserId();
        $alerts = $this->alertModel->getByStaff($staffId);
        $crops = $this->cropModel->getByCreator($staffId);

        $this->view('staff/alerts/index', [
            'alerts' => $alerts,
            'crops' => $crops,
            'title' => 'Đăng cảnh báo thời vụ',
        ]);
    }

    public function storeAlert()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/canh-bao');
            return;
        }

        $start = $_POST['thoi_gian_bat_dau'] ?? date('Y-m-d H:i:s');
        $end = $_POST['thoi_gian_ket_thuc'] ?? date('Y-m-d H:i:s', strtotime('+3 day'));

        $this->alertModel->create([
            'tieu_de' => trim($_POST['tieu_de'] ?? ''),
            'noi_dung' => trim($_POST['noi_dung'] ?? ''),
            'loai_canh_bao' => trim($_POST['loai_canh_bao'] ?? 'thoi_vu'),
            'id_don_vi' => $this->getAssignedUnitId(),
            'id_cay' => $_POST['id_cay'] !== '' ? (int)$_POST['id_cay'] : null,
            'thoi_gian_bat_dau' => date('Y-m-d H:i:s', strtotime($start)),
            'thoi_gian_ket_thuc' => date('Y-m-d H:i:s', strtotime($end)),
            'trang_thai' => 'nhap',
            'ghi_chu_duyet' => null,
            'id_can_bo' => (int)$this->auth->getUserId(),
        ]);

        $this->setFlashMessage('Đã gửi cảnh báo thời vụ để duyệt.', 'success');
        $this->redirect('can-bo/canh-bao');
    }

    public function editAlert($id)
    {
        $staffId = (int)$this->auth->getUserId();
        $alert = $this->alertModel->findById((int)$id);

        if (!$alert || (int)$alert['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền sửa cảnh báo này.', 'danger');
            $this->redirect('can-bo/canh-bao');
            return;
        }

        if (($alert['trang_thai'] ?? '') === 'hien_thi') {
            $this->setFlashMessage('Cảnh báo đang hiển thị nên không thể sửa. Vui lòng tạo cảnh báo mới nếu cần.', 'warning');
            $this->redirect('can-bo/canh-bao');
            return;
        }

        $staffCrops = $this->cropModel->getByCreator($staffId);

        $this->view('staff/alerts/edit', [
            'alert' => $alert,
            'crops' => $staffCrops,
            'title' => 'Sửa cảnh báo thời vụ',
        ]);
    }

    public function updateAlert($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/canh-bao');
            return;
        }

        $staffId = (int)$this->auth->getUserId();
        $alert = $this->alertModel->findById((int)$id);
        if (!$alert || (int)$alert['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền cập nhật cảnh báo này.', 'danger');
            $this->redirect('can-bo/canh-bao');
            return;
        }

        if (($alert['trang_thai'] ?? '') === 'hien_thi') {
            $this->setFlashMessage('Cảnh báo đang hiển thị nên không thể sửa.', 'warning');
            $this->redirect('can-bo/canh-bao');
            return;
        }

        $start = $_POST['thoi_gian_bat_dau'] ?? ($alert['thoi_gian_bat_dau'] ?? date('Y-m-d H:i:s'));
        $end = $_POST['thoi_gian_ket_thuc'] ?? ($alert['thoi_gian_ket_thuc'] ?? date('Y-m-d H:i:s', strtotime('+3 day')));

        $this->alertModel->update((int)$id, [
            'tieu_de' => trim($_POST['tieu_de'] ?? ''),
            'noi_dung' => trim($_POST['noi_dung'] ?? ''),
            'loai_canh_bao' => trim($_POST['loai_canh_bao'] ?? 'thoi_vu'),
            'id_don_vi' => $this->getAssignedUnitId(),
            'id_cay' => ($_POST['id_cay'] ?? '') !== '' ? (int)$_POST['id_cay'] : null,
            'thoi_gian_bat_dau' => date('Y-m-d H:i:s', strtotime((string)$start)),
            'thoi_gian_ket_thuc' => date('Y-m-d H:i:s', strtotime((string)$end)),
            'trang_thai' => 'nhap',
            'ghi_chu_duyet' => null,
        ]);

        $this->setFlashMessage('Đã cập nhật và gửi lại duyệt cảnh báo.', 'success');
        $this->redirect('can-bo/canh-bao');
    }

    public function submitAlert($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/canh-bao');
            return;
        }

        $staffId = (int)$this->auth->getUserId();
        $alert = $this->alertModel->findById((int)$id);
        if (!$alert || (int)$alert['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền gửi duyệt cảnh báo này.', 'danger');
            $this->redirect('can-bo/canh-bao');
            return;
        }

        if (($alert['trang_thai'] ?? '') === 'hien_thi') {
            $this->setFlashMessage('Cảnh báo đã được duyệt và đang hiển thị.', 'info');
            $this->redirect('can-bo/canh-bao');
            return;
        }

        $this->alertModel->update((int)$id, [
            'trang_thai' => 'nhap',
            'ghi_chu_duyet' => null,
        ]);

        $this->setFlashMessage('Đã gửi duyệt lại cảnh báo.', 'success');
        $this->redirect('can-bo/canh-bao');
    }

    public function deleteAlert($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('can-bo/canh-bao');
            return;
        }

        $staffId = (int)$this->auth->getUserId();
        $alert = $this->alertModel->findById((int)$id);
        if (!$alert || (int)$alert['id_can_bo'] !== $staffId) {
            $this->setFlashMessage('Bạn không có quyền xóa cảnh báo này.', 'danger');
            $this->redirect('can-bo/canh-bao');
            return;
        }

        if (($alert['trang_thai'] ?? '') === 'hien_thi') {
            $this->setFlashMessage('Cảnh báo đang hiển thị nên không thể xóa.', 'warning');
            $this->redirect('can-bo/canh-bao');
            return;
        }

        $this->alertModel->delete((int)$id);
        $this->setFlashMessage('Đã xóa cảnh báo.', 'success');
        $this->redirect('can-bo/canh-bao');
    }

    private function handleCropImageUpload(array $file)
    {
        $config = require ROOT_PATH . '/config/config.php';
        $allowedTypes = $config['ALLOWED_IMAGE_TYPES'] ?? ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = $config['UPLOAD_MAX_SIZE'] ?? 5 * 1024 * 1024;

        if (!in_array($file['type'], $allowedTypes, true)) {
            $this->setFlashMessage('Định dạng ảnh không hợp lệ. Chỉ chấp nhận JPG, PNG, WebP.', 'danger');
            return false;
        }

        if ($file['size'] > $maxSize) {
            $this->setFlashMessage('Ảnh quá lớn. Tối đa 5MB.', 'danger');
            return false;
        }

        $ext = match($file['type']) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };
        $filename = 'crop_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destination = ROOT_PATH . '/public/uploads/covers/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->setFlashMessage('Không thể lưu file ảnh. Vui lòng thử lại.', 'danger');
            return false;
        }

        return $filename;
    }

    private function getAssignedUnitId()
    {
        $account = $this->userModel->findById((int)$this->auth->getUserId());
        return (int)($account['id_don_vi'] ?? 1);
    }
}
