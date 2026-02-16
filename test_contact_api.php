<?php
/**
 * Test Contact API Directly
 */

echo "<h2>Test Contact API</h2>";

// Test data
$test_data = [
    'type' => 'visitor',
    'fullname' => 'Test User',
    'email' => 'test@example.com',
    'phone' => '+1234567890',
    'property_id' => '1',
    'message' => 'Test message from API test'
];

echo "<h3>1. Test Data:</h3>";
echo "<pre>" . json_encode($test_data, JSON_PRETTY_PRINT) . "</pre>";

// Test API call
echo "<h3>2. Testing API Call:</h3>";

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

echo "<p><strong>Request URL:</strong> " . htmlspecialchars($api_url) . "</p>";
echo "<p><strong>Request Headers:</strong></p>";
echo "<pre>Content-Type: application/json
Content-Length: " . strlen(json_encode($test_data)) . "</pre>";

echo "<p><strong>Sending request...</strong></p>";

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "<h3>3. API Response:</h3>";

if ($error) {
    echo "<p style='color: red;'>✗ cURL Error: " . htmlspecialchars($error) . "</p>";
} elseif ($http_code !== 200) {
    echo "<p style='color: red;'>✗ HTTP Error: " . $http_code . "</p>";
    echo "<p><strong>Response:</strong></p>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
} else {
    echo "<p style='color: green;'>✓ Response received (HTTP $http_code)</p>";
    
    $data = json_decode($response, true);
    if ($data === null) {
        echo "<p style='color: red;'>✗ Invalid JSON response</p>";
        echo "<p><strong>Raw Response:</strong></p>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
    } else {
        echo "<p style='color: green;'>✓ Valid JSON response</p>";
        
        if (isset($data['success']) && $data['success']) {
            echo "<p style='color: green;'>✓ API reports success</p>";
            echo "<p><strong>Message:</strong> " . htmlspecialchars($data['message'] ?? 'Success') . "</p>";
            
            // Check if data was actually saved
            echo "<h3>4. Verifying Database Save:</h3>";
            try {
                $pdo = new PDO('mysql:host=localhost;dbname=nexora_db', 'root', '');
                $stmt = $pdo->prepare("SELECT * FROM registrations ORDER BY created_at DESC LIMIT 1");
                $stmt->execute();
                $latest = $stmt->fetch();
                
                if ($latest && $latest['fullname'] === 'Test User') {
                    echo "<p style='color: green;'>✓ Data saved to database successfully!</p>";
                    echo "<p><strong>Latest Registration:</strong></p>";
                    echo "<pre>";
                    echo "ID: " . $latest['id'] . "\n";
                    echo "Name: " . htmlspecialchars($latest['fullname']) . "\n";
                    echo "Email: " . htmlspecialchars($latest['email']) . "\n";
                    echo "Phone: " . htmlspecialchars($latest['phone']) . "\n";
                    echo "Message: " . htmlspecialchars($latest['message']) . "\n";
                    echo "Created: " . $latest['created_at'];
                    echo "</pre>";
                } else {
                    echo "<p style='color: red;'>✗ Data NOT found in database</p>";
                }
            } catch (Exception $e) {
                echo "<p style='color: red;'>✗ Database verification error: " . htmlspecialchars($e->getMessage()) . "</p>";
            }
        } else {
            echo "<p style='color: red;'>✗ API reports error: " . htmlspecialchars($data['error'] ?? 'Unknown error') . "</p>";
        }
    }
}

echo "<hr>";
echo "<h3>5. Manual Test Form:</h3>";
?>
<form method="POST" action="http://localhost/nexora/api/register.php">
    <input type="hidden" name="type" value="visitor">
    <input type="hidden" name="property_id" value="1">
    
    <div class="mb-3">
        <label>Full Name:</label>
        <input type="text" name="fullname" value="Manual Test User" required class="form-control">
    </div>
    
    <div class="mb-3">
        <label>Email:</label>
        <input type="email" name="email" value="manual@test.com" required class="form-control">
    </div>
    
    <div class="mb-3">
        <label>Phone:</label>
        <input type="tel" name="phone" value="+1987654321" required class="form-control">
    </div>
    
    <div class="mb-3">
        <label>Message:</label>
        <textarea name="message" class="form-control" rows="3">Manual test message</textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Submit Manual Test</button>
</form>

<style>
    form { max-width: 500px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
    .form-control { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; }
    label { display: block; margin-bottom: 5px; font-weight: bold; }
    .btn { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
    pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }
</style>
