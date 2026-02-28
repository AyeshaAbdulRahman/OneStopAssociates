<?php
/**
 * Contact Form Handler
 * Handles contact form submissions
 */

session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleContactSubmission();
} else {
    redirect('../contact.php');
}

/**
 * Handle contact form submission
 */
function handleContactSubmission() {
    // Get and sanitize input
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $serviceInterest = sanitize($_POST['service_interest'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    // Server-side validation
    $errors = [];

    if (empty($name) || strlen($name) < 2) {
        $errors[] = "Name must be at least 2 characters long.";
    }

    if (empty($email) || !isValidEmail($email)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($phone) || !preg_match('/^\+?[\d\s\-\(\)]+$/', $phone)) {
        $errors[] = "Please enter a valid phone number.";
    }

    if (empty($message) || strlen($message) < 10) {
        $errors[] = "Message must be at least 10 characters long.";
    }

    if (!empty($errors)) {
        $_SESSION['contact_errors'] = $errors;
        $_SESSION['contact_old_input'] = $_POST;
        redirect('../contact.php');
    }

    // Save message to database
    try {
        global $pdo;
        $stmt = $pdo->prepare("
            INSERT INTO messages (name, email, phone, service_interest, message, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$name, $email, $phone, $serviceInterest, $message]);

        // Log activity if user is logged in
        if (isLoggedIn()) {
            logActivity('contact_form_submitted', "Contact form submitted by user: $name ($email)");
        }

        // Send email notification
        $to = 'info.onestopassociates@gmail.com';
        $subject = 'New Contact Form Submission - One Stop Associates';
        $message = "
        <html>
        <head>
            <title>New Contact Form Submission</title>
        </head>
        <body>
            <h2>New Contact Form Submission</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Service Interest:</strong> $serviceInterest</p>
            <p><strong>Message:</strong></p>
            <p>" . nl2br(htmlspecialchars($message)) . "</p>
            <hr>
            <p><small>Submitted on: " . date('Y-m-d H:i:s') . "</small></p>
        </body>
        </html>
        ";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: $email" . "\r\n";
        $headers .= "Reply-To: $email" . "\r\n";

        // Send email
        if (mail($to, $subject, $message, $headers)) {
            // Email sent successfully
        } else {
            // Email failed, but don't show error to user
            error_log("Failed to send contact form email to $to");
        }

        showSuccess("Thank you for your message! We will get back to you within 24 hours.");
        redirect('../contact.php');

    } catch (Exception $e) {
        error_log("Contact form submission failed: " . $e->getMessage());
        showError("Failed to send message. Please try again.");
        redirect('../contact.php');
    }
}
?>
