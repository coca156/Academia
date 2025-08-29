-- Add avatar column to users (safe)
ALTER TABLE users ADD COLUMN IF NOT EXISTS avatar VARCHAR(255) NULL;

-- Meetings table for scheduled sessions
CREATE TABLE IF NOT EXISTS course_meetings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_id INT UNSIGNED NOT NULL,
  scheduled_at DATETIME NOT NULL,
  duration_minutes INT UNSIGNED DEFAULT 60,
  link_url VARCHAR(255) NOT NULL,
  notes TEXT NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_course(course_id),
  KEY idx_sched(scheduled_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Attendance table example (only if you don't already have one)
-- Uncomment if needed
-- CREATE TABLE IF NOT EXISTS attendance (
--   id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
--   course_id INT UNSIGNED NOT NULL,
--   user_id INT UNSIGNED NOT NULL,
--   date DATE NOT NULL,
--   present TINYINT(1) NOT NULL DEFAULT 1,
--   UNIQUE KEY uniq_att (course_id,user_id,date)
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
