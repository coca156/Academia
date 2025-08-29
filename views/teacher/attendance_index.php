<h3 class="mb-3">Asistencia — Control del maestro</h3>
<form class="row g-3 mb-3">
  <div class="col-md-6">
    <label class="form-label">Curso</label>
    <select name="course_id" class="form-select" onchange="this.form.submit()">
      <?php foreach($courses as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= ($course_id==$c['id'])?'selected':'' ?>><?= h($c['nombre']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label">Fecha</label>
    <input type="date" name="fecha" class="form-control" value="<?= h($fecha) ?>" onchange="this.form.submit()">
  </div>
</form>

<form method="post" action="<?= url_to('teacher/attendance_update') ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="course_id" value="<?= (int)$course_id ?>">
  <input type="hidden" name="fecha" value="<?= h($fecha) ?>">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Estudiante</th><th>Estado</th><th>Hora</th><th>Origen</th></tr></thead>
      <tbody>
        <?php foreach($students as $s): $r = $map[$s['id']] ?? null; ?>
        <tr>
          <td><?= h($s['nombre']) ?></td>
          <td style="max-width:280px">
            <?php $val = $r['estado'] ?? 'ausente'; ?>
            <select class="form-select form-select-sm" name="estado[<?= (int)$s['id'] ?>]">
              <option value="presente" <?= $val==='presente'?'selected':'' ?>>Presente</option>
              <option value="tarde" <?= $val==='tarde'?'selected':'' ?>>Tarde</option>
              <option value="ausente" <?= $val==='ausente'?'selected':'' ?>>Ausente</option>
            </select>
          </td>
          <td><?= h($r['hora'] ?? '—') ?></td>
          <td class="text-muted"><?= h($r['origen'] ?? '—') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-2"><button class="btn btn-primary">Guardar cambios</button></div>
</form>