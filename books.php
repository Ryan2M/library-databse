<?php
session_start();
require_once 'dbconnect.php';

// Check if logged in
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM books ORDER BY Title ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books</title>
    <style>
        body { background-color: #e6f7ff; font-family: Arial, Helvetica, sans-serif; margin: 0; }
        .navbar { background-color: #05445E; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; font-weight: bold; }
        .navbar a:hover { text-decoration: underline; }
        .container { max-width: 1000px; margin: 40px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { color: #05445E; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 10px; border-bottom: 1px solid #cfd8dc; text-align: left; }
        th { background-color: #05445E; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .back-btn { display: inline-block; margin-bottom: 15px; background-color: #05445E; color: white; padding: 8px 16px; border-radius: 4px; text-decoration: none; }
        .back-btn:hover { background-color: #036280; }
    </style>
</head>
<body>
<div class="navbar">
    <h2>📚 Library Dashboard</h2>
    <div>
        <a href="dashboard.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1>Books</h1>
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Book ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Year Published</th>
                    <th>Category</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['BookID']) ?></td>
                        <td><?= htmlspecialchars($row['Title']) ?></td>
                        <td><?= htmlspecialchars($row['Author']) ?></td>
                        <td><?= htmlspecialchars($row['YearPublished']) ?></td>
                        <td><?= htmlspecialchars($row['Category']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#777;">No books found.</p>
    <?php endif; ?>
</div>
</body>
</html>
