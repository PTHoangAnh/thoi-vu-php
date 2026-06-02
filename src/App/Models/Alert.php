<?php

namespace App\Models;

class Alert extends BaseModel
{
    protected $table = 'canh_bao';

    public function getLatestPendingForApproval($limit = 6)
    {
        $sql = "SELECT cb.*, dv.ten_don_vi, c.ten_cay, tk.ho_ten AS ten_can_bo
                FROM {$this->table} cb
                LEFT JOIN tinh_sl dv ON dv.id = cb.id_don_vi
                LEFT JOIN cay_trong c ON c.id = cb.id_cay
                INNER JOIN tai_khoan tk ON tk.id = cb.id_can_bo
                WHERE cb.trang_thai = 'nhap'
                ORDER BY cb.ngay_tao DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getLatest($limit = 6)
    {
        $sql = "SELECT cb.*, dv.ten_don_vi, c.ten_cay, tk.ho_ten AS ten_can_bo
                FROM {$this->table} cb
                LEFT JOIN tinh_sl dv ON dv.id = cb.id_don_vi
                LEFT JOIN cay_trong c ON c.id = cb.id_cay
                LEFT JOIN tai_khoan tk ON tk.id = cb.id_can_bo
                ORDER BY cb.ngay_tao DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getActiveByUnit($unitId = null, $limit = 10, $cropId = null, $prioritizeImportant = false)
    {
        $sql = "SELECT cb.*, dv.ten_don_vi, c.ten_cay
                FROM {$this->table} cb
                LEFT JOIN tinh_sl dv ON dv.id = cb.id_don_vi
                LEFT JOIN cay_trong c ON c.id = cb.id_cay
                WHERE cb.trang_thai = 'hien_thi'
                  AND NOW() BETWEEN cb.thoi_gian_bat_dau AND cb.thoi_gian_ket_thuc";
        $params = [];

        if ($unitId) {
            $sql .= " AND (cb.id_don_vi = :unit_id OR cb.id_don_vi IS NULL)";
            $params['unit_id'] = $unitId;
        }

        if ($cropId) {
            $sql .= " AND (cb.id_cay = :crop_id OR cb.id_cay IS NULL)";
            $params['crop_id'] = $cropId;
        }

        if ($prioritizeImportant) {
            $sql .= " ORDER BY (cb.loai_canh_bao = 'thoi_vu') DESC, cb.ngay_tao DESC, cb.thoi_gian_bat_dau DESC LIMIT :limit";
        } else {
            $sql .= " ORDER BY cb.ngay_tao DESC, cb.thoi_gian_bat_dau DESC LIMIT :limit";
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, \PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getByStaff($staffId)
    {
        $sql = "SELECT cb.*, dv.ten_don_vi, c.ten_cay
                FROM {$this->table} cb
                LEFT JOIN tinh_sl dv ON dv.id = cb.id_don_vi
                LEFT JOIN cay_trong c ON c.id = cb.id_cay
                WHERE cb.id_can_bo = :staff
                ORDER BY cb.ngay_tao DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['staff' => $staffId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPendingForApproval()
    {
        $sql = "SELECT cb.*, dv.ten_don_vi, c.ten_cay, tk.ho_ten AS ten_can_bo
                FROM {$this->table} cb
                LEFT JOIN tinh_sl dv ON dv.id = cb.id_don_vi
                LEFT JOIN cay_trong c ON c.id = cb.id_cay
                INNER JOIN tai_khoan tk ON tk.id = cb.id_can_bo
                WHERE cb.trang_thai = 'nhap'
                ORDER BY cb.ngay_tao ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
