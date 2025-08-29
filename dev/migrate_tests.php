
<?php
require_once __DIR__.'/../system/config.php';
require_once __DIR__.'/../system/db.php';
$sql = <<<SQL
CREATE TABLE IF NOT EXISTS tests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_id INT UNSIGNED NOT NULL,
  titulo VARCHAR(200) NOT NULL,
  descripcion TEXT NULL,
  tiempo_minutos INT NULL,
  intentos_max INT NOT NULL DEFAULT 1,
  estado TINYINT(1) NOT NULL DEFAULT 1,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_tests_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
  CONSTRAINT fk_tests_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS questions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  test_id INT UNSIGNED NOT NULL,
  enunciado VARCHAR(300) NOT NULL,
  tipo ENUM('mcq','vf') NOT NULL DEFAULT 'mcq',
  puntos DECIMAL(5,2) NOT NULL DEFAULT 1,
  orden INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_q_test FOREIGN KEY (test_id) REFERENCES tests(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS options (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question_id INT UNSIGNED NOT NULL,
  texto VARCHAR(300) NOT NULL,
  es_correcta TINYINT(1) NOT NULL DEFAULT 0,
  CONSTRAINT fk_opt_q FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS test_results (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  test_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  puntaje_total DECIMAL(6,2) NULL,
  puntaje_obtenido DECIMAL(6,2) NULL,
  started_at DATETIME NULL,
  finished_at DATETIME NULL,
  duracion_segundos INT NULL,
  estado ENUM('en_curso','completo') NOT NULL DEFAULT 'en_curso',
  intent_num INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_tr_test FOREIGN KEY (test_id) REFERENCES tests(id) ON DELETE CASCADE,
  CONSTRAINT fk_tr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS test_answers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  result_id INT UNSIGNED NOT NULL,
  question_id INT UNSIGNED NOT NULL,
  option_id INT UNSIGNED NULL,
  es_correcta TINYINT(1) NOT NULL DEFAULT 0,
  CONSTRAINT fk_ta_result FOREIGN KEY (result_id) REFERENCES test_results(id) ON DELETE CASCADE,
  CONSTRAINT fk_ta_q FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
  CONSTRAINT fk_ta_opt FOREIGN KEY (option_id) REFERENCES options(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL;
$pdo->exec($sql);
echo "Migración Tests OK. <a href='".url_to('teacher/tests')."'>Ir a Pruebas (maestro)</a>";
