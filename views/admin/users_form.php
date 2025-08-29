<?php $isEdit = isset($item); ?>
<div class="container py-3"><h3><?= $isEdit?'Editar usuario':'Nuevo usuario' ?></h3>
  <form method="post" action="<?= $isEdit?url_to('admin/users_update'):url_to('admin/users_store') ?>">
    <?= csrf_field() ?><?php if($isEdit): ?><input type="hidden" name="id" value="<?= h($item['id']) ?>"><?php endif; ?>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Nombre</label><input required name="nombre" class="form-control" value="<?= h($item['nombre']??'') ?>"></div>
      <div class="col-md-6"><label class="form-label">Email</label><input required type="email" name="email" class="form-control" value="<?= h($item['email']??'') ?>"></div>
      <div class="col-md-4"><label class="form-label">Rol</label><?php $rol=$item['rol']??'teacher'; ?><select name="rol" class="form-select"><option value="admin" <?= $rol==='admin'?'selected':'' ?>>Admin</option><option value="teacher" <?= $rol==='teacher'?'selected':'' ?>>Teacher</option></select></div>
      <div class="col-md-4"><label class="form-label">Estado</label><?php $st=intval($item['estado']??1); ?><select name="estado" class="form-select"><option value="1" <?= $st===1?'selected':'' ?>>Activo</option><option value="0" <?= $st===0?'selected':'' ?>>Inactivo</option></select></div>
      <div class="col-md-4"><label class="form-label">Contraseña <?= $isEdit?'(opcional)':'' ?></label><input <?= $isEdit?'':'required' ?> type="password" name="password" class="form-control"></div>
    </div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary"><?= $isEdit?'Actualizar':'Crear' ?></button><a class="btn btn-secondary" href="<?= url_to('admin/users') ?>">Cancelar</a></div>
  </form>
</div>
