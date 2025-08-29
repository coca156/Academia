<h3 class="mb-3">Entregas — <?= h($task['titulo']) ?> <small class="text-muted">/ <?= h($task['curso']) ?></small></h3>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>Estudiante</th><th>Archivo</th><th>Comentario</th><th>Estado</th><th>Nota</th><th></th></tr></thead>
    <tbody>
      <?php foreach($subs as $s): ?>
      <tr>
        <td><?= h($s['estudiante']) ?></td>
        <td><?php if($s['archivo']): ?><a target="_blank" href="<?= base_url('/storage/submissions/'.$s['archivo']) ?>">Ver</a><?php else: ?>—<?php endif; ?></td>
        <td><?= h($s['comentario'] ?? '—') ?></td>
        <td><span class="badge <?= $s['estado']==='calificado'?'bg-success':'bg-info' ?>"><?= h($s['estado']) ?></span></td>
        <td><?= h($s['nota'] ?? '—') ?></td>
        <td class="text-end"><a class="btn btn-sm btn-primary" href="<?= url_to('teacher/grade_edit').'&id='.$s['id'] ?>">Calificar</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>