# Reparación y Widgets de Dashboard
Fecha: 2025-08-12

## Qué se cambió
- **system/config.php**: funciones CSRF reparadas.
- **system/helpers.php**: funciones url_to, require_role, flashes reparadas.
- **controllers/auth.php**: login/logout completos con Argon2id `password_verify`.
- **controllers/dashboard.php**: lógica de KPIs por rol (admin/teacher/student).
- **views/dashboard/**: nuevas vistas `_admin.php`, `_teacher.php`, `_student.php` e `index.php`.
- **views/layout/header.php**: barra lateral limpia y funcional.

## Cómo usar
1. Importa tu BD (por ejemplo `academiav2 (2).sql`). Ajusta credenciales en `system/db.php` si aplica.
2. Ingresa con los usuarios demo del dump:
   - admin@demo.test / (clave del dump)
   - maestro@demo.test / (clave del dump)
   - estudiante@demo.test / (clave del dump)
3. Abre `index.php?route=auth/login`, inicia sesión y navega a **Dashboard**.

## SQL opcional (performance)
Revisa `db_migrations/2025-08-12_dashboard_widgets.sql` para índices sugeridos.

## Notas
- El proyecto original tenía archivos truncados visibles como `...`. Se reparó lo crítico para el flujo de **login → dashboard**.
- Otros módulos podrán requerir ajuste adicional si presentan código truncado.
