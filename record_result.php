<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$match_id = (int) ($_GET['match_id'] ?? 0);
$sql = "SELECT m.scheduled_at, t.name AS tournament_name,
               home.team_id AS home_id, home.team_name AS home_team,
               away.team_id AS away_id, away.team_name AS away_team
        FROM matches m JOIN tournaments t ON t.tournament_id = m.tournament_id
        JOIN match_participants hp ON hp.match_id = m.match_id AND hp.side = 'Home'
        JOIN teams home ON home.team_id = hp.team_id
        JOIN match_participants ap ON ap.match_id = m.match_id AND ap.side = 'Away'
        JOIN teams away ON away.team_id = ap.team_id
        WHERE m.match_id = ? AND m.status = 'Scheduled'";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $match_id);
mysqli_stmt_execute($stmt);
$match = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$match) { $_SESSION['message'] = 'This match is not available for result entry.'; header('Location: matches.php'); exit; }
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Record match result</h1>
    <p><?= h($match['tournament_name'] . ' — ' . $match['scheduled_at']) ?></p>
    <form action="update_match_result.php" method="post">
        <input type="hidden" name="match_id" value="<?= $match_id ?>">
        <label><?= h($match['home_team']) ?> score<input type="number" name="home_score" min="0" max="65535" required></label>
        <label><?= h($match['away_team']) ?> score<input type="number" name="away_score" min="0" max="65535" required></label>
        <button type="submit">Save result</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
