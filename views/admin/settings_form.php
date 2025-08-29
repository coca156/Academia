<?php
$row = $row ?? ['nombre'=>'Academia LMS','tema'=>'auto','moneda'=>'GTQ','upload_limit_bytes'=>20971520,'short_name'=>'LMS','base_url'=>''];
?>
<div class="container py-3">
  <h3>Ajustes</h3>
  <?php if ($m = flash_get('s')): ?><div class="alert alert-success"><?= h($m) ?></div><?php endif; ?>
  <?php if ($m = flash_get('e')): ?><div class="alert alert-danger"><?= h($m) ?></div><?php endif; ?>
  <form method="post" action="<?= url_to('admin/settings_update') ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Nombre del sistema</label>
        <input name="nombre" class="form-control" value="<?= h($row['nombre']) ?>"></div>
      <div class="col-md-3"><label class="form-label">Tema</label>
        <select name="tema" class="form-select">
          <option value="auto"  <?= $row['tema']==='auto'?'selected':'' ?>>Auto</option>
          <option value="light" <?= $row['tema']==='light'?'selected':'' ?>>Claro</option>
          <option value="dark"  <?= $row['tema']==='dark'?'selected':'' ?>>Oscuro</option>
        </select></div>
      <div class="col-md-3"><label class="form-label">Moneda</label>
        <input name="moneda" class="form-control" value="<?= h($row['moneda']) ?>"></div>
      <div class="col-md-6"><label class="form-label">Base URL</label>
        <input name="base_url" class="form-control" value="<?= h($row['base_url']) ?>"></div>
      <div class="col-md-6"><label class="form-label">Tamaño máx. subida (bytes)</label>
        <input type="number" min="1048576" step="1" name="upload_limit_bytes" class="form-control" value="<?= h($row['upload_limit_bytes']) ?>"></div>
      <div class="col-md-3"><label class="form-label">Nombre corto</label>
        <input name="short_name" class="form-control" value="<?= h($row['short_name']) ?>"></div>
    </div>
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-primary">Guardar</button>
      <a class="btn btn-secondary" href="<?= url_to('admin/index') ?>">Cancelar</a>
    </div>
  </form>
</div>
