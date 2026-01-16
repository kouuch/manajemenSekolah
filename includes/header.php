<?php
/**
 * Header Include - Top Navbar
 */
require_once __DIR__ . '/config.php';

// Require login for this include
if (!isLoggedIn()) {
    redirect('pages/auth/login.php');
}

$user = currentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo e(APP_NAME); ?> - Dashboard Admin">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ' : ''; ?><?php echo e(APP_NAME); ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Chart.js (for dashboard) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    
    <?php if (isset($extraCSS)): ?>
        <?php echo $extraCSS; ?>
    <?php endif; ?>
</head>
<body>
    <div class="app-container">
        
        <?php include __DIR__ . '/sidebar.php'; ?>
        
        <div class="main-wrapper" id="mainWrapper">
            <!-- Top Navbar -->
            <nav class="navbar">
                <div class="navbar-left">
                    <button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar">
                        <i data-lucide="menu" width="20" height="20"></i>
                    </button>
                    
                    <div class="search-box">
                        <i data-lucide="search" width="18" height="18" class="search-icon"></i>
                        <input type="text" placeholder="Cari siswa, guru, kelas..." id="globalSearch">
                    </div>
                </div>
                
                <div class="navbar-right">
                    <!-- Notifications -->
                    <button class="navbar-icon-btn" title="Notifikasi">
                        <i data-lucide="bell" width="20" height="20"></i>
                        <span class="badge"></span>
                    </button>
                    
                    <!-- Settings -->
                    <button class="navbar-icon-btn" title="Pengaturan">
                        <i data-lucide="settings" width="20" height="20"></i>
                    </button>
                    
                    <!-- User Dropdown -->
                    <div class="user-dropdown">
                        <button class="user-btn" id="userDropdownBtn">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($user['name'] ?? 'U', 0, 1)); ?>
                            </div>
                            <div class="user-info">
                                <span class="user-name"><?php echo e($user['name'] ?? 'User'); ?></span>
                                <span class="user-role"><?php echo e(ucfirst($user['role'] ?? 'Admin')); ?></span>
                            </div>
                            <i data-lucide="chevron-down" width="16" height="16"></i>
                        </button>
                    </div>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="main-content">
