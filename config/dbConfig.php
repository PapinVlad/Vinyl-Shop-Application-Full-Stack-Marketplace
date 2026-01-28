<?php
/**
 * Database Configuration File
 *
 * This file establishes a connection to the MySQL database
 * and sets the necessary parameters such as host, username,
 * password, and database name. It also ensures that the connection
 * uses the correct character encoding.
 */

// Define database connection parameters
$hostname = "localhost";     // Hostname or server IP address
$username = "vlad";        // MySQL username
$password = "N4g9Q]OszJCWbgKX"; // MySQL password
$dbname   = "monl";   // Database name

// Attempt to establish a connection to MySQL
$conn = new mysqli($hostname, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    // Terminate the script and display an error if the connection fails
    die("Connection failed: " . $conn->connect_error);
}

// Set the desired character encoding for the connection
$conn->set_charset("utf8");
