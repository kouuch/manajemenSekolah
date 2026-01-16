<?php
/**
 * Kelas Model
 * Handles class data operations
 */

require_once __DIR__ . '/Model.php';

class Kelas extends Model {
    protected $table = 'kelas';
    protected $fillable = [
        'nama', 'tingkat', 'jurusan', 'kapasitas', 'ruangan',
        'wali_kelas_id', 'tahun_ajaran'
    ];
    
    /**
     * Get all classes with wali kelas and student count
     */
    public function allWithDetails() {
        $sql = "SELECT kelas.*, 
                       guru.nama as wali_nama,
                       COUNT(siswa.id) as terisi
                FROM {$this->table}
                LEFT JOIN guru ON kelas.wali_kelas_id = guru.id
                LEFT JOIN siswa ON kelas.id = siswa.kelas_id AND siswa.status = 'Aktif'
                GROUP BY kelas.id
                ORDER BY kelas.tingkat, kelas.nama";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get by tingkat
     */
    public function getByTingkat($tingkat) {
        return $this->all(['tingkat' => $tingkat], 'nama ASC');
    }
    
    /**
     * Get single with details
     */
    public function findWithDetails($id) {
        $sql = "SELECT kelas.*, 
                       guru.nama as wali_nama,
                       COUNT(siswa.id) as terisi
                FROM {$this->table}
                LEFT JOIN guru ON kelas.wali_kelas_id = guru.id
                LEFT JOIN siswa ON kelas.id = siswa.kelas_id AND siswa.status = 'Aktif'
                WHERE kelas.id = :id
                GROUP BY kelas.id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }
    
    /**
     * Get simple list for dropdowns
     */
    public function getList() {
        $sql = "SELECT id, nama, tingkat, jurusan FROM {$this->table} ORDER BY tingkat, nama";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Count by tingkat
     */
    public function countByTingkat() {
        $sql = "SELECT tingkat, COUNT(*) as total FROM {$this->table} GROUP BY tingkat";
        return $this->db->fetchAll($sql);
    }
}
