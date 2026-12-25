CREATE DATABASE IF NOT EXISTS university_sports CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_sports;

CREATE TABLE IF NOT EXISTS users (
  login_id VARCHAR(30) PRIMARY KEY,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  account_type ENUM('Student','Admin') NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
  login_id VARCHAR(30) PRIMARY KEY,
  department VARCHAR(100) NOT NULL,
  batch_year SMALLINT UNSIGNED NOT NULL,
  date_of_birth DATE NULL,
  CONSTRAINT fk_students_user FOREIGN KEY (login_id) REFERENCES users(login_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
  login_id VARCHAR(30) PRIMARY KEY,
  designation VARCHAR(100) NOT NULL DEFAULT 'Tournament Administrator',
  CONSTRAINT fk_admins_user FOREIGN KEY (login_id) REFERENCES users(login_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sports (
  sport_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sport_name VARCHAR(100) NOT NULL UNIQUE,
  sport_type ENUM('Team','Individual') NOT NULL DEFAULT 'Team',
  minimum_players SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  maximum_players SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_sport_player_range CHECK (minimum_players >= 1 AND maximum_players >= minimum_players)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tournaments (
  tournament_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  sport_id INT UNSIGNED NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  registration_deadline DATE NOT NULL,
  maximum_teams SMALLINT UNSIGNED NULL,
  status ENUM('Planned','Open','In Progress','Completed','Cancelled') NOT NULL DEFAULT 'Planned',
  admin_login_id VARCHAR(30) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_tournament_sport FOREIGN KEY (sport_id) REFERENCES sports(sport_id),
  CONSTRAINT fk_tournament_admin FOREIGN KEY (admin_login_id) REFERENCES admins(login_id),
  CONSTRAINT chk_tournament_dates CHECK (end_date >= start_date AND registration_deadline <= start_date),
  INDEX idx_tournament_sport_status (sport_id, status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS teams (
  team_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  team_name VARCHAR(100) NOT NULL,
  team_type ENUM('Department','Batch') NOT NULL,
  sport_id INT UNSIGNED NOT NULL,
  created_by VARCHAR(30) NOT NULL,
  status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_team_sport FOREIGN KEY (sport_id) REFERENCES sports(sport_id),
  CONSTRAINT fk_team_creator FOREIGN KEY (created_by) REFERENCES students(login_id),
  INDEX idx_team_sport (sport_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS department_teams (
  team_id INT UNSIGNED PRIMARY KEY,
  department VARCHAR(100) NOT NULL,
  CONSTRAINT fk_department_team FOREIGN KEY (team_id) REFERENCES teams(team_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS batch_teams (
  team_id INT UNSIGNED PRIMARY KEY,
  batch_year SMALLINT UNSIGNED NOT NULL,
  CONSTRAINT fk_batch_team FOREIGN KEY (team_id) REFERENCES teams(team_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS team_members (
  student_login_id VARCHAR(30) NOT NULL,
  team_id INT UNSIGNED NOT NULL,
  join_date DATE NOT NULL,
  member_role ENUM('Captain','Player') NOT NULL DEFAULT 'Player',
  status ENUM('Active','Removed') NOT NULL DEFAULT 'Active',
  active_captain_team_id INT UNSIGNED GENERATED ALWAYS AS
    (CASE WHEN member_role = 'Captain' AND status = 'Active' THEN team_id ELSE NULL END) STORED,
  PRIMARY KEY (student_login_id, team_id),
  UNIQUE KEY uq_one_active_captain_per_team (active_captain_team_id),
  CONSTRAINT chk_captain_is_active CHECK (member_role <> 'Captain' OR status = 'Active'),
  CONSTRAINT fk_member_student FOREIGN KEY (student_login_id) REFERENCES students(login_id),
  CONSTRAINT fk_member_team FOREIGN KEY (team_id) REFERENCES teams(team_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- A team can enter many tournaments, and a tournament can contain many teams.
CREATE TABLE IF NOT EXISTS tournament_teams (
  tournament_id INT UNSIGNED NOT NULL,
  team_id INT UNSIGNED NOT NULL,
  registered_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  registration_status ENUM('Registered','Withdrawn') NOT NULL DEFAULT 'Registered',
  PRIMARY KEY (tournament_id, team_id),
  CONSTRAINT fk_entry_tournament FOREIGN KEY (tournament_id) REFERENCES tournaments(tournament_id) ON DELETE CASCADE,
  CONSTRAINT fk_entry_team FOREIGN KEY (team_id) REFERENCES teams(team_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS matches (
  match_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tournament_id INT UNSIGNED NOT NULL,
  scheduled_at DATETIME NOT NULL,
  venue VARCHAR(150) NOT NULL,
  status ENUM('Scheduled','Completed','Cancelled') NOT NULL DEFAULT 'Scheduled',
  created_by VARCHAR(30) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_match_tournament FOREIGN KEY (tournament_id) REFERENCES tournaments(tournament_id) ON DELETE CASCADE,
  CONSTRAINT fk_match_admin FOREIGN KEY (created_by) REFERENCES admins(login_id),
  INDEX idx_match_tournament_date (tournament_id, scheduled_at)
) ENGINE=InnoDB;

-- Each match has two participating teams. Scores are empty until a result is entered.
CREATE TABLE IF NOT EXISTS match_participants (
  match_id INT UNSIGNED NOT NULL,
  team_id INT UNSIGNED NOT NULL,
  side ENUM('Home','Away') NOT NULL,
  score SMALLINT UNSIGNED NULL,
  PRIMARY KEY (match_id, team_id),
  UNIQUE KEY uq_match_side (match_id, side),
  CONSTRAINT fk_participation_match FOREIGN KEY (match_id) REFERENCES matches(match_id) ON DELETE CASCADE,
  CONSTRAINT fk_participation_team FOREIGN KEY (team_id) REFERENCES teams(team_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS referees (
  referee_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Referee sport qualification is many-to-many.
CREATE TABLE IF NOT EXISTS referee_sports (
  referee_id INT UNSIGNED NOT NULL,
  sport_id INT UNSIGNED NOT NULL,
  qualified_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (referee_id, sport_id),
  CONSTRAINT fk_qualification_referee FOREIGN KEY (referee_id) REFERENCES referees(referee_id) ON DELETE CASCADE,
  CONSTRAINT fk_qualification_sport FOREIGN KEY (sport_id) REFERENCES sports(sport_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- A referee can be assigned to a match only once; assignment roles are unique per match.
CREATE TABLE IF NOT EXISTS match_referees (
  match_id INT UNSIGNED NOT NULL,
  referee_id INT UNSIGNED NOT NULL,
  assignment_role ENUM('Lead','Assistant') NOT NULL DEFAULT 'Lead',
  PRIMARY KEY (match_id, referee_id),
  UNIQUE KEY uq_match_referee_role (match_id, assignment_role),
  CONSTRAINT fk_assignment_match FOREIGN KEY (match_id) REFERENCES matches(match_id) ON DELETE CASCADE,
  CONSTRAINT fk_assignment_referee FOREIGN KEY (referee_id) REFERENCES referees(referee_id) ON DELETE CASCADE
) ENGINE=InnoDB;
