<?php $isEdit = isset($item); ?>
<div class="container py-3">
  <h3><?= $isEdit ? 'Editar alumno' : 'Nuevo alumno' ?></h3>
  <form method="post" enctype="multipart/form-data" action="<?= $isEdit ? url_to('admin/students_update') : url_to('admin/students_store') ?>">
    <?= csrf_field() ?><?php if($isEdit): ?><input type="hidden" name="id" value="<?= h($item['id']) ?>"><?php endif; ?>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Nombre</label><input required name="nombre" class="form-control" value="<?= h($item['nombre']??'') ?>"></div>
      <div class="col-md-6"><label class="form-label">Email</label><input required type="email" name="email" class="form-control" value="<?= h($item['email']??'') ?>"></div>
      <div class="col-md-4"><label class="form-label">Carnet</label><input required name="carnet" class="form-control" value="<?= h($item['carnet']??'') ?>"></div>
      <div class="col-md-4">
        <label class="form-label">Estado</label>
        <?php $st = intval($item['estado'] ?? 1); ?>
        <select name="estado" class="form-select">
          <option value="1" <?= $st===1?'selected':'' ?>>Activo</option>
          <option value="0" <?= $st===0?'selected':'' ?>>Inactivo</option>
        </select>
      </div>
      <div class="col-md-4"><label class="form-label">Contraseña <?= $isEdit ? '(dejar en blanco para no cambiar)' : '' ?></label><input <?= $isEdit?'':'required' ?> type="password" name="password" class="form-control"></div>
      <div class="col-md-6"><label class="form-label">Foto (jpg/png/webp)</label><input type="file" accept=".jpg,.jpeg,.png,.webp" name="photo" class="form-control"></div>
      <div class="col-md-6"><?php if(!empty($item['photo_path'])): ?><img src="<?= h(base_url($item['photo_path'])) ?>" style="width:82px;height:82px;border-radius:12px;object-fit:cover"><?php endif; ?></div>
    </div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary"><?= $isEdit?'Actualizar':'Crear' ?></button><a class="btn btn-secondary" href="<?= url_to('admin/students') ?>">Cancelar</a></div>
  </form>
</div>
