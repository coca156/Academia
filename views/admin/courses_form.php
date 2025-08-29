<?php $isEdit = isset($item); ?>
<div class="container py-3">
  <h3><?= $isEdit ? 'Editar curso' : 'Nuevo curso' ?></h3>
  <?php if ($m = flash_get('e')): ?><div class="alert alert-danger"><?= h($m) ?></div><?php endif; ?>
  <form method="post" action="<?= $isEdit ? url_to('admin/courses_update') : url_to('admin/courses_store') ?>">
    <?= csrf_field() ?><?php if ($isEdit): ?><input type="hidden" name="id" value="<?= h($item['id']) ?>"><?php endif; ?>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Nombre</label>
        <input required name="nombre" class="form-control" value="<?= h($item['nombre'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Enlace (opcional)</label>
        <input name="enlace" class="form-control" value="<?= h($item['enlace'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="4"><?= h($item['descripcion'] ?? '') ?></textarea></div>
      <div class="col-md-4"><label class="form-label">Estado</label>
        <?php $st = intval($item['estado'] ?? 1); ?><select name="estado" class="form-select">
          <option value="1" <?= $st===1?'selected':'' ?>>Activo</option>
          <option value="0" <?= $st===0?'selected':'' ?>>Inactivo</option>
        </select></div>
    </div>
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-primary"><?= $isEdit ? 'Actualizar' : 'Crear' ?></button>
      <a class="btn btn-secondary" href="<?= url_to('admin/courses') ?>">Cancelar</a>
    </div>
  </form>
</div>
