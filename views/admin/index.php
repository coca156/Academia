<div class="container py-3">
  <h3>Panel Administrativo</h3>
  <div class="row g-3 mt-1">
    <div class="col-md-4"><div class="card p-3"><div class="small text-muted">Usuarios</div><div class="fs-5 fw-semibold"><?= intval($users['c']??0) ?></div></div></div>
    <div class="col-md-4"><div class="card p-3"><div class="small text-muted">Cursos</div><div class="fs-5 fw-semibold"><?= intval($courses['c']??0) ?></div></div></div>
    <div class="col-md-4"><div class="card p-3"><div class="small text-muted">Matrículas</div><div class="fs-5 fw-semibold"><?= intval($enrollments['c']??0) ?></div></div></div>
  </div>
  <div class="d-flex gap-2 mt-3">
    <a class="btn btn-outline-primary" href="<?= url_to('admin/users') ?>">Usuarios</a>
    <a class="btn btn-outline-primary" href="<?= url_to('admin/students') ?>">Alumnos</a>
    <a class="btn btn-outline-primary" href="<?= url_to('admin/courses') ?>">Cursos</a>
    <a class="btn btn-outline-primary" href="<?= url_to('admin/settings') ?>">Ajustes</a>
  </div>
</div>
