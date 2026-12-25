-- Run this once in phpMyAdmin for a database made from the earlier schema.sql.
-- Fresh installations can import the updated schema.sql instead.
USE university_sports;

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

CREATE TABLE IF NOT EXISTS referee_sports (
  referee_id INT UNSIGNED NOT NULL,
  sport_id INT UNSIGNED NOT NULL,
  qualified_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (referee_id, sport_id),
  CONSTRAINT fk_qualification_referee FOREIGN KEY (referee_id) REFERENCES referees(referee_id) ON DELETE CASCADE,
  CONSTRAINT fk_qualification_sport FOREIGN KEY (sport_id) REFERENCES sports(sport_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS match_referees (
  match_id INT UNSIGNED NOT NULL,
  referee_id INT UNSIGNED NOT NULL,
  assignment_role ENUM('Lead','Assistant') NOT NULL DEFAULT 'Lead',
  PRIMARY KEY (match_id, referee_id),
  UNIQUE KEY uq_match_referee_role (match_id, assignment_role),
  CONSTRAINT fk_assignment_match FOREIGN KEY (match_id) REFERENCES matches(match_id) ON DELETE CASCADE,
  CONSTRAINT fk_assignment_referee FOREIGN KEY (referee_id) REFERENCES referees(referee_id) ON DELETE CASCADE
) ENGINE=InnoDB;
