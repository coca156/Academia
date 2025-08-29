<h3 class="mb-3">Mis cursos</h3>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>#</th><th>Curso</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach (($courses ?? []) as $i => $c): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><?= h($c['nombre']) ?></td>
        <td class="d-flex gap-2">
          <a class="btn btn-sm btn-outline-primary" href="<?= url_to('student/materials') ?>?course_id=<?= (int)$c['id'] ?>">Materiales</a>
          <a class="btn btn-sm btn-outline-primary" href="<?= url_to('student/tasks') ?>?course_id=<?= (int)$c['id'] ?>">Tareas</a>
          <a class="btn btn-sm btn-outline-primary" href="<?= url_to('student/tests') ?>?course_id=<?= (int)$c['id'] ?>">Pruebas</a>
          <?php if (!empty($c['enlace'])): ?>
            <a class="btn btn-sm btn-outline-secondary" target="_blank" href="<?= h($c['enlace']) ?>">Clase</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; if (empty($courses)): ?>
      <tr><td colspan="3" class="text-center text-muted">No tienes cursos asignados.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
