<?php
/**
 * Base Model Class
 * Provides common CRUD operations for all models
 */

require_once __DIR__ . '/../includes/database.php';

abstract class Model {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Get database instance
     */
    protected function getDb() {
        return $this->db;
    }
    
    /**
     * Find record by ID
     */
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }
    
    /**
     * Get all records with optional conditions
     */
    public function all($conditions = [], $orderBy = null, $limit = null) {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $placeholder = str_replace('.', '_', $column);
                $where[] = "{$column} = :{$placeholder}";
                $params[$placeholder] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get paginated records
     */
    public function paginate($page = 1, $perPage = 10, $conditions = [], $orderBy = null) {
        $offset = ($page - 1) * $perPage;
        
        // Count total
        $countSql = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $placeholder = str_replace('.', '_', $column);
                $where[] = "{$column} = :{$placeholder}";
                $params[$placeholder] = $value;
            }
            $countSql .= " WHERE " . implode(' AND ', $where);
        }
        
        $totalResult = $this->db->fetchOne($countSql, $params);
        $total = $totalResult['total'] ?? 0;
        
        // Get data
        $sql = "SELECT * FROM {$this->table}";
        
        if (!empty($conditions)) {
            $where = [];
            foreach (array_keys($conditions) as $column) {
                $placeholder = str_replace('.', '_', $column);
                $where[] = "{$column} = :{$placeholder}";
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";
        
        $data = $this->db->fetchAll($sql, $params);
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($total / $perPage)
        ];
    }
    
    /**
     * Create new record
     */
    public function create($data) {
        // Filter only fillable fields
        $filtered = array_intersect_key($data, array_flip($this->fillable));
        
        if (empty($filtered)) {
            return false;
        }
        
        return $this->db->insert($this->table, $filtered);
    }
    
    /**
     * Update record
     */
    public function update($id, $data) {
        // Filter only fillable fields
        $filtered = array_intersect_key($data, array_flip($this->fillable));
        
        if (empty($filtered)) {
            return false;
        }
        
        return $this->db->update($this->table, $filtered, "{$this->primaryKey} = :id", ['id' => $id]);
    }
    
    /**
     * Delete record
     */
    public function delete($id) {
        return $this->db->delete($this->table, "{$this->primaryKey} = :id", ['id' => $id]);
    }
    
    /**
     * Count records
     */
    public function count($conditions = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $placeholder = str_replace('.', '_', $column);
                $where[] = "{$column} = :{$placeholder}";
                $params[$placeholder] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return $result['total'] ?? 0;
    }
    
    /**
     * Execute raw query
     */
    public function raw($sql, $params = []) {
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Execute raw query and get single row
     */
    public function rawOne($sql, $params = []) {
        return $this->db->fetchOne($sql, $params);
    }
}
