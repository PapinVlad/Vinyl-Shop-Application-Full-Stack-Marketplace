<?php
/**
 * Registration Handler Script
 *
 * This script processes the user registration form submission, including:
 * - Validation of username, password, and email.
 * - Checking for duplicate usernames in the database.
 * - Storing the new user with a hashed password and generated salt.
 * - Redirecting to appropriate pages with status messages.
 *
 * Security:
 * - Password hashing with a unique salt for each user.
 * - Input validation to prevent SQL injection and ensure data integrity.
 * - Error handling with session-based status messages.
 */

include 'config/dbConfig.php'; // Include database configuration
session_start();

// Process input data
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

// 1. Validate username (only alphanumeric characters)
if (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
    $_SESSION['status_message'] = 'Username is not valid! Only alphanumeric characters are allowed.';
    header('Location: register');
    exit();
}

// 2. Validate password (length between 5 and 20 characters)
if (strlen($password) < 5 || strlen($password) > 20) {
    $_SESSION['status_message'] = 'Password must be between 5 and 20 characters long!';
    header('Location: register');
    exit();
}

// 3. Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['status_message'] = 'Invalid email format!';
    header('Location: register');
    exit();
}

// 4. Check if the username already exists
$stmt = $conn->prepare("SELECT id FROM user WHERE username = ?");
if (!$stmt) {
    $_SESSION['status_message'] = 'Error occurred: ' . $conn->error;
    header('Location: register');
    exit();
}
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $_SESSION['status_message'] = 'Username already exists! Please choose another.';
    $stmt->close();
    header('Location: register');
    exit();
}
$stmt->close();

// 5. Insert the new user into the database
$stmt = $conn->prepare("INSERT INTO user (username, email, password, salt, is_admin, is_active, user_type) 
                        VALUES (?, ?, ?, ?, 0, 1, 'User')");
if (!$stmt) {
    $_SESSION['status_message'] = 'Error occurred: ' . $conn->error;
    header('Location: register');
    exit();
}

// Generate a unique salt and hash the password
$salt = bin2hex(random_bytes(16));
$combinedPassword = $password . $salt;
$hashed_password = password_hash($combinedPassword, PASSWORD_BCRYPT);

// Bind parameters and execute the query
$stmt->bind_param("ssss", $username, $email, $hashed_password, $salt);
if ($stmt->execute()) {
    $_SESSION['status_message'] = 'Account successfully created! You can now log in.';
    header('Location: login');
} else {
    $_SESSION['status_message'] = 'Account creation failed. Please try again later.';
    header('Location: register');
}

// Clean up and close connections
$stmt->close();
$conn->close();
exit();
?>
