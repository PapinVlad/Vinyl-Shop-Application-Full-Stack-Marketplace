<?php
/**
 * Vinyl Listing Page
 *
 * This page displays all active vinyl records for sale, with a search bar to filter results.
 *
 * Features:
 * - Displays active vinyl records with album and artist details.
 * - Includes a search functionality to filter records by album name, artist name, genre, or record label.
 *
 * Security:
 * - Uses prepared statements to protect against SQL injection.
 * - Escapes output to prevent XSS attacks.
 */

session_start();
include 'config/dbConfig.php';
include 'includes/header.php';

// Base query for active vinyls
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
    JOIN genre ON album.fk_genre_id = genre.id
    JOIN record_label ON album.fk_record_label_id = record_label.id
    WHERE album.is_active = 1
";

// Search functionality
$searchTerm = $_GET['search'] ?? '';
if ($searchTerm) {
    $query .= " AND (album.albName LIKE ? OR artist.artName LIKE ? OR genre.genreName LIKE ? OR record_label.rlName LIKE ?)";
}

// Prepare the query
$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Error preparing query: " . $conn->error);
}

// Bind search term if provided
if ($searchTerm) {
    $like = "%{$searchTerm}%";
    $stmt->bind_param("ssss", $like, $like, $like, $like);
}

$stmt->execute();
$result = $stmt->get_result();

// Fetch all records
$albums = [];
while ($row = $result->fetch_assoc()) {
    $albums[] = $row;
}
$stmt->close();
?>
<main class="vinyl">
    <div class="vinyl__header">
        <h1 class="vinyl__h1">Vinyls for Sale</h1>
        <div class="box">
            <form method="GET" action="" class="search-bar">
                <input type="text" name="search" placeholder="Search for vinyls" 
                       value="<?= htmlspecialchars($searchTerm) ?>" required>
                <button type="submit" class="search-btn"><span>Search</span></button>
            </form>
        </div>
    </div>

    <!-- Vinyl Records Display -->
    <div class="vinyl__albums">
        <?php if (count($albums) > 0): ?>
            <?php foreach ($albums as $album): ?>
                <div class="vinyl__album">
                    <img src="<?= ROOT_DIR ?>assets/images/<?= htmlspecialchars($album['image']) ?>" alt="Album Cover">
                    <h2><?= htmlspecialchars($album['albName']) ?></h2>
                    <h3><?= htmlspecialchars($album['artName']) ?></h3>
                    <span>£<?= htmlspecialchars($album['price']) ?></span>
                    <a href="<?= ROOT_DIR ?>buyVinyl?aid=<?= $album['id'] ?>">Buy this Vinyl</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="vinyl__no-results">No vinyl records found. Try refining your search!</p>
        <?php endif; ?>
    </div>
</main>

<?php
$conn->close();
include 'includes/footer.php';
?>
