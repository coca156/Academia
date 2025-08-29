<div class="container py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Cursos</h3>
    <a class="btn btn-primary" href="<?= url_to('admin/courses_create') ?>">Nuevo</a>
  </div>
  <?php if ($m = flash_get('s')): ?><div class="alert alert-success"><?= h($m) ?></div><?php endif; ?>
  <?php if ($m = flash_get('e')): ?><div class="alert alert-danger"><?= h($m) ?></div><?php endif; ?>
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead><tr><th>ID</th><th>Nombre</th><th>Enlace</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
      <tbody>
        <?php foreach ($items ?? [] as $c): ?>
          <tr>
            <td><?= h($c['id']) ?></td>
            <td><?= h($c['nombre']) ?></td>
            <td><?= h($c['enlace']) ?></td>
            <td><?= !empty($c['estado']) ? 'Activo' : 'Inactivo' ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="<?= url_to('admin/courses_edit').'?id='.$c['id'] ?>">Editar</a>
              <form method="post" action="<?= url_to('admin/courses_delete') ?>" class="d-inline" onsubmit="return confirm('¿Eliminar curso?');">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= h($c['id']) ?>">
                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?>
          <tr><td colspan="5" class="text-center text-muted">Sin cursos</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
