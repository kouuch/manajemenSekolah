<?php
/**
 * Laporan Controller
 * Handles data fetching for various reporting modules
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Absensi.php';
require_once __DIR__ . '/../models/Poin.php';
require_once __DIR__ . '/../models/Siswa.php';
require_once __DIR__ . '/../models/Guru.php';
require_once __DIR__ . '/../models/Kelas.php';
require_once __DIR__ . '/../models/JamPelajaran.php';
require_once __DIR__ . '/../models/MataPelajaran.php';

class LaporanController extends Controller {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * GET /api/laporan/data - Get Report Data based on type and filters
     */
    public function data() {
        $type = $this->getQuery('type');
        $filters = $this->getQuery();
        
        switch ($type) {
            case 'absensi-matriks':
                return $this->getAbsensiMatriks($filters);
            case 'absensi-statistik':
                return $this->getAbsensiStatistik($filters);
            case 'siswa-induk':
                return $this->getSiswaInduk($filters);
            case 'guru-beban':
                return $this->getGuruBeban($filters);
            case 'poin-prestasi':
                return $this->getPoinRank($filters, 'Prestasi');
            case 'poin-pelanggaran':
                return $this->getPoinRank($filters, 'Pelanggaran');
            case 'jadwal-kelas':
                return $this->getJadwalKelas($filters);
            case 'siswa-demografi':
                return $this->getDemografi($filters);
            case 'direktori-guru':
                return $this->getDirektoriGuru($filters);
            case 'resume-harian':
                return $this->getResumeHarian($filters);
            default:
                return $this->error('Tipe laporan tidak valid');
        }
    }

    private function getAbsensiMatriks($f) {
        $bulan = $f['bulan'] ?? date('m');
        $tahun = $f['tahun'] ?? date('Y');
        $kelasId = $f['kelas_id'] ?? '';
        
        if (!$kelasId) return $this->error('Pilih kelas terlebih dahulu');

        $siswaModel = new Siswa();
        $siswaList = $siswaModel->all(['kelas_id' => $kelasId, 'status' => 'Aktif'], 'nama ASC');
        
        $sql = "SELECT siswa_id, DAY(tanggal) as tgl, status 
                FROM absensi 
                WHERE YEAR(tanggal) = :tahun AND MONTH(tanggal) = :bulan 
                AND mapel_id IS NULL";
        $records = $this->db->fetchAll($sql, ['tahun' => $tahun, 'bulan' => $bulan]);
        
        $matrix = [];
        foreach ($records as $r) {
            $matrix[$r['siswa_id']][$r['tgl']] = $r['status'];
        }

        return $this->success([
            'siswa' => $siswaList,
            'matrix' => $matrix,
            'days' => date('t', strtotime("$tahun-$bulan-01"))
        ]);
    }

    private function getAbsensiStatistik($f) {
        $bulan = $f['bulan'] ?? date('m');
        $tahun = $f['tahun'] ?? date('Y');
        
        $sql = "SELECT k.nama as kelas_nama, 
                       SUM(CASE WHEN a.status = 'H' THEN 1 ELSE 0 END) * 100.0 / COUNT(a.id) as persentase
                FROM kelas k
                LEFT JOIN siswa s ON k.id = s.kelas_id
                LEFT JOIN absensi a ON s.id = a.siswa_id AND YEAR(a.tanggal) = :tahun AND MONTH(a.tanggal) = :bulan
                WHERE a.id IS NOT NULL
                GROUP BY k.id";
        
        $perKelas = $this->db->fetchAll($sql, ['tahun' => $tahun, 'bulan' => $bulan]);
        
        return $this->success($perKelas);
    }

    private function getSiswaInduk($f) {
        $kelasId = $f['kelas_id'] ?? '';
        $cond = ['status' => 'Aktif'];
        if ($kelasId) $cond['kelas_id'] = $kelasId;
        
        $siswaModel = new Siswa();
        return $this->success($siswaModel->allWithKelas($cond));
    }

    private function getGuruBeban($f) {
        $sql = "SELECT g.nama, COUNT(j.id) as total_jam
                FROM guru g
                LEFT JOIN jadwal j ON g.id = j.guru_id
                GROUP BY g.id
                ORDER BY total_jam DESC";
        return $this->success($this->db->fetchAll($sql));
    }

    private function getPoinRank($f, $tipe) {
        $poinModel = new Poin();
        return $this->success($poinModel->getTopStudents(50, $tipe));
    }

    private function getJadwalKelas($f) {
        $kelasId = $f['kelas_id'] ?? '';
        if (!$kelasId) return $this->error('Pilih kelas');
        
        $sql = "SELECT j.*, m.nama as mapel_nama, g.nama as guru_nama
                FROM jadwal j
                JOIN mata_pelajaran m ON j.mapel_id = m.id
                JOIN guru g ON j.guru_id = g.id
                WHERE j.kelas_id = :kelas_id
                ORDER BY j.hari, j.jam_mulai";
        return $this->success($this->db->fetchAll($sql, ['kelas_id' => $kelasId]));
    }

    private function getDemografi($f) {
        $gender = $this->db->fetchAll("SELECT jenis_kelamin, COUNT(*) as total FROM siswa GROUP BY jenis_kelamin");
        $tk = $this->db->fetchAll("SELECT tingkat, COUNT(*) as total FROM kelas k JOIN siswa s ON k.id = s.kelas_id GROUP BY tingkat");
        return $this->success(['gender' => $gender, 'tingkat' => $tk]);
    }

    private function getDirektoriGuru($f) {
        $sql = "SELECT g.*, k.nama as wali_kelas_dari 
                FROM guru g 
                LEFT JOIN kelas k ON g.id = k.wali_kelas_id 
                ORDER BY g.nama ASC";
        return $this->success($this->db->fetchAll($sql));
    }

    private function getResumeHarian($f) {
        $tgl = date('Y-m-d');
        $absensi = $this->db->fetchOne("SELECT COUNT(*) as total FROM absensi WHERE tanggal = :tgl", ['tgl' => $tgl]);
        $poin = $this->db->fetchOne("SELECT COUNT(*) as total FROM poin WHERE tanggal = :tgl", ['tgl' => $tgl]);
        return $this->success(['absensi' => $absensi['total'], 'poin' => $poin['total']]);
    }
}
