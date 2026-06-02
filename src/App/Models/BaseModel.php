<?php
namespace App\Models;

use Core\Database;
use PDOException;
use Exception;

class BaseModel
{
    protected $db;
    protected $table;
    protected $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Bắt đầu transaction
     */
    public function beginTransaction()
    {
        return $this->db->beginTransaction();
    }
    
    /**
     * Commit transaction
     */
    public function commit()
    {
        return $this->db->commit();
    }
    
    /**
     * Rollback transaction
     */
    public function rollBack()
    {
        return $this->db->rollBack();
    }
    
    /**
     * Lấy database connection (dùng khi cần query trực tiếp)
     */
    public function getConnection()
    {
        return $this->db;
    }

    // Lấy tất cả các bản ghi
    public function findAll()
    {
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Alias cho findAll() - để tương thích với code gọi User::all()
    public function all($conditions = [])
    {
        if (empty($conditions)) {
            return $this->findAll();
        }
        
        $sql = "SELECT * FROM {$this->table}";
        $where = [];
        foreach ($conditions as $field => $value) {
            $where[] = "$field = :$field";
        }
        $sql .= " WHERE " . implode(' AND ', $where);
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($conditions);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Lấy bản ghi theo ID
    public function findById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // Lấy bản ghi theo điều kiện
    public function findBy($field, $value)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = :value";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['value' => $value]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Lấy 1 bản ghi theo điều kiện
    public function findOneBy($field, $value)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = :value LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['value' => $value]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // Alias cho findById() - để tương thích với code gọi find()
    public function find($id)
    {
        return $this->findById($id);
    }

    // Tạo bản ghi mới
    public function create($data)
    {
        $fields = array_keys($data);
        $values = array_map(fn($field) => ":$field", $fields);

        $sql = "INSERT INTO {$this->table} (" . implode(',', $fields) . ") 
                VALUES (" . implode(',', $values) . ")";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        return $this->db->lastInsertId();
    }

    // Cập nhật bản ghi
    public function update($id, $data)
    {
        $fields = array_map(fn($field) => "$field = :$field", array_keys($data));

        $sql = "UPDATE {$this->table} 
                SET " . implode(',', $fields) . "
                WHERE {$this->primaryKey} = :id";

        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    // Xóa bản ghi
    public function delete($id)
    {
        try {
            $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['id' => $id]);
        } catch (\PDOException $e) {
            // Log lỗi để debug
            error_log("Delete error in {$this->table}: " . $e->getMessage());
            // Kiểm tra nếu là lỗi foreign key constraint
            if ($e->getCode() == '23000') {
                return false;
            }
            throw $e;
        }
    }

    // Đếm số lượng bản ghi
    public function count($conditions = [])
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $field => $value) {
                $where[] = "$field = :$field";
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($conditions);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    // Tìm kiếm có phân trang
    public function paginate($page = 1, $perPage = 10, $conditions = [])
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM {$this->table}";
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $field => $value) {
                $where[] = "$field = :$field";
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $sql .= " LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        
        foreach ($conditions as $field => $value) {
            $stmt->bindValue(":$field", $value);
        }
        
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Phân trang với tìm kiếm
     * 
     * @param array $searchFields Các trường cần tìm kiếm ['field1', 'field2']
     * @param string $keyword Từ khóa tìm kiếm
     * @param array $conditions Điều kiện lọc bổ sung ['field' => 'value']
     * @param int $page Trang hiện tại
     * @param int $perPage Số bản ghi trên mỗi trang
     * @param string $orderBy Sắp xếp (vd: 'created_at DESC')
     * @return array ['data' => [...], 'pagination' => Pagination object]
     */
    public function searchWithPagination($searchFields = [], $keyword = '', $conditions = [], $page = 1, $perPage = 10, $orderBy = null)
    {
        // Đếm tổng số bản ghi
        $countSql = "SELECT COUNT(*) as total FROM {$this->table}";
        $whereClauses = [];
        $params = [];
        
        // Thêm điều kiện tìm kiếm
        if (!empty($keyword) && !empty($searchFields)) {
            $searchClauses = [];
            foreach ($searchFields as $field) {
                $searchClauses[] = "$field LIKE :keyword";
            }
            $whereClauses[] = '(' . implode(' OR ', $searchClauses) . ')';
            $params['keyword'] = "%$keyword%";
        }
        
        // Thêm điều kiện lọc
        if (!empty($conditions)) {
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "$field = :$field";
                $params[$field] = $value;
            }
        }
        
        if (!empty($whereClauses)) {
            $countSql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $stmt = $this->db->prepare($countSql);
        $stmt->execute($params);
        $totalRecords = (int)$stmt->fetch(\PDO::FETCH_ASSOC)['total'];
        
        // Lấy dữ liệu với phân trang
        $dataSql = "SELECT * FROM {$this->table}";
        if (!empty($whereClauses)) {
            $dataSql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        // Thêm order by
        if ($orderBy) {
            $dataSql .= " ORDER BY $orderBy";
        }
        
        $offset = ($page - 1) * $perPage;
        $dataSql .= " LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($dataSql);
        
        // Bind tham số
        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        
        $stmt->execute();
        $data = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Tạo query params cho pagination
        $queryParams = [];
        if (!empty($keyword)) {
            $queryParams['keyword'] = $keyword;
        }
        foreach ($conditions as $field => $value) {
            $queryParams[$field] = $value;
        }
        
        // Tạo đối tượng pagination
        $pagination = new \Core\Pagination($totalRecords, $perPage, $page, $queryParams);
        
        return [
            'data' => $data,
            'pagination' => $pagination,
            'total' => $totalRecords
        ];
    }
}
