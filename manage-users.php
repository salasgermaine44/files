<?php
// admin/manage-users.php - Manage admin users
session_start();

// Check if logged in and is superadmin
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_role'] != 'superadmin') {
    header('Location: login.php');
    exit();
}

require_once '../includes/db_connection.php';

// Handle actions
if(isset($_GET['action'])) {
    $action = $_GET['action'];
    $user_id = $_GET['id'] ?? 0;
    
    switch($action) {
        case 'toggle':
            $stmt = $pdo->prepare("UPDATE admin_users SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$user_id]);
            break;
            
        case 'delete':
            // Don't allow deleting superadmin
            $stmt = $pdo->prepare("DELETE FROM admin_users WHERE id = ? AND username != 'admin'");
            $stmt->execute([$user_id]);
            break;
    }
    
    header('Location: manage-users.php');
    exit();
}

// Get all users
$stmt = $pdo->query("SELECT * FROM admin_users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admin Users - SlotBd</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <nav class="admin-nav">
                <a href="dashboard.php" class="admin-logo">
                    <img src="https://ik.imagekit.io/9tctp17zb/Betting%20site%20logo/slotbd.png" alt="SlotBd Logo">
                    <span>Slot<b>Bd</b> Admin</span>
                </a>
                <div class="admin-links">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="manage-casinos.php"><i class="fas fa-dice"></i> Casinos</a>
                    <a href="manage-users.php" class="active"><i class="fas fa-users-cog"></i> Users</a>
                    <a href="../logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </nav>
        </header>
        
        <div class="table-container">
            <h2><i class="fas fa-users-cog"></i> Manage Admin Users</h2>
            <p>Logged in as: <?php echo $_SESSION['admin_fullname']; ?> (<?php echo $_SESSION['admin_role']; ?>)</p>
            
            <div style="margin-bottom: 20px;">
                <a href="?action=add" class="btn btn-success">
                    <i class="fas fa-user-plus"></i> Add New Admin
                </a>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                            <?php if($user['username'] == $_SESSION['admin_username']): ?>
                            <span style="color: #10b981; font-size: 12px;">(You)</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <span class="status-badge <?php echo $user['role'] == 'superadmin' ? 'status-active' : 'status-in