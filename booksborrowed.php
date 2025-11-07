<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['UserID'];
$username = $_SESSION['Username'];
$role = strtolower($_SESSION['Role']); // normalize role
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$recordsPerPage = 10;
$offset = ($page - 1) * $recordsPerPage;

// Database connection (replace with your credentials)
$host = 'localhost';
$user = 'root';
$pass = 'password'; // your MySQL password
$dbname = 'library_db'; // your database name

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Count total records for pagination
if ($role === 'admin') {
  $countSql = "SELECT COUNT(*) AS total
             FROM booksborrowed bb
             JOIN books b ON bb.BookID = b.BookID
             JOIN members m ON bb.MemberID = m.MemberID
             WHERE b.Title LIKE ? OR m.FullName LIKE ?";
$stmtCount = $conn->prepare($countSql);
    $searchParam = "%$search%";
    $stmtCount->bind_param("ss", $searchParam, $searchParam);
} else {
    $countSql = "SELECT COUNT(*) AS total
             FROM booksborrowed bb
             JOIN books b ON bb.BookID = b.BookID
             WHERE bb.MemberID = ? AND b.Title LIKE ?";

    $stmtCount = $conn->prepare($countSql);
    $searchParam = "%$search%";
    $stmtCount->bind_param("is", $userId, $searchParam);
}

$stmtCount->execute();
$totalRecords = $stmtCount->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $recordsPerPage);
$stmtCount->close();

// Fetch borrowed books with limit for pagination
if ($role === 'admin') {
    $sql = "SELECT bb.BorrowID AS borrow_id, b.Title AS book_title, m.FullName AS member_name, bb.BorrowDate, bb.ReturnDate
        FROM booksborrowed bb
        JOIN books b ON bb.BookID = b.BookID
        JOIN members m ON bb.MemberID = m.MemberID
        WHERE b.Title LIKE ? OR m.FullName LIKE ?
        ORDER BY bb.BorrowDate DESC
        LIMIT ?, ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssii", $searchParam, $searchParam, $offset, $recordsPerPage);
} else {
   $sql = "SELECT bb.BorrowID AS borrow_id, b.Title AS book_title, bb.BorrowDate, bb.ReturnDate
        FROM booksborrowed bb
        JOIN books b ON bb.BookID = b.BookID
        WHERE bb.MemberID = ? AND b.Title LIKE ?
        ORDER BY bb.BorrowDate DESC
        LIMIT ?, ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isii", $userId, $searchParam, $offset, $recordsPerPage);
}

$stmt->execute();
$borrowedBooks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Borrowed Books</title>
<style>
body { font-family: Arial, Helvetica, sans-serif; background: #e6f7ff; margin: 0; }
.navbar { background-color: #05445E; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
.navbar a { color: white; text-decoration: none; margin-left: 15px; font-weight: bold; }
.navbar a:hover { text-decoration: underline; }
.container { max-width: 1000px; margin: 40px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
h1 { text-align: center; color: #05445E; }
form { text-align: center; margin-bottom: 20px; }
input[type="text"] { padding: 8px; width: 250px; border-radius: 4px; border: 1px solid #cfd8dc; }
input[type="submit"] { padding: 8px 16px; border-radius: 4px; border: none; background-color: #05445E; color: white; cursor: pointer; }
input[type="submit"]:hover { background-color: #032c3e; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { padding: 10px; border: 1px solid #cfd8dc; text-align: left; }
th { background-color: #05445E; color: white; }
tr:nth-child(even) { background-color: #f0f8ff; }
.pagination { text-align: center; margin-top: 20px; }
.pagination a { margin: 0 5px; padding: 8px 12px; text-decoration: none; background-color: #05445E; color: white; border-radius: 4px; }
.pagination a:hover { background-color: #032c3e; }
.pagination .current { background-color: #032c3e; }
footer { text-align: center; margin-top: 40px; color: #555; }
</style>
</head>
<body>

<div class="navbar">
    <h2>📚 Library Dashboard</h2>
    <div>
        <a href="dashboard.php">Home</a>
        <a href="books.php">Books</a>
        <a href="members.php">Members</a>
        <?php if ($role === 'admin'): ?>
            <a href="users.php">Users</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1><?= $role === 'admin' ? 'All Borrowed Books' : 'My Borrowed Books' ?></h1>

    <!-- Search Form -->
    <form method="get" action="">
        <input type="text" name="search" placeholder="Search by book or member" value="<?= htmlspecialchars($search) ?>">
        <input type="submit" value="Search">
    </form>

    <?php if (count($borrowedBooks) === 0): ?>
        <p>No borrowed books found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Book Title</th>
                    <?php if ($role === 'admin'): ?>
                        <th>Member</th>
                    <?php endif; ?>
                    <th>Borrow Date</th>
                    <th>Return Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($borrowedBooks as $index => $book): ?>
                    <tr>
                        <td><?= $offset + $index + 1 ?></td>
                        <td><?= htmlspecialchars($book['book_title']) ?></td>
                        <?php if ($role === 'admin'): ?>
                            <td><?= htmlspecialchars($book['member_name'] . ' ') ?></td>
                        <?php endif; ?>
                        <td><?= htmlspecialchars($book['BorrowDate']) ?></td>
                        <td><?= htmlspecialchars($book['ReturnDate'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?search=<?= urlencode($search) ?>&page=<?= $i ?>" class="<?= $i === $page ? 'current' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

<footer>
    <p>Library Management System © <?= date("Y") ?></p>
</footer>

</body>
</html>
