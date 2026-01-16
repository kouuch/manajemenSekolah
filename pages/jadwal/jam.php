<?php
/**
 * Pengaturan Jam Pelajaran with API Backend
 */
$pageTitle = 'Pengaturan Jam';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/JamPelajaran.php';

// Initialize model and fetch data
$jamModel = new JamPelajaran();
$jamPelajaran = $jamModel->allOrdered();
$jamJson = json_encode($jamPelajaran);
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Penjadwalan</span>
        <span class="separator">/</span>
        <span>Pengaturan Jam</span>
    </div>
    <div class="page-title">
        <h1>⏰ Pengaturan Jam Pelajaran</h1>
        <button class="btn btn-primary" onclick="resetJamForm()">
            <i data-lucide="plus" width="18" height="18"></i>
            <span>Tambah Sesi</span>
        </button>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 400px; gap: 20px;">
    <!-- Timeline Visual -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i data-lucide="clock" width="18" height="18" style="margin-right: 8px;"></i>
                Jadwal Sesi Harian
            </h3>
        </div>
        <div class="card-body">
            <div id="timelineContainer" style="position: relative; padding-left: 100px;">
                <!-- Timeline will be rendered by JS -->
            </div>
        </div>
    </div>
    
    <!-- Quick Edit Table -->
    <div class="card">
        <form id="formQuickEdit" onsubmit="return handleQuickEditSubmit(event)">
            <div class="card-header">
                <h3 class="card-title">Edit Cepat</h3>
            </div>
            <div class="card-body" style="padding: 0;">
                <table class="table" id="tableJam">
                    <thead>
                        <tr>
                            <th>Sesi</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="jamTableBody">
                        <!-- Table rows will be rendered by JS -->
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i data-lucide="save" width="18" height="18"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Form Jam -->
<div class="modal-overlay" id="modalJamForm">
    <div class="modal" style="max-width: 400px;">
        <div class="modal-header">
            <h3 class="modal-title" id="modalJamTitle">Tambah Sesi Baru</h3>
            <button class="modal-close" onclick="closeModal('modalJamForm')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form id="jamForm" onsubmit="return handleJamSubmit(event)">
            <input type="hidden" name="id" value="">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Sesi <span class="required">*</span></label>
                    <input type="text" class="form-control" name="sesi" required placeholder="Contoh: Jam 1 atau Istirahat">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Waktu Mulai <span class="required">*</span></label>
                        <input type="time" class="form-control" name="mulai" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Waktu Selesai <span class="required">*</span></label>
                        <input type="time" class="form-control" name="selesai" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Tipe Sesi</label>
                    <select class="form-control form-select" name="tipe">
                        <option value="normal">Normal (Belajar)</option>
                        <option value="istirahat">Istirahat</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Urutan</label>
                    <input type="number" class="form-control" name="urutan" placeholder="Biarkan kosong untuk otomatis">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalJamForm')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo asset('js/modals.js'); ?>"></script>
<script>
let jamData = <?php echo $jamJson; ?>;
const API_BASE = '<?php echo url('api/jam-pelajaran'); ?>';

