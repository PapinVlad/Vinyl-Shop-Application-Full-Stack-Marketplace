<?php
/**
 * Payment Confirmation Page
 *
 * This page displays a confirmation message after a successful purchase,
 * updates the album's status in the database, and provides order details.
 *
 * Features:
 * - Displays buyer's name, album details, and shipping address.
 * - Updates the album's `is_active` status to indicate it is sold.
 *
 * Security:
 * - Validates and sanitizes input data.
 * - Uses prepared statements to prevent SQL injection.
 */

session_start();
include 'config/dbConfig.php';
include 'includes/header.php';

// Retrieve POST data
$albumId = isset($_POST['aid']) ? (int)$_POST['aid'] : 0;
$price = $_POST['price'] ?? 0;
$username = $_POST['username'] ?? 'Deleted user';
$shipAddress = $_POST['shipAddress'] ?? '';

// 1) Fetch album details for confirmation page
$query = "
    SELECT 
        album.id, 
        album.albName, 
        album.price, 
        artist.artName, 
        COALESCE(user.username, 'Deleted user') AS username
    FROM album
    JOIN artist ON album.fk_artist_id = artist.id
    LEFT JOIN user ON album.fk_user_id = user.id
    WHERE album.id = ?
";
$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Error preparing query: " . $conn->error);
}
$stmt->bind_param("i", $albumId);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

// 2) Update album status (mark as sold)
$update = "UPDATE album SET is_active = 0 WHERE id = ?";
$stmt2 = $conn->prepare($update);
if (!$stmt2) {
    die("Error preparing update: " . $conn->error);
}
$stmt2->bind_param("i", $albumId);
$stmt2->execute();
$stmt2->close();
?>

<main class="payment">
    <h1 class="payment__h1">
        Thank you for your purchase, <?= htmlspecialchars($_SESSION['name'] ?? 'Guest') ?>!
    </h1>
    <h2 class="payment__h2">
        We have received your payment. You will get an email confirmation soon.
    </h2>

    <h3 class="payment__h3">Your order details:</h3>
    <div class="payment__order">
        <div class="payment__order__details">
            <h4><?= htmlspecialchars($row['albName'] ?? 'Unknown album') ?></h4>
            <h5><?= htmlspecialchars($row['artName'] ?? 'Unknown artist') ?></h5>
            <span>Price: £<?= htmlspecialchars($price) ?></span>
            <span>Seller: <?= htmlspecialchars($username) ?></span>
        </div>
        <div class="payment__order__shipping">
            <h4>Shipping Address:</h4>
            <p><?= htmlspecialchars($shipAddress) ?></p>
        </div>
    </div>

    <div class="payment__back">
        <a href="<?= ROOT_DIR ?>vinyl">Back to Vinyls</a>
    </div>
</main>

<?php
$conn->close();
include 'includes/footer.php';
?>
