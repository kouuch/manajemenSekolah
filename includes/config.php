<?php
/**
 * Dashboard Manajemen Sekolah - Configuration
 * 
 * File konfigurasi utama aplikasi
 */

// Prevent direct access
if (!defined('APP_NAME')) {
    define('APP_NAME', 'Sistem Manajemen Sekolah');
}

// Application Settings
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/manajemenSekolah');

// School Information
define('SCHOOL_NAME', 'SMA Negeri 1 CUYBRO');
define('SCHOOL_LOGO', APP_URL . '/assets/images/logo.png');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_sekolah');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Session Configuration
define('SESSION_NAME', 'sekolah_session');
define('SESSION_LIFETIME', 3600); // 1 hour

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting (set to 0 for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// Helper Functions

/**
 * Get asset URL
 */
function asset($path) {
    return APP_URL . '/assets/' . ltrim($path, '/');
}

/**
 * Get page URL
 */
function url($path = '') {
    return APP_URL . '/' . ltrim($path, '/');
}

/**
 * Redirect to URL
 */
function redirect($path) {
    header('Location: ' . url($path));
    exit;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user data
 */
function currentUser() {
    return $_SESSION['user'] ?? null;
}

/**
 * Check user role
 */
function hasRole($role) {
    $user = currentUser();
    return $user && $user['role'] === $role;
}

/**
 * Sanitize output (XSS protection)
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * CSRF Token generation
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * CSRF Token verification
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash message helper
 */
function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
    } else {
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
}

/**
 * Format date to Indonesian format
 */
function formatDate($date, $format = 'd F Y') {
    $months = [
        'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
        'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
        'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
        'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
    ];
    
    $formatted = date($format, strtotime($date));
    return strtr($formatted, $months);
}
