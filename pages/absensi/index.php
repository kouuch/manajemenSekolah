<?php
/**
 * Sistem Absensi - Halaman Utama
 */
$pageTitle = 'Absensi Harian';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Absensi.php';
require_once __DIR__ . '/../../models/Kelas.php';
require_once __DIR__ . '/../../models/MataPelajaran.php';
require_once __DIR__ . '/../../models/Siswa.php';

// Initialize models
$absensiModel = new Absensi();
$kelasModel = new Kelas();
$mapelModel = new MataPelajaran();
$siswaModel = new Siswa();

// Fetch dropdown data
$kelasList = $kelasModel->getList();
$mapelList = $mapelModel->getList();

// Default filter values
$selectedKelas = $_GET['kelas_id'] ?? ($kelasList[0]['id'] ?? null);
$selectedTanggal = $_GET['tanggal'] ?? date('Y-m-d');
$selectedMapel = $_GET['mapel_id'] ?? null;

// Fetch students with attendance if class is selected
$siswaAbsensi = [];
if ($selectedKelas) {
    $siswaAbsensi = $absensiModel->getSiswaAbsensi($selectedKelas, $selectedTanggal, $selectedMapel);
}

// Get stats for today
$stats = $absensiModel->getStats($selectedTanggal, $selectedKelas);
$statsMap = ['H' => 0, 'S' => 0, 'I' => 0, 'A' => 0, 'T' => 0];
foreach ($stats as $stat) {
    $statsMap[$stat['status']] = (int) $stat['total'];
}

$statusLabels = [
    'H' => ['label' => 'Hadir', 'color' => 'success'],
    'S' => ['label' => 'Sakit', 'color' => 'warning'],
    'I' => ['label' => 'Izin', 'color' => 'info'],
    'A' => ['label' => 'Alpha', 'color' => 'danger'],
    'T' => ['label' => 'Terlambat', 'color' => 'warning'],
];

// Get selected class nama
$selectedKelasNama = '';
foreach ($kelasList as $k) {
    if ($k['id'] == $selectedKelas) {
        $selectedKelasNama = $k['nama'];
        break;
    }
}
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Operasional</span>
        <span class="separator">/</span>
        <span>Absensi</span>
    </div>
    <div class="page-title">
        <h1>📋 Absensi Harian</h1>
    </div>
</div>

