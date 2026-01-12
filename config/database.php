<?php
/**
 * Database Configuration for Society Security Solution (SSS)
 * Enhanced with error handling, security features, and utility functions
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Leave empty for XAMPP default
define('DB_NAME', 'sss_db');

// Security Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes

// Create database connection with error handling
try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if (!$conn) {
        throw new Exception(mysqli_connect_error());
    }
    
    // Set charset to UTF-8
    if (!mysqli_set_charset($conn, "utf8mb4")) {
        throw new Exception("Error setting charset: " . mysqli_error($conn));
    }
    
    // Set timezone
    mysqli_query($conn, "SET time_zone = '+05:30'");
    
} catch (Exception $e) {
    // Log error (in production, use proper logging)
    error_log("Database Connection Error: " . $e->getMessage());
    die('<div style="font-family: Arial; padding: 50px; text-align: center;">' .
        '<h2 style="color: #e74c3c;">Database Connection Error</h2>' .
        '<p>We are experiencing technical difficulties. Please try again later.</p>' .
        '</div>');
}

// Start session with security settings
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Strict');
    session_start();
    
    // Regenerate session ID periodically
    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } else if (time() - $_SESSION['created'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}

// Check session timeout
if (isset($_SESSION['user_id']) && isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
        header("Location: ../login.php?timeout=1");
        exit();
    }
}
$_SESSION['last_activity'] = time();

/**
 * Sanitize input to prevent SQL injection
 */
function sanitize_input($data, $conn) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return mysqli_real_escape_string($conn, $data);
}

/**
 * Validate and sanitize integer input
 */
function sanitize_int($data) {
    return filter_var($data, FILTER_VALIDATE_INT) ? (int)$data : 0;
}

/**
 * Validate email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate phone number (Indian format)
 */
function validate_phone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return preg_match('/^[6-9][0-9]{9}$/', $phone);
}

/**
 * Execute prepared statement safely
 */
function execute_query($conn, $sql, $params = [], $types = "") {
    try {
        $stmt = mysqli_prepare($conn, $sql);
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . mysqli_error($conn));
        }
        
        if (!empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Execute failed: " . mysqli_stmt_error($stmt));
        }
        
        return $stmt;
        
    } catch (Exception $e) {
        error_log("Query Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Generate secure token
 */
function generate_token($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Hash password securely
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify password
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Log activity
 */
function log_activity($conn, $user_id, $action, $details = "") {
    $sql = "INSERT INTO activity_log (user_id, action, details, ip_address, created_at) VALUES (?, ?, ?, ?, NOW())";
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    execute_query($conn, $sql, [$user_id, $action, $details, $ip], "isss");
}

/**
 * Check if user is authorized
 */
function check_authorization($required_role) {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
        header("Location: ../login.php");
        exit();
    }
    
    if ($_SESSION['user_role'] !== $required_role) {
        header("Location: ../login.php?error=unauthorized");
        exit();
    }
    
    return true;
}

/**
 * Get count from table with conditions
 */
function get_count($conn, $table, $where = "") {
    $sql = "SELECT COUNT(*) as count FROM $table";
    if ($where) {
        $sql .= " WHERE $where";
    }
    
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['count'] ?? 0;
    }
    return 0;
}
?>
