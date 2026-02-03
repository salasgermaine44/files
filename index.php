<?php
// index.php - Main Casino Website
session_start();

// Database configuration
$db_host = 'sql308.ezyro.com';
$db_name = 'ezyro_40881363_Slotbd';
$db_user = 'ezyro_40881363';
$db_pass = 'a782704c';

// Create database connection
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    $pdo = null;
}

// Function to get casinos from database
function getCasinos($pdo, $filter = 'all') {
    if (!$pdo) return [];
    
    if ($filter === 'all' || $filter === '') {
        $stmt = $pdo->prepare("SELECT * FROM casinos WHERE is_active = 1 ORDER BY sort_order, rating DESC");
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare("SELECT * FROM casinos WHERE categories LIKE ? AND is_active = 1 ORDER BY sort_order, rating DESC");
        $stmt->execute(["%$filter%"]);
    }
    return $stmt->fetchAll();
}

// Function to get categories from database
function getCategories($pdo) {
    if (!$pdo) return ['All', 'Best Bonus', 'Sports Betting', 'Live Casino', 'Fast Payout'];
    
    $stmt = $pdo->prepare("SELECT DISTINCT categories FROM casinos WHERE is_active = 1");
    $stmt->execute();
    $categories = ['All'];
    while($row = $stmt->fetch()) {
        $cats = explode(',', $row['categories']);
        foreach($cats as $cat) {
            $trimmed = trim($cat);
            if($trimmed && !in_array($trimmed, $categories)) {
                $categories[] = $trimmed;
            }
        }
    }
    return $categories;
}

// Function to get ribbon color based on category
function getRibbonColor($categories) {
    $catArray = explode(',', $categories);
    $firstCategory = trim($catArray[0]);
    
    $colorMap = [
        'TOP RATED' => '#f43f5e',
        'LIVE CASINO' => '#3b82f6',
        'SPORTS BETTING' => '#10b981',
        'TRENDING' => '#f59e0b',
        'EXCLUSIVE' => '#8b5cf6',
        'POPULAR' => '#ec4899',
        'Best Bonus' => '#f43f5e',
        'Fast Payout' => '#3b82f6',
        'Live Casino' => '#10b981',
        'Sports Betting' => '#f59e0b',
        'New Launched' => '#8b5cf6',
        'New-Lunched' => '#8b5cf6'
    ];
    
    return $colorMap[$firstCategory] ?? '#f43f5e';
}

// Function to get ribbon text based on category
function getRibbonText($categories) {
    $catArray = explode(',', $categories);
    $firstCategory = trim($catArray[0]);
    return strtoupper(str_replace('-', ' ', $firstCategory));
}

