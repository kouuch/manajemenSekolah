<?php
/**
 * Guru Model
 * Handles teacher data operations
 */

require_once __DIR__ . '/Model.php';

class Guru extends Model {
    protected $table = 'guru';
    protected $fillable = [
        'nip', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'alamat', 'telepon', 'email', 'foto', 'status_kepegawaian', 'aktif'
    ];
    
    /**
     * Get active teachers
     */
    public function getAktif() {
        return $this->all(['aktif' => 1], 'nama ASC');
    }
    
    /**
     * Count by employment status
     */
    public function countByStatus() {
        $sql = "SELECT status_kepegawaian, COUNT(*) as total 
                FROM {$this->table} 
                WHERE aktif = 1 
                GROUP BY status_kepegawaian";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Count inactive teachers
     */
    public function countInactive() {
        return $this->count(['aktif' => 0]);
    }
    
    /**
     * Get teachers with their subjects
     */
    public function allWithMapel() {
        $sql = "SELECT guru.*, GROUP_CONCAT(mata_pelajaran.nama SEPARATOR ', ') as mapel_list
                FROM {$this->table}
                LEFT JOIN guru_mapel ON guru.id = guru_mapel.guru_id
                LEFT JOIN mata_pelajaran ON guru_mapel.mapel_id = mata_pelajaran.id
                GROUP BY guru.id
                ORDER BY guru.nama ASC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get teacher with subjects
     */
    public function findWithMapel($id) {
        $sql = "SELECT guru.*, GROUP_CONCAT(mata_pelajaran.nama SEPARATOR ', ') as mapel_list
                FROM {$this->table}
                LEFT JOIN guru_mapel ON guru.id = guru_mapel.guru_id
                LEFT JOIN mata_pelajaran ON guru_mapel.mapel_id = mata_pelajaran.id
                WHERE guru.id = :id
                GROUP BY guru.id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }
    
    /**
     * Search teachers
     */
    public function search($keyword) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE nip LIKE :keyword OR nama LIKE :keyword
                ORDER BY nama ASC";
        return $this->db->fetchAll($sql, ['keyword' => "%{$keyword}%"]);
    }
    
    /**
     * Get wali kelas assignments
     */
    public function getWaliKelas() {
        $sql = "SELECT guru.*, kelas.nama as kelas_nama
                FROM {$this->table}
                INNER JOIN kelas ON guru.id = kelas.wali_kelas_id
                ORDER BY guru.nama ASC";
        return $this->db->fetchAll($sql);
    }
}
