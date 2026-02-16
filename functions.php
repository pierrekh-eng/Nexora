<?php

/**
 * NEXORA Real Estate & Decoration Platform
 * Reusable Functions Library
 * 
 * This file contains all reusable functions for the application
 */

require_once 'config.php';

/**
 * Authentication Functions
 */

/**
 * Hash password using bcrypt
 */
function hashPassword($password)
{
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => HASH_COST]);
}

/**
 * Verify password against hash
 */
function verifyPassword($password, $hash)
{
    return password_verify($password, $hash);
}

/**
 * Check if user is logged in
 */
function isLoggedIn()
{
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Require admin authentication
 */
function requireAuth()
{
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        redirect('admin/login.php');
    }
}

/**
 * Login admin user
 */
function loginAdmin($username, $password)
{
    $pdo = getDBConnection();

    try {
        // Check login attempts
        if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS) {
            if (isset($_SESSION['login_lockout']) && time() < $_SESSION['login_lockout']) {
                return ['success' => false, 'message' => 'Too many login attempts. Please try again later.'];
            } else {
                unset($_SESSION['login_attempts']);
                unset($_SESSION['login_lockout']);
            }
        }

        $stmt = $pdo->prepare("SELECT id, username, password FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && verifyPassword($password, $user['password'])) {
            // Successful login
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['login_time'] = time();

            // Reset login attempts
            unset($_SESSION['login_attempts']);
            unset($_SESSION['login_lockout']);

            // Regenerate session ID for security
            session_regenerate_id(true);

            return ['success' => true, 'message' => 'Login successful'];
        } else {
            // Failed login
            if (!isset($_SESSION['login_attempts'])) {
                $_SESSION['login_attempts'] = 1;
            } else {
                $_SESSION['login_attempts']++;
            }

            if ($_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS) {
                $_SESSION['login_lockout'] = time() + LOGIN_LOCKOUT_TIME;
                return ['success' => false, 'message' => 'Too many failed attempts. Account locked for 15 minutes.'];
            }

            return ['success' => false, 'message' => 'Invalid username or password'];
        }
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error. Please try again.'];
    }
}

/**
 * Logout admin user
 */
function logoutAdmin()
{
    // Destroy all session data
    $_SESSION = [];

    // Delete session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    // Destroy session
    session_destroy();
}

/**
 * Check if session is expired
 */
function isSessionExpired()
{
    return isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > SESSION_LIFETIME);
}

/**
 * Property Management Functions
 */

/**
 * Get all properties with optional filtering
 */
