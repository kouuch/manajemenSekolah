<?php
/**
 * Manajemen Guru - List Page with Full CRUD
 */
$pageTitle = 'Manajemen Guru';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Guru.php';
require_once __DIR__ . '/../../models/MataPelajaran.php';

// Initialize models
$guruModel = new Guru();
$mapelModel = new MataPelajaran();

// Fetch data from database
$guruList = $guruModel->allWithMapel();
$mapelList = $mapelModel->getList();

// Count stats
$totalGuru = count($guruList);
$pnsCount = count(array_filter($guruList, fn($g) => ($g['status_kepegawaian'] ?? '') === 'PNS'));
$honorerCount = count(array_filter($guruList, fn($g) => ($g['status_kepegawaian'] ?? '') === 'Honorer'));
$inactiveCount = count(array_filter($guruList, fn($g) => !($g['aktif'] ?? true)));

$guruJson = json_encode($guruList);
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Data Master</span>
        <span class="separator">/</span>
        <span>Guru</span>
    </div>
    <div class="page-title">
        <h1>👨‍🏫 Manajemen Guru</h1>
        <button class="btn btn-primary" onclick="resetFormToAddMode('modalGuruForm', 'Tambah Guru Baru')">
            <i data-lucide="plus" width="18" height="18"></i>
            <span>Tambah Guru</span>
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="stat-cards" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary"><i data-lucide="users" width="24" height="24"></i></div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalGuru; ?></div>
            <div class="stat-label">Total Guru</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success"><i data-lucide="user-check" width="24" height="24"></i></div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $pnsCount; ?></div>
            <div class="stat-label">Guru PNS</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info"><i data-lucide="user" width="24" height="24"></i></div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $honorerCount; ?></div>
            <div class="stat-label">Guru Honorer</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning"><i data-lucide="user-x" width="24" height="24"></i></div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $inactiveCount; ?></div>
            <div class="stat-label">Non-Aktif</div>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px;">
        <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center;">
            <div class="search-box" style="flex: 1; min-width: 250px;">
                <i data-lucide="search" width="18" height="18" class="search-icon"></i>
                <input type="text" id="searchGuru" placeholder="Cari NIP atau nama guru..." class="form-control" style="padding-left: 40px;">
            </div>
            
            <select class="form-control form-select" id="filterMapel" style="width: 180px;">
                <option value="">Semua Mapel</option>
                <?php foreach ($mapelList as $mapel): ?>
                    <option value="<?php echo e($mapel['nama']); ?>"><?php echo e($mapel['nama']); ?></option>
                <?php endforeach; ?>
            </select>
            
            <select class="form-control form-select" id="filterStatus" style="width: 140px;">
                <option value="">Semua Status</option>
                <option value="PNS">PNS</option>
                <option value="Honorer">Honorer</option>
            </select>
            
            <!-- Export Dropdown -->
            <div class="export-dropdown">
                <button class="btn btn-secondary" onclick="toggleExportMenu(this)">
                    <i data-lucide="download" width="18" height="18"></i>
                    <span>Export</span>
                    <i data-lucide="chevron-down" width="16" height="16"></i>
                </button>
                <div class="export-menu">
                    <div class="export-menu-item" onclick="exportToCSV('tableGuru', 'data_guru')">
                        <i data-lucide="file-spreadsheet" width="18" height="18" style="color: var(--success);"></i>
                        Export ke Excel/CSV
                    </div>
                    <div class="export-menu-item" onclick="exportToPDF('tableGuru', 'Data Guru')">
                        <i data-lucide="file-text" width="18" height="18" style="color: var(--danger);"></i>
                        Export ke PDF
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-container">
            <table class="table" id="tableGuru">
                <thead>
                    <tr>
                        <th style="width: 40px;"><input type="checkbox" class="form-check-input" id="selectAll"></th>
                        <th style="width: 60px;">Foto</th>
                        <th>NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Mata Pelajaran</th>
                        <th>Status</th>
                        <th>Aktif</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guruList as $guru): ?>
                    <tr data-id="<?php echo $guru['id']; ?>" 
                        data-mapel="<?php echo e($guru['mapel_list'] ?? ''); ?>"
                        data-status="<?php echo e($guru['status_kepegawaian'] ?? ''); ?>">
                        <td><input type="checkbox" class="form-check-input row-checkbox" value="<?php echo $guru['id']; ?>"></td>
                        <td>
                            <?php if (!empty($guru['foto'])): ?>
                            <img src="<?php echo url($guru['foto']); ?>" alt="" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">
                            <?php else: ?>
                            <div class="user-avatar" style="width: 36px; height: 36px; font-size: 12px; background: linear-gradient(135deg, #22C55E, #16A34A);">
                                <?php echo strtoupper(substr($guru['nama'], 0, 2)); ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td><code style="font-size: 11px;"><?php echo e($guru['nip']); ?></code></td>
                        <td><strong><?php echo e($guru['nama']); ?></strong></td>
                        <td><?php echo e($guru['mapel_list'] ?? '-'); ?></td>
                        <td><span class="badge badge-<?php echo ($guru['status_kepegawaian'] ?? '') === 'PNS' ? 'success' : 'info'; ?>"><?php echo e($guru['status_kepegawaian'] ?? '-'); ?></span></td>
                        <td><span class="badge badge-<?php echo ($guru['aktif'] ?? false) ? 'success' : 'danger'; ?>"><?php echo ($guru['aktif'] ?? false) ? 'Aktif' : 'Non-Aktif'; ?></span></td>
                        <td>
                            <div style="display: flex; gap: 4px;">
                                <button class="btn btn-sm btn-icon btn-secondary" title="Lihat Detail" onclick="viewGuru(<?php echo $guru['id']; ?>)">
                                    <i data-lucide="eye" width="16" height="16"></i>
                                </button>
                                <button class="btn btn-sm btn-icon btn-secondary" title="Edit" onclick="editGuru(<?php echo $guru['id']; ?>)">
                                    <i data-lucide="edit" width="16" height="16"></i>
                                </button>
                                <button class="btn btn-sm btn-icon btn-secondary" title="Hapus" style="color: var(--danger);" onclick="deleteGuru(<?php echo $guru['id']; ?>, '<?php echo e($guru['nama']); ?>')">
                                    <i data-lucide="trash-2" width="16" height="16"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer" style="display: flex; justify-content: space-between; align-items: center;">
        <span class="text-muted text-sm">Menampilkan 1-<?php echo count($guruList); ?> dari <?php echo count($guruList); ?> guru</span>
        <div class="pagination">
            <button class="pagination-btn" disabled>&laquo;</button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn">&raquo;</button>
        </div>
    </div>
