<?php

namespace App\Models;

class Season extends BaseModel
{
    protected $table = 'vu_mua';

    public function findByMonth($month)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE
                    (thang_bat_dau <= thang_ket_thuc AND :month BETWEEN thang_bat_dau AND thang_ket_thuc)
                    OR
                    (thang_bat_dau > thang_ket_thuc AND (:month >= thang_bat_dau OR :month <= thang_ket_thuc))
                ORDER BY id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['month' => $month]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
