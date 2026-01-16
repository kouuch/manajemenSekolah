<?php
/**
 * Poin Prestasi & Pelanggaran
 */
$pageTitle = 'Poin & Pelanggaran';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Poin.php';
require_once __DIR__ . '/../../models/Siswa.php';

// Initialize models
$poinModel = new Poin();
$siswaModel = new Siswa();

// Fetch data from database
$prestasiList = $poinModel->getPrestasi(10);
$pelanggaranList = $poinModel->getPelanggaran(10);
$summary = $poinModel->getSummary(date('Y'), date('m'));
$siswaList = $siswaModel->allWithKelas(['siswa.status' => 'Aktif']);

$prestasiJson = json_encode($prestasiList);
$pelanggaranJson = json_encode($pelanggaranList);

$tingkatBadge = [
    'Sekolah' => 'secondary',
    'Kabupaten' => 'info',
    'Provinsi' => 'primary',
    'Nasional' => 'success',
    'Internasional' => 'warning'
];

$kategoriBadge = [
    'Ringan' => 'warning',
    'Sedang' => 'danger',
    'Berat' => 'danger'
];
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Operasional</span>
        <span class="separator">/</span>
        <span>Poin & Pelanggaran</span>
    </div>
    <div class="page-title">
        <h1>🏆 Poin Prestasi & Pelanggaran</h1>
        <div style="display: flex; gap: 8px;">
            <button class="btn btn-success" onclick="openModal('modalTambahPrestasi')">
                <i data-lucide="trophy" width="18" height="18"></i>
                <span>Tambah Prestasi</span>
            </button>
            <button class="btn btn-danger" onclick="openModal('modalTambahPelanggaran')">
                <i data-lucide="alert-triangle" width="18" height="18"></i>
                <span>Catat Pelanggaran</span>
            </button>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="stat-cards" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon success">
            <i data-lucide="trophy" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $summary['total_prestasi'] ?? 0; ?></div>
            <div class="stat-label">Total Prestasi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon danger">
            <i data-lucide="alert-triangle" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $summary['total_pelanggaran'] ?? 0; ?></div>
            <div class="stat-label">Total Pelanggaran</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon primary">
            <i data-lucide="trending-up" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value">+<?php echo abs($summary['poin_prestasi'] ?? 0); ?></div>
            <div class="stat-label">Poin Prestasi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i data-lucide="trending-down" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $summary['poin_pelanggaran'] ?? 0; ?></div>
            <div class="stat-label">Poin Pelanggaran</div>
        </div>
    </div>
</div>

<!-- Tabs -->
<div style="display: flex; gap: 0; margin-bottom: 20px; border-bottom: 2px solid var(--border);">
    <button class="tab-btn active" data-tab="prestasi" style="padding: 12px 24px; font-weight: 500; border-bottom: 2px solid var(--primary); margin-bottom: -2px; background: none; color: var(--primary);">
        🏆 Prestasi
    </button>
    <button class="tab-btn" data-tab="pelanggaran" style="padding: 12px 24px; font-weight: 500; border-bottom: 2px solid transparent; margin-bottom: -2px; background: none; color: var(--text-secondary);">
        ⚠️ Pelanggaran
    </button>
</div>

