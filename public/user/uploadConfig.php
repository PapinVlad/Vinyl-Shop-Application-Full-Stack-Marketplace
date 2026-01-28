<?php
/**
 * Upload Album Handler
 *
 * This script handles the process of uploading an album, including:
 * - Validating and uploading an album image.
 * - Adding new artist and album records to the database.
 * - Associating the uploaded album with the logged-in user.
 *
 * Security:
 * - Session-based access control to ensure only authenticated users can upload albums.
 * - File type validation to prevent malicious uploads.
 * - Prepared statements to protect against SQL injection.
 */

session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'config/dbConfig.php';

// Verify user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Get current user ID
$id = $_SESSION['id'];

// File upload configuration
$statusMsg = '';
$targetDir = "assets/images/";
$fileName = basename($_FILES["file"]["name"]);
$targetFilePath = $targetDir . $fileName;
$fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES["file"]["name"])) {
    // Validate file type
    $allowTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (in_array($fileType, $allowTypes)) {
        // Ensure the upload directory exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // Upload file
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            // Insert artist record
            $artistSQL = "INSERT INTO artist (artName, artDescription) VALUES (?, ?)";
            $artistStmt = $conn->prepare($artistSQL);
            if (!$artistStmt) {
                $statusMsg = "Prepare failed (artist): " . $conn->error;
                $_SESSION['status_message'] = $statusMsg;
                header("Location: uploads");
                exit();
            }

            $artistStmt->bind_param("ss", $_POST['artName'], $_POST['artDescription']);
            if (!$artistStmt->execute()) {
                $statusMsg = "Artist insert failed: " . $artistStmt->error;
                $_SESSION['status_message'] = $statusMsg;
                header("Location: uploads");
                exit();
            }
            $artistID = $conn->insert_id;
            $artistStmt->close();

            // Insert album record
            $albumSQL = "
                INSERT INTO album (
                    albName, albDescription, album_condition, fk_genre_id, 
                    fk_artist_id, fk_record_label_id, fk_user_id, 
                    price, image, is_active, release_date
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ";
            $albumStmt = $conn->prepare($albumSQL);
            if (!$albumStmt) {
                $statusMsg = "Prepare failed (album): " . $conn->error;
                $_SESSION['status_message'] = $statusMsg;
                header("Location: uploads");
                exit();
            }

            $albName = $_POST['albName'];
            $albDescription = $_POST['albDescription'];
            $albumCondition = $_POST['album_condition'];
            $fk_genre_id = (int)$_POST['fk_genre_id'];
            $fk_record_label_id = (int)$_POST['fk_record_label_id'];
            $price = (float)$_POST['price'];
            $is_active = 0; // Set album as inactive
            $releaseDate = $_POST['releaseDate'];

            $albumStmt->bind_param(
                "sssiiiidssi",
                $albName,
                $albDescription,
                $albumCondition,
                $fk_genre_id,
                $artistID,
                $fk_record_label_id,
                $id,
                $price,
                $fileName,
                $is_active,
                $releaseDate
            );

            if ($albumStmt->execute()) {
                $statusMsg = "The file " . htmlspecialchars($fileName) . 
                             " has been uploaded and album inserted successfully.";
            } else {
                $statusMsg = "File upload OK but album insertion failed: " . $albumStmt->error;
            }

            $albumStmt->close();
        } else {
            $statusMsg = "Sorry, there was an error uploading your file.";
        }
    } else {
        $statusMsg = 'Sorry, only JPG, JPEG, PNG, GIF, & WEBP files are allowed.';
    }
} else {
    $statusMsg = 'Please select a file to upload.';
}

// Set status message and redirect
$_SESSION['status_message'] = $statusMsg;
$conn->close();
header("Location: uploads");
exit();
?>
