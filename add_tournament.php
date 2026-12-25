<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$sports = mysqli_query($conn, 'SELECT sport_id, sport_name FROM sports WHERE is_active = 1 ORDER BY sport_name');
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Add tournament</h1>
    <form action="insert_tournament.php" method="post">
        <label>Tournament name<input name="name" required></label>
        <label>Sport<select name="sport_id" required>
            <?php while ($sport = mysqli_fetch_assoc($sports)): ?>
                <option value="<?= (int) $sport['sport_id'] ?>"><?= h($sport['sport_name']) ?></option>
            <?php endwhile; ?>
        </select></label>
        <label>Registration deadline<input type="date" name="registration_deadline" required></label>
        <label>Start date<input type="date" name="start_date" required></label>
        <label>End date<input type="date" name="end_date" required></label>
        <label>Maximum teams (optional)<input type="number" name="maximum_teams" min="2"></label>
        <label>Status<select name="status"><option>Planned</option><option>Open</option><option>In Progress</option><option>Completed</option><option>Cancelled</option></select></label>
        <button type="submit">Save tournament</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