<!-- Prestasi Table -->
<div class="card tab-content" id="tab-prestasi">
    <div class="card-header">
        <h3 class="card-title">Daftar Prestasi Bulan Ini</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Prestasi</th>
                    <th>Tingkat</th>
                    <th style="text-align: right;">Poin</th>
                    <th style="width: 80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($prestasiList)): ?>
                <tr><td colspan="6" class="text-center text-muted" style="padding: 40px;">Belum ada data prestasi</td></tr>
                <?php else: ?>
                <?php foreach ($prestasiList as $item): ?>
                <tr data-id="<?php echo $item['id']; ?>">
                    <td class="text-muted text-sm"><?php echo formatDate($item['tanggal'], 'd M Y'); ?></td>
                    <td>
                        <strong><?php echo e($item['siswa_nama'] ?? '-'); ?></strong>
                        <br><span class="text-sm text-muted"><?php echo e($item['kelas_nama'] ?? '-'); ?></span>
                    </td>
                    <td><?php echo e($item['jenis']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $tingkatBadge[$item['kategori'] ?? 'Sekolah'] ?? 'secondary'; ?>">
                            <?php echo e($item['kategori'] ?? 'Sekolah'); ?>
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <span style="color: var(--success); font-weight: 600;">+<?php echo abs($item['poin']); ?></span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-icon btn-secondary" title="Delete" style="color: var(--danger);" onclick="deletePoin(<?php echo $item['id']; ?>, '<?php echo e($item['jenis']); ?>')">
                            <i data-lucide="trash-2" width="14" height="14"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pelanggaran Table -->
<div class="card tab-content" id="tab-pelanggaran" style="display: none;">
    <div class="card-header">
        <h3 class="card-title">Daftar Pelanggaran Bulan Ini</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Pelanggaran</th>
                    <th>Kategori</th>
                    <th style="text-align: right;">Poin</th>
                    <th style="width: 80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pelanggaranList)): ?>
                <tr><td colspan="6" class="text-center text-muted" style="padding: 40px;">Belum ada data pelanggaran</td></tr>
                <?php else: ?>
                <?php foreach ($pelanggaranList as $item): ?>
                <tr data-id="<?php echo $item['id']; ?>">
                    <td class="text-muted text-sm"><?php echo formatDate($item['tanggal'], 'd M Y'); ?></td>
                    <td>
                        <strong><?php echo e($item['siswa_nama'] ?? '-'); ?></strong>
                        <br><span class="text-sm text-muted"><?php echo e($item['kelas_nama'] ?? '-'); ?></span>
                    </td>
                    <td><?php echo e($item['jenis']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $kategoriBadge[$item['kategori'] ?? 'Ringan'] ?? 'secondary'; ?>">
                            <?php echo e($item['kategori'] ?? 'Ringan'); ?>
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <span style="color: var(--danger); font-weight: 600;"><?php echo $item['poin']; ?></span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-icon btn-secondary" title="Delete" style="color: var(--danger);" onclick="deletePoin(<?php echo $item['id']; ?>, '<?php echo e($item['jenis']); ?>')">
                            <i data-lucide="trash-2" width="14" height="14"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Prestasi -->
<div class="modal-overlay" id="modalTambahPrestasi">
    <div class="modal" style="max-width: 500px;">
        <div class="modal-header">
            <h3 class="modal-title">🏆 Tambah Prestasi</h3>
            <button class="modal-close" onclick="closeModal('modalTambahPrestasi')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form id="formPrestasi" onsubmit="return handlePrestasiSubmit(event)">
            <input type="hidden" name="tipe" value="Prestasi">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Pilih Siswa <span class="required">*</span></label>
                    <select class="form-control form-select" name="siswa_id" required>
                        <option value="">Pilih Siswa...</option>
                        <?php foreach ($siswaList as $siswa): ?>
                            <option value="<?php echo $siswa['id']; ?>"><?php echo e($siswa['nama']); ?> - <?php echo e($siswa['kelas_nama'] ?? '-'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Prestasi <span class="required">*</span></label>
                    <input type="text" class="form-control" name="jenis" required placeholder="Contoh: Juara 1 Olimpiade Matematika">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Tingkat <span class="required">*</span></label>
                        <select class="form-control form-select" name="kategori" required>
                            <option value="Sekolah">Sekolah</option>
                            <option value="Kabupaten">Kabupaten</option>
                            <option value="Provinsi">Provinsi</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Internasional">Internasional</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Poin <span class="required">*</span></label>
                        <input type="number" class="form-control" name="poin" required value="10" min="1">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" value="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahPrestasi')">Batal</button>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Pelanggaran -->
<div class="modal-overlay" id="modalTambahPelanggaran">
    <div class="modal" style="max-width: 500px;">
        <div class="modal-header">
            <h3 class="modal-title">⚠️ Catat Pelanggaran</h3>
            <button class="modal-close" onclick="closeModal('modalTambahPelanggaran')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form id="formPelanggaran" onsubmit="return handlePelanggaranSubmit(event)">
            <input type="hidden" name="tipe" value="Pelanggaran">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Pilih Siswa <span class="required">*</span></label>
                    <select class="form-control form-select" name="siswa_id" required>
                        <option value="">Pilih Siswa...</option>
                        <?php foreach ($siswaList as $siswa): ?>
                            <option value="<?php echo $siswa['id']; ?>"><?php echo e($siswa['nama']); ?> - <?php echo e($siswa['kelas_nama'] ?? '-'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Pelanggaran <span class="required">*</span></label>
                    <select class="form-control form-select" name="jenis" required>
                        <option value="">Pilih...</option>
                        <option value="Terlambat masuk sekolah">Terlambat masuk sekolah</option>
                        <option value="Alpha tanpa keterangan">Alpha tanpa keterangan</option>
                        <option value="Tidak memakai seragam lengkap">Tidak memakai seragam lengkap</option>
                        <option value="Menyontek saat ujian">Menyontek saat ujian</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Kategori <span class="required">*</span></label>
                        <select class="form-control form-select" name="kategori" required onchange="updatePoinPelanggaran(this)">
                            <option value="Ringan" data-poin="-5">Ringan (-5 poin)</option>
                            <option value="Sedang" data-poin="-10">Sedang (-10 poin)</option>
                            <option value="Berat" data-poin="-25">Berat (-25 poin)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Poin</label>
                        <input type="number" class="form-control" name="poin" value="-5" max="0" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan</label>
                    <textarea class="form-control" name="deskripsi" rows="2" placeholder="Keterangan tambahan..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahPelanggaran')">Batal</button>
                <button type="submit" class="btn btn-danger">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo asset('js/modals.js'); ?>"></script>

<script>
const API_BASE = '<?php echo url('api'); ?>';

// Tab switching
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('active');
            b.style.borderBottomColor = 'transparent';
            b.style.color = 'var(--text-secondary)';
        });
        this.classList.add('active');
        this.style.borderBottomColor = 'var(--primary)';
        this.style.color = 'var(--primary)';
        
        const tab = this.dataset.tab;
        document.querySelectorAll('.tab-content').forEach(content => {
            content.style.display = content.id === 'tab-' + tab ? 'block' : 'none';
        });
    });
});

