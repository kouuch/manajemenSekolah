<?php
/**
 * Absensi Model
 * Handles attendance data operations
 */

require_once __DIR__ . '/Model.php';

class Absensi extends Model {
    protected $table = 'absensi';
    protected $fillable = [
        'siswa_id', 'tanggal', 'status', 'keterangan', 'mapel_id', 'created_by'
    ];
    
    /**
     * Get attendance by kelas and date
     */
    public function getByKelasAndDate($kelasId, $tanggal, $mapelId = null) {
        $sql = "SELECT absensi.*, siswa.nis, siswa.nama as siswa_nama
                FROM {$this->table}
                INNER JOIN siswa ON absensi.siswa_id = siswa.id
                WHERE siswa.kelas_id = :kelas_id 
                  AND absensi.tanggal = :tanggal";
        
        $params = ['kelas_id' => $kelasId, 'tanggal' => $tanggal];
        
        if ($mapelId) {
            $sql .= " AND absensi.mapel_id = :mapel_id";
            $params['mapel_id'] = $mapelId;
        } else {
            $sql .= " AND absensi.mapel_id IS NULL";
        }
        
        $sql .= " ORDER BY siswa.nama ASC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get students for attendance entry (including those without record)
     */
    public function getSiswaAbsensi($kelasId, $tanggal, $mapelId = null) {
        $sql = "SELECT siswa.id, siswa.nis, siswa.nama,
                       absensi.status, absensi.keterangan
                FROM siswa
                LEFT JOIN absensi ON siswa.id = absensi.siswa_id 
                     AND absensi.tanggal = :tanggal";
        
        $params = ['kelas_id' => $kelasId, 'tanggal' => $tanggal];
        
        if ($mapelId) {
            $sql .= " AND absensi.mapel_id = :mapel_id";
            $params['mapel_id'] = $mapelId;
        } else {
            $sql .= " AND absensi.mapel_id IS NULL";
        }
        
        $sql .= " WHERE siswa.kelas_id = :kelas_id AND siswa.status = 'Aktif'
                  ORDER BY siswa.nama ASC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Save or update attendance for a student
     */
    public function saveAbsensi($siswaId, $tanggal, $status, $keterangan = null, $mapelId = null) {
        // Check if exists
        $sql = "SELECT id FROM {$this->table} WHERE siswa_id = :siswa_id AND tanggal = :tanggal";
        $params = ['siswa_id' => $siswaId, 'tanggal' => $tanggal];
        
        if ($mapelId) {
            $sql .= " AND mapel_id = :mapel_id";
            $params['mapel_id'] = $mapelId;
        } else {
            $sql .= " AND mapel_id IS NULL";
        }
        
        $existing = $this->db->fetchOne($sql, $params);
        
        $data = [
            'siswa_id' => $siswaId,
            'tanggal' => $tanggal,
            'status' => $status,
            'keterangan' => $keterangan,
            'mapel_id' => $mapelId
        ];
        
        if ($existing) {
            return $this->update($existing['id'], $data);
        } else {
            return $this->create($data);
        }
    }
    
    /**
     * Bulk save attendance
     */
    public function bulkSave($attendanceData) {
        $success = 0;
        foreach ($attendanceData as $data) {
            if ($this->saveAbsensi(
                $data['siswa_id'], 
                $data['tanggal'], 
                $data['status'],
                $data['keterangan'] ?? null,
                $data['mapel_id'] ?? null
            )) {
                $success++;
            }
        }
        return $success;
    }
    
    /**
     * Get attendance stats for a date
     */
    public function getStats($tanggal, $kelasId = null) {
        $sql = "SELECT absensi.status, COUNT(*) as total
                FROM {$this->table}
                INNER JOIN siswa ON absensi.siswa_id = siswa.id
                WHERE absensi.tanggal = :tanggal 
                  AND absensi.mapel_id IS NULL";
        
        $params = ['tanggal' => $tanggal];
        
        if ($kelasId) {
            $sql .= " AND siswa.kelas_id = :kelas_id";
            $params['kelas_id'] = $kelasId;
        }
        
        $sql .= " GROUP BY absensi.status";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get monthly attendance summary
     */
    public function getMonthlySummary($year, $month, $siswaId = null) {
        $sql = "SELECT tanggal, status FROM {$this->table}
                WHERE YEAR(tanggal) = :year 
                  AND MONTH(tanggal) = :month
                  AND mapel_id IS NULL";
        
        $params = ['year' => $year, 'month' => $month];
        
        if ($siswaId) {
            $sql .= " AND siswa_id = :siswa_id";
            $params['siswa_id'] = $siswaId;
        }
        
        $sql .= " ORDER BY tanggal ASC";
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get monthly attendance statistics for reporting
     */
    public function getMonthlyStats($year, $month, $kelasId = null) {
        $sql = "SELECT absensi.status, COUNT(*) as total
                FROM {$this->table}
                INNER JOIN siswa ON absensi.siswa_id = siswa.id
                WHERE YEAR(absensi.tanggal) = :year 
                  AND MONTH(absensi.tanggal) = :month
                  AND absensi.mapel_id IS NULL";
        
        $params = ['year' => $year, 'month' => $month];
        
        if ($kelasId) {
            $sql .= " AND siswa.kelas_id = :kelas_id";
            $params['kelas_id'] = $kelasId;
        }
        
        $sql .= " GROUP BY absensi.status";
        
        $results = $this->db->fetchAll($sql, $params);
        
        // Ensure all statuses exist in result
        $stats = [
            ['status' => 'H', 'total' => 0],
            ['status' => 'S', 'total' => 0],
            ['status' => 'I', 'total' => 0],
            ['status' => 'A', 'total' => 0]
        ];
        
        foreach ($results as $row) {
            foreach ($stats as &$s) {
                if ($s['status'] === $row['status']) {
                    $s['total'] = $row['total'];
                }
            }
        }
        
        return $stats;
    }
}
