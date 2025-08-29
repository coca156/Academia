<div class="container py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Alumnos</h3>
    <a class="btn btn-primary" href="<?= url_to('admin/students_create') ?>">Nuevo alumno</a>
  </div>
  <div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead><tr><th>Foto</th><th>Nombre</th><th>Email</th><th>Carnet</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
    <tbody>
      <?php foreach($items as $s): ?>
      <tr>
        <td><?php if(!empty($s['photo_path'])): ?><img src="<?= h(base_url($s['photo_path'])) ?>" style="width:42px;height:42px;border-radius:8px;object-fit:cover"><?php endif; ?></td>
        <td><?= h($s['nombre']) ?></td><td><?= h($s['email']) ?></td><td><?= h($s['carnet']) ?></td><td><?= $s['estado']?'Activo':'Inactivo' ?></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-primary" href="<?= url_to('admin/students_edit').'?id='.$s['id'] ?>">Editar</a>
          <form class="d-inline" method="post" action="<?= url_to('admin/students_delete') ?>" onsubmit="return confirm('¿Eliminar alumno?');">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= h($s['id']) ?>">
            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>