// Update poin based on kategori
function updatePoinPelanggaran(select) {
    const poin = select.options[select.selectedIndex].dataset.poin;
    select.closest('form').querySelector('[name="poin"]').value = poin;
}

// Handle Prestasi Submit
function handlePrestasiSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    fetch(`${API_BASE}/poin`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast(result.message || 'Prestasi berhasil ditambahkan!', 'success');
            closeModal('modalTambahPrestasi');
            setTimeout(() => location.reload(), 500);
        } else {
            showToast(result.message || 'Gagal menyimpan data', 'error');
        }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
    
    return false;
}

// Handle Pelanggaran Submit
function handlePelanggaranSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    fetch(`${API_BASE}/poin`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast(result.message || 'Pelanggaran berhasil dicatat!', 'success');
            closeModal('modalTambahPelanggaran');
            setTimeout(() => location.reload(), 500);
        } else {
            showToast(result.message || 'Gagal menyimpan data', 'error');
        }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
    
    return false;
}

// Delete Poin
function deletePoin(id, jenis) {
    openDeleteModal(jenis, function() {
        fetch(`${API_BASE}/poin/${id}`, {
            method: 'DELETE',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const row = document.querySelector(`tr[data-id="${id}"]`);
                if (row) {
                    row.style.animation = 'fadeOut 0.3s ease';
                    setTimeout(() => row.remove(), 300);
                }
                showToast(data.message || 'Data berhasil dihapus', 'success');
            } else {
                showToast(data.message || 'Gagal menghapus data', 'error');
            }
        })
        .catch(() => showToast('Terjadi kesalahan', 'error'));
    });
}

// Fade out animation
if (!document.getElementById('fadeOutStyle')) {
    const style = document.createElement('style');
    style.id = 'fadeOutStyle';
    style.textContent = '@keyframes fadeOut { from { opacity: 1; } to { opacity: 0; transform: translateX(-20px); } }';
    document.head.appendChild(style);
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
