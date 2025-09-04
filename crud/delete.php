<?php
include '../includes/config.php';
include '../includes/auth.php';

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// Try deleting the post
mysqli_query($conn, "DELETE FROM posts WHERE id=$id");

// Always go back to index.php
header("Location: index.php");
exit();
?>