</div>

<!-- Modal Form Guru -->
<div class="modal-overlay" id="modalGuruForm">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3 class="modal-title">
                <i data-lucide="user-plus" width="20" height="20" style="margin-right: 8px;"></i>
                Tambah Guru Baru
            </h3>
            <button class="modal-close" onclick="closeModal('modalGuruForm')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form action="" method="POST" id="formGuru" enctype="multipart/form-data" onsubmit="return handleGuruSubmit(event)">
            <input type="hidden" name="id" value="">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 120px 1fr; gap: 24px;">
                    <div style="text-align: center;">
                        <div class="user-avatar" id="guruAvatar" style="width: 100px; height: 100px; font-size: 32px; margin: 0 auto 12px; background: linear-gradient(135deg, #22C55E, #16A34A);">
                            <i data-lucide="user" width="40" height="40"></i>
                        </div>
                        <input type="file" id="fotoInput" name="foto" accept="image/*" style="display: none;">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('fotoInput').click()">
                            <i data-lucide="upload" width="14" height="14"></i> Upload
                        </button>
                    </div>
                    
                    <div>
                        <div class="form-group">
                            <label class="form-label">NIP <span class="required">*</span></label>
                            <input type="text" class="form-control" name="nip" required placeholder="198xxxxxxxxxx">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                            <input type="text" class="form-control" name="nama" required placeholder="Nama lengkap dengan gelar">
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label class="form-label">Jenis Kelamin <span class="required">*</span></label>
                                <select class="form-control form-select" name="jenis_kelamin" required>
                                    <option value="">Pilih...</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Status Kepegawaian <span class="required">*</span></label>
                                <select class="form-control form-select" name="status_kepegawaian" required>
                                    <option value="">Pilih...</option>
                                    <option value="PNS">PNS</option>
                                    <option value="Honorer">Honorer</option>
                                    <option value="Kontrak">Kontrak</option>
                                </select>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label class="form-label">No. Telepon</label>
                                <input type="tel" class="form-control" name="telepon" placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" placeholder="email@sekolah.sch.id">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="2" placeholder="Alamat lengkap"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-check">
                                <input type="checkbox" class="form-check-input" name="aktif" value="1" checked>
                                <span class="form-check-label">Guru Aktif</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalGuruForm')">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save" width="18" height="18"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo asset('js/modals.js'); ?>"></script>

