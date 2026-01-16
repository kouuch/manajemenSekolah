<?php
/**
 * Siswa Model
 * Handles student data operations
 */

require_once __DIR__ . '/Model.php';

class Siswa extends Model {
    protected $table = 'siswa';
    protected $fillable = [
        'nis', 'nisn', 'nama', 'jenis_kelamin', 'tempat_lahir',
        'tanggal_lahir', 'alamat', 'telepon', 'email', 'foto',
        'kelas_id', 'status'
    ];
    
    /**
     * Get all students with kelas info
     */
    public function allWithKelas($conditions = [], $orderBy = 'siswa.nama ASC') {
        $sql = "SELECT siswa.*, kelas.nama as kelas_nama, kelas.tingkat, kelas.jurusan 
                FROM {$this->table} 
                LEFT JOIN kelas ON siswa.kelas_id = kelas.id";
        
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
        
        $sql .= " ORDER BY {$orderBy}";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get students by kelas
     */
    public function getByKelas($kelasId) {
        return $this->all(['kelas_id' => $kelasId], 'nama ASC');
    }
    
    /**
     * Get active students only
     */
    public function getAktif() {
        return $this->allWithKelas(['siswa.status' => 'Aktif']);
    }
    
    /**
     * Count students by status
     */
    public function countByStatus() {
        $sql = "SELECT status, COUNT(*) as total FROM {$this->table} GROUP BY status";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Count students per kelas
     */
    public function countPerKelas() {
        $sql = "SELECT kelas_id, COUNT(*) as total FROM {$this->table} 
                WHERE status = 'Aktif' GROUP BY kelas_id";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Search students
     */
    public function search($keyword, $kelasId = null, $status = null) {
        $sql = "SELECT siswa.*, kelas.nama as kelas_nama 
                FROM {$this->table} 
                LEFT JOIN kelas ON siswa.kelas_id = kelas.id
                WHERE (siswa.nis LIKE :keyword OR siswa.nama LIKE :keyword OR siswa.nisn LIKE :keyword)";
        
        $params = ['keyword' => "%{$keyword}%"];
        
        if ($kelasId) {
            $sql .= " AND siswa.kelas_id = :kelas_id";
            $params['kelas_id'] = $kelasId;
        }
        
        if ($status) {
            $sql .= " AND siswa.status = :status";
            $params['status'] = $status;
        }
        
        $sql .= " ORDER BY siswa.nama ASC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get single student with kelas info
     */
    public function findWithKelas($id) {
        $sql = "SELECT siswa.*, kelas.nama as kelas_nama, kelas.tingkat, kelas.jurusan 
                FROM {$this->table} 
                LEFT JOIN kelas ON siswa.kelas_id = kelas.id
                WHERE siswa.id = :id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }
}
