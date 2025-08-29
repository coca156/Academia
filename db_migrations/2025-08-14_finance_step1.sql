
-- 2025-08-14 Finance Step 1: normalización pagos + trazabilidad gastos
-- Ejecutar con un usuario con ALTER privileges

ALTER TABLE payments
  ADD COLUMN IF NOT EXISTS estado ENUM('pendiente','confirmado','anulado') NOT NULL DEFAULT 'confirmado';

-- Actualiza registros antiguos a estado confirmado
UPDATE payments SET estado='confirmado' WHERE estado IS NULL;

ALTER TABLE expenses
  ADD COLUMN IF NOT EXISTS created_by INT UNSIGNED NULL AFTER categoria,
  ADD CONSTRAINT fk_expenses_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL;