// Get filter from URL
$activeFilter = $_GET['filter'] ?? 'all';
$casinos = getCasinos($pdo, $activeFilter === 'all' ? 'all' : $activeFilter);
$categories = getCategories($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Online Casinos in Bangladesh - SlotBd™ Top Casino Reviews & Bonuses</title>
    <meta name="description" content="Discover the best online casinos in Bangladesh with expert reviews, exclusive bonuses, and secure gaming. Play slots, live casino, poker and more at trusted sites.">
    <meta name="keywords" content="online casino, casino games, slots, live casino, poker, sports betting, casino bonus, gambling, Bangladesh casino">
    <meta name="author" content="SlotBd">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/hero.css">
    <link rel="stylesheet" href="css/casino-list.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/responsive.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://ik.imagekit.io/9tctp17zb/Betting%20site%20logo/slotbd.png">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Best Online Casinos in Bangladesh - SlotBd™">
    <meta property="og:description" content="Discover the best online casinos in Bangladesh with expert reviews, exclusive bonuses, and secure gaming.">
    <meta property="og:image" content="https://ik.imagekit.io/9tctp17zb/Betting%20site%20logo/slotbd.png">
    <meta property="og:url" content="https://slot.unaux.com">
    <meta property="og:type" content="website">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Best Online Casinos in Bangladesh - SlotBd™">
    <meta name="twitter:description" content="Discover the best online casinos in Bangladesh with expert reviews, exclusive bonuses, and secure gaming.">
    <meta name="twitter:image" content="https://ik.imagekit.io/9tctp17zb/Betting%20site%20logo/slotbd.png">
    
    <style>
        /* Admin indicator */
        .admin-indicator {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            color: white;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 10px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        /* Loading indicator for casinos */
        .casino-loading {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
            background: #f8fafc;
            border-radius: 20px;
            margin: 30px 0;
        }
        
        /* Stats counter */
        .stats-counter {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        
        .stat-item {
            text-align: center;
            padding: 15px 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            min-width: 150px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: #4f46e5;
            display: block;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Scroll to top button */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            z-index: 1000;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
        }
        
        .scroll-top.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        .scroll-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(79, 70, 229, 0.4);
        }
        
        /* Animation for casino cards */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .product-card {
            animation: fadeInUp 0.6s ease forwards;
            animation-delay: calc(var(--index, 0) * 0.1s);
        }
        
        /* Updated filter buttons */
        .filter-options {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .filter-btn {
            padding: 10px 24px;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            color: #475569;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .filter-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(79, 70, 229, 0.1);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .filter-btn:hover::before {
            width: 200px;
            height: 200px;
        }
        
        .filter-btn:hover {
            border-color: #4f46e5;
            color: #4f46e5;
            transform: translateY(-2px);
        }
        
        .filter-btn.active {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-color: #4f46e5;
            color: white;
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
        }
        
        /* Enhanced section header */
        .section-header {
            position: relative;
            margin-bottom: 40px;
        }
        
        .section-header::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border-radius: 2px;
        }
        
        /* Updated casino card hover effect */
        .product-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .product-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border-color: #c7d2fe;
        }
        
        /* Payment icons animation */
        .payment-icons img {
            transition: all 0.3s ease;
        }
        
        .payment-icons img:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        
        /* Responsive improvements */
        @media (max-width: 768px) {
            .stats-counter {
                gap: 15px;
            }
            
            .stat-item {
                min-width: 120px;
                padding: 12px 20px;
            }
            
            .stat-number {
                font-size: 24px;
            }
            
            .filter-btn {
                padding: 8px 18px;
                font-size: 13px;
            }
            
            .scroll-top {
                bottom: 20px;
                right: 20px;
                width: 45px;
                height: 45px;
                font-size: 18px;
            }
        }
        
        /* Loading animation */
        .loader {
            display: inline-block;
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #4f46e5;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Notification badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            padding: 3px 6px;
            border-radius: 10px;
            font-weight: bold;
        }
        
        /* Featured badge for casinos */
        .featured-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: #0f172a;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.5px;
            z-index: 10;
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <!-- Logo -->
            <div class="logo">
                <img src="https://ik.imagekit.io/9tctp17zb/Betting%20site%20logo/slotbd.png" alt="SlotBd Logo">
                <span>Slot<b>Bd</b> <sup>™</sup></span>
                <?php if(isset($_SESSION['admin_logged_in'])): ?>
                <span class="admin-indicator">
                    <i class="fas fa-user-shield"></i> Admin
                </span>
                <?php endif; ?>
            </div>

            <!-- Navigation Menu -->
            <nav class="nav" id="navMenu">
                <a href="index.php" class="<?php echo $activeFilter === 'all' ? 'active' : ''; ?>">Home</a>
                <a href="?filter=New-Lunched" 
                   data-filter="new-lunched"
                   class="<?php echo $activeFilter === 'New-Lunched' ? 'active' : ''; ?>">
                   New Launched
                </a>
                <a href="?filter=Best-Bonus" 
                   data-filter="best-bonus"
                   class="<?php echo $activeFilter === 'Best-Bonus' ? 'active' : ''; ?>">
                   Best Bonus
                </a>
                <a href="?filter=Sports-Betting" 
                   data-filter="sports-betting"
                   class="<?php echo $activeFilter === 'Sports-Betting' ? 'active' : ''; ?>">
                   Sports Betting
                </a>
                <a href="?filter=Live-Casino" 
                   data-filter="live-casino"
                   class="<?php echo $activeFilter === 'Live-Casino' ? 'active' : ''; ?>">
                   Live Casino
                </a>
                <a href="contact.php">Contact</a>
            </nav>

            <!-- Header Actions -->
            <div class="header-actions">
                <?php if(!isset($_SESSION['admin_logged_in'])): ?>
                <button class="btn user-area" onclick="window.location.href='#casinos'">
                    <i class="fas fa-play-circle"></i> Play Now
                </button>
                <a href="admin/login.php" class="btn admin-panel">
                    <i class="fas fa-lock"></i> Admin
                </a>
                <?php else: ?>
                <a href="admin/dashboard.php" class="btn admin-panel" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%); color: white; text-decoration: none;">
                    <i class="fas fa-user-shield"></i> Dashboard
                </a>
                <?php endif; ?>
                <div class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Slider -->
    <section class="hero-slider" id="home">
        <!-- Slide 1 -->
        <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1533105079780-92b9be482077?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');">
            <div class="hero-content">
                <div class="hero-text-column">
                    <h1>Best Online Casinos <?php echo date('Y'); ?></h1>
                    <p>Discover top-rated casinos with exclusive bonuses, thousands of games, and secure banking. Trusted by Bangladeshi players.</p>
                    <a href="#casinos" class="hero-btn">
                        <i class="fas fa-play-circle"></i> Play Now
                    </a>
                </div>
                <div class="hero-images-column">
                    <img src="https://ik.imagekit.io/9tctp17zb/casino-images/hero-casino.png" alt="Casino Games" class="hero-main-image">
                </div>
            </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1578269174936-2709b6aeb913?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');">
            <div class="hero-content">
                <div class="hero-text-column">
                    <h1>Up to ৳10,000 Welcome Bonus</h1>
                    <p>Claim massive welcome packages from our trusted casino partners. Get free spins & deposit bonuses!</p>
                    <a href="#casinos" class="hero-btn">
                        <i class="fas fa-gift"></i> Claim Bonus
                    </a>
                </div>
                <div class="hero-images-column">
                    <img src="https://ik.imagekit.io/9tctp17zb/casino-images/bonus-hero.png" alt="Casino Bonus" class="hero-main-image">
                </div>
            </div>
        </div>
        
        <!-- Slide 3 -->
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1518640467707-6811f4a6ab73?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');">
            <div class="hero-content">
                <div class="hero-text-column">
                    <h1>Live Casino & Sports Betting</h1>
                    <p>Experience real-time gaming with live dealers or bet on your favorite sports. All from the comfort of your home!</p>
                    <a href="#casinos" class="hero-btn">
                        <i class="fas fa-tv"></i> Live Games
                    </a>
                </div>
                <div class="hero-images-column">
                    <img src="https://ik.imagekit.io/9tctp17zb/casino-images/live-casino.png" alt="Live Casino" class="hero-main-image">
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

