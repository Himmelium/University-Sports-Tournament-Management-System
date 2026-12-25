<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$sql = "SELECT t.tournament_id, t.name AS tournament_name, tm.team_id, tm.team_name, s.sport_name, tt.registered_at
        FROM tournament_teams tt JOIN tournaments t ON t.tournament_id = tt.tournament_id
        JOIN teams tm ON tm.team_id = tt.team_id JOIN sports s ON s.sport_id = t.sport_id
        WHERE tt.registration_status = 'Registered' ORDER BY t.start_date, tm.team_name";
$entries = mysqli_query($conn, $sql);
require_once 'includes/header.php';
?>
<section class="card">
    <h1>Tournament entries</h1>
    <p><a class="button" href="register_tournament_teams.php">Register a team</a></p>
    <table><thead><tr><th>Tournament</th><th>Team</th><th>Sport</th><th>Registered</th></tr></thead><tbody>
    <?php while ($entry = mysqli_fetch_assoc($entries)): ?>
        <tr><td><?= h($entry['tournament_name']) ?></td><td><?= h($entry['team_name']) ?></td><td><?= h($entry['sport_name']) ?></td><td><?= h($entry['registered_at']) ?></td></tr>
    <?php endwhile; ?>
    </tbody></table>
</section>
<?php require_once 'includes/footer.php'; ?>
