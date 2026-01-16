<?php
/**
 * Guru Controller
 * Handles teacher CRUD operations via API
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Guru.php';

class GuruController extends Controller {
    private $guru;
    
    public function __construct() {
        $this->guru = new Guru();
    }
    
    /**
     * GET /api/guru - List all teachers
     */
    public function index() {
        $search = $this->getQuery('search');
        $status = $this->getQuery('status');
        $aktif = $this->getQuery('aktif');
        
        if ($search) {
            $data = $this->guru->search($search);
            return $this->success($data);
        }
        
        // Get with mapel list
        $data = $this->guru->allWithMapel();
        
        // Filter by status if specified
        if ($status) {
            $data = array_filter($data, fn($g) => $g['status_kepegawaian'] === $status);
        }
        
        if ($aktif !== null) {
            $data = array_filter($data, fn($g) => $g['aktif'] == $aktif);
        }
        
        return $this->success(array_values($data));
    }
    
    /**
     * GET /api/guru/{id} - Get single teacher
     */
    public function show($id) {
        $guru = $this->guru->findWithMapel($id);
        
        if (!$guru) {
            return $this->error('Guru tidak ditemukan', 404);
        }
        
        return $this->success($guru);
    }
    
    /**
     * POST /api/guru - Create new teacher
     */
    public function store() {
        // Get data from POST (FormData)
        $data = $_POST;
        
        $errors = $this->validate($data, [
            'nip' => 'required',
            'nama' => 'required'
        ]);
        
        if (!empty($errors)) {
            return $this->error(implode(', ', $errors), 422);
        }
        
        // Check duplicate NIP
        $existing = $this->guru->rawOne(
            "SELECT id FROM guru WHERE nip = :nip",
            ['nip' => $data['nip']]
        );
        
        if ($existing) {
            return $this->error('NIP sudah terdaftar', 422);
        }
        
        // Handle file upload
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/guru/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileExt = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($fileExt, $allowedTypes)) {
                $fileName = 'guru_' . time() . '_' . uniqid() . '.' . $fileExt;
                $filePath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $filePath)) {
                    $data['foto'] = 'uploads/guru/' . $fileName;
                }
            }
        }
        
        $id = $this->guru->create($data);
        
        if ($id) {
            $guru = $this->guru->find($id);
            return $this->success($guru, 'Guru berhasil ditambahkan');
        }
        
        return $this->error('Gagal menambahkan guru', 500);
    }
    
    /**
     * PUT /api/guru/{id} - Update teacher
     */
    public function update($id) {
        $guru = $this->guru->find($id);
        
        if (!$guru) {
            return $this->error('Guru tidak ditemukan', 404);
        }
        
        // Get data from POST (FormData)
        $data = $_POST;
        
        // Check duplicate NIP (if changed)
        if (!empty($data['nip']) && $data['nip'] !== $guru['nip']) {
            $existing = $this->guru->rawOne(
                "SELECT id FROM guru WHERE nip = :nip AND id != :id",
                ['nip' => $data['nip'], 'id' => $id]
            );
            
            if ($existing) {
                return $this->error('NIP sudah terdaftar', 422);
            }
        }
        
        // Handle file upload
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/guru/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileExt = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($fileExt, $allowedTypes)) {
                $fileName = 'guru_' . time() . '_' . uniqid() . '.' . $fileExt;
                $filePath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $filePath)) {
                    // Delete old photo if exists
                    if (!empty($guru['foto']) && file_exists(__DIR__ . '/../' . $guru['foto'])) {
                        unlink(__DIR__ . '/../' . $guru['foto']);
                    }
                    $data['foto'] = 'uploads/guru/' . $fileName;
                }
            }
        }
        
        $result = $this->guru->update($id, $data);
        
        if ($result !== false) {
            $guru = $this->guru->find($id);
            return $this->success($guru, 'Data guru berhasil diperbarui');
        }
        
        return $this->error('Gagal memperbarui data guru', 500);
    }
    
    /**
     * DELETE /api/guru/{id} - Delete teacher
     */
    public function destroy($id) {
        $guru = $this->guru->find($id);
        
        if (!$guru) {
            return $this->error('Guru tidak ditemukan', 404);
        }
        
        $result = $this->guru->delete($id);
        
        if ($result) {
            return $this->success(null, 'Guru berhasil dihapus');
        }
        
        return $this->error('Gagal menghapus guru', 500);
    }
    
    /**
     * GET /api/guru/stats - Get statistics
     */
    public function stats() {
        $total = $this->guru->count();
        $aktif = $this->guru->count(['aktif' => 1]);
        $inactive = $this->guru->countInactive();
        $byStatus = $this->guru->countByStatus();
        
        return $this->success([
            'total' => $total,
            'aktif' => $aktif,
            'inactive' => $inactive,
            'by_status' => $byStatus
        ]);
    }
    
    /**
     * GET /api/guru/list - Simple list for dropdowns
     */
    public function list() {
        $data = $this->guru->getAktif();
        return $this->success(array_map(fn($g) => [
            'id' => $g['id'],
            'nama' => $g['nama']
        ], $data));
    }
}
