<?php
/**
 * User Dashboard
 *
 * This page displays the user's personal dashboard, including:
 * - A welcome message
 * - Navigation options for uploading vinyl and updating account details
 * - A list of the user's vinyl listings with management options
 *
 * Security:
 * - Session-based access control ensures only logged-in users can access this page.
 * - Input sanitization using `htmlspecialchars` to prevent XSS attacks.
 * - Use of prepared statements to prevent SQL injection.
 */

session_start();
include 'config/dbConfig.php';
include 'includes/header.php';

// Verify user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Get user ID from session
$uid = (int)$_SESSION['id'];

// Prepare SQL query to fetch user's vinyl listings
$query = "
    SELECT
        album.id,
        album.albName,
        album.albDescription,
        album.release_date,
        album.image,
        album.price,
        artist.artName
    FROM album
    JOIN artist ON album.fk_artist_id = artist.id
    WHERE album.fk_user_id = ?
";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Error preparing query: " . $conn->error);
}

// Bind user ID to the query
$stmt->bind_param("i", $uid);

// Execute the query
$stmt->execute();

// Fetch results
$result = $stmt->get_result();
if (!$result) {
    die("Error fetching results: " . $stmt->error);
}
?>

<main class="user">
    <!-- User Welcome Section -->
    <h2 class="user__h2">Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!</h2>
    <h3 class="user__h3">User Dashboard</h3>

    <!-- Navigation Options -->
    <div class="user__buttons">
        <a href="<?= ROOT_DIR ?>uploads"><span>Upload your vinyl</span></a>
        <a href="<?= ROOT_DIR ?>account"><span>Update your details</span></a>
    </div>

    <!-- User's Vinyl Listings -->
    <div class="user__vinyl">
        <h3 class="user__h3">Your Vinyls for Sale</h3>
        <div class="user__vinyl__albums">
            <?php while ($row = $result->fetch_assoc()) : ?>
                <div class="vinyl__album user__album">
                    <!-- Album Display -->
                    <img src="<?= ROOT_DIR ?>assets/images/<?= htmlspecialchars($row['image']) ?>" alt="Album Cover">
                    <h2><?= htmlspecialchars($row['albName']) ?></h2>
                    <h3><?= htmlspecialchars($row['artName']) ?></h3>
                    <span>£<?= htmlspecialchars($row['price']) ?></span>

                    <!-- Album Management Options -->
                    <div class="user__vinyl__buttons__container">
                        <a href="<?= ROOT_DIR ?>editAlbum?aid=<?= htmlspecialchars($row['id']) ?>" 
                           class="user__vinyl__albums--buttons">Edit</a>
                        <a href="<?= ROOT_DIR ?>deleteAlbum?aid=<?= htmlspecialchars($row['id']) ?>" 
                           class="user__vinyl__albums--buttons">Delete Album</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php
// Close statement and database connection
$stmt->close();
$conn->close();

include 'includes/footer.php';
?>
