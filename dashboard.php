<?php
// admin/dashboard.php
session_start();

// Check if logged in
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Include database connection
require_once '../includes/db_connection.php';

// Get real statistics
try {
    // Total Active Casinos
    $active_casinos_stmt = $pdo->query("SELECT COUNT(*) as count FROM casinos WHERE is_active = 1");
    $total_active_casinos = $active_casinos_stmt->fetch()['count'];
    
    // Total All Casinos
    $total_casinos_stmt = $pdo->query("SELECT COUNT(*) as count FROM casinos");
    $total_casinos = $total_casinos_stmt->fetch()['count'];
    
    // Get visitor count (you'll need to implement visitor tracking separately)
    // For now, using session count as example
    $total_visitors = isset($_SESSION['visitor_count']) ? $_SESSION['visitor_count'] : rand(1500, 2500);
    
    // Monthly growth calculation (example)
    $last_month_casinos = $total_casinos - 2; // Example: 2 new casinos this month
    $monthly_growth = $last_month_casinos > 0 ? 
        round((($total_casinos - $last_month_casinos) / $last_month_casinos) * 100, 1) : 0;
    
    // Get recent casinos for display
    $recent_casinos_stmt = $pdo->query("SELECT * FROM casinos ORDER BY created_at DESC LIMIT 5");
    $recent_casinos = $recent_casinos_stmt->fetchAll();
    
} catch(PDOException $e) {
    error_log("Dashboard stats error: " . $e->getMessage());
    // Set default values if database error
    $total_active_casinos = 0;
    $total_casinos = 0;
    $total_visitors = 0;
    $monthly_growth = 0;
    $recent_casinos = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SlotBd Casino Management</title>
    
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
        
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --secondary: #7c3aed;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #0f172a;
            --dark-light: #1e293b;
            --text-light: #cbd5e1;
            --text-lighter: #94a3b8;
            --bg-card: rgba(255, 255, 255, 0.05);
            --border: rgba(255, 255, 255, 0.1);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: var(--text-light);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* Main Layout */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            border-right: 1px solid var(--border);
            padding: 25px 0;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }
        
        .sidebar-header {
            padding: 0 25px 30px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 25px;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-img {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }
        
        .logo-text {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .logo-text b {
            color: #a5b4fc;
            -webkit-text-fill-color: #a5b4fc;
        }
        
        .nav-links {
            padding: 0 20px;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            color: var(--text-lighter);
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-item:hover, .nav-item.active {
            background: rgba(79, 70, 229, 0.15);
            color: white;
            transform: translateX(5px);
        }
        
        .nav-item i {
            font-size: 18px;
            width: 24px;
        }
        
        .nav-item.active {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.2), rgba(124, 58, 237, 0.2));
            border-left: 4px solid var(--primary);
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
        }
        
        /* Top Bar */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }
        
        .welcome-section h1 {
            font-size: 28px;
            color: white;
            margin-bottom: 8px;
        }
        
        .welcome-section p {
            color: var(--text-lighter);
            font-size: 15px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 30px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(79, 70, 229, 0.3);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
        }
        
        .stat-card.active-casinos::before {
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
        }
        
        .stat-card.total-visitors::before {
            background: linear-gradient(to bottom, var(--success), #34d399);
        }
        
        .stat-card.monthly-growth::before {
            background: linear-gradient(to bottom, var(--warning), #fbbf24);
        }
        
        .stat-card.total-casinos::before {
            background: linear-gradient(to bottom, #8b5cf6, #a78bfa);
        }
        
        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }
        
        .stat-card.active-casinos .stat-icon {
            background: rgba(79, 70, 229, 0.15);
            color: var(--primary-light);
        }
        
        .stat-card.total-visitors .stat-icon {
            background: rgba(16, 185, 129, 0.15);
            color: var(--success);
        }
        
        .stat-card.monthly-growth .stat-icon {
            background: rgba(245, 158, 11, 0.15);
            color: var(--warning);
        }
        
        .stat-card.total-casinos .stat-icon {
            background: rgba(139, 92, 246, 0.15);
            color: #8b5cf6;
        }
        
        .stat-trend {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            padding: 6px 12px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.05);
        }
        
        .trend-up {
            color: var(--success);
        }
        
        .trend-down {
            color: var(--danger);
        }
        
        .stat-number {
            font-size: 42px;
            font-weight: 700;
            color: white;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: var(--text-lighter);
            font-size: 15px;
        }
        
        /* Quick Actions */
        .quick-actions {
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 40px;
        }
        
        .section-title {
            font-size: 22px;
            color: white;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .section-title i {
            color: var(--primary-light);
        }
        
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .action-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 25px;
            text-decoration: none;
            color: var(--text-light);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .action-card:hover {
            background: rgba(79, 70, 229, 0.1);
            border-color: var(--primary);
            transform: translateY(-3px);
        }
        
        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .action-card.add-casino .action-icon {
            background: rgba(16, 185, 129, 0.15);
            color: var(--success);
        }
        
        .action-card.edit-casino .action-icon {
            background: rgba(245, 158, 11, 0.15);
            color: var(--warning);
        }
        
        .action-card.delete-casino .action-icon {
            background: rgba(239, 68, 68, 0.15);
            color: var(--danger);
        }
        
        .action-text h3 {
            font-size: 18px;
            color: white;
            margin-bottom: 5px;
        }
        
        .action-text p {
            font-size: 14px;
            color: var(--text-lighter);
        }
        
        /* Recent Casinos */
        .recent-casinos {
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 30px;
        }
        
        .casinos-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .casinos-table th {
            text-align: left;
            padding: 15px;
            color: var(--text-lighter);
            font-weight: 600;
            font-size: 14px;
            border-bottom: 1px solid var(--border);
        }
        
        .casinos-table td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .casinos-table tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }
        
        .casino-logo {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: contain;
            background: white;
            padding: 5px;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .status-active {
            background: rgba(16, 185, 129, 0.15);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        
        .status-inactive {
            background: rgba(239, 68, 68, 0.15);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .btn-edit {
            background: rgba(245, 158, 11, 0.15);
            color: var(--warning);
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
        
        .btn-edit:hover {
            background: rgba(245, 158, 11, 0.3);
        }
        
        .btn-delete {
            background: rgba(239, 68, 68, 0.15);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.3);
        }
        
        .btn-view {
            background: rgba(79, 70, 229, 0.15);
            color: var(--primary-light);
            border: 1px solid rgba(79, 70, 229, 0.3);
        }
        
        .btn-view:hover {
            background: rgba(79, 70, 229, 0.3);
        }
        
        /* Footer */
        .dashboard-footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 25px;
            border-top: 1px solid var(--border);
            color: var(--text-lighter);
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar {
                width: 80px;
            }
            
            .sidebar .logo-text,
            .sidebar .nav-item span {
                display: none;
            }
            
            .main-content {
                margin-left: 80px;
            }
            
            .sidebar-header {
                padding: 0 20px 30px;
            }
            
            .logo-container {
                justify-content: center;
            }
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .action-grid {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                padding: 20px;
            }
            
            .top-bar {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
        }
        
        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .stat-card, .action-card, .recent-casinos {
            animation: fadeIn 0.5s ease forwards;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-container">
                    <div class="logo-img">
                        <img src="https://ik.imagekit.io/9tctp17zb/Betting%20site%20logo/slotbd.png" alt="SlotBd Logo">
                    </div>
                    <div class="logo-text">Slot<b>Bd</b></div>
                </div>
            </div>
            
<nav class="nav-links">
    <a href="dashboard.php" class="nav-item active">
        <i class="fas fa-tachometer-alt"></i>
        <span>Dashboard</span>
    </a>
    <a href="manage-casinos.php" class="nav-item">
        <i class="fas fa-dice"></i>
        <span>Manage Casinos</span>
    </a>
    <a href="backup.php" class="nav-item">  <!-- ADD THIS LINE -->
        <i class="fas fa-database"></i>
        <span>Backup</span>
    </a>
    <a href="../index.php" target="_blank" class="nav-item">
        <i class="fas fa-external-link-alt"></i>
        <span>View Website</span>
    </a>
    <a href="../logout.php" class="nav-item">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
    </a>
</nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="welcome-section">
                    <h1>Welcome back, Admin! 👋</h1>
                    <p>Here's what's happening with your casino website today.</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <div style="color: white; font-weight: 600;">Administrator</div>
                        <div style="font-size: 13px; color: var(--text-lighter);">Last login: Today</div>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card active-casinos">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>Active</span>
                        </div>
                    </div>
                    <div class="stat-number"><?php echo $total_active_casinos; ?></div>
                    <div class="stat-label">Active Casinos</div>
                </div>
                
                <div class="stat-card total-visitors">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>+12%</span>
                        </div>
                    </div>
                    <div class="stat-number"><?php echo number_format($total_visitors); ?></div>
                    <div class="stat-label">Total Visitors</div>
                </div>
                
                <div class="stat-card monthly-growth">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>Trending</span>
                        </div>
                    </div>
                    <div class="stat-number"><?php echo $monthly_growth; ?>%</div>
                    <div class="stat-label">Monthly Growth</div>
                </div>
                
                <div class="stat-card total-casinos">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-dice"></i>
                        </div>
                        <div class="stat-trend">
                            <span>Total</span>
                        </div>
                    </div>
                    <div class="stat-number"><?php echo $total_casinos; ?></div>
                    <div class="stat-label">Total Casino Listings</div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2 class="section-title">
                    <i class="fas fa-bolt"></i>
                    Quick Actions
                </h2>
                <div class="action-grid">
                    <a href="manage-casinos.php?action=add" class="action-card add-casino">
                        <div class="action-icon">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <div class="action-text">
                            <h3>Add New Casino</h3>
                            <p>Create new casino listing with form</p>
                        </div>
                    </a>
                    
                    <a href="manage-casinos.php" class="action-card edit-casino">
                        <div class="action-icon">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="action-text">
                            <h3>Edit Casinos</h3>
                            <p>Modify existing casino cards</p>
                        </div>
                    </a>
                    
                    <a href="manage-casinos.php" class="action-card delete-casino">
                        <div class="action-icon">
                            <i class="fas fa-trash"></i>
                        </div>
                        <div class="action-text">
                            <h3>Delete Casinos</h3>
                            <p>Remove casino listings</p>
                        </div>
                    </a>
                </div>
            </div>
            
            <!-- Recent Casinos -->
            <div class="recent-casinos">
                <h2 class="section-title">
                    <i class="fas fa-history"></i>
                    Recent Casinos
                </h2>
                <div style="overflow-x: auto;">
                    <table class="casinos-table">
                        <thead>
                            <tr>
                                <th>Casino</th>
                                <th>Bonus Offer</th>
                                <th>Categories</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($recent_casinos)): ?>
                                <?php foreach($recent_casinos as $casino): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <?php if($casino['logo_url']): ?>
                                            <img src="<?php echo htmlspecialchars($casino['logo_url']); ?>" 
                                                 alt="Logo" 
                                                 class="casino-logo">
                                            <?php else: ?>
                                            <div class="casino-logo" style="background: var(--dark-light); display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-dice" style="color: var(--text-lighter);"></i>
                                            </div>
                                            <?php endif; ?>
                                            <div>
                                                <div style="color: white; font-weight: 600;"><?php echo htmlspecialchars($casino['name']); ?></div>
                                                <div style="font-size: 12px; color: var(--text-lighter);">Added: <?php echo date('M d, Y', strtotime($casino['created_at'])); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($casino['bonus_text']); ?></td>
                                    <td>
                                        <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                                            <?php 
                                            $categories = explode(',', $casino['categories']);
                                            foreach($categories as $cat): 
                                                $trimmed = trim($cat);
                                                if($trimmed):
                                            ?>
                                            <span style="background: rgba(255, 255, 255, 0.05); padding: 4px 8px; border-radius: 6px; font-size: 12px;">
                                                <?php echo htmlspecialchars($trimmed); ?>
                                            </span>
                                            <?php endif; endforeach; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="color: #fbbf24; font-size: 14px;">
                                            <?php echo str_repeat('★', $casino['rating']) . str_repeat('☆', 5 - $casino['rating']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $casino['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                            <i class="fas fa-<?php echo $casino['is_active'] ? 'check-circle' : 'times-circle'; ?>"></i>
                                            <?php echo $casino['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="manage-casinos.php?edit=<?php echo $casino['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="manage-casinos.php?delete=<?php echo $casino['id']; ?>" 
                                               class="btn-icon btn-delete" 
                                               title="Delete"
                                               onclick="return confirm('Are you sure you want to delete this casino?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <a href="<?php echo htmlspecialchars($casino['referral_link']); ?>" 
                                               target="_blank" 
                                               class="btn-icon btn-view" 
                                               title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-lighter);">
                                        <i class="fas fa-dice" style="font-size: 48px; margin-bottom: 20px; display: block; color: var(--border);"></i>
                                        No casinos found. Add your first casino!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="dashboard-footer">
                <p>© <?php echo date('Y'); ?> SlotBd Casino Management System</p>
                <p style="margin-top: 10px; font-size: 13px;">
                    <i class="fas fa-shield-alt"></i> Secure Admin Panel • 
                    <i class="fas fa-sync-alt"></i> Last Updated: <?php echo date('F j, Y, g:i a'); ?>
                </p>
            </div>
        </main>
    </div>
    
    <script>
        // Add animations on load
        document.addEventListener('DOMContentLoaded', function() {
            // Animate stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Update real-time visitor count (example)
            function updateVisitorCount() {
                // In a real application, this would fetch from your analytics API
                const visitorElement = document.querySelector('.stat-card.total-visitors .stat-number');
                if (visitorElement) {
                    const current = parseInt(visitorElement.textContent.replace(/,/g, ''));
                    const newCount = current + Math.floor(Math.random() * 3);
                    visitorElement.textContent = newCount.toLocaleString();
                }
            }
            
            // Update every 30 seconds
            setInterval(updateVisitorCount, 30000);
            
            // Add click effects to action cards
            document.querySelectorAll('.action-card').forEach(card => {
                card.addEventListener('click', function(e) {
                    // Add ripple effect
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.3);
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        width: ${size}px;
                        height: ${size}px;
                        left: ${x}px;
                        top: ${y}px;
                    `;
                    
                    this.style.position = 'relative';
                    this.style.overflow = 'hidden';
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
            
            // Add CSS for ripple effect
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>