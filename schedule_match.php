<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$tournaments = mysqli_query($conn, "SELECT tournament_id, name FROM tournaments WHERE status IN ('Planned','Open','In Progress') ORDER BY start_date");
$entries = mysqli_query($conn, "SELECT tt.tournament_id, tm.team_id, tm.team_name, s.sport_name
                                FROM tournament_teams tt JOIN teams tm ON tm.team_id = tt.team_id
                                JOIN tournaments t ON t.tournament_id = tt.tournament_id
                                JOIN sports s ON s.sport_id = t.sport_id
                                WHERE tt.registration_status = 'Registered' ORDER BY tm.team_name");
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Schedule a match</h1>
    <p>Only teams registered for the selected tournament can play. Choose two different teams.</p>
    <form action="insert_match.php" method="post">
        <label>Tournament<select name="tournament_id" required>
            <?php while ($tournament = mysqli_fetch_assoc($tournaments)): ?><option value="<?= (int) $tournament['tournament_id'] ?>"><?= h($tournament['name']) ?></option><?php endwhile; ?>
        </select></label>
        <label>Home team<select name="home_team_id" required>
            <?php mysqli_data_seek($entries, 0); while ($team = mysqli_fetch_assoc($entries)): ?><option value="<?= (int) $team['team_id'] ?>" data-tournament="<?= (int) $team['tournament_id'] ?>"><?= h($team['team_name'] . ' — ' . $team['sport_name']) ?></option><?php endwhile; ?>
        </select></label>
        <label>Away team<select name="away_team_id" required>
            <?php mysqli_data_seek($entries, 0); while ($team = mysqli_fetch_assoc($entries)): ?><option value="<?= (int) $team['team_id'] ?>" data-tournament="<?= (int) $team['tournament_id'] ?>"><?= h($team['team_name'] . ' — ' . $team['sport_name']) ?></option><?php endwhile; ?>
        </select></label>
        <label>Date and time<input type="datetime-local" name="scheduled_at" required></label>
        <label>Venue<input name="venue" required></label>
        <button type="submit">Save match</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
