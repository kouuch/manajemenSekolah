<?php
/**
 * Jadwal Model
 * Handles schedule data operations
 */

require_once __DIR__ . '/Model.php';

class Jadwal extends Model {
    protected $table = 'jadwal';
    protected $fillable = [
        'kelas_id', 'mapel_id', 'guru_id', 'hari', 
        'jam_mulai', 'jam_selesai', 'ruangan', 'tahun_ajaran'
    ];
    
    /**
     * Get schedule by kelas with full details
     */
    public function getByKelas($kelasId, $tahunAjaran = '2025/2026') {
        $sql = "SELECT jadwal.*, 
                       mata_pelajaran.nama as mapel_nama, 
                       mata_pelajaran.kode as mapel_kode,
                       guru.nama as guru_nama
                FROM {$this->table}
                INNER JOIN mata_pelajaran ON jadwal.mapel_id = mata_pelajaran.id
                INNER JOIN guru ON jadwal.guru_id = guru.id
                WHERE jadwal.kelas_id = :kelas_id 
                  AND jadwal.tahun_ajaran = :tahun_ajaran
                ORDER BY FIELD(jadwal.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'),
                         jadwal.jam_mulai";
        
        return $this->db->fetchAll($sql, [
            'kelas_id' => $kelasId,
            'tahun_ajaran' => $tahunAjaran
        ]);
    }
    
    /**
     * Get schedule by kelas grouped by day
     */
    public function getByKelasGrouped($kelasId, $tahunAjaran = '2025/2026') {
        $schedule = $this->getByKelas($kelasId, $tahunAjaran);
        
        $grouped = [];
        foreach ($schedule as $item) {
            $grouped[$item['hari']][] = $item;
        }
        
        return $grouped;
    }
    
    /**
     * Get schedule by guru
     */
    public function getByGuru($guruId, $tahunAjaran = '2025/2026') {
        $sql = "SELECT jadwal.*, 
                       mata_pelajaran.nama as mapel_nama,
                       kelas.nama as kelas_nama
                FROM {$this->table}
                INNER JOIN mata_pelajaran ON jadwal.mapel_id = mata_pelajaran.id
                INNER JOIN kelas ON jadwal.kelas_id = kelas.id
                WHERE jadwal.guru_id = :guru_id 
                  AND jadwal.tahun_ajaran = :tahun_ajaran
                ORDER BY FIELD(jadwal.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'),
                         jadwal.jam_mulai";
        
        return $this->db->fetchAll($sql, [
            'guru_id' => $guruId,
            'tahun_ajaran' => $tahunAjaran
        ]);
    }
    
    /**
     * Get today's schedule by kelas
     */
    public function getTodayByKelas($kelasId) {
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $today = $days[date('w')];
        
        $sql = "SELECT jadwal.*, 
                       mata_pelajaran.nama as mapel_nama,
                       guru.nama as guru_nama
                FROM {$this->table}
                INNER JOIN mata_pelajaran ON jadwal.mapel_id = mata_pelajaran.id
                INNER JOIN guru ON jadwal.guru_id = guru.id
                WHERE jadwal.kelas_id = :kelas_id 
                  AND jadwal.hari = :hari
                ORDER BY jadwal.jam_mulai";
        
        return $this->db->fetchAll($sql, [
            'kelas_id' => $kelasId,
            'hari' => $today
        ]);
    }
    
    /**
     * Check for schedule conflict
     */
    public function hasConflict($kelasId, $hari, $jamMulai, $jamSelesai, $excludeId = null) {
        $sql = "SELECT id FROM {$this->table} 
                WHERE kelas_id = :kelas_id 
                  AND hari = :hari
                  AND ((jam_mulai < :jam_selesai AND jam_selesai > :jam_mulai))";
        
        $params = [
            'kelas_id' => $kelasId,
            'hari' => $hari,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai
        ];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        return $this->db->fetchOne($sql, $params) !== false;
    }
}