<script>
// Debounce function (defined inline to ensure availability)
if (typeof debounce === 'undefined') {
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
}

const guruData = <?php echo $guruJson; ?>;
const API_BASE = '<?php echo url('api'); ?>';
const APP_URL = '<?php echo APP_URL; ?>';

function findGuruById(id) {
    return guruData.find(g => g.id == id);
}

function viewGuru(id) {
    const guru = findGuruById(id);
    if (!guru) return;
    
    const displayData = {
        'NIP': guru.nip,
        'Nama Lengkap': guru.nama,
        'Jenis Kelamin': guru.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
        'Status Kepegawaian': guru.status_kepegawaian || '-',
        'No. Telepon': guru.telepon || '-',
        'Email': guru.email || '-',
        'Alamat': guru.alamat || '-',
        'Mata Pelajaran': guru.mapel_list || '-',
        'Status Aktif': guru.aktif ? 'Aktif' : 'Non-Aktif'
    };
    
    const fotoUrl = guru.foto ? (guru.foto.startsWith('http') ? guru.foto : APP_URL + '/' + guru.foto) : null;
    
    openViewModal(displayData, 'Detail Guru - ' + guru.nama, {
        foto: fotoUrl,
        initials: guru.nama.substring(0, 2).toUpperCase(),
        color: 'linear-gradient(135deg, #22C55E, #16A34A)'
    });
}

function editGuru(id) {
    const guru = findGuruById(id);
    if (!guru) return;
    openEditModal('modalGuruForm', guru, 'Edit Data Guru');
    
    // Update preview if has photo
    const avatar = document.getElementById('guruAvatar');
    if (avatar && guru.foto) {
        const url = guru.foto.startsWith('http') ? guru.foto : APP_URL + '/' + guru.foto;
        avatar.innerHTML = `<img src="${url}" style="width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">`;
    } else if (avatar) {
        avatar.innerHTML = `<i data-lucide="user" width="40" height="40"></i>`;
        lucide.createIcons();
    }
}

function deleteGuru(id, nama) {
    openDeleteModal(nama, function() {
        fetch(`${API_BASE}/guru/${id}`, {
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

function handleGuruSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const id = formData.get('id');
    
    // Handle checkbox - FormData doesn't include unchecked checkboxes
    if (!formData.has('aktif')) {
        formData.append('aktif', '0');
    }
    
    // Use FormData directly for file uploads
    const url = id ? `${API_BASE}/guru/${id}` : `${API_BASE}/guru`;
    
    fetch(url, {
        method: 'POST', // Always POST for FormData with files
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-HTTP-Method-Override': id ? 'PUT' : 'POST' // For PUT requests
        },
        body: formData // Send FormData directly, not JSON
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast(result.message, 'success');
            closeModal('modalGuruForm');
            setTimeout(() => location.reload(), 500);
        } else {
            showToast(result.message || 'Gagal menyimpan data', 'error');
        }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
    
    return false;
}

// Select all checkbox
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = this.checked);
});

// Search filter
document.getElementById('searchGuru')?.addEventListener('input', debounce(function() {
    filterTable();
}, 300));

// Filter by mapel
document.getElementById('filterMapel')?.addEventListener('change', function() {
    filterTable();
});

// Filter by status
document.getElementById('filterStatus')?.addEventListener('change', function() {
    filterTable();
});

function filterTable() {
    const search = document.getElementById('searchGuru').value.toLowerCase();
    const mapel = document.getElementById('filterMapel').value.toLowerCase();
    const status = document.getElementById('filterStatus').value;
    
    document.querySelectorAll('#tableGuru tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowMapel = (row.dataset.mapel || '').toLowerCase();
        const rowStatus = row.dataset.status || '';
        
        const matchSearch = !search || text.includes(search);
        const matchMapel = !mapel || rowMapel.includes(mapel);
        const matchStatus = !status || rowStatus === status;
        
        row.style.display = (matchSearch && matchMapel && matchStatus) ? '' : 'none';
    });
}

// Fade out animation
if (!document.getElementById('fadeOutStyle')) {
    const style = document.createElement('style');
    style.id = 'fadeOutStyle';
    style.textContent = '@keyframes fadeOut { from { opacity: 1; } to { opacity: 0; transform: translateX(-20px); } }';
    document.head.appendChild(style);
}

// Photo upload preview
document.getElementById('fotoInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const avatar = document.getElementById('guruAvatar');
            if (avatar) {
                avatar.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">`;
            }
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

