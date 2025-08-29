
ALTER TABLE expenses
  ADD COLUMN tipo ENUM('operativo','mantenimiento','marketing','servicios','otros') NOT NULL DEFAULT 'otros' AFTER categoria;
ALTER TABLE payments
  ADD COLUMN tipo ENUM('colegiatura','tutoria','donacion','otros') NOT NULL DEFAULT 'colegiatura' AFTER monto;
