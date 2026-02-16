<?php
/**
 * Simple Test - No dependencies
 */

echo "<h2>Simple PHP Test</h2>";

// Test 1: Basic PHP working
echo "<h3>1. PHP Working:</h3>";
echo "<p style='color: green;'>✓ PHP is working</p>";

// Test 2: File inclusion
echo "<h3>2. Testing File Inclusion:</h3>";
try {
    require_once '../config.php';
    echo "<p style='color: green;'>✓ config.php included</p>";
    
    require_once '../functions.php';
    echo "<p style='color: green;'>✓ functions.php included</p>";
} catch (Error $e) {
    echo "<p style='color: red;'>✗ File inclusion error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Test 3: Constants
echo "<h3>3. Testing Constants:</h3>";
if (defined('DB_HOST')) {
    echo "<p style='color: green;'>✓ DB_HOST defined: " . DB_HOST . "</p>";
} else {
    echo "<p style='color: red;'>✗ DB_HOST not defined</p>";
}

if (defined('PROPERTY_TYPES')) {
    echo "<p style='color: green;'>✓ PROPERTY_TYPES defined</p>";
} else {
    echo "<p style='color: red;'>✗ PROPERTY_TYPES not defined</p>";
}

// Test 4: Functions
echo "<h3>4. Testing Functions:</h3>";
if (function_exists('getDBConnection')) {
    echo "<p style='color: green;'>✓ getDBConnection function exists</p>";
} else {
    echo "<p style='color: red;'>✗ getDBConnection function missing</p>";
}

if (function_exists('generateCSRFToken')) {
    echo "<p style='color: green;'>✓ generateCSRFToken function exists</p>";
} else {
    echo "<p style='color: red;'>✗ generateCSRFToken function missing</p>";
}

if (function_exists('verifyCSRFToken')) {
    echo "<p style='color: green;'>✓ verifyCSRFToken function exists</p>";
} else {
    echo "<p style='color: red;'>✗ verifyCSRFToken function missing</p>";
}

// Test 5: Session
echo "<h3>5. Testing Session:</h3>";
if (session_status() === PHP_SESSION_NONE) {
    echo "<p style='color: orange;'>⚠ Session not started</p>";
    session_start();
    echo "<p style='color: green;'>✓ Session started</p>";
} else {
    echo "<p style='color: green;'>✓ Session already active</p>";
}

// Test 6: Database
echo "<h3>6. Testing Database:</h3>";
try {
    $pdo = new PDO('mysql:host=localhost;dbname=nexora_db', 'root', '');
    echo "<p style='color: green;'>✓ Direct database connection successful</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Direct database connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
}

try {
    if (function_exists('getDBConnection')) {
        $pdo = getDBConnection();
        echo "<p style='color: green;'>✓ Function database connection successful</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Function database connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<h3>7. PHP Info:</h3>";
echo "<p>PHP Version: " . PHP_VERSION . "</p>";
echo "<p>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p>Script Name: " . $_SERVER['SCRIPT_NAME'] . "</p>";

echo "<hr>";
echo "<p><strong>If you see this page, PHP is working.</strong></p>";
echo "<p>Next steps:</p>";
echo "<ol>";
echo "<li>Check if any errors above are red</li>";
echo "<li>Try normal login: <a href='login.php'>login.php</a></li>";
echo "<li>Try debug login: <a href='login_debug.php'>login_debug.php</a></li>";
echo "</ol>";
?>