<!-- CASINO LIST SECTION -->
<section class="casino-list-section" id="casinos">
    <div class="section-header">
        <h2>Top Online Casinos in Bangladesh <?php echo date('Y'); ?></h2>
        <p class="section-subtitle">Verified & tested for security, bonuses, and fast withdrawals</p>
    </div>

    <div class="casino-filter-bar">
        <div class="filter-options">
            <a href="?filter=all" class="filter-btn <?php echo $activeFilter === 'all' ? 'active' : ''; ?>" data-filter="all">All</a>
            <?php foreach($categories as $category): 
                if($category !== 'All'): ?>
            <a href="?filter=<?php echo urlencode($category); ?>" 
               class="filter-btn <?php echo $activeFilter === $category ? 'active' : ''; ?>" 
               data-filter="<?php echo htmlspecialchars(strtolower(str_replace(' ', '-', $category))); ?>">
                <?php echo htmlspecialchars($category); ?>
            </a>
            <?php endif; endforeach; ?>
        </div>
        <div class="sort-options">
            <span>Sort by:</span>
            <select class="sort-select" id="sortCasinos">
                <option value="rating">Rating (High to Low)</option>
                <option value="bonus">Bonus Amount</option>
                <option value="name">Name (A-Z)</option>
            </select>
        </div>
    </div>

    <div class="container">
        <?php if(empty($casinos)): ?>
        <div class="casino-loading">
            <i class="fas fa-dice fa-spin fa-3x"></i>
            <h3>Loading Casinos...</h3>
            <p>No casinos found in the database. Please add casinos through admin panel.</p>
            <?php if(isset($_SESSION['admin_logged_in'])): ?>
            <a href="admin/manage-casinos.php" class="hero-btn" style="margin-top: 20px;">
                <i class="fas fa-plus-circle"></i> Add Casinos
            </a>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="casino-grid">
            <?php foreach ($casinos as $casino): 
                $ribbonColor = getRibbonColor($casino['categories']);
                $ribbonText = getRibbonText($casino['categories']);
                $othersOffer = explode("\n", $casino['others_offer']);
            ?>
            <!-- CASINO CARD -->
            <div class="product-card" 
                 data-category="<?php echo htmlspecialchars($casino['categories']); ?>" 
                 data-rating="<?php echo $casino['rating']; ?>"
                 data-referral-link="<?php echo htmlspecialchars($casino['referral_link']); ?>"
                 data-bonus-value="<?php echo (int)filter_var($casino['bonus_text'], FILTER_SANITIZE_NUMBER_INT); ?>"
                 data-name="<?php echo htmlspecialchars($casino['name']); ?>">
                
                <!-- Ribbon -->
                <div class="ribbon-wrap">
                    <div class="ribbon-curve" style="background: <?php echo $ribbonColor; ?>;">
                        <span class="ribbon-text"><?php echo htmlspecialchars($ribbonText); ?></span>
                    </div>
                </div>

                <!-- Logo with link -->
                <a href="<?php echo htmlspecialchars($casino['referral_link']); ?>" target="_blank" rel="noopener noreferrer" class="card-brand-header">
                    <img src="<?php echo htmlspecialchars($casino['logo_url']); ?>" alt="<?php echo htmlspecialchars($casino['name']); ?> Logo">
                </a>

                <!-- Main image with link -->
                <a href="<?php echo htmlspecialchars($casino['referral_link']); ?>" target="_blank" rel="noopener noreferrer" class="main-images">
                    <img src="<?php echo htmlspecialchars($casino['image_url']); ?>" alt="<?php echo htmlspecialchars($casino['name']); ?>">
                </a>

                <div class="shoe-details">
                    <!-- Casino name with link -->
                    <div class="title-wrap">
                        <a href="<?php echo htmlspecialchars($casino['referral_link']); ?>" target="_blank" rel="noopener noreferrer" class="shoe_name">
                            <?php echo htmlspecialchars($casino['name']); ?>
                        </a>
                    </div>
                    
                    <!-- Bonus highlight -->
                    <div class="bonus-highlight" data-referral="<?php echo htmlspecialchars($casino['referral_link']); ?>">
                        <i class="fas fa-gift"></i>
                        <span class="bonus-text"><?php echo htmlspecialchars($casino['bonus_text']); ?></span>
                    </div>

                    <!-- Features list from others_offer -->
                    <ul class="casino-features">
                        <?php foreach($othersOffer as $offer): 
                            if(trim($offer)): ?>
                        <li><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars(trim($offer)); ?></li>
                        <?php endif;
                        endforeach; ?>
                    </ul>

                    <!-- Payment Icons - Fixed for all cards -->
                    <div class="payment-icons">
                        <img src="https://ik.imagekit.io/9tctp17zb/Payment%20Logo/Bkash-Logo.svg" alt="bkash" title="bKash">
                        <img src="https://ik.imagekit.io/9tctp17zb/Payment%20Logo/Nagad-Logo.svg" alt="Nagad" title="Nagad">
                        <img src="https://ik.imagekit.io/9tctp17zb/Payment%20Logo/Rocket-Logo.svg" alt="rocket" title="Rocket">
                        <img src="https://ik.imagekit.io/9tctp17zb/Payment%20Logo/Upay_logo.svg" alt="Upay" title="Upay">
                    </div>
                </div>

                <!-- Join Now Button -->
                <div class="card-actions">
                    <div class="button">
                        <div class="button-layer"></div>
                        <button data-referral="<?php echo htmlspecialchars($casino['referral_link']); ?>">Join Now</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="view-all-container">
            <button class="view-all-btn" id="viewAllCasinos">View All Casinos <i class="fas fa-arrow-right"></i></button>
            <button class="load-more-btn" id="loadMoreCasinos" style="display: none;">
                <i class="fas fa-spinner fa-spin"></i> Load More Casinos
            </button>
            <div class="casino-pagination">
                Showing <span id="showingCount">0</span> of <span id="totalCount"><?php echo count($casinos); ?></span> casinos
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
<div class="section-divider"></div>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-top">
            <!-- About Column -->
            <div class="footer-col">
