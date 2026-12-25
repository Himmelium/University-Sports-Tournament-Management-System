-- University Sports Tournament Management System - fictional demo dataset
-- Import this file into the existing university_sports database using phpMyAdmin.
-- Safe to import again: duplicate demo accounts, sports, tournaments, teams and memberships are skipped.
-- All demo student accounts use the password: DemoStudent2027!
-- This password is for local demonstration only. Do not reuse it for personal accounts.

USE university_sports;
START TRANSACTION;

SET @admin_login_id := (SELECT login_id FROM admins ORDER BY login_id LIMIT 1);

-- Two team sports. Football squad size: 7-15. Cricket squad size: 11-15.
INSERT IGNORE INTO sports (sport_name, sport_type, minimum_players, maximum_players, is_active)
VALUES ('Football', 'Team', 7, 15, 1),
       ('Cricket',  'Team', 11, 15, 1);

-- Demo students: the IDs and example.com emails are fictional.
-- password_hash is a PHP password_hash() value for DemoStudent2027!.
INSERT IGNORE INTO users (login_id, first_name, last_name, email, password_hash, account_type) VALUES
('DEMO001','Naruto','Uzumaki','demo001@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO002','Ayesha','Rahman','demo002@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO003','Mikasa','Ackerman','demo003@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO004','Tanvir','Hasan','demo004@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO005','Izuku','Midoriya','demo005@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO006','Nusrat','Jahan','demo006@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO007','Sakura','Haruno','demo007@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO008','Monkey D.','Luffy','demo008@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO009','Arif','Chowdhury','demo009@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO010','Tanjiro','Kamado','demo010@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO011','Farhana','Islam','demo011@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO012','Kakashi','Hatake','demo012@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO013','Rafi','Ahmed','demo013@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO014','Hinata','Hyuga','demo014@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO015','Samiha','Sultana','demo015@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO016','Eren','Yeager','demo016@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO017','Imran','Hossain','demo017@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student'),
('DEMO018','Roronoa','Zoro','demo018@example.com','$2y$10$LvHJzHV4ecd8jj4.HT18eumd0DxazRUYcgq1F5/4AuqBkCswa8SH6','Student');

-- Seven CSE students for the football team; eleven BBA batch-2025 students for cricket.
INSERT IGNORE INTO students (login_id, department, batch_year, date_of_birth) VALUES
('DEMO001','CSE',2024,NULL),('DEMO002','CSE',2024,NULL),('DEMO003','CSE',2024,NULL),
('DEMO004','CSE',2025,NULL),('DEMO005','CSE',2025,NULL),('DEMO006','CSE',2023,NULL),('DEMO007','CSE',2024,NULL),
('DEMO008','BBA',2025,NULL),('DEMO009','BBA',2025,NULL),('DEMO010','BBA',2025,NULL),
('DEMO011','BBA',2025,NULL),('DEMO012','BBA',2025,NULL),('DEMO013','BBA',2025,NULL),
('DEMO014','BBA',2025,NULL),('DEMO015','BBA',2025,NULL),('DEMO016','BBA',2025,NULL),
('DEMO017','BBA',2025,NULL),('DEMO018','BBA',2025,NULL);

-- One tournament per sport because each tournament belongs to one sport.
-- If no administrator exists yet, these two rows are skipped; create an admin and re-import.
INSERT INTO tournaments (name, sport_id, start_date, end_date, registration_deadline, maximum_teams, status, admin_login_id)
SELECT 'University Football Cup 2027', s.sport_id, '2027-02-01', '2027-02-05', '2027-01-15', 8, 'Planned', @admin_login_id
FROM sports s
WHERE s.sport_name='Football' AND @admin_login_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM tournaments t WHERE t.name='University Football Cup 2027');

INSERT INTO tournaments (name, sport_id, start_date, end_date, registration_deadline, maximum_teams, status, admin_login_id)
SELECT 'University Cricket Cup 2027', s.sport_id, '2027-02-10', '2027-02-14', '2027-01-25', 8, 'Planned', @admin_login_id
FROM sports s
WHERE s.sport_name='Cricket' AND @admin_login_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM tournaments t WHERE t.name='University Cricket Cup 2027');

-- Two teams, with the first student in each roster assigned as captain.
INSERT INTO teams (team_name, team_type, sport_id, created_by, status)
SELECT 'CSE Strikers', 'Department', s.sport_id, 'DEMO001', 'Active'
FROM sports s WHERE s.sport_name='Football'
  AND EXISTS (SELECT 1 FROM students WHERE login_id='DEMO001')
  AND NOT EXISTS (SELECT 1 FROM teams t WHERE t.team_name='CSE Strikers' AND t.sport_id=s.sport_id);

