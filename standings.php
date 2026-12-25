<?php
require_once 'includes/functions.php';
require_login();
require_once 'DBconnect.php';
$tournaments = mysqli_query($conn, 'SELECT tournament_id, name FROM tournaments ORDER BY start_date DESC');
$tournament_id = (int) ($_GET['tournament_id'] ?? 0);
if ($tournament_id === 0) {
    $first_tournament = mysqli_fetch_assoc($tournaments);
    $tournament_id = $first_tournament ? (int) $first_tournament['tournament_id'] : 0;
    mysqli_data_seek($tournaments, 0);
}
$tournament_stmt = mysqli_prepare($conn, 'SELECT name FROM tournaments WHERE tournament_id = ?');
mysqli_stmt_bind_param($tournament_stmt, 'i', $tournament_id);
mysqli_stmt_execute($tournament_stmt);
$tournament = mysqli_fetch_assoc(mysqli_stmt_get_result($tournament_stmt));
$table = [];
if ($tournament) {
    $team_stmt = mysqli_prepare($conn, "SELECT tm.team_id, tm.team_name FROM tournament_teams tt JOIN teams tm ON tm.team_id = tt.team_id WHERE tt.tournament_id = ? AND tt.registration_status = 'Registered' ORDER BY tm.team_name");
    mysqli_stmt_bind_param($team_stmt, 'i', $tournament_id);
    mysqli_stmt_execute($team_stmt);
    $team_result = mysqli_stmt_get_result($team_stmt);
    while ($team = mysqli_fetch_assoc($team_result)) {
        $table[(int) $team['team_id']] = ['name' => $team['team_name'], 'played' => 0, 'won' => 0, 'drawn' => 0, 'lost' => 0, 'for' => 0, 'against' => 0, 'points' => 0];
    }
    $result_sql = "SELECT hp.team_id AS home_id, hp.score AS home_score, ap.team_id AS away_id, ap.score AS away_score
                   FROM matches m JOIN match_participants hp ON hp.match_id = m.match_id AND hp.side = 'Home'
                   JOIN match_participants ap ON ap.match_id = m.match_id AND ap.side = 'Away'
                   WHERE m.tournament_id = ? AND m.status = 'Completed' AND hp.score IS NOT NULL AND ap.score IS NOT NULL";
    $result_stmt = mysqli_prepare($conn, $result_sql);
    mysqli_stmt_bind_param($result_stmt, 'i', $tournament_id);
    mysqli_stmt_execute($result_stmt);
    $results = mysqli_stmt_get_result($result_stmt);
    while ($result = mysqli_fetch_assoc($results)) {
        $home_id = (int) $result['home_id'];
        $away_id = (int) $result['away_id'];
        if (!isset($table[$home_id], $table[$away_id])) { continue; }
        $home_score = (int) $result['home_score'];
        $away_score = (int) $result['away_score'];
        foreach ([[$home_id, $home_score, $away_score], [$away_id, $away_score, $home_score]] as [$team_id, $scored, $conceded]) {
            $table[$team_id]['played']++;
            $table[$team_id]['for'] += $scored;
            $table[$team_id]['against'] += $conceded;
        }
        if ($home_score === $away_score) {
            $table[$home_id]['drawn']++; $table[$home_id]['points']++;
            $table[$away_id]['drawn']++; $table[$away_id]['points']++;
        } elseif ($home_score > $away_score) {
            $table[$home_id]['won']++; $table[$home_id]['points'] += 3;
            $table[$away_id]['lost']++;
        } else {
            $table[$away_id]['won']++; $table[$away_id]['points'] += 3;
            $table[$home_id]['lost']++;
        }
    }
}
uasort($table, function ($a, $b) {
    return ($b['points'] <=> $a['points']) ?: (($b['for'] - $b['against']) <=> ($a['for'] - $a['against'])) ?: ($b['for'] <=> $a['for']);
});
require_once 'includes/header.php';
?>
<section class="card">
    <h1>Points table</h1>
    <form method="get" action="standings.php">
        <label>Tournament<select name="tournament_id" onchange="this.form.submit()">
            <?php while ($item = mysqli_fetch_assoc($tournaments)): ?>
                <option value="<?= (int) $item['tournament_id'] ?>" <?= (int) $item['tournament_id'] === $tournament_id ? 'selected' : '' ?>><?= h($item['name']) ?></option>
            <?php endwhile; ?>
        </select></label>
        <noscript><button type="submit">Show table</button></noscript>
    </form>
    <?php if (!$tournament): ?><p>No tournament is available yet.</p><?php else: ?>
        <h2><?= h($tournament['name']) ?></h2>
        <p>Points: win = 3, draw = 1, loss = 0. Teams with equal points are ordered by goal/score difference, then scores for.</p>
        <table><thead><tr><th>Rank</th><th>Team</th><th>Played</th><th>Won</th><th>Drawn</th><th>Lost</th><th>For</th><th>Against</th><th>Difference</th><th>Points</th></tr></thead><tbody>
        <?php $rank = 1; foreach ($table as $row): ?>
            <tr><td><?= $rank++ ?></td><td><?= h($row['name']) ?></td><td><?= $row['played'] ?></td><td><?= $row['won'] ?></td><td><?= $row['drawn'] ?></td><td><?= $row['lost'] ?></td><td><?= $row['for'] ?></td><td><?= $row['against'] ?></td><td><?= $row['for'] - $row['against'] ?></td><td><strong><?= $row['points'] ?></strong></td></tr>
        <?php endforeach; ?>
        </tbody></table>
    <?php endif; ?>
</section>
<?php require_once 'includes/footer.php'; ?>