function renderTimeline() {
    const container = document.getElementById('timelineContainer');
    if (!container) return;
    
    if (jamData.length === 0) {
        container.innerHTML = '<div class="text-muted" style="text-align:center; padding: 40px 0;">Belum ada data jam pelajaran</div>';
        return;
    }

    container.innerHTML = jamData.map((jam, index) => {
        const isIstirahat = jam.tipe === 'istirahat';
        const start = jam.mulai.substring(0, 5);
        const end = jam.selesai.substring(0, 5);
        
        // Calculate duration
        const startDate = new Date(`2000-01-01 ${jam.mulai}`);
        const endDate = new Date(`2000-01-01 ${jam.selesai}`);
        const diff = Math.round((endDate - startDate) / 60000);
        
        return `
            <div style="display: flex; align-items: stretch; margin-bottom: 12px;">
                <div style="position: absolute; left: 0; width: 80px; text-align: right; padding-right: 20px;">
                    <div style="font-weight: 600; font-size: 14px;">${start}</div>
                    <div style="font-size: 11px; color: var(--text-muted);">${end}</div>
                </div>
                
                <div style="position: relative; display: flex; flex-direction: column; align-items: center; margin-right: 16px;">
                    <div style="width: 12px; height: 12px; border-radius: 50%; background: var(--${isIstirahat ? 'warning' : 'primary'}); z-index: 1;"></div>
                    ${index < jamData.length - 1 ? '<div style="flex: 1; width: 2px; background: var(--border); min-height: 40px;"></div>' : ''}
                </div>
                
                <div style="flex: 1; padding: 12px 16px; background: ${isIstirahat ? 'var(--warning-light)' : 'var(--bg-main)'}; border-radius: 8px; border-left: 3px solid var(--${isIstirahat ? 'warning' : 'primary'});">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong>${jam.sesi}</strong>
                            <span class="badge badge-${isIstirahat ? 'warning' : 'primary'}" style="margin-left: 8px;">
                                ${isIstirahat ? '☕ Istirahat' : '📖 Belajar'}
                            </span>
                        </div>
                        <span class="text-muted text-sm">${diff} menit</span>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

function renderTable() {
    const tbody = document.getElementById('jamTableBody');
    if (!tbody) return;
    
    tbody.innerHTML = jamData.map(jam => `
        <tr data-id="${jam.id}">
            <td>
                <input type="text" class="form-control input-sesi" value="${jam.sesi}" style="padding: 4px 8px; font-weight: 600; font-size: 13px;">
            </td>
            <td>
                <input type="time" class="form-control input-mulai" value="${jam.mulai}" style="padding: 4px 8px; width: 90px;">
            </td>
            <td>
                <input type="time" class="form-control input-selesai" value="${jam.selesai}" style="padding: 4px 8px; width: 90px;">
            </td>
            <td>
                <div style="display: flex; gap: 4px;">
                    <button type="button" class="btn btn-sm btn-icon btn-secondary" onclick="deleteJam(${jam.id}, '${jam.sesi}')" style="color: var(--danger);">
                        <i data-lucide="trash-2" width="14" height="14"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
    
    lucide.createIcons();
}

function resetJamForm() {
    const form = document.getElementById('jamForm');
    form.reset();
    form.querySelector('[name="id"]').value = '';
    document.getElementById('modalJamTitle').textContent = 'Tambah Sesi Baru';
    openModal('modalJamForm');
}

function handleJamSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const id = formData.get('id');
    
    const url = id ? `${API_BASE}/${id}` : API_BASE;
    const method = 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-HTTP-Method-Override': id ? 'PUT' : 'POST'
        },
        body: formData
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast(result.message, 'success');
            closeModal('modalJamForm');
            refreshData();
        } else {
            showToast(result.message || 'Gagal menyimpan data', 'error');
        }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
    
    return false;
}

function handleQuickEditSubmit(event) {
    event.preventDefault();
    const rows = document.querySelectorAll('#jamTableBody tr');
    const promises = [];
    
    rows.forEach(row => {
        const id = row.dataset.id;
        const sesi = row.querySelector('.input-sesi').value;
        const mulai = row.querySelector('.input-mulai').value;
        const selesai = row.querySelector('.input-selesai').value;
        
        const formData = new FormData();
        formData.append('sesi', sesi);
        formData.append('mulai', mulai);
        formData.append('selesai', selesai);
        
        promises.push(
            fetch(`${API_BASE}/${id}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-HTTP-Method-Override': 'PUT'
                },
                body: formData
            }).then(res => res.json())
        );
    });
    
    Promise.all(promises)
    .then(results => {
        const allSuccess = results.every(r => r.success);
        if (allSuccess) {
            showToast('Semua perubahan berhasil disimpan', 'success');
            refreshData();
        } else {
            showToast('Beberapa data gagal diperbarui', 'warning');
            refreshData();
        }
    })
    .catch(() => showToast('Terjadi kesalahan saat menyimpan', 'error'));
}

function deleteJam(id, nama) {
    openDeleteModal(nama, function() {
        fetch(`${API_BASE}/${id}`, {
            method: 'DELETE',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                refreshData();
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(() => showToast('Terjadi kesalahan', 'error'));
    });
}

function refreshData() {
    fetch(API_BASE, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            jamData = result.data;
            renderTimeline();
            renderTable();
        }
    });
}

// Initial render
document.addEventListener('DOMContentLoaded', () => {
    renderTimeline();
    renderTable();
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
