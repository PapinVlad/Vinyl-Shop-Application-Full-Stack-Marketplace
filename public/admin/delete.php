<?php
/**
 * Album and Artist Deletion Script
 *
 * This script allows administrators to delete an album and its associated artist
 * from the database. Only accessible to authenticated admin users.
 *
 * Features:
 * - Secure deletion of albums and related artists.
 * - Prepared statements to prevent SQL injection.
 * - Input validation and error handling.
 *
 * Note:
 * - Deleting an artist assumes the artist is not associated with other albums.
 */

session_start();
include 'config/dbConfig.php';

// Access control: ensure user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Access control: ensure user is an admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header('HTTP/1.1 403 Forbidden');
    die('Access Denied');
}

// Validate and sanitize album ID from query parameter
$aid = isset($_GET['aid']) ? (int)$_GET['aid'] : 0;
if ($aid <= 0) {
    die("Invalid album ID");
}

try {
    // Step 1: Fetch the artist ID associated with the album
    $getArtist = $conn->prepare("SELECT fk_artist_id FROM album WHERE id = ?");
    if (!$getArtist) {
        throw new Exception("Prepare failed (getArtist): " . $conn->error);
    }
    $getArtist->bind_param("i", $aid);
    $getArtist->execute();
    $res = $getArtist->get_result();
    $row = $res->fetch_assoc();
    $getArtist->close();

    if (!$row) {
        throw new Exception("No album found with ID $aid");
    }
    $artistId = $row['fk_artist_id'];

    // Step 2: Delete the album
    $stmtAlbum = $conn->prepare("DELETE FROM album WHERE id = ?");
    if (!$stmtAlbum) {
        throw new Exception("Prepare failed (delete album): " . $conn->error);
    }
    $stmtAlbum->bind_param("i", $aid);
    $stmtAlbum->execute();
    $stmtAlbum->close();

    // Step 3: Delete the artist (if not associated with other albums)
    if ($artistId) {
        $stmtArtist = $conn->prepare("DELETE FROM artist WHERE id = ?");
        if (!$stmtArtist) {
            throw new Exception("Prepare failed (delete artist): " . $conn->error);
        }
        $stmtArtist->bind_param("i", $artistId);
        $stmtArtist->execute();
        $stmtArtist->close();
    }
} catch (Exception $e) {
    // Handle errors gracefully
    die("Error deleting album and artist: " . $e->getMessage());
}

// Close database connection
$conn->close();

// Redirect back to the pending page
header('Location: pending');
exit();
?>