INSERT INTO teams (team_name, team_type, sport_id, created_by, status)
SELECT 'Batch 2025 Boundary XI', 'Batch', s.sport_id, 'DEMO008', 'Active'
FROM sports s WHERE s.sport_name='Cricket'
  AND EXISTS (SELECT 1 FROM students WHERE login_id='DEMO008')
  AND NOT EXISTS (SELECT 1 FROM teams t WHERE t.team_name='Batch 2025 Boundary XI' AND t.sport_id=s.sport_id);

INSERT IGNORE INTO department_teams (team_id, department)
SELECT t.team_id, 'CSE' FROM teams t JOIN sports s ON s.sport_id=t.sport_id
WHERE t.team_name='CSE Strikers' AND s.sport_name='Football';

INSERT IGNORE INTO batch_teams (team_id, batch_year)
SELECT t.team_id, 2025 FROM teams t JOIN sports s ON s.sport_id=t.sport_id
WHERE t.team_name='Batch 2025 Boundary XI' AND s.sport_name='Cricket';

INSERT IGNORE INTO team_members (student_login_id, team_id, join_date, member_role, status)
SELECT roster.login_id, t.team_id, CURRENT_DATE,
       CASE WHEN roster.login_id IN ('DEMO001','DEMO008') THEN 'Captain' ELSE 'Player' END,
       'Active'
FROM (
  SELECT 'DEMO001' AS login_id UNION ALL SELECT 'DEMO002' UNION ALL SELECT 'DEMO003'
  UNION ALL SELECT 'DEMO004' UNION ALL SELECT 'DEMO005' UNION ALL SELECT 'DEMO006' UNION ALL SELECT 'DEMO007'
) roster
JOIN teams t ON t.team_name='CSE Strikers'
JOIN sports s ON s.sport_id=t.sport_id AND s.sport_name='Football';

INSERT IGNORE INTO team_members (student_login_id, team_id, join_date, member_role, status)
SELECT roster.login_id, t.team_id, CURRENT_DATE,
       CASE WHEN roster.login_id='DEMO008' THEN 'Captain' ELSE 'Player' END,
       'Active'
FROM (
  SELECT 'DEMO008' AS login_id UNION ALL SELECT 'DEMO009' UNION ALL SELECT 'DEMO010'
  UNION ALL SELECT 'DEMO011' UNION ALL SELECT 'DEMO012' UNION ALL SELECT 'DEMO013'
  UNION ALL SELECT 'DEMO014' UNION ALL SELECT 'DEMO015' UNION ALL SELECT 'DEMO016'
  UNION ALL SELECT 'DEMO017' UNION ALL SELECT 'DEMO018'
) roster
JOIN teams t ON t.team_name='Batch 2025 Boundary XI'
JOIN sports s ON s.sport_id=t.sport_id AND s.sport_name='Cricket';

-- Sample referees for demonstrating sport qualifications and match assignment.
INSERT IGNORE INTO referees (first_name, last_name, email) VALUES
('Rashid', 'Karim', 'referee.rashid@example.com'),
('Mita', 'Sarker', 'referee.mita@example.com');

INSERT IGNORE INTO referee_sports (referee_id, sport_id)
SELECT r.referee_id, s.sport_id FROM referees r CROSS JOIN sports s
WHERE r.email='referee.rashid@example.com' AND s.sport_name='Football';

INSERT IGNORE INTO referee_sports (referee_id, sport_id)
SELECT r.referee_id, s.sport_id FROM referees r CROSS JOIN sports s
WHERE r.email='referee.mita@example.com' AND s.sport_name IN ('Football','Cricket');

COMMIT;

-- Import result check: expected 2 sports, 2 tournaments, 18 students, 2 teams, 18 memberships.
SELECT 'sports' AS item, COUNT(*) AS total FROM sports WHERE sport_name IN ('Football','Cricket')
UNION ALL SELECT 'tournaments', COUNT(*) FROM tournaments WHERE name IN ('University Football Cup 2027','University Cricket Cup 2027')
UNION ALL SELECT 'demo students', COUNT(*) FROM students WHERE login_id BETWEEN 'DEMO001' AND 'DEMO018'
UNION ALL SELECT 'demo teams', COUNT(*) FROM teams WHERE team_name IN ('CSE Strikers','Batch 2025 Boundary XI')
UNION ALL SELECT 'demo memberships', COUNT(*) FROM team_members WHERE student_login_id BETWEEN 'DEMO001' AND 'DEMO018';
