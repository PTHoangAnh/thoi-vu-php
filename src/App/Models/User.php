<?php

namespace App\Models;

class User extends BaseModel
{
    protected $table = 'tai_khoan';

    public function findByUsername($username)
    {
        return $this->findOneBy('ten_dang_nhap', $username);
    }

    public function findByEmail($email)
    {
        return $this->findOneBy('email', $email);
    }

    public function verifyPassword($password, $hashedPassword)
    {
        return password_verify($password, $hashedPassword);
    }

    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function updatePassword($id, $newPassword)
    {
        return $this->update($id, ['mat_khau_hash' => $this->hashPassword($newPassword)]);
    }

    public function updatePasswordWithForce($id, $newPassword, $forceChange = false)
    {
        return $this->update($id, [
            'mat_khau_hash' => $this->hashPassword($newPassword),
            'force_change_password' => $forceChange ? 1 : 0,
        ]);
    }

    public function setForceChangePassword($id, $forceChange = true)
    {
        return $this->update($id, [
            'force_change_password' => $forceChange ? 1 : 0,
        ]);
    }

    public function updateProfile($id, array $data)
    {
        $allowed = ['ho_ten', 'email', 'sdt', 'avatar'];
        $payload = array_intersect_key($data, array_flip($allowed));
        if (empty($payload)) {
            return false;
        }
        return $this->update($id, $payload);
    }

    public function updateLastLogin($id)
    {
        $sql = "UPDATE {$this->table} SET ngay_dang_nhap_cuoi = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getStaffAccounts($keyword = '', $status = '')
    {
        $sql = "SELECT tk.*, dv.ten_don_vi
                FROM {$this->table} tk
                LEFT JOIN tinh_sl dv ON dv.id = tk.id_don_vi
                WHERE tk.vai_tro = 'can_bo'";
        $params = [];

        if ($status !== '') {
            $sql .= " AND tk.trang_thai = :status";
            $params['status'] = $status;
        }

        if ($keyword !== '') {
            $sql .= " AND (tk.ho_ten LIKE :kw OR tk.ten_dang_nhap LIKE :kw OR dv.ten_don_vi LIKE :kw)";
            $params['kw'] = '%' . $keyword . '%';
        }

        $sql .= " ORDER BY tk.ngay_tao DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function countByRole($role)
    {
        return $this->count(['vai_tro' => $role]);
    }
}
