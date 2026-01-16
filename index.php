<?php
/**
 * Main Entry Point
 * Redirects to dashboard or login page
 */
require_once __DIR__ . '/includes/config.php';

if (isLoggedIn()) {
    redirect('pages/dashboard.php');
} else {
    redirect('pages/auth/login.php');
}