function getProperties($type = null, $limit = null, $offset = 0)
{
    $pdo = getDBConnection();

    try {
        $sql = "SELECT * FROM properties";
        $params = [];

        if ($type) {
            $sql .= " WHERE type = ?";
            $params[] = $type;
        }

        $sql .= " ORDER BY created_at DESC";

        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = (int)$limit;
            $params[] = (int)$offset;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $properties = $stmt->fetchAll();

        // Decode JSON fields
        foreach ($properties as &$property) {
            $property['image_paths'] = json_decode($property['image_paths'], true) ?: [];
            $property['video_paths'] = json_decode($property['video_paths'], true) ?: [];
        }

        return $properties;
    } catch (PDOException $e) {
        error_log("Get properties error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get single property by ID
 */
function getProperty($id)
{
    $pdo = getDBConnection();

    try {
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
        $stmt->execute([$id]);
        $property = $stmt->fetch();

        if ($property) {
            $property['image_paths'] = json_decode($property['image_paths'], true) ?: [];
            $property['video_paths'] = json_decode($property['video_paths'], true) ?: [];
        }

        return $property;
    } catch (PDOException $e) {
        error_log("Get property error: " . $e->getMessage());
        return null;
    }
}

/**
 * Add new property
 */
function addProperty($type, $title, $description, $price, $imagePaths, $videoPaths = [])
{
    $pdo = getDBConnection();

    try {
        $stmt = $pdo->prepare("
            INSERT INTO properties (type, title, description, price, image_paths, video_paths) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $result = $stmt->execute([
            $type,
            $title,
            $description,
            $price,
            json_encode($imagePaths),
            json_encode($videoPaths)
        ]);

        if ($result) {
            return ['success' => true, 'id' => $pdo->lastInsertId()];
        } else {
            return ['success' => false, 'message' => 'Failed to add property'];
        }
    } catch (PDOException $e) {
        error_log("Add property error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error'];
    }
}

/**
 * Update existing property
 */
function updateProperty($id, $type, $title, $description, $price, $imagePaths, $videoPaths = [])
{
    $pdo = getDBConnection();

    try {
        $stmt = $pdo->prepare("
            UPDATE properties 
            SET type = ?, title = ?, description = ?, price = ?, image_paths = ?, video_paths = ?
            WHERE id = ?
        ");

        $result = $stmt->execute([
            $type,
            $title,
            $description,
            $price,
            json_encode($imagePaths),
            json_encode($videoPaths),
            $id
        ]);

        return ['success' => $result, 'message' => $result ? 'Property updated successfully' : 'Failed to update property'];
    } catch (PDOException $e) {
        error_log("Update property error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error'];
    }
}

/**
 * Delete property
 */
function deleteProperty($id)
{
    $pdo = getDBConnection();

    try {
        // Get property to delete associated files
        $property = getProperty($id);
        if ($property) {
            // Delete image files
            foreach ($property['image_paths'] as $imagePath) {
                $fullPath = UPLOAD_PATH . '/images/' . basename($imagePath);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }

            // Delete video files
            foreach ($property['video_paths'] as $videoPath) {
                $fullPath = UPLOAD_PATH . '/videos/' . basename($videoPath);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
        }

        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
        $result = $stmt->execute([$id]);

        return ['success' => $result, 'message' => $result ? 'Property deleted successfully' : 'Failed to delete property'];
    } catch (PDOException $e) {
        error_log("Delete property error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error'];
    }
}

/**
 * Registration Functions
 */

/**
 * Get all registrations with optional filtering
 */
function getRegistrations($status = null, $propertyId = null, $limit = null, $offset = 0)
{
    $pdo = getDBConnection();

    try {
        $sql = "
            SELECT r.*, p.title as property_title, p.type as property_type 
            FROM registrations r 
            LEFT JOIN properties p ON r.property_id = p.id
        ";
        $params = [];
        $whereConditions = [];

        if ($status) {
            $whereConditions[] = "r.status = ?";
            $params[] = $status;
        }

        if ($propertyId) {
            $whereConditions[] = "r.property_id = ?";
            $params[] = $propertyId;
        }

        if (!empty($whereConditions)) {
            $sql .= " WHERE " . implode(" AND ", $whereConditions);
        }

        $sql .= " ORDER BY r.created_at DESC";

        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = (int)$limit;
            $params[] = (int)$offset;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get registrations error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get single registration by ID
 */
function getRegistration($id)
{
    $pdo = getDBConnection();

    try {
        $stmt = $pdo->prepare("
            SELECT r.*, p.title as property_title, p.type as property_type 
            FROM registrations r 
            LEFT JOIN properties p ON r.property_id = p.id 
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get registration error: " . $e->getMessage());
        return null;
    }
}

/**
 * Add new registration
 */
function addRegistration($type, $fullname, $email, $phone, $propertyId = null, $message = '')
{
    $pdo = getDBConnection();

    try {
        $stmt = $pdo->prepare("
            INSERT INTO registrations (type, fullname, email, phone, property_id, message) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $result = $stmt->execute([
            $type,
            $fullname,
            $email,
            $phone,
            $propertyId,
            $message
        ]);

        if ($result) {
            $registrationId = $pdo->lastInsertId();

            // Send email notification to admin (optional)
            sendRegistrationNotification($registrationId);

            return ['success' => true, 'id' => $registrationId];
        } else {
            return ['success' => false, 'message' => 'Failed to save registration'];
        }
    } catch (PDOException $e) {
        error_log("Add registration error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error'];
    }
}

/**
 * Update registration status
 */
function updateRegistrationStatus($id, $status)
{
    $pdo = getDBConnection();

    try {
        $stmt = $pdo->prepare("UPDATE registrations SET status = ? WHERE id = ?");
        $result = $stmt->execute([$status, $id]);

        return ['success' => $result, 'message' => $result ? 'Status updated successfully' : 'Failed to update status'];
    } catch (PDOException $e) {
        error_log("Update registration status error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error'];
    }
}

/**
 * Delete registration
 */
function deleteRegistration($id)
{
    $pdo = getDBConnection();

    try {
        $stmt = $pdo->prepare("DELETE FROM registrations WHERE id = ?");
        $result = $stmt->execute([$id]);

        return ['success' => $result, 'message' => $result ? 'Registration deleted successfully' : 'Failed to delete registration'];
    } catch (PDOException $e) {
        error_log("Delete registration error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error'];
    }
}

/**
 * Statistics Functions
 */

/**
 * Get dashboard statistics
 */
function getDashboardStats()
{
    $pdo = getDBConnection();

    try {
        $stats = [];

        // Total registrations
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM registrations");
        $stmt->execute();
        $stats['total_registrations'] = $stmt->fetch()['total'];

        // Registrations by status
        $stmt = $pdo->prepare("
            SELECT status, COUNT(*) as count 
            FROM registrations 
            GROUP BY status
        ");
        $stmt->execute();
        $statusCounts = $stmt->fetchAll();
        $stats['registrations_by_status'] = [];
        foreach ($statusCounts as $count) {
            $stats['registrations_by_status'][$count['status']] = $count['count'];
        }

        // Properties by type
        $stmt = $pdo->prepare("
            SELECT type, COUNT(*) as count 
            FROM properties 
            GROUP BY type
        ");
        $stmt->execute();
        $propertyCounts = $stmt->fetchAll();
        $stats['properties_by_type'] = [];
        foreach ($propertyCounts as $count) {
            $stats['properties_by_type'][$count['type']] = $count['count'];
        }

        // Recent registrations
        $stmt = $pdo->prepare("
            SELECT r.*, p.title as property_title 
            FROM registrations r 
            LEFT JOIN properties p ON r.property_id = p.id 
            ORDER BY r.created_at DESC 
            LIMIT 5
        ");
        $stmt->execute();
        $stats['recent_registrations'] = $stmt->fetchAll();

        return $stats;
    } catch (PDOException $e) {
        error_log("Get dashboard stats error: " . $e->getMessage());
        return [];
    }
}

/**
 * File Upload Functions
 */

/**
 * Handle file upload
 */
function handleFileUpload($file, $type = 'image')
{
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'message' => 'Invalid file upload'];
    }

    $allowedTypes = $type === 'image' ? ALLOWED_IMAGE_TYPES : ALLOWED_VIDEO_TYPES;
    $maxSize = MAX_FILE_SIZE;

    // Check file size
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File size too large'];
    }

    // Check file type
    $fileInfo = pathinfo($file['name']);
    $extension = strtolower($fileInfo['extension']);

    if (!in_array($extension, $allowedTypes)) {
        return ['success' => false, 'message' => 'File type not allowed'];
    }

    // Generate unique filename
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $uploadDir = UPLOAD_PATH . '/' . ($type === 'image' ? 'images' : 'videos');
    $uploadPath = $uploadDir . '/' . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        $relativePath = APP_URL . '/uploads/' . ($type === 'image' ? 'images' : 'videos') . '/' . $filename;
        return ['success' => true, 'path' => $relativePath, 'filename' => $filename];
    } else {
        return ['success' => false, 'message' => 'Failed to upload file'];
    }
}

/**
 * Email Functions (Optional)
 */

/**
 * Send registration notification to admin
 */
function sendRegistrationNotification($registrationId)
{
    // This is a placeholder for email functionality
    // You would implement actual email sending here using PHPMailer or similar

    $registration = getRegistration($registrationId);
    if (!$registration) {
        return false;
    }

    // Log the notification (in production, you would send an email)
    error_log("New registration notification: ID {$registrationId}, Email: {$registration['email']}");

    return true;
}

/**
 * Validation Functions
 */

/**
 * Validate property data
 */
function validatePropertyData($type, $title, $description, $price)
{
    $errors = [];

    if (!in_array($type, PROPERTY_TYPES)) {
        $errors[] = 'Invalid property type';
    }

    if (empty(trim($title))) {
        $errors[] = 'Title is required';
    } elseif (strlen($title) > 255) {
        $errors[] = 'Title must be less than 255 characters';
    }

    if (empty(trim($description))) {
        $errors[] = 'Description is required';
    }

    if (empty(trim($price))) {
        $errors[] = 'Price is required';
    }

    return $errors;
}

/**
 * Generate CSRF token
 */
function generateCSRFToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Validate registration data
 */
function validateRegistrationData($type, $fullname, $email, $phone)
{
    $errors = [];

    if (!in_array($type, REGISTRATION_TYPES)) {
        $errors[] = 'Invalid registration type';
    }

    if (empty(trim($fullname))) {
        $errors[] = 'Full name is required';
    } elseif (strlen($fullname) > 100) {
        $errors[] = 'Full name must be less than 100 characters';
    }

    if (empty(trim($email))) {
        $errors[] = 'Email is required';
    } elseif (!validateEmail($email)) {
        $errors[] = 'Invalid email format';
    }

    if (empty(trim($phone))) {
        $errors[] = 'Phone number is required';
    } elseif (!preg_match('/^[\d\s\-\+\(\)]+$/', $phone)) {
        $errors[] = 'Invalid phone number format';
    }

    return $errors;
}
