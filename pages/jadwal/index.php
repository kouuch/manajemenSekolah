<?php
/**
 * Jadwal Kelas with Dynamic Integration
 */
$pageTitle = 'Jadwal Kelas';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Kelas.php';
require_once __DIR__ . '/../../models/JamPelajaran.php';

// Initialize models
$kelasModel = new Kelas();
$jamModel = new JamPelajaran();

// Fetch initial data
$kelasList = $kelasModel->all();
$jamList = $jamModel->allOrdered();

// Get selected class
$selectedKelasId = $_GET['kelas_id'] ?? ($kelasList[0]['id'] ?? '');

$hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
?>

<style>
@media print {
    .sidebar, .navbar, .page-header, .card-header, .modal-overlay, .btn, .breadcrumb {
        display: none !important;
    }
    .main-content {
        margin: 0 !important;
        padding: 0 !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .jadwal-print-header {
        display: block !important;
        text-align: center;
        margin-bottom: 30px;
    }
    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }
    th, td {
        border: 1px solid #000 !important;
    }
}
.jadwal-print-header {
    display: none;
}
.slot-card {
    transition: all 0.2s;
    cursor: pointer;
}
.slot-card:hover {
    transform: translateY(-2px);
    filter: brightness(0.95);
}
.slot-empty {
    border: 2px dashed var(--border);
    transition: all 0.2s;
}
.slot-empty:hover {
    border-color: var(--primary);
    background: var(--primary-light);
}
</style>

<div class="jadwal-print-header">
    <h2>JADWAL PELAJARAN</h2>
    <h3><?php echo SCHOOL_NAME; ?></h3>
    <p id="printClassInfo"></p>
