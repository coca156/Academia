<div class="container py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Usuarios (Staff/Docentes)</h3>
    <a class="btn btn-primary" href="<?= url_to('admin/users_create') ?>">Nuevo</a>
  </div>
  <div class="table-responsive"><table class="table table-striped align-middle">
    <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
    <tbody><?php foreach($items as $u): ?><tr>
      <td><?= h($u['id']) ?></td><td><?= h($u['nombre']) ?></td><td><?= h($u['email']) ?></td>
      <td><span class="badge bg-secondary"><?= h($u['rol']) ?></span></td><td><?= $u['estado']?'Activo':'Inactivo' ?></td>
      <td class="text-end">
        <a class="btn btn-sm btn-outline-primary" href="<?= url_to('admin/users_edit').'?id='.$u['id'] ?>">Editar</a>
        <form class="d-inline" method="post" action="<?= url_to('admin/users_delete') ?>" onsubmit="return confirm('¿Eliminar usuario?');">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= h($u['id']) ?>"><button class="btn btn-sm btn-outline-danger">Eliminar</button>
        </form>
      </td>
    </tr><?php endforeach; ?></tbody>
  </table></div>
</div>
