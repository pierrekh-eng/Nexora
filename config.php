<?php

/**
 * NEXORA Real Estate & Decoration Platform
 * Configuration File
 * 
 * This file contains database connection settings and global configuration
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'nexora_db');
define('DB_USER', 'root'); // Change this to your database username
define('DB_PASS', ''); // Change this to your database password
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'NEXORA');
define('APP_URL', 'http://localhost/nexora'); // Change this to your actual domain
define('APP_VERSION', '1.0.0');

// Security Configuration
define('HASH_COST', 12); // bcrypt cost factor
define('SESSION_LIFETIME', 3600); // 1 hour in seconds
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes in seconds

// File Upload Configuration
define('UPLOAD_PATH', __DIR__ . '/uploads');
define('MAX_FILE_SIZE', 10485760); // 10MB in bytes
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_VIDEO_TYPES', ['mp4', 'avi', 'mov', 'wmv', 'flv']);

// Email Configuration (for notifications)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_FROM_EMAIL', 'noreply@nexora.com');
define('SMTP_FROM_NAME', 'NEXORA Platform');

// Error Reporting (disable in production)
define('DEBUG', true); // Set to false in production
error_reporting(E_ALL);
ini_set('display_errors', 1); // Set to 0 in production

// Timezone
date_default_timezone_set('UTC');

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Create PDO Database Connection
function getDBConnection()
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => true
            ];

            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log error instead of displaying in production
            error_log("Database connection failed: " . $e->getMessage());

            if (defined('DEBUG') && DEBUG) {
                die("Database connection failed: " . $e->getMessage());
            } else {
                die("Database connection failed. Please try again later.");
            }
        }
    }

    return $pdo;
}

// Create upload directories if they don't exist
function ensureUploadDirectories()
{
    $directories = [
        UPLOAD_PATH . '/images',
        UPLOAD_PATH . '/videos',
        UPLOAD_PATH . '/temp'
    ];

    foreach ($directories as $dir) {
        if (!file_exists($dir)) {
            if (!mkdir($dir, 0755, true)) {
                error_log("Failed to create directory: " . $dir);
                return false;
            }
        }

        // Create .htaccess to prevent direct access to sensitive files
        $htaccess = $dir . '/.htaccess';
        if (!file_exists($htaccess)) {
            file_put_contents($htaccess, "Options -Indexes\nOrder deny,allow\nDeny from all");
        }
    }

    return true;
}

// Initialize upload directories
ensureUploadDirectories();

// Global helper functions
function sanitizeInput($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function redirect($url, $statusCode = 302)
{
    header("Location: $url", true, $statusCode);
    exit();
}

function jsonResponse($data, $statusCode = 200)
{
    header('Content-Type: application/json');
    http_response_code($statusCode);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit();
}

// Error handler
function handleError($errno, $errstr, $errfile, $errline)
{
    error_log("Error [$errno]: $errstr in $errfile on line $errline");

    if (defined('DEBUG') && DEBUG) {
        echo "Error: $errstr in $errfile on line $errline";
    }

    return true;
}

// Exception handler
function handleException($exception)
{
    error_log("Uncaught exception: " . $exception->getMessage());

    if (defined('DEBUG') && DEBUG) {
        echo "Uncaught exception: " . $exception->getMessage();
    } else {
        echo "An error occurred. Please try again later.";
    }
}

// Set error and exception handlers
set_error_handler('handleError');
set_exception_handler('handleException');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Constants for property types
define('PROPERTY_TYPES', ['sale', 'rent', 'decoration']);
define('REGISTRATION_TYPES', ['visitor', 'participant']);
define('REGISTRATION_STATUS', ['pending', 'contacted', 'completed']);
