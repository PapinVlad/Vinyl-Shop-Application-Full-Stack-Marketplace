<?php
/**
* Logout Handler
*
* Simple script to manage user logout process:
* - Initiates session handling
* - Destroys all session data
* - Redirects user to vinyl catalogue
*
* Note: In a production environment, this would also:
* - Log the logout event
* - Clear authentication tokens/cookies
* - Handle remember-me functionality
*/

// Start session management
session_start();

// Destroy all session data
session_destroy();

// Redirect to vinyl catalogue page
header('Location: vinyl');