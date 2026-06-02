<?php

namespace App\Controllers;

use App\Models\AdministrativeUnit;
use App\Models\Alert;
use App\Models\CareStage;
use App\Models\Crop;
use App\Models\CropCalendar;
use App\Models\CropType;
use App\Models\Season;
use App\Models\WeatherCache;
use Core\Pagination;

class HomeController extends BaseController
{
    private $unitModel;
    private $seasonModel;
    private $cropTypeModel;
    private $cropModel;
    private $calendarModel;
    private $careStageModel;
    private $alertModel;
    private $weatherModel;

    public function __construct()
    {
        parent::__construct();
        $this->unitModel = new AdministrativeUnit();
        $this->seasonModel = new Season();
        $this->cropTypeModel = new CropType();
        $this->cropModel = new Crop();
        $this->calendarModel = new CropCalendar();
        $this->careStageModel = new CareStage();
        $this->alertModel = new Alert();
        $this->weatherModel = new WeatherCache();
    }

    public function index()
    {
        $districts = $this->unitModel->getDistricts();
        $selectedUnitId = $this->resolveSelectedUnitId($districts, $_GET['don_vi'] ?? null);

        $month = (int)date('n');
        // Mặc định lấy thời tiết TP Sơn La (ID 2) khi chọn "Tất cả"
        $weatherUnitId = $selectedUnitId ?: 2;
        $weather = $this->weatherModel->getByUnitWithForecast($weatherUnitId);
        $activeSeasons = $this->seasonModel->findByMonth($month);
        $recommendedCrops = $this->cropModel->getRecommendedByMonth($month, $selectedUnitId, 8);

        // Bổ sung cây mới (đã duyệt) để mục gợi ý luôn tự cập nhật khi Admin duyệt thêm cây trồng.
        // Không đổi DB: chỉ xử lý hiển thị.
        $newCropsResult = $this->cropModel->getApprovedList([
            'id_don_vi' => $selectedUnitId,
        ], 1, 8);
        $newCrops = $newCropsResult['data'] ?? [];

        if (count($recommendedCrops) < 8 && !empty($newCrops)) {
            $existingIds = array_map(fn($c) => (int)$c['id'], $recommendedCrops);
            foreach ($newCrops as $crop) {
                if (count($recommendedCrops) >= 8) {
                    break;
                }
                if (in_array((int)$crop['id'], $existingIds, true)) {
                    continue;
                }
                $recommendedCrops[] = $crop;
                $existingIds[] = (int)$crop['id'];
            }
        }

        // Trang chủ chỉ hiển thị 2-3 cảnh báo mới/quan trọng nhất.
        $alerts = $this->alertModel->getActiveByUnit($selectedUnitId, 3, null, true);

        $this->view('home/index', [
            'districts' => $districts,
            'selectedUnitId' => $selectedUnitId,
            'weatherUnitId' => $weatherUnitId,
            'month' => $month,
            'weather' => $weather,
            'activeSeasons' => $activeSeasons,
            'recommendedCrops' => $recommendedCrops,
            'alerts' => $alerts,
            'newCrops' => array_slice($newCrops, 0, 6),
            'title' => 'Tra cứu lịch thời vụ Sơn La',
        ]);
    }

    public function seasonLookup()
    {
        $districts = $this->unitModel->getDistricts();
        $selectedUnitId = $this->resolveSelectedUnitId($districts, $_GET['don_vi'] ?? null);

        $seasons = $this->seasonModel->findAll();
        $selectedSeason = (int)($_GET['vu'] ?? 0);
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 12;

        $result = $this->cropModel->getApprovedList([
            'id_vu' => $selectedSeason ?: null,
            'id_don_vi' => $selectedUnitId,
        ], $page, $perPage);

        $queryParams = array_filter(['don_vi' => $selectedUnitId, 'vu' => $selectedSeason]);
        $pagination = new Pagination($result['total'], $perPage, $page, $queryParams);

        $this->view('home/season_lookup', [
            'districts' => $districts,
            'selectedUnitId' => $selectedUnitId,
            'seasons' => $seasons,
            'selectedSeason' => $selectedSeason,
            'crops' => $result['data'],
            'pagination' => $pagination,
            'title' => 'Tra cứu theo vụ mùa',
        ]);
    }

