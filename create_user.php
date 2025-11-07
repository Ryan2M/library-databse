<?php
// Simple user creation form and handler with CSRF protection
require_once 'dbconnect.php';
session_start();

// CSRF token helper
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token';
    }

    $username = trim($_POST['Username'] ?? '');
    $email = trim($_POST['Email'] ?? '');
    $password = $_POST['Password'] ?? '';
    $role = trim($_POST['Role'] ?? 'user');
    $datecreated = trim($_POST['DateCreated'] ?? '');

    if ($username === '' || strlen($username) < 2) $errors[] = 'Username required';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if ($password === '' || strlen($password) < 8) $errors[] = 'Password of 8+ chars required';
    if ($datecreated === '' || !strtotime($datecreated)) $errors[] = 'Valid DateCreated required';

    // Uniqueness checks
    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, 'SELECT UserID FROM Users WHERE Username = ? OR Email = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'ss', $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'Username or Email already exists';
        }
        mysqli_stmt_close($stmt);
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, 'INSERT INTO Users (Username, Email, Password, Role, DateCreated) VALUES (?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sssss', $username, $email, $hash, $role, $datecreated);
        if (mysqli_stmt_execute($stmt)) {
            $success = 'User created successfully (UserID: ' . mysqli_insert_id($conn) . ')';
            // regenerate token to avoid replay
            $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
        } else {
            $errors[] = 'Insert failed: ' . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }
}

$token = csrf_token();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Create User</title>
  <style>body{font-family:Arial;margin:20px}.err{background:#fee2e2;padding:10px;border-radius:6px}.ok{background:#dcfce7;padding:10px;border-radius:6px}</style>
</head>
<body>
  <h1>Create User</h1>
  <?php if ($errors): ?>
    <div class="err"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="ok"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>

  <form method="post" action="create_user.php">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
    <label>Username<br><input name="Username" required></label><br>
    <label>Email<br><input name="Email" type="email" required></label><br>
    <label>Password<br><input name="Password" type="password" required></label><br>
    <label>Role<br>
      <select name="Role"><option value="user">user</option><option value="admin">admin</option></select>
    </label><br>
    <label>DateCreated<br><input name="DateCreated" type="date" required value="<?php echo date('Y-m-d'); ?>"></label><br>
    <button type="submit">Create</button>
  </form>

  <p><a href="list_users.php">Back to list</a></p>
</body>
</html>
<?php
mysqli_close($conn);
?>