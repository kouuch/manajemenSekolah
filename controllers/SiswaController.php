<?php
/**
 * Siswa Controller
 * Handles student CRUD operations via API
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Siswa.php';
require_once __DIR__ . '/../models/Kelas.php';

class SiswaController extends Controller {
    private $siswa;
    private $kelas;
    
    public function __construct() {
        $this->siswa = new Siswa();
        $this->kelas = new Kelas();
    }
    
    /**
     * GET /api/siswa - List all students
     */
    public function index() {
        $search = $this->getQuery('search');
        $kelasId = $this->getQuery('kelas_id');
        $status = $this->getQuery('status');
        $page = (int) $this->getQuery('page', 1);
        $perPage = (int) $this->getQuery('per_page', 50);
        
        if ($search) {
            $data = $this->siswa->search($search, $kelasId, $status);
            return $this->success($data);
        }
        
        $conditions = [];
        if ($kelasId) $conditions['kelas_id'] = $kelasId;
        if ($status) $conditions['status'] = $status;
        
        // Get with kelas info
        $data = $this->siswa->allWithKelas($conditions);
        
        return $this->success($data);
    }
    
    /**
     * GET /api/siswa/{id} - Get single student
     */
    public function show($id) {
        $siswa = $this->siswa->findWithKelas($id);
        
        if (!$siswa) {
            return $this->error('Siswa tidak ditemukan', 404);
        }
        
        return $this->success($siswa);
    }
    
    /**
     * POST /api/siswa - Create new student
     */
    public function store() {
        $data = $_POST;
        
        // Validate required fields
        $errors = $this->validate($data, [
            'nis' => 'required',
            'nama' => 'required'
        ]);
        
        if (!empty($errors)) {
            return $this->error(implode(', ', $errors), 422);
        }
        
        // Check duplicate NIS
        $existing = $this->siswa->rawOne(
            "SELECT id FROM siswa WHERE nis = :nis",
            ['nis' => $data['nis']]
        );
        
        if ($existing) {
            return $this->error('NIS sudah terdaftar', 422);
        }
        
        // Handle file upload
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/siswa/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileExt = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($fileExt, $allowedTypes)) {
                $fileName = 'siswa_' . time() . '_' . uniqid() . '.' . $fileExt;
                $filePath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $filePath)) {
                    $data['foto'] = 'uploads/siswa/' . $fileName;
                }
            }
        }
        
        $id = $this->siswa->create($data);
        
        if ($id) {
            $siswa = $this->siswa->findWithKelas($id);
            return $this->success($siswa, 'Siswa berhasil ditambahkan');
        }
        
        return $this->error('Gagal menambahkan siswa', 500);
    }
    
    /**
     * PUT /api/siswa/{id} - Update student
     */
    public function update($id) {
        $siswa = $this->siswa->find($id);
        
        if (!$siswa) {
            return $this->error('Siswa tidak ditemukan', 404);
        }
        
        $data = $_POST;
        
        // Check duplicate NIS (if changed)
        if (!empty($data['nis']) && $data['nis'] !== $siswa['nis']) {
            $existing = $this->siswa->rawOne(
                "SELECT id FROM siswa WHERE nis = :nis AND id != :id",
                ['nis' => $data['nis'], 'id' => $id]
            );
            
            if ($existing) {
                return $this->error('NIS sudah terdaftar', 422);
            }
        }
        
        // Handle file upload
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/siswa/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileExt = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($fileExt, $allowedTypes)) {
                $fileName = 'siswa_' . time() . '_' . uniqid() . '.' . $fileExt;
                $filePath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $filePath)) {
                    // Delete old photo if exists
                    if (!empty($siswa['foto']) && file_exists(__DIR__ . '/../' . $siswa['foto'])) {
                        unlink(__DIR__ . '/../' . $siswa['foto']);
                    }
                    $data['foto'] = 'uploads/siswa/' . $fileName;
                }
            }
        }
        
        $result = $this->siswa->update($id, $data);
        
        if ($result !== false) {
            $siswa = $this->siswa->findWithKelas($id);
            return $this->success($siswa, 'Data siswa berhasil diperbarui');
        }
        
        return $this->error('Gagal memperbarui data siswa', 500);
    }
    
    /**
     * DELETE /api/siswa/{id} - Delete student
     */
    public function destroy($id) {
        $siswa = $this->siswa->find($id);
        
        if (!$siswa) {
            return $this->error('Siswa tidak ditemukan', 404);
        }
        
        $result = $this->siswa->delete($id);
        
        if ($result) {
            return $this->success(null, 'Siswa berhasil dihapus');
        }
        
        return $this->error('Gagal menghapus siswa', 500);
    }
    
    /**
     * GET /api/siswa/stats - Get statistics
     */
    public function stats() {
        $total = $this->siswa->count();
        $aktif = $this->siswa->count(['status' => 'Aktif']);
        $byStatus = $this->siswa->countByStatus();
        $byKelas = $this->siswa->countPerKelas();
        
        return $this->success([
            'total' => $total,
            'aktif' => $aktif,
            'by_status' => $byStatus,
            'by_kelas' => $byKelas
        ]);
    }
}
