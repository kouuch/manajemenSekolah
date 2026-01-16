<?php
/**
 * Laporan Viewer - Dynamic Page for all 10 reports
 */
$type = $_GET['type'] ?? 'resume-harian';
$pageTitle = 'Laporan Viewer';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Kelas.php';

$kelasModel = new Kelas();
$kelasList = $kelasModel->getList();

$bulanList = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

// Helper to determine which filters to show
$showFilters = [
    'bulan' => in_array($type, ['absensi-matriks', 'absensi-statistik', 'resume-harian']),
    'tahun' => in_array($type, ['absensi-matriks', 'absensi-statistik']),
    'kelas' => in_array($type, ['absensi-matriks', 'siswa-induk', 'jadwal-kelas']),
];
?>

<style>
@media print {
    .sidebar, .navbar, .page-header, .filter-card, .btn-group-export, .breadcrumb {
        display: none !important;
    }
    .main-content { margin: 0 !important; padding: 0 !important; }
    .card { border: none !important; box-shadow: none !important; }
    .print-header { display: block !important; }
}
.print-header { display: none; text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
.report-table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 13px; }
.report-table th, .report-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
.report-table th { background: #f8f9fa; font-weight: 600; }
.matrix-cell { width: 25px; text-align: center; padding: 4px !important; font-size: 10px; }
.status-h { background: #dcfce7; color: #166534; }
.status-s { background: #fef3c7; color: #92400e; }
.status-i { background: #dbeafe; color: #1e40af; }
.status-a { background: #fee2e2; color: #991b1b; }
</style>

<div class="print-header">
    <h1 style="margin: 0;"><?php echo SCHOOL_NAME; ?></h1>
    <p style="margin: 5px 0;">Laporan Sistem Informasi Manajemen Sekolah</p>
    <h2 id="printTitle" style="margin: 10px 0; font-size: 18px;"></h2>
</div>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <a href="<?php echo url('pages/laporan/'); ?>">Laporan</a>
        <span class="separator">/</span>
        <span id="breadcrumbTitle">Laporan</span>
    </div>
    <div class="page-title">
        <h1 id="pageHeading">📅 Memuat Laporan...</h1>
        <div class="btn-group-export" style="display: flex; gap: 8px;">
            <button class="btn btn-secondary" onclick="exportCSV()">
                <i data-lucide="file-spreadsheet" width="18" height="18"></i>
                Excel/CSV
            </button>
            <button class="btn btn-primary" onclick="window.print()">
                <i data-lucide="printer" width="18" height="18"></i>
                Cetak PDF
            </button>
        </div>
    </div>
</div>

<!-- Filter Card -->
<div class="card filter-card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px;">
        <form id="filterForm" style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
            <input type="hidden" name="type" value="<?php echo $type; ?>">
            
            <?php if ($showFilters['bulan']): ?>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-control form-select" style="width: 140px;">
                    <?php foreach ($bulanList as $k => $v): ?>
                        <option value="<?php echo $k; ?>" <?php echo $k == date('m') ? 'selected' : ''; ?>><?php echo $v; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <?php if ($showFilters['tahun']): ?>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-control form-select" style="width: 100px;">
                    <?php for ($y = date('Y'); $y >= date('Y')-2; $y--): ?>
                        <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <?php endif; ?>

            <?php if ($showFilters['kelas']): ?>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Kelas</label>
                <select name="kelas_id" class="form-control form-select" style="width: 160px;">
                    <option value="">Pilih Kelas...</option>
                    <?php foreach ($kelasList as $k): ?>
                        <option value="<?php echo $k['id']; ?>"><?php echo $k['nama']; ?> (<?php echo $k['tingkat']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary">
                <i data-lucide="refresh-cw" width="18" height="18"></i>
                Tampilkan
            </button>
        </form>
    </div>
</div>

<!-- Report Display Area -->
<div class="card">
    <div class="card-body" id="reportContent" style="padding: 24px; overflow-x: auto;">
        <div style="text-align: center; padding: 40px; color: var(--text-muted);">
            <div class="spinner"></div>
            <p style="margin-top: 16px;">Sedang memproses data laporan...</p>
        </div>
    </div>
</div>

<script>
const reportType = '<?php echo $type; ?>';
const API_URL = '<?php echo url('api/laporan/data'); ?>';

async function fetchReport() {
    const form = document.getElementById('filterForm');
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);
    
    const content = document.getElementById('reportContent');
    content.innerHTML = '<div style="text-align: center; padding: 40px;"><p>Memuat data...</p></div>';

    try {
        const response = await fetch(`${API_URL}?${params.toString()}`);
        const result = await response.json();
        
        if (result.success) {
            renderReport(result.data);
        } else {
            content.innerHTML = `<div class="alert alert-danger">${result.message}</div>`;
        }
    } catch (e) {
        content.innerHTML = `<div class="alert alert-danger">Gagal menghubungi server.</div>`;
    }
}

function renderReport(data) {
    const container = document.getElementById('reportContent');
    let html = '';
    let title = '';

    switch (reportType) {
        case 'absensi-matriks':
            title = 'Rekapitulasi Absensi Bulanan';
            html = renderAbsensiMatriks(data);
            break;
        case 'absensi-statistik':
            title = 'Statistik Kehadiran per Kelas';
            html = renderAbsensiStatistik(data);
            break;
        case 'siswa-induk':
            title = 'Buku Induk Siswa';
            html = renderSiswaInduk(data);
            break;
        case 'guru-beban':
            title = 'Beban Mengajar Guru';
            html = renderGuruBeban(data);
            break;
        case 'poin-prestasi':
            title = 'Ranking Prestasi Siswa';
            html = renderPoinTable(data, 'success');
            break;
        case 'poin-pelanggaran':
            title = 'Daftar Kedisiplinan Siswa';
            html = renderPoinTable(data, 'danger');
            break;
        case 'jadwal-kelas':
            title = 'Jadwal Pelajaran';
            html = renderJadwal(data);
            break;
        case 'siswa-demografi':
            title = 'Demografi Siswa';
            html = renderDemografi(data);
            break;
        case 'direktori-guru':
            title = 'Direktori Guru & Wali Kelas';
            html = renderDirektoriGuru(data);
            break;
        case 'resume-harian':
            title = 'Resume Operasional Harian';
            html = renderResume(data);
            break;
    }

    document.getElementById('pageHeading').textContent = title;
    document.getElementById('printTitle').textContent = title;
    container.innerHTML = html;
    lucide.createIcons();
}

function renderAbsensiMatriks(data) {
    let header = '<tr><th>Nama Siswa</th>';
    for(let i=1; i<=data.days; i++) header += `<th class="matrix-cell">${i}</th>`;
    header += '</tr>';

    let rows = data.siswa.map(s => {
        let cells = '';
        for(let i=1; i<=data.days; i++) {
            let status = data.matrix[s.id] && data.matrix[s.id][i] ? data.matrix[s.id][i] : '-';
            let cls = status !== '-' ? 'status-' + status.toLowerCase() : '';
            cells += `<td class="matrix-cell ${cls}">${status}</td>`;
        }
        return `<tr><td style="white-space:nowrap">${s.nama}</td>${cells}</tr>`;
    }).join('');

    return `<table class="report-table" id="reportTable">${header}${rows}</table>`;
}

function renderAbsensiStatistik(data) {
    let rows = data.map(r => `
        <tr>
            <td>${r.kelas_nama}</td>
            <td style="text-align:center">
                <div style="background:#eee; height:10px; border-radius:5px; width:100px; margin:auto">
                    <div style="background:var(--success); height:10px; border-radius:5px; width:${r.persentase}%"></div>
                </div>
            </td>
            <td style="text-align:center">${parseFloat(r.persentase).toFixed(1)}%</td>
        </tr>
    `).join('');
    return `<table class="report-table" id="reportTable">
        <tr><th>Kelas</th><th style="text-align:center">Visual</th><th style="text-align:center">Rata-rata Hadir</th></tr>
        ${rows}
    </table>`;
}

function renderSiswaInduk(data) {
    let rows = data.map(s => `
        <tr>
            <td>${s.nis}</td>
            <td>${s.nama}</td>
            <td>${s.kelas_nama}</td>
            <td>${s.jenis_kelamin}</td>
            <td>${s.email || '-'}</td>
            <td>${s.telepon || '-'}</td>
        </tr>
    `).join('');
    return `<table class="report-table" id="reportTable">
        <tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>L/P</th><th>Email</th><th>Telepon</th></tr>
        ${rows}
    </table>`;
}

function renderGuruBeban(data) {
    let rows = data.map(g => `
        <tr><td>${g.nama}</td><td style="text-align:center">${g.total_jam} Jam</td></tr>
    `).join('');
    return `<table class="report-table" id="reportTable">
        <tr><th>Nama Guru</th><th style="text-align:center">Total Jam / Minggu</th></tr>
        ${rows}
    </table>`;
}

function renderPoinTable(data, color) {
    let rows = data.map(s => `
        <tr>
            <td>${s.siswa_nama}</td>
            <td>${s.kelas_nama}</td>
            <td style="text-align:center; color:var(--${color}); font-weight:700">${s.total_poin}</td>
        </tr>
    `).join('');
    return `<table class="report-table" id="reportTable">
        <tr><th>Nama Siswa</th><th>Kelas</th><th style="text-align:center">Akumulasi Poin</th></tr>
        ${rows}
    </table>`;
}

function renderJadwal(data) {
    let rows = data.map(j => `
        <tr>
            <td>${j.hari}</td>
            <td>${j.mapel_nama}</td>
            <td>${j.guru_nama}</td>
            <td style="text-align:center">${j.jam_mulai} - ${j.jam_selesai}</td>
            <td>${j.ruangan || '-'}</td>
        </tr>
    `).join('');
    return `<table class="report-table" id="reportTable">
        <tr><th>Hari</th><th>Mapel</th><th>Guru</th><th style="text-align:center">Jam</th><th>Ruang</th></tr>
        ${rows}
    </table>`;
}

function renderDemografi(data) {
    let genderRows = data.gender.map(g => `<tr><td>${g.jenis_kelamin}</td><td>${g.total} Siswa</td></tr>`).join('');
    let tingkatRows = data.tingkat.map(t => `<tr><td>Tingkat ${t.tingkat}</td><td>${t.total} Siswa</td></tr>`).join('');
    return `
        <h3>Berdasarkan Jenis Kelamin</h3>
        <table class="report-table">${genderRows}</table>
        <h3 style="margin-top:20px">Berdasarkan Tingkat</h3>
        <table class="report-table">${tingkatRows}</table>
    `;
}

function renderDirektoriGuru(data) {
    let rows = data.map(g => `
        <tr>
            <td>${g.nip || '-'}</td>
            <td>${g.nama}</td>
            <td>${g.status_kepegawaian || '-'}</td>
            <td>${g.wali_kelas_dari ? 'Wali Kelas ' + g.wali_kelas_dari : '-'}</td>
            <td>${g.telepon || '-'}</td>
        </tr>
    `).join('');
    return `<table class="report-table" id="reportTable">
        <tr><th>NIP</th><th>Nama Guru</th><th>Status</th><th>Tugas Tambahan</th><th>Telepon</th></tr>
        ${rows}
    </table>`;
}

function renderResume(data) {
    return `
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; text-align:center">
            <div class="card" style="padding:20px; background:#f0f9ff">
                <div style="font-size:40px; font-weight:800; color:#0369a1">${data.absensi}</div>
                <div style="color:#0369a1">Absensi Dicatat Hari Ini</div>
            </div>
            <div class="card" style="padding:20px; background:#fff1f2">
                <div style="font-size:40px; font-weight:800; color:#be123c">${data.poin}</div>
                <div style="color:#be123c">Poin Dicatat Hari Ini</div>
            </div>
        </div>
    `;
}

function exportCSV() {
    const table = document.getElementById('reportTable');
    if (!table) return alert('Laporan tidak tersedia untuk di-export.');
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll('td, th');
        for (let j = 0; j < cols.length; j++) 
            row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"');
        csv.push(row.join(','));
    }
    
    const csvFile = new Blob([csv.join('\n')], {type: 'text/csv'});
    const downloadLink = document.createElement('a');
    downloadLink.download = `laporan_${reportType}_${new Date().getTime()}.csv`;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
}

document.getElementById('filterForm').addEventListener('submit', (e) => {
    e.preventDefault();
    fetchReport();
});

document.addEventListener('DOMContentLoaded', () => {
    fetchReport();
    lucide.createIcons();
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
