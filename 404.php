<?php
/**
* 404 Error Page
*
* Displays a user-friendly error message when a requested page cannot be found.
* Includes standardised header and footer for consistent site navigation.
*
* Features:
* - Clear error messaging
* - Direct link back to homepage
* - Maintains site styling and navigation
*/

// Include standard header with navigation
    include 'includes/header.php';

/**
* Main error content container
* Uses 'errorPage' class for specific styling
*/
?>
<main class="errorPage">
    <h1>404</h1>
    <h2>Page not found</h2>
    <p>Sorry, the page you are looking for does not exist.</p>
    <a href="<?= ROOT_DIR ?>">Go back to the homepage</a>
</main>
<?php
    // Include standard footer
    include 'includes/footer.php';
?>