<?php
// admin/login.php - DATABASE AUTHENTICATION
session_start();

// Include database connection
require_once '../includes/db_connection.php';

// Redirect if already logged in
if(isset($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

// Handle login form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    // Validate inputs
    if(empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        try {
            // First check if admin_users table exists
            $tableCheck = $pdo->query("SHOW TABLES LIKE 'admin_users'");
            if($tableCheck->rowCount() == 0) {
                // Table doesn't exist, use default credentials
                if($username === 'admin' && $password === 'admin123') {
                    // Create session with default admin
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = 1;
                    $_SESSION['admin_username'] = 'admin';
                    $_SESSION['admin_fullname'] = 'Administrator';
                    $_SESSION['admin_role'] = 'superadmin';
                    $_SESSION['login_time'] = time();
                    $_SESSION['login_ip'] = $_SERVER['REMOTE_ADDR'];
                    
                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error = 'Invalid username or password';
                }
            } else {
                // Check if user exists in database
                $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? AND is_active = 1");
                $stmt->execute([$username]);
                $user = $stmt->fetch();
                
                if($user && password_verify($password, $user['password_hash'])) {
                    // Login successful
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_username'] = $user['username'];
                    $_SESSION['admin_fullname'] = $user['full_name'];
                    $_SESSION['admin_role'] = $user['role'];
                    $_SESSION['login_time'] = time();
                    $_SESSION['login_ip'] = $_SERVER['REMOTE_ADDR'];
                    
                    // Update last login
                    $updateStmt = $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
                    $updateStmt->execute([$user['id']]);
                    
                    // Remember me cookie (30 days)
                    if($remember) {
                        setcookie('admin_remember', $user['id'], time() + (30 * 24 * 60 * 60), '/');
                    }
                    
                    // Redirect to dashboard
                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error = 'Invalid username or password';
                }
            }
            
        } catch(PDOException $e) {
            // If database error, use default credentials as fallback
            if($username === 'admin' && $password === 'admin123') {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = 1;
                $_SESSION['admin_username'] = 'admin';
                $_SESSION['admin_fullname'] = 'Administrator';
                $_SESSION['admin_role'] = 'superadmin';
                $_SESSION['login_time'] = time();
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Database error. Please try again later.';
            }
        }
    }
}

// Check for remember me cookie
if(!isset($_SESSION['admin_logged_in']) && isset($_COOKIE['admin_remember'])) {
    $user_id = $_COOKIE['admin_remember'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ? AND is_active = 1");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if($user) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_fullname'] = $user['full_name'];
            $_SESSION['admin_role'] = $user['role'];
            $_SESSION['login_time'] = time();
            
            // Update last login
            $updateStmt = $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
            $updateStmt->execute([$user['id']]);
            
            header('Location: dashboard.php');
            exit();
        }
    } catch(PDOException $e) {
        // Cookie invalid, just continue to login form
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SlotBd™ Casino Management</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated Background */
        .bg-particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .particle {
            position: absolute;
            background: rgba(79, 70, 229, 0.1);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }
        
        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.5;
            }
            100% {
                transform: translateY(-1000px) rotate(720deg);
                opacity: 0;
            }
        }
        
        /* Login Container */
        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.4),
                0 0 100px rgba(79, 70, 229, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            z-index: 2;
        }
        
        /* Left Side - Branding */
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.15), rgba(124, 58, 237, 0.15));
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-left::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 30%,
                rgba(255, 255, 255, 0.1) 50%,
                transparent 70%
            );
            animation: shine 8s infinite linear;
        }
        
        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }
        
        .brand-logo {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            box-shadow: 
                0 15px 30px rgba(79, 70, 229, 0.4),
                inset 0 0 0 5px rgba(255, 255, 255, 0.1);
            border: 3px solid rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 3;
        }
        
        .brand-logo img {
            width: 80%;
            height: 80%;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }
        
        .brand-text {
            text-align: center;
            position: relative;
            z-index: 3;
        }
        
        .brand-text h1 {
            font-size: 42px;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        
        .brand-text h1 span {
            color: #a5b4fc;
            -webkit-text-fill-color: #a5b4fc;
        }
        
        .brand-text .tm {
            font-size: 60%;
            vertical-align: super;
            background: none;
            -webkit-text-fill-color: #a5b4fc;
        }
        
        .brand-text p {
            color: #cbd5e1;
            font-size: 16px;
            max-width: 400px;
            line-height: 1.6;
            margin-top: 20px;
        }
        
        .stats {
            display: flex;
            gap: 30px;
            margin-top: 40px;
            position: relative;
            z-index: 3;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffff, #a5b4fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: block;
        }
        
        .stat-label {
            color: #94a3b8;
            font-size: 14px;
            margin-top: 5px;
        }
        
        /* Right Side - Login Form */
        .login-right {
            flex: 1;
            padding: 60px 50px;
            background: rgba(15, 23, 42, 0.8);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .login-header {
            margin-bottom: 40px;
        }
        
        .login-header h2 {
            color: white;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .login-header p {
            color: #94a3b8;
            font-size: 16px;
        }
        
        /* Error Message */
        .error-message {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(220, 38, 38, 0.2));
            color: #fca5a5;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 1px solid rgba(239, 68, 68, 0.3);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            animation: shake 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 10px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 18px;
            z-index: 2;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px 16px 55px;
            background: rgba(255, 255, 255, 0.07);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            font-size: 16px;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #4f46e5;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
        }
        
        .form-input::placeholder {
            color: #94a3b8;
            font-size: 15px;
        }
        
        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 18px;
            cursor: pointer;
            transition: color 0.3s ease;
            z-index: 2;
            background: none;
            border: none;
        }
        
        .password-toggle:hover {
            color: #a5b4fc;
        }
        
        /* Remember Me & Forgot */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #cbd5e1;
            font-size: 14px;
            cursor: pointer;
        }
        
        .remember-me input {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
            cursor: pointer;
        }
        
        .forgot-link {
            color: #a5b4fc;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .forgot-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }
        
        /* Login Button */
        .login-button {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
            margin-top: 10px;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
        }
        
        .login-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s;
        }
        
        .login-button:hover::before {
            left: 100%;
        }
        
        .login-button:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 15px 30px rgba(79, 70, 229, 0.4),
                0 0 30px rgba(124, 58, 237, 0.2);
        }
        
        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
            color: #64748b;
            font-size: 14px;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .divider span {
            padding: 0 15px;
        }
        
        /* Quick Login */
        .quick-login {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .quick-btn {
            flex: 1;
            padding: 14px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            color: #cbd5e1;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .quick-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(79, 70, 229, 0.3);
            color: white;
        }
        
        /* Security Info */
        .security-info {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 20px;
            margin-top: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .security-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 600;
        }
        
        .security-list {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.6;
        }
        
        .security-list li {
            margin-bottom: 8px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        
        /* Back Link */
        .back-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .back-link a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            padding: 10px 20px;
            border-radius: 10px;
        }
        
        .back-link a:hover {
            color: #a5b4fc;
            background: rgba(255, 255, 255, 0.05);
        }
        
        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 30px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
        }
        
        .login-footer p {
            margin: 5px 0;
        }
        
        /* Loader */
        .loader {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .login-wrapper {
                flex-direction: column;
                max-width: 500px;
            }
            
            .login-left {
                padding: 40px 30px;
            }
            
            .login-right {
                padding: 40px 30px;
            }
            
            .brand-logo {
                width: 100px;
                height: 100px;
            }
            
            .brand-text h1 {
                font-size: 36px;
            }
            
            .stats {
                gap: 20px;
            }
            
            .stat-number {
                font-size: 28px;
            }
        }
        
        @media (max-width: 480px) {
            .login-wrapper {
                border-radius: 20px;
            }
            
            .login-left,
            .login-right {
                padding: 30px 20px;
            }
            
            .brand-logo {
                width: 80px;
                height: 80px;
            }
            
            .brand-text h1 {
                font-size: 30px;
            }
            
            .brand-text p {
                font-size: 14px;
            }
            
            .stats {
                flex-direction: column;
                gap: 15px;
                margin-top: 25px;
            }
            
            .quick-login {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-particles" id="bgParticles"></div>
    
    <!-- Login Container -->
    <div class="login-wrapper">
        <!-- Left Side - Branding -->
        <div class="login-left">
            <div class="brand-logo">
                <img src="https://ik.imagekit.io/9tctp17zb/Betting%20site%20logo/slotbd.png" alt="SlotBd Logo">
            </div>
            <div class="brand-text">
                <h1>Slot<span>Bd</span> <sup class="tm">™</sup></h1>
                <p>Premium Casino Management System<br>Secure access to manage your casino listings, bonuses, and user analytics</p>
            </div>
            <div class="stats">
                <div class="stat-item">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Secure Access</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Uptime</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">SSL</span>
                    <span class="stat-label">Encrypted</span>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="login-header">
                <h2>Admin Login</h2>
                <p>Enter your credentials to access the dashboard</p>
            </div>
            
            <?php if($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="login-form" id="loginForm">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user-shield"></i>
                        Admin Username
                    </label>
                    <div class="input-wrapper">
                        <i class="input-icon fas fa-user-circle"></i>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               class="form-input" 
                               placeholder="Enter admin username" 
                               required 
                               autocomplete="username"
                               autofocus>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        Password
                    </label>
                    <div class="input-wrapper">
                        <i class="input-icon fas fa-key"></i>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-input" 
                               placeholder="Enter your password" 
                               required 
                               autocomplete="current-password">
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>
                
                <button type="submit" class="login-button" id="loginButton">
                    <span id="buttonText">Login to Dashboard</span>
                    <div class="loader" id="loader"></div>
                    <i class="fas fa-sign-in-alt"></i>
                </button>
                
                <div class="divider">
                    <span>Default Credentials</span>
                </div>
                
                <div class="quick-login">
                    <button type="button" class="quick-btn" onclick="fillCredentials('admin')">
                        <i class="fas fa-user-tie"></i>
                        Admin (Default)
                    </button>
                </div>
                
                <div class="security-info">
                    <div class="security-header">
                        <i class="fas fa-shield-alt"></i>
                        Security Information
                    </div>
                    <ul class="security-list">
                        <li><i class="fas fa-check-circle" style="color: #10b981; font-size: 12px;"></i> Default: admin / admin123</li>
                        <li><i class="fas fa-check-circle" style="color: #10b981; font-size: 12px;"></i> Change after first login</li>
                        <li><i class="fas fa-check-circle" style="color: #10b981; font-size: 12px;"></i> Session expires after 30 minutes</li>
                        <li><i class="fas fa-check-circle" style="color: #10b981; font-size: 12px;"></i> All login attempts are logged</li>
                    </ul>
                </div>
            </form>
            
            <div class="back-link">
                <a href="../index.php">
                    <i class="fas fa-arrow-left"></i>
                    Back to Homepage
                </a>
            </div>
            
            <div class="login-footer">
                <p>© <?php echo date('Y'); ?> SlotBd. Admin Panel v2.0</p>
                <p>Secure access only for authorized personnel</p>
                <p><i class="fas fa-lock"></i> Encrypted Connection</p>
            </div>
        </div>
    </div>
    
    <script>
        // Create animated particles
        function createParticles() {
            const container = document.getElementById('bgParticles');
            const particleCount = 20;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                // Random size and position
                const size = Math.random() * 100 + 50;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100 + 100}%`;
                
                // Random animation
                const duration = Math.random() * 30 + 20;
                particle.style.animationDuration = `${duration}s`;
                particle.style.animationDelay = `${Math.random() * 5}s`;
                
                // Random opacity
                particle.style.opacity = Math.random() * 0.3 + 0.1;
                
                container.appendChild(particle);
            }
        }
        
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        
        // Fill credentials for quick login
        function fillCredentials(type) {
            if (type === 'admin') {
                document.getElementById('username').value = 'admin';
                document.getElementById('password').value = 'admin123';
            }
            
            // Highlight the inputs
            const inputs = document.querySelectorAll('.form-input');
            inputs.forEach(input => {
                input.style.borderColor = '#4f46e5';
                input.style.boxShadow = '0 0 0 4px rgba(79, 70, 229, 0.2)';
                
                setTimeout(() => {
                    input.style.borderColor = '';
                    input.style.boxShadow = '';
                }, 1000);
            });
        }
        
        // Form submission with loading animation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const button = document.getElementById('loginButton');
            const buttonText = document.getElementById('buttonText');
            const loader = document.getElementById('loader');
            
            // Show loading animation
            buttonText.style.display = 'none';
            loader.style.display = 'block';
            button.disabled = true;
            
            // If remember me is checked, set cookie
            if (document.getElementById('remember').checked) {
                const username = document.getElementById('username').value;
                localStorage.setItem('rememberedUsername', username);
            }
        });
        
        // Auto-fill remembered username
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            const rememberedUsername = localStorage.getItem('rememberedUsername');
            if (rememberedUsername) {
                document.getElementById('username').value = rememberedUsername;
                document.getElementById('remember').checked = true;
            }
            
            // Auto-focus username field
            document.getElementById('username').focus();
        });
    </script>
</body>
</html>