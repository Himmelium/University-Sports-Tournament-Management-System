<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $_SESSION['account_type'] !== 'Student') {
    header('Location: show_teams.php'); exit;
}
$team_id = (int) ($_POST['team_id'] ?? 0);
$student_login_id = trim($_POST['student_login_id'] ?? '');
$captain_id = $_SESSION['login_id'];

$sql = "SELECT t.team_type, d.department, b.batch_year, s.maximum_players
        FROM teams t JOIN team_members captain ON captain.team_id = t.team_id
        JOIN sports s ON s.sport_id = t.sport_id
        LEFT JOIN department_teams d ON d.team_id = t.team_id
        LEFT JOIN batch_teams b ON b.team_id = t.team_id
        WHERE t.team_id = ? AND captain.student_login_id = ? AND captain.member_role = 'Captain' AND captain.status = 'Active'";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'is', $team_id, $captain_id);
mysqli_stmt_execute($stmt);
$team = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$team) {
    $_SESSION['message'] = 'Only the captain can add players.';
    header('Location: show_teams.php'); exit;
}

if ($team['team_type'] === 'Department') {
    $check = mysqli_prepare($conn, "SELECT login_id FROM students WHERE login_id = ? AND department = ?");
    $department = $team['department'];
    mysqli_stmt_bind_param($check, 'ss', $student_login_id, $department);
} else {
    $check = mysqli_prepare($conn, 'SELECT login_id FROM students WHERE login_id = ? AND batch_year = ?');
    $batch_year = (int) $team['batch_year'];
    mysqli_stmt_bind_param($check, 'si', $student_login_id, $batch_year);
}
mysqli_stmt_execute($check);
if (!mysqli_fetch_assoc(mysqli_stmt_get_result($check))) {
    $_SESSION['message'] = 'That student is not eligible for this team.';
    header('Location: show_teams.php'); exit;
}

$count_stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM team_members WHERE team_id = ? AND status = 'Active'");
mysqli_stmt_bind_param($count_stmt, 'i', $team_id);
mysqli_stmt_execute($count_stmt);
$active_count = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($count_stmt))['total'];
if ($active_count >= (int) $team['maximum_players']) {
    $_SESSION['message'] = 'This team has reached the sport player limit.';
    header('Location: show_teams.php'); exit;
}

$insert = mysqli_prepare($conn, "INSERT INTO team_members (student_login_id, team_id, join_date, member_role, status) VALUES (?, ?, CURDATE(), 'Player', 'Active')");
mysqli_stmt_bind_param($insert, 'si', $student_login_id, $team_id);
if (mysqli_stmt_execute($insert)) {
    $_SESSION['message'] = 'Player added to the team.';
} else {
    $_SESSION['message'] = 'Could not add player. They may already be on this team.';
}
header('Location: show_teams.php');
exit;
?>
