<h3 class="mb-3"><?= h($task['titulo']) ?> <small class="text-muted">— <?= h($task['curso']) ?></small></h3>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card p-3 mb-3">
      <div class="small text-muted mb-1">Fecha límite</div>
      <div><?= h($task['fecha_limite'] ?? '—') ?></div>
      <?php if($task['adjunto']): ?>
        <div class="mt-2">Adjunto: <a target="_blank" href="<?= base_url('/storage/materials/'.$task['adjunto']) ?>">Descargar</a></div>
      <?php endif; ?>
      <div class="mt-3"><?= nl2br(h($task['descripcion'])) ?></div>
    </div>

    <div class="card p-3">
      <h5>Mi entrega</h5>
      <?php if($submission): ?>
        <div class="mb-2">Estado: <span class="badge bg-info"><?= h($submission['estado']) ?></span></div>
        <?php if($submission['archivo']): ?><div>Archivo: <a target="_blank" href="<?= base_url('/storage/submissions/'.$submission['archivo']) ?>">Ver</a></div><?php endif; ?>
        <?php if($submission['nota'] !== null): ?><div>Nota: <strong><?= h($submission['nota']) ?></strong></div><?php endif; ?>
        <?php if($submission['feedback_text']): ?><div>Feedback: <?= nl2br(h($submission['feedback_text'])) ?></div><?php endif; ?>
      <?php else: ?>
        <div class="mb-2 text-muted">Aún no has enviado tu entrega.</div>
      <?php endif; ?>

      <form class="mt-3" method="post" enctype="multipart/form-data" action="<?= url_to('student/submission_store') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="task_id" value="<?= (int)$task['id'] ?>">
        <div class="mb-3"><label class="form-label">Archivo (PDF/ZIP/Imagen, máx 20MB)</label><input type="file" name="archivo" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Comentario (opcional)</label><textarea name="comentario" class="form-control" rows="3"></textarea></div>
        <button class="btn btn-primary">Enviar/Actualizar entrega</button>
      </form>
    </div>
  </div>
</div>