<?php
/**
 * Edit Album Page
 *
 * This page allows logged-in users to edit details of an album, including:
 * - Album name, description, release date, and condition.
 * - Associated artist details and record label.
 * - Optional genre selection and price update.
 * - Image upload for album artwork.
 *
 * Security:
 * - Session-based access control ensures only authenticated users can access this page.
 * - Input sanitization to prevent XSS attacks.
 * - Data validation through required fields and constraints.
 */

session_start();
include 'includes/header.php';
include 'config/dbConfig.php';

// Verify user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Validate and sanitize album ID
$aid = isset($_GET['aid']) ? (int)$_GET['aid'] : 0;
if ($aid <= 0) {
    die("Invalid album ID");
}

// Fetch album details
$albumSQL = "
    SELECT 
        album.id,
        album.albName,
        album.albDescription,
        album.release_date,
        album.image,
        album.price,
        album.condition,
        artist.artName,
        artist.artDescription,
        album.fk_record_label_id,
        album.fk_genre_id
    FROM album
    JOIN artist ON album.fk_artist_id = artist.id
    WHERE album.id = ?
";
$albumStmt = $conn->prepare($albumSQL);
if (!$albumStmt) {
    die("Error preparing query: " . $conn->error);
}
$albumStmt->bind_param("i", $aid);
$albumStmt->execute();
$resultAlbum = $albumStmt->get_result();
$albumData = $resultAlbum->fetch_assoc();
$albumStmt->close();

if (!$albumData) {
    die("No album found with ID: " . htmlspecialchars($aid));
}

// Fetch genres
$genreStmt = $conn->prepare("SELECT id, genreName FROM genre");
$genreStmt->execute();
$resultGenre = $genreStmt->get_result();

// Fetch record labels
$rlStmt = $conn->prepare("SELECT id, rlName FROM record_label");
$rlStmt->execute();
$resultRL = $rlStmt->get_result();
?>
<main class="upload">
    <?php
    // Display status message if exists
    if (isset($_SESSION['status_message'])) {
        echo "<p class='status-message'>" . htmlspecialchars($_SESSION['status_message']) . "</p>";
        unset($_SESSION['status_message']);
    }
    ?>
    <h2 class="upload__h2">
        Hi <?= htmlspecialchars($_SESSION['name']) ?>, here you can edit any details about the album
    </h2>

    <section class="upload__form__container">
        <form action="<?= ROOT_DIR ?>updateAlbum" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="aid" value="<?= htmlspecialchars($albumData['id']) ?>">

            <!-- Artist Information -->
            <div>
                <label for="artistName">Artist Name</label>
                <input type="text" name="artName" id="artistName"
                       value="<?= htmlspecialchars($albumData['artName']) ?>" required>
            </div>

            <div>
                <label for="artistDescription">Artist Description</label>
                <textarea name="artDescription" id="artistDescription" required><?= htmlspecialchars($albumData['artDescription']) ?></textarea>
            </div>

            <!-- Album Information -->
            <div>
                <label for="albumName">Album Name</label>
                <input type="text" name="albName" id="albumName"
                       value="<?= htmlspecialchars($albumData['albName']) ?>" required>
            </div>

            <div>
                <label for="albumDescription">Album Description</label>
                <textarea name="albDescription" id="albumDescription" required><?= htmlspecialchars($albumData['albDescription']) ?></textarea>
            </div>

            <!-- Condition Selector -->
            <div>
                <label for="condition">Condition</label>
                <select name="condition" id="condition" required>
                    <?php
                    $conditions = ["New", "Excellent", "Good", "Fair", "Poor"];
                    foreach ($conditions as $c) {
                        $selected = ($c === $albumData['condition']) ? "selected" : "";
                        echo "<option value='$c' $selected>$c</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Release Date -->
            <div>
                <label for="releaseDate">Date Released</label>
                <input type="date" name="releaseDate" id="releaseDate"
                       value="<?= htmlspecialchars($albumData['release_date']) ?>" required>
            </div>

            <!-- Record Label Selector -->
            <div>
                <label for="fk_record_label_id">Select Record Label</label>
                <select name="fk_record_label_id" id="fk_record_label_id" required>
                    <?php while ($rowRL = $resultRL->fetch_assoc()): ?>
                        <option value="<?= $rowRL['id'] ?>" <?= $albumData['fk_record_label_id'] == $rowRL['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($rowRL['rlName']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Genre Selector -->
            <div>
                <label for="fk_genre_id">Select Genre</label>
                <select name="fk_genre_id" id="fk_genre_id" required>
                    <?php while ($rowGenre = $resultGenre->fetch_assoc()): ?>
                        <option value="<?= $rowGenre['id'] ?>" <?= $albumData['fk_genre_id'] == $rowGenre['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($rowGenre['genreName']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Price -->
            <div>
                <label for="price">Price</label>
                <input type="number" name="price" id="price" min="0" step="0.01"
                       value="<?= htmlspecialchars($albumData['price']) ?>" required>
            </div>

            <!-- Optional Image Update -->
            <div>
                <label for="imgUpload">Select Album Image</label>
                <input type="file" name="file" id="imgUpload">
            </div>

            <input type="submit" name="submit" value="Update my vinyl" id="upload__form__container--submit">
        </form>
    </section>
</main>

<?php
$rlStmt->close();
$genreStmt->close();
$conn->close();
include 'includes/footer.php';
?>
