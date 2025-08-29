PARCHE V39 basado en referencia V38 — 2025-08-18

Archivos incluidos (copiar/sobrescribir):
- api/calendar_events.php                 ← Lógica V38 (roles, audience, cursos, tareas opcionales)
- views/partials/calendar_widget.php      ← Endpoint relativo como V38 (api/calendar_events.php)
- controllers/teacher_snippets/meet_schedules_method.php.txt  ← Orden seguro sin scheduled_at

Pasos rápidos:
1) Copia los dos archivos (api y widget) encima de tu V39.
2) Abre controllers/teacher.php y reemplaza COMPLETO el método meet_schedules() por el snippet.
3) Verifica en navegador el endpoint JSON:
   http://localhost/ACADEMIA/V39/api/calendar_events.php?start=2025-08-01&end=2025-09-01
4) Abre el dashboard con el calendario: deben aparecer eventos.
