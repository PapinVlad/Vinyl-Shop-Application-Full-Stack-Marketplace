<?php
/**
 * User Deletion Script
 *
 * This script allows administrators to delete a user account from the database.
 * It is accessible only to authenticated admin users.
 *
 * Features:
 * - Secure deletion of user accounts.
 * - Input validation and prepared statements to prevent SQL injection.
 *
 * Security:
 * - Role-based access control to restrict functionality to admin users.
 */

session_start();
include 'config/dbConfig.php';

// Access control: ensure the user is logged in
if (!isset($_SESSION['loggedin'])) {
    // Redirect to login page if not logged in
    header('Location: login');
    exit();
}

// Access control: ensure the user is an admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    // Deny access for non-admin users
    header('HTTP/1.1 403 Forbidden');
    die('Access Denied');
}

// Validate and sanitize user ID from query parameter
$uid = isset($_GET['uid']) ? (int)$_GET['uid'] : 0;
if ($uid <= 0) {
    // Terminate script if user ID is invalid
    die("Invalid user ID");
}

try {
    // Prepare SQL statement to delete the user
    $stmt = $conn->prepare("DELETE FROM user WHERE id = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    // Bind user ID to the statement and execute
    $stmt->bind_param("i", $uid);
    $result = $stmt->execute();

    if (!$result) {
        throw new Exception("Error deleting record: " . $stmt->error);
    }

    // Clean up resources
    $stmt->close();
    $conn->close();

    // Redirect to the all users management page
    header('Location: allUsers');
    exit();

} catch (Exception $e) {
    // Handle errors gracefully
    die("Error deleting user: " . $e->getMessage());
}
?>
