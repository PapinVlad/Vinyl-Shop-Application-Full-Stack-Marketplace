<?php
/**
 * Main Router Configuration File
 *
 * This file serves as the primary routing mechanism for the Vinyl Shop application.
 * It handles URL parsing and directs requests to appropriate handlers using a simple
 * routing table approach.
 *
 * Core functionalities:
 * - URL parsing and sanitisation
 * - Route mapping to physical PHP files
 * - 404 handling for undefined routes
 */

// Retrieve and sanitise the URL, removing trailing slashes
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

/**
 * Route Configuration Array
 *
 * Maps URL endpoints to their corresponding PHP handlers.
 * Organised by functional areas:
 *
 * Public Access:
 * - Home page, vinyl listing, registration, login
 *
 * User Management:
 * - User dashboard, account settings, vinyl uploads
 *
 * Administrative:
 * - Admin dashboard, user management, pending approvals
 *
 * E-commerce:
 * - Buying process, checkout, payment
 */
$routes = [
    // Public Routes
    '' => 'public/index.php',                           // Home page
    'vinyl' => 'public/vinyl.php',                      // Vinyl catalogue
    'register' => 'public/register/index.php',          // Registration form
    'login' => 'public/login/index.php',                // Login form

    // Administrative Routes
    'admin' => 'public/admin/index.php',                // Admin dashboard
    'allUsers' => 'public/admin/allUsers.php',          // User management
    'pending' => 'public/admin/pending.php',            // Pending approvals
    'approve' => 'public/admin/approve.php',            // Approve items
    'delete' => 'public/admin/delete.php',              // Delete items
    'deleteUser' => 'public/admin/deleteUser.php',      // Remove users
    'makeAdmin' => 'public/admin/makeAdmin.php',        // Promote to admin
    'removeAdmin' => 'public/admin/removeAdmin.php',    // Demote from admin

    // User Account Routes
    'user' => 'public/user/index.php',                  // User dashboard
    'uploads' => 'public/user/upload.php',              // Upload interface
    'account' => 'public/user/account.php',             // Account settings
    'changeEmail' => 'public/user/changeEmail.php',     // Email management
    'changePass' => 'public/user/changePass.php',       // Password management
    'deleteAccount' => 'public/user/deleteAccount.php', // Account deletion

    // Vinyl Management Routes
    'editAlbum' => 'public/user/editAlbum.php',         // Edit listing
    'deleteAlbum' => 'public/user/deleteAlbum.php',     // Remove listing
    'updateAlbum' => 'public/user/updateAlbum.php',     // Update listing

    // Authentication Routes
    'authenticate' => 'public/login/authenticate.php',  // Login processing
    'registerConfig' => 'public/register/register.php', // Registration processing
    'uploadConfig' => 'public/user/uploadConfig.php',   // Upload processing
    'logout' => 'public/logout.php',                    // Logout handling

    // E-commerce Routes
    'buyVinyl' => 'public/buyVinyl.php',                // Purchase initiation
    'checkout' => 'public/checkout.php',                // Checkout process
    'payment' => 'public/payment.php',                  // Payment handling
];

// Extract base route without query parameters
$baseRoute = explode('?', $url)[0];

// Route to appropriate handler or 404 page
if (array_key_exists($baseRoute, $routes)) {
    require $routes[$baseRoute];
} else {
    require '404.php';
}