    public function cropLookup()
    {
        $districts = $this->unitModel->getDistricts();
        $selectedUnitId = $this->resolveSelectedUnitId($districts, $_GET['don_vi'] ?? null);
        $types = $this->cropTypeModel->findAll();

        $filters = [
            'keyword' => trim($_GET['keyword'] ?? ''),
            'id_loai' => (int)($_GET['loai'] ?? 0),
            'id_don_vi' => $selectedUnitId,
        ];

        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 12;

        $result = $this->cropModel->getApprovedList($filters, $page, $perPage);

        $queryParams = array_filter([
            'keyword' => $filters['keyword'],
            'loai' => $filters['id_loai'],
            'don_vi' => $selectedUnitId,
        ]);
        $pagination = new Pagination($result['total'], $perPage, $page, $queryParams);

        $this->view('home/crop_lookup', [
            'districts' => $districts,
            'selectedUnitId' => $selectedUnitId,
            'types' => $types,
            'filters' => $filters,
            'crops' => $result['data'],
            'pagination' => $pagination,
            'title' => 'Tra cứu theo cây trồng',
        ]);
    }

    public function cropDetail($id)
    {
        $districts = $this->unitModel->getDistricts();
        $selectedUnitId = $this->resolveSelectedUnitId($districts, $_GET['don_vi'] ?? null);

        $crop = $this->cropModel->getDetail($id);
        if (!$crop) {
            $this->setFlashMessage('Không tìm thấy cây trồng hoặc cây chưa được duyệt.', 'danger');
            $this->redirect('tra-cuu/cay-trong');
            return;
        }

        $calendars = $this->calendarModel->getByCrop($id, $selectedUnitId, true);
        $careStages = $this->careStageModel->getByCrop($id, true);
        $alerts = $this->alertModel->getActiveByUnit($selectedUnitId, 10, $id);
        $weatherUnitId = $selectedUnitId ?: 2;
        $weather = $this->weatherModel->getByUnitWithForecast($weatherUnitId);

        $this->view('home/crop_detail', [
            'districts' => $districts,
            'selectedUnitId' => $selectedUnitId,
            'crop' => $crop,
            'calendars' => $calendars,
            'careStages' => $careStages,
            'alerts' => $alerts,
            'weather' => $weather,
            'title' => 'Chi tiết cây trồng',
        ]);
    }

    public function alerts()
    {
        $districts = $this->unitModel->getDistricts();
        $selectedUnitId = $this->resolveSelectedUnitId($districts, $_GET['don_vi'] ?? null);

        $alerts = $this->alertModel->getActiveByUnit($selectedUnitId, 50);
        $weatherUnitId = $selectedUnitId ?: 2;
        $weather = $this->weatherModel->getByUnitWithForecast($weatherUnitId);

        $this->view('home/alerts', [
            'districts' => $districts,
            'selectedUnitId' => $selectedUnitId,
            'alerts' => $alerts,
            'weather' => $weather,
            'title' => 'Cảnh báo thời vụ',
        ]);
    }

    public function careStagesLookup()
    {
        $keyword = trim($_GET['keyword'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;

        $result = $this->careStageModel->getApprovedGroupedByCrop($keyword, $page, $perPage);

        $queryParams = array_filter(['keyword' => $keyword]);
        $pagination = new Pagination($result['total'], $perPage, $page, $queryParams);

        $this->view('home/care_stages', [
            'keyword' => $keyword,
            'crops' => $result['data'],
            'pagination' => $pagination,
            'title' => 'Kỹ thuật chăm sóc cây trồng',
        ]);
    }

    private function resolveSelectedUnitId($districts, $requestedId)
    {
        if (empty($districts)) {
            return null;
        }

        $requested = (int)($requestedId ?? 0);

        // 0 means "all districts"
        if ($requested === 0) {
            return null;
        }

        foreach ($districts as $district) {
            if ((int)$district['id'] === $requested) {
                return $requested;
            }
        }

        return null;
    }
}
