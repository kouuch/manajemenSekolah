<?php
/**
 * Manajemen Kelas - List Page with Full CRUD
 */
$pageTitle = 'Manajemen Kelas';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Kelas.php';
require_once __DIR__ . '/../../models/Guru.php';

// Initialize models
$kelasModel = new Kelas();
$guruModel = new Guru();

// Fetch data from database
$kelasList = $kelasModel->allWithDetails();
$guruList = $guruModel->getAktif();

$kelasJson = json_encode($kelasList);
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Data Master</span>
        <span class="separator">/</span>
        <span>Kelas</span>
    </div>
    <div class="page-title">
        <h1>🏫 Manajemen Kelas</h1>
        <button class="btn btn-primary" onclick="resetFormToAddMode('modalKelasForm', 'Tambah Kelas Baru')">
            <i data-lucide="plus" width="18" height="18"></i>
            <span>Tambah Kelas</span>
        </button>
    </div>
</div>

<!-- Filter Tabs -->
<div style="display: flex; gap: 8px; margin-bottom: 20px;" id="filterTabs">
    <button class="btn btn-primary filter-tab active" data-filter="">Semua</button>
    <button class="btn btn-secondary filter-tab" data-filter="X">Kelas X</button>
    <button class="btn btn-secondary filter-tab" data-filter="XI">Kelas XI</button>
    <button class="btn btn-secondary filter-tab" data-filter="XII">Kelas XII</button>
</div>

<!-- Kelas Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;" id="kelasGrid">
    <?php foreach ($kelasList as $kelas): 
        $terisi = $kelas['terisi'] ?? 0;
        $kapasitas = $kelas['kapasitas'] ?? 36;
        $persentase = $kapasitas > 0 ? round(($terisi / $kapasitas) * 100) : 0;
        $statusColor = $persentase >= 100 ? 'danger' : ($persentase >= 80 ? 'warning' : 'success');
    ?>
    <div class="card kelas-card" data-id="<?php echo $kelas['id']; ?>" data-tingkat="<?php echo $kelas['tingkat']; ?>" style="overflow: hidden;">
        <div style="background: linear-gradient(135deg, var(--primary), var(--secondary)); padding: 20px; color: white;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h2 style="font-size: 28px; margin-bottom: 4px; color: white;">Kelas <?php echo e($kelas['nama']); ?></h2>
                    <span style="opacity: 0.8; font-size: 14px;">Jurusan <?php echo e($kelas['jurusan']); ?></span>
                </div>
                <span class="badge" style="background: rgba(255,255,255,0.2); color: white;">
                    <?php echo $kelas['jurusan']; ?>
                </span>
            </div>
        </div>
        <div class="card-body">
            <div style="margin-bottom: 16px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span class="text-sm text-secondary">Kapasitas Terisi</span>
                    <span class="text-sm"><strong><?php echo $terisi; ?></strong> / <?php echo $kapasitas; ?> siswa</span>
                </div>
                <div style="height: 8px; background: var(--bg-main); border-radius: 99px; overflow: hidden;">
                    <div style="height: 100%; width: <?php echo $persentase; ?>%; background: var(--<?php echo $statusColor; ?>); border-radius: 99px; transition: width 0.3s;"></div>
                </div>
            </div>
            
            <div style="display: flex; align-items: center; gap: 12px; padding-top: 16px; border-top: 1px solid var(--border-light);">
                <div class="user-avatar" style="width: 32px; height: 32px; font-size: 11px; background: linear-gradient(135deg, #22C55E, #16A34A);">
                    <?php echo strtoupper(substr($kelas['wali_nama'] ?? 'NA', 0, 2)); ?>
                </div>
                <div>
                    <div class="text-sm text-muted">Wali Kelas</div>
                    <div style="font-weight: 500; font-size: 13px;"><?php echo e($kelas['wali_nama'] ?? '-'); ?></div>
                </div>
            </div>
        </div>
        <div class="card-footer" style="display: flex; gap: 8px;">
            <button class="btn btn-sm btn-secondary" style="flex: 1;" onclick="viewKelas(<?php echo $kelas['id']; ?>)">
                <i data-lucide="users" width="14" height="14"></i>
                Lihat Detail
            </button>
            <button class="btn btn-sm btn-icon btn-secondary" title="Edit" onclick="editKelas(<?php echo $kelas['id']; ?>)">
                <i data-lucide="edit" width="14" height="14"></i>
            </button>
            <button class="btn btn-sm btn-icon btn-secondary" title="Hapus" style="color: var(--danger);" onclick="deleteKelas(<?php echo $kelas['id']; ?>, 'Kelas <?php echo e($kelas['nama']); ?>')">
                <i data-lucide="trash-2" width="14" height="14"></i>
            </button>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Modal Form Kelas -->
