<?php
$host = "localhost";       // Default host
$user = "root";            // Default user for XAMPP
$password = "";            // No password in XAMPP
$db = "blog";              // Your database name

// Connect to MySQL
$conn = mysqli_connect($host, $user, $password, $db);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
