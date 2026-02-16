<?php
/**
 * Error Check - Show all PHP errors
 */

// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h2>PHP Error Check</h2>";

// Check syntax errors by including files
echo "<h3>Checking config.php:</h3>";
try {
    include '../config.php';
    echo "<p style='color: green;'>✓ config.php - No syntax errors</p>";
} catch (ParseError $e) {
    echo "<p style='color: red;'>✗ config.php - Parse Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Line: " . $e->getLine() . "</p>";
} catch (Error $e) {
    echo "<p style='color: red;'>✗ config.php - Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<h3>Checking functions.php:</h3>";
try {
    include '../functions.php';
    echo "<p style='color: green;'>✓ functions.php - No syntax errors</p>";
} catch (ParseError $e) {
    echo "<p style='color: red;'>✗ functions.php - Parse Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Line: " . $e->getLine() . "</p>";
} catch (Error $e) {
    echo "<p style='color: red;'>✗ functions.php - Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<h3>Current Error Level:</h3>";
echo "<p>error_reporting(): " . error_reporting() . "</p>";
echo "<p>display_errors: " . (ini_get('display_errors') ? 'ON' : 'OFF') . "</p>";

echo "<h3>Loaded Extensions:</h3>";
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p style='color: green;'>✓ $ext extension loaded</p>";
    } else {
        echo "<p style='color: red;'>✗ $ext extension NOT loaded</p>";
    }
}

echo "<hr>";
echo "<p><strong>If this page loads without errors, PHP syntax is correct.</strong></p>";
echo "<p>Check for any red error messages above.</p>";
?>
