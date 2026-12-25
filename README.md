# University Sports project

This version follows the layout used in the university tutorial: a connection file, a page for each form, a separate PHP file that processes each form, and pages that display database rows. The interface is intentionally plain so the PHP and MySQL work stays visible.

## Start the project

1. Start Apache and MySQL in XAMPP.
2. For a fresh database, import `database/schema.sql` in phpMyAdmin. For the database you already set up from the earlier version, import `database/upgrade_features.sql` instead; it adds the new tables without deleting your current data.
3. Import `database/demo_data.sql` after the updated schema. It adds sample sports, tournaments, students, teams, memberships, referees, and referee qualifications. Reimporting is safe for these sample rows.
4. Copy this folder into XAMPP's `htdocs` directory, for example as `sports_app`.
5. Open `http://localhost/sports_app/setup_admin.php` once to make the first administrator. After creating that account, log in from `index.php`.

`DBconnect.php` uses the common XAMPP defaults: host `localhost`, user `root`, no password, database `university_sports`. Change that one file if your local database settings differ.

For the larger starter dataset, import `database/populate_initial_data.sql` after the schema or migration. It adds five sports, 300 student accounts, 30 referees, and six referee qualifications per sport. Student IDs are `00001` through `00300`; all use password `12345678`.

## Main page flow

| Work | Form or list page | PHP action | Database tables |
|---|---|---|---|
| Student registration | `register.php` | `insert_student.php` | `users`, `students` |
| Admin setup | `setup_admin.php` | `insert_admin.php` | `users`, `admins` |
| Login | `index.php` | `login.php` | `users` |
| Manage sports | `add_sport.php`, `show_sports.php` | `insert_sport.php`, `change_sport_status.php` | `sports` |
| Manage tournaments | `add_tournament.php`, `show_tournaments.php` | `insert_tournament.php` | `tournaments`, `sports`, `admins` |
| Create a team | `add_team.php` | `insert_team.php` | `teams`, `department_teams` or `batch_teams`, `team_members` |
| Add players and view roster | `show_teams.php`, `add_team_member.php` | `insert_team_member.php` | `team_members`, `users`, `students` |
| Enter teams in tournaments | `register_tournament_teams.php`, `show_tournament_teams.php` | `insert_tournament_team.php` | `tournament_teams`, `teams`, `tournaments` |
| Schedule matches | `schedule_match.php`, `matches.php` | `insert_match.php` | `matches`, `match_participants` |
| Manage referees and sports | `referees.php`, `add_referee.php`, `qualify_referee.php` | `insert_referee.php`, `insert_referee_sport.php` | `referees`, `referee_sports`, `sports` |
| Assign referees | `assign_referee.php`, `matches.php` | `insert_match_referee.php` | `match_referees`, `referee_sports` |
| Record scores and view points | `record_result.php`, `standings.php` | `update_match_result.php` | `match_participants`, `matches`, `tournament_teams` |
| View student information and participation | `show_students.php` | Read-only prepared `SELECT` | `users`, `students`, `team_members`, `teams`, `sports`, `tournament_teams`, `tournaments` |

All database writes use prepared statements. Passwords are saved with PHP's `password_hash()` and checked with `password_verify()`. The shared `includes/functions.php` starts the session and has small helper functions; `includes/header.php` and `includes/footer.php` hold the repeated page frame.

## Database notes

The SQL file is the source of the database structure. PHP does not create these tables each time the site opens. PHP sends `SELECT`, `INSERT`, and `UPDATE` statements to MariaDB when a user views a page or submits a form. The `users` table stores sign-in information; the `students` and `admins` tables hold the role-specific details. Team membership rows connect student accounts to teams and mark the captain.

The points table is calculated from completed matches. It awards 3 points for a win, 1 for a draw, and 0 for a loss; ties sort by score difference, then scores for. Scores are stored on the match participation rows. Tournament entries are for teams and use `tournament_teams`. `demo_data.sql` is optional sample data; keep it out of a real deployment because it contains sample accounts.
"# University-Sports-Tournament-Management-System" 
