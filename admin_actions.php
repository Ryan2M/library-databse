<?php
require_once 'dbconnect.php';
session_start();

// Only admin allowed
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

// CSRF check
$token = $_POST['csrf_token'] ?? '';
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    $msg = urlencode('Invalid CSRF token');
    header('Location: list_users.php?msg=' . $msg . '&type=error');
    exit;
}

$action = $_POST['action'] ?? '';
$targetId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;

if ($targetId <= 0) {
    $msg = urlencode('Invalid user id');
    header('Location: list_users.php?msg=' . $msg . '&type=error');
    exit;
}

// Prevent admin from deleting or changing their own role
if ($targetId === (int)($_SESSION['user_id'])) {
    $msg = urlencode('You cannot modify your own account here');
    header('Location: list_users.php?msg=' . $msg . '&type=error');
    exit;
}

if ($action === 'promote') {
    $newRole = 'admin';
    $stmt = mysqli_prepare($conn, 'UPDATE Users SET Role = ? WHERE UserID = ?');
    mysqli_stmt_bind_param($stmt, 'si', $newRole, $targetId);
    if (mysqli_stmt_execute($stmt)) {
        $msg = urlencode('User promoted to admin');
        header('Location: list_users.php?msg=' . $msg . '&type=success');
        exit;
    } else {
        $msg = urlencode('Database error: ' . mysqli_stmt_error($stmt));
        header('Location: list_users.php?msg=' . $msg . '&type=error');
    }
    mysqli_stmt_close($stmt);
    exit;
}

if ($action === 'demote') {
    $newRole = 'user';
    $stmt = mysqli_prepare($conn, 'UPDATE Users SET Role = ? WHERE UserID = ?');
    mysqli_stmt_bind_param($stmt, 'si', $newRole, $targetId);
    if (mysqli_stmt_execute($stmt)) {
        $msg = urlencode('User demoted to user');
        header('Location: list_users.php?msg=' . $msg . '&type=success');
        exit;
    } else {
        $msg = urlencode('Database error: ' . mysqli_stmt_error($stmt));
        header('Location: list_users.php?msg=' . $msg . '&type=error');
    }
    mysqli_stmt_close($stmt);
    exit;
}

if ($action === 'delete') {
    $stmt = mysqli_prepare($conn, 'DELETE FROM Users WHERE UserID = ?');
    mysqli_stmt_bind_param($stmt, 'i', $targetId);
    if (mysqli_stmt_execute($stmt)) {
        $msg = urlencode('User deleted');
        header('Location: list_users.php?msg=' . $msg . '&type=success');
        exit;
    } else {
        $msg = urlencode('Database error: ' . mysqli_stmt_error($stmt));
        header('Location: list_users.php?msg=' . $msg . '&type=error');
    }
    mysqli_stmt_close($stmt);
    exit;
}

// Unknown action
$msg = urlencode('Unknown action');
header('Location: list_users.php?msg=' . $msg . '&type=error');
exit;
?>