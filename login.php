<?php
session_start();
require_once 'dbconnect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // These match the HTML form input names below (lowercase)
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username !== '' && $password !== '') {
        $query = "SELECT * FROM users WHERE Username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Check plain-text password
            if ($user['Pasword'] === $password) {
                $_SESSION['UserID'] = $user['UserID'];
                $_SESSION['Username'] = $user['Username'];
                $_SESSION['Role'] = $user['Role'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Username not found.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Login</title>
    <style>
        body { background-color: #e6f7ff; font-family: Arial, Helvetica, sans-serif; }
        .container { max-width: 420px; margin: 80px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { text-align: center; color: #05445E; }
        label { display: block; margin-top: 12px; font-weight: 600; }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 8px 10px; margin-top: 6px;
            border: 1px solid #cfd8dc; border-radius: 4px; box-sizing: border-box;
        }
        button {
            background-color: #05445E; color: white; border: none;
            padding: 10px 20px; margin-top: 16px; width: 100%;
            border-radius: 4px; font-size: 16px; cursor: pointer;
        }
        button:hover { background-color: #036280; }
        .error { color: #b71c1c; text-align: center; margin-top: 10px; font-weight: bold; }
        .register { text-align: center; margin-top: 15px; }
        .register a { color: #05445E; text-decoration: none; font-weight: bold; }
        .register a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Library Login</h1>
        <form method="POST" action="">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Login</button>

            <?php if (!empty($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
        </form>
        <div class="register">
            <p>Don't have an account? <a href="create_user.php">Register Here</a></p>
        </div>
    </div>
</body>
</html>
