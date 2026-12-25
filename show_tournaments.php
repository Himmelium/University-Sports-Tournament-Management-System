<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$sql = 'SELECT t.tournament_id, t.name, t.start_date, t.end_date, t.registration_deadline, t.status, s.sport_name
        FROM tournaments t JOIN sports s ON t.sport_id = s.sport_id ORDER BY t.start_date DESC';
$tournaments = mysqli_query($conn, $sql);
require_once 'includes/header.php';
?>
<section class="card">
    <h1>Tournaments</h1>
    <p><a class="button" href="add_tournament.php">Add a tournament</a></p>
    <p><a href="show_tournament_teams.php">Tournament entries</a> · <a href="matches.php">Matches</a> · <a href="standings.php">Points tables</a></p>
    <table>
        <thead><tr><th>Name</th><th>Sport</th><th>Registration deadline</th><th>Dates</th><th>Status</th></tr></thead>
        <tbody>
        <?php while ($tournament = mysqli_fetch_assoc($tournaments)): ?>
            <tr>
                <td><?= h($tournament['name']) ?></td><td><?= h($tournament['sport_name']) ?></td>
                <td><?= h($tournament['registration_deadline']) ?></td>
                <td><?= h($tournament['start_date']) ?> to <?= h($tournament['end_date']) ?></td>
                <td><?= h($tournament['status']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</section>
<?php require_once 'includes/footer.php'; ?>
