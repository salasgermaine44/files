<?php
// admin/manage-casinos.php
session_start();

// Check if logged in
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Include database connection
require_once '../includes/db_connection.php';

// Handle form actions
$message = '';
$message_type = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['add_casino'])) {
        try {
            $stmt = $pdo->prepare("INSERT INTO casinos (name, logo_url, image_url, referral_link, bonus_text, others_offer, payment_methods, categories, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                trim($_POST['name']),
                trim($_POST['logo_url']),
                trim($_POST['image_url']),
                trim($_POST['referral_link']),
                trim($_POST['bonus_text']),
                trim($_POST['others_offer']),
                trim($_POST['payment_methods']),
                trim($_POST['categories']),
                intval($_POST['rating'])
            ]);
            $message = "Casino added successfully!";
            $message_type = "success";
        } catch(PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $message_type = "error";
        }
    }
    
    if(isset($_POST['update_casino'])) {
        try {
            $stmt = $pdo->prepare("UPDATE casinos SET name=?, logo_url=?, image_url=?, referral_link=?, bonus_text=?, others_offer=?, payment_methods=?, categories=?, rating=?, is_active=?, sort_order=? WHERE id=?");
            $stmt->execute([
                trim($_POST['name']),
                trim($_POST['logo_url']),
                trim($_POST['image_url']),
                trim($_POST['referral_link']),
                trim($_POST['bonus_text']),
                trim($_POST['others_offer']),
                trim($_POST['payment_methods']),
                trim($_POST['categories']),
                intval($_POST['rating']),
                isset($_POST['is_active']) ? 1 : 0,
                intval($_POST['sort_order']),
                intval($_POST['id'])
            ]);
            $message = "Casino updated successfully!";
            $message_type = "success";
        } catch(PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $message_type = "error";
        }
    }
    
    if(isset($_POST['delete_casino'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM casinos WHERE id = ?");
            $stmt->execute([intval($_POST['id'])]);
            $message = "Casino deleted successfully!";
            $message_type = "success";
        } catch(PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $message_type = "error";
        }
    }
    
    if(isset($_POST['toggle_status'])) {
        try {
            $stmt = $pdo->prepare("UPDATE casinos SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([intval($_POST['id'])]);
            $message = "Status updated successfully!";
            $message_type = "success";
        } catch(PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $message_type = "error";
        }
    }
}

// Get all casinos
$casinos = $pdo->query("SELECT * FROM casinos ORDER BY sort_order, created_at DESC")->fetchAll();

// Get casino for editing if ID is provided
$edit_casino = null;
if(isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM casinos WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_casino = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Casinos - SlotBd Admin</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Admin Styles -->
    <link rel="stylesheet" href="admin-style.css">
    
    <style>
        /* Additional styles for this page */
        .casino-preview {
            background: #f8fafc;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border: 2px dashed #cbd5e1;
        }
        
        .preview-title {
            color: #475569;
            margin-bottom: 15px;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .preview-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            max-width: 400px;
        }
        
        .preview-logo {
            max-width: 150px;
            max-height: 50px;
            margin-bottom: 15px;
        }
        
        .bulk-actions {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }
        
        .search-box {
            margin-bottom: 20px;
        }
        
        .search-box input {
            width: 300px;
            padding: 10px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
        }
        
        .action-buttons-small {
            display: flex;
            gap: 5px;
        }
        
        .action-buttons-small .btn {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            color: #cbd5e1;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Header -->
        <header class="admin-header">
            <nav class="admin-nav">
                <a href="dashboard.php" class="admin-logo">
                    <img src="https://ik.imagekit.io/9tctp17zb/Betting%20site%20logo/slotbd.png" alt="SlotBd Logo">
                    <span>Slot<b>Bd</b> Admin</span>
                </a>
                <div class="admin-links">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="manage-casinos.php" class="active"><i class="fas fa-dice"></i> Manage Casinos</a>
                    <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a>
                    <a href="../logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </nav>
        </header>
        
        <!-- Messages -->
        <?php if($message): ?>
        <div class="message <?php echo $message_type; ?>">
            <i class="fas fa-<?php echo $message_type === 'error' ? 'exclamation-circle' : 'check-circle'; ?>"></i>
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>
        
        <!-- Note Box -->
        <div class="note-box">
            <p><strong>Important Notes:</strong></p>
            <p>1. <strong>others_offer</strong>: Enter each feature on a new line (use Enter key)</p>
            <p>2. <strong>payment_methods</strong>: Comma separated: bkash,Nagad,Rocket,upay</p>
            <p>3. <strong>categories</strong>: Comma separated: Best Bonus,Sports Betting,Live Casino,Fast Payout,New Launched</p>
            <p>4. First category determines ribbon color automatically</p>
            <p>5. Use proper image URLs (jpg, png, gif formats)</p>
        </div>
        
        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn <?php echo !isset($_GET['edit']) ? 'active' : ''; ?>" data-tab="list">
                <i class="fas fa-list"></i> View Casinos (<?php echo count($casinos); ?>)
            </button>
            <button class="tab-btn <?php echo isset($_GET['edit']) ? 'active' : ''; ?>" data-tab="<?php echo isset($_GET['edit']) ? 'edit' : 'add'; ?>">
                <i class="fas fa-<?php echo isset($_GET['edit']) ? 'edit' : 'plus-circle'; ?>"></i>
                <?php echo isset($_GET['edit']) ? 'Edit Casino' : 'Add New Casino'; ?>
            </button>
        </div>
        
        <!-- List Tab -->
        <div id="list-tab" class="tab-content <?php echo !isset($_GET['edit']) ? 'active' : ''; ?>">
            <div class="table-container">
                <h2><i class="fas fa-casino"></i> All Casinos</h2>
                
                <!-- Search Box -->
                <div class="search-box">
                    <input type="text" id="searchCasinos" placeholder="Search casinos by name, bonus, or category...">
                </div>
                
                <?php if(empty($casinos)): ?>
                <div class="empty-state">
                    <i class="fas fa-dice"></i>
                    <h3>No Casinos Found</h3>
                    <p>Start by adding your first casino using the "Add New Casino" tab.</p>
                    <a href="?tab=add" class="btn" style="margin-top: 15px;">
                        <i class="fas fa-plus-circle"></i> Add First Casino
                    </a>
                </div>
                <?php else: ?>
                <div class="bulk-actions">
                    <span style="color: #64748b; font-size: 14px;">
                        <i class="fas fa-info-circle"></i> Showing <?php echo count($casinos); ?> casinos
                    </span>
                </div>
                
                <table class="table" id="casinosTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Bonus</th>
                            <th>Categories</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($casinos as $casino): 
                            $categories = explode(',', $casino['categories']);
                            $firstCategory = trim($categories[0]);
                        ?>
                        <tr data-search="<?php echo htmlspecialchars(strtolower($casino['name'] . ' ' . $casino['bonus_text'] . ' ' . $casino['categories'])); ?>">
                            <td><?php echo $casino['id']; ?></td>
                            <td>
                                <?php if($casino['logo_url']): ?>
                                <img src="<?php echo htmlspecialchars($casino['logo_url']); ?>" 
                                     alt="Logo" 
                                     style="width: 50px; height: 30px; object-fit: contain; border-radius: 5px; border: 1px solid #e2e8f0;">
                                <?php else: ?>
                                <span style="color: #94a3b8;">No logo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($casino['name']); ?></strong><br>
                                <small style="color: #64748b; font-size: 12px;">
                                    <?php echo htmlspecialchars(substr($casino['referral_link'], 0, 40)); ?>...
                                </small>
                            </td>
                            <td><?php echo htmlspecialchars($casino['bonus_text']); ?></td>
                            <td>
                                <?php foreach($categories as $cat): 
                                    $trimmed = trim($cat);
                                    if($trimmed): ?>
                                <span style="display: inline-block; background: #f1f5f9; padding: 3px 8px; border-radius: 4px; margin: 2px; font-size: 12px; color: #475569;">
                                    <?php echo htmlspecialchars($trimmed); ?>
                                </span>
                                <?php endif; endforeach; ?>
                            </td>
                            <td>
                                <span class="rating-stars">
                                    <?php echo str_repeat('★', $casino['rating']) . str_repeat('☆', 5 - $casino['rating']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $casino['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                    <i class="fas fa-<?php echo $casino['is_active'] ? 'check-circle' : 'times-circle'; ?>"></i>
                                    <?php echo $casino['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td><?php echo $casino['sort_order']; ?></td>
                            <td>
                                <div class="action-buttons-small">
                                    <a href="?edit=<?php echo $casino['id']; ?>" class="btn btn-edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?php echo $casino['id']; ?>">
                                        <button type="submit" name="toggle_status" class="btn <?php echo $casino['is_active'] ? 'btn-delete' : 'btn-success'; ?>">
                                            <i class="fas fa-<?php echo $casino['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                        </button>
                                    </form>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this casino? This cannot be undone!');">
                                        <input type="hidden" name="id" value="<?php echo $casino['id']; ?>">
                                        <button type="submit" name="delete_casino" class="btn btn-delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Add/Edit Tab -->
        <div id="<?php echo isset($_GET['edit']) ? 'edit' : 'add'; ?>-tab" class="tab-content <?php echo isset($_GET['edit']) ? 'active' : ''; ?>">
            <div class="form-container">
                <h2>
                    <i class="fas fa-<?php echo isset($_GET['edit']) ? 'edit' : 'plus-circle'; ?>"></i>
                    <?php echo isset($_GET['edit']) ? 'Edit Casino' : 'Add New Casino'; ?>
                </h2>
                
                                <form method="POST" id="casinoForm">
                    <?php if(isset($_GET['edit'])): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_casino['id']; ?>">
                    <?php endif; ?>
                    
                    <!-- Casino Basic Information -->
                    <div class="form-section">
                        <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Casino Name *</label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="<?php echo isset($edit_casino['name']) ? htmlspecialchars($edit_casino['name']) : ''; ?>" 
                                       placeholder="e.g., 499bet.com" 
                                       required>
                                <small>Display name of the casino</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="rating">Rating (1-5) *</label>
                                <select id="rating" name="rating" class="rating-select" required>
                                    <?php for($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?php echo $i; ?>" 
                                        <?php echo (isset($edit_casino['rating']) && $edit_casino['rating'] == $i) ? 'selected' : ''; ?>>
                                        <span class="stars"><?php echo str_repeat('★', $i) . str_repeat('☆', 5 - $i); ?></span>
                                        <?php echo $i; ?> Stars
                                    </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Casino Media -->
                    <div class="form-section">
                        <h3><i class="fas fa-images"></i> Media & Links</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="logo_url">Logo URL *</label>
                                <div class="url-input-group">
                                    <input type="url" 
                                           id="logo_url" 
                                           name="logo_url" 
                                           value="<?php echo isset($edit_casino['logo_url']) ? htmlspecialchars($edit_casino['logo_url']) : ''; ?>" 
                                           placeholder="https://example.com/logo.png" 
                                           required>
                                    <button type="button" class="preview-btn" data-target="logo_preview">
                                        <i class="fas fa-eye"></i> Preview
                                    </button>
                                </div>
                                <div class="image-preview" id="logo_preview"></div>
                                <small>URL to casino logo (PNG format recommended, 300x100px)</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="image_url">Banner Image URL *</label>
                                <div class="url-input-group">
                                    <input type="url" 
                                           id="image_url" 
                                           name="image_url" 
                                           value="<?php echo isset($edit_casino['image_url']) ? htmlspecialchars($edit_casino['image_url']) : ''; ?>" 
                                           placeholder="https://example.com/banner.jpg" 
                                           required>
                                    <button type="button" class="preview-btn" data-target="banner_preview">
                                        <i class="fas fa-eye"></i> Preview
                                    </button>
                                </div>
                                <div class="image-preview" id="banner_preview"></div>
                                <small>URL to main banner image (JPG format, 800x400px recommended)</small>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="referral_link">Referral Link *</label>
                            <input type="url" 
                                   id="referral_link" 
                                   name="referral_link" 
                                   value="<?php echo isset($edit_casino['referral_link']) ? htmlspecialchars($edit_casino['referral_link']) : ''; ?>" 
                                   placeholder="https://example.com/ref/yourlink" 
                                   required>
                            <small>Your affiliate/referral link (will open in new tab)</small>
                        </div>
                    </div>
                    
                    <!-- Bonus & Categories -->
                    <div class="form-section">
                        <h3><i class="fas fa-gift"></i> Bonus & Categories</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="bonus_text">Bonus Text *</label>
                                <input type="text" 
                                       id="bonus_text" 
                                       name="bonus_text" 
                                       value="<?php echo isset($edit_casino['bonus_text']) ? htmlspecialchars($edit_casino['bonus_text']) : ''; ?>" 
                                       placeholder="e.g., 100% Bonus up to 10,000৳" 
                                       required>
                                <small>Main bonus offer displayed on card</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="categories">Categories *</label>
                                <div class="multi-select-container">
                                    <select id="categories" name="categories[]" class="multi-select" multiple required>
                                        <option value="New-Lunched" <?php echo (isset($edit_casino['categories']) && strpos($edit_casino['categories'], 'New-Lunched') !== false) ? 'selected' : ''; ?>>New Launched</option>
                                        <option value="Best-Bonus" <?php echo (isset($edit_casino['categories']) && strpos($edit_casino['categories'], 'Best-Bonus') !== false) ? 'selected' : ''; ?>>Best Bonus</option>
                                        <option value="Sports-Betting" <?php echo (isset($edit_casino['categories']) && strpos($edit_casino['categories'], 'Sports-Betting') !== false) ? 'selected' : ''; ?>>Sports Betting</option>
                                        <option value="Live-Casino" <?php echo (isset($edit_casino['categories']) && strpos($edit_casino['categories'], 'Live-Casino') !== false) ? 'selected' : ''; ?>>Live Casino</option>
                                    </select>
                                    <div class="selected-tags" id="selectedTags"></div>
                                </div>
                                <small>Select multiple categories (Ctrl+Click or Cmd+Click). First category determines ribbon color.</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Casino Features -->
                    <div class="form-section">
                        <h3><i class="fas fa-star"></i> Casino Features</h3>
                        
                        <div class="form-group">
                            <label for="others_offer">Features List * (one per line)</label>
                            <div class="textarea-wrapper">
                                <textarea 
                                    id="others_offer" 
                                    name="others_offer" 
                                    rows="5" 
                                    placeholder="Welcome Bonus: 100%
Min Deposit: 100৳
Withdrawal: Instant
Sports: 1000+ Events
License: Curacao
Support: 24/7 Live Chat" 
                                    required><?php echo isset($edit_casino['others_offer']) ? htmlspecialchars($edit_casino['others_offer']) : ''; ?></textarea>
                                <div class="textarea-info">
                                    <span>Press Enter for new line</span>
                                    <span class="char-count">Characters: <span id="charCount">0</span></span>
                                </div>
                            </div>
                            <small>Each feature will appear as a bullet point on the casino card</small>
                        </div>
                    </div>
                    
                    <!-- Payment Methods -->
                    <div class="form-section">
                        <h3><i class="fas fa-credit-card"></i> Payment Methods</h3>
                        
                        <div class="form-group">
                            <label for="payment_methods">Payment Methods *</label>
                            <div class="payment-methods-grid">
                                <?php 
                                $paymentMethods = ['bkash', 'Nagad', 'Rocket', 'upay'];
                                $selectedMethods = isset($edit_casino['payment_methods']) ? explode(',', $edit_casino['payment_methods']) : ['bkash', 'Nagad', 'Rocket', 'upay'];
                                ?>
                                <div class="payment-checkboxes">
                                    <?php foreach($paymentMethods as $method): ?>
                                    <label class="payment-checkbox">
                                        <input type="checkbox" 
                                               name="payment_methods[]" 
                                               value="<?php echo $method; ?>"
                                               <?php echo in_array($method, $selectedMethods) ? 'checked' : ''; ?>>
                                        <span class="checkmark"></span>
                                        <span class="payment-name"><?php echo $method; ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <small>Selected payment methods will show as icons</small>
                        </div>
                    </div>
                    
                    <!-- Advanced Settings (Only for Edit) -->
                    <?php if(isset($_GET['edit'])): ?>
                    <div class="form-section">
                        <h3><i class="fas fa-cog"></i> Advanced Settings</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="sort_order">Display Order</label>
                                <div class="range-slider">
                                    <input type="range" 
                                           id="sort_order" 
                                           name="sort_order" 
                                           min="0" 
                                           max="100" 
                                           value="<?php echo isset($edit_casino['sort_order']) ? $edit_casino['sort_order'] : '0'; ?>"
                                           class="range-input">
                                    <div class="range-value">
                                        <span id="orderValue"><?php echo isset($edit_casino['sort_order']) ? $edit_casino['sort_order'] : '0'; ?></span>
                                        <small>(0 = first position)</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Status</label>
                                <div class="status-toggle">
                                    <label class="switch">
                                        <input type="checkbox" 
                                               name="is_active" 
                                               value="1" 
                                               <?php echo (isset($edit_casino['is_active']) && $edit_casino['is_active']) ? 'checked' : ''; ?>>
                                        <span class="slider round"></span>
                                    </label>
                                    <span class="status-label">
                                        <span class="status-text"><?php echo (isset($edit_casino['is_active']) && $edit_casino['is_active']) ? 'Active' : 'Inactive'; ?></span>
                                        <small>Show/Hide on website</small>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="submit" 
                                name="<?php echo isset($_GET['edit']) ? 'update_casino' : 'add_casino'; ?>" 
                                class="btn btn-success btn-lg">
                            <i class="fas fa-<?php echo isset($_GET['edit']) ? 'save' : 'plus-circle'; ?>"></i>
                            <?php echo isset($_GET['edit']) ? 'Update Casino' : 'Add New Casino'; ?>
                        </button>
                        
                        <?php if(isset($_GET['edit'])): ?>
                        <a href="manage-casinos.php" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <?php else: ?>
                        <button type="reset" class="btn btn-outline">
                            <i class="fas fa-redo"></i> Reset Form
                        </button>
                        <?php endif; ?>
                        
                        <a href="manage-casinos.php" class="btn btn-link">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </form>
                
                <!-- Preview Section -->
                <div class="casino-preview">
                    <div class="preview-title">
                        <i class="fas fa-eye"></i> Live Preview
                    </div>
                    <div class="preview-card" id="casinoPreview">
                        <div style="color: #64748b; font-style: italic;">
                            Preview will appear here as you fill the form...
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="admin-footer">
            <p>© <?php echo date('Y'); ?> SlotBd Casino Guide. Admin Panel v2.0</p>
            <p>Logged in as: <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?> • 
               Last login: <?php echo date('Y-m-d H:i:s', $_SESSION['login_time'] ?? time()); ?></p>
        </footer>
    </div>
    
    <!-- JavaScript -->
    <script src="admin-script.js"></script>
    <script>
        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchCasinos');
            if(searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const rows = document.querySelectorAll('#casinosTable tbody tr');
                    
                    rows.forEach(row => {
                        const searchText = row.getAttribute('data-search') || '';
                        if(searchText.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
            
            // Preview generator
            const formInputs = document.querySelectorAll('#casinoForm input, #casinoForm textarea, #casinoForm select');
            formInputs.forEach(input => {
                input.addEventListener('input', updatePreview);
                input.addEventListener('change', updatePreview);
            });
            
            function updatePreview() {
                const preview = document.getElementById('casinoPreview');
                if(!preview) return;
                
                const name = document.getElementById('name')?.value || 'Casino Name';
                const logoUrl = document.getElementById('logo_url')?.value;
                const bonusText = document.getElementById('bonus_text')?.value || 'Bonus Text';
                const categories = document.getElementById('categories')?.value || 'Category';
                const othersOffer = document.getElementById('others_offer')?.value || '';
                
                // Get ribbon color based on first category
                const firstCategory = categories.split(',')[0]?.trim() || 'Best Bonus';
                const ribbonColors = {
                    'Best Bonus': '#f43f5e',
                    'Fast Payout': '#3b82f6',
                    'Live Casino': '#10b981',
                    'Sports Betting': '#f59e0b',
                    'New Launched': '#8b5cf6',
                    'TOP RATED': '#f43f5e',
                    'TRENDING': '#f59e0b',
                    'EXCLUSIVE': '#8b5cf6',
                    'POPULAR': '#ec4899'
                };
                const ribbonColor = ribbonColors[firstCategory] || '#f43f5e';
                const ribbonText = firstCategory.toUpperCase();
                
                // Generate features list
                let featuresHtml = '';
                const features = othersOffer.split('\n').filter(f => f.trim());
                if(features.length > 0) {
                    featuresHtml = '<ul style="list-style: none; padding: 0; margin: 15px 0;">';
                    features.slice(0, 5).forEach(feature => {
                        featuresHtml += `<li style="margin-bottom: 5px; color: #64748b; font-size: 13px;">
                            <i class="fas fa-check-circle" style="color: #10b981; margin-right: 5px;"></i>
                            ${feature.trim()}
                        </li>`;
                    });
                    featuresHtml += '</ul>';
                }
                
                preview.innerHTML = `
                    <div style="margin-bottom: 15px; text-align: center;">
                        ${logoUrl ? `<img src="${logoUrl}" alt="${name}" style="max-width: 150px; max-height: 50px; margin-bottom: 10px;">` : ''}
                        <h3 style="margin: 10px 0; color: #334155;">${name}</h3>
                    </div>
                    <div style="background: linear-gradient(90deg, rgba(37, 99, 235, 0.1), rgba(124, 58, 237, 0.1)); 
                         padding: 10px; border-radius: 8px; margin-bottom: 15px; border: 2px dashed #2563eb;">
                        <i class="fas fa-gift" style="color: #2563eb;"></i>
                        <span style="font-weight: bold; color: #1e293b;">${bonusText}</span>
                    </div>
                    ${featuresHtml}
                    <div style="color: #64748b; font-size: 12px; margin-top: 15px; padding-top: 10px; border-top: 1px solid #e2e8f0;">
                        <strong>Ribbon:</strong> <span style="color: ${ribbonColor}; font-weight: bold;">${ribbonText}</span> | 
                        <strong>Categories:</strong> ${categories}
                    </div>
                `;
            }
            
            // Initial preview
            updatePreview();
            
            // Tab switching
            const urlParams = new URLSearchParams(window.location.search);
            const editId = urlParams.get('edit');
            if(editId) {
                document.querySelector('[data-tab="list"]').classList.remove('active');
                document.querySelector('#list-tab').classList.remove('active');
                document.querySelector('[data-tab="edit"]').classList.add('active');
                document.querySelector('#edit-tab').classList.add('active');
            }
        });
    // ============ ENHANCED FORM FUNCTIONALITY ============
    
    // Image Preview
    document.querySelectorAll('.preview-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const inputId = this.parentNode.querySelector('input').id;
            const url = document.getElementById(inputId).value.trim();
            const preview = document.getElementById(targetId);
            
            if (url && (url.endsWith('.jpg') || url.endsWith('.png') || url.endsWith('.jpeg'))) {
                preview.innerHTML = `<img src="${url}" alt="Preview" onerror="this.style.display='none'">`;
                preview.style.display = 'block';
                
                // Auto-hide after 10 seconds
                setTimeout(() => {
                    preview.style.display = 'none';
                }, 10000);
            } else {
                preview.innerHTML = '<span style="color: #ef4444;">Invalid image URL</span>';
                preview.style.display = 'block';
            }
        });
    });
    
    // Multi-select categories with tags
    const categorySelect = document.getElementById('categories');
    const selectedTags = document.getElementById('selectedTags');
    
    function updateSelectedTags() {
        selectedTags.innerHTML = '';
        Array.from(categorySelect.selectedOptions).forEach(option => {
            const tag = document.createElement('div');
            tag.className = 'selected-tag';
            tag.innerHTML = `
                ${option.text}
                <i class="fas fa-times" onclick="removeCategory('${option.value}')"></i>
            `;
            selectedTags.appendChild(tag);
        });
    }
    
    window.removeCategory = function(value) {
        Array.from(categorySelect.options).forEach(option => {
            if (option.value === value) {
                option.selected = false;
            }
        });
        updateSelectedTags();
    };
    
    if (categorySelect) {
        categorySelect.addEventListener('change', updateSelectedTags);
        // Initial update
        updateSelectedTags();
        
        // Make it behave like a nice dropdown
        categorySelect.style.display = 'none';
        const customSelect = document.createElement('div');
        customSelect.className = 'custom-multi-select';
        customSelect.innerHTML = `
            <div class="select-header">
                <span>Select Categories</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="select-options" style="display: none;">
                ${Array.from(categorySelect.options).map(option => `
                    <div class="select-option" data-value="${option.value}">
                        <input type="checkbox" id="cat_${option.value}" ${option.selected ? 'checked' : ''}>
                        <label for="cat_${option.value}">${option.text}</label>
                    </div>
                `).join('')}
            </div>
        `;
        
        categorySelect.parentNode.insertBefore(customSelect, categorySelect);
        
        // Toggle dropdown
        customSelect.querySelector('.select-header').addEventListener('click', function() {
            const options = this.nextElementSibling;
            options.style.display = options.style.display === 'none' ? 'block' : 'none';
            this.querySelector('i').classList.toggle('fa-chevron-up');
            this.querySelector('i').classList.toggle('fa-chevron-down');
        });
        
        // Handle option clicks
        customSelect.querySelectorAll('.select-option input').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const value = this.closest('.select-option').getAttribute('data-value');
                const option = Array.from(categorySelect.options).find(opt => opt.value === value);
                if (option) {
                    option.selected = this.checked;
                    updateSelectedTags();
                }
            });
        });
    }
    
    // Character counter for textarea
    const textarea = document.getElementById('others_offer');
    const charCount = document.getElementById('charCount');
    
    if (textarea && charCount) {
        function updateCharCount() {
            const count = textarea.value.length;
            charCount.textContent = count;
            
            if (count > 500) {
                charCount.style.color = '#ef4444';
            } else if (count > 300) {
                charCount.style.color = '#f59e0b';
            } else {
                charCount.style.color = '#10b981';
            }
        }
        
        textarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count
    }
    
    // Range slider value display
    const rangeInput = document.querySelector('.range-input');
    const orderValue = document.getElementById('orderValue');
    
    if (rangeInput && orderValue) {
        rangeInput.addEventListener('input', function() {
            orderValue.textContent = this.value;
        });
    }
    
    // Status toggle text
    const statusToggle = document.querySelector('.switch input');
    const statusText = document.querySelector('.status-text');
    
    if (statusToggle && statusText) {
        statusToggle.addEventListener('change', function() {
            statusText.textContent = this.checked ? 'Active' : 'Inactive';
        });
    }
    
    // Payment methods - convert to comma separated string on submit
    document.getElementById('casinoForm').addEventListener('submit', function(e) {
        // Convert payment checkboxes to comma separated string
        const paymentCheckboxes = document.querySelectorAll('input[name="payment_methods[]"]:checked');
        const paymentValues = Array.from(paymentCheckboxes).map(cb => cb.value);
        
        // Create hidden input for payment methods
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'payment_methods';
        hiddenInput.value = paymentValues.join(',');
        this.appendChild(hiddenInput);
        
        // Convert categories array to comma separated string
        const categorySelect = document.getElementById('categories');
        if (categorySelect) {
            const selectedCategories = Array.from(categorySelect.selectedOptions).map(opt => opt.value);
            const categoriesInput = document.createElement('input');
            categoriesInput.type = 'hidden';
            categoriesInput.name = 'categories';
            categoriesInput.value = selectedCategories.join(',');
            this.appendChild(categoriesInput);
        }
        
        // Form will submit normally now
    });
    
    // Form validation
    const form = document.getElementById('casinoForm');
    form.addEventListener('submit', function(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.style.borderColor = '#ef4444';
                
                // Add shake animation
                field.classList.add('shake');
                setTimeout(() => {
                    field.classList.remove('shake');
                }, 500);
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields marked with *');
        }
    });

    </script>
</body>
</html>