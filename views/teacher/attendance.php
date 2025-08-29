<?php /** @var array $courses */ /** @var array $students */ /** @var array $map */ ?>
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12">
      <div class="card p-3">
        <div class="fw-bold mb-2">Asistencia</div>
        <form method="get" action="<?= h(url_to('teacher/attendance')) ?>" class="row g-2">
          <div class="col-md-4">
            <label class="form-label">Curso</label>
            <select name="course_id" class="form-select" onchange="this.form.submit()">
              <?php foreach($courses as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= (isset($_GET['course_id']) && (int)$_GET['course_id']==(int)$c['id'])?'selected':'' ?>><?= h($c['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="date" value="<?= h($date) ?>" class="form-control" onchange="this.form.submit()">
          </div>
        </form>
      </div>
    </div>

    <div class="col-12">
      <div class="card p-3">
        <form method="post" action="<?= h(url_to('teacher/attendance')) ?>">
          <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="course_id" value="<?= (int)$course_id ?>">
          <input type="hidden" name="date" value="<?= h($date) ?>">
          <div class="table-responsive">
            <table class="table table-sm align-middle">
              <thead><tr><th>Alumno</th><th style="width:140px">Presente</th></tr></thead>
              <tbody>
                <?php foreach($students as $s): $uid=(int)$s['id']; ?>
                <tr>
                  <td><?= h($s['nombre']) ?></td>
                  <td>
                    <input type="hidden" name="all_ids[]" value="<?= $uid ?>">
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" name="present[]" value="<?= $uid ?>" <?= !empty($map[$uid])?'checked':'' ?>>
                    </div>
                  </td>
                </tr>
                <?php endforeach; if(empty($students)): ?>
                <tr><td colspan="2" class="text-center text-muted">Selecciona un curso</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
          <button class="btn btn-primary">Guardar asistencia</button>
        </form>
      </div>
    </div>
  </div>
</div>
