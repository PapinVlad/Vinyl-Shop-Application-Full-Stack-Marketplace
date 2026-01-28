<?php
/**
 * Upload Album Page
 *
 * This page allows logged-in users to upload albums for sale by filling out a form
 * with album details, artist information, and associated metadata such as genres 
 * and record labels. The form supports image uploads and validates input fields.
 *
 * Security:
 * - Session-based access control ensures only authenticated users can access this page.
 * - Input sanitization using `htmlspecialchars` to prevent XSS attacks.
 * - Validation of required fields and file uploads.
 */

session_start();
include 'includes/header.php';
include 'config/dbConfig.php';

// Verify user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Fetch genres
$genreStmt = $conn->prepare("SELECT id, genreName FROM genre");
if (!$genreStmt) {
    die("Error preparing genre query: " . $conn->error);
}
$genreStmt->execute();
$resultGenre = $genreStmt->get_result();

// Fetch record labels
$rlStmt = $conn->prepare("SELECT id, rlName FROM record_label");
if (!$rlStmt) {
    die("Error preparing record label query: " . $conn->error);
}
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
        Hi <?= htmlspecialchars($_SESSION['name']) ?>, would you like to upload an album for sale?
    </h2>

    <section class="upload__form__container">
        <form action="<?= ROOT_DIR ?>uploadConfig" method="POST" enctype="multipart/form-data">
            <!-- Artist Information -->
            <div>
                <label for="artistName">Artist Name</label>
                <input type="text" name="artName" id="artistName" required>
            </div>

            <div>
                <label for="artistDescription">Artist Description</label>
                <textarea name="artDescription" id="artistDescription" required></textarea>
            </div>

            <!-- Album Information -->
            <div>
                <label for="albumName">Album Name</label>
                <input type="text" name="albName" id="albumName" required>
            </div>

            <div>
                <label for="albumDescription">Album Description</label>
                <textarea name="albDescription" id="albumDescription" required></textarea>
            </div>

            <!-- Condition Selector -->
            <div>
                <label for="condition">Condition</label>
                <select name="condition" id="condition" required>
                    <option value="New">New</option>
                    <option value="Excellent">Excellent</option>
                    <option value="Good">Good</option>
                    <option value="Fair">Fair</option>
                    <option value="Poor">Poor</option>
                </select>
            </div>

            <!-- Release Date -->
            <div>
                <label for="releaseDate">Date Released</label>
                <input type="date" name="releaseDate" id="releaseDate" required>
            </div>

            <!-- Record Label Selector -->
            <div>
                <label for="fk_record_label_id">Select Record Label</label>
                <select name="fk_record_label_id" id="fk_record_label_id" required>
                    <?php while ($row = $resultRL->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['rlName']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Genre Selector -->
            <div>
                <label for="fk_genre_id">Select Genre</label>
                <select name="fk_genre_id" id="fk_genre_id" required>
                    <?php while ($row = $resultGenre->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['genreName']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Price Input -->
            <div>
                <label for="price">Price</label>
                <input type="number" name="price" id="price" min="0" step="0.01" required>
            </div>

            <!-- Image Upload -->
            <div>
                <label for="imgUpload">Select Album Image</label>
                <input type="file" name="file" id="imgUpload" required>
            </div>

            <input type="submit" name="submit" value="List my vinyl" id="upload__form__container--submit">
        </form>
    </section>
</main>

<?php
$rlStmt->close();
$genreStmt->close();
$conn->close();
include 'includes/footer.php';
?>
