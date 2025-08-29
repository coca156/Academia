<?php $editing = is_array($task); ?>
<h3 class="mb-3"><?= $editing ? 'Editar' : 'Nueva' ?> tarea</h3>
<form method="post" enctype="multipart/form-data" action="<?= url_to($editing?'teacher/tasks_update':'teacher/tasks_store') ?>">
  <?= csrf_field() ?>
  <?php if($editing): ?><input type="hidden" name="id" value="<?= (int)$task['id'] ?>"><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Curso</label>
      <select name="course_id" class="form-select" required>
        <option value="">Seleccione...</option>
        <?php foreach($courses as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $editing && $task['course_id']==$c['id']?'selected':'' ?>><?= h($c['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Fecha límite</label>
      <input type="datetime-local" name="fecha_limite" class="form-control" value="<?= $editing && $task['fecha_limite'] ? date('Y-m-d\TH:i', strtotime($task['fecha_limite'])) : '' ?>">
    </div>
    <div class="col-12">
      <label class="form-label">Título</label>
      <input type="text" name="titulo" class="form-control" required value="<?= $editing? h($task['titulo']) : '' ?>">
    </div>
    <div class="col-12">
      <label class="form-label">Descripción</label>
      <textarea name="descripcion" class="form-control" rows="4"><?= $editing? h($task['descripcion']) : '' ?></textarea>
    </div>
    <div class="col-md-6">
      <label class="form-label">Adjunto (opcional)</label>
      <input type="file" name="adjunto" class="form-control">
      <?php if($editing && $task['adjunto']): ?><div class="form-text">Actual: <a target="_blank" href="<?= base_url('/storage/materials/'.$task['adjunto']) ?>">ver</a></div><?php endif; ?>
    </div>
  </div>
  <div class="mt-3 d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= url_to('teacher/tasks') ?>">Cancelar</a>
    <button class="btn btn-primary"><?= $editing? 'Actualizar' : 'Crear' ?></button>
  </div>
</form>