Calendario de actividades — Build final (QC)
============================================
Fecha: 2025-08-17

Rutas para probar
-----------------
- Gestor de eventos (ruteado):  index.php?route=teacher/events_manager
- Endpoint JSON:                 api/calendar_events.php?start=2025-08-01&end=2025-09-30
- Dashboards (con widget):
    index.php?route=teacher/index
    index.php?route=student/index

Cambios clave
-------------
- Nuevo endpoint API: api/calendar_events.php
- Controlador: controllers/teacher.php agrega método events_manager()
- Vista:       views/teacher/events_manager.php
- Parcial:     views/partials/calendar_widget.php
- Widget inyectado en:
    - views/dashboard/_teacher.php
  - views/dashboard/_student.php

Base de datos
-------------
Ejecuta DB_calendar_events.sql (en la raíz). No elimina datos existentes.

Notas de calidad
----------------
- Validación CSRF en crear/eliminar (usa helpers existentes).
- Consultas con prepared statements.
- Filtro por audiencia y cursos del usuario en el endpoint.
- Deadlines de tareas (tasks.fecha_limite) se agregan automáticamente al calendario.
