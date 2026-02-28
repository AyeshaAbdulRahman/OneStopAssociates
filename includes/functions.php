<?php
/**
 * Utility Functions
 * Common functions used throughout the application
 */

/**
 * Sanitize user input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Hash password using bcrypt
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify password against hash
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user name
 */
function getCurrentUserName() {
    return $_SESSION['user_name'] ?? null;
}

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Show success message and redirect
 */
function showSuccess($message, $redirectUrl = null) {
    $_SESSION['success'] = $message;
    if ($redirectUrl) {
        redirect($redirectUrl);
    }
}

/**
 * Show error message and redirect
 */
function showError($message, $redirectUrl = null) {
    $_SESSION['error'] = $message;
    if ($redirectUrl) {
        redirect($redirectUrl);
    }
}

/**
 * Get old input values (for form repopulation)
 */
function getOldInput() {
    return $_SESSION['old_input'] ?? [];
}

/**
 * Clear old input
 */
function clearOldInput() {
    unset($_SESSION['old_input']);
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get success message
 */
function getSuccessMessage() {
    $message = $_SESSION['success'] ?? null;
    unset($_SESSION['success']);
    return $message;
}

/**
 * Get error message
 */
function getErrorMessage() {
    $message = $_SESSION['error'] ?? null;
    unset($_SESSION['error']);
    return $message;
}

/**
 * Get validation errors
 */
function getValidationErrors() {
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);
    return $errors;
}

/**
 * Log activity
 */
function logActivity($action, $description = null, $userId = null) {
    global $pdo;

    $userId = $userId ?? getCurrentUserId();
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    try {
        $stmt = $pdo->prepare("
            INSERT INTO activity_logs (user_id, action, description, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$userId, $action, $description, $ip, $userAgent]);
    } catch (Exception $e) {
        error_log("Failed to log activity: " . $e->getMessage());
    }
}

/**
 * Format date for display
 */
function formatDate($date, $format = 'M j, Y') {
    return date($format, strtotime($date));
}

/**
 * Get user role name
 */
function getUserRole($userId = null) {
    global $pdo;

    $userId = $userId ?? getCurrentUserId();
    if (!$userId) return null;

    try {
        $stmt = $pdo->prepare("
            SELECT r.name
            FROM roles r
            JOIN users u ON u.role_id = r.id
            WHERE u.id = ?
        ");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result ? $result['name'] : null;
    } catch (Exception $e) {
        return null;
    }
}
?>
