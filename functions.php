<?php
// includes/functions.php
require_once 'db_connection.php';

// Define all available categories
function getAllCategories() {
    return [
        'New-Lunched',
        'Best-Bonus',
        'Sports-Betting',
        'Live-Casino',
        'Fast-Payout',
        'TOP-RATED',
        'TRENDING',
        'EXCLUSIVE',
        'POPULAR'
    ];
}

function getCasinos($filter = 'all') {
    global $pdo;
    
    if ($filter === 'all' || $filter === '') {
        $stmt = $pdo->prepare("SELECT * FROM casinos WHERE is_active = 1 ORDER BY sort_order, rating DESC");
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare("SELECT * FROM casinos WHERE categories LIKE ? AND is_active = 1 ORDER BY sort_order, rating DESC");
        $stmt->execute(["%$filter%"]);
    }
    return $stmt->fetchAll();
}

function getCategories() {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT DISTINCT categories FROM casinos WHERE is_active = 1");
    $stmt->execute();
    $categories = ['All'];
    $allCategories = getAllCategories();
    
    while($row = $stmt->fetch()) {
        $cats = explode(',', $row['categories']);
        foreach($cats as $cat) {
            $trimmed = trim($cat);
            if($trimmed && !in_array($trimmed, $categories)) {
                $categories[] = $trimmed;
            }
        }
    }
    
    // Add any missing categories from our master list
    foreach($allCategories as $cat) {
        if(!in_array($cat, $categories)) {
            $categories[] = $cat;
        }
    }
    
    return $categories;
}

function getRibbonColor($categories) {
    $catArray = explode(',', $categories);
    $firstCategory = trim($catArray[0]);
    
    $colorMap = [
        'New-Lunched' => '#f59e0b',      // Orange
        'Best-Bonus' => '#f43f5e',       // Pink/Red
        'Sports-Betting' => '#10b981',   // Green
        'Live-Casino' => '#3b82f6',      // Blue
        'Fast-Payout' => '#8b5cf6',      // Purple
        'TOP-RATED' => '#f43f5e',        // Pink/Red
        'TRENDING' => '#f59e0b',         // Orange
        'EXCLUSIVE' => '#8b5cf6',        // Purple
        'POPULAR' => '#ec4899'           // Magenta
    ];
    
    return $colorMap[$firstCategory] ?? '#f43f5e';
}

function getRibbonText($categories) {
    $catArray = explode(',', $categories);
    $firstCategory = trim($catArray[0]);
    return strtoupper(str_replace('-', ' ', $firstCategory));
}
?>