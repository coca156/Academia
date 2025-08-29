<h3 class="mb-3">Calificar entrega</h3>
<div class="card p-3">
  <div class="mb-2"><strong>Estudiante:</strong> <?= h($sub['estudiante']) ?></div>
  <div class="mb-2"><strong>Tarea:</strong> <?= h($sub['tarea']) ?></div>
  <div class="mb-2"><strong>Archivo:</strong> <?php if($sub['archivo']): ?><a target="_blank" href="<?= base_url('/storage/submissions/'.$sub['archivo']) ?>">Ver</a><?php else: ?>—<?php endif; ?></div>
  <?php if($sub['comentario']): ?><div class="mb-2"><strong>Comentario:</strong> <?= nl2br(h($sub['comentario'])) ?></div><?php endif; ?>
  <?php if($sub['feedback_adjunto']): ?><div class="mb-2"><strong>Retro adjunta:</strong> <a target="_blank" href="<?= base_url('/storage/materials/'.$sub['feedback_adjunto']) ?>">Descargar</a></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" action="<?= url_to('teacher/grade_update') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$sub['id'] ?>">
    <div class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Nota</label>
        <input type="number" step="0.01" min="0" max="100" name="nota" class="form-control" value="<?= h($sub['nota'] ?? '') ?>">
      </div>
      <div class="col-md-9">
        <label class="form-label">Feedback</label>
        <textarea name="feedback" class="form-control" rows="3"><?= h($sub['feedback_text'] ?? '') ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">Adjunto (opcional)</label>
        <input type="file" name="feedback_adjunto" class="form-control">
      </div>
    </div>
    <div class="mt-3 d-flex gap-2">
      <a class="btn btn-outline-secondary" href="<?= url_to('teacher/grades_task').'&id='.$sub['task_id'] ?>">Volver</a>
      <button class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>