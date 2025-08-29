<?php $BASE = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/'; ?>

<?php
  $u = current_user();
  $role = current_role();
  if (!function_exists('nav_link')) {
    function nav_link($label, $route) {
      $r = $_GET['route'] ?? '';
      $active = ($r === $route) || (strpos($r, strtok($route,'/')) === 0);
      $cls = 'nav-link px-3' . ($active ? ' active fw-semibold' : '');
      return '<li class="nav-item"><a class="'.$cls.'" href="'.h(url_to($route)).'">'.h($label).'</a></li>';
    }
  }
?>
<!doctype html>
<html lang="es">

  <base href="<?= $BASE ?>">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= APP_NAME ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    :root{
      --brand:#0d6efd;
      --brand-600:#0b5ed7;
      --chip-bg:#f8f9fa;
      --chip-shadow: 0 6px 18px rgba(0,0,0,.06);
    }
    body{background:#f6f7fb;}
    .topbar{position:sticky;top:0;z-index:1020;background:linear-gradient(0deg, #0c57d7 0%, #0d6efd 100%);}
    .topbar .navbar-brand{font-weight:800;letter-spacing:.3px}
    .searchbar{min-width:260px;width:min(40vw,520px);}
    .app-content{padding:1.25rem;}
    .card{border:0;border-radius:1rem;box-shadow:var(--chip-shadow);background:#fff;}
    .kpi{border-radius:1rem;padding:1rem;background:var(--chip-bg);box-shadow:var(--chip-shadow);}
    .kpi .badge{font-weight:600;}
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark topbar">
    <div class="container-fluid px-3">
      <a class="navbar-brand d-flex align-items-center gap-2" href="<?= url_to('dashboard/index') ?>">
        <i class="fa-solid fa-circle-notch"></i> <span><?= APP_SHORT ?></span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav" aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="topNav">
        <form class="ms-lg-3 me-lg-4 flex-grow-1 d-none d-lg-block" role="search">
          <input id="topSearch" class="form-control form-control-lg searchbar" placeholder="Buscar…  Ctrl + K" aria-label="Buscar">
        </form>

        <!-- Menú por rol -->
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php if ($role === 'admin'): ?>
            <?= nav_link('Panel', 'admin/index') ?>
            <?= nav_link('Usuarios', 'admin/users') ?>
            <?= nav_link('Alumnos', 'admin/students') ?>
            <?= nav_link('Cursos', 'admin/courses') ?>
            <?= nav_link('Matrícula', 'admin/enrollments') ?>
            <?= nav_link('Finanzas', 'finance/index') ?>
            <?= nav_link('Eventos', 'teacher/events_manager') ?>
            <?= nav_link('Ajustes', 'admin/settings') ?>
          <?php elseif ($role === 'teacher'): ?>
            <?= nav_link('Dashboard', 'dashboard/index') ?>
            <?= nav_link('Tareas', 'teacher/tasks') ?>
            <?= nav_link('Materiales', 'teacher/materials') ?>
            <?= nav_link('Pruebas', 'teacher/tests') ?>
            <?= nav_link('Asistencia', 'teacher/attendance') ?>
            <?= nav_link('Sesiones', 'teacher/meet_schedules') ?>
            <?= nav_link('Perfil', 'teacher/profile') ?>
            <?= nav_link('Eventos', 'teacher/events_manager') ?>
          <?php elseif ($role === 'student'): ?>
            <?= nav_link('Dashboard', 'dashboard/index') ?>
            <?= nav_link('Mis cursos', 'student/courses') ?>
            <?= nav_link('Materiales', 'student/materials') ?>
            <?= nav_link('Tareas', 'student/tasks') ?>
            <?= nav_link('Pruebas', 'student/tests') ?>
            <?= nav_link('Asistencia', 'student/attendance') ?>
          <?php endif; ?>
        </ul>

        <!-- Usuario / Salir -->
        <ul class="navbar-nav mb-2 mb-lg-0">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span class="badge bg-light text-dark rounded-circle" style="width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;">
                <?= strtoupper(substr($u['nombre'] ?? 'U', 0, 1)) ?>
              </span>
              <span class="small"><?= h($u['nombre'] ?? 'Usuario') ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
              <li class="dropdown-item text-muted small">Rol: <?= h($role ?? '-') ?></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= url_to('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i>Salir</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Command Palette Modal -->
  <div class="modal fade" id="cmdPalette" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-3">
        <input class="form-control form-control-lg" placeholder="Escribe para buscar…">
        <div class="small text-muted mt-2">Atajo: Ctrl/⌘ + K</div>
      </div>
    </div>
  </div>

  <div class="app-content container-fluid">