</div>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Penjadwalan</span>
        <span class="separator">/</span>
        <span>Jadwal Kelas</span>
    </div>
    <div class="page-title">
        <h1>📅 Jadwal Kelas</h1>
        <div style="display: flex; gap: 8px;">
            <button class="btn btn-secondary" onclick="window.print()">
                <i data-lucide="printer" width="18" height="18"></i>
                Cetak
            </button>
            <button class="btn btn-primary" onclick="openTambahJadwal()">
                <i data-lucide="plus" width="18" height="18"></i>
                <span>Tambah Jadwal</span>
            </button>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px;">
        <div style="display: flex; gap: 16px; align-items: center;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="margin-bottom: 4px;">Pilih Kelas</label>
                <select class="form-control form-select" id="filterKelas" style="width: 200px;" onchange="loadSchedule()">
                    <?php foreach ($kelasList as $kelas): ?>
                        <option value="<?php echo $kelas['id']; ?>" <?php echo $kelas['id'] == $selectedKelasId ? 'selected' : ''; ?>>
                            <?php echo e($kelas['nama']); ?> (<?php echo e($kelas['tingkat']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div style="flex: 1;"></div>
            
            <div id="statusLegend" style="display: flex; gap: 12px; font-size: 12px;">
                <!-- Will be populated by JS -->
            </div>
        </div>
    </div>
</div>

<!-- Schedule Grid -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i data-lucide="calendar" width="18" height="18" style="margin-right: 8px;"></i>
            Jadwal Pelajaran - <span id="currentClassName"></span>
        </h3>
    </div>
    <div class="card-body" style="padding: 0; overflow-x: auto;">
        <table class="table" style="min-width: 1000px;" id="scheduleTable">
            <thead>
                <tr>
                    <th style="width: 120px; text-align: center;">Waktu</th>
                    <?php foreach ($hariList as $hari): ?>
                        <th style="text-align: center;"><?php echo $hari; ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody id="scheduleBody">
                <!-- Will be rendered by JS -->
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Jadwal -->
<div class="modal-overlay" id="modalJadwal">
    <div class="modal" style="max-width: 480px;">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Jadwal Pelajaran</h3>
            <button class="modal-close" onclick="closeModal('modalJadwal')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form id="formJadwal" onsubmit="return handleJadwalSubmit(event)">
            <input type="hidden" name="kelas_id">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Hari <span class="required">*</span></label>
                        <select class="form-control form-select" name="hari" required>
                            <?php foreach ($hariList as $hari): ?>
                                <option value="<?php echo $hari; ?>"><?php echo $hari; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sesi Jam <span class="required">*</span></label>
                        <select class="form-control form-select" name="sesi_id" id="selectSesi" required onchange="updateTimeFromSesi()">
                            <option value="">Pilih Sesi...</option>
                            <?php foreach ($jamList as $jam): ?>
                                <option value="<?php echo $jam['id']; ?>" 
                                        data-mulai="<?php echo $jam['mulai']; ?>" 
                                        data-selesai="<?php echo $jam['selesai']; ?>"
                                        data-tipe="<?php echo $jam['tipe']; ?>">
                                    <?php echo e($jam['sesi']); ?> (<?php echo substr($jam['mulai'], 0, 5); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" class="form-control" name="jam_mulai" required readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" class="form-control" name="jam_selesai" required readonly>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Mata Pelajaran <span class="required">*</span></label>
                    <select class="form-control form-select" name="mapel_id" id="selectMapel" required>
                        <option value="">Pilih Mapel...</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Guru Pengampu <span class="required">*</span></label>
                    <select class="form-control form-select" name="guru_id" id="selectGuru" required>
                        <option value="">Pilih Guru...</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Ruangan</label>
                    <input type="text" class="form-control" name="ruangan" placeholder="Contoh: R. 201">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalJadwal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo asset('js/modals.js'); ?>"></script>
<script>
const API_BASE = '<?php echo url('api/jadwal'); ?>';
const hariList = <?php echo json_encode($hariList); ?>;
const jamList = <?php echo json_encode($jamList); ?>;
let scheduleData = [];
let resources = { kelas: [], mapel: [], guru: [] };

async function loadResources() {
    try {
        const res = await fetch(`${API_BASE}/resources`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const result = await res.json();
        if (result.success) {
            resources = result.data;
            populateSelects();
        }
    } catch (e) {
        console.error('Failed to load resources', e);
    }
}

function populateSelects() {
    const mapelSelect = document.getElementById('selectMapel');
    const guruSelect = document.getElementById('selectGuru');
    
    if (mapelSelect) {
        mapelSelect.innerHTML = '<option value="">Pilih Mapel...</option>' + 
            resources.mapel.map(m => `<option value="${m.id}">${m.nama} (${m.kode})</option>`).join('');
    }
    if (guruSelect) {
        guruSelect.innerHTML = '<option value="">Pilih Guru...</option>' + 
            resources.guru.map(g => `<option value="${g.id}">${g.nama}</option>`).join('');
    }
}

async function loadSchedule() {
    const kelasId = document.getElementById('filterKelas').value;
    const kelasName = document.getElementById('filterKelas').options[document.getElementById('filterKelas').selectedIndex].text;
    
    document.getElementById('currentClassName').textContent = kelasName;
    document.getElementById('printClassInfo').textContent = 'Kelas: ' + kelasName;
    
    try {
        const res = await fetch(`${API_BASE}?kelas_id=${kelasId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const result = await res.json();
        if (result.success) {
            scheduleData = result.data;
            renderGrid();
        }
    } catch (e) {
        showToast('Gagal memuat jadwal', 'error');
    }
}

function renderGrid() {
    const tbody = document.getElementById('scheduleBody');
    if (!tbody || jamList.length === 0) return;

    tbody.innerHTML = jamList.map((jam, jamIndex) => {
        const start = jam.mulai.substring(0, 5);
        const end = jam.selesai.substring(0, 5);
        
        const daySlots = hariList.map(hari => {
            // Find schedule for this day and time overlap
            const slot = scheduleData.find(s => 
                s.hari === hari && 
                ((s.jam_mulai <= jam.mulai && s.jam_selesai > jam.mulai) || 
                 (s.jam_mulai < jam.selesai && s.jam_selesai >= jam.selesai))
            );

            if (jam.tipe === 'istirahat') {
                return `
                    <td style="padding: 4px;">
                        <div style="background: var(--warning-light); color: var(--warning); padding: 8px; border-radius: 4px; text-align: center; font-size: 11px; font-weight: 600; border: 1px dashed var(--warning);">
                            ISTIRAHAT
                        </div>
                    </td>
                `;
            }

            if (slot) {
                return `
                    <td style="padding: 4px;">
                        <div class="slot-card" style="padding: 10px; border-radius: 8px; background: #EEF2FF; border-left: 3px solid #6366F1; position: relative;">
                            <div style="font-weight: 600; font-size: 13px;">${slot.mapel_nama}</div>
                            <div style="font-size: 11px; color: var(--text-muted); margin-top: 4px;">
                                <i data-lucide="user" width="10" height="10"></i> ${slot.guru_nama}
                            </div>
                            <div style="font-size: 10px; color: var(--text-muted);">${slot.ruangan || '-'}</div>
                            <button onclick="deleteJadwal(${slot.id})" style="position: absolute; top: 4px; right: 4px; border: none; background: none; color: var(--danger); cursor: pointer; opacity: 0.5;">
                                <i data-lucide="x" width="12" height="12"></i>
                            </button>
                        </div>
                    </td>
                `;
            }

            return `
                <td style="padding: 4px;">
                    <div class="slot-empty" onclick="openTambahJadwal('${hari}', '${jam.id}')" style="height: 60px; border-radius: 8px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <i data-lucide="plus" width="16" height="16" style="color: var(--border);"></i>
                    </div>
                </td>
            `;
        }).join('');

        return `
            <tr>
                <td style="text-align: center; font-size: 12px; color: var(--text-muted); background: var(--bg-main);">
                    <strong>${start}</strong><br><span style="font-size: 10px;">${end}</span>
                </td>
                ${daySlots}
            </tr>
        `;
    }).join('');

    lucide.createIcons();
}

function updateTimeFromSesi() {
    const select = document.getElementById('selectSesi');
    const option = select.options[select.selectedIndex];
    const form = document.getElementById('formJadwal');
    
    if (option && option.value) {
        form.querySelector('[name="jam_mulai"]').value = option.dataset.mulai;
        form.querySelector('[name="jam_selesai"]').value = option.dataset.selesai;
    } else {
        form.querySelector('[name="jam_mulai"]').value = '';
        form.querySelector('[name="jam_selesai"]').value = '';
    }
}

function openTambahJadwal(hari = '', sesiId = '') {
    const form = document.getElementById('formJadwal');
    form.reset();
    form.querySelector('[name="kelas_id"]').value = document.getElementById('filterKelas').value;
    
    if (hari) form.querySelector('[name="hari"]').value = hari;
    if (sesiId) {
        form.querySelector('[name="sesi_id"]').value = sesiId;
        updateTimeFromSesi();
    }
    
    openModal('modalJadwal');
}

function handleJadwalSubmit(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    
    fetch(API_BASE, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast(result.message, 'success');
            closeModal('modalJadwal');
            loadSchedule();
        } else {
            showToast(result.message || 'Gagal menyimpan jadwal', 'error');
        }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
}

function deleteJadwal(id) {
    if (!confirm('Hapus jadwal ini?')) return;
    
    fetch(`${API_BASE}/${id}`, {
        method: 'DELETE',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast(result.message, 'success');
            loadSchedule();
        } else {
            showToast(result.message, 'error');
        }
    })
}

document.addEventListener('DOMContentLoaded', () => {
    loadResources();
    loadSchedule();
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
