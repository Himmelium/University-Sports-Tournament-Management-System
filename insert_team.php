<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $_SESSION['account_type'] !== 'Student') {
    header('Location: home.php'); exit;
}
$team_name = trim($_POST['team_name'] ?? '');
$sport_id = (int) ($_POST['sport_id'] ?? 0);
$team_type = $_POST['team_type'] ?? '';
$captain_id = $_SESSION['login_id'];
if ($team_name === '' || !in_array($team_type, ['Department', 'Batch'], true)) {
    $_SESSION['message'] = 'Enter a team name and choose a category.';
    header('Location: add_team.php'); exit;
}

mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "SELECT s.department, s.batch_year FROM students s JOIN users u ON u.login_id = s.login_id WHERE s.login_id = ? AND u.account_type = 'Student'");
    mysqli_stmt_bind_param($stmt, 's', $captain_id);
    mysqli_stmt_execute($stmt);
    $student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$student) {
        throw new Exception('Student profile was not found.');
    }
    $stmt = mysqli_prepare($conn, "SELECT sport_id FROM sports WHERE sport_id = ? AND sport_type = 'Team' AND is_active = 1");
    mysqli_stmt_bind_param($stmt, 'i', $sport_id);
    mysqli_stmt_execute($stmt);
    if (!mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        throw new Exception('Choose an active team sport.');
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO teams (team_name, team_type, sport_id, created_by) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssis', $team_name, $team_type, $sport_id, $captain_id);
    mysqli_stmt_execute($stmt);
    $team_id = mysqli_insert_id($conn);

    if ($team_type === 'Department') {
        $department = $student['department'];
        $stmt = mysqli_prepare($conn, 'INSERT INTO department_teams (team_id, department) VALUES (?, ?)');
        mysqli_stmt_bind_param($stmt, 'is', $team_id, $department);
    } else {
        $batch_year = (int) $student['batch_year'];
        $stmt = mysqli_prepare($conn, 'INSERT INTO batch_teams (team_id, batch_year) VALUES (?, ?)');
        mysqli_stmt_bind_param($stmt, 'ii', $team_id, $batch_year);
    }
    mysqli_stmt_execute($stmt);

    $stmt = mysqli_prepare($conn, "INSERT INTO team_members (student_login_id, team_id, join_date, member_role, status) VALUES (?, ?, CURDATE(), 'Captain', 'Active')");
    mysqli_stmt_bind_param($stmt, 'si', $captain_id, $team_id);
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    $_SESSION['message'] = 'Team created. You are its captain.';
    header('Location: show_teams.php');
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = 'Could not create the team. Check the selected sport and your account details.';
    header('Location: add_team.php');
}
exit;
?>
