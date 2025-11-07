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
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['Title'];
    $author = $_POST['Author'];
    $year = $_POST['YearPublished'];
    $category = $_POST['Category'];

    $stmt = $conn->prepare("INSERT INTO books (Title, Author, YearPublished, Category) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $title, $author, $year, $category);
    $stmt->execute();
    $stmt->close();

    header("Location: books.php");
    exit();
}
?>

<form method="post">
    <h2>Add New Book</h2>
    <input type="text" name="Title" placeholder="Title" required><br>
    <input type="text" name="Author" placeholder="Author" required><br>
    <input type="number" name="YearPublished" placeholder="Year Published" required><br>
    <input type="text" name="Category" placeholder="Category" required><br>
    <button type="submit">Add Book</button>
</form>
