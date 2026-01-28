<?php
/**
 * Change Email Script
 *
 * This script allows logged-in users to update their email address.
 * It validates the email format, updates the database, and provides
 * feedback via session-based status messages.
 *
 * Security:
 * - Session-based access control to ensure only authenticated users can update their email.
 * - Input validation to prevent invalid or malicious data.
 * - Prepared statements to protect against SQL injection.
 */

session_start();
include 'config/dbConfig.php';

// Verify user login status
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['id'])) {
    header('Location: login');
    exit();
}

// Validate email submission
if (empty($_POST['newEmail'])) {
    $_SESSION['status_message'] = 'No email provided!';
    header('Location: account');
    exit();
}

$email = trim($_POST['newEmail']);

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['status_message'] = 'Invalid email format!';
    header('Location: account');
    exit();
}

// Update email in the database
$stmt = $conn->prepare("UPDATE user SET email = ? WHERE id = ?");
if (!$stmt) {
    $_SESSION['status_message'] = 'Prepare failed: ' . $conn->error;
    header('Location: account');
    exit();
}

// Bind parameters: "si" = string (email), integer (user ID)
$stmt->bind_param("si", $email, $_SESSION['id']);
$result = $stmt->execute();

// Handle result
if ($result) {
    $_SESSION['status_message'] = 'Email updated successfully!';
} else {
    $_SESSION['status_message'] = 'Failed to update email: ' . $stmt->error;
}

// Clean up and redirect
$stmt->close();
$conn->close();

header('Location: account');
exit();
?>
