<?php
namespace App\Models;

class SystemSettings extends BaseModel
{
    protected $table = 'system_settings';

    /**
     * Lấy giá trị setting theo key
     */
    public function getSetting($key, $default = null)
    {
        $setting = $this->findOneBy('setting_key', $key);
        return $setting ? $setting['setting_value'] : $default;
    }

    /**
     * Cập nhật hoặc tạo setting
     */
    public function setSetting($key, $value, $description = '')
    {
        $existing = $this->findOneBy('setting_key', $key);
        
        if ($existing) {
            return $this->update($existing['id'], [
                'setting_value' => $value,
                'description' => $description
            ]);
        } else {
            return $this->create([
                'setting_key' => $key,
                'setting_value' => $value,
                'description' => $description
            ]);
        }
    }

    /**
     * Lấy tất cả settings
     */
    public function getAllSettings()
    {
        return $this->findAll();
    }

    /**
     * Tìm kiếm settings
     */
    public function search($keyword)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE setting_key LIKE :keyword 
                OR description LIKE :keyword
                ORDER BY setting_key ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['keyword' => "%$keyword%"]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Lấy số ngày mượn tối đa
     */
    public function getMaxBorrowDays()
    {
        return (int)$this->getSetting('max_borrow_days', 14);
    }

    /**
     * Lấy số sách mượn tối đa mỗi lần
     */
    public function getMaxBooksPerBorrow()
    {
        return (int)$this->getSetting('max_books_per_borrow', 5);
    }

    /**
     * Lấy phí phạt mỗi ngày quá hạn
     */
    public function getFinePerDay()
    {
        return (int)$this->getSetting('fine_per_day', 5000);
    }
}
