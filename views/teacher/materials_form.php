<?php $editing = is_array($material); ?>
<h3 class="mb-3"><?= $editing ? 'Editar' : 'Nuevo' ?> material</h3>
<form method="post" enctype="multipart/form-data" action="<?= url_to($editing?'teacher/materials_update':'teacher/materials_store') ?>">
  <?= csrf_field() ?>
  <?php if($editing): ?><input type="hidden" name="id" value="<?= (int)$material['id'] ?>"><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Curso</label>
      <select name="course_id" class="form-select" required>
        <option value="">Seleccione...</option>
        <?php foreach($courses as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $editing && $material['course_id']==$c['id']?'selected':'' ?>><?= h($c['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Tipo</label>
      <select name="tipo" class="form-select">
        <option value="file" <?= $editing && $material['tipo']==='file'?'selected':'' ?>>Archivo</option>
        <option value="link" <?= $editing && $material['tipo']==='link'?'selected':'' ?>>Enlace</option>
      </select>
    </div>
    <div class="col-12">
      <label class="form-label">Título</label>
      <input type="text" name="titulo" class="form-control" required value="<?= $editing? h($material['titulo']) : '' ?>">
    </div>
    <div class="col-12">
      <label class="form-label">URL (si es enlace)</label>
      <input type="url" name="url" class="form-control" value="<?= $editing? h($material['url']) : '' ?>">
    </div>
    <div class="col-12">
      <label class="form-label">Archivo (si es archivo)</label>
      <input type="file" name="archivo" class="form-control">
      <?php if($editing && $material['archivo']): ?><div class="form-text">Actual: <a target="_blank" href="<?= base_url('/storage/materials/'.$material['archivo']) ?>">ver</a></div><?php endif; ?>
    </div>
  </div>
  <div class="mt-3 d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= url_to('teacher/materials') ?>">Cancelar</a>
    <button class="btn btn-primary"><?= $editing? 'Actualizar' : 'Crear' ?></button>
  </div>
</form>