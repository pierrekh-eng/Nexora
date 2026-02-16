<?php
echo "<h1>Minimal Test</h1>";

// Test absolute basics
echo "<p>Testing basic PHP...</p>";

// Test database connection without any functions
try {
    $pdo = new PDO('mysql:host=localhost;dbname=nexora_db', 'root', '');
    echo "<p style='color: green;'>✓ Database connection works</p>";
    
    // Test admin user query
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute(['admin']);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p style='color: green;'>✓ Admin user found</p>";
        echo "<p>Username: " . htmlspecialchars($user['username']) . "</p>";
        
        // Test password
        if (password_verify('admin123', $user['password'])) {
            echo "<p style='color: green;'>✓ Password 'admin123' works!</p>";
        } else {
            echo "<p style='color: red;'>✗ Password 'admin123' fails</p>";
            
            // Show what the hash starts with
            echo "<p>Hash starts with: " . substr($user['password'], 0, 10) . "...</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Admin user not found</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<p>If you can see this page, PHP is working.</p>";
echo "<p>Any red text above indicates the problem.</p>";
?>
