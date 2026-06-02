<?php

namespace App\Models;

class CareStage extends BaseModel
{
    protected $table = 'giai_doan_cham_soc';

    public function getByCrop($cropId, $onlyApproved = true)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id_cay = :crop_id";
        $params = ['crop_id' => $cropId];

        if ($onlyApproved) {
            $sql .= " AND trang_thai = 'da_duyet'";
        }

        $sql .= " ORDER BY thu_tu ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getByStaff($staffId)
    {
        $sql = "SELECT g.*, c.ten_cay
                FROM {$this->table} g
                INNER JOIN cay_trong c ON c.id = g.id_cay
                WHERE g.id_can_bo = :staff_id
                ORDER BY g.ngay_cap_nhat DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['staff_id' => $staffId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPendingForApproval()
    {
        $sql = "SELECT g.*, c.ten_cay, tk.ho_ten AS ten_can_bo
                FROM {$this->table} g
                INNER JOIN cay_trong c ON c.id = g.id_cay
                INNER JOIN tai_khoan tk ON tk.id = g.id_can_bo
                WHERE g.trang_thai = 'cho_duyet'
                ORDER BY g.ngay_cap_nhat ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getApprovedGroupedByCrop($keyword = '', $page = 1, $perPage = 10)
    {
        $sql = "SELECT DISTINCT c.id, c.ten_cay, c.anh_chinh, l.ten_loai
                FROM cay_trong c
                INNER JOIN loai_cay l ON l.id = c.id_loai
                INNER JOIN {$this->table} g ON g.id_cay = c.id
                WHERE g.trang_thai = 'da_duyet' AND c.trang_thai = 'da_duyet'";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (c.ten_cay LIKE :kw OR c.ten_dia_phuong LIKE :kw)";
            $params['kw'] = '%' . $keyword . '%';
        }

        $sql .= " ORDER BY c.ten_cay ASC";

        // Count
        $countSql = "SELECT COUNT(*) as total FROM (SELECT DISTINCT c.id
                FROM cay_trong c
                INNER JOIN loai_cay l ON l.id = c.id_loai
                INNER JOIN {$this->table} g ON g.id_cay = c.id
                WHERE g.trang_thai = 'da_duyet' AND c.trang_thai = 'da_duyet'";
        if (!empty($keyword)) {
            $countSql .= " AND (c.ten_cay LIKE :kw OR c.ten_dia_phuong LIKE :kw)";
        }
        $countSql .= ") as sub";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $row = $countStmt->fetch(\PDO::FETCH_ASSOC);
        $total = (int)($row['total'] ?? 0);

        $offset = ($page - 1) * $perPage;
        $sql .= " LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(":$k", $v);
        }
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $crops = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Get stages for each crop
        foreach ($crops as &$crop) {
            $crop['stages'] = $this->getByCrop($crop['id'], true);
        }

        return ['data' => $crops, 'total' => $total];
    }
}
