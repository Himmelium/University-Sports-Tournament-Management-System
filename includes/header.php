<?php
require_once __DIR__ . '/functions.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>University Sports</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="home.php">University Sports</a>
    <nav>
        <?php if (!empty($_SESSION['login_id'])): ?>
            <a href="home.php">Home</a>
            <?php if (($_SESSION['account_type'] ?? '') === 'Admin'): ?>
                <a href="show_sports.php">Sports</a>
                <a href="show_tournaments.php">Tournaments</a>
                <a href="show_students.php">Students</a>
                <a href="show_tournament_teams.php">Entries</a>
                <a href="matches.php">Matches</a>
                <a href="referees.php">Referees</a>
            <?php else: ?>
                <a href="show_teams.php">Teams</a>
                <a href="matches.php">Matches</a>
                <a href="standings.php">Points table</a>
            <?php endif; ?>
            <a href="logout.php">Log out</a>
        <?php else: ?>
            <a href="index.php">Log in</a>
            <a href="register.php">Student sign up</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<?php show_message(); ?>
