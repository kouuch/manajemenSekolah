<?php
/**
 * Kelas Controller
 * Handles class CRUD operations via API
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Kelas.php';

class KelasController extends Controller {
    private $kelas;
    
    public function __construct() {
        $this->kelas = new Kelas();
    }
    
    /**
     * GET /api/kelas - List all classes
     */
    public function index() {
        $tingkat = $this->getQuery('tingkat');
        
        if ($tingkat) {
            $data = $this->kelas->getByTingkat($tingkat);
        } else {
            $data = $this->kelas->allWithDetails();
        }
        
        return $this->success($data);
    }
    
    /**
     * GET /api/kelas/{id} - Get single class
     */
    public function show($id) {
        $kelas = $this->kelas->findWithDetails($id);
        
        if (!$kelas) {
            return $this->error('Kelas tidak ditemukan', 404);
        }
        
        return $this->success($kelas);
    }
    
    /**
     * POST /api/kelas - Create new class
     */
    public function store() {
        $data = $this->getInput();
        
        $errors = $this->validate($data, [
            'nama' => 'required',
            'tingkat' => 'required',
            'jurusan' => 'required'
        ]);
        
        if (!empty($errors)) {
            return $this->error(implode(', ', $errors), 422);
        }
        
        $id = $this->kelas->create($data);
        
        if ($id) {
            $kelas = $this->kelas->findWithDetails($id);
            return $this->success($kelas, 'Kelas berhasil ditambahkan');
        }
        
        return $this->error('Gagal menambahkan kelas', 500);
    }
    
    /**
     * PUT /api/kelas/{id} - Update class
     */
    public function update($id) {
        $kelas = $this->kelas->find($id);
        
        if (!$kelas) {
            return $this->error('Kelas tidak ditemukan', 404);
        }
        
        $data = $this->getInput();
        $result = $this->kelas->update($id, $data);
        
        if ($result !== false) {
            $kelas = $this->kelas->findWithDetails($id);
            return $this->success($kelas, 'Data kelas berhasil diperbarui');
        }
        
        return $this->error('Gagal memperbarui data kelas', 500);
    }
    
    /**
     * DELETE /api/kelas/{id} - Delete class
     */
    public function destroy($id) {
        $kelas = $this->kelas->find($id);
        
        if (!$kelas) {
            return $this->error('Kelas tidak ditemukan', 404);
        }
        
        $result = $this->kelas->delete($id);
        
        if ($result) {
            return $this->success(null, 'Kelas berhasil dihapus');
        }
        
        return $this->error('Gagal menghapus kelas', 500);
    }
    
    /**
     * GET /api/kelas/list - Simple list for dropdowns
     */
    public function list() {
        $data = $this->kelas->getList();
        return $this->success($data);
    }
}
