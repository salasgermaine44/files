<?php
// includes/db_connection.php

// Database configuration - UPDATED WITH CORRECT CREDENTIALS
$host = 'sql308.ezyro.com';
$dbname = 'ezyro_40881363_Slotbd';
$username = 'ezyro_40881363';
$password = 'a782704c';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // ... rest of code
}
?>