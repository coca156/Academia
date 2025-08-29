<?php /** @var array $courses */ /** @var array $schedules */ ?>
<?php $selectedCourse = $_POST['course_id'] ?? ($course_id ?? null); ?>
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12">
      <div class="card p-3">
        <div class="fw-bold mb-2">Programar sesión (Zoom/Meet)</div>
        <form method="post" class="row g-2">
          <?php if (function_exists('csrf_token')): ?>
          <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
          <?php endif; ?>
          <div class="col-md-4">
            <label class="form-label">Curso</label>
            <select name="course_id" class="form-select">
              <?php foreach(($courses ?? []) as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= ($selectedCourse==(int)$c['id'])?'selected':'' ?>><?= h($c['nombre'] ?? ($c['title'] ?? ('Curso '.$c['id']))) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Fecha y hora</label>
            <input type="text" name="when" class="form-control" placeholder="dd/mm/aaaa --:--">
          </div>
          <div class="col-md-4">
            <label class="form-label">Duración (min)</label>
            <input type="number" name="duration" class="form-control" value="60" min="10" step="5">
          </div>
          <div class="col-12">
            <label class="form-label">Enlace</label>
            <input type="url" name="link_url" class="form-control" placeholder="https://meet.google.com/... o https://zoom.us/j/...">
          </div>
          <div class="col-12">
            <label class="form-label">Notas (opcional)</label>
            <textarea name="notes" rows="2" class="form-control"></textarea>
          </div>
          <div class="col-12">
            <button class="btn btn-primary">Guardar sesión</button>
          </div>
        </form>
      </div>
    </div>

    <div class="col-12">
      <div class="card p-3">
        <div class="fw-bold mb-2">Sesiones programadas</div>
        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead><tr>
              <th>Fecha</th><th>Duración</th><th>Enlace</th><th>Notas</th><th></th>
            </tr></thead>
            <tbody>
              <?php foreach(($schedules ?? []) as $s): ?>
              <tr>
                <td><?= h($s['_when'] ?? $s['when'] ?? '') ?></td>
                <td><?= h($s['duration'] ?? '') ?></td>
                <td><?php if(!empty($s['link_url'])): ?><a target="_blank" href="<?= h($s['link_url']) ?>">Abrir</a><?php endif; ?></td>
                <td><?= h($s['notes'] ?? '') ?></td>
                <td></td>
              </tr>
              <?php endforeach; if(empty($schedules)): ?>
                <tr><td colspan="5" class="text-center text-muted">Sin sesiones programadas</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
