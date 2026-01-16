<?php
/**
 * Mapel Controller
 * Handles subject CRUD operations via API
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/MataPelajaran.php';

class MapelController extends Controller {
    private $mapel;
    
    public function __construct() {
        $this->mapel = new MataPelajaran();
    }
    
    /**
     * GET /api/mapel - List all subjects
     */
    public function index() {
        $kategori = $this->getQuery('kategori');
        
        if ($kategori) {
            $data = $this->mapel->getByKategori($kategori);
        } else {
            $data = $this->mapel->allWithGuruCount();
        }
        
        return $this->success($data);
    }
    
    /**
     * GET /api/mapel/{id} - Get single subject
     */
    public function show($id) {
        $mapel = $this->mapel->find($id);
        
        if (!$mapel) {
            return $this->error('Mata pelajaran tidak ditemukan', 404);
        }
        
        return $this->success($mapel);
    }
    
    /**
     * POST /api/mapel - Create new subject
     */
    public function store() {
        $data = $this->getInput();
        
        $errors = $this->validate($data, [
            'kode' => 'required',
            'nama' => 'required'
        ]);
        
        if (!empty($errors)) {
            return $this->error(implode(', ', $errors), 422);
        }
        
        // Check duplicate kode
        $existing = $this->mapel->rawOne(
            "SELECT id FROM mata_pelajaran WHERE kode = :kode",
            ['kode' => strtoupper($data['kode'])]
        );
        
        if ($existing) {
            return $this->error('Kode mata pelajaran sudah terdaftar', 422);
        }
        
        $data['kode'] = strtoupper($data['kode']);
        $id = $this->mapel->create($data);
        
        if ($id) {
            $mapel = $this->mapel->find($id);
            return $this->success($mapel, 'Mata pelajaran berhasil ditambahkan');
        }
        
        return $this->error('Gagal menambahkan mata pelajaran', 500);
    }
    
    /**
     * PUT /api/mapel/{id} - Update subject
     */
    public function update($id) {
        $mapel = $this->mapel->find($id);
        
        if (!$mapel) {
            return $this->error('Mata pelajaran tidak ditemukan', 404);
        }
        
        $data = $this->getInput();
        
        if (!empty($data['kode'])) {
            $data['kode'] = strtoupper($data['kode']);
        }
        
        $result = $this->mapel->update($id, $data);
        
        if ($result !== false) {
            $mapel = $this->mapel->find($id);
            return $this->success($mapel, 'Data mata pelajaran berhasil diperbarui');
        }
        
        return $this->error('Gagal memperbarui data mata pelajaran', 500);
    }
    
    /**
     * DELETE /api/mapel/{id} - Delete subject
     */
    public function destroy($id) {
        $mapel = $this->mapel->find($id);
        
        if (!$mapel) {
            return $this->error('Mata pelajaran tidak ditemukan', 404);
        }
        
        $result = $this->mapel->delete($id);
        
        if ($result) {
            return $this->success(null, 'Mata pelajaran berhasil dihapus');
        }
        
        return $this->error('Gagal menghapus mata pelajaran', 500);
    }
    
    /**
     * GET /api/mapel/list - Simple list for dropdowns
     */
    public function list() {
        $data = $this->mapel->getList();
        return $this->success($data);
    }
    
    /**
     * GET /api/mapel/stats - Get statistics
     */
    public function stats() {
        $total = $this->mapel->count();
        $aktif = $this->mapel->count(['aktif' => 1]);
        $byKategori = $this->mapel->countByKategori();
        
        return $this->success([
            'total' => $total,
            'aktif' => $aktif,
            'by_kategori' => $byKategori
        ]);
    }
}
