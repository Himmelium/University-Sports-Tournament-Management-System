<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: referees.php'); exit; }
$referee_id = (int) ($_POST['referee_id'] ?? 0);
$sport_id = (int) ($_POST['sport_id'] ?? 0);
$exists = mysqli_prepare($conn, 'SELECT 1 FROM referee_sports WHERE referee_id = ? AND sport_id = ?');
mysqli_stmt_bind_param($exists, 'ii', $referee_id, $sport_id);
mysqli_stmt_execute($exists);
if (mysqli_fetch_assoc(mysqli_stmt_get_result($exists))) {
    $_SESSION['message'] = 'This qualification already exists.';
    header('Location: referees.php'); exit;
}
$stmt = mysqli_prepare($conn, 'INSERT INTO referee_sports (referee_id, sport_id) SELECT r.referee_id, s.sport_id FROM referees r CROSS JOIN sports s WHERE r.referee_id = ? AND s.sport_id = ? AND s.is_active = 1');
mysqli_stmt_bind_param($stmt, 'ii', $referee_id, $sport_id);
if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1) {
    $_SESSION['message'] = 'Sport qualification added.';
} else {
    $_SESSION['message'] = 'Could not add qualification. Check the referee and sport.';
}
header('Location: referees.php');
exit;
?>
