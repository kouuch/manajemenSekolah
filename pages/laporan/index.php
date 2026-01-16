<?php
/**
 * Laporan - Dashboard Laporan (Report Gallery)
 */
$pageTitle = 'Pusat Pelaporan';
require_once __DIR__ . '/../../includes/header.php';

$reports = [
    [
        'id' => 'absensi-matriks',
        'title' => 'Absensi Bulanan (Matriks)',
        'desc' => 'Rekapitulasi kehadiran siswa harian dalam format tabel matriks bulanan.',
        'icon' => 'calendar-days',
        'color' => '#3B82F6', // blue
        'category' => 'Absensi'
    ],
    [
        'id' => 'absensi-statistik',
        'title' => 'Statistik Kehadiran',
        'desc' => 'Perbandingan persentase kehadiran antar kelas dan tren bulanan.',
        'icon' => 'bar-chart-2',
        'color' => '#10B981', // green
        'category' => 'Absensi'
    ],
    [
        'id' => 'siswa-induk',
        'title' => 'Buku Induk Siswa',
        'desc' => 'Laporan data lengkap profil siswa per kelas atau per angkatan.',
        'icon' => 'book-user',
        'color' => '#6366F1', // indigo
        'category' => 'Kesiswaan'
    ],
    [
        'id' => 'guru-beban',
        'title' => 'Beban Mengajar Guru',
        'desc' => 'Total jam pelajaran dan jadwal mengajar untuk masing-masing guru.',
        'icon' => 'briefcase',
        'color' => '#F59E0B', // amber
        'category' => 'Akademik'
    ],
    [
        'id' => 'poin-prestasi',
        'title' => 'Peringkat Prestasi',
        'desc' => 'Daftar siswa teladan dengan akumulasi poin prestasi tertinggi.',
        'icon' => 'award',
        'color' => '#8B5CF6', // violet
        'category' => 'Kesiswaan'
    ],
    [
        'id' => 'poin-pelanggaran',
        'title' => 'Kedisiplinan Siswa',
        'desc' => 'Rekapitulasi pelanggaran dan siswa yang memerlukan pembinaan khusus.',
        'icon' => 'shield-alert',
        'color' => '#EF4444', // red
        'category' => 'Kesiswaan'
    ],
    [
        'id' => 'jadwal-kelas',
        'title' => 'Jadwal Mingguan',
        'desc' => 'Cetak visual jadwal pelajaran mingguan untuk setiap kelas.',
        'icon' => 'layout-grid',
        'color' => '#06B6D4', // cyan
        'category' => 'Akademik'
    ],
    [
        'id' => 'siswa-demografi',
        'title' => 'Demografi Siswa',
        'desc' => 'Statistik persebaran siswa berdasarkan gender, tingkat, dan jurusan.',
        'icon' => 'pie-chart',
        'color' => '#EC4899', // pink
        'category' => 'Kesiswaan'
    ],
    [
        'id' => 'direktori-guru',
        'title' => 'Direktori Guru & Wali',
        'desc' => 'Daftar guru aktif beserta tugas tambahan sebagai wali kelas.',
        'icon' => 'contact-2',
        'color' => '#64748B', // slate
        'category' => 'SDM'
    ],
    [
        'id' => 'resume-harian',
        'title' => 'Resume Operasional',
        'desc' => 'Ringkasan aktivitas input harian (Absensi & Poin) terbaru.',
        'icon' => 'activity',
        'color' => '#14B8A6', // teal
        'category' => 'Umum'
    ]
];
?>

<style>
.report-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 24px;
    margin-top: 20px;
}
.report-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    border: 1px solid var(--border);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-decoration: none;
    color: inherit;
    height: 100%;
}
.report-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    border-color: var(--primary-light);
}
.report-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    transition: all 0.3s;
}
.report-card:hover .report-icon {
    transform: scale(1.1) rotate(5deg);
}
.report-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 8px;
    color: var(--text-primary);
}
.report-desc {
    font-size: 14px;
    color: var(--text-secondary);
    line-height: 1.5;
    margin-bottom: 20px;
    flex-grow: 1;
}
.report-category {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 4px 10px;
    border-radius: 20px;
    background: var(--bg-main);
    color: var(--text-muted);
    display: inline-block;
    margin-bottom: 12px;
}
.report-action {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    color: var(--primary);
    transition: gap 0.2s;
}
.report-card:hover .report-action {
    gap: 12px;
}
.report-card::after {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, transparent 50%, rgba(0,0,0,0.02) 50%);
    pointer-events: none;
}
</style>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
    </div>
    <div class="page-title">
        <h1>📊 Pusat Pelaporan Sekolah</h1>
        <p class="text-muted" style="margin-top: 4px;">Pilih jenis laporan yang ingin Anda lihat atau cetak.</p>
    </div>
</div>

<div class="report-grid">
    <?php foreach ($reports as $r): ?>
    <a href="<?php echo url('pages/laporan/view.php?type=' . $r['id']); ?>" class="report-card">
        <div>
            <span class="report-category"><?php echo $r['category']; ?></span>
            <div class="report-icon" style="background: <?php echo $r['color']; ?>15; color: <?php echo $r['color']; ?>;">
                <i data-lucide="<?php echo $r['icon']; ?>" width="24" height="24"></i>
            </div>
            <h3 class="report-title"><?php echo $r['title']; ?></h3>
            <p class="report-desc"><?php echo $r['desc']; ?></p>
        </div>
        <div class="report-action">
            Buka Laporan
            <i data-lucide="arrow-right" width="16" height="16"></i>
        </div>
    </a>
    <?php endforeach; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    lucide.createIcons();
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
