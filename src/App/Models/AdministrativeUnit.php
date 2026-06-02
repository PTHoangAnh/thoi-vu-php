<?php

namespace App\Models;

class AdministrativeUnit extends BaseModel
{
    protected $table = 'tinh_sl';

    public function getDistricts()
    {
        $sql = "SELECT t.*, p.ten_don_vi AS ten_cap_tren
                FROM {$this->table} t
                LEFT JOIN {$this->table} p ON p.id = t.id_cha
                WHERE t.cap_don_vi IN ('xa', 'phuong', 'dac_khu')
                ORDER BY t.ten_don_vi ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllWithParent()
    {
        $sql = "SELECT t.*, p.ten_don_vi AS ten_cap_tren
                FROM {$this->table} t
                LEFT JOIN {$this->table} p ON p.id = t.id_cha
                ORDER BY t.id_cha ASC, t.ten_don_vi ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getByLevel($level)
    {
        return $this->all(['cap_don_vi' => $level]);
    }

    public function getAll()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY cap_don_vi ASC, ten_don_vi ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
