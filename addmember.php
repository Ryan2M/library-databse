<?php
session_start();
if (!isset($_SESSION['UserID']) || strtolower($_SESSION['Role']) !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost','root','password','library_db');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $FullName = $_POST['FullName'];
    $Gender = $_POST['Gender'];
    $Age = $_POST['Age'];
    $City = $_POST['City'];
    $MembershipDate = $_POST['MembershipDate'];

    $stmt = $conn->prepare("INSERT INTO members (FullName, Gender, Age, City, MembershipDate) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $FullName, $Gender, $Age, $City, $MembershipDate);
    $stmt->execute();
    $stmt->close();

    header("Location: members.php");
    exit();
}
?>
<form method="post">
    <h2>Add New Member</h2>
    <input type="text" name="FullName" placeholder="Full Name" required><br>
    <input type="text" name="Gender" placeholder="Gender" required><br>
    <input type="number" name="Age" placeholder="Age" required><br>
    <input type="text" name="City" placeholder="City" required><br>
    <input type="date" name="MembershipDate" required><br>
    <button type="submit">Add Member</button>
</form>
