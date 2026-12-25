<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';
$referees = mysqli_query($conn, 'SELECT referee_id, first_name, last_name, email, is_active FROM referees ORDER BY last_name, first_name');
require_once 'includes/header.php';
?>
<section class="card">
    <h1>Referees and sport qualifications</h1>
    <p><a class="button" href="add_referee.php">Add referee</a></p>
    <table><thead><tr><th>Referee</th><th>Email</th><th>Qualified sports</th><th>Action</th></tr></thead><tbody>
    <?php while ($referee = mysqli_fetch_assoc($referees)): ?>
        <?php
        $referee_id = (int) $referee['referee_id'];
        $qualification_stmt = mysqli_prepare($conn, 'SELECT s.sport_name FROM referee_sports rs JOIN sports s ON s.sport_id = rs.sport_id WHERE rs.referee_id = ? ORDER BY s.sport_name');
        mysqli_stmt_bind_param($qualification_stmt, 'i', $referee_id);
        mysqli_stmt_execute($qualification_stmt);
        $qualified_sports = mysqli_stmt_get_result($qualification_stmt);
        $names = [];
        while ($qualified = mysqli_fetch_assoc($qualified_sports)) { $names[] = $qualified['sport_name']; }
        ?>
        <tr>
            <td><?= h($referee['first_name'] . ' ' . $referee['last_name']) ?><?= (int) $referee['is_active'] ? '' : ' (Inactive)' ?></td>
            <td><?= h($referee['email']) ?></td>
            <td><?= h(implode(', ', $names)) ?></td>
            <td><a href="qualify_referee.php?referee_id=<?= $referee_id ?>">Add qualification</a></td>
        </tr>
    <?php endwhile; ?>
    </tbody></table>
</section>
<?php require_once 'includes/footer.php'; ?>
