<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$sports = mysqli_query($conn, 'SELECT sport_id, sport_name FROM sports WHERE is_active = 1 ORDER BY sport_name');
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Add referee</h1>
    <form action="insert_referee.php" method="post">
        <label>First name<input name="first_name" required></label>
        <label>Last name<input name="last_name" required></label>
        <label>Email<input type="email" name="email" required></label>
        <fieldset><legend>Qualified sports</legend>
            <?php while ($sport = mysqli_fetch_assoc($sports)): ?>
                <label class="check"><input type="checkbox" name="sport_ids[]" value="<?= (int) $sport['sport_id'] ?>"> <?= h($sport['sport_name']) ?></label>
            <?php endwhile; ?>
        </fieldset>
        <button type="submit">Save referee</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