<a href="#" class="footer-logo">
  <div class="footer-logo-img">
    <img src="https://ik.imagekit.io/9tctp17zb/Betting%20site%20logo/slotbd.png" alt="Casino Guide Logo">
  </div>
</a>

                <div class="footer-about">
                    <p>Your trusted guide to the best online casinos. We provide honest reviews, exclusive bonuses, and safe gambling recommendations since 2020.</p>
                </div>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-telegram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#home"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="#casinos"><i class="fas fa-chevron-right"></i> Casinos</a></li>
                    <li><a href="#bonuses"><i class="fas fa-chevron-right"></i> Bonuses</a></li>
                    <li><a href="#games"><i class="fas fa-chevron-right"></i> Games</a></li>
                    <li><a href="#reviews"><i class="fas fa-chevron-right"></i> Reviews</a></li>
                    <li><a href="#guide"><i class="fas fa-chevron-right"></i> Guide</a></li>
                </ul>
            </div>

            <!-- Top Casinos -->
            <div class="footer-col world-top">
                <h4>Top Casinos <span class="world-top-badge">HOT</span></h4>
                <ul>
                    <li><a href="#"><i class="fas fa-crown"></i> LeoVegas Casino</a></li>
                    <li><a href="#"><i class="fas fa-crown"></i> Betway Casino</a></li>
                    <li><a href="#"><i class="fas fa-crown"></i> 888 Casino</a></li>
                    <li><a href="#"><i class="fas fa-crown"></i> Casumo Casino</a></li>
                    <li><a href="#"><i class="fas fa-crown"></i> Royal Panda</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="footer-col">
                <h4>Newsletter</h4>
                <p>Subscribe to get exclusive bonuses and casino updates.</p>
                <div class="subscribe-form">
                    <input type="email" placeholder="Your email address" required>
                    <button type="submit">
                        <i class="fas fa-paper-plane"></i> Subscribe
                    </button>
                </div>
            </div>
        </div>

        <!-- Payment Logos Section -->
        <div class="footer-logos-wrapper">
            <div class="payment-section">
                <div class="payment-title">
                    <h4>Trusted Payment Methods</h4>
                    <p>All our recommended casinos support secure payment options</p>
                </div>
                <div class="payment-divider"></div>
                <div class="footer-logos">
