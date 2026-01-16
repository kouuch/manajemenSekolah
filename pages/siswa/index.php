<?php
/**
 * Manajemen Siswa - List Page with Full CRUD
 */
$pageTitle = 'Manajemen Siswa';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Siswa.php';
require_once __DIR__ . '/../../models/Kelas.php';

// Initialize models
$siswaModel = new Siswa();
$kelasModel = new Kelas();

// Fetch data from database
$siswaList = $siswaModel->allWithKelas();
$kelasList = $kelasModel->getList();

// Convert to JSON for JavaScript
$siswaJson = json_encode($siswaList);
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Data Master</span>
        <span class="separator">/</span>
        <span>Siswa</span>
    </div>
    <div class="page-title">
        <h1>👨‍🎓 Manajemen Siswa</h1>
        <button class="btn btn-primary" onclick="resetFormToAddMode('modalSiswaForm', 'Tambah Siswa Baru')">
            <i data-lucide="plus" width="18" height="18"></i>
            <span>Tambah Siswa</span>
        </button>
    </div>
</div>

<!-- Filters Card -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px;">
        <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center;">
            <!-- Search -->
            <div class="search-box" style="flex: 1; min-width: 250px;">
                <i data-lucide="search" width="18" height="18" class="search-icon"></i>
                <input type="text" id="searchSiswa" placeholder="Cari NIS atau nama siswa..." class="form-control" style="padding-left: 40px;">
            </div>
            
            <!-- Filter Kelas -->
            <select class="form-control form-select" id="filterKelas" style="width: 150px;">
                <option value="">Semua Kelas</option>
                <?php foreach ($kelasList as $kelas): ?>
                    <option value="<?php echo e($kelas['nama']); ?>"><?php echo e($kelas['nama']); ?></option>
                <?php endforeach; ?>
            </select>
            
            <!-- Filter Status -->
            <select class="form-control form-select" id="filterStatus" style="width: 140px;">
                <option value="">Semua Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
            
            <!-- Export Dropdown -->
            <div class="export-dropdown">
                <button class="btn btn-secondary" onclick="toggleExportMenu(this)">
                    <i data-lucide="download" width="18" height="18"></i>
                    <span>Export</span>
                    <i data-lucide="chevron-down" width="16" height="16"></i>
                </button>
                <div class="export-menu">
                    <div class="export-menu-item" onclick="exportToCSV('tableSiswa', 'data_siswa')">
                        <i data-lucide="file-spreadsheet" width="18" height="18" style="color: var(--success);"></i>
                        Export ke Excel/CSV
                    </div>
                    <div class="export-menu-item" onclick="exportToPDF('tableSiswa', 'Data Siswa')">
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
            <table class="table" id="tableSiswa">
                <thead>
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th style="width: 60px;">Foto</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>JK</th>
                        <th>Status</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($siswaList as $siswa): ?>
                    <tr data-id="<?php echo $siswa['id']; ?>">
                        <td>
                            <input type="checkbox" class="form-check-input row-checkbox" value="<?php echo $siswa['id']; ?>">
                        </td>
                        <td>
                            <?php if (!empty($siswa['foto'])): ?>
                                <img src="<?php echo url($siswa['foto']); ?>" alt="" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">
                            <?php else: ?>
                                <div class="user-avatar" style="width: 36px; height: 36px; font-size: 12px;">
                                    <?php echo strtoupper(substr($siswa['nama'], 0, 2)); ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><code><?php echo e($siswa['nis']); ?></code></td>
                        <td><strong><?php echo e($siswa['nama']); ?></strong></td>
                        <td><?php echo e($siswa['kelas_nama'] ?? '-'); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $siswa['jenis_kelamin'] === 'L' ? 'info' : 'primary'; ?>">
                                <?php echo $siswa['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-<?php echo $siswa['status'] === 'Aktif' ? 'success' : 'danger'; ?>">
                                <?php echo e($siswa['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 4px;">
                                <button class="btn btn-sm btn-icon btn-secondary" title="Lihat Detail" 
                                        onclick="viewSiswa(<?php echo $siswa['id']; ?>)">
                                    <i data-lucide="eye" width="16" height="16"></i>
                                </button>
                                <button class="btn btn-sm btn-icon btn-secondary" title="Edit"
                                        onclick="editSiswa(<?php echo $siswa['id']; ?>)">
                                    <i data-lucide="edit" width="16" height="16"></i>
                                </button>
                                <button class="btn btn-sm btn-icon btn-secondary" title="Hapus" style="color: var(--danger);"
                                        onclick="deleteSiswa(<?php echo $siswa['id']; ?>, '<?php echo e($siswa['nama']); ?>')">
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
        <span class="text-muted text-sm" id="paginationStats">Menampilkan 1-<?php echo count($siswaList); ?> dari <?php echo count($siswaList); ?> siswa</span>
        <div class="pagination" id="paginationButtons">
            <!-- Buttons will be rendered by JS -->
        </div>
    </div>
</div>

<!-- Modal Form Siswa (Add/Edit) -->
<div class="modal-overlay" id="modalSiswaForm">
    <div class="modal" style="max-width: 600px;">
        <div class="modal-header">
            <h3 class="modal-title">
                <i data-lucide="user-plus" width="20" height="20" style="margin-right: 8px;"></i>
                Tambah Siswa Baru
            </h3>
            <button class="modal-close" onclick="closeModal('modalSiswaForm')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form action="" method="POST" id="formSiswa" enctype="multipart/form-data" onsubmit="return handleSiswaSubmit(event)">
            <input type="hidden" name="id" value="">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 120px 1fr; gap: 24px;">
                    <!-- Photo Upload -->
                    <div style="text-align: center;">
                        <div class="user-avatar" id="previewAvatar" style="width: 100px; height: 100px; font-size: 32px; margin: 0 auto 12px;">
                            <i data-lucide="user" width="40" height="40"></i>
                        </div>
                        <input type="file" id="fotoSiswaInput" name="foto" accept="image/*" style="display: none;">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('fotoSiswaInput').click()">
                            <i data-lucide="upload" width="14" height="14"></i>
                            Upload
                        </button>
                    </div>
                    
                    <!-- Form Fields -->
                    <div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label class="form-label">NIS <span class="required">*</span></label>
                                <input type="text" class="form-control" name="nis" required placeholder="12345xxx">
                            </div>
                            <div class="form-group">
                                <label class="form-label">NISN</label>
                                <input type="text" class="form-control" name="nisn" placeholder="00xxxxxxxx">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                            <input type="text" class="form-control" name="nama" required placeholder="Nama lengkap siswa">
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
                                <label class="form-label">Kelas <span class="required">*</span></label>
                                <select class="form-control form-select" name="kelas_id" required>
                                    <option value="">Pilih Kelas...</option>
                                    <?php foreach ($kelasList as $kelas): ?>
                                        <option value="<?php echo $kelas['id']; ?>"><?php echo e($kelas['nama']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir" placeholder="Kota">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tgl_lahir">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="2" placeholder="Alamat lengkap"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-control form-select" name="status">
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalSiswaForm')">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save" width="18" height="18"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Load modals.js -->
<script src="<?php echo asset('js/modals.js'); ?>"></script>

<script>
// Debounce function (defined inline to ensure availability)
if (typeof debounce === 'undefined') {
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const context = this;
            const later = () => {
                clearTimeout(timeout);
                func.apply(context, args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
}

// Store siswa data for client-side operations
let siswaData = <?php echo $siswaJson; ?>;
const API_BASE = '<?php echo url('api'); ?>';
const APP_URL = '<?php echo APP_URL; ?>';

// Pagination state
let currentPage = 1;
const rowsPerPage = 10;
let filteredData = [...siswaData];

// Find siswa by ID
function findSiswaById(id) {
    return siswaData.find(s => s.id == id);
}

// View Siswa Detail
function viewSiswa(id) {
    const siswa = findSiswaById(id);
    if (!siswa) return;
    
    // Format data for display
    const displayData = {
        'NIS': siswa.nis,
        'NISN': siswa.nisn || '-',
        'Nama Lengkap': siswa.nama,
        'Jenis Kelamin': siswa.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
        'Kelas': siswa.kelas_nama || '-',
        'Tempat Lahir': siswa.tempat_lahir || '-',
        'Tanggal Lahir': siswa.tanggal_lahir ? new Date(siswa.tanggal_lahir).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) : '-',
        'Alamat': siswa.alamat || '-',
        'Status': siswa.status
    };
    
    const fotoUrl = siswa.foto ? (siswa.foto.startsWith('http') ? siswa.foto : APP_URL + '/' + siswa.foto) : null;
    
    openViewModal(displayData, 'Detail Siswa - ' + siswa.nama, {
        foto: fotoUrl,
        initials: siswa.nama.substring(0, 2).toUpperCase(),
        color: siswa.jenis_kelamin === 'P' ? 'linear-gradient(135deg, #EC4899, #DB2777)' : 'linear-gradient(135deg, #3B82F6, #2563EB)'
    });
}

// Edit Siswa
function editSiswa(id) {
    const siswa = findSiswaById(id);
    if (!siswa) return;
    
    openEditModal('modalSiswaForm', siswa, 'Edit Data Siswa');
    
    // Update preview if has photo
    const avatar = document.getElementById('previewAvatar');
    if (avatar && siswa.foto) {
        const url = siswa.foto.startsWith('http') ? siswa.foto : APP_URL + '/' + siswa.foto;
        avatar.innerHTML = `<img src="${url}" style="width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">`;
    } else if (avatar) {
        avatar.innerHTML = `<i data-lucide="user" width="40" height="40"></i>`;
        lucide.createIcons();
    }
}

// Delete Siswa
function deleteSiswa(id, nama) {
    openDeleteModal(nama, function() {
        // Make API call to delete
        fetch(`${API_BASE}/siswa/${id}`, {
            method: 'DELETE',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Remove from local data
                siswaData = siswaData.filter(s => s.id != id);
                showToast(data.message, 'success');
                filterTable();
            } else {
                showToast(data.message || 'Gagal menghapus data', 'error');
            }
        })
        .catch(() => showToast('Terjadi kesalahan', 'error'));
    });
}

// Handle form submit
function handleSiswaSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const id = formData.get('id');
    
    const url = id ? `${API_BASE}/siswa/${id}` : `${API_BASE}/siswa`;
    
    fetch(url, {
        method: 'POST',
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
            closeModal('modalSiswaForm');
            // Reload page to show updated data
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
    document.querySelectorAll('.row-checkbox').forEach(cb => {
        cb.checked = this.checked;
    });
});

// Search filter
document.getElementById('searchSiswa')?.addEventListener('input', debounce(function() {
    filterTable();
}, 300));

// Filter by kelas
document.getElementById('filterKelas')?.addEventListener('change', function() {
    filterTable();
});

// Filter by status
document.getElementById('filterStatus')?.addEventListener('change', function() {
    filterTable();
});

function filterTable() {
    const searchTerm = document.getElementById('searchSiswa')?.value.toLowerCase() || '';
    const kelas = document.getElementById('filterKelas')?.value.toLowerCase() || '';
    const status = document.getElementById('filterStatus')?.value.toLowerCase() || '';
    
    filteredData = siswaData.filter(siswa => {
        const text = (siswa.nama + ' ' + (siswa.nis || '') + ' ' + (siswa.nisn || '')).toLowerCase();
        const rowKelas = (siswa.kelas_nama || '').toLowerCase();
        const rowStatus = (siswa.status || '').toLowerCase();
        
        const matchSearch = !searchTerm || text.includes(searchTerm);
        const matchKelas = !kelas || rowKelas === kelas;
        const matchStatus = !status || rowStatus === status;
        
        return matchSearch && matchKelas && matchStatus;
    });
    
    currentPage = 1;
    renderTable();
}

function renderTable() {
    const tbody = document.querySelector('#tableSiswa tbody');
    if (!tbody) return;
    
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const paginatedItems = filteredData.slice(start, end);
    
    tbody.innerHTML = paginatedItems.map(siswa => {
        const fotoUrl = siswa.foto ? (siswa.foto.startsWith('http') ? siswa.foto : APP_URL + '/' + siswa.foto) : null;
        const fotoHtml = fotoUrl 
            ? `<img src="${fotoUrl}" alt="" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">`
            : `<div class="user-avatar" style="width: 36px; height: 36px; font-size: 12px;">${siswa.nama.substring(0, 2).toUpperCase()}</div>`;

        return `
            <tr data-id="${siswa.id}">
                <td><input type="checkbox" class="form-check-input row-checkbox" value="${siswa.id}"></td>
                <td>${fotoHtml}</td>
                <td><code>${siswa.nis}</code></td>
                <td><strong>${siswa.nama}</strong></td>
                <td>${siswa.kelas_nama || '-'}</td>
                <td>
                    <span class="badge badge-${siswa.jenis_kelamin === 'L' ? 'info' : 'primary'}">
                        ${siswa.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'}
                    </span>
                </td>
                <td>
                    <span class="badge badge-${siswa.status === 'Aktif' ? 'success' : 'danger'}">
                        ${siswa.status}
                    </span>
                </td>
                <td>
                    <div style="display: flex; gap: 4px;">
                        <button class="btn btn-sm btn-icon btn-secondary" title="Lihat Detail" onclick="viewSiswa(${siswa.id})">
                            <i data-lucide="eye" width="16" height="16"></i>
                        </button>
                        <button class="btn btn-sm btn-icon btn-secondary" title="Edit" onclick="editSiswa(${siswa.id})">
                            <i data-lucide="edit" width="16" height="16"></i>
                        </button>
                        <button class="btn btn-sm btn-icon btn-secondary" title="Hapus" style="color: var(--danger);" onclick="deleteSiswa(${siswa.id}, '${siswa.nama}')">
                            <i data-lucide="trash-2" width="16" height="16"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
    
    lucide.createIcons();
    updatePagination();
    
    // Update stats text
    const statsText = document.getElementById('paginationStats');
    if (statsText) {
        const total = filteredData.length;
        const showing = total === 0 ? 0 : `${start + 1}-${Math.min(end, total)}`;
        statsText.textContent = `Menampilkan ${showing} dari ${total} siswa`;
    }
}

function updatePagination() {
    const paginationContainer = document.getElementById('paginationButtons');
    if (!paginationContainer) return;
    
    const totalPages = Math.ceil(filteredData.length / rowsPerPage);
    let html = `
        <button class="pagination-btn" ${currentPage === 1 ? 'disabled' : ''} onclick="changePage(${currentPage - 1})">&laquo;</button>
    `;
    
    for (let i = 1; i <= totalPages; i++) {
        if (totalPages <= 7 || i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
            html += `<button class="pagination-btn ${i === currentPage ? 'active' : ''}" onclick="changePage(${i})">${i}</button>`;
        } else if (i === currentPage - 2 || i === currentPage + 2) {
            html += `<span style="padding: 0 8px;">...</span>`;
        }
    }
    
    html += `
        <button class="pagination-btn" ${currentPage === totalPages || totalPages === 0 ? 'disabled' : ''} onclick="changePage(${currentPage + 1})">&raquo;</button>
    `;
    
    paginationContainer.innerHTML = html;
}

function changePage(page) {
    currentPage = page;
    renderTable();
}

// Initial render
document.addEventListener('DOMContentLoaded', () => {
    renderTable();
});

// Add fade out animation
const styleSheet = document.createElement('style');
styleSheet.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; transform: translateX(0); }
        to { opacity: 0; transform: translateX(-20px); }
    }
`;
document.head.appendChild(styleSheet);

// Photo upload preview
document.getElementById('fotoSiswaInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const avatar = document.getElementById('previewAvatar');
            if (avatar) {
                avatar.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">`;
            }
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
