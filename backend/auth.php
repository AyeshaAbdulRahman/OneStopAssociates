<?php
/**
 * Authentication Handler
 * Handles user registration, login, and logout
 */

session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Handle different authentication actions
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        handleRegistration();
        break;
    case 'login':
        handleLogin();
        break;
    case 'logout':
        handleLogout();
        break;
    default:
        redirect('../index.html');
}

/**
 * Handle user registration
 */
function handleRegistration() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('../signup.php');
    }

    // Get and sanitize input
    $firstName = sanitize($_POST['first_name'] ?? '');
    $lastName = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $serviceInterest = sanitize($_POST['service_interest'] ?? '');
    $termsAccepted = isset($_POST['terms']);

    // Server-side validation
    $errors = [];

    if (empty($firstName) || strlen($firstName) < 2) {
        $errors[] = "First name must be at least 2 characters long.";
    }

    if (empty($lastName) || strlen($lastName) < 2) {
        $errors[] = "Last name must be at least 2 characters long.";
    }

    if (empty($email) || !isValidEmail($email)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($phone) || !preg_match('/^\+?[\d\s\-\(\)]+$/', $phone)) {
        $errors[] = "Please enter a valid phone number.";
    }

    if (empty($password) || strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (!$termsAccepted) {
        $errors[] = "You must accept the terms and conditions.";
    }

    // Check if email already exists
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = "Email address is already registered.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_input'] = $_POST;
        redirect('../signup.php');
    }

    // Create user
    try {
        $hashedPassword = hashPassword($password);
        $fullName = $firstName . ' ' . $lastName;

        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, phone, password, service_interest, role_id, created_at)
            VALUES (?, ?, ?, ?, ?, 2, NOW())
        ");
        $stmt->execute([$fullName, $email, $phone, $hashedPassword, $serviceInterest]);

        // Log user in automatically
        $userId = $pdo->lastInsertId();
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $fullName;

        showSuccess("Account created successfully! Welcome to One Stop Associates.");
        redirect('../dashboard.php');

    } catch (Exception $e) {
        error_log("Registration failed: " . $e->getMessage());
        showError("Registration failed. Please try again.");
        redirect('../signup.php');
    }
}

/**
 * Handle user login
 */
function handleLogin() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('../login.php');
    }

    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation
    if (empty($email) || !isValidEmail($email)) {
        showError("Please enter a valid email address.");
        redirect('../login.php');
    }

    if (empty($password)) {
        showError("Please enter your password.");
        redirect('../login.php');
    }

    // Check credentials
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT u.id, u.name, u.password, r.name as role
        FROM users u
        JOIN roles r ON u.role_id = r.id
        WHERE u.email = ?
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !verifyPassword($password, $user['password'])) {
        showError("Invalid email or password.");
        redirect('../login.php');
    }

    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];

    showSuccess("Login successful! Welcome back, " . $user['name'] . ".");
    redirect('../users/dashboard.php');
}

/**
 * Handle user logout
 */
function handleLogout() {
    session_destroy();
    redirect('../index.html');
}
?>