<img src="https://ik.imagekit.io/9tctp17zb/Payment%20Logo/Bkash-Logo.svg" alt="bkash">
            <img src="https://ik.imagekit.io/9tctp17zb/Payment%20Logo/Rocket-Logo.svg" alt="rocket">
            <img src="https://ik.imagekit.io/9tctp17zb/Payment%20Logo/Visa%20card%20logo.svg" alt="Visa">
            <img src="https://ik.imagekit.io/9tctp17zb/Payment%20Logo/Mastercard-logo.svg" alt="MasterCard">
            <img src="https://ik.imagekit.io/9tctp17zb/Payment%20Logo/Nagad-Logo.svg" alt="Nagad">
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <strong>SlotBd</strong>. All rights reserved.</p>
            <p>Gambling can be addictive. Please play responsibly. Must be 18+ to participate.</p>
            
            <div class="trust-badges">
                <div class="trust-badge">
                    <i class="fas fa-shield-alt"></i> 100% Secure
                </div>
                <div class="trust-badge">
                    <i class="fas fa-lock"></i> Licensed Casinos
                </div>
                <div class="trust-badge">
                    <i class="fas fa-user-check"></i> Verified Reviews
                </div>
                <div class="trust-badge">
                    <i class="fas fa-handshake"></i> Fair Gaming
                </div>
            </div>
        </div>
    </footer>

    <!-- All JavaScript Files Here -->
<script src="js/main.js"></script>
<script src="js/header.js"></script>
<script src="js/slider.js"></script>
<script src="js/casino-list.js"></script>
<script src="js/referral-links.js"></script>

<script>
// Enhanced casino sorting
document.addEventListener('DOMContentLoaded', function() {
    const sortSelect = document.getElementById('sortCasinos');
    const viewAllBtn = document.getElementById('viewAllCasinos');
    
    // Sorting functionality
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            sortCasinoCards(this.value);
        });
    }
    
    // View All functionality
    if (viewAllBtn) {
        viewAllBtn.addEventListener('click', function() {
            window.location.href = '?filter=all';
        });
    }
    
    // Navigation link filtering
    document.querySelectorAll('.nav a[data-filter]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const filter = this.getAttribute('data-filter');
            window.location.href = filter === 'all' ? 'index.php' : `?filter=${filter}`;
        });
    });
});

function sortCasinoCards(sortBy) {
    const casinoGrid = document.querySelector('.casino-grid');
    const casinoCards = Array.from(document.querySelectorAll('.product-card'));
    
    if (!casinoGrid || casinoCards.length === 0) return;
    
    switch(sortBy) {
        case 'rating':
            casinoCards.sort((a, b) => {
                const ratingA = parseInt(a.getAttribute('data-rating') || '0');
                const ratingB = parseInt(b.getAttribute('data-rating') || '0');
                return ratingB - ratingA;
            });
            break;
        case 'bonus':
            casinoCards.sort((a, b) => {
                const bonusA = parseInt(a.getAttribute('data-bonus-value') || '0');
                const bonusB = parseInt(b.getAttribute('data-bonus-value') || '0');
                return bonusB - bonusA;
            });
            break;
        case 'name':
            casinoCards.sort((a, b) => {
                const nameA = a.getAttribute('data-name').toLowerCase();
                const nameB = b.getAttribute('data-name').toLowerCase();
                return nameA.localeCompare(nameB);
            });
            break;
    }
    
    // Re-append sorted cards
    casinoCards.forEach(card => {
        casinoGrid.appendChild(card);
    });
}
</script>

</body>
</html>