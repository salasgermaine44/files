<?php
// admin/backup.php
session_start();

// Check if logged in
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

require_once '../includes/db_connection.php';

// Create backup folder if doesn't exist
$backup_dir = '../backups/';
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0755, true);
}

// Handle backup request
if (isset($_GET['action']) && $_GET['action'] == 'backup') {
    $backup_file = $backup_dir . 'db_backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Get all tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll();
    
    $backup_content = "";
    
    foreach($tables as $table) {
        $table_name = $table[0];
        
        // Drop table
        $backup_content .= "DROP TABLE IF EXISTS `$table_name`;\n\n";
        
        // Create table
        $create_table = $pdo->query("SHOW CREATE TABLE `$table_name`")->fetch();
        $backup_content .= $create_table['Create Table'] . ";\n\n";
        
        // Table data
        $rows = $pdo->query("SELECT * FROM `$table_name`")->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows) > 0) {
            $backup_content .= "INSERT INTO `$table_name` VALUES \n";
            $insert_values = [];
            foreach($rows as $row) {
                $values = array_map(function($value) use ($pdo) {
                    return $pdo->quote($value);
                }, $row);
                $insert_values[] = "(" . implode(',', $values) . ")";
            }
            $backup_content .= implode(",\n", $insert_values) . ";\n\n";
        }
    }
    
    // Save to file
    file_put_contents($backup_file, $backup_content);
    
    $message = "Backup created: " . basename($backup_file);
    $message_type = "success";
}

// List existing backups
$backups = [];
if (file_exists($backup_dir)) {
    $files = scandir($backup_dir);
    foreach($files as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
            $backups[] = $file;
        }
    }
    rsort($backups); // Newest first
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Backup - SlotBd Admin</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <nav class="admin-nav">
                <a href="dashboard.php" class="admin-logo">
                    <img src="../images/logo.png" alt="Logo">
                    <span>Slot<b>Bd</b> Admin</span>
                </a>
                <div class="admin-links">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="manage-casinos.php"><i class="fas fa-dice"></i> Casinos</a>
                    <a href="backup.php" class="active"><i class="fas fa-database"></i> Backup</a>
                    <a href="../logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </nav>
        </header>
        
        <?php if(isset($message)): ?>
        <div class="message <?php echo $message_type; ?>">
            <i class="fas fa-<?php echo $message_type == 'error' ? 'exclamation-circle' : 'check-circle'; ?>"></i>
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>
        
        <div class="form-container">
            <h2><i class="fas fa-database"></i> Database Backup</h2>
            
            <div class="info-box">
                <p><strong>Important:</strong> Regular backups protect your data.</p>
                <p>Backups are saved in <code>/backups/</code> folder</p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="?action=backup" class="btn btn-success" style="padding: 15px 30px; font-size: 18px;">
                    <i class="fas fa-download"></i> Create Backup Now
                </a>
                <p style="margin-top: 15px; color: #64748b;">
                    Click to create a complete database backup
                </p>
            </div>
            
            <?php if(!empty($backups)): ?>
            <div class="table-container">
                <h3><i class="fas fa-history"></i> Previous Backups</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Filename</th>
                            <th>Size</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($backups as $backup): 
                            $filepath = $backup_dir . $backup;
                            $filesize = filesize($filepath);
                            $filedate = date('Y-m-d H:i:s', filemtime($filepath));
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($backup); ?></td>
                            <td><?php echo round($filesize / 1024, 2); ?> KB</td>
                            <td><?php echo htmlspecialchars($filedate); ?></td>
                            <td>
                                <a href="<?php echo $filepath; ?>" download class="btn btn-edit">
                                    <i class="fas fa-download"></i> Download
                                </a>
                                <button onclick="if(confirm('Delete this backup?')) window.location='?delete=<?php echo urlencode($backup); ?>'" 
                                        class="btn btn-delete">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div style="text-align: center; padding: 40px; color: #64748b;">
                <i class="fas fa-database" style="font-size: 48px;"></i>
                <h3>No Backups Found</h3>
                <p>Create your first backup using the button above</p>
            </div>
            <?php endif; ?>
        </div>
        
        <footer class="admin-footer">
            <p>© <?php echo date('Y'); ?> SlotBd Casino Management</p>
        </footer>
    </div>
</body>
</html>