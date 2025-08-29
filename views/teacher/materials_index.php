<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Materiales</h3>
  <a class="btn btn-primary" href="<?= url_to('teacher/materials_create') ?>"><i class="fa-solid fa-plus me-1"></i>Nuevo</a>
</div>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>Curso</th><th>Título</th><th>Tipo</th><th>Recurso</th><th></th></tr></thead>
    <tbody>
      <?php foreach($materials as $m): ?>
      <tr>
        <td><?= h($m['curso']) ?></td>
        <td><?= h($m['titulo']) ?></td>
        <td><?= h($m['tipo']) ?></td>
        <td>
          <?php if($m['tipo']==='link' && $m['url']): ?>
            <a target="_blank" href="<?= h($m['url']) ?>">Abrir enlace</a>
          <?php elseif($m['archivo']): ?>
            <a target="_blank" href="<?= base_url('/storage/materials/'.$m['archivo']) ?>">Descargar</a>
          <?php else: ?>—<?php endif; ?>
        </td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-secondary" href="<?= url_to('teacher/materials_edit').'&id='.$m['id'] ?>"><i class="fa-regular fa-pen-to-square"></i></a>
          <form class="d-inline" method="post" action="<?= url_to('teacher/materials_delete') ?>" onsubmit="return confirm('¿Eliminar material?')">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
            <button class="btn btn-sm btn-outline-danger"><i class="fa-regular fa-trash-can"></i></button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>