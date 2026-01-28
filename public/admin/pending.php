<?php
/**
 * Pending Albums Management Page
 *
 * This page displays a list of albums pending approval, allowing administrators 
 * to approve or delete them. Only accessible to authenticated admin users.
 *
 * Features:
 * - Fetches pending albums with details like name, artist, label, and submitter.
 * - Provides action links for approving or deleting albums.
 *
 * Security:
 * - Accessible only to admin users.
 * - Input sanitization to prevent XSS.
 */

session_start();
include 'config/dbConfig.php';
include 'includes/header.php';

// Verify user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Verify user is an admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('HTTP/1.1 403 Forbidden');
    die('Access Denied');
}

// Query to fetch pending albums and their associated details
$query = "
    SELECT album.id,
           album.albName,
           album.albDescription,
           album.release_date,
           album.image,
           album.price,
           album.album_condition,
           artist.artName,
           record_label.rlName,
           COALESCE(user.username, 'Deleted user') AS username
    FROM album
    JOIN artist ON album.fk_artist_id = artist.id
    JOIN record_label ON album.fk_record_label_id = record_label.id
    LEFT JOIN user ON album.fk_user_id = user.id
    WHERE album.is_active = 0
";

$result = $conn->query($query);
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<main class="pending">
    <h2 class="pending__h2">Pending Albums</h2>
    <div class="pending__albums">
        <?php while ($row = $result->fetch_assoc()) : ?>
        <div class="pending__album">
            <!-- Display album details -->
            <h2><?= htmlspecialchars($row['albName']) ?></h2>
            <img src="<?= ROOT_DIR ?>assets/images/<?= htmlspecialchars($row['image']) ?>" alt="album cover">
            <h2><?= htmlspecialchars($row['artName']) ?></h2>
            <h3><?= htmlspecialchars($row['albDescription']) ?></h3>
            <h3><?= htmlspecialchars($row['rlName']) ?></h3>
            <span>Release Date: <?= htmlspecialchars($row['release_date']) ?></span>
            <span>Condition: <?= htmlspecialchars($row['album_condition']) ?></span>
            <span>£<?= htmlspecialchars($row['price']) ?></span>
            <span>Submitted by: <?= htmlspecialchars($row['username']) ?></span>

            <!-- Admin action links -->
            <a href="<?= ROOT_DIR ?>approve?aid=<?= htmlspecialchars($row['id']) ?>">Publish</a>
            <a href="<?= ROOT_DIR ?>delete?aid=<?= htmlspecialchars($row['id']) ?>">Delete</a>
        </div>
        <?php endwhile; ?>
    </div>
</main>
<?php
// Free result set and close the database connection
$result->free();
$conn->close();

// Include footer
include 'includes/footer.php';
?>
