<?php
require_once 'includes/functions.php';
require_login();
require_once 'includes/header.php';
?>
<section class="card">
    <h1>Welcome, <?= h($_SESSION['name']) ?></h1>
    <p>You are logged in as a <?= h($_SESSION['account_type']) ?>.</p>
    <?php if ($_SESSION['account_type'] === 'Admin'): ?>
        <h2>Administrator tasks</h2>
        <ul>
            <li><a href="show_sports.php">View and manage sports</a></li>
            <li><a href="show_tournaments.php">View and manage tournaments</a></li>
            <li><a href="show_students.php">View student details and participation</a></li>
            <li><a href="show_tournament_teams.php">Register teams for tournaments</a></li>
            <li><a href="matches.php">Schedule matches, assign referees, and enter results</a></li>
            <li><a href="referees.php">Manage referees and qualifications</a></li>
            <li><a href="standings.php">View points tables</a></li>
        </ul>
    <?php else: ?>
        <h2>Student tasks</h2>
        <ul>
            <li><a href="add_team.php">Create a team</a></li>
            <li><a href="show_teams.php">View teams and team members</a></li>
            <li><a href="matches.php">View matches</a></li>
            <li><a href="standings.php">View points tables</a></li>
        </ul>
    <?php endif; ?>
</section>
<?php require_once 'includes/footer.php'; ?>
