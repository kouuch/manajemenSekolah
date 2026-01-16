<?php
/**
 * Login Page
 */
require_once __DIR__ . '/../../includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('pages/dashboard.php');
}

// Handle login form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // TODO: Replace with actual database authentication
    // Demo credentials: admin / admin123
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['user_id'] = 1;
        $_SESSION['user'] = [
            'id' => 1,
            'name' => 'Administrator',
            'username' => 'admin',
            'role' => 'admin'
        ];
        
        flash('success', 'Selamat datang kembali!');
        redirect('pages/dashboard.php');
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo e(APP_NAME); ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    
    <style>
        /* Login Page Specific Styles */
        .login-bg-pattern {
            position: absolute;
            inset: 0;
            overflow: hidden;
            z-index: 0;
        }
        
        .login-bg-pattern::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -200px;
            right: -200px;
            animation: float 8s ease-in-out infinite;
        }
        
        .login-bg-pattern::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -100px;
            left: -100px;
            animation: float 10s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        .login-card {
            position: relative;
            z-index: 1;
        }
        
        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            cursor: pointer;
            transition: color var(--transition-fast);
        }
        
        .password-toggle:hover {
            color: var(--text-primary);
        }
        
        .input-icon-wrapper {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }
        
        .input-icon-wrapper .form-control {
            padding-left: 44px;
        }
    </style>
</head>
<body>
    <div class="login-page">
        <div class="login-bg-pattern"></div>
        
        <div class="login-card">
            <!-- Logo -->
            <div class="login-logo">
                <div class="logo-icon">🏫</div>
                <h1><?php echo e(SCHOOL_NAME); ?></h1>
                <p>Silakan masuk ke akun Anda</p>
            </div>
            
            <!-- Error Message -->
            <?php if ($error): ?>
                <div class="alert alert-danger" style="margin-bottom: 20px;">
                    <i data-lucide="alert-circle" width="20" height="20"></i>
                    <span><?php echo e($error); ?></span>
                </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form method="POST" action="" class="login-form" id="loginForm">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <div class="input-icon-wrapper">
                        <i data-lucide="user" width="18" height="18" class="input-icon"></i>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="username" 
                            name="username" 
                            placeholder="Masukkan username"
                            required
                            autocomplete="username"
                            value="<?php echo e($_POST['username'] ?? ''); ?>"
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-icon-wrapper">
                        <i data-lucide="lock" width="18" height="18" class="input-icon"></i>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password" 
                            name="password" 
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                        >
                        <span class="password-toggle" id="passwordToggle">
                            <i data-lucide="eye" width="18" height="18"></i>
                        </span>
                    </div>
                </div>
                
                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                    <label class="form-check">
                        <input type="checkbox" class="form-check-input" name="remember">
                        <span class="form-check-label">Ingat saya</span>
                    </label>
                    <a href="#" style="font-size: 14px;">Lupa password?</a>
                </div>
                
                <button type="submit" class="btn btn-primary login-btn">
                    <i data-lucide="log-in" width="18" height="18"></i>
                    <span>Masuk</span>
                </button>
            </form>
            
            <!-- Footer -->
            <div class="login-footer">
                <p class="text-muted text-sm">
                    &copy; <?php echo date('Y'); ?> <?php echo e(SCHOOL_NAME); ?>
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // Initialize icons
        lucide.createIcons();
        
        // Password toggle
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');
        
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            
            // Toggle icon
            this.innerHTML = type === 'password' 
                ? '<i data-lucide="eye" width="18" height="18"></i>'
                : '<i data-lucide="eye-off" width="18" height="18"></i>';
            lucide.createIcons();
        });
    </script>
</body>
</html>
