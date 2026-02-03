
<?php
// test-db.php - Save this in root folder
require_once 'includes/db_connection.php';

echo "<h1>Testing Database Connection</h1>";
echo "<p>If you see this, PHP is working</p>";

if ($pdo) {
    echo "<p style='color: green;'>✓ Database Connected!</p>";
    
    // Try to count casinos
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM casinos");
        $result = $stmt->fetch();
        echo "<p>Total casinos in database: " . $result['count'] . "</p>";
    } catch(Exception $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Database NOT Connected</p>";
}
?>
<?php
// test-db.php
echo "<h1>Testing Database Connection</h1>";

$host = 'sql308.ezyro.com';
$dbname = 'ezyro_40881363_Slotbd';
$username = 'ezyro_40881363';
$password = 'a782704c';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✓ Database connection SUCCESSFUL!</p>";
    
    // Test query
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM casinos");
    $result = $stmt->fetch();
    echo "<p>Casinos in database: " . $result['count'] . "</p>";
    
    // List all tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll();
    
    echo "<h3>Database Tables:</h3>";
    echo "<ul>";
    foreach($tables as $table) {
        echo "<li>" . $table[0] . "</li>";
    }
    echo "</ul>";
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>✗ Database connection FAILED: " . $e->getMessage() . "</p>";
}
?>