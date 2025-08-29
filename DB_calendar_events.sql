-- Script único: calendario de actividades
CREATE TABLE IF NOT EXISTS calendar_events (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo       VARCHAR(200) NOT NULL,
  descripcion  TEXT NULL,
  tipo         ENUM('examen','evento','reunion','feriado','otro') NOT NULL DEFAULT 'evento',
  course_id    INT UNSIGNED NULL,
  audience     ENUM('todos','estudiantes','maestros') NOT NULL DEFAULT 'todos',
  start_at     DATETIME NOT NULL,
  end_at       DATETIME NULL,
  all_day      TINYINT(1) NOT NULL DEFAULT 0,
  color        VARCHAR(10) NULL,
  link_url     VARCHAR(255) NULL,
  created_by   INT UNSIGNED NULL,
  created_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_start (start_at),
  KEY idx_course (course_id),
  KEY idx_audience (audience)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Ejemplos opcionales
INSERT INTO calendar_events (titulo, tipo, audience, start_at, all_day, color, created_by)
VALUES
('Inicio de clases', 'evento', 'todos', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 1, '#1B64AE', 1),
('Examen diagnóstico', 'examen', 'estudiantes', DATE_ADD(CURDATE(), INTERVAL 3 DAY) + INTERVAL 18 HOUR, 0, '#E6403A', 1);
