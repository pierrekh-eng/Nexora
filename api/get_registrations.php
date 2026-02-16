<?php
/**
 * NEXORA API - Get Registrations
 * 
 * Returns registration data for admin dashboard
 * Requires admin authentication
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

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

// Require admin authentication (simple session-based for this example)
// In production, you might want to use JWT tokens or API keys
session_start();
if (!isLoggedIn()) {
    jsonResponse(['error' => 'Unauthorized'], 401);
}

// Check if session is expired
if (isSessionExpired()) {
    jsonResponse(['error' => 'Session expired'], 401);
}

try {
    // Get query parameters
    $status = sanitizeInput($_GET['status'] ?? '');
    $propertyId = sanitizeInput($_GET['property_id'] ?? '');
    $limit = sanitizeInput($_GET['limit'] ?? '');
    $offset = sanitizeInput($_GET['offset'] ?? '');
    $dateFrom = sanitizeInput($_GET['date_from'] ?? '');
    $dateTo = sanitizeInput($_GET['date_to'] ?? '');
    
    // Validate parameters
    if (!empty($status) && !in_array($status, REGISTRATION_STATUS)) {
        jsonResponse(['error' => 'Invalid registration status'], 400);
    }
    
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
        
        $propertyId = $propertyIdInt;
    }
    
    if (!empty($limit)) {
        $limit = (int)$limit;
        if ($limit < 1 || $limit > 100) {
            jsonResponse(['error' => 'Limit must be between 1 and 100'], 400);
        }
    }
    
    if (!empty($offset)) {
        $offset = (int)$offset;
        if ($offset < 0) {
            jsonResponse(['error' => 'Offset must be non-negative'], 400);
        }
    }
    
    // Validate date format
    if (!empty($dateFrom)) {
        if (!DateTime::createFromFormat('Y-m-d', $dateFrom)) {
            jsonResponse(['error' => 'Invalid date_from format. Use Y-m-d'], 400);
        }
    }
    
    if (!empty($dateTo)) {
        if (!DateTime::createFromFormat('Y-m-d', $dateTo)) {
            jsonResponse(['error' => 'Invalid date_to format. Use Y-m-d'], 400);
        }
    }
    
    // Build custom query for date filtering
    $pdo = getDBConnection();
    $sql = "
        SELECT r.*, p.title as property_title, p.type as property_type 
        FROM registrations r 
        LEFT JOIN properties p ON r.property_id = p.id
        WHERE 1=1
    ";
    $params = [];
    
    if (!empty($status)) {
        $sql .= " AND r.status = ?";
        $params[] = $status;
    }
    
    if (!empty($propertyId)) {
        $sql .= " AND r.property_id = ?";
        $params[] = $propertyId;
    }
    
    if (!empty($dateFrom)) {
        $sql .= " AND DATE(r.created_at) >= ?";
        $params[] = $dateFrom;
    }
    
    if (!empty($dateTo)) {
        $sql .= " AND DATE(r.created_at) <= ?";
        $params[] = $dateTo;
    }
    
    $sql .= " ORDER BY r.created_at DESC";
    
    if (!empty($limit)) {
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $registrations = $stmt->fetchAll();
    
    // Get total count for pagination info
    $countSql = "
        SELECT COUNT(*) as total 
        FROM registrations r 
        WHERE 1=1
    ";
    $countParams = [];
    
    if (!empty($status)) {
        $countSql .= " AND r.status = ?";
        $countParams[] = $status;
    }
    
    if (!empty($propertyId)) {
        $countSql .= " AND r.property_id = ?";
        $countParams[] = $propertyId;
    }
    
    if (!empty($dateFrom)) {
        $countSql .= " AND DATE(r.created_at) >= ?";
        $countParams[] = $dateFrom;
    }
    
    if (!empty($dateTo)) {
        $countSql .= " AND DATE(r.created_at) <= ?";
        $countParams[] = $dateTo;
    }
    
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($countParams);
    $total = $countStmt->fetch()['total'];
    
    // Get statistics
    $statsSql = "
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'contacted' THEN 1 ELSE 0 END) as contacted,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
        FROM registrations r
        WHERE 1=1
    ";
    $statsParams = [];
    
    if (!empty($dateFrom)) {
        $statsSql .= " AND DATE(r.created_at) >= ?";
        $statsParams[] = $dateFrom;
    }
    
    if (!empty($dateTo)) {
        $statsSql .= " AND DATE(r.created_at) <= ?";
        $statsParams[] = $dateTo;
    }
    
    $statsStmt = $pdo->prepare($statsSql);
    $statsStmt->execute($statsParams);
    $stats = $statsStmt->fetch();
    
    jsonResponse([
        'success' => true,
        'registrations' => $registrations,
        'total' => (int)$total,
        'limit' => !empty($limit) ? (int)$limit : null,
        'offset' => !empty($offset) ? (int)$offset : 0,
        'has_more' => !empty($limit) && ($offset + count($registrations)) < $total,
        'statistics' => [
            'total' => (int)$stats['total'],
            'pending' => (int)$stats['pending'],
            'contacted' => (int)$stats['contacted'],
            'completed' => (int)$stats['completed']
        ],
        'filters' => [
            'status' => $status ?: null,
            'property_id' => $propertyId ?: null,
            'date_from' => $dateFrom ?: null,
            'date_to' => $dateTo ?: null
        ]
    ]);
    
} catch (Exception $e) {
    error_log("API Error in get_registrations.php: " . $e->getMessage());
    jsonResponse(['error' => 'Internal server error'], 500);
}
?>
