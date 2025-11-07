<?php
session_start();
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['Username'];
$role = strtolower($_SESSION['Role']);

$host = 'localhost';
$user = 'root';
$pass = 'password';
$dbname = 'library_db';
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Admin Actions
if ($role === 'admin') {

    // Add Book
    if (isset($_POST['add_book'])) {
        $stmt = $conn->prepare("INSERT INTO books (Title, Author, YearPublished, Category) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $_POST['Title'], $_POST['Author'], $_POST['YearPublished'], $_POST['Category']);
        $stmt->execute();
        $stmt->close();
    }

    // Edit Book
    if (isset($_POST['edit_book'])) {
        $stmt = $conn->prepare("UPDATE books SET Title=?, Author=?, YearPublished=?, Category=? WHERE BookID=?");
        $stmt->bind_param("ssisi", $_POST['Title'], $_POST['Author'], $_POST['YearPublished'], $_POST['Category'], $_POST['BookID']);
        $stmt->execute();
        $stmt->close();
    }

    // Delete Book
    if (isset($_GET['delete_book'])) {
        $stmt = $conn->prepare("DELETE FROM books WHERE BookID=?");
        $stmt->bind_param("i", $_GET['delete_book']);
        $stmt->execute();
        $stmt->close();
    }

    // Add Member
    if (isset($_POST['add_member'])) {
        $stmt = $conn->prepare("INSERT INTO members (FullName, Gender, Age, City, MembershipDate) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $_POST['FullName'], $_POST['Gender'], $_POST['Age'], $_POST['City'], $_POST['MembershipDate']);
        $stmt->execute();
        $stmt->close();
    }

    // Edit Member
    if (isset($_POST['edit_member'])) {
        $stmt = $conn->prepare("UPDATE members SET FullName=?, Gender=?, Age=?, City=?, MembershipDate=? WHERE MemberID=?");
        $stmt->bind_param("ssissi", $_POST['FullName'], $_POST['Gender'], $_POST['Age'], $_POST['City'], $_POST['MembershipDate'], $_POST['MemberID']);
        $stmt->execute();
        $stmt->close();
    }

    // Delete Member (delete borrowed books first)
    if (isset($_GET['delete_member'])) {
        $stmt = $conn->prepare("DELETE FROM booksborrowed WHERE MemberID=?");
        $stmt->bind_param("i", $_GET['delete_member']);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare("DELETE FROM members WHERE MemberID=?");
        $stmt->bind_param("i", $_GET['delete_member']);
        $stmt->execute();
        $stmt->close();
    }

    // Add User
    if (isset($_POST['add_user'])) {
        $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (Username, Password, Role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $_POST['Username'], $password, $_POST['Role']);
        $stmt->execute();
        $stmt->close();
    }

    // Edit User
    if (isset($_POST['edit_user'])) {
        if (!empty($_POST['Password'])) {
            $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET Username=?, Role=?, Password=? WHERE UserID=?");
            $stmt->bind_param("sssi", $_POST['Username'], $_POST['Role'], $password, $_POST['UserID']);
        } else {
            $stmt = $conn->prepare("UPDATE users SET Username=?, Role=? WHERE UserID=?");
            $stmt->bind_param("ssi", $_POST['Username'], $_POST['Role'], $_POST['UserID']);
        }
        $stmt->execute();
        $stmt->close();
    }

    // Delete User
    if (isset($_GET['delete_user'])) {
        $stmt = $conn->prepare("DELETE FROM users WHERE UserID=?");
        $stmt->bind_param("i", $_GET['delete_user']);
        $stmt->execute();
        $stmt->close();
    }
}

// Pagination & Search Setup
$limit = 10;

// Books
$page_books = isset($_GET['page_books']) ? (int)$_GET['page_books'] : 1;
$offset_books = ($page_books - 1) * $limit;
$search_books = isset($_GET['search_books']) ? "%".$_GET['search_books']."%" : "%";

$stmt = $conn->prepare("SELECT * FROM books WHERE Title LIKE ? OR Author LIKE ? OR Category LIKE ? ORDER BY Title ASC LIMIT ?, ?");
$stmt->bind_param("sssii", $search_books, $search_books, $search_books, $offset_books, $limit);
$stmt->execute();
$books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total_books = $conn->prepare("SELECT COUNT(*) as cnt FROM books WHERE Title LIKE ? OR Author LIKE ? OR Category LIKE ?");
$total_books->bind_param("sss", $search_books, $search_books, $search_books);
$total_books->execute();
$total_books_count = $total_books->get_result()->fetch_assoc()['cnt'];
$total_books->close();
$total_pages_books = ceil($total_books_count / $limit);

// Members
$page_members = isset($_GET['page_members']) ? (int)$_GET['page_members'] : 1;
$offset_members = ($page_members - 1) * $limit;
$search_members = isset($_GET['search_members']) ? "%".$_GET['search_members']."%" : "%";

$stmt = $conn->prepare("SELECT * FROM members WHERE FullName LIKE ? OR City LIKE ? ORDER BY FullName ASC LIMIT ?, ?");
$stmt->bind_param("ssii", $search_members, $search_members, $offset_members, $limit);
$stmt->execute();
$members = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total_members = $conn->prepare("SELECT COUNT(*) as cnt FROM members WHERE FullName LIKE ? OR City LIKE ?");
$total_members->bind_param("ss", $search_members, $search_members);
$total_members->execute();
$total_members_count = $total_members->get_result()->fetch_assoc()['cnt'];
$total_members->close();
$total_pages_members = ceil($total_members_count / $limit);

// Users
$page_users = isset($_GET['page_users']) ? (int)$_GET['page_users'] : 1;
$offset_users = ($page_users - 1) * $limit;
$search_users = isset($_GET['search_users']) ? "%".$_GET['search_users']."%" : "%";

$stmt = $conn->prepare("SELECT UserID, Username, Role FROM users WHERE Username LIKE ? OR Role LIKE ? ORDER BY Username ASC LIMIT ?, ?");
$stmt->bind_param("ssii", $search_users, $search_users, $offset_users, $limit);
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total_users = $conn->prepare("SELECT COUNT(*) as cnt FROM users WHERE Username LIKE ? OR Role LIKE ?");
$total_users->bind_param("ss", $search_users, $search_users);
$total_users->execute();
$total_users_count = $total_users->get_result()->fetch_assoc()['cnt'];
$total_users->close();
$total_pages_users = ceil($total_users_count / $limit);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library Dashboard</title>
<style>
body { font-family: Arial, Helvetica, sans-serif; background: #e6f7ff; margin: 0; }
.navbar { background-color: #05445E; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
.navbar a { color: white; text-decoration: none; margin-left: 15px; font-weight: bold; }
.navbar a:hover { text-decoration: underline; }
.container { max-width: 1200px; margin: 40px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
h1 { text-align: center; color: #05445E; }
.welcome { text-align: center; margin-top: 10px; font-size: 18px; }
.cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-top: 30px; }
.card { background-color: #f0f8ff; border: 1px solid #cfd8dc; border-radius: 8px; padding: 20px; text-align: center; transition: transform 0.2s ease, box-shadow 0.2s ease; }
.card:hover { transform: translateY(-4px); box-shadow: 0 4px 10px rgba(0,0,0,0.15); }
.card a { text-decoration: none; color: #05445E; font-weight: bold; font-size: 16px; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { padding: 8px; border: 1px solid #cfd8dc; text-align: left; }
th { background-color: #05445E; color: white; }
tr:nth-child(even) { background-color: #f0f8ff; }
.delete-link { color: red; text-decoration: none; font-weight: bold; }
.delete-link:hover { text-decoration: underline; }
form.inline-form { display: flex; gap: 5px; flex-wrap: wrap; }
form.inline-form input, form.inline-form select, form.inline-form button { padding: 3px 5px; font-size: 14px; }
.pagination a { margin: 0 3px; text-decoration: none; color: #05445E; font-weight: bold; }
.pagination a.current { text-decoration: underline; }
footer { text-align: center; margin-top: 40px; color: #555; }
</style>
</head>
<body>

<div class="navbar">
    <h2>📚 Library Dashboard</h2>
    <div>
        <a href="dashboard.php">Home</a>
        <a href="booksborrowed.php"><?= $role==='admin'?'Borrowed Books':'My Borrowed Books' ?></a>
        <?php if($role==='admin'): ?><a href="migrate_create_login_attempts.php">Manage Login Attempts</a><?php endif; ?>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
<h1>Welcome, <?= htmlspecialchars($username) ?>!</h1>
<p class="welcome">Role: <strong><?= htmlspecialchars(ucfirst($role)) ?></strong></p>

<?php if($role==='admin'): ?>

<h2>Books Management</h2>
<form method="get" style="margin-bottom:5px;">
    <input type="text" name="search_books" placeholder="Search books..." value="<?= isset($_GET['search_books'])?htmlspecialchars($_GET['search_books']):'' ?>">
    <button type="submit">Search</button>
</form>
<form method="post" class="inline-form">
    <input type="text" name="Title" placeholder="Title" required>
    <input type="text" name="Author" placeholder="Author" required>
    <input type="number" name="YearPublished" placeholder="Year" required>
    <input type="text" name="Category" placeholder="Category" required>
    <button type="submit" name="add_book">Add Book</button>
</form>
<table>
<tr><th>Title</th><th>Author</th><th>Year</th><th>Category</th><th>Actions</th></tr>
<?php foreach($books as $b): ?>
<tr>
<form method="post" class="inline-form">
<td><input name="Title" value="<?= htmlspecialchars($b['Title']) ?>"></td>
<td><input name="Author" value="<?= htmlspecialchars($b['Author']) ?>"></td>
<td><input type="number" name="YearPublished" value="<?= htmlspecialchars($b['YearPublished']) ?>"></td>
<td><input name="Category" value="<?= htmlspecialchars($b['Category']) ?>"></td>
<td>
<input type="hidden" name="BookID" value="<?= $b['BookID'] ?>">
<button type="submit" name="edit_book">Edit</button> |
<a class="delete-link" href="?delete_book=<?= $b['BookID'] ?>&search_books=<?= urlencode($_GET['search_books'] ?? '') ?>" onclick="return confirm('Delete this book?')">Delete</a>
</td>
</form>
</tr>
<?php endforeach; ?>
</table>
<div class="pagination">
<?php for($i=1;$i<=$total_pages_books;$i++): ?>
<a href="?page_books=<?= $i ?>&search_books=<?= urlencode($_GET['search_books'] ?? '') ?>" class="<?= ($i==$page_books)?'current':'' ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

<h2>Members Management</h2>
<form method="get" style="margin-bottom:5px;">
    <input type="text" name="search_members" placeholder="Search members..." value="<?= isset($_GET['search_members'])?htmlspecialchars($_GET['search_members']):'' ?>">
    <button type="submit">Search</button>
</form>
<form method="post" class="inline-form">
    <input type="text" name="FullName" placeholder="Full Name" required>
    <input type="text" name="Gender" placeholder="Gender" required>
    <input type="number" name="Age" placeholder="Age" required>
    <input type="text" name="City" placeholder="City" required>
    <input type="date" name="MembershipDate" required>
    <button type="submit" name="add_member">Add Member</button>
</form>
<table>
<tr><th>Full Name</th><th>Gender</th><th>Age</th><th>City</th><th>Membership Date</th><th>Actions</th></tr>
<?php foreach($members as $m): ?>
<tr>
<form method="post" class="inline-form">
<td><input name="FullName" value="<?= htmlspecialchars($m['FullName']) ?>"></td>
<td><input name="Gender" value="<?= htmlspecialchars($m['Gender']) ?>"></td>
<td><input type="number" name="Age" value="<?= htmlspecialchars($m['Age']) ?>"></td>
<td><input name="City" value="<?= htmlspecialchars($m['City']) ?>"></td>
<td><input type="date" name="MembershipDate" value="<?= htmlspecialchars($m['MembershipDate']) ?>"></td>
<td>
<input type="hidden" name="MemberID" value="<?= $m['MemberID'] ?>">
<button type="submit" name="edit_member">Edit</button> |
<a class="delete-link" href="?delete_member=<?= $m['MemberID'] ?>&search_members=<?= urlencode($_GET['search_members'] ?? '') ?>" onclick="return confirm('Delete this member?')">Delete</a>
</td>
</form>
</tr>
<?php endforeach; ?>
</table>
<div class="pagination">
<?php for($i=1;$i<=$total_pages_members;$i++): ?>
<a href="?page_members=<?= $i ?>&search_members=<?= urlencode($_GET['search_members'] ?? '') ?>" class="<?= ($i==$page_members)?'current':'' ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

<h2>Users Management</h2>
<form method="get" style="margin-bottom:5px;">
    <input type="text" name="search_users" placeholder="Search users..." value="<?= isset($_GET['search_users'])?htmlspecialchars($_GET['search_users']):'' ?>">
    <button type="submit">Search</button>
</form>
<form method="post" class="inline-form">
    <input type="text" name="Username" placeholder="Username" required>
    <select name="Role" required>
        <option value="admin">Admin</option>
        <option value="member">Member</option>
    </select>
    <input type="password" name="Password" placeholder="Password" required>
    <button type="submit" name="add_user">Add User</button>
</form>
<table>
<tr><th>Username</th><th>Role</th><th>Actions</th></tr>
<?php foreach($users as $u): ?>
<tr>
<form method="post" class="inline-form">
<td><input name="Username" value="<?= htmlspecialchars($u['Username']) ?>"></td>
<td>
<select name="Role">
<option value="admin" <?= $u['Role']==='admin'?'selected':'' ?>>Admin</option>
<option value="member" <?= $u['Role']==='member'?'selected':'' ?>>Member</option>
</select>
</td>
<td>
<input type="hidden" name="UserID" value="<?= $u['UserID'] ?>">
<input type="password" name="Password" placeholder="New password">
<button type="submit" name="edit_user">Edit</button> |
<a class="delete-link" href="?delete_user=<?= $u['UserID'] ?>&search_users=<?= urlencode($_GET['search_users'] ?? '') ?>" onclick="return confirm('Delete this user?')">Delete</a>
</td>
</form>
</tr>
<?php endforeach; ?>
</table>
<div class="pagination">
<?php for($i=1;$i<=$total_pages_users;$i++): ?>
<a href="?page_users=<?= $i ?>&search_users=<?= urlencode($_GET['search_users'] ?? '') ?>" class="<?= ($i==$page_users)?'current':'' ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

<?php endif; ?>

<footer>
<p>Library Management System © <?= date("Y") ?></p>
</footer>

</body>
</html>
