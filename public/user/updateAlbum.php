<?php
/**
 * Update Album Handler
 *
 * This script handles updating album and associated artist details in the database.
 * It includes support for optional image uploads, error handling, and transaction safety.
 *
 * Security:
 * - Session-based access control ensures only authenticated users can update albums.
 * - Input validation for numeric and text fields.
 * - Prepared statements prevent SQL injection.
 */

session_start();
include 'config/dbConfig.php';

// Verify user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Validate album ID
if (!isset($_POST['aid'])) {
    $_SESSION['status_message'] = "Error: No album ID provided!";
    header('Location: user');
    exit();
}

$aid = (int)$_POST['aid'];

try {
    // Start transaction
    $conn->begin_transaction();

    // 1) Fetch associated artist and other metadata for validation
    $getArtistQuery = "SELECT fk_artist_id FROM album WHERE id = ?";
    $artistStmt = $conn->prepare($getArtistQuery);
    if (!$artistStmt) {
        throw new Exception("Prepare getArtistQuery failed: " . $conn->error);
    }
    $artistStmt->bind_param("i", $aid);
    $artistStmt->execute();
    $result = $artistStmt->get_result();
    $artistRow = $result->fetch_assoc();
    $artistStmt->close();

    if (!$artistRow) {
        throw new Exception("No album found with that ID.");
    }
    $fk_artist_id = $artistRow['fk_artist_id'];

    // 2) Update album details
    $updateAlbumQuery = "
        UPDATE album
        SET albName = ?, 
            albDescription = ?, 
            release_date = ?, 
            price = ?, 
            album_condition = ?, 
            fk_record_label_id = ?, 
            fk_genre_id = ?
    ";
    $imageProvided = isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK;
    if ($imageProvided) {
        $updateAlbumQuery .= ", image = ?";
    }
    $updateAlbumQuery .= " WHERE id = ?";

    $stmt = $conn->prepare($updateAlbumQuery);
    if (!$stmt) {
        throw new Exception("Prepare album update failed: " . $conn->error);
    }

    $albName = $_POST['albName'];
    $albDescription = $_POST['albDescription'];
    $releaseDate = $_POST['releaseDate'];
    $price = (float)$_POST['price'];
    $albumCondition = $_POST['album_condition'];
    $fk_record_label_id = (int)$_POST['fk_record_label_id'];
    $fk_genre_id = (int)$_POST['fk_genre_id'];

    if ($imageProvided) {
        $uploadDir = 'assets/images/';
        $fileName = basename($_FILES['file']['name']);
        $uploadFile = $uploadDir . $fileName;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        if (!move_uploaded_file($_FILES['file']['tmp_name'], $uploadFile)) {
            throw new Exception("Failed to upload file.");
        }

        $stmt->bind_param(
            "sssdsiiisi",
            $albName,
            $albDescription,
            $releaseDate,
            $price,
            $albumCondition,
            $fk_record_label_id,
            $fk_genre_id,
            $fileName,
            $aid
        );
    } else {
        $stmt->bind_param(
            "sssdsiii",
            $albName,
            $albDescription,
            $releaseDate,
            $price,
            $albumCondition,
            $fk_record_label_id,
            $fk_genre_id,
            $aid
        );
    }

    $result = $stmt->execute();
    if (!$result) {
        throw new Exception("Album update failed: " . $stmt->error);
    }
    $stmt->close();

    // 3) Update artist details
    $updateArtistQuery = "UPDATE artist SET artName = ?, artDescription = ? WHERE id = ?";
    $artistStmt = $conn->prepare($updateArtistQuery);
    if (!$artistStmt) {
        throw new Exception("Prepare artist update failed: " . $conn->error);
    }
    $artName = $_POST['artName'];
    $artDescription = $_POST['artDescription'];
    $artistStmt->bind_param("ssi", $artName, $artDescription, $fk_artist_id);
    $artistResult = $artistStmt->execute();
    $artistStmt->close();

    if (!$artistResult) {
        throw new Exception("Artist update failed: " . $conn->error);
    }

    // Commit transaction
    $conn->commit();

    $_SESSION['status_message'] = "Album updated successfully!";
    header('Location: user');
    exit();

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    $_SESSION['status_message'] = "Error updating album: " . $e->getMessage();
    header('Location: user');
    exit();

} finally {
    $conn->close();
}
?>
