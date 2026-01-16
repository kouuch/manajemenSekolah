<?php
/**
 * Manajemen Mata Pelajaran with Full CRUD
 */
$pageTitle = 'Mata Pelajaran';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/MataPelajaran.php';

// Initialize model
$mapelModel = new MataPelajaran();

// Fetch data from database
$mapelList = $mapelModel->allWithGuruCount();

// Count by kategori
$totalMapel = count($mapelList);
$umumCount = count(array_filter($mapelList, fn($m) => ($m['kategori'] ?? '') === 'Umum'));
$jurusanCount = count(array_filter($mapelList, fn($m) => ($m['kategori'] ?? '') === 'Jurusan'));
$ekstraCount = count(array_filter($mapelList, fn($m) => ($m['kategori'] ?? '') === 'Ekstrakurikuler'));

$kategoriColors = [
    'Umum' => 'primary',
    'Jurusan' => 'success', 
    'Ekstrakurikuler' => 'warning'
];

$mapelJson = json_encode($mapelList);
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Data Master</span>
        <span class="separator">/</span>
        <span>Mata Pelajaran</span>
    </div>
    <div class="page-title">
        <h1>📚 Mata Pelajaran</h1>
        <button class="btn btn-primary" onclick="resetFormToAddMode('modalMapelForm', 'Tambah Mata Pelajaran')">
            <i data-lucide="plus" width="18" height="18"></i>
            <span>Tambah Mapel</span>
        </button>
    </div>
</div>

<!-- Stats -->
<div class="stat-cards" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary"><i data-lucide="book-open" width="24" height="24"></i></div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalMapel; ?></div>
            <div class="stat-label">Total Mapel</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info"><i data-lucide="book" width="24" height="24"></i></div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $umumCount; ?></div>
            <div class="stat-label">Mapel Umum</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success"><i data-lucide="flask-conical" width="24" height="24"></i></div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $jurusanCount; ?></div>
            <div class="stat-label">Mapel Jurusan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning"><i data-lucide="trophy" width="24" height="24"></i></div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $ekstraCount; ?></div>
            <div class="stat-label">Ekstrakurikuler</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px;">
        <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center;">
            <div class="search-box" style="flex: 1; min-width: 250px;">
                <i data-lucide="search" width="18" height="18" class="search-icon"></i>
                <input type="text" id="searchMapel" placeholder="Cari kode atau nama mapel..." class="form-control" style="padding-left: 40px;">
            </div>
            
            <select class="form-control form-select" id="filterKategori" style="width: 180px;">
                <option value="">Semua Kategori</option>
                <option value="Umum">Umum</option>
                <option value="Jurusan">Jurusan</option>
                <option value="Ekstrakurikuler">Ekstrakurikuler</option>
            </select>
            
            <!-- Export Dropdown -->
            <div class="export-dropdown">
                <button class="btn btn-secondary" onclick="toggleExportMenu(this)">
                    <i data-lucide="download" width="18" height="18"></i>
                    <span>Export</span>
                    <i data-lucide="chevron-down" width="16" height="16"></i>
                </button>
                <div class="export-menu">
                    <div class="export-menu-item" onclick="exportToCSV('tableMapel', 'data_mapel')">
                        <i data-lucide="file-spreadsheet" width="18" height="18" style="color: var(--success);"></i>
                        Export ke Excel/CSV
                    </div>
                    <div class="export-menu-item" onclick="exportToPDF('tableMapel', 'Data Mata Pelajaran')">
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
            <table class="table" id="tableMapel">
                <thead>
                    <tr>
                        <th style="width: 40px;"><input type="checkbox" class="form-check-input" id="selectAll"></th>
                        <th style="width: 80px;">Kode</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Kategori</th>
                        <th style="text-align: center;">Jam/Minggu</th>
                        <th style="text-align: center;">Guru Pengampu</th>
                        <th>Status</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mapelTableBody">
                    <?php foreach ($mapelList as $mapel): 
                        $kategori = $mapel['kategori'] ?? 'Umum';
                    ?>
                    <tr data-id="<?php echo $mapel['id']; ?>" data-kategori="<?php echo e($kategori); ?>">
                        <td><input type="checkbox" class="form-check-input row-checkbox" value="<?php echo $mapel['id']; ?>"></td>
                        <td><code style="font-weight: 600;"><?php echo e($mapel['kode']); ?></code></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 36px; height: 36px; border-radius: 8px; background: var(--<?php echo $kategoriColors[$kategori] ?? 'primary'; ?>-light); display: flex; align-items: center; justify-content: center;">
                                    <i data-lucide="book-open" width="18" height="18" style="color: var(--<?php echo $kategoriColors[$kategori] ?? 'primary'; ?>);"></i>
                                </div>
                                <strong><?php echo e($mapel['nama']); ?></strong>
                            </div>
                        </td>
                        <td><span class="badge badge-<?php echo $kategoriColors[$kategori] ?? 'primary'; ?>"><?php echo e($kategori); ?></span></td>
                        <td style="text-align: center;"><strong><?php echo $mapel['jam_per_minggu'] ?? 2; ?></strong> jam</td>
                        <td style="text-align: center;"><span class="badge badge-info"><?php echo $mapel['guru_count'] ?? 0; ?> guru</span></td>
                        <td><span class="badge badge-<?php echo ($mapel['aktif'] ?? true) ? 'success' : 'danger'; ?>"><?php echo ($mapel['aktif'] ?? true) ? 'Aktif' : 'Non-Aktif'; ?></span></td>
                        <td>
                            <div style="display: flex; gap: 4px;">
                                <button class="btn btn-sm btn-icon btn-secondary" title="Lihat Detail" onclick="viewMapel(<?php echo $mapel['id']; ?>)">
                                    <i data-lucide="eye" width="16" height="16"></i>
                                </button>
                                <button class="btn btn-sm btn-icon btn-secondary" title="Edit" onclick="editMapel(<?php echo $mapel['id']; ?>)">
                                    <i data-lucide="edit" width="16" height="16"></i>
                                </button>
                                <button class="btn btn-sm btn-icon btn-secondary" title="Hapus" style="color: var(--danger);" onclick="deleteMapel(<?php echo $mapel['id']; ?>, '<?php echo e($mapel['nama']); ?>')">
                                    <i data-lucide="trash-2" width="16" height="16"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <div class="card-footer" style="display: flex; justify-content: space-between; align-items: center;">
        <span class="text-muted text-sm" id="paginationStats">Menampilkan 1-<?php echo count($mapelList); ?> dari <?php echo count($mapelList); ?> mata pelajaran</span>
        <div class="pagination" id="paginationButtons">
            <!-- Buttons will be rendered by JS -->
        </div>
    </div>
