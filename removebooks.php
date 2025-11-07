<?php
session_start();
if (!isset($_SESSION['UserID']) || strtolower($_SESSION['Role']) !== 'admin') {
    header("Location: login.php");
    exit();
}

$host = 'localhost';
$user = 'root';
$pass = 'password';
$dbname = 'library_db';
$conn = new mysqli($host, $user, $pass, $dbname);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM books WHERE BookID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: books.php");
exit();

?>