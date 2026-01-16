<?php
/**
 * JamPelajaran Controller
 * Handles lesson hours CRUD operations via API
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/JamPelajaran.php';

class JamPelajaranController extends Controller {
    private $jam;
    
    public function __construct() {
        $this->jam = new JamPelajaran();
    }
    
    /**
     * GET /api/jam-pelajaran - List all sessions
     */
    public function index() {
        $data = $this->jam->allOrdered();
        return $this->success($data);
    }
    
    /**
     * POST /api/jam-pelajaran - Create new session
     */
    public function store() {
        $data = $this->getInput();
        
        $errors = $this->validate($data, [
            'sesi' => 'required',
            'mulai' => 'required',
            'selesai' => 'required'
        ]);
        
        if (!empty($errors)) {
            return $this->error(implode(', ', $errors), 422);
        }
        
        // Auto-set urutan if not provided
        if (empty($data['urutan'])) {
            $max = $this->jam->rawOne("SELECT MAX(urutan) as max_u FROM jam_pelajaran")['max_u'] ?? 0;
            $data['urutan'] = $max + 1;
        }
        
        $id = $this->jam->create($data);
        
        if ($id) {
            $item = $this->jam->find($id);
            return $this->success($item, 'Sesi jam pelajaran berhasil ditambahkan');
        }
        
        return $this->error('Gagal menambahkan sesi', 500);
    }
    
    /**
     * PUT /api/jam-pelajaran/{id} - Update session
     */
    public function update($id) {
        $item = $this->jam->find($id);
        if (!$item) return $this->error('Sesi tidak ditemukan', 404);
        
        $data = $this->getInput();
        $result = $this->jam->update($id, $data);
        
        if ($result !== false) {
            return $this->success($this->jam->find($id), 'Sesi berhasil diperbarui');
        }
        
        return $this->error('Gagal memperbarui sesi', 500);
    }
    
    /**
     * DELETE /api/jam-pelajaran/{id} - Delete session
     */
    public function destroy($id) {
        $item = $this->jam->find($id);
        if (!$item) return $this->error('Sesi tidak ditemukan', 404);
        
        if ($this->jam->delete($id)) {
            return $this->success(null, 'Sesi berhasil dihapus');
        }
        
        return $this->error('Gagal menghapus sesi', 500);
    }
}
