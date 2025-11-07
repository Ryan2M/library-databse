<?php
// dbconnect.php - create and return a mysqli connection in $conn
$servername = "localhost";
$username = "root";
$password = "password";
$database = "library_db";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    // For security, avoid outputting DB details in production. This is helpful for dev.
    die("Database connection failed: " . mysqli_connect_error());
}

// $conn is available to including scripts
?>