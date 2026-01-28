<?php
/**
 * Admin Dashboard
 *
 * This page serves as the main dashboard for administrators, providing an overview
 * of key website statistics and quick access to management sections.
 *
 * Features:
 * - Displays total users, vinyls on sale, pending albums, and retail users.
 * - Provides navigation to manage pending uploads and user accounts.
 *
 * Security:
 * - Accessible only to logged-in admin users.
 */

include 'config/dbConfig.php';
include 'includes/header.php';

// Verify the user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Verify the user is an admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('HTTP/1.1 403 Forbidden');
    die('Access Denied');
}

// Fetch website statistics
try {
    // Fetch total number of users
    $query = "SELECT COUNT(*) as totalUsers FROM user";
    $result = $conn->query($query);
    $totalUsers = $result ? $result->fetch_assoc()['totalUsers'] : 0;

    // Fetch total number of vinyls
    $query = "SELECT COUNT(*) as totalVinyls FROM album";
    $result = $conn->query($query);
    $totalVinyls = $result ? $result->fetch_assoc()['totalVinyls'] : 0;

    // Fetch total number of pending albums
    $query = "SELECT COUNT(*) as totalPending FROM album WHERE is_active = 0";
    $result = $conn->query($query);
    $totalPending = $result ? $result->fetch_assoc()['totalPending'] : 0;

    // Fetch total number of retail users
    $query = "SELECT COUNT(*) as totalRetail FROM user WHERE is_retail = 1";
    $result = $conn->query($query);
    $totalRetail = $result ? $result->fetch_assoc()['totalRetail'] : 0;
} catch (Exception $e) {
    die("Error fetching statistics: " . $e->getMessage());
} finally {
    $conn->close();
}
?>
<main class="admin">
    <h2 class="user__h2">Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!</h2>
    <div class="user__buttons">
        <a href="<?= ROOT_DIR ?>pending"><span>Pending Uploads</span></a>
        <a href="<?= ROOT_DIR ?>allUsers"><span>All Users</span></a>
    </div>

    <div class="admin__statistics">
        <h3 class="admin__statistics--h3">Website Statistics</h3>
        <div class="admin__statistics--container">
            <div class="admin__statistics--item">
                <h4 class="admin__statistics--item-h4">Total Users</h4>
                <p class="admin__statistics--item-p"><?= htmlspecialchars($totalUsers) ?></p>
            </div>
            <div class="admin__statistics--item">
                <h4 class="admin__statistics--item-h4">Total Vinyls on Sale</h4>
                <p class="admin__statistics--item-p"><?= htmlspecialchars($totalVinyls) ?></p>
            </div>
            <div class="admin__statistics--item">
                <h4 class="admin__statistics--item-h4">Total Pending Albums</h4>
                <p class="admin__statistics--item-p"><?= htmlspecialchars($totalPending) ?></p>
            </div>
        </div>
    </div>
</main>
<?php
include 'includes/footer.php';
?>
