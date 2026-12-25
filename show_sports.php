<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$sports = mysqli_query($conn, 'SELECT sport_id, sport_name, sport_type, minimum_players, maximum_players, is_active FROM sports ORDER BY sport_name');
require_once 'includes/header.php';
?>
<section class="card">
    <h1>Sports</h1>
    <p><a class="button" href="add_sport.php">Add a sport</a></p>
    <table>
        <thead><tr><th>Name</th><th>Type</th><th>Players</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php while ($sport = mysqli_fetch_assoc($sports)): ?>
            <tr>
                <td><?= h($sport['sport_name']) ?></td>
                <td><?= h($sport['sport_type']) ?></td>
                <td><?= (int) $sport['minimum_players'] ?>–<?= (int) $sport['maximum_players'] ?></td>
                <td><?= (int) $sport['is_active'] ? 'Active' : 'Inactive' ?></td>
                <td><form class="inline" action="change_sport_status.php" method="post">
                    <input type="hidden" name="sport_id" value="<?= (int) $sport['sport_id'] ?>">
                    <button type="submit">Change status</button>
                </form></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</section>
<?php require_once 'includes/footer.php'; ?>
