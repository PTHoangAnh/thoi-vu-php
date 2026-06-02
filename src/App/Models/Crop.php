<?php

namespace App\Models;

class Crop extends BaseModel
{
    protected $table = 'cay_trong';

    public function getApprovedList($filters = [], $page = 0, $perPage = 12)
    {
        $sql = "SELECT c.*, l.ten_loai
                FROM {$this->table} c
                INNER JOIN loai_cay l ON l.id = c.id_loai
                WHERE c.trang_thai = 'da_duyet'";
        $params = [];

        if (!empty($filters['keyword'])) {
            $sql .= " AND (c.ten_cay LIKE :kw OR c.ten_dia_phuong LIKE :kw)";
            $params['kw'] = '%' . $filters['keyword'] . '%';
        }

        if (!empty($filters['id_loai'])) {
            $sql .= " AND c.id_loai = :id_loai";
            $params['id_loai'] = (int)$filters['id_loai'];
        }

        if (!empty($filters['id_vu'])) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM lich_thoi_vu ltv
                WHERE ltv.id_cay = c.id AND ltv.id_vu = :id_vu AND ltv.trang_thai = 'da_duyet'
            )";
            $params['id_vu'] = (int)$filters['id_vu'];
        }

        if (!empty($filters['id_don_vi'])) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM vung_trong_phu_hop vt
                WHERE vt.id_cay = c.id AND vt.id_don_vi = :id_don_vi
            )";
            $params['id_don_vi'] = (int)$filters['id_don_vi'];
        }

        $sql .= " ORDER BY c.ngay_tao DESC";

        if ($page > 0) {
            // Count total
            $countSql = preg_replace('/SELECT c\.\*, l\.ten_loai/', 'SELECT COUNT(*) as total', $sql);
            $countSql = preg_replace('/ORDER BY.*$/', '', $countSql);
            $countStmt = $this->db->prepare($countSql);
            $countStmt->execute($params);
            $total = (int)$countStmt->fetch(\PDO::FETCH_ASSOC)['total'];

            $offset = ($page - 1) * $perPage;
            $sql .= " LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            foreach ($params as $k => $v) {
                $stmt->bindValue(":$k", $v);
            }
            $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
            $stmt->execute();
            return ['data' => $stmt->fetchAll(\PDO::FETCH_ASSOC), 'total' => $total];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getRecommendedByMonth($month, $unitId, $limit = 8)
    {
        $sql = "SELECT DISTINCT c.*, l.ten_loai
                FROM cay_trong c
                INNER JOIN loai_cay l ON l.id = c.id_loai
                INNER JOIN lich_thoi_vu ltv ON ltv.id_cay = c.id
                WHERE c.trang_thai = 'da_duyet'
                  AND ltv.trang_thai = 'da_duyet'
                  AND ltv.thang_xuat_hien = :month";

        if (!empty($unitId)) {
            $sql .= " AND ltv.id_don_vi = :unit_id";
        }

        $sql .= " ORDER BY c.ngay_tao DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':month', (int)$month, \PDO::PARAM_INT);
        if (!empty($unitId)) {
            $stmt->bindValue(':unit_id', (int)$unitId, \PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getDetail($id)
    {
        $sql = "SELECT c.*, l.ten_loai, tk.ho_ten AS ten_can_bo
                FROM cay_trong c
                INNER JOIN loai_cay l ON l.id = c.id_loai
                INNER JOIN tai_khoan tk ON tk.id = c.id_nguoi_tao
                WHERE c.id = :id AND c.trang_thai = 'da_duyet'
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getByCreator($creatorId)
    {
        $sql = "SELECT c.*, l.ten_loai
                FROM cay_trong c
                INNER JOIN loai_cay l ON l.id = c.id_loai
                WHERE c.id_nguoi_tao = :creator
                ORDER BY c.ngay_tao DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['creator' => $creatorId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPendingForApproval()
    {
        $sql = "SELECT c.*, l.ten_loai, dv.ten_don_vi, tk.ho_ten AS ten_can_bo
                FROM cay_trong c
                INNER JOIN loai_cay l ON l.id = c.id_loai
                INNER JOIN tai_khoan tk ON tk.id = c.id_nguoi_tao
                LEFT JOIN tinh_sl dv ON dv.id = tk.id_don_vi
                WHERE c.trang_thai = 'cho_duyet'
                ORDER BY c.ngay_tao ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
