<?php
/**
 * Site Header Template
 *
 * This file is responsible for setting up the initial environment 
 * for the web application, including session management, error reporting, 
 * and defining the site root directory. It also generates the HTML 
 * for the header section, including meta tags, stylesheets, and navigation.
 */

// Start the session if it hasn't already been started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable error reporting for development
ini_set('display_errors', 1); // Display errors
ini_set('display_startup_errors', 1); // Display startup errors
error_reporting(E_ALL); // Report all PHP errors

// Define the root directory of the site
define('ROOT_DIR', '/musiconline/');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta tags for character encoding and responsive design -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Page title -->
    <title>Music Online</title>
    
    <!-- Link to external CSS -->
    <link rel="stylesheet" href="<?= ROOT_DIR ?>assets/css/all.css">
    
    <!-- Preconnect for improved font loading performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
  <header>
      <!-- Include the navigation menu -->
      <?php
      include 'navigation.php';
      ?>
  </header>
