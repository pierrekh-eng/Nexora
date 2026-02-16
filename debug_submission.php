<?php
/**
 * Debug Contact Form Submission
 */

echo "<h2>Debug Contact Form Submission</h2>";

// Check recent registrations
echo "<h3>1. Recent Registrations (Last 5 minutes):</h3>";
try {
    $pdo = new PDO('mysql:host=localhost;dbname=nexora_db', 'root', '');
    $stmt = $pdo->prepare("SELECT * FROM registrations WHERE created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE) ORDER BY created_at DESC");
    $stmt->execute();
    $recent = $stmt->fetchAll();
    
    if (empty($recent)) {
        echo "<p style='color: orange;'>⚠ No registrations in last 5 minutes</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; margin-top: 10px;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Property</th><th>Message</th><th>Created</th></tr>";
        foreach ($recent as $reg) {
            echo "<tr>";
            echo "<td>" . $reg['id'] . "</td>";
            echo "<td>" . htmlspecialchars($reg['fullname']) . "</td>";
            echo "<td>" . htmlspecialchars($reg['email']) . "</td>";
            echo "<td>" . htmlspecialchars($reg['phone']) . "</td>";
            echo "<td>" . ($reg['property_id'] ?: 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars(substr($reg['message'], 0, 50)) . "</td>";
            echo "<td>" . $reg['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Test API manually
echo "<h3>2. Manual API Test:</h3>";
$test_data = [
    'type' => 'visitor',
    'fullname' => 'Debug Test ' . date('H:i:s'),
    'email' => 'debug' . time() . '@test.com',
    'phone' => '+1234567890',
    'property_id' => '1',
    'message' => 'Debug test message at ' . date('H:i:s')
];

echo "<p><strong>Testing with data:</strong></p>";
echo "<pre>" . json_encode($test_data, JSON_PRETTY_PRINT) . "</pre>";

$api_url = 'http://localhost/nexora/api/register.php';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($test_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen(json_encode($test_data))
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "<p><strong>API Response:</strong></p>";
if ($error) {
    echo "<p style='color: red;'>✗ cURL Error: " . htmlspecialchars($error) . "</p>";
} else {
    echo "<p>HTTP Status: " . $http_code . "</p>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
    
    $data = json_decode($response, true);
    if ($data && isset($data['success']) && $data['success']) {
        echo "<p style='color: green;'>✅ API reports success!</p>";
        
        // Check if it was actually saved
        echo "<h3>3. Verify Save:</h3>";
        try {
            $pdo = new PDO('mysql:host=localhost;dbname=nexora_db', 'root', '');
            $stmt = $pdo->prepare("SELECT * FROM registrations WHERE email = ? ORDER BY created_at DESC LIMIT 1");
            $stmt->execute([$test_data['email']]);
            $saved = $stmt->fetch();
            
            if ($saved) {
                echo "<p style='color: green;'>✅ Data was saved to database!</p>";
                echo "<table border='1' style='border-collapse: collapse; margin-top: 10px;'>";
                echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Created</th></tr>";
                echo "<tr>";
                echo "<td>" . $saved['id'] . "</td>";
                echo "<td>" . htmlspecialchars($saved['fullname']) . "</td>";
                echo "<td>" . htmlspecialchars($saved['email']) . "</td>";
                echo "<td>" . $saved['created_at'] . "</td>";
                echo "</tr>";
                echo "</table>";
            } else {
                echo "<p style='color: red;'>✗ Data was NOT saved to database!</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>✗ Verification error: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ API reports failure</p>";
    }
}

echo "<h3>4. Dashboard Check:</h3>";
echo "<p>Check admin dashboard for registrations:</p>";
echo "<ul>";
echo "<li><a href='admin/login.php' target='_blank'>Login to Admin</a></li>";
echo "<li><a href='admin/dashboard.php' target='_blank'>View Dashboard</a></li>";
echo "</ul>";

echo "<hr>";
echo "<h3>5. Troubleshooting Steps:</h3>";
echo "<ol>";
echo "<li>If API test above succeeds → Form submission should work</li>";
echo "<li>If API test fails → Backend API issue</li>";
echo "<li>If API succeeds but no dashboard data → Dashboard refresh issue</li>";
echo "<li>Try clearing browser cache and testing again</li>";
echo "</ol>";
?>
