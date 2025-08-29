-- Semilla robusta para asignar un catedrático a un curso
-- Usa comillas invertidas para `role` (palabra reservada en MySQL 8)
-- Selecciona el primer curso disponible y el primer usuario con rol 'teacher'

SET @cid := (SELECT id FROM courses ORDER BY id LIMIT 1);
SET @tid := (SELECT id FROM users WHERE rol='teacher' ORDER BY id LIMIT 1);

-- Si no hay curso o no hay catedrático, no hace nada
INSERT INTO course_user (course_id, user_id, `role`, estado)
SELECT @cid, @tid, 'teacher', 1
WHERE @cid IS NOT NULL AND @tid IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM course_user cu
    WHERE cu.course_id=@cid AND cu.user_id=@tid AND cu.`role`='teacher'
  );
