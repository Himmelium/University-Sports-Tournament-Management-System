<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: matches.php'); exit; }
$match_id = (int) ($_POST['match_id'] ?? 0);
$home_score = filter_var($_POST['home_score'] ?? null, FILTER_VALIDATE_INT);
$away_score = filter_var($_POST['away_score'] ?? null, FILTER_VALIDATE_INT);
if ($home_score === false || $away_score === false || $home_score < 0 || $away_score < 0 || $home_score > 65535 || $away_score > 65535) {
    $_SESSION['message'] = 'Scores must be whole numbers from 0 to 65535.';
    header('Location: matches.php'); exit;
}
mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "UPDATE match_participants p JOIN matches m ON m.match_id = p.match_id SET p.score = CASE p.side WHEN 'Home' THEN ? ELSE ? END WHERE p.match_id = ? AND m.status = 'Scheduled'");
    mysqli_stmt_bind_param($stmt, 'iii', $home_score, $away_score, $match_id);
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) !== 2) { throw new Exception('Both teams must still be waiting for a result.'); }
    $stmt = mysqli_prepare($conn, "UPDATE matches SET status = 'Completed' WHERE match_id = ? AND status = 'Scheduled'");
    mysqli_stmt_bind_param($stmt, 'i', $match_id);
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) !== 1) { throw new Exception('Match status changed.'); }
    mysqli_commit($conn);
    $_SESSION['message'] = 'Result saved. Standings will now include this match.';
    header('Location: matches.php');
} catch (Throwable $error) {
    mysqli_rollback($conn);
    $_SESSION['message'] = 'Could not save result. Check that the match is still scheduled.';
    header('Location: matches.php');
}
exit;
?>
