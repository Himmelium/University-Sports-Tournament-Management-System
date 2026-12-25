<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$referee_id = (int) ($_GET['referee_id'] ?? 0);
$stmt = mysqli_prepare($conn, 'SELECT first_name, last_name FROM referees WHERE referee_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $referee_id);
mysqli_stmt_execute($stmt);
$referee = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$referee) { $_SESSION['message'] = 'Referee not found.'; header('Location: referees.php'); exit; }
$sports_stmt = mysqli_prepare($conn, 'SELECT s.sport_id, s.sport_name FROM sports s WHERE s.is_active = 1 AND NOT EXISTS (SELECT 1 FROM referee_sports rs WHERE rs.sport_id = s.sport_id AND rs.referee_id = ?) ORDER BY s.sport_name');
mysqli_stmt_bind_param($sports_stmt, 'i', $referee_id);
mysqli_stmt_execute($sports_stmt);
$sports = mysqli_stmt_get_result($sports_stmt);
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Add sport qualification</h1>
    <p><?= h($referee['first_name'] . ' ' . $referee['last_name']) ?></p>
    <form action="insert_referee_sport.php" method="post">
        <input type="hidden" name="referee_id" value="<?= $referee_id ?>">
        <label>Sport<select name="sport_id" required><?php while ($sport = mysqli_fetch_assoc($sports)): ?><option value="<?= (int) $sport['sport_id'] ?>"><?= h($sport['sport_name']) ?></option><?php endwhile; ?></select></label>
        <button type="submit">Add qualification</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
