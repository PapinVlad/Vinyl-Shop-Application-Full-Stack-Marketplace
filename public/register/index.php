<?php
/**
 * Registration Page
 *
 * This page provides a user registration form that includes fields for:
 * - Username
 * - Email
 * - Password
 * 
 * Features:
 * - Displays status messages for feedback.
 * - Includes hidden fields for default user settings (e.g., active status).
 * - Redirect link to the login page.
 *
 * Security:
 * - Form validation for required fields.
 * - Password field masking to secure sensitive input.
 * - Status messages displayed in a safe manner.
 */

include 'config/dbConfig.php';
include 'includes/header.php';
?>

<main class="login register">
   <h2 class="login__h2">REGISTER</h2>

   <!-- Status Messages -->
   <?php
   if (isset($_SESSION['status_message'])) {
       echo '<div class="status-message">' . htmlspecialchars($_SESSION['status_message']) . '</div>';
       unset($_SESSION['status_message']); // Clear message after displaying
   }
   ?>

   <section class="login__form">
       <!-- Registration Form -->
       <form action="<?= ROOT_DIR ?>registerConfig" method="POST">
           <!-- Hidden Fields for Default User Settings -->
           <input type="hidden" name="is_active" value="1">
           <input type="hidden" name="is_admin" value="0">

           <!-- Username Input -->
           <label for="username">Username</label>
           <input type="text" class="login__form--input" name="username" id="username"
                  placeholder="Username..." required>

           <!-- Email Input -->
           <label for="email">Email</label>
           <input type="email" class="login__form--input" name="email" id="email"
                  placeholder="E-mail..." required>

           <!-- Password Input -->
           <label for="pswd">Password</label>
           <input type="password" class="login__form--input" name="password" id="pswd"
                  placeholder="Password..." required>

           <!-- Submit Button -->
           <input type="submit" class="submit" value="Register">
       </form>

       <!-- Login Redirect Link -->
       <div class="login__form--register">
           <div>
               <a href="login">Already have an account? <span>LOGIN NOW</span></a>
           </div>
       </div>

       <div class="msg"></div>
   </section>
</main>

<?php include 'includes/footer.php'; ?>