<!-- Filter Card -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 20px;">
        <form id="formFilterAbsensi" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" value="<?php echo e($selectedTanggal); ?>">
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Kelas</label>
                <select class="form-control form-select" name="kelas_id" required>
                    <option value="">Pilih Kelas...</option>
                    <?php foreach ($kelasList as $kelas): ?>
                        <option value="<?php echo $kelas['id']; ?>" <?php echo $kelas['id'] == $selectedKelas ? 'selected' : ''; ?>>
                            <?php echo e($kelas['nama']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Mata Pelajaran</label>
                <select class="form-control form-select" name="mapel_id">
                    <option value="">Semua (Harian)</option>
                    <?php foreach ($mapelList as $mapel): ?>
                        <option value="<?php echo $mapel['id']; ?>" <?php echo $mapel['id'] == $selectedMapel ? 'selected' : ''; ?>>
                            <?php echo e($mapel['nama']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i data-lucide="filter" width="18" height="18"></i>
                Tampilkan
            </button>
        </form>
    </div>
</div>

<!-- Summary Stats -->
<div class="stat-cards" style="grid-template-columns: repeat(5, 1fr);">
    <div class="stat-card">
        <div class="stat-icon success">
            <i data-lucide="check-circle" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value" id="statH"><?php echo $statsMap['H']; ?></div>
            <div class="stat-label">Hadir</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i data-lucide="thermometer" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value" id="statS"><?php echo $statsMap['S']; ?></div>
            <div class="stat-label">Sakit</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info">
            <i data-lucide="file-text" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value" id="statI"><?php echo $statsMap['I']; ?></div>
            <div class="stat-label">Izin</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon danger">
            <i data-lucide="x-circle" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value" id="statA"><?php echo $statsMap['A']; ?></div>
            <div class="stat-label">Alpha</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #FEF3C7; color: #D97706;">
            <i data-lucide="clock" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value" id="statT"><?php echo $statsMap['T']; ?></div>
            <div class="stat-label">Terlambat</div>
        </div>
    </div>
</div>

<!-- Absensi Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i data-lucide="users" width="18" height="18" style="margin-right: 8px;"></i>
            Kelas <?php echo e($selectedKelasNama); ?> - <?php echo formatDate($selectedTanggal); ?>
        </h3>
        <div style="display: flex; gap: 8px;">
            <button class="btn btn-sm btn-secondary" onclick="setAllStatus('H')">
                <i data-lucide="check" width="16" height="16"></i>
                Semua Hadir
            </button>
        </div>
    </div>
    <div class="card-body" style="padding: 0;">
        <form id="formAbsensi" method="POST">
            <input type="hidden" name="tanggal" value="<?php echo e($selectedTanggal); ?>">
            <input type="hidden" name="kelas_id" value="<?php echo e($selectedKelas); ?>">
            <input type="hidden" name="mapel_id" value="<?php echo e($selectedMapel); ?>">
            
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 100px;">NIS</th>
                            <th>Nama Siswa</th>
                            <th style="width: 350px; text-align: center;">Status Kehadiran</th>
                            <th style="width: 200px;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($siswaAbsensi)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px;">
                                <div style="color: var(--text-muted);">
                                    <i data-lucide="users" width="48" height="48" style="margin-bottom: 12px; opacity: 0.5;"></i>
                                    <p>Pilih kelas dan klik "Tampilkan" untuk melihat daftar siswa</p>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($siswaAbsensi as $index => $siswa): 
                            $currentStatus = $siswa['status'] ?? 'H';
                        ?>
                        <tr data-siswa-id="<?php echo $siswa['id']; ?>">
                            <td class="text-muted"><?php echo $index + 1; ?></td>
                            <td><code><?php echo e($siswa['nis']); ?></code></td>
                            <td><strong><?php echo e($siswa['nama']); ?></strong></td>
                            <td>
                                <div style="display: flex; justify-content: center; gap: 8px;">
                                    <?php foreach ($statusLabels as $code => $status): ?>
                                    <label class="attendance-radio" style="cursor: pointer;">
                                        <input 
                                            type="radio" 
                                            name="status[<?php echo $siswa['id']; ?>]" 
                                            value="<?php echo $code; ?>"
                                            <?php echo $currentStatus === $code ? 'checked' : ''; ?>
                                            style="display: none;"
                                        >
                                        <span class="attendance-btn <?php echo $currentStatus === $code ? 'active ' . $status['color'] : ''; ?>" 
                                              data-color="<?php echo $status['color']; ?>">
                                            <?php echo $code; ?>
                                        </span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm" 
                                       name="keterangan[<?php echo $siswa['id']; ?>]" 
                                       value="<?php echo e($siswa['keterangan'] ?? ''); ?>"
                                       placeholder="Keterangan...">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if (!empty($siswaAbsensi)): ?>
            <div style="padding: 20px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border-light);">
                <button type="button" class="btn btn-secondary" onclick="printAbsensi()">
                    <i data-lucide="printer" width="18" height="18"></i>
                    Cetak
                </button>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save" width="18" height="18"></i>
                    Simpan Absensi
                </button>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<style>
.attendance-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 36px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    background: var(--bg-main);
    border: 2px solid var(--border);
    color: var(--text-secondary);
    transition: all 0.15s ease;
}

.attendance-btn:hover {
    border-color: var(--text-muted);
}

.attendance-btn.active.success {
    background: var(--success-light);
    border-color: var(--success);
    color: var(--success);
}

.attendance-btn.active.warning {
    background: var(--warning-light);
    border-color: var(--warning);
    color: #92400E;
}

.attendance-btn.active.info {
    background: var(--info-light);
    border-color: var(--info);
    color: var(--info);
}

.attendance-btn.active.danger {
    background: var(--danger-light);
    border-color: var(--danger);
    color: var(--danger);
}
</style>

<script>
const API_BASE = '<?php echo url('api'); ?>';

// Handle attendance radio buttons
document.querySelectorAll('.attendance-radio input').forEach(radio => {
    radio.addEventListener('change', function() {
        // Remove active from siblings
        const row = this.closest('td');
        row.querySelectorAll('.attendance-btn').forEach(btn => {
            btn.classList.remove('active', 'success', 'warning', 'info', 'danger');
        });
        
        // Add active to selected
        const btn = this.nextElementSibling;
        btn.classList.add('active', btn.dataset.color);
        
        // Update stats
        updateStats();
    });
});

// Update stats count
function updateStats() {
    const counts = {H: 0, S: 0, I: 0, A: 0, T: 0};
    document.querySelectorAll('.attendance-radio input:checked').forEach(radio => {
        counts[radio.value]++;
    });
    
    Object.keys(counts).forEach(key => {
        const el = document.getElementById('stat' + key);
        if (el) el.textContent = counts[key];
    });
}

// Set all status
function setAllStatus(status) {
    document.querySelectorAll('.attendance-radio input[value="' + status + '"]').forEach(radio => {
        radio.checked = true;
        radio.dispatchEvent(new Event('change'));
    });
}

// Print absensi
function printAbsensi() {
    window.print();
}

// Form submit - save absensi
document.getElementById('formAbsensi')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const tanggal = formData.get('tanggal');
    const mapelId = formData.get('mapel_id') || null;
    
    // Build absensi array
    const absensi = [];
    document.querySelectorAll('#formAbsensi tbody tr[data-siswa-id]').forEach(row => {
        const siswaId = row.dataset.siswaId;
        const status = row.querySelector('input[type="radio"]:checked')?.value || 'H';
        const keterangan = row.querySelector('input[name^="keterangan"]')?.value || '';
        
        absensi.push({
            siswa_id: parseInt(siswaId),
            status: status,
            keterangan: keterangan
        });
    });
    
    fetch(`${API_BASE}/absensi`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            tanggal: tanggal,
            mapel_id: mapelId,
            absensi: absensi
        })
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast(result.message || 'Absensi berhasil disimpan!', 'success');
        } else {
            showToast(result.message || 'Gagal menyimpan absensi', 'error');
        }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