</div>

<!-- Modal Form Mapel -->
<div class="modal-overlay" id="modalMapelForm">
    <div class="modal" style="max-width: 480px;">
        <div class="modal-header">
            <h3 class="modal-title">
                <i data-lucide="book-plus" width="20" height="20" style="margin-right: 8px;"></i>
                Tambah Mata Pelajaran
            </h3>
            <button class="modal-close" onclick="closeModal('modalMapelForm')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form action="" method="POST" onsubmit="return handleMapelSubmit(event)">
            <input type="hidden" name="id" value="">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 100px 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Kode <span class="required">*</span></label>
                        <input type="text" class="form-control" name="kode" required placeholder="MTK" maxlength="5" style="text-transform: uppercase;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Mapel <span class="required">*</span></label>
                        <input type="text" class="form-control" name="nama" required placeholder="Matematika">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Kategori <span class="required">*</span></label>
                        <select class="form-control form-select" name="kategori" required>
                            <option value="">Pilih...</option>
                            <option value="Umum">Umum</option>
                            <option value="Jurusan">Jurusan</option>
                            <option value="Ekstrakurikuler">Ekstrakurikuler</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jam/Minggu <span class="required">*</span></label>
                        <input type="number" class="form-control" name="jam_per_minggu" required value="2" min="1" max="12">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" rows="2" placeholder="Deskripsi mata pelajaran..."></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" class="form-check-input" name="aktif" value="1" checked>
                        <span class="form-check-label">Mata Pelajaran Aktif</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalMapelForm')">Batal</button>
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

// Store mapel data for client-side operations
let mapelData = <?php echo $mapelJson; ?>;
const API_BASE = '<?php echo url('api'); ?>';
const kategoriColors = <?php echo json_encode($kategoriColors); ?>;

// Pagination state
let currentPage = 1;
const rowsPerPage = 10;
let filteredData = [...mapelData];

function findMapelById(id) {
    return mapelData.find(m => m.id == id);
}

function viewMapel(id) {
    const mapel = findMapelById(id);
    if (!mapel) return;
    
    const displayData = {
        'Kode': mapel.kode,
        'Nama Mata Pelajaran': mapel.nama,
        'Kategori': mapel.kategori || '-',
        'Jam per Minggu': (mapel.jam_per_minggu || 2) + ' jam',
        'Jumlah Guru Pengampu': (mapel.guru_count || 0) + ' guru',
        'Deskripsi': mapel.deskripsi || '-',
        'Status': mapel.aktif ? 'Aktif' : 'Non-Aktif'
    };
    
    openViewModal(displayData, 'Detail - ' + mapel.nama);
}

function editMapel(id) {
    const mapel = findMapelById(id);
    if (!mapel) return;
    openEditModal('modalMapelForm', mapel, 'Edit Mata Pelajaran');
}

