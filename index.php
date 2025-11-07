<?php
// index.php - handler for Users table
require_once 'dbconnect.php'; // $conn created here

function show_error_and_exit($message) {
    $safe = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    echo "<!doctype html><html><head><meta charset=\"utf-8\"><title>Error</title></head><body>";
    echo "<div style='max-width:700px;margin:40px auto;font-family:Arial,sans-serif;'>";
    echo "<h1 style='color:#b91c1c'>Error</h1>";
    echo "<div style='padding:12px;background:#fee2e2;border-radius:6px;'>$safe</div>";
    echo "<p><a href='index.html'>Back to form</a></p>";
    echo "</div></body></html>";
    if (isset($GLOBALS['conn']) && $GLOBALS['conn']) {
        mysqli_close($GLOBALS['conn']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

// Read & sanitize inputs matching DB columns: Username, Email, Password, Role, DateCreated
$username = trim($_POST['Username'] ?? '');
$email = trim($_POST['Email'] ?? '');
$password = $_POST['Password'] ?? '';
$role = trim($_POST['Role'] ?? 'user');
$datecreated = trim($_POST['DateCreated'] ?? '');

$errors = [];
if ($username === '' || strlen($username) < 2 || strlen($username) > 100) {
    $errors[] = 'Username must be between 2 and 100 characters.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid email address.';
}
if ($password === '' || strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters long.';
}
if ($role === '') {
    $errors[] = 'Role is required.';
}
if ($datecreated === '' || !strtotime($datecreated)) {
    $errors[] = 'Please provide a valid DateCreated.';
}

if (!empty($errors)) {
    show_error_and_exit(implode('<br>', $errors));
}

// Hash the password before storing
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Use prepared statement to insert into Users table
$stmt = mysqli_prepare($conn, "INSERT INTO Users (Username, Email, Pasword, Role, DateCreated) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    show_error_and_exit('Database prepare error: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 'sssss', $username, $email, $password_hash, $role, $datecreated);
$ok = mysqli_stmt_execute($stmt);
if (!$ok) {
    show_error_and_exit('Database execute error: ' . mysqli_stmt_error($stmt));
}

$user_id = mysqli_insert_id($conn);

// Display success
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>User Created</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#e6f7ff;margin:0;padding:20px}
    .card{max-width:720px;margin:32px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,.06)}
    h1{color:#05445E}
    .row{display:flex;gap:12px;flex-wrap:wrap}
    .item{flex:1 1 220px;background:#f8fafc;padding:10px;border-radius:6px}
    .label{font-weight:700;color:#05445E}
    .back{display:inline-block;margin-top:18px;padding:10px 14px;background:#0284C7;color:#fff;border-radius:6px;text-decoration:none}
  </style>
</head>
<body>
  <div class="card">
    <h1>User Created</h1>
    <p>New user inserted with UserID: <strong><?php echo htmlspecialchars($user_id); ?></strong></p>
    <div class="row">
      <div class="item"><div class="label">Username</div><div><?php echo htmlspecialchars($username); ?></div></div>
      <div class="item"><div class="label">Email</div><div><?php echo htmlspecialchars($email); ?></div></div>
      <div class="item"><div class="label">Role</div><div><?php echo htmlspecialchars($role); ?></div></div>
      <div class="item"><div class="label">DateCreated</div><div><?php echo htmlspecialchars($datecreated); ?></div></div>
    </div>
    <a class="back" href="index.html">Back to form</a>
  </div>
</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
