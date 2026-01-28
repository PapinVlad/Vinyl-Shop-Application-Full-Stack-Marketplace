<?php
/**
 * Album Approval Script
 *
 * This script allows administrators to approve albums by updating their 
 * status in the database. Only accessible to authenticated admin users.
 *
 * Features:
 * - Session-based access control
 * - Secure album ID handling with input validation
 * - Prepared statements to prevent SQL injection
 */

// Start session if not already started
session_start();

include 'config/dbConfig.php';

// Access control: check if the user is logged in
if (!isset($_SESSION['loggedin'])) {
    // Redirect to login page if user is not logged in
    header('Location: login');
    exit();
}

// Access control: check if the user is an admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    // Deny access for non-admin users
    header('HTTP/1.1 403 Forbidden');
    die('Access Denied');
}

// Validate and sanitize album ID from query parameter
$aid = isset($_GET['aid']) ? (int)$_GET['aid'] : 0;
if ($aid <= 0) {
    // Terminate script if album ID is invalid
    die("Invalid album ID");
}

// Prepare SQL statement to approve the album
$stmt = $conn->prepare("UPDATE album SET is_active = 1 WHERE id = ?");
if (!$stmt) {
    // Terminate script if statement preparation fails
    die("Prepare failed: " . $conn->error);
}

// Bind album ID to the statement
$stmt->bind_param("i", $aid);
$result = $stmt->execute();

if (!$result) {
    // Handle execution error
    die("Error updating record: " . $stmt->error);
}

// Clean up resources
$stmt->close();
$conn->close();

// Redirect to the pending albums page
header('Location: pending');
exit();
?>
