<?php
/**
 * Account Management Page
 *
 * This page allows logged-in users to view and manage their account details.
 * Features include:
 * - Displaying current account information (username and email).
 * - Updating email and password through forms.
 * - Option to delete the account.
 *
 * Security:
 * - Input sanitization to prevent XSS attacks.
 * - Session-based access control to ensure only logged-in users can access.
 */

session_start(); // Start session if not already started
include 'config/dbConfig.php'; // Include database configuration
include 'includes/header.php'; // Include header template

// Verify if user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Prepare SQL statement to fetch user details
$stmt = $conn->prepare("SELECT id, username, email, password, salt 
                        FROM user 
                        WHERE id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind the user ID parameter
$stmt->bind_param('i', $_SESSION['id']);
$stmt->execute();

// Fetch the result
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close(); // Close the statement

if (!$row) {
    die("User not found in the database!");
}
?>

<main class="account">
    <h2 class="account__h2">
        Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!
    </h2>

    <!-- Status Messages -->
    <?php
    if (isset($_SESSION['status_message'])) {
        echo "<p class='status-message'>" . htmlspecialchars($_SESSION['status_message']) . "</p>";
        unset($_SESSION['status_message']); // Clear message after displaying
    }
    ?>

    <div class="account__details">
        <h3 class="account__h3">Your Account Details</h3>
        <div class="account__details__container">
            <!-- Current Account Info -->
            <div class="account__details__item">
                <label for="username">Username:</label>
                <span id="username"><?= htmlspecialchars($row['username']) ?></span>
            </div>
            <div class="account__details__item">
                <label for="currentEmail">Email:</label>
                <span id="currentEmail"><?= htmlspecialchars($row['email']) ?></span>
            </div>

            <!-- Email Update Form -->
            <div class="account__details__item">
                <form action="<?= ROOT_DIR ?>changeEmail" method="POST">
                    <label for="newEmail">New Email:</label>
                    <input type="email" name="newEmail" id="newEmail" placeholder="Enter new email" required>
                    <input type="submit" value="Change Email" class="account__details__item--button">
                </form>
            </div>

            <!-- Password Change Form -->
            <div class="account__details__item">
                <form action="<?= ROOT_DIR ?>changePass" method="POST">
                    <label for="newPass">New Password:</label>
                    <input type="password" name="newPass" id="newPass" placeholder="Enter new password" required>
                    <input type="submit" value="Change Password" class="account__details__item--button">
                </form>
            </div>

            <!-- Account Deletion -->
            <div class="account__details__item">
                <label for="deleteAccount">Delete Account:</label>
                <a href="<?= ROOT_DIR ?>deleteAccount?uid=<?= htmlspecialchars($row['id']) ?>" 
                   id="deleteAccount" class="account__details__item--button">
                   Delete Account
                </a>
            </div>
        </div>
    </div>
</main>

<?php
$conn->close(); // Close database connection
include 'includes/footer.php'; // Include footer template
?>
