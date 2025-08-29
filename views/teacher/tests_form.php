
<?php $editing = is_array($test); ?>
<h3 class="mb-3"><?= $editing ? 'Editar' : 'Nueva' ?> prueba</h3>
<form method="post" action="<?= url_to($editing?'teacher/tests_update':'teacher/tests_store') ?>">
  <?= csrf_field() ?>
  <?php if($editing): ?><input type="hidden" name="id" value="<?= (int)$test['id'] ?>"><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Curso</label>
      <select name="course_id" class="form-select" required>
        <?php foreach($courses as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $editing && $test['course_id']==$c['id']?'selected':'' ?>><?= h($c['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Tiempo (minutos)</label>
      <input type="number" name="tiempo_minutos" class="form-control" min="0" value="<?= $editing? (int)$test['tiempo_minutos'] : '' ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Intentos máximos</label>
      <input type="number" name="intentos_max" class="form-control" min="1" value="<?= $editing? (int)$test['intentos_max'] : 1 ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Estado</label>
      <select name="estado" class="form-select">
        <option value="1" <?= $editing && $test['estado']?'selected':'' ?>>Activa</option>
        <option value="0" <?= $editing && !$test['estado']?'selected':'' ?>>Inactiva</option>
      </select>
    </div>
    <div class="col-12">
      <label class="form-label">Título</label>
      <input type="text" name="titulo" class="form-control" required value="<?= $editing? h($test['titulo']) : '' ?>">
    </div>
    <div class="col-12">
      <label class="form-label">Descripción</label>
      <textarea name="descripcion" class="form-control" rows="3"><?= $editing? h($test['descripcion'] ?? '') : '' ?></textarea>
    </div>
  </div>
  <div class="mt-3 d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= url_to('teacher/tests') ?>">Cancelar</a>
    <button class="btn btn-primary"><?= $editing? 'Actualizar':'Crear' ?></button>
  </div>
</form>
