<?php
require_once 'includes/functions.php';
require_login();
require_once 'DBconnect.php';
if ($_SESSION['account_type'] !== 'Student') {
    require_once 'includes/header.php';
    echo '<section class="card"><p>Only a captain can add a player.</p></section>';
    require_once 'includes/footer.php'; exit;
}
$team_id = (int) ($_GET['team_id'] ?? 0);
$login_id = $_SESSION['login_id'];
$sql = "SELECT t.team_name, t.team_type, d.department, b.batch_year
        FROM teams t JOIN team_members captain ON captain.team_id = t.team_id
        LEFT JOIN department_teams d ON d.team_id = t.team_id
        LEFT JOIN batch_teams b ON b.team_id = t.team_id
        WHERE t.team_id = ? AND captain.student_login_id = ? AND captain.member_role = 'Captain' AND captain.status = 'Active'";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'is', $team_id, $login_id);
mysqli_stmt_execute($stmt);
$team = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$team) {
    $_SESSION['message'] = 'Only the captain can manage this team.';
    header('Location: show_teams.php'); exit;
}
if ($team['team_type'] === 'Department') {
    $department = $team['department'];
    $students_stmt = mysqli_prepare($conn, "SELECT u.login_id, u.first_name, u.last_name FROM users u JOIN students s USING (login_id) WHERE u.account_type = 'Student' AND s.department = ? AND u.login_id <> ? AND NOT EXISTS (SELECT 1 FROM team_members tm WHERE tm.team_id = ? AND tm.student_login_id = u.login_id) ORDER BY u.first_name");
    mysqli_stmt_bind_param($students_stmt, 'ssi', $department, $login_id, $team_id);
} else {
    $students_stmt = mysqli_prepare($conn, "SELECT u.login_id, u.first_name, u.last_name FROM users u JOIN students s USING (login_id) WHERE u.account_type = 'Student' AND s.batch_year = ? AND u.login_id <> ? AND NOT EXISTS (SELECT 1 FROM team_members tm WHERE tm.team_id = ? AND tm.student_login_id = u.login_id) ORDER BY u.first_name");
    $batch_year = (int) $team['batch_year'];
    mysqli_stmt_bind_param($students_stmt, 'isi', $batch_year, $login_id, $team_id);
}
mysqli_stmt_execute($students_stmt);
$students = mysqli_stmt_get_result($students_stmt);
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Add player to <?= h($team['team_name']) ?></h1>
    <p>Choose a student from your team's <?= h(strtolower($team['team_type'])) ?> group.</p>
    <form action="insert_team_member.php" method="post">
        <input type="hidden" name="team_id" value="<?= $team_id ?>">
        <label>Student<select name="student_login_id" required>
            <?php while ($student = mysqli_fetch_assoc($students)): ?>
                <option value="<?= h($student['login_id']) ?>"><?= h($student['first_name'] . ' ' . $student['last_name'] . ' (' . $student['login_id'] . ')') ?></option>
            <?php endwhile; ?>
        </select></label>
        <button type="submit">Add player</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
