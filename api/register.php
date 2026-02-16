<?php
/**
 * NEXORA API - Registration Handler
 * 
 * Handles frontend contact form submissions
 * Saves registration data to database
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../config.php';
require_once '../functions.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate JSON input
    if (json_last_error() !== JSON_ERROR_NONE) {
        jsonResponse(['error' => 'Invalid JSON data'], 400);
    }
    
    // Extract and sanitize input data
    $type = sanitizeInput($input['type'] ?? 'visitor');
    $fullname = sanitizeInput($input['fullname'] ?? '');
    $email = sanitizeInput($input['email'] ?? '');
    $phone = sanitizeInput($input['phone'] ?? '');
    $propertyId = sanitizeInput($input['property_id'] ?? '');
    $message = sanitizeInput($input['message'] ?? '');
    
    // Validate required fields
    if (empty($fullname) || empty($email) || empty($phone)) {
        jsonResponse(['error' => 'Required fields are missing'], 400);
    }
    
    // Validate registration type
    if (!in_array($type, REGISTRATION_TYPES)) {
        jsonResponse(['error' => 'Invalid registration type'], 400);
    }
    
    // Validate email format
    if (!validateEmail($email)) {
        jsonResponse(['error' => 'Invalid email format'], 400);
    }
    
    // Validate phone format (basic validation)
    if (!preg_match('/^[\d\s\-\+\(\)]+$/', $phone)) {
        jsonResponse(['error' => 'Invalid phone number format'], 400);
    }
    
    // Validate property ID if provided
    $propertyIdInt = null;
    if (!empty($propertyId)) {
        $propertyIdInt = (int)$propertyId;
        if ($propertyIdInt <= 0) {
            jsonResponse(['error' => 'Invalid property ID'], 400);
        }
        
        // Check if property exists
        $property = getProperty($propertyIdInt);
        if (!$property) {
            jsonResponse(['error' => 'Property not found'], 404);
        }
    }
    
    // Validate name length
    if (strlen($fullname) > 100) {
        jsonResponse(['error' => 'Full name must be less than 100 characters'], 400);
    }
    
    // Validate message length
    if (strlen($message) > 1000) {
        jsonResponse(['error' => 'Message must be less than 1000 characters'], 400);
    }
    
    // Check for duplicate registration (same email and phone within last hour)
    $pdo = getDBConnection();
    $duplicateCheckSql = "
        SELECT COUNT(*) as count 
        FROM registrations 
        WHERE email = ? AND phone = ? 
        AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)
    ";
    $duplicateStmt = $pdo->prepare($duplicateCheckSql);
    $duplicateStmt->execute([$email, $phone]);
    $duplicateCount = $duplicateStmt->fetch()['count'];
    
    if ($duplicateCount > 0) {
        jsonResponse(['error' => 'You have already submitted a registration recently. Please wait before submitting again.'], 429);
    }
    
    // Save registration
    $result = addRegistration($type, $fullname, $email, $phone, $propertyIdInt, $message);
    
    if ($result['success']) {
        // Return success response
        jsonResponse([
            'success' => true,
            'message' => 'Registration submitted successfully! We will contact you soon.',
            'registration_id' => $result['id']
        ]);
    } else {
        jsonResponse(['error' => $result['message']], 500);
    }
    
} catch (Exception $e) {
    error_log("API Error in register.php: " . $e->getMessage());
    jsonResponse(['error' => 'Internal server error'], 500);
}
?>