<div class="modal-overlay" id="modalKelasForm">
    <div class="modal" style="max-width: 480px;">
        <div class="modal-header">
            <h3 class="modal-title">
                <i data-lucide="plus-square" width="20" height="20" style="margin-right: 8px;"></i>
                Tambah Kelas Baru
            </h3>
            <button class="modal-close" onclick="closeModal('modalKelasForm')">
                <i data-lucide="x" width="20" height="20"></i>
            </button>
        </div>
        <form action="" method="POST" onsubmit="return handleKelasSubmit(event)">
            <input type="hidden" name="id" value="">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Nama Kelas <span class="required">*</span></label>
                        <input type="text" class="form-control" name="nama" required placeholder="Contoh: X-A">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tingkat <span class="required">*</span></label>
                        <select class="form-control form-select" name="tingkat" required>
                            <option value="">Pilih...</option>
                            <option value="X">X</option>
                            <option value="XI">XI</option>
                            <option value="XII">XII</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Jurusan <span class="required">*</span></label>
                        <select class="form-control form-select" name="jurusan" required>
                            <option value="">Pilih...</option>
                            <option value="IPA">IPA</option>
                            <option value="IPS">IPS</option>
                            <option value="Bahasa">Bahasa</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kapasitas <span class="required">*</span></label>
                        <input type="number" class="form-control" name="kapasitas" required value="36" min="1" max="50">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Wali Kelas</label>
                    <select class="form-control form-select" name="wali_kelas_id">
                        <option value="">Pilih Wali Kelas...</option>
                        <?php foreach ($guruList as $guru): ?>
                            <option value="<?php echo $guru['id']; ?>"><?php echo e($guru['nama']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Ruangan</label>
                    <input type="text" class="form-control" name="ruangan" placeholder="Contoh: Gedung A Lt. 2">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalKelasForm')">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save" width="18" height="18"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script src="<?php echo asset('js/modals.js'); ?>"></script>

<script>
const kelasData = <?php echo $kelasJson; ?>;
const API_BASE = '<?php echo url('api'); ?>';

function findKelasById(id) {
    return kelasData.find(k => k.id == id);
}

function viewKelas(id) {
    const kelas = findKelasById(id);
    if (!kelas) return;
    
    const terisi = kelas.terisi || 0;
    const kapasitas = kelas.kapasitas || 36;
    const persentase = Math.round((terisi / kapasitas) * 100);
    
    const displayData = {
        'Nama Kelas': 'Kelas ' + kelas.nama,
        'Tingkat': kelas.tingkat,
        'Jurusan': kelas.jurusan,
        'Kapasitas': `${terisi} / ${kapasitas} siswa (${persentase}%)`,
        'Wali Kelas': kelas.wali_nama || '-',
        'Ruangan': kelas.ruangan || '-'
    };
    
    openViewModal(displayData, 'Detail Kelas ' + kelas.nama);
}

function editKelas(id) {
    const kelas = findKelasById(id);
    if (!kelas) return;
    openEditModal('modalKelasForm', kelas, 'Edit Data Kelas');
}

function deleteKelas(id, nama) {
    openDeleteModal(nama, function() {
        fetch(`${API_BASE}/kelas/${id}`, {
            method: 'DELETE',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const card = document.querySelector(`.kelas-card[data-id="${id}"]`);
                if (card) {
                    card.style.animation = 'fadeOut 0.3s ease';
                    setTimeout(() => card.remove(), 300);
                }
                showToast(data.message || 'Kelas berhasil dihapus', 'success');
            } else {
                showToast(data.message || 'Gagal menghapus kelas', 'error');
            }
        })
        .catch(() => showToast('Terjadi kesalahan', 'error'));
    });
}

function handleKelasSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const id = formData.get('id');
    
    const data = Object.fromEntries(formData.entries());
    
    const url = id ? `${API_BASE}/kelas/${id}` : `${API_BASE}/kelas`;
    const method = id ? 'PUT' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            showToast(result.message, 'success');
            closeModal('modalKelasForm');
            setTimeout(() => location.reload(), 500);
        } else {
            showToast(result.message || 'Gagal menyimpan data', 'error');
        }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
    
    return false;
}

// Filter tabs
document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.filter-tab').forEach(t => {
            t.classList.remove('btn-primary', 'active');
            t.classList.add('btn-secondary');
        });
        this.classList.remove('btn-secondary');
        this.classList.add('btn-primary', 'active');
        
        const filter = this.dataset.filter;
        document.querySelectorAll('.kelas-card').forEach(card => {
            if (!filter || card.dataset.tingkat === filter) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// Fade out animation
if (!document.getElementById('fadeOutStyle')) {
    const style = document.createElement('style');
    style.id = 'fadeOutStyle';
    style.textContent = '@keyframes fadeOut { from { opacity: 1; } to { opacity: 0; transform: scale(0.95); } }';
    document.head.appendChild(style);
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
