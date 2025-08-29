-- Settings
INSERT INTO settings (id, nombre, tema, moneda, upload_limit_bytes, short_name, base_url)
SELECT 1, 'Academia LMS', 'auto', 'GTQ', 20971520, 'LMS', NULL
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE id=1);

-- Usuarios demo
INSERT INTO users (nombre,email,pass_hash,rol,estado)
SELECT 'Admin Demo','admin@demo.test',  '$argon2id$v=19$m=65536,t=4,p=1$ZGVtby1zYWx0$YWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYQ','admin',1
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='admin@demo.test');

INSERT INTO users (nombre,email,pass_hash,rol,estado)
SELECT 'Maestro Demo','maestro@demo.test','$argon2id$v=19$m=65536,t=4,p=1$ZGVtby1zYWx0$YWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYQ','teacher',1
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='maestro@demo.test');

INSERT INTO users (nombre,email,pass_hash,rol,estado)
SELECT 'Estudiante Demo','estudiante@demo.test','$argon2id$v=19$m=65536,t=4,p=1$ZGVtby1zYWx0$YWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYQ','student',1
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='estudiante@demo.test');

-- NOTA: Los hashes son placeholders. Usa dev/seed_users.php para crear con Argon2ID real.

-- Cursos + matrículas demo
SET @teacher_id := (SELECT id FROM users WHERE email='maestro@demo.test' LIMIT 1);
SET @student_id := (SELECT id FROM users WHERE email='estudiante@demo.test' LIMIT 1);

INSERT INTO courses (nombre, descripcion, enlace, estado, created_by)
VALUES ('Matemática Básica','Aritmética y álgebra.','https://meet.example.com/matematica',1,@teacher_id);

INSERT INTO courses (nombre, descripcion, enlace, estado, created_by)
VALUES ('Introducción a Redes','OSI, TCP/IP, IP.','https://meet.example.com/redes',1,@teacher_id);

SET @course_mate := (SELECT id FROM courses WHERE nombre='Matemática Básica' LIMIT 1);
SET @course_redes := (SELECT id FROM courses WHERE nombre='Introducción a Redes' LIMIT 1);

INSERT IGNORE INTO course_user (course_id, user_id, role, estado) VALUES
(@course_mate, @teacher_id, 'teacher', 1),
(@course_redes, @teacher_id, 'teacher', 1),
(@course_mate, @student_id, 'student', 1),
(@course_redes, @student_id, 'student', 1);