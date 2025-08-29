-- 2025-08-12: Widgets del Dashboard (opcional/seguro)
-- Este script es opcional. El esquema de academiav2 ya contiene las tablas necesarias.
-- Úsalo solo si deseas optimizar consultas con índices adicionales.

-- NOTA: MySQL 8 no soporta IF NOT EXISTS en índices en todas las versiones.
-- Verifica existencia antes de crear o ignora el error si ya existe.

-- Índices sugeridos para rendimiento
-- CREATE INDEX idx_course_user_role ON course_user (user_id, role, estado);
-- CREATE INDEX idx_submissions_student ON submissions (student_id, estado);
-- CREATE INDEX idx_tasks_created_by ON tasks (created_by);
-- CREATE INDEX idx_attendance_user_fecha ON attendance (user_id, fecha);
-- CREATE INDEX idx_invoices_estado_fecha ON invoices (estado, fecha);
-- CREATE INDEX idx_payments_fecha ON payments (fecha);

-- No se requieren cambios de columnas para estos widgets.
