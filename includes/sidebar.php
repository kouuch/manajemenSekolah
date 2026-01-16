<?php
/**
 * Sidebar Navigation Include
 */

// Get current page for active state
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentDir = basename(dirname($_SERVER['PHP_SELF']));

// Menu structure
$menuItems = [
    [
        'id' => 'dashboard',
        'label' => 'Dashboard',
        'icon' => 'layout-dashboard',
        'url' => url('pages/dashboard.php'),
        'active' => $currentPage === 'dashboard',
        'has_submenu' => false
    ],
    [
        'id' => 'master',
        'label' => 'Data Master',
        'icon' => 'database',
        'active' => in_array($currentDir, ['siswa', 'guru', 'kelas', 'mapel']),
        'has_submenu' => true,
        'submenu' => [
            [
                'id' => 'siswa',
                'label' => 'Manajemen Siswa',
                'icon' => 'users',
                'url' => url('pages/siswa/'),
                'active' => $currentDir === 'siswa'
            ],
            [
                'id' => 'guru',
                'label' => 'Manajemen Guru',
                'icon' => 'user-check',
                'url' => url('pages/guru/'),
                'active' => $currentDir === 'guru'
            ],
            [
                'id' => 'kelas',
                'label' => 'Manajemen Kelas',
                'icon' => 'school',
                'url' => url('pages/kelas/'),
                'active' => $currentDir === 'kelas'
            ],
            [
                'id' => 'mapel',
                'label' => 'Mata Pelajaran',
                'icon' => 'book-open',
                'url' => url('pages/mapel/'),
                'active' => $currentDir === 'mapel'
            ]
        ]
    ],
    [
        'id' => 'penjadwalan',
        'label' => 'Penjadwalan',
        'icon' => 'calendar-days',
        'active' => $currentDir === 'jadwal' || $currentPage === 'jam',
        'has_submenu' => true,
        'submenu' => [
            [
                'id' => 'jam',
                'label' => 'Pengaturan Jam',
                'icon' => 'clock',
                'url' => url('pages/jadwal/jam.php'),
                'active' => $currentPage === 'jam'
            ],
            [
                'id' => 'jadwal',
                'label' => 'Jadwal Kelas',
                'icon' => 'calendar',
                'url' => url('pages/jadwal/'),
                'active' => $currentDir === 'jadwal' && $currentPage !== 'jam'
            ]
        ]
    ],
    [
        'id' => 'operasional',
        'label' => 'Operasional',
        'icon' => 'settings-2',
        'active' => in_array($currentDir, ['absensi', 'poin']),
        'has_submenu' => true,
        'submenu' => [
            [
                'id' => 'absensi',
                'label' => 'Absensi',
                'icon' => 'clipboard-check',
                'url' => url('pages/absensi/'),
                'active' => $currentDir === 'absensi'
            ],
            [
                'id' => 'poin',
                'label' => 'Poin & Pelanggaran',
                'icon' => 'award',
                'url' => url('pages/poin/'),
                'active' => $currentDir === 'poin'
            ]
        ]
    ],
    [
        'id' => 'laporan_master',
        'label' => 'Pelaporan',
        'icon' => 'bar-chart-3',
        'active' => $currentDir === 'laporan',
        'has_submenu' => true,
        'submenu' => [
            [
                'id' => 'laporan',
                'label' => 'Laporan Utama',
                'icon' => 'bar-chart-2',
                'url' => url('pages/laporan/'),
                'active' => $currentDir === 'laporan'
            ]
        ]
    ]
];
?>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="sidebar-logo">🏫</div>
        <div class="sidebar-brand">
            <h1><?php echo e(SCHOOL_NAME); ?></h1>
            <span>Dashboard Admin</span>
        </div>
    </div>
    
    <!-- Sidebar Navigation -->
    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Main Menu</div>
            
            <?php foreach ($menuItems as $item): ?>
                <div class="nav-item <?php echo $item['has_submenu'] ? 'has-submenu' : ''; ?> <?php echo $item['active'] ? 'open' : ''; ?>">
                    <a href="<?php echo $item['has_submenu'] ? '#' : $item['url']; ?>" class="nav-link <?php echo (!$item['has_submenu'] && $item['active']) ? 'active' : ''; ?>">
                        <span class="icon"><i data-lucide="<?php echo $item['icon']; ?>" width="20" height="20"></i></span>
                        <span class="label"><?php echo e($item['label']); ?></span>
                        <?php if ($item['has_submenu']): ?>
                            <span class="arrow"><i data-lucide="chevron-right" width="16" height="16"></i></span>
                        <?php endif; ?>
                    </a>
                    
                    <?php if ($item['has_submenu']): ?>
                        <div class="nav-submenu">
                            <?php foreach ($item['submenu'] as $sub): ?>
                                <a href="<?php echo $sub['url']; ?>" class="nav-link <?php echo $sub['active'] ? 'active' : ''; ?>">
                                    <span class="icon"><i data-lucide="<?php echo $sub['icon']; ?>" width="18" height="18"></i></span>
                                    <span class="label"><?php echo e($sub['label']); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Logout -->
        <div class="nav-section" style="margin-top: auto; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
            <div class="nav-item">
                <a href="<?php echo url('pages/auth/logout.php'); ?>" class="nav-link">
                    <span class="icon"><i data-lucide="log-out" width="20" height="20"></i></span>
                    <span class="label">Keluar</span>
                </a>
            </div>
        </div>
    </nav>
</aside>
