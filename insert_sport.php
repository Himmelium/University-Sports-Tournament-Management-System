<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add_sport.php'); exit;
}
$sport_name = trim($_POST['sport_name'] ?? '');
$sport_type = $_POST['sport_type'] ?? 'Team';
$minimum_players = (int) ($_POST['minimum_players'] ?? 0);
$maximum_players = (int) ($_POST['maximum_players'] ?? 0);
if ($sport_name === '' || !in_array($sport_type, ['Team', 'Individual'], true) || $minimum_players < 1 || $maximum_players < $minimum_players) {
    $_SESSION['message'] = 'Enter a valid sport and player range.';
    header('Location: add_sport.php'); exit;
}
$stmt = mysqli_prepare($conn, 'INSERT INTO sports (sport_name, sport_type, minimum_players, maximum_players) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssii', $sport_name, $sport_type, $minimum_players, $maximum_players);
if (mysqli_stmt_execute($stmt)) {
    $_SESSION['message'] = 'Sport added.';
} else {
    $_SESSION['message'] = 'Could not add sport. The name may already exist.';
}
header('Location: show_sports.php');
exit;
?>
