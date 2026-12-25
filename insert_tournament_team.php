<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: register_tournament_teams.php'); exit; }
$tournament_id = (int) ($_POST['tournament_id'] ?? 0);
$team_id = (int) ($_POST['team_id'] ?? 0);
$sql = "SELECT t.maximum_teams FROM tournaments t JOIN teams tm ON tm.sport_id = t.sport_id
        WHERE t.tournament_id = ? AND tm.team_id = ? AND tm.status = 'Active'
          AND t.status IN ('Planned','Open') AND t.registration_deadline >= CURDATE()";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $tournament_id, $team_id);
mysqli_stmt_execute($stmt);
$tournament = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$tournament) {
    $_SESSION['message'] = 'Choose an active team that plays the tournament sport, before its deadline.';
    header('Location: register_tournament_teams.php'); exit;
}
$count_stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM tournament_teams WHERE tournament_id = ? AND registration_status = 'Registered'");
mysqli_stmt_bind_param($count_stmt, 'i', $tournament_id);
mysqli_stmt_execute($count_stmt);
$registered_count = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($count_stmt))['total'];
if ($tournament['maximum_teams'] !== null && $registered_count >= (int) $tournament['maximum_teams']) {
    $_SESSION['message'] = 'This tournament has reached its team limit.';
    header('Location: show_tournament_teams.php'); exit;
}
$already_stmt = mysqli_prepare($conn, "SELECT registration_status FROM tournament_teams WHERE tournament_id = ? AND team_id = ?");
mysqli_stmt_bind_param($already_stmt, 'ii', $tournament_id, $team_id);
mysqli_stmt_execute($already_stmt);
$already_registered = mysqli_fetch_assoc(mysqli_stmt_get_result($already_stmt));
if ($already_registered) {
    if ($already_registered['registration_status'] === 'Withdrawn') {
        $restore = mysqli_prepare($conn, "UPDATE tournament_teams SET registration_status = 'Registered' WHERE tournament_id = ? AND team_id = ?");
        mysqli_stmt_bind_param($restore, 'ii', $tournament_id, $team_id);
        mysqli_stmt_execute($restore);
        $_SESSION['message'] = 'Team registration restored.';
    } else {
        $_SESSION['message'] = 'This team is already registered.';
    }
    header('Location: show_tournament_teams.php'); exit;
}
$stmt = mysqli_prepare($conn, "INSERT INTO tournament_teams (tournament_id, team_id) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, 'ii', $tournament_id, $team_id);
if (mysqli_stmt_execute($stmt)) {
    $_SESSION['message'] = 'Team registered for the tournament.';
} else {
    $_SESSION['message'] = 'Could not register the team. It may already be entered.';
}
header('Location: show_tournament_teams.php');
exit;
?>
