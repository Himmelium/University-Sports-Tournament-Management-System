<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$tournaments = mysqli_query($conn, "SELECT tournament_id, name, sport_id, maximum_teams, registration_deadline FROM tournaments WHERE status IN ('Planned','Open') AND registration_deadline >= CURDATE() ORDER BY start_date");
$teams = mysqli_query($conn, "SELECT t.team_id, t.team_name, t.sport_id, s.sport_name FROM teams t JOIN sports s ON s.sport_id = t.sport_id WHERE t.status = 'Active' ORDER BY t.team_name");
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Register a team for a tournament</h1>
    <form action="insert_tournament_team.php" method="post">
        <label>Tournament<select name="tournament_id" required>
            <?php while ($tournament = mysqli_fetch_assoc($tournaments)): ?>
                <option value="<?= (int) $tournament['tournament_id'] ?>"><?= h($tournament['name']) ?> (deadline <?= h($tournament['registration_deadline']) ?>)</option>
            <?php endwhile; ?>
        </select></label>
        <label>Team<select name="team_id" required>
            <?php while ($team = mysqli_fetch_assoc($teams)): ?>
                <option value="<?= (int) $team['team_id'] ?>"><?= h($team['team_name'] . ' — ' . $team['sport_name']) ?></option>
            <?php endwhile; ?>
        </select></label>
        <button type="submit">Register team</button>
    </form>
    <p><a href="show_tournament_teams.php">View tournament entries</a></p>
</section>
<?php require_once 'includes/footer.php'; ?>
