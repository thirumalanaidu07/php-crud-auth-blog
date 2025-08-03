<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get post ID from URL
$id = $_GET['id'] ?? null;

if ($id) {
    $user_id = $_SESSION['user_id'];

    // Delete the post only if it belongs to the logged-in user
    $query = "DELETE FROM posts WHERE id=$id AND user_id=$user_id";
    mysqli_query($conn, $query);
}

// Redirect back to index
header("Location: index.php");
exit;
?>
