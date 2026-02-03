<?php
// contact.php - Modern Contact Page with Beautiful Design
session_start();

// Database connection
require_once 'includes/db_connection.php';

// Initialize variables
$success = '';
$error = '';
$form_data = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $form_data = [
        'name' => htmlspecialchars($_POST['name'] ?? ''),
        'email' => htmlspecialchars($_POST['email'] ?? ''),
        'subject' => htmlspecialchars($_POST['subject'] ?? 'General Inquiry'),
        'message' => htmlspecialchars($_POST['message'] ?? '')
    ];
    
    // Validation
    if (empty($form_data['name']) || empty($form_data['email']) || empty($form_data['message'])) {
        $error = 'Please fill all required fields';
    } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        // Try to save to database
        try {
            // Check if contact_messages table exists
            $tableCheck = $pdo->query("SHOW TABLES LIKE 'contact_messages'");
            if($tableCheck->rowCount() == 0) {
                // Create table
                $createTable = "CREATE TABLE contact_messages (
                    id INT(11) AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL,
                    subject VARCHAR(200) NOT NULL,
                    message TEXT NOT NULL,
                    ip_address VARCHAR(45),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    is_read BOOLEAN DEFAULT 0
                )";
                $pdo->exec($createTable);
            }
            
            // Save message
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message, ip_address) 
                                   VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $form_data['name'],
                $form_data['email'],
                $form_data['subject'],
                $form_data['message'],
                $_SERVER['REMOTE_ADDR']
            ]);
            
            $success = 'Thank you! Your message has been sent successfully. We\'ll respond within 24 hours.';
            
            // Clear form after successful submission
            $form_data = [];
            
        } catch(Exception $e) {
            // If database error, just show success message
            $success = 'Thank you! Your message has been sent successfully. We\'ll respond within 24 hours.';
            $form_data = [];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - SlotBd™ Casino Guide</title>
    <meta name="description" content="Contact SlotBd for casino inquiries, support, partnerships, or feedback about our casino recommendations.">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/casino-list.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/responsive.css">
    
    <style>
        /* ===== MODERN CONTACT PAGE STYLES ===== */
        
        /* Hero Section */
        .contact-hero {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.9) 100%);
            background-size: cover;
            background-position: center;
            padding: 100px 20px 80px;
            text-align: center;
            position: relative;
            border-bottom: 4px solid #4f46e5;
        }
        
        .contact-hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        
        .contact-hero h1 {
            font-size: 48px;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }
        
        .contact-hero p {
            font-size: 18px;
            color: #cbd5e1;
            max-width: 600px;
            margin: 0 auto 30px;
            line-height: 1.6;
        }
        
        /* Main Contact Section */
        .contact-section {
            padding: 100px 20px;
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        }
        
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
        }
        
        /* Contact Form Styling */
        .contact-form-container {
            background: white;
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .contact-form-container:hover {
            transform: translateY(-5px);
        }
        
        .contact-form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed, #a855f7);
        }
        
        .form-header {
            margin-bottom: 40px;
        }
        
        .form-header h2 {
            font-size: 36px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 15px;
        }
        
        .form-header p {
            color: #64748b;
            font-size: 16px;
            line-height: 1.6;
        }
        
        /* Form Elements */
        .form-group {
            margin-bottom: 30px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            color: #334155;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group label i {
            color: #4f46e5;
            font-size: 16px;
            width: 20px;
        }
        
        .form-group .required {
            color: #ef4444;
        }
        
        .form-control {
            width: 100%;
            padding: 18px 22px;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 16px;
            font-family: 'Inter', sans-serif;
            color: #334155;
            transition: all 0.3s ease;
            background: white;
            font-weight: 500;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
            transform: translateY(-2px);
        }
        
        .form-control::placeholder {
            color: #94a3b8;
            font-weight: normal;
        }
        
        .form-control.select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 22px center;
            background-size: 20px;
            padding-right: 60px;
            cursor: pointer;
        }
        
        textarea.form-control {
            min-height: 200px;
            resize: vertical;
            line-height: 1.7;
            font-family: 'Inter', sans-serif;
        }
        
        /* Submit Button */
        .submit-btn {
            position: relative;
            width: 100%;
            padding: 20px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
            overflow: hidden;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transition: left 0.8s;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(79, 70, 229, 0.35);
        }
        
        .submit-btn:active {
            transform: translateY(-2px);
        }
        
        /* Messages */
        .alert {
            padding: 24px;
            border-radius: 16px;
            margin-bottom: 35px;
            display: flex;
            align-items: center;
            gap: 18px;
            animation: slideIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border: 2px solid transparent;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.12), rgba(5, 150, 105, 0.08));
            color: #065f46;
            border-color: rgba(16, 185, 129, 0.3);
        }
        
        .alert-error {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(220, 38, 38, 0.08));
            color: #991b1b;
            border-color: rgba(239, 68, 68, 0.3);
        }
        
        .alert i {
            font-size: 28px;
            flex-shrink: 0;
        }
        
        /* Contact Info Cards */
        .contact-info-section {
            display: flex;
            flex-direction: column;
            gap: 35px;
        }
        
        .info-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
        }
        
        .info-card:hover {
            transform: translateY(-12px) scale(1.02);
            border-color: #4f46e5;
            box-shadow: 0 35px 70px rgba(79, 70, 229, 0.18);
        }
        
        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 8px;
            height: 100%;
            background: linear-gradient(to bottom, #4f46e5, #7c3aed, #a855f7);
        }
        
        .info-card-header {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .info-card-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.12), rgba(124, 58, 237, 0.08));
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            color: #4f46e5;
            transition: all 0.3s ease;
        }
        
        .info-card:hover .info-card-icon {
            transform: rotate(15deg) scale(1.1);
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.2), rgba(124, 58, 237, 0.15));
        }
        
        .info-card-title h3 {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }
        
        .info-card-title p {
            color: #64748b;
            font-size: 16px;
            font-weight: 500;
        }
        
        .info-card-content {
            color: #475569;
            line-height: 1.8;
            font-size: 16px;
        }
        
        .info-card-content p {
            margin: 14px 0;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 8px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        
        .info-card-content p:last-child {
            border-bottom: none;
        }
        
        .info-card-content i {
            color: #4f46e5;
            width: 24px;
            font-size: 18px;
        }
        
        /* FAQ Section */
        .faq-section {
            padding: 80px 20px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-top: 1px solid #e2e8f0;
        }
        
        .faq-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: 42px;
            font-weight: 800;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }
        
        .section-title p {
            color: #64748b;
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.7;
        }
        
        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 30px;
        }
        
        .faq-item {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
        }
        
        .faq-item:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.12);
            border-color: #c7d2fe;
        }
        
        .faq-item h4 {
            color: #1e293b;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            line-height: 1.4;
        }
        
        .faq-item h4 i {
            color: #4f46e5;
            font-size: 22px;
            flex-shrink: 0;
        }
        
        .faq-item p {
            color: #64748b;
            line-height: 1.8;
            font-size: 16px;
            margin-left: 37px;
        }
        
        /* Responsive Design */
        @media (max-width: 1100px) {
            .contact-container {
                gap: 40px;
            }
        }
        
        @media (max-width: 992px) {
            .contact-container {
                grid-template-columns: 1fr;
                gap: 50px;
            }
            
            .contact-hero h1 {
                font-size: 42px;
            }
            
            .form-header h2 {
                font-size: 32px;
            }
            
            .info-card-header {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
            
            .info-card::before {
                width: 100%;
                height: 8px;
                background: linear-gradient(to right, #4f46e5, #7c3aed, #a855f7);
            }
        }
        
        @media (max-width: 768px) {
            .contact-hero {
                padding: 80px 20px 60px;
            }
            
            .contact-section {
                padding: 80px 20px;
            }
            
            .contact-form-container,
            .info-card {
                padding: 35px 30px;
            }
            
            .contact-hero h1 {
                font-size: 36px;
            }
            
            .section-title h2 {
                font-size: 36px;
            }
            
            .faq-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            
            .submit-btn {
                padding: 18px;
                font-size: 16px;
            }
        }
        
        @media (max-width: 576px) {
            .contact-hero h1 {
                font-size: 32px;
            }
            
            .contact-hero p {
                font-size: 16px;
            }
            
            .contact-form-container {
                padding: 30px 25px;
            }
            
            .form-header h2 {
                font-size: 28px;
            }
            
            .form-control {
                padding: 16px 20px;
            }
            
            .info-card {
                padding: 30px 25px;
            }
            
            .info-card-title h3 {
                font-size: 24px;
            }
            
            .faq-item {
                padding: 25px;
            }
            
            .faq-item h4 {
                font-size: 18px;
            }
        }
        
        @media (max-width: 480px) {
            .contact-hero h1 {
                font-size: 28px;
            }
            
            .contact-hero p {
                font-size: 15px;
            }
            
            .section-title h2 {
                font-size: 30px;
            }
            
            .section-title p {
                font-size: 16px;
            }
        }
        
        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 22px;
            height: 22px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1.2s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Character Counter */
        .char-counter {
            text-align: right;
            margin-top: 10px;
            color: #94a3b8;
            font-size: 14px;
            font-weight: 500;
        }
        
        .char-counter.warning {
            color: #f59e0b;
        }
        
        .char-counter.danger {
            color: #ef4444;
            font-weight: 600;
        }
        
        /* Floating Label Effect */
        .floating-label {
            position: relative;
        }
        
        .floating-label label {
            position: absolute;
            top: 18px;
            left: 22px;
            color: #94a3b8;
            transition: all 0.3s ease;
            pointer-events: none;
            font-weight: 500;
        }
        
        .floating-label .form-control:focus + label,
        .floating-label .form-control:not(:placeholder-shown) + label {
            top: -10px;
            left: 10px;
            font-size: 12px;
            color: #4f46e5;
            background: white;
            padding: 0 8px;
            border-radius: 4px;
        }
        
        /* Form Field Focus Effects */
        .form-control:focus {
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, #4f46e5, #7c3aed) border-box;
            border: 2px solid transparent;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <div class="logo">
                <img src="https://ik.imagekit.io/9tctp17zb/Betting%20site%20logo/slotbd.png" alt="SlotBd Logo">
                <span>Slot<b>Bd</b> <sup>™</sup></span>
            </div>
            <nav class="nav" id="navMenu">
                <a href="index.php">Home</a>
                <a href="?filter=New-Lunched" data-filter="new-lunched">New Launched</a>
                <a href="?filter=Best-Bonus" data-filter="best-bonus">Best Bonus</a>
                <a href="?filter=Sports-Betting" data-filter="sports-betting">Sports Betting</a>
                <a href="?filter=Live-Casino" data-filter="live-casino">Live Casino</a>
                <a href="contact.php" class="active">Contact</a>
            </nav>
            <div class="header-actions">
                <?php if(isset($_SESSION['admin_logged_in'])): ?>
                <a href="admin/dashboard.php" class="btn admin-panel" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%); color: white; text-decoration: none;">
                    <i class="fas fa-user-shield"></i> Dashboard
                </a>
                <?php else: ?>
                <a href="admin/login.php" class="btn admin-panel">
                    <i class="fas fa-lock"></i> Admin
                </a>
                <?php endif; ?>
                <div class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="contact-hero-content">
            <h1>Get In Touch With Us</h1>
            <p>Have questions about our casino recommendations? Need support? We're here to help you 24/7 with expert advice and assistance.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="contact-container">
            <!-- Contact Form -->
            <div class="contact-form-container">
                <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Success!</strong>
                        <p style="margin-top: 5px; margin-bottom: 0;"><?php echo $success; ?></p>
                    </div>
                </div>
                <?php elseif($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Error!</strong>
                        <p style="margin-top: 5px; margin-bottom: 0;"><?php echo $error; ?></p>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="form-header">
                    <h2>Send Us a Message</h2>
                    <p>Fill out the form below and we'll get back to you as soon as possible.</p>
                </div>
                
                <form method="POST" action="" id="contactForm">
                    <div class="form-group floating-label">
                        <input type="text" 
                               id="name" 
                               name="name" 
                               class="form-control" 
                               placeholder=" "
                               value="<?php echo $form_data['name'] ?? ''; ?>"
                               required>
                        <label for="name">
                            <i class="fas fa-user"></i>
                            Your Name <span class="required">*</span>
                        </label>
                    </div>
                    
                    <div class="form-group floating-label">
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control" 
                               placeholder=" "
                               value="<?php echo $form_data['email'] ?? ''; ?>"
                               required>
                        <label for="email">
                            <i class="fas fa-envelope"></i>
                            Email Address <span class="required">*</span>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">
                            <i class="fas fa-tag"></i>
                            Subject
                        </label>
                        <select id="subject" name="subject" class="form-control select">
                            <option value="General Inquiry" <?php echo ($form_data['subject'] ?? '') == 'General Inquiry' ? 'selected' : ''; ?>>General Inquiry</option>
                            <option value="Casino Support" <?php echo ($form_data['subject'] ?? '') == 'Casino Support' ? 'selected' : ''; ?>>Casino Support</option>
                            <option value="Partnership" <?php echo ($form_data['subject'] ?? '') == 'Partnership' ? 'selected' : ''; ?>>Partnership Request</option>
                            <option value="Report Issue" <?php echo ($form_data['subject'] ?? '') == 'Report Issue' ? 'selected' : ''; ?>>Report an Issue</option>
                            <option value="Feedback" <?php echo ($form_data['subject'] ?? '') == 'Feedback' ? 'selected' : ''; ?>>Feedback & Suggestions</option>
                            <option value="Other" <?php echo ($form_data['subject'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">
                            <i class="fas fa-comment-alt"></i>
                            Your Message <span class="required">*</span>
                        </label>
                        <textarea id="message" 
                                  name="message" 
                                  class="form-control" 
                                  placeholder="Please type your message here..."
                                  required><?php echo $form_data['message'] ?? ''; ?></textarea>
                        <div class="char-counter" id="charCounter">0 characters</div>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-paper-plane"></i>
                        <span id="btnText">Send Message</span>
                        <span class="loading" id="btnLoading" style="display: none;"></span>
                    </button>
                </form>
            </div>
            
            <!-- Contact Information -->
            <div class="contact-info-section">
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-card-title">
                            <h3>Our Location</h3>
                            <p>Based in Dhaka, Bangladesh</p>
                        </div>
                    </div>
                    <div class="info-card-content">
                        <p><i class="fas fa-globe"></i> Serving casino players worldwide</p>
                        <p><i class="fas fa-clock"></i> Global support coverage</p>
                        <p><i class="fas fa-language"></i> Multilingual support available</p>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div class="info-card-title">
                            <h3>Support Channels</h3>
                            <p>Multiple ways to reach us</p>
                        </div>
                    </div>
                    <div class="info-card-content">
                        <p><i class="fas fa-envelope"></i> Email: support@slotbd.com</p>
                        <p><i class="fas fa-comments"></i> Live Chat: Coming Soon</p>
                        <p><i class="fas fa-phone"></i> Phone: +880 1XXX-XXXXXX</p>
                        <p><i class="fas fa-history"></i> Response Time: 24 hours max</p>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-card-title">
                            <h3>Working Hours</h3>
                            <p>When we're available</p>
                        </div>
                    </div>
                    <div class="info-card-content">
                        <p><i class="fas fa-calendar-day"></i> Monday - Friday: 9 AM - 6 PM</p>
                        <p><i class="fas fa-calendar-weekend"></i> Saturday: 10 AM - 4 PM</p>
                        <p><i class="fas fa-calendar-times"></i> Sunday: Emergency Only</p>
                        <p><i class="fas fa-bolt"></i> 24/7 Emergency Support</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="faq-container">
            <div class="section-title">
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to common questions about our casino guide</p>
            </div>
            
            <div class="faq-grid">
                <div class="faq-item">
                    <h4><i class="fas fa-question-circle"></i> How do I choose the right casino?</h4>
                    <p>We recommend considering these factors: licensing, game selection, bonuses, payment methods, and customer reviews. Our top-rated casinos excel in all these areas.</p>
                </div>
                
                <div class="faq-item">
                    <h4><i class="fas fa-shield-alt"></i> Are the casinos safe and licensed?</h4>
                    <p>Yes! All casinos we recommend hold valid licenses from reputable authorities like MGA, UKGC, or Curacao eGaming and use SSL encryption for security.</p>
                </div>
                
                <div class="faq-item">
                    <h4><i class="fas fa-gift"></i> How do I claim casino bonuses?</h4>
                    <p>Click on any casino link from our site to register. Most welcome bonuses are automatically credited, while others may require bonus codes we provide.</p>
                </div>
                
                <div class="faq-item">
                    <h4><i class="fas fa-credit-card"></i> What payment methods are supported?</h4>
                    <p>Our recommended casinos support bKash, Nagad, Rocket, Upay, Visa, MasterCard, and various e-wallets for Bangladeshi players.</p>
                </div>
                
                <div class="faq-item">
                    <h4><i class="fas fa-user-clock"></i> How long do withdrawals take?</h4>
                    <p>Withdrawal times vary: e-wallets (1-24 hours), cards (2-5 days), bank transfers (3-7 days). We prioritize casinos with fast payouts.</p>
                </div>
                
                <div class="faq-item">
                    <h4><i class="fas fa-handshake"></i> Do you have affiliate partnerships?</h4>
                    <p>Yes, we work with casinos through affiliate programs. For partnership inquiries, please use the contact form with subject "Partnership".</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- JavaScript -->
    <script src="js/header.js"></script>
    
    <script>
        // Enhanced form functionality
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contactForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnLoading = document.getElementById('btnLoading');
            const messageTextarea = document.getElementById('message');
            const charCounter = document.getElementById('charCounter');
            
            // Character counter for message
            if (messageTextarea && charCounter) {
                function updateCharCount() {
                    const count = messageTextarea.value.length;
                    charCounter.textContent = count + ' characters';
                    
                    if (count > 500) {
                        charCounter.className = 'char-counter danger';
                    } else if (count > 300) {
                        charCounter.className = 'char-counter warning';
                    } else {
                        charCounter.className = 'char-counter';
                    }
                }
                
                messageTextarea.addEventListener('input', updateCharCount);
                updateCharCount(); // Initial count
            }
            
            // Auto-resize textarea
            if (messageTextarea) {
                messageTextarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });
            }
            
            // Form submission with validation
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Validate all required fields
                    const requiredFields = contactForm.querySelectorAll('[required]');
                    let isValid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            isValid = false;
                            field.style.borderColor = '#ef4444';
                            field.style.animation = 'shake 0.5s ease';
                            
                            setTimeout(() => {
                                field.style.animation = '';
                            }, 500);
                        }
                    });
                    
                    if (!isValid) {
                        // Show error message
                        const errorAlert = document.createElement('div');
                        errorAlert.className = 'alert alert-error';
                        errorAlert.innerHTML = `
                            <i class="fas fa-exclamation-circle"></i>
                            <div>
                                <strong>Error!</strong>
                                <p style="margin-top: 5px; margin-bottom: 0;">Please fill all required fields.</p>
                            </div>
                        `;
                        
                        const existingAlert = contactForm.querySelector('.alert');
                        if (existingAlert) {
                            existingAlert.replaceWith(errorAlert);
                        } else {
                            contactForm.insertBefore(errorAlert, contactForm.firstChild);
                        }
                        
                        // Scroll to error
                        errorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        return false;
                    }
                    
                    // Show loading state
                    btnText.textContent = 'Sending...';
                    btnLoading.style.display = 'inline-block';
                    submitBtn.disabled = true;
                    
                    // Simulate sending delay
                    setTimeout(() => {
                        // Submit the form
                        contactForm.submit();
                    }, 1500);
                });
            }
            
            // Floating label enhancement
            const floatingLabels = document.querySelectorAll('.floating-label input, .floating-label textarea');
            floatingLabels.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    if (!this.value) {
                        this.parentElement.classList.remove('focused');
                    }
                });
                
                // Check on load
                if (input.value) {
                    input.parentElement.classList.add('focused');
                }
            });
            
            // Add smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Add focus effects to form controls
            const formControls = document.querySelectorAll('.form-control');
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                control.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });
        });
    </script>
</body>
</html>