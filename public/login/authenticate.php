<?php
/**
 * User Login Script
 *
 * This script handles user login by verifying credentials against the database.
 * If the username and password are correct, the user is authenticated and redirected
 * to the appropriate page based on their role (admin or regular user).
 *
 * Features:
 * - Secure password verification using salted hashes.
 * - Role-based redirection.
 * - Protection against SQL injection with prepared statements.
 * - Session and cookie management for logged-in users.
 *
 * Security:
 * - HTTP-only, secure cookies for session tracking.
 * - Input validation to ensure required fields are provided.
 */

require 'config/dbConfig.php';
session_start();

// 1. Validate form fields
if (empty($_POST['username']) || empty($_POST['password'])) {
    $_SESSION['status_message'] = 'Please fill both the username and password fields!';
    header('Location: login');
    exit();
}

// 2. Prepare SQL query
$stmt = $conn->prepare("SELECT id, password, salt, is_admin 
                        FROM user 
                        WHERE username = ?");
if (!$stmt) {
    $_SESSION['status_message'] = 'Login system error. Please try again later. (Prepare failed)';
    header('Location: login');
    exit();
}

// 3. Bind parameters
$username = $_POST['username'];
$stmt->bind_param('s', $username);

// 4. Execute the query and fetch results
$stmt->execute();
$result = $stmt->get_result();

// 5. Check if the user exists
if ($row = $result->fetch_assoc()) {
    $id       = $row['id'];
    $hash     = $row['password'];
    $salt     = $row['salt'];
    $admin    = $row['is_admin'];

    // Combine entered password with the salt
    $enteredPassword = $_POST['password'];
    $combinedPassword = $enteredPassword . $salt;

    // Verify the hashed password
    if (password_verify($combinedPassword, $hash)) {
        // Correct password: log in the user
        session_regenerate_id(true);
        $_SESSION['loggedin'] = true;
        $_SESSION['name']     = $username;
        $_SESSION['id']       = $id;
        $_SESSION['is_admin'] = $admin;

        // Set secure HTTP-only cookies
        setcookie('username', $username, time() + 86400, '/', '', true, true);

        // Redirect based on user role
        if ($admin == 1) {
            header('Location: admin');
        } else {
            header('Location: user');
        }
        exit();
    } else {
        // Incorrect password
        $_SESSION['status_message'] = 'Incorrect username or password!';
        header('Location: login');
        exit();
    }
} else {
    // User not found
    $_SESSION['status_message'] = 'Incorrect username or password!';
    header('Location: login');
    exit();
}

// 6. Close the statement and connection
$stmt->close();
$conn->close();
exit();
?>