function deleteMapel(id, nama) {
    openDeleteModal(nama, function() {
        fetch(`${API_BASE}/mapel/${id}`, {
            method: 'DELETE',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Remove from local data
                mapelData = mapelData.filter(m => m.id != id);
                showToast(data.message || 'Data berhasil dihapus', 'success');
                filterTable();
            } else {
                showToast(data.message || 'Gagal menghapus data', 'error');
            }
        })
        .catch(() => showToast('Terjadi kesalahan', 'error'));
    });
}

function handleMapelSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const id = formData.get('id');
    
    // Checkbox aktif
    if (!formData.has('aktif')) {
        formData.append('aktif', '0');
    }
    
    const url = id ? `${API_BASE}/mapel/${id}` : `${API_BASE}/mapel`;
    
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
            closeModal('modalMapelForm');
            setTimeout(() => location.reload(), 500);
        } else {
            showToast(result.message || 'Gagal menyimpan data', 'error');
        }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
    
    return false;
}

document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = this.checked);
});

// Search filter
document.getElementById('searchMapel')?.addEventListener('input', debounce(function() {
    filterTable();
}, 300));

// Category filter
document.getElementById('filterKategori')?.addEventListener('change', function() {
    filterTable();
});

function filterTable() {
    const search = document.getElementById('searchMapel').value.toLowerCase();
    const kategori = document.getElementById('filterKategori').value;
    
    filteredData = mapelData.filter(mapel => {
        const text = (mapel.nama + ' ' + (mapel.kode || '')).toLowerCase();
        const rowKategori = mapel.kategori || '';
        
        const matchSearch = !search || text.includes(search);
        const matchKategori = !kategori || rowKategori === kategori;
        
        return matchSearch && matchKategori;
    });
    
    currentPage = 1;
    renderTable();
}

function renderTable() {
    const tbody = document.getElementById('mapelTableBody');
    if (!tbody) return;
    
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const paginatedItems = filteredData.slice(start, end);
    
    tbody.innerHTML = paginatedItems.map(mapel => {
        const kategori = mapel.kategori || 'Umum';
        const color = kategoriColors[kategori] || 'primary';
        
        return `
            <tr data-id="${mapel.id}" data-kategori="${kategori}">
                <td><input type="checkbox" class="form-check-input row-checkbox" value="${mapel.id}"></td>
                <td><code style="font-weight: 600;">${mapel.kode}</code></td>
                <td>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 36px; height: 36px; border-radius: 8px; background: var(--${color}-light); display: flex; align-items: center; justify-content: center;">
                            <i data-lucide="book-open" width="18" height="18" style="color: var(--${color});"></i>
                        </div>
                        <strong>${mapel.nama}</strong>
                    </div>
                </td>
                <td><span class="badge badge-${color}">${kategori}</span></td>
                <td style="text-align: center;"><strong>${mapel.jam_per_minggu || 2}</strong> jam</td>
                <td style="text-align: center;"><span class="badge badge-info">${mapel.guru_count || 0} guru</span></td>
                <td><span class="badge badge-${mapel.aktif ? 'success' : 'danger'}">${mapel.aktif ? 'Aktif' : 'Non-Aktif'}</span></td>
                <td>
                    <div style="display: flex; gap: 4px;">
                        <button class="btn btn-sm btn-icon btn-secondary" title="Lihat Detail" onclick="viewMapel(${mapel.id})">
                            <i data-lucide="eye" width="16" height="16"></i>
                        </button>
                        <button class="btn btn-sm btn-icon btn-secondary" title="Edit" onclick="editMapel(${mapel.id})">
                            <i data-lucide="edit" width="16" height="16"></i>
                        </button>
                        <button class="btn btn-sm btn-icon btn-secondary" title="Hapus" style="color: var(--danger);" onclick="deleteMapel(${mapel.id}, '${mapel.nama}')">
                            <i data-lucide="trash-2" width="16" height="16"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
    
    lucide.createIcons();
    updatePagination();
    
    const statsText = document.getElementById('paginationStats');
    if (statsText) {
        const total = filteredData.length;
        const showing = total === 0 ? 0 : `${start + 1}-${Math.min(end, total)}`;
        statsText.textContent = `Menampilkan ${showing} dari ${total} mata pelajaran`;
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

document.addEventListener('DOMContentLoaded', () => {
    renderTable();
});

// Fade out animation
if (!document.getElementById('fadeOutStyle')) {
    const style = document.createElement('style');
    style.id = 'fadeOutStyle';
    style.textContent = '@keyframes fadeOut { from { opacity: 1; } to { opacity: 0; transform: translateX(-20px); } }';
    document.head.appendChild(style);
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
