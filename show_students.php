<?php
require_once 'includes/functions.php';
require_admin();
require_once 'DBconnect.php';

$search = trim($_GET['q'] ?? '');
$sql = "SELECT u.login_id, u.first_name, u.last_name, u.email,
               s.department, s.batch_year, s.date_of_birth,
               tm.member_role, t.team_name, sp.sport_name,
               tr.name AS tournament_name, tt.registration_status
        FROM users u
        JOIN students s ON s.login_id = u.login_id
        LEFT JOIN team_members tm ON tm.student_login_id = u.login_id AND tm.status = 'Active'
        LEFT JOIN teams t ON t.team_id = tm.team_id AND t.status = 'Active'
        LEFT JOIN sports sp ON sp.sport_id = t.sport_id
        LEFT JOIN tournament_teams tt ON tt.team_id = t.team_id AND tt.registration_status = 'Registered'
        LEFT JOIN tournaments tr ON tr.tournament_id = tt.tournament_id
        WHERE u.account_type = 'Student'";

if ($search !== '') {
    $sql .= " AND (u.login_id LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?
                   OR CONCAT(u.first_name, ' ', u.last_name) LIKE ? OR u.email LIKE ? OR s.department LIKE ?)";
}
$sql .= ' ORDER BY u.login_id, t.team_name, tr.name';

$stmt = mysqli_prepare($conn, $sql);
if ($search !== '') {
    $search_value = '%' . $search . '%';
    mysqli_stmt_bind_param($stmt, 'ssssss', $search_value, $search_value, $search_value, $search_value, $search_value, $search_value);
}
mysqli_stmt_execute($stmt);
$students = mysqli_stmt_get_result($stmt);
require_once 'includes/header.php';
?>
<section class="card">
    <h1>Student directory</h1>
    <p>Each row shows a student’s participation in one team and, when entered, one tournament. A student with multiple entries appears on multiple rows.</p>

    <form class="search-form" action="show_students.php" method="get">
        <label for="student-search">Search by ID, name, email, or department</label>
        <div class="search-row">
            <input id="student-search" name="q" value="<?= h($search) ?>" placeholder="Example: 00001 or CSE">
            <button type="submit">Search</button>
            <?php if ($search !== ''): ?><a href="show_students.php">Clear</a><?php endif; ?>
        </div>
    </form>

    <p class="scroll-hint">On a small screen, swipe the table sideways to see the remaining columns.</p>
    <div class="table-wrap student-table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Student ID</th><th>Name</th><th>Email</th><th>Department</th><th>Batch</th><th>Date of birth</th>
                    <th>Team</th><th>Sport</th><th>Role</th><th>Tournament</th><th>Entry status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($students) === 0): ?>
                <tr><td colspan="11">No students matched your search.</td></tr>
            <?php else: ?>
                <?php while ($student = mysqli_fetch_assoc($students)): ?>
                    <tr>
                        <td><?= h($student['login_id']) ?></td>
                        <td><?= h($student['first_name'] . ' ' . $student['last_name']) ?></td>
                        <td><?= h($student['email']) ?></td>
                        <td><?= h($student['department']) ?></td>
                        <td><?= (int) $student['batch_year'] ?></td>
                        <td><?= $student['date_of_birth'] ? h($student['date_of_birth']) : '—' ?></td>
                        <td><?= $student['team_name'] ? h($student['team_name']) : 'No active team' ?></td>
                        <td><?= $student['sport_name'] ? h($student['sport_name']) : '—' ?></td>
                        <td><?= $student['member_role'] ? h($student['member_role']) : '—' ?></td>
                        <td><?= $student['tournament_name'] ? h($student['tournament_name']) : '—' ?></td>
                        <td><?= $student['registration_status'] ? h($student['registration_status']) : '—' ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
