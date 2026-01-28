<?php
/**
 * Checkout Page
 *
 * This page displays the selected album's details and provides a payment form for the user.
 *
 * Security:
 * - Validates and sanitizes the album ID.
 * - Uses prepared statements to protect against SQL injection.
 * - Ensures secure handling of user-provided payment and address details.
 */

session_start(); 
include 'config/dbConfig.php';
include 'includes/header.php';

// Get and validate album ID
$albumId = isset($_GET['aid']) ? (int)$_GET['aid'] : 0;
if ($albumId <= 0) {
    die("Invalid album ID");
}

// Fetch album details
$query = "
    SELECT 
        album.id, 
        album.albName, 
        album.albDescription, 
        album.release_date, 
        album.image, 
        album.is_active, 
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

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Error preparing query: " . $conn->error);
}

$stmt->bind_param("i", $albumId);
$stmt->execute();
$result = $stmt->get_result();
if (!$result) {
    die("Error executing query: " . $stmt->error);
}

// Fetch album record
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    die("Album not found or already sold!");
}
?>
<main class="checkout">
    <div class="checkout__header">
        <h1 class="checkout__h1">Checkout</h1>
    </div>

    <div class="checkout__album__info">
        <div class="checkout__album__info--image">
            <img src="<?= ROOT_DIR ?>assets/images/<?= htmlspecialchars($row['image']) ?>" alt="Album Cover">
        </div>
        <div class="checkout__album__info--details">
            <h2><?= htmlspecialchars($row['albName']) ?></h2>
            <h3><?= htmlspecialchars($row['artName']) ?></h3>
            <span>£<?= htmlspecialchars($row['price']) ?></span>
        </div>
    </div>

    <div class="checkout__payment__form">
        <h2 class="checkout__payment__form--h2">Please enter your payment details</h2>
        <form action="<?= ROOT_DIR ?>payment" method="POST">
            <!-- Hidden fields -->
            <input type="hidden" name="aid" value="<?= htmlspecialchars($row['id']) ?>">
            <input type="hidden" name="price" value="<?= htmlspecialchars($row['price']) ?>">
            <input type="hidden" name="username" value="<?= htmlspecialchars($row['username']) ?>">

            <label for="billAddress">Billing Address</label>
            <input type="text" id="billAddress" name="billAddress" maxlength="120" required>

            <label for="shipAddress">Shipping Address</label>
            <input type="text" id="shipAddress" name="shipAddress" maxlength="120" required>

            <label for="cardNumber">Card Number</label>
            <input type="text" id="cardNumber" name="cardNumber" placeholder="16-digit number" required>

            <label for="expiryDate">Expiry Date</label>
            <input type="text" id="expiryDate" name="expiryDate" placeholder="MM/YY" required>

            <label for="cvv">CVV</label>
            <input type="text" id="cvv" name="cvv" pattern="\d{3}" placeholder="123" required>

            <button type="submit" class="checkout__payment__form--button">Pay</button>
        </form>
    </div>
</main>

<?php
$conn->close();
include 'includes/footer.php';
?>
