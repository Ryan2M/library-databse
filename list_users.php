
<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['Username'];
$role = $_SESSION['Role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Dashboard</title>
    <style>
        body { background-color: #e6f7ff; font-family: Arial, Helvetica, sans-serif; margin: 0; }
        .navbar {
            background-color: #05445E;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h2 { margin: 0; }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }
        .navbar a:hover { text-decoration: underline; }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        h1 { color: #05445E; text-align: center; }
        .welcome { text-align: center; margin-top: 10px; font-size: 18px; }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .card {
            background-color: #f0f8ff;
            border: 1px solid #cfd8dc;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .card a {
            text-decoration: none;
            color: #05445E;
            font-weight: bold;
            font-size: 16px;
        }
        footer {
            text-align: center;
            margin-top: 40px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>📚 Library Dashboard</h2>
        <div>
            <a href="dashboard.php">Home</a>
            <?php if (strtolower($role) === 'admin'): ?>
                <a href="list_users.php">Users</a>
                <a href="create_user.php">Add User</a>
            <?php endif; ?>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>Welcome, <?= htmlspecialchars($username) ?>!</h1>
        <p class="welcome">Role: <strong><?= htmlspecialchars($role) ?></strong></p>

        <div class="cards">
            <?php if (strtolower($role) === 'admin'): ?>
                <div class="card">
                    <a href="list_users.php">👥 Manage Users</a>
                </div>
                <div class="card">
                    <a href="create_user.php">➕ Register New User</a>
                </div>
                <div class="card">
                    <a href="migrate_create_login_attempts.php">⚙️ Manage Login Attempts</a>
                </div>
            <?php else: ?>
                <div class="card">
                    <a href="#">📖 View My Borrowed Books</a>
                </div>
                <div class="card">
                    <a href="#">👤 Update My Profile</a>
                </div>
            <?php endif; ?>
            <div class="card">
                <a href="logout.php">🚪 Logout</a>
            </div>
        </div>
    </div>

    <footer>
        <p>Library Management System © <?= date("Y") ?></p>
    </footer>
</body>
</html>
