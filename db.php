<?php
// db.php - Database connection file

$host = "localhost";
$user = "root";
$password = ""; // default is blank for XAMPP
$database = "inventory";

// Create the connection
$conn = mysqli_connect($host, $user, $password, $database);

// Check the connection
if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}
?>