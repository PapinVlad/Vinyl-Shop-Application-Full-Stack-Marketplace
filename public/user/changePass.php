<?php
/**
 * Change Password Script
 *
 * This script allows logged-in users to update their password.
 * It validates the password length, hashes the new password with a unique salt,
 * and updates the database. Feedback is provided through session-based status messages.
 *
 * Security:
 * - Session-based access control to ensure only authenticated users can update their password.
 * - Password hashing with a unique salt for each user.
 * - Prepared statements to protect against SQL injection.
 */

session_start();
include 'config/dbConfig.php';

// Verify user login status
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['id'])) {
    header('Location: login');
    exit();
}

// Validate password submission
if (empty($_POST['newPass'])) {
    $_SESSION['status_message'] = 'No password provided!';
    header('Location: account');
    exit();
}

$newPass = trim($_POST['newPass']);

// Validate password length
if (strlen($newPass) < 5 || strlen($newPass) > 32) {
    $_SESSION['status_message'] = 'Password must be between 5 and 32 characters long!';
    header('Location: account');
    exit();
}

// Generate a new salt and hash the password
$salt = bin2hex(random_bytes(16));
$combinedPassword = $newPass . $salt;
$hashed_password = password_hash($combinedPassword, PASSWORD_BCRYPT);

// Update the password in the database
$stmt = $conn->prepare("UPDATE user SET password = ?, salt = ? WHERE id = ?");
if (!$stmt) {
    $_SESSION['status_message'] = 'Prepare failed: ' . $conn->error;
    header('Location: account');
    exit();
}

// Bind parameters: "ssi" = string (password), string (salt), integer (user ID)
$stmt->bind_param("ssi", $hashed_password, $salt, $_SESSION['id']);
$result = $stmt->execute();

// Handle the result
if ($result) {
    $_SESSION['status_message'] = 'Password updated successfully!';
} else {
    $_SESSION['status_message'] = 'Failed to update password: ' . $stmt->error;
}

// Clean up and redirect
$stmt->close();
$conn->close();

header('Location: account');
exit();
?>
