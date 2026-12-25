<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$login_id = trim($_POST['login_id'] ?? '');
$email = trim($_POST['email'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$department = trim($_POST['department'] ?? '');
$batch_year = (int) ($_POST['batch_year'] ?? 0);
$date_value = $_POST['date_of_birth'] ?? '';
$date_of_birth = $date_value !== '' ? $date_value : null;
$password = $_POST['password'] ?? '';

if (strlen($password) < 8 || $batch_year < 2000 || $batch_year > 2100) {
    $_SESSION['message'] = 'Check the password and batch year, then try again.';
    header('Location: register.php');
    exit;
}

mysqli_begin_transaction($conn);
try {
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (login_id, first_name, last_name, email, password_hash, account_type)
            VALUES (?, ?, ?, ?, ?, 'Student')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'sssss', $login_id, $first_name, $last_name, $email, $password_hash);
    mysqli_stmt_execute($stmt);

    $stmt = mysqli_prepare($conn, 'INSERT INTO students (login_id, department, batch_year, date_of_birth) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'ssis', $login_id, $department, $batch_year, $date_of_birth);
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    $_SESSION['message'] = 'Student account created. Please log in.';
    header('Location: index.php');
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = 'Could not create account. Check that the login ID and email are unused.';
    header('Location: register.php');
}
exit;
?>
