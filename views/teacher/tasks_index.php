<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Tareas</h3>
  <a class="btn btn-primary" href="<?= url_to('teacher/tasks_create') ?>"><i class="fa-solid fa-plus me-1"></i>Nueva</a>
</div>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>Curso</th><th>Título</th><th>Fecha límite</th><th>Adjunto</th><th></th><th></th></tr></thead>
    <tbody>
      <?php foreach($tasks as $t): ?>
      <tr>
        <td><?= h($t['curso']) ?></td>
        <td><?= h($t['titulo']) ?></td>
        <td><?= h($t['fecha_limite'] ?? '—') ?></td>
        <td><?php if($t['adjunto']): ?><a target="_blank" href="<?= base_url('/storage/materials/'.$t['adjunto']) ?>">Ver</a><?php else: ?>—<?php endif; ?></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-secondary" href="<?= url_to('teacher/tasks_edit').'&id='.$t['id'] ?>"><i class="fa-regular fa-pen-to-square"></i></a>
          <form class="d-inline" method="post" action="<?= url_to('teacher/tasks_delete') ?>" onsubmit="return confirm('¿Eliminar tarea?')">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <button class="btn btn-sm btn-outline-danger"><i class="fa-regular fa-trash-can"></i></button>
          </form>
        </td>
        <td><a class="btn btn-sm btn-outline-primary" href="<?= url_to('teacher/grades_task').'&id='.$t['id'] ?>"><i class="fa-regular fa-folder-open"></i> Entregas</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>