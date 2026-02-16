<?php
/**
 * NEXORA API - Get Properties
 * 
 * Returns properties in JSON format
 * Supports filtering by type, ID, and pagination
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../config.php';
require_once '../functions.php';

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

try {
    // Get query parameters
    $type = sanitizeInput($_GET['type'] ?? '');
    $id = sanitizeInput($_GET['id'] ?? '');
    $limit = sanitizeInput($_GET['limit'] ?? '');
    $offset = sanitizeInput($_GET['offset'] ?? '');
    
    // Validate parameters
    if (!empty($type) && !in_array($type, PROPERTY_TYPES)) {
        jsonResponse(['error' => 'Invalid property type'], 400);
    }
    
    if (!empty($id)) {
        $id = (int)$id;
        if ($id <= 0) {
            jsonResponse(['error' => 'Invalid property ID'], 400);
        }
        
        // Get single property
        $property = getProperty($id);
        
        if (!$property) {
            jsonResponse(['error' => 'Property not found'], 404);
        }
        
        jsonResponse([
            'success' => true,
            'property' => $property
        ]);
    } else {
        // Get multiple properties
        $limit = !empty($limit) ? (int)$limit : null;
        $offset = !empty($offset) ? (int)$offset : 0;
        
        if ($limit !== null && ($limit < 1 || $limit > 100)) {
            jsonResponse(['error' => 'Limit must be between 1 and 100'], 400);
        }
        
        if ($offset < 0) {
            jsonResponse(['error' => 'Offset must be non-negative'], 400);
        }
        
        $properties = getProperties(
            !empty($type) ? $type : null,
            $limit,
            $offset
        );
        
        // Get total count for pagination info
        $pdo = getDBConnection();
        $countSql = "SELECT COUNT(*) as total FROM properties";
        $countParams = [];
        
        if (!empty($type)) {
            $countSql .= " WHERE type = ?";
            $countParams[] = $type;
        }
        
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($countParams);
        $total = $countStmt->fetch()['total'];
        
        jsonResponse([
            'success' => true,
            'properties' => $properties,
            'total' => (int)$total,
            'limit' => $limit,
            'offset' => $offset,
            'has_more' => $limit !== null && ($offset + count($properties)) < $total
        ]);
    }
    
} catch (Exception $e) {
    error_log("API Error in get_properties.php: " . $e->getMessage());
    jsonResponse(['error' => 'Internal server error'], 500);
}
?>
