<?php
/**
 * Poin Model
 * Handles student points (achievements & violations)
 */

require_once __DIR__ . '/Model.php';

class Poin extends Model {
    protected $table = 'poin';
    protected $fillable = [
        'siswa_id', 'tipe', 'jenis', 'deskripsi', 'kategori', 'poin', 'tanggal', 'created_by'
    ];
    
    /**
     * Get all points with student info
     */
    public function allWithSiswa($tipe = null, $limit = null) {
        $sql = "SELECT poin.*, siswa.nama as siswa_nama, 
                       kelas.nama as kelas_nama
                FROM {$this->table}
                INNER JOIN siswa ON poin.siswa_id = siswa.id
                LEFT JOIN kelas ON siswa.kelas_id = kelas.id";
        
        $params = [];
        
        if ($tipe) {
            $sql .= " WHERE poin.tipe = :tipe";
            $params['tipe'] = $tipe;
        }
        
        $sql .= " ORDER BY poin.tanggal DESC, poin.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get prestasi only
     */
    public function getPrestasi($limit = null) {
        return $this->allWithSiswa('Prestasi', $limit);
    }
    
    /**
     * Get pelanggaran only
     */
    public function getPelanggaran($limit = null) {
        return $this->allWithSiswa('Pelanggaran', $limit);
    }
    
    /**
     * Get student total points
     */
    public function getSiswaTotal($siswaId) {
        $sql = "SELECT SUM(poin) as total FROM {$this->table} WHERE siswa_id = :siswa_id";
        $result = $this->db->fetchOne($sql, ['siswa_id' => $siswaId]);
        return $result['total'] ?? 0;
    }
    
    /**
     * Get points summary for a period
     */
    public function getSummary($year = null, $month = null) {
        $sql = "SELECT 
                    SUM(CASE WHEN tipe = 'Prestasi' THEN 1 ELSE 0 END) as total_prestasi,
                    SUM(CASE WHEN tipe = 'Pelanggaran' THEN 1 ELSE 0 END) as total_pelanggaran,
                    SUM(CASE WHEN tipe = 'Prestasi' THEN poin ELSE 0 END) as poin_prestasi,
                    SUM(CASE WHEN tipe = 'Pelanggaran' THEN poin ELSE 0 END) as poin_pelanggaran
                FROM {$this->table}
                WHERE 1=1";
        
        $params = [];
        
        if ($year) {
            $sql .= " AND YEAR(tanggal) = :year";
            $params['year'] = $year;
        }
        
        if ($month) {
            $sql .= " AND MONTH(tanggal) = :month";
            $params['month'] = $month;
        }
        
        return $this->db->fetchOne($sql, $params);
    }
    
    /**
     * Get top students by points (Alias for getTopSiswa with extra params)
     */
    public function getTopStudents($limit = 5, $tipe = null) {
        $sql = "SELECT siswa.id, siswa.nama as siswa_nama, kelas.nama as kelas_nama,
                       SUM(poin.poin) as total_poin
                FROM siswa
                INNER JOIN poin ON siswa.id = poin.siswa_id
                LEFT JOIN kelas ON siswa.kelas_id = kelas.id
                WHERE siswa.status = 'Aktif'";
        
        $params = [];
        
        if ($tipe) {
            $sql .= " AND poin.tipe = :tipe";
            $params['tipe'] = $tipe;
        }
        
        $sql .= " GROUP BY siswa.id
                ORDER BY total_poin DESC
                LIMIT {$limit}";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get by date range
     */
    public function getByDateRange($startDate, $endDate, $tipe = null) {
        $sql = "SELECT poin.*, siswa.nama as siswa_nama, kelas.nama as kelas_nama
                FROM {$this->table}
                INNER JOIN siswa ON poin.siswa_id = siswa.id
                LEFT JOIN kelas ON siswa.kelas_id = kelas.id
                WHERE poin.tanggal BETWEEN :start_date AND :end_date";
        
        $params = ['start_date' => $startDate, 'end_date' => $endDate];
        
        if ($tipe) {
            $sql .= " AND poin.tipe = :tipe";
            $params['tipe'] = $tipe;
        }
        
        $sql .= " ORDER BY poin.tanggal DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
}
