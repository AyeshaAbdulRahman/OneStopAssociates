<?php
/**
 * Session Check Utility
 * Ensures user is logged in before accessing protected pages
 */

session_start();
require_once __DIR__ . '/../includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../login.php');
}

// Optional: Check for admin access
if (isset($_GET['admin_only']) && !isAdmin()) {
    showError("Access denied. Admin privileges required.");
    redirect('../dashboard.php');
}

// Update session activity (optional)
$_SESSION['last_activity'] = time();
?>
