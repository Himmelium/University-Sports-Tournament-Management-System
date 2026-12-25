<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add_tournament.php'); exit;
}
$name = trim($_POST['name'] ?? '');
$sport_id = (int) ($_POST['sport_id'] ?? 0);
$registration_deadline = $_POST['registration_deadline'] ?? '';
$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$maximum_teams = ($_POST['maximum_teams'] ?? '') === '' ? null : (int) $_POST['maximum_teams'];
$status = $_POST['status'] ?? 'Planned';
$allowed_statuses = ['Planned', 'Open', 'In Progress', 'Completed', 'Cancelled'];
if ($name === '' || $start_date === '' || $end_date < $start_date || $registration_deadline > $start_date || !in_array($status, $allowed_statuses, true)) {
    $_SESSION['message'] = 'Check the tournament name, dates, and status.';
    header('Location: add_tournament.php'); exit;
}
$sport_check = mysqli_prepare($conn, 'SELECT sport_id FROM sports WHERE sport_id = ? AND is_active = 1');
mysqli_stmt_bind_param($sport_check, 'i', $sport_id);
mysqli_stmt_execute($sport_check);
if (!mysqli_fetch_assoc(mysqli_stmt_get_result($sport_check))) {
    $_SESSION['message'] = 'Choose an active sport.';
    header('Location: add_tournament.php'); exit;
}
$admin_login_id = $_SESSION['login_id'];
$sql = 'INSERT INTO tournaments (name, sport_id, start_date, end_date, registration_deadline, maximum_teams, status, admin_login_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'sisssiss', $name, $sport_id, $start_date, $end_date, $registration_deadline, $maximum_teams, $status, $admin_login_id);
if (mysqli_stmt_execute($stmt)) {
    $_SESSION['message'] = 'Tournament added.';
} else {
    $_SESSION['message'] = 'Could not add tournament. Choose an active sport and check the dates.';
}
header('Location: show_tournaments.php');
exit;
?>
