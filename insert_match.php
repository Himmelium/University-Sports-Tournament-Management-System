<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: schedule_match.php'); exit; }
$tournament_id = (int) ($_POST['tournament_id'] ?? 0);
$home_team_id = (int) ($_POST['home_team_id'] ?? 0);
$away_team_id = (int) ($_POST['away_team_id'] ?? 0);
$scheduled_at = str_replace('T', ' ', $_POST['scheduled_at'] ?? '');
$venue = trim($_POST['venue'] ?? '');
if ($home_team_id < 1 || $away_team_id < 1 || $home_team_id === $away_team_id || $venue === '') {
    $_SESSION['message'] = 'Choose two different teams and enter a venue.';
    header('Location: schedule_match.php'); exit;
}
$check = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM tournament_teams WHERE tournament_id = ? AND team_id IN (?, ?) AND registration_status = 'Registered'");
mysqli_stmt_bind_param($check, 'iii', $tournament_id, $home_team_id, $away_team_id);
mysqli_stmt_execute($check);
if ((int) mysqli_fetch_assoc(mysqli_stmt_get_result($check))['total'] !== 2) {
    $_SESSION['message'] = 'Both selected teams must be registered in this tournament.';
    header('Location: schedule_match.php'); exit;
}
$created_by = $_SESSION['login_id'];
mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "INSERT INTO matches (tournament_id, scheduled_at, venue, created_by) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'isss', $tournament_id, $scheduled_at, $venue, $created_by);
    mysqli_stmt_execute($stmt);
    $match_id = mysqli_insert_id($conn);
    $participant = mysqli_prepare($conn, 'INSERT INTO match_participants (match_id, team_id, side) VALUES (?, ?, ?)');
    $side = 'Home';
    mysqli_stmt_bind_param($participant, 'iis', $match_id, $home_team_id, $side);
    mysqli_stmt_execute($participant);
    $side = 'Away';
    mysqli_stmt_bind_param($participant, 'iis', $match_id, $away_team_id, $side);
    mysqli_stmt_execute($participant);
    mysqli_commit($conn);
    $_SESSION['message'] = 'Match scheduled.';
    header('Location: matches.php');
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = 'Could not schedule this match.';
    header('Location: schedule_match.php');
}
exit;
?>
