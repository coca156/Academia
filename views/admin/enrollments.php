<?php
// Variables esperadas desde el controlador:
// $courses: lista de cursos (id, nombre)
// $selected_course: array con curso seleccionado o null
// $assigned: alumnos ya asignados al curso (id, nombre, email, carnet)
// $available: alumnos no asignados (id, nombre, email, carnet)
?>
<div class="container py-3">
  <h3>Matrícula</h3>

  <form class="row g-2 align-items-end mb-3" method="get" action="">
    <input type="hidden" name="route" value="admin/enrollments">
    <div class="col-md-6">
      <label class="form-label">Curso</label>
      <select name="course_id" class="form-select" onchange="this.form.submit()">
        <option value="">-- Selecciona un curso --</option>
        <?php foreach(($courses ?? []) as $c): ?>
          <option value="<?= h($c['id']) ?>" <?= !empty($selected_course) && $selected_course['id']==$c['id'] ? 'selected':'' ?>>
            <?= h($c['nombre']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Ver</button>
    </div>
  </form>

  <?php if (!empty($selected_course)): ?>
    <div class="row g-3">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div><strong>Alumnos asignados</strong></div>
            <small class="text-muted"><?= count($assigned ?? []) ?> alumno(s)</small>
          </div>
          <div class="table-responsive">
            <table class="table table-sm table-striped align-middle mb-0">
              <thead><tr><th>Nombre</th><th>Carnet</th><th>Email</th><th class="text-end">Acciones</th></tr></thead>
              <tbody>
              <?php foreach(($assigned ?? []) as $u): ?>
                <tr>
                  <td><?= h($u['nombre']) ?></td>
                  <td><?= h($u['carnet'] ?? '') ?></td>
                  <td><?= h($u['email']) ?></td>
                  <td class="text-end">
                    <form method="post" action="<?= url_to('admin/enrollments_remove') ?>" onsubmit="return confirm('¿Quitar del curso?');" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="course_id" value="<?= h($selected_course['id']) ?>">
                      <input type="hidden" name="user_id" value="<?= h($u['id']) ?>">
                      <input type="hidden" name="role" value="student">
                      <button class="btn btn-sm btn-outline-danger">Quitar</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($assigned)): ?>
                <tr><td colspan="4" class="text-center text-muted">Sin alumnos asignados</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div><strong>Alumnos disponibles</strong></div>
            <small class="text-muted"><?= count($available ?? []) ?> alumno(s)</small>
          </div>
          <div class="table-responsive">
            <table class="table table-sm table-striped align-middle mb-0">
              <thead><tr><th>Nombre</th><th>Carnet</th><th>Email</th><th class="text-end">Acciones</th></tr></thead>
              <tbody>
              <?php foreach(($available ?? []) as $u): ?>
                <tr>
                  <td><?= h($u['nombre']) ?></td>
                  <td><?= h($u['carnet'] ?? '') ?></td>
                  <td><?= h($u['email']) ?></td>
                  <td class="text-end">
                    <form method="post" action="<?= url_to('admin/enrollments_assign') ?>" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="course_id" value="<?= h($selected_course['id']) ?>">
                      <input type="hidden" name="user_id" value="<?= h($u['id']) ?>">
                      <input type="hidden" name="role" value="student">
                      <button class="btn btn-sm btn-outline-primary">Agregar</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($available)): ?>
                <tr><td colspan="4" class="text-center text-muted">No hay alumnos disponibles</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="alert alert-info">Selecciona un curso para gestionar su matrícula.</div>
  <?php endif; ?>
</div>
