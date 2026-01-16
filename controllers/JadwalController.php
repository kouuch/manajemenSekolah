<?php
/**
 * Jadwal Controller
 * Handles schedule CRUD operations via API
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Jadwal.php';
require_once __DIR__ . '/../models/Kelas.php';
require_once __DIR__ . '/../models/MataPelajaran.php';
require_once __DIR__ . '/../models/Guru.php';

class JadwalController extends Controller {
    private $jadwal;
    private $kelas;
    private $mapel;
    private $guru;
    
    public function __construct() {
        $this->jadwal = new Jadwal();
        $this->kelas = new Kelas();
        $this->mapel = new MataPelajaran();
        $this->guru = new Guru();
    }
    
    /**
     * GET /api/jadwal - List schedule for a class
     */
    public function index() {
        $kelasId = $this->getQuery('kelas_id');
        $tahunAjaran = $this->getQuery('tahun_ajaran', '2025/2026');
        
        if (!$kelasId) {
            return $this->error('Kelas ID required', 400);
        }
        
        $data = $this->jadwal->getByKelas($kelasId, $tahunAjaran);
        return $this->success($data);
    }
    
    /**
     * POST /api/jadwal - Create new schedule entry
     */
    public function store() {
        $data = $this->getInput();
        
        $errors = $this->validate($data, [
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'guru_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required'
        ]);
        
        if (!empty($errors)) {
            return $this->error(implode(', ', $errors), 422);
        }
        
        // Check for conflicts
        if ($this->jadwal->hasConflict($data['kelas_id'], $data['hari'], $data['jam_mulai'], $data['jam_selesai'])) {
            return $this->error('Terdapat bentrok jadwal di waktu tersebut', 422);
        }
        
        $id = $this->jadwal->create($data);
        
        if ($id) {
            return $this->success($this->jadwal->find($id), 'Jadwal berhasil ditambahkan');
        }
        
        return $this->error('Gagal menambahkan jadwal', 500);
    }
    
    /**
     * DELETE /api/jadwal/{id} - Delete schedule entry
     */
    public function destroy($id) {
        if ($this->jadwal->delete($id)) {
            return $this->success(null, 'Jadwal berhasil dihapus');
        }
        return $this->error('Gagal menghapus jadwal', 500);
    }
    
    /**
     * GET /api/jadwal/resources - Get supporting data for forms
     */
    public function resources() {
        return $this->success([
            'kelas' => $this->kelas->all(),
            'mapel' => $this->mapel->all(['aktif' => 1]),
            'guru' => $this->guru->all(['aktif' => 1])
        ]);
    }
}
