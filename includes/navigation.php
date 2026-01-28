<?php
/**
 * Navigation Menu Component
 *
 * This component defines a responsive and session-aware navigation menu
 * for the website. It dynamically generates menu items based on the 
 * user's authentication status and role (e.g., admin or regular user).
 *
 * Features:
 * - Responsive design with a mobile-friendly hamburger menu.
 * - Dynamic links for public, authenticated, and admin users.
 * - Security measures including session checks and URL sanitization 
 *   using the ROOT_DIR constant.
 */
?>
<div class="ham-cover"></div>
<nav class="navbar">
    <!-- Site logo -->
    <div class="logo">
        <a href="<?= ROOT_DIR ?>"><span class="navbar_logo">MUSICONLINE</span></a>
    </div>

    <ul class="nav-links">
        <?php if (!isset($_SESSION['loggedin'])) : ?>
            <!-- Public navigation menu -->
            <li><a href="<?= ROOT_DIR ?>">Home</a></li>
            <li><a href="<?= ROOT_DIR ?>vinyl">Vinyl</a></li>
            <li><a href="<?= ROOT_DIR ?>login">Login</a></li>
            <li><a href="<?= ROOT_DIR ?>register">Register</a></li>
        <?php else: ?>
            <!-- Authenticated user navigation -->
            <li><a href="<?= ROOT_DIR ?>">Home</a></li>
            <li><a href="<?= ROOT_DIR ?>vinyl">Vinyl</a></li>

            <?php if ($_SESSION['is_admin'] == 1) : ?>
                <!-- Admin-specific navigation -->
                <li><a href="<?= ROOT_DIR ?>admin">Admin Dash</a></li>
                <li><a href="<?= ROOT_DIR ?>pending">Pending Uploads</a></li>
                <li><a href="<?= ROOT_DIR ?>allUsers">Users</a></li>
            <?php else : ?>
                <!-- Regular user navigation -->
                <li><a href="<?= ROOT_DIR ?>user">User Dash</a></li>
                <li><a href="<?= ROOT_DIR ?>uploads">Upload Vinyl</a></li>
                <li><a href="<?= ROOT_DIR ?>account">Account Details</a></li>
            <?php endif; ?>

            <!-- Logout option for all authenticated users -->
            <li><a href="<?= ROOT_DIR ?>logout">Logout</a></li>
        <?php endif; ?>
    </ul>

    <!-- Mobile menu toggle button -->
    <div class="menu-toggle" id="menu-toggle">
        <!-- Hamburger icon -->
        <span></span>
        <span></span>
        <span></span>
    </div>
</nav>
