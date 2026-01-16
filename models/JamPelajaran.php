<?php
/**
 * JamPelajaran Model
 * Handles lesson hours data operations
 */

require_once __DIR__ . '/Model.php';

class JamPelajaran extends Model {
    protected $table = 'jam_pelajaran';
    protected $fillable = [
        'sesi', 'mulai', 'selesai', 'tipe', 'urutan'
    ];
    
    /**
     * Get all ordered by urutan
     */
    public function allOrdered() {
        return $this->all([], 'urutan ASC, mulai ASC');
    }
}
