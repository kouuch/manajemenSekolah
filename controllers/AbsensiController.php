<?php
/**
 * Absensi Controller
 * Handles attendance operations via API
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Absensi.php';
require_once __DIR__ . '/../models/Siswa.php';

class AbsensiController extends Controller {
    private $absensi;
    private $siswa;
    
    public function __construct() {
        $this->absensi = new Absensi();
        $this->siswa = new Siswa();
    }
    
    /**
     * GET /api/absensi - Get attendance list for a class and date
     */
    public function index() {
        $kelasId = $this->getQuery('kelas_id');
        $tanggal = $this->getQuery('tanggal', date('Y-m-d'));
        $mapelId = $this->getQuery('mapel_id');
        
        if (!$kelasId) {
            return $this->error('Parameter kelas_id diperlukan', 400);
        }
        
        // Get students with attendance status
        $data = $this->absensi->getSiswaAbsensi($kelasId, $tanggal, $mapelId);
        
        return $this->success($data);
    }
    
    /**
     * POST /api/absensi - Save attendance (bulk)
     */
    public function store() {
        $data = $this->getInput();
        
        if (empty($data['absensi']) || !is_array($data['absensi'])) {
            return $this->error('Data absensi tidak valid', 422);
        }
        
        $tanggal = $data['tanggal'] ?? date('Y-m-d');
        $mapelId = $data['mapel_id'] ?? null;
        
        $attendanceData = [];
        foreach ($data['absensi'] as $item) {
            if (empty($item['siswa_id']) || empty($item['status'])) {
                continue;
            }
            
            $attendanceData[] = [
                'siswa_id' => $item['siswa_id'],
                'tanggal' => $tanggal,
                'status' => $item['status'],
                'keterangan' => $item['keterangan'] ?? null,
                'mapel_id' => $mapelId
            ];
        }
        
        $saved = $this->absensi->bulkSave($attendanceData);
        
        return $this->success([
            'saved' => $saved,
            'total' => count($attendanceData)
        ], 'Absensi berhasil disimpan');
    }
    
    /**
     * PUT /api/absensi/{id} - Update single attendance
     */
    public function update($id) {
        $absensi = $this->absensi->find($id);
        
        if (!$absensi) {
            return $this->error('Data absensi tidak ditemukan', 404);
        }
        
        $data = $this->getInput();
        $result = $this->absensi->update($id, $data);
        
        if ($result !== false) {
            return $this->success(null, 'Absensi berhasil diperbarui');
        }
        
        return $this->error('Gagal memperbarui absensi', 500);
    }
    
    /**
     * GET /api/absensi/stats - Get attendance statistics
     */
    public function stats() {
        $tanggal = $this->getQuery('tanggal', date('Y-m-d'));
        $kelasId = $this->getQuery('kelas_id');
        
        $stats = $this->absensi->getStats($tanggal, $kelasId);
        
        // Convert to keyed array
        $result = ['H' => 0, 'S' => 0, 'I' => 0, 'A' => 0, 'T' => 0];
        foreach ($stats as $stat) {
            $result[$stat['status']] = (int) $stat['total'];
        }
        
        return $this->success($result);
    }
}
