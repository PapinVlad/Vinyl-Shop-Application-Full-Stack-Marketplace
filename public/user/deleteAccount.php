<?php
/**
 * Account Deletion Script
 *
 * This script allows logged-in users to delete their account.
 * After successful deletion, the session is destroyed, and the user is redirected to the login page.
 *
 * Security:
 * - Session-based access control to ensure only authenticated users can delete their account.
 * - Input validation to prevent malicious actions.
 * - Prepared statements to protect against SQL injection.
 */

session_start();
include 'config/dbConfig.php';

// Verify user login status
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Check if a user ID (uid) is provided for account deletion
if (isset($_GET['uid'])) {
    // Prepare the SQL statement for account deletion
    $stmt = $conn->prepare("DELETE FROM user WHERE id = ?");
    if (!$stmt) {
        $_SESSION['status_message'] = 'Error preparing deletion: ' . $conn->error;
        header('Location: account');
        exit();
    }

    // Sanitize and bind the user ID
    $uid = (int)$_GET['uid']; // Ensure UID is an integer
    $stmt->bind_param('i', $uid);
    $stmt->execute();

    // Check if deletion was successful
    if ($stmt->affected_rows > 0) {
        $_SESSION['status_message'] = 'Account deleted successfully';
        session_destroy(); // Destroy session after successful deletion
        header('Location: login');
    } else {
        $_SESSION['status_message'] = 'Failed to delete account or account does not exist.';
        header('Location: account');
    }

    $stmt->close();
    $conn->close();
    exit();
}

// If UID is not provided, redirect to account page
$conn->close();
header('Location: account');
exit();
?>
