<?php
/**
 * All Users Management Page
 *
 * This page allows administrators to view and manage all user accounts.
 * Features:
 * - Display a list of all users with details such as username, email, account type, and vinyls on sale.
 * - Provide actions for administrators, including deleting users, promoting to admin, and demoting from admin.
 * 
 * Security:
 * - Session and role validation to ensure only admins can access the page.
 */
session_start();

include 'includes/header.php';
include 'config/dbConfig.php';

// Session and role checks
if (!isset($_SESSION['loggedin'])) {
    // Redirect to login page if user is not logged in
    header('Location: login');
    exit();
}
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    // Deny access if the user is not an admin
    header('HTTP/1.1 403 Forbidden');
    die('Access Denied');
}
?>
<main class="users">
    <h2 class="users__h2">All Users</h2>
    <div class="users__container">
        <?php
        // Fetch the list of all users from the database
        $query = "SELECT id, username, email, user_type, on_sale FROM user";
        $result = $conn->query($query);
        if (!$result) {
            die("Query failed: " . $conn->error);
        }
        ?>
        <div class="users__table">
            <table>
                <tr>
                    <!-- Table headers -->
                    <th>Username</th>
                    <th class="tableEmail">E-mail</th>
                    <th class="tableAccType">Account type</th>
                    <th class="tableVinyls">Vinyls on sale</th>
                    <th>Actions</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()) : ?>
                <tr>
                    <!-- Display user information with sanitized output -->
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td class="tableEmail"><?= htmlspecialchars($row['email']) ?></td>
                    <td class="tableAccType"><?= htmlspecialchars($row['user_type']) ?></td>
                    <td class="tableVinyls"><?= htmlspecialchars($row['on_sale']) ?></td>
                    <td>
                        <!-- Action links for admin functionality -->
                        <a href="<?= ROOT_DIR ?>deleteUser?uid=<?= htmlspecialchars($row['id']) ?>" 
                           class="users__table--delete-button">Delete</a>
                        <a href="<?= ROOT_DIR ?>makeAdmin?uid=<?= htmlspecialchars($row['id']) ?>">Make Admin</a>
                        <a href="<?= ROOT_DIR ?>removeAdmin?uid=<?= htmlspecialchars($row['id']) ?>">Remove Admin</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</main>
<?php
// Free the result set and close the database connection
$result->free();
$conn->close();

// Include the footer
include 'includes/footer.php';
?>
