<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sport_id = (int) ($_POST['sport_id'] ?? 0);
    $stmt = mysqli_prepare($conn, 'UPDATE sports SET is_active = IF(is_active = 1, 0, 1) WHERE sport_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $sport_id);
    mysqli_stmt_execute($stmt);
    $_SESSION['message'] = 'Sport status updated.';
}
header('Location: show_sports.php');
exit;
?>
