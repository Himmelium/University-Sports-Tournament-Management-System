<?php
require_once 'includes/functions.php';
require_login();
require_once 'DBconnect.php';
$sql = "SELECT m.match_id, m.scheduled_at, m.venue, m.status, t.name AS tournament_name,
               s.sport_name, home.team_name AS home_team, away.team_name AS away_team,
               hp.score AS home_score, ap.score AS away_score
        FROM matches m JOIN tournaments t ON t.tournament_id = m.tournament_id
        JOIN sports s ON s.sport_id = t.sport_id
        JOIN match_participants hp ON hp.match_id = m.match_id AND hp.side = 'Home'
        JOIN teams home ON home.team_id = hp.team_id
        JOIN match_participants ap ON ap.match_id = m.match_id AND ap.side = 'Away'
        JOIN teams away ON away.team_id = ap.team_id
        ORDER BY m.scheduled_at";
$matches = mysqli_query($conn, $sql);
require_once 'includes/header.php';
?>
<section class="card">
    <h1>Matches</h1>
    <?php if ($_SESSION['account_type'] === 'Admin'): ?>
        <p><a class="button" href="schedule_match.php">Schedule match</a></p>
    <?php endif; ?>
    <?php if (mysqli_num_rows($matches) === 0): ?><p>No matches have been scheduled yet.</p><?php endif; ?>
    <?php while ($match = mysqli_fetch_assoc($matches)): ?>
        <?php
        $match_id = (int) $match['match_id'];
        $ref_stmt = mysqli_prepare($conn, 'SELECT r.first_name, r.last_name, mr.assignment_role FROM match_referees mr JOIN referees r ON r.referee_id = mr.referee_id WHERE mr.match_id = ? ORDER BY mr.assignment_role');
        mysqli_stmt_bind_param($ref_stmt, 'i', $match_id);
        mysqli_stmt_execute($ref_stmt);
        $assigned = mysqli_stmt_get_result($ref_stmt);
        $ref_names = [];
        while ($ref = mysqli_fetch_assoc($assigned)) { $ref_names[] = $ref['assignment_role'] . ': ' . $ref['first_name'] . ' ' . $ref['last_name']; }
        ?>
        <article class="team-card">
            <h2><?= h($match['tournament_name']) ?> — <?= h($match['sport_name']) ?></h2>
            <p><strong><?= h($match['home_team']) ?></strong>
                <?= $match['home_score'] === null ? 'vs' : (int) $match['home_score'] . ' – ' . (int) $match['away_score'] ?>
                <strong><?= h($match['away_team']) ?></strong></p>
            <p><?= h($match['scheduled_at']) ?> · <?= h($match['venue']) ?> · <?= h($match['status']) ?></p>
            <p>Referees: <?= h(implode(', ', $ref_names) ?: 'Not assigned') ?></p>
            <?php if ($_SESSION['account_type'] === 'Admin' && $match['status'] === 'Scheduled'): ?>
                <p><a href="assign_referee.php?match_id=<?= $match_id ?>">Assign referee</a> · <a href="record_result.php?match_id=<?= $match_id ?>">Record result</a></p>
            <?php endif; ?>
        </article>
    <?php endwhile; ?>
</section>
<?php require_once 'includes/footer.php'; ?>
