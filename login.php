<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$login_id = trim($_POST['login_id'] ?? '');
$password = $_POST['password'] ?? '';

$sql = 'SELECT login_id, first_name, last_name, password_hash, account_type
        FROM users WHERE login_id = ?';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $login_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user || !password_verify($password, $user['password_hash'])) {
    $_SESSION['message'] = 'Login ID or password is incorrect.';
    header('Location: index.php');
    exit;
}

session_regenerate_id(true);
$_SESSION['login_id'] = $user['login_id'];
$_SESSION['name'] = $user['first_name'] . ' ' . $user['last_name'];
$_SESSION['account_type'] = $user['account_type'];
header('Location: home.php');
exit;
?>
