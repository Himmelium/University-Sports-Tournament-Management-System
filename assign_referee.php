<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$match_id = (int) ($_GET['match_id'] ?? 0);
$match_stmt = mysqli_prepare($conn, "SELECT m.match_id, m.scheduled_at, t.name, s.sport_name, s.sport_id FROM matches m JOIN tournaments t ON t.tournament_id = m.tournament_id JOIN sports s ON s.sport_id = t.sport_id WHERE m.match_id = ? AND m.status = 'Scheduled'");
mysqli_stmt_bind_param($match_stmt, 'i', $match_id);
mysqli_stmt_execute($match_stmt);
$match = mysqli_fetch_assoc(mysqli_stmt_get_result($match_stmt));
if (!$match) { $_SESSION['message'] = 'Only a scheduled match can receive a referee.'; header('Location: matches.php'); exit; }
$referee_stmt = mysqli_prepare($conn, 'SELECT r.referee_id, r.first_name, r.last_name FROM referees r JOIN referee_sports rs ON rs.referee_id = r.referee_id WHERE rs.sport_id = ? AND r.is_active = 1 AND NOT EXISTS (SELECT 1 FROM match_referees mr WHERE mr.match_id = ? AND mr.referee_id = r.referee_id) ORDER BY r.last_name, r.first_name');
mysqli_stmt_bind_param($referee_stmt, 'ii', $match['sport_id'], $match_id);
mysqli_stmt_execute($referee_stmt);
$referees = mysqli_stmt_get_result($referee_stmt);
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Assign referee</h1>
    <p><?= h($match['name'] . ' — ' . $match['sport_name'] . ' — ' . $match['scheduled_at']) ?></p>
    <form action="insert_match_referee.php" method="post">
        <input type="hidden" name="match_id" value="<?= $match_id ?>">
        <label>Qualified referee<select name="referee_id" required><?php while ($referee = mysqli_fetch_assoc($referees)): ?><option value="<?= (int) $referee['referee_id'] ?>"><?= h($referee['first_name'] . ' ' . $referee['last_name']) ?></option><?php endwhile; ?></select></label>
        <label>Role<select name="assignment_role"><option>Lead</option><option>Assistant</option></select></label>
        <button type="submit">Assign referee</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
