<?php
/**
 * Remove Admin Script
 *
 * This script revokes admin privileges from a user, updating their role 
 * in the database. It is accessible only to authenticated admin users.
 *
 * Features:
 * - Demotes a user from admin to regular user.
 * - Input validation to ensure only valid user IDs are processed.
 *
 * Security:
 * - Role-based access control to restrict functionality to admins.
 * - Input sanitization and use of prepared statements to prevent SQL injection.
 */

session_start();
include 'config/dbConfig.php';

// Verify user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Verify user has admin privileges
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('HTTP/1.1 403 Forbidden');
    die('Access Denied');
}

// Validate and sanitize user ID from query parameter
$uid = isset($_GET['uid']) ? (int)$_GET['uid'] : 0;
if ($uid <= 0) {
    die("Invalid user ID");
}

try {
    // Prepare SQL statement to demote the user
    $stmt = $conn->prepare("UPDATE user SET is_admin = 0, user_type = 'User' WHERE id = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    // Bind the user ID and execute the update
    $stmt->bind_param("i", $uid);
    $result = $stmt->execute();

    if (!$result) {
        throw new Exception("Error updating record: " . $stmt->error);
    }

    // Clean up resources
    $stmt->close();
    $conn->close();

    // Redirect to the all users page
    header('Location: allUsers');
    exit();

} catch (Exception $e) {
    // Handle errors gracefully
    die("Error processing request: " . $e->getMessage());
}
?>
