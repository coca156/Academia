
<?php /** @var array $courses */ ?>
<div class="container py-3">
  <h3>Enlace de clase (Zoom/Meet)</h3>
  <?php if ($m = flash_get('e')): ?><div class="alert alert-danger"><?= h($m) ?></div><?php endif; ?>
  <?php if ($m = flash_get('s')): ?><div class="alert alert-success"><?= h($m) ?></div><?php endif; ?>
  <p class="text-muted">Define el enlace de videoconferencia para cada curso que impartes. Puede ser un enlace de Zoom, Google Meet u otra plataforma.</p>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Curso</th><th style="width:60%">Enlace</th><th class="text-end"></th></tr></thead>
      <tbody>
      <?php foreach ($courses as $c): ?>
        <tr>
          <td><?= h($c['nombre']) ?></td>
          <td>
            <form class="d-flex gap-2" method="post" action="<?= url_to('teacher/meeting_update') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="course_id" value="<?= (int)$c['id'] ?>">
              <input name="enlace" class="form-control" placeholder="https://meet.google.com/..." value="<?= h($c['enlace']) ?>">
              <button class="btn btn-primary">Guardar</button>
            </form>
          </td>
          <td class="text-end">
            <?php if (!empty($c['enlace'])): ?>
              <a class="btn btn-outline-secondary btn-sm" target="_blank" href="<?= h($c['enlace']) ?>"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i>Abrir</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
