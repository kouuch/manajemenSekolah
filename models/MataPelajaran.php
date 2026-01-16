<?php
/**
 * MataPelajaran Model
 * Handles subject data operations
 */

require_once __DIR__ . '/Model.php';

class MataPelajaran extends Model {
    protected $table = 'mata_pelajaran';
    protected $fillable = [
        'kode', 'nama', 'kategori', 'jam_per_minggu', 'deskripsi', 'aktif'
    ];
    
    /**
     * Get all with teacher count
     */
    public function allWithGuruCount() {
        $sql = "SELECT mata_pelajaran.*, 
                       COUNT(DISTINCT guru_mapel.guru_id) as guru_count
                FROM {$this->table}
                LEFT JOIN guru_mapel ON mata_pelajaran.id = guru_mapel.mapel_id
                GROUP BY mata_pelajaran.id
                ORDER BY mata_pelajaran.nama ASC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get by kategori
     */
    public function getByKategori($kategori) {
        return $this->all(['kategori' => $kategori], 'nama ASC');
    }
    
    /**
     * Get active only
     */
    public function getAktif() {
        return $this->all(['aktif' => 1], 'nama ASC');
    }
    
    /**
     * Count by kategori
     */
    public function countByKategori() {
        $sql = "SELECT kategori, COUNT(*) as total FROM {$this->table} GROUP BY kategori";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get simple list for dropdowns
     */
    public function getList() {
        $sql = "SELECT id, kode, nama FROM {$this->table} WHERE aktif = 1 ORDER BY nama";
        return $this->db->fetchAll($sql);
    }
}
