<?php

namespace App\Models;

class CropCalendar extends BaseModel
{
    protected $table = 'lich_thoi_vu';

    public function getByCrop($cropId, $unitId = null, $onlyApproved = true)
    {
        $sql = "SELECT ltv.*, vm.ten_vu, dv.ten_don_vi
                FROM lich_thoi_vu ltv
                INNER JOIN vu_mua vm ON vm.id = ltv.id_vu
                INNER JOIN tinh_sl dv ON dv.id = ltv.id_don_vi
                WHERE ltv.id_cay = :crop_id";
        $params = ['crop_id' => $cropId];

        if ($unitId) {
            $sql .= " AND ltv.id_don_vi = :unit_id";
            $params['unit_id'] = $unitId;
        }

        if ($onlyApproved) {
            $sql .= " AND ltv.trang_thai = 'da_duyet'";
        }

        $sql .= " ORDER BY ltv.thang_xuat_hien ASC, ltv.id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getByStaff($staffId)
    {
        $sql = "SELECT ltv.*, c.ten_cay, vm.ten_vu, dv.ten_don_vi
                FROM lich_thoi_vu ltv
                INNER JOIN cay_trong c ON c.id = ltv.id_cay
                INNER JOIN vu_mua vm ON vm.id = ltv.id_vu
                INNER JOIN tinh_sl dv ON dv.id = ltv.id_don_vi
                WHERE ltv.id_can_bo = :staff_id
                ORDER BY ltv.ngay_cap_nhat DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['staff_id' => $staffId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPendingForApproval()
    {
        $sql = "SELECT ltv.*, c.ten_cay, vm.ten_vu, dv.ten_don_vi, tk.ho_ten AS ten_can_bo
                FROM lich_thoi_vu ltv
                INNER JOIN cay_trong c ON c.id = ltv.id_cay
                INNER JOIN vu_mua vm ON vm.id = ltv.id_vu
                INNER JOIN tinh_sl dv ON dv.id = ltv.id_don_vi
                INNER JOIN tai_khoan tk ON tk.id = ltv.id_can_bo
                WHERE ltv.trang_thai = 'cho_duyet'
                ORDER BY ltv.ngay_cap_nhat ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
