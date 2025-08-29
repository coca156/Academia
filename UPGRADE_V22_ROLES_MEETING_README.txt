
V22 - Aplicado control estricto por roles + enlace Zoom/Meet para profesores
---------------------------------------------------------------------------
Cambios incluidos:
1) Menú por rol (views/layout/header.php)
   - Admin: Panel, Usuarios, Alumnos, Cursos, Matrícula, Finanzas, Ajustes
   - Teacher: Dashboard, Tareas, Materiales, Pruebas, Enlace de clase
   - Student: Dashboard, Mis cursos, Materiales, Tareas, Pruebas
   * Se ocultan entradas de módulos que no corresponden al rol logueado.

2) Profesor puede definir el enlace de videoconferencia por curso (Zoom/Meet)
   - Nueva vista: views/teacher/meeting.php
   - Nuevos endpoints: teacher/meeting (GET) y teacher/meeting_update (POST)
   - Guarda/lee el campo `courses.enlace` (no requiere alterar la DB si esa columna existe).
   - Validación de URL y protección CSRF.

3) Permisos estrictos
   - system/permissions.php limita acceso por controlador:
     * admin: ['dashboard','admin','finance','student','teacher','users','courses','matricula','settings']
     * teacher: ['dashboard','teacher']
     * student: ['dashboard','student']

Cómo probar
-----------
- Inicia sesión como cada rol y verifica el menú y acceso.
- Con rol "teacher", abre: index.php?route=teacher/meeting y configura los enlaces por curso.
- Un estudiante NO verá opciones de admin/teacher en el menú.

SQL opcional (sólo si NO existe courses.enlace)
-----------------------------------------------
USE `academiav2`;
SET @exists := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='courses' AND COLUMN_NAME='enlace'
);
SET @sql := IF(@exists=0, 'ALTER TABLE `courses` ADD COLUMN `enlace` VARCHAR(255) NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

Notas
-----
- No se usó Composer ni se añadieron dependencias.
- Compatible con PHP 8.1+ y MySQL 8+ (probado localmente).
- Si personalizaste el header antes, revisa el backup: views/layout/header.php.bak
