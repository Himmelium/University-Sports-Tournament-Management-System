<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: matches.php'); exit; }
$match_id = (int) ($_POST['match_id'] ?? 0);
$referee_id = (int) ($_POST['referee_id'] ?? 0);
$assignment_role = $_POST['assignment_role'] ?? '';
if (!in_array($assignment_role, ['Lead', 'Assistant'], true)) { $_SESSION['message'] = 'Choose a valid assignment role.'; header('Location: matches.php'); exit; }
$check = mysqli_prepare($conn, "SELECT m.match_id FROM matches m JOIN tournaments t ON t.tournament_id = m.tournament_id JOIN referee_sports rs ON rs.sport_id = t.sport_id AND rs.referee_id = ? JOIN referees r ON r.referee_id = rs.referee_id AND r.is_active = 1 WHERE m.match_id = ? AND m.status = 'Scheduled'");
mysqli_stmt_bind_param($check, 'ii', $referee_id, $match_id);
mysqli_stmt_execute($check);
if (!mysqli_fetch_assoc(mysqli_stmt_get_result($check))) { $_SESSION['message'] = 'That referee is not qualified for this scheduled match.'; header('Location: matches.php'); exit; }
$role_check = mysqli_prepare($conn, 'SELECT 1 FROM match_referees WHERE match_id = ? AND assignment_role = ?');
mysqli_stmt_bind_param($role_check, 'is', $match_id, $assignment_role);
mysqli_stmt_execute($role_check);
if (mysqli_fetch_assoc(mysqli_stmt_get_result($role_check))) {
    $_SESSION['message'] = 'That match already has a referee assigned to this role.';
    header('Location: matches.php'); exit;
}
$stmt = mysqli_prepare($conn, 'INSERT INTO match_referees (match_id, referee_id, assignment_role) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'iis', $match_id, $referee_id, $assignment_role);
if (mysqli_stmt_execute($stmt)) { $_SESSION['message'] = 'Referee assigned.'; }
else { $_SESSION['message'] = 'Could not assign referee. A match cannot have two referees with the same role.'; }
header('Location: matches.php');
exit;
?>
