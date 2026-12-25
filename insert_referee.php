<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: add_referee.php'); exit; }
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$sport_ids = array_values(array_unique(array_map('intval', $_POST['sport_ids'] ?? [])));
if ($first_name === '' || $last_name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || count($sport_ids) === 0) {
    $_SESSION['message'] = 'Enter referee details and choose at least one qualified sport.';
    header('Location: add_referee.php'); exit;
}
mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, 'INSERT INTO referees (first_name, last_name, email) VALUES (?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'sss', $first_name, $last_name, $email);
    mysqli_stmt_execute($stmt);
    $referee_id = mysqli_insert_id($conn);
    $qualification = mysqli_prepare($conn, 'INSERT INTO referee_sports (referee_id, sport_id) SELECT ?, sport_id FROM sports WHERE sport_id = ? AND is_active = 1');
    foreach ($sport_ids as $sport_id) {
        mysqli_stmt_bind_param($qualification, 'ii', $referee_id, $sport_id);
        mysqli_stmt_execute($qualification);
    }
    mysqli_commit($conn);
    $_SESSION['message'] = 'Referee and qualifications saved.';
    header('Location: referees.php');
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = 'Could not save referee. The email may already be in use.';
    header('Location: add_referee.php');
}
exit;
?>
