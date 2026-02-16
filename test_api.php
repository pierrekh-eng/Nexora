<?php
/**
 * Test API Endpoints
 */

echo "<h2>NEXORA API Test</h2>";

// Test get_properties API
echo "<h3>1. Testing get_properties API...</h3>";
$api_url = 'http://localhost/nexora/api/get_properties.php';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "<p style='color: red;'>✗ cURL Error: " . htmlspecialchars($error) . "</p>";
} elseif ($http_code !== 200) {
    echo "<p style='color: red;'>✗ HTTP Error: " . $http_code . "</p>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
} else {
    echo "<p style='color: green;'>✓ API Response received (HTTP $http_code)</p>";
    
    $data = json_decode($response, true);
    if ($data === null) {
        echo "<p style='color: red;'>✗ Invalid JSON response</p>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
    } else {
        echo "<p style='color: green;'>✓ Valid JSON response</p>";
        
        if (isset($data['success']) && $data['success']) {
            echo "<p style='color: green;'>✓ API reports success</p>";
            echo "<p>Found " . count($data['properties'] ?? []) . " properties</p>";
            
            if (!empty($data['properties'])) {
                echo "<table border='1' style='border-collapse: collapse; margin-top: 10px;'>";
                echo "<tr><th>ID</th><th>Type</th><th>Title</th><th>Price</th><th>Images</th></tr>";
                foreach (array_slice($data['properties'], 0, 3) as $property) {
                    $images = $property['image_paths'] ?? [];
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
        } else {
            echo "<p style='color: red;'>✗ API reports error: " . htmlspecialchars($data['error'] ?? 'Unknown error') . "</p>";
        }
    }
}

// Test register API
echo "<h3>2. Testing register API...</h3>";
$register_url = 'http://localhost/nexora/api/register.php';

$test_data = [
    'type' => 'visitor',
    'fullname' => 'Test User',
    'email' => 'test@example.com',
    'phone' => '+1234567890',
    'property_id' => '1',
    'message' => 'Test message from API test'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $register_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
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

if ($error) {
    echo "<p style='color: red;'>✗ cURL Error: " . htmlspecialchars($error) . "</p>";
} elseif ($http_code !== 200) {
    echo "<p style='color: red;'>✗ HTTP Error: " . $http_code . "</p>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
} else {
    echo "<p style='color: green;'>✓ Registration API Response received (HTTP $http_code)</p>";
    
    $data = json_decode($response, true);
    if ($data === null) {
        echo "<p style='color: red;'>✗ Invalid JSON response</p>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
    } else {
        if (isset($data['success']) && $data['success']) {
            echo "<p style='color: green;'>✓ Registration API reports success</p>";
            echo "<p>Message: " . htmlspecialchars($data['message'] ?? 'Success') . "</p>";
        } else {
            echo "<p style='color: red;'>✗ Registration API reports error: " . htmlspecialchars($data['error'] ?? 'Unknown error') . "</p>";
        }
    }
}

echo "<hr>";
echo "<h3>3. Frontend Integration Test...</h3>";
echo "<p>Check if frontend can load properties:</p>";
echo "<iframe src='http://localhost/nexora' width='100%' height='500' style='border: 1px solid #ccc;'></iframe>";

echo "<hr>";
echo "<p><strong>Troubleshooting Steps:</strong></p>";
echo "<ol>";
echo "<li>Run this test: <a href='test_connection.php'>test_connection.php</a> (Database)</li>";
echo "<li>Run this test: <a href='test_api.php'>test_api.php</a> (API)</li>";
echo "<li>Check XAMPP services are running</li>";
echo "<li>Verify database exists and has tables</li>";
echo "<li>Check file permissions for uploads directory</li>";
echo "<li>Test admin login at: <a href='admin/login.php'>admin/login.php</a></li>";
echo "</ol>";
?>
