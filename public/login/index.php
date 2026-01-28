<?php
/**
 * Login Page
 *
 * This page provides a user login form, allowing users to authenticate
 * into the system. The form submits data to the `authenticate` endpoint
 * for processing. It also includes features such as:
 * - Persistent username pre-fill using cookies.
 * - Display of status messages for success or error feedback.
 * - Link to a registration page for new users.
 */

include 'config/dbConfig.php';  // Database configuration
include 'includes/header.php';  // Header template
?>
<main class="login">
    <h2 class="login__h2">LOGIN</h2>
    <p>
        <?php
        // Display status message if available in session
        if (isset($_SESSION['status_message'])) {
            echo '<div class="status-message">' . htmlspecialchars($_SESSION['status_message']) . '</div>';
            unset($_SESSION['status_message']); // Clear message after displaying
        }
        ?>
    </p>
    <section class="login__form">
        <!-- Login form -->
        <form action="<?= ROOT_DIR ?>authenticate" method="POST">
            <!-- Username input field -->
            <label for="username">Username</label>
            <input type="text"
                   class="login__form--input"
                   name="username"
                   id="username"
                   placeholder="Username..."
                   value="<?php  
                   // Pre-fill username from cookie if available
                   echo isset($_COOKIE['username']) ? htmlspecialchars($_COOKIE['username']) : ''; 
                   ?>">
            <!-- Password input field -->
            <label for="pswd">Password</label>
            <input type="password" 
                   class="login__form--input" 
                   name="password" 
                   id="pswd" 
                   placeholder="Password...">
            <!-- Submit button -->
            <input type="submit" class="submit" value="Login">
        </form>
        <!-- Registration link -->
        <div class="login__form--register">
            <div>
                <a href="register">Don't have an account? <span>REGISTER</span></a>
            </div>
        </div>
    </section>
</main>
<!-- Message container for dynamic feedback -->
<div class="msg"></div>
<?php
include 'includes/footer.php';  // Footer template
?>
