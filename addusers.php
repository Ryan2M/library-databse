<?php
session_start();
if (!isset($_SESSION['UserID']) || strtolower($_SESSION['Role']) !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost','root','password','library_db');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Username = $_POST['Username'];
    $Password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    $Role = $_POST['Role'];

    $stmt = $conn->prepare("INSERT INTO users (Username, Password, Role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $Username, $Password, $Role);
    $stmt->execute();
    $stmt->close();

    header("Location: users.php");
    exit();
}
?>
<form method="post">
    <h2>Add New User</h2>
    <input type="text" name="Username" placeholder="Username" required><br>
    <input type="password" name="Password" placeholder="Password" required><br>
    <select name="Role" required>
        <option value="admin">Admin</option>
        <option value="member">Member</option>
    </select><br>
    <button type="submit">Add User</button>
</form>
