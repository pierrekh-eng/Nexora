<?php
/**
 * Test Database Connection
 */

// Define access constant to allow config inclusion
define('NEXORA_ACCESS', true);

require_once 'config.php';

echo "<h2>NEXORA Database Connection Test</h2>";

// Test database connection
echo "<h3>1. Testing Database Connection...</h3>";
try {
    $pdo = getDBConnection();
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    
    // Test if database exists
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>2. Checking Database Tables...</h3>";
    if (empty($tables)) {
        echo "<p style='color: red;'>✗ No tables found. Please import database_setup.sql</p>";
    } else {
        echo "<p style='color: green;'>✓ Found " . count($tables) . " tables:</p>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    }
    
    // Test admin user
    echo "<h3>3. Checking Admin User...</h3>";
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute(['admin']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p style='color: green;'>✓ Admin user found</p>";
        echo "<ul>";
        echo "<li>Username: " . htmlspecialchars($admin['username']) . "</li>";
        echo "<li>Email: " . htmlspecialchars($admin['email']) . "</li>";
        echo "<li>Created: " . $admin['created_at'] . "</li>";
        echo "</ul>";
        
        // Test password verification
        echo "<h3>4. Testing Password Verification...</h3>";
        if (password_verify('admin123', $admin['password'])) {
            echo "<p style='color: green;'>✓ Default password 'admin123' works</p>";
        } else {
            echo "<p style='color: red;'>✗ Default password verification failed</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Admin user not found</p>";
    }
    
    // Test properties
    echo "<h3>5. Checking Properties...</h3>";
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM properties");
    $count = $stmt->fetch()['count'];
    echo "<p>Found $count properties in database</p>";
    
    if ($count > 0) {
        $stmt = $pdo->query("SELECT * FROM properties LIMIT 3");
        $properties = $stmt->fetchAll();
        echo "<table border='1' style='border-collapse: collapse; margin-top: 10px;'>";
        echo "<tr><th>ID</th><th>Type</th><th>Title</th><th>Price</th><th>Images</th></tr>";
        foreach ($properties as $property) {
            $images = json_decode($property['image_paths'], true);
            echo "<tr>";
            echo "<td>" . $property['id'] . "</td>";
            echo "<td>" . htmlspecialchars($property['type']) . "</td>";
            echo "<td>" . htmlspecialchars($property['title']) . "</td>";
            echo "<td>" . htmlspecialchars($property['price']) . "</td>";
            echo "<td>" . (is_array($images) ? count($images) : 0) . " images</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Please check:</strong></p>";
    echo "<ul>";
    echo "<li>MySQL/XAMPP is running</li>";
    echo "<li>Database credentials in config.php are correct</li>";
    echo "<li>Database 'nexora_db' exists</li>";
    echo "</ul>";
}

echo "<h3>6. Configuration Check...</h3>";
echo "<ul>";
echo "<li>DB_HOST: " . DB_HOST . "</li>";
echo "<li>DB_NAME: " . DB_NAME . "</li>";
echo "<li>DB_USER: " . DB_USER . "</li>";
echo "<li>DB_PASS: " . (empty(DB_PASS) ? '(empty)' : '***') . "</li>";
echo "<li>UPLOAD_PATH: " . UPLOAD_PATH . "</li>";
echo "<li>DEBUG: " . (DEBUG ? 'true' : 'false') . "</li>";
echo "</ul>";

echo "<h3>7. Upload Directories...</h3>";
$dirs = ['uploads', 'uploads/images', 'uploads/videos', 'uploads/temp'];
foreach ($dirs as $dir) {
    if (file_exists($dir)) {
        if (is_writable($dir)) {
            echo "<p style='color: green;'>✓ $dir exists and is writable</p>";
        } else {
            echo "<p style='color: red;'>✗ $dir exists but is not writable</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ $dir does not exist</p>";
    }
}

echo "<hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>If database connection failed, start XAMPP MySQL service</li>";
echo "<li>If no tables found, import database_setup.sql in phpMyAdmin</li>";
echo "<li>Test admin login at: <a href='admin/login.php'>admin/login.php</a></li>";
echo "<li>Default credentials: admin / admin123</li>";
echo "</ol>";
?>
