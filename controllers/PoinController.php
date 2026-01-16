<?php
/**
 * Poin Controller
 * Handles student points (achievements & violations) via API
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Poin.php';

class PoinController extends Controller {
    private $poin;
    
    public function __construct() {
        $this->poin = new Poin();
    }
    
    /**
     * GET /api/poin - List points
     */
    public function index() {
        $tipe = $this->getQuery('tipe'); // Prestasi or Pelanggaran
        $limit = $this->getQuery('limit');
        
        $data = $this->poin->allWithSiswa($tipe, $limit);
        
        return $this->success($data);
    }
    
    /**
     * GET /api/poin/{id} - Get single point record
     */
    public function show($id) {
        $poin = $this->poin->find($id);
        
        if (!$poin) {
            return $this->error('Data tidak ditemukan', 404);
        }
        
        return $this->success($poin);
    }
    
    /**
     * POST /api/poin - Create new point record
     */
    public function store() {
        $data = $this->getInput();
        
        $errors = $this->validate($data, [
            'siswa_id' => 'required|numeric',
            'tipe' => 'required',
            'jenis' => 'required',
            'poin' => 'required|numeric'
        ]);
        
        if (!empty($errors)) {
            return $this->error(implode(', ', $errors), 422);
        }
        
        // Set default date if not provided
        if (empty($data['tanggal'])) {
            $data['tanggal'] = date('Y-m-d');
        }
        
        $id = $this->poin->create($data);
        
        if ($id) {
            $poin = $this->poin->find($id);
            return $this->success($poin, 'Data berhasil ditambahkan');
        }
        
        return $this->error('Gagal menambahkan data', 500);
    }
    
    /**
     * DELETE /api/poin/{id} - Delete point record
     */
    public function destroy($id) {
        $poin = $this->poin->find($id);
        
        if (!$poin) {
            return $this->error('Data tidak ditemukan', 404);
        }
        
        $result = $this->poin->delete($id);
        
        if ($result) {
            return $this->success(null, 'Data berhasil dihapus');
        }
        
        return $this->error('Gagal menghapus data', 500);
    }
    
    /**
     * GET /api/poin/prestasi - List achievements only
     */
    public function prestasi() {
        $limit = $this->getQuery('limit');
        $data = $this->poin->getPrestasi($limit);
        return $this->success($data);
    }
    
    /**
     * GET /api/poin/pelanggaran - List violations only
     */
    public function pelanggaran() {
        $limit = $this->getQuery('limit');
        $data = $this->poin->getPelanggaran($limit);
        return $this->success($data);
    }
    
    /**
     * GET /api/poin/stats - Get summary statistics
     */
    public function stats() {
        $year = $this->getQuery('year', date('Y'));
        $month = $this->getQuery('month', date('m'));
        
        $summary = $this->poin->getSummary($year, $month);
        
        return $this->success($summary);
    }
    
    /**
     * GET /api/poin/top - Get top students
     */
    public function top() {
        $limit = $this->getQuery('limit', 5);
        $data = $this->poin->getTopSiswa($limit);
        return $this->success($data);
    }
}
