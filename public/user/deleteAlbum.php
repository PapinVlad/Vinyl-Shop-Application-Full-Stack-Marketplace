<?php
/**
 * Delete Album Handler
 *
 * This script handles the deletion of an album and, optionally, its associated artist.
 * Features:
 * - Deletes album record from the database.
 * - Deletes the associated artist record if the artist is not linked to other albums.
 * - Implements error handling to ensure safe execution.
 *
 * Security:
 * - Session-based access control to ensure only logged-in users can delete albums.
 * - Input validation for album ID.
 * - Prepared statements to protect against SQL injection.
 */

session_start();
include 'config/dbConfig.php';

// Verify user login status
if (!isset($_SESSION['loggedin'])) {
    header('Location: login');
    exit();
}

// Validate album ID
$aid = isset($_GET['aid']) ? (int)$_GET['aid'] : 0;
if ($aid <= 0) {
    die("Invalid album ID.");
}

try {
    // 1) Fetch the associated artist ID for the album
    $getArtistSql = "SELECT fk_artist_id FROM album WHERE id = ?";
    $getArtistStmt = $conn->prepare($getArtistSql);
    if (!$getArtistStmt) {
        throw new Exception("Prepare getArtist failed: " . $conn->error);
    }
    $getArtistStmt->bind_param("i", $aid);
    $getArtistStmt->execute();
    $res = $getArtistStmt->get_result();
    $row = $res->fetch_assoc();
    $getArtistStmt->close();

    if (!$row) {
        throw new Exception("No album found with id = " . $aid);
    }

    $artistId = $row['fk_artist_id'];

    // 2) Delete the album
    $deleteAlbumSql = "DELETE FROM album WHERE id = ?";
    $deleteAlbumStmt = $conn->prepare($deleteAlbumSql);
    if (!$deleteAlbumStmt) {
        throw new Exception("Prepare deleteAlbum failed: " . $conn->error);
    }
    $deleteAlbumStmt->bind_param("i", $aid);
    $deleteAlbumStmt->execute();
    if ($deleteAlbumStmt->affected_rows < 1) {
        throw new Exception("No rows affected: Album with ID " . $aid . " might not exist.");
    }
    $deleteAlbumStmt->close();

    // 3) Delete the artist if no other albums are linked to them
    if ($artistId) {
        $checkArtistSql = "SELECT COUNT(*) AS count FROM album WHERE fk_artist_id = ?";
        $checkArtistStmt = $conn->prepare($checkArtistSql);
        if (!$checkArtistStmt) {
            throw new Exception("Prepare checkArtist failed: " . $conn->error);
        }
        $checkArtistStmt->bind_param("i", $artistId);
        $checkArtistStmt->execute();
        $artistResult = $checkArtistStmt->get_result();
        $artistCount = $artistResult->fetch_assoc()['count'];
        $checkArtistStmt->close();

        if ($artistCount == 0) {
            $deleteArtistSql = "DELETE FROM artist WHERE id = ?";
            $deleteArtistStmt = $conn->prepare($deleteArtistSql);
            if (!$deleteArtistStmt) {
                throw new Exception("Prepare deleteArtist failed: " . $conn->error);
            }
            $deleteArtistStmt->bind_param("i", $artistId);
            $deleteArtistStmt->execute();
            $deleteArtistStmt->close();
        }
    }

} catch (Exception $e) {
    die("Error deleting album and artist: " . $e->getMessage());
}

// Close the database connection
$conn->close();

// Redirect to the user page
header('Location: user');
exit();
?>
