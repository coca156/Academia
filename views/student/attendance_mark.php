<h3 class="mb-3">Marcar asistencia</h3>
<form method="post" action="<?= url_to('student/attendance_store') ?>">
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Curso</label>
      <select name="course_id" class="form-select" required>
        <option value="">Seleccione...</option>
        <?php foreach($courses as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= h($c['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Estado</label>
      <select name="estado" class="form-select">
        <option value="presente">Presente</option>
        <option value="tarde">Tarde</option>
        <option value="ausente">Ausente</option>
      </select>
    </div>
  </div>
  <div class="mt-3 d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= url_to('student/attendance') ?>">Ver historial</a>
    <button class="btn btn-primary">Marcar ahora</button>
  </div>
</form>