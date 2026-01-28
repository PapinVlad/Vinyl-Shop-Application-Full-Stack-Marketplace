<?php
/**
 * buyVinyl.php
 *
 * This page displays detailed information about a specific vinyl album
 * and provides a link to proceed to checkout.
 *
 * Security:
 * - Validates and sanitizes the album ID.
 * - Uses prepared statements to prevent SQL injection.
 * - Escapes output to prevent XSS attacks.
 */

session_start();

include 'config/dbConfig.php';
include 'includes/header.php';

// Get and validate album ID
$albumId = isset($_GET['aid']) ? (int)$_GET['aid'] : 0;
if ($albumId <= 0) {
    die("Invalid album ID");
}

// Query to fetch album details
$query = "
    SELECT 
        album.id, 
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
    WHERE album.id = ?
";

// Prepare and execute the query
$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Error preparing query: " . $conn->error);
}
$stmt->bind_param("i", $albumId);
$stmt->execute();

// Fetch the result
$result = $stmt->get_result();
if (!$result) {
    die("Error fetching album data: " . $stmt->error);
}
?>
<main class="buyVinyl">
    <div class="buyVinyl__header">
        <h1 class="buyVinyl__h1">Buy this Vinyl</h1>
    </div>

    <div class="buyVinyl__card">
        <?php if ($row = $result->fetch_assoc()): ?>
            <div class="buyVinyl__album">
                <img src="<?= ROOT_DIR ?>assets/images/<?= htmlspecialchars($row['image']) ?>" alt="Album Cover">
                <h2>Album Name: <?= htmlspecialchars($row['albName']) ?></h2>
                <h3>Artist Name: <?= htmlspecialchars($row['artName']) ?></h3>
                <span><b>Price:</b> £<?= htmlspecialchars($row['price']) ?></span>
                <span><b>Condition:</b> <?= htmlspecialchars($row['album_condition']) ?></span>
                <span><b>Record Label:</b> <?= htmlspecialchars($row['rlName']) ?></span>
                <span><b>Release Date:</b> <?= htmlspecialchars($row['release_date']) ?></span>
                <span><b>Seller:</b> <?= htmlspecialchars($row['username']) ?></span>
                <p><b>Description:</b> <?= htmlspecialchars($row['albDescription']) ?></p>
                <a href="<?= ROOT_DIR ?>checkout?aid=<?= $row['id'] ?>" class="buyVinyl__checkout">Go to Checkout</a>
            </div>
        <?php else: ?>
            <p class="buyVinyl__error">No album found with the given ID.</p>
        <?php endif; ?>
    </div>
</main>

<?php
// Close statement and connection
$stmt->close();
$conn->close();

include 'includes/footer.php';
?>
