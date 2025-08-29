<?php /** @var array $courses */ /** @var array $events */ ?>
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12">
      <div class="card p-3">
        <div class="fw-bold mb-2">Crear evento</div>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">Título</label>
              <input required name="titulo" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Tipo</label>
              <select name="tipo" class="form-select">
                <option value="evento">Evento</option>
                <option value="examen">Examen</option>
                <option value="reunion">Reunión</option>
                <option value="feriado">Feriado</option>
                <option value="otro">Otro</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Curso (opcional)</label>
              <select name="course_id" class="form-select">
                <option value="">— General —</option>
                <?php foreach($courses as $c): ?>
                  <option value="<?= (int)$c['id'] ?>"><?= h($c['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Audiencia</label>
              <select name="audience" class="form-select">
                <option value="todos">Todos</option>
                <option value="estudiantes">Estudiantes</option>
                <option value="maestros">Maestros</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Inicio</label>
              <input type="datetime-local" required name="start_at" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Fin (opcional)</label>
              <input type="datetime-local" name="end_at" class="form-control">
            </div>
            <div class="col-md-2">
              <label class="form-label">Todo el día</label>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="all_day" value="1" id="allday">
                <label class="form-check-label" for="allday">Sí</label>
              </div>
            </div>
            <div class="col-md-2">
              <label class="form-label">Color</label>
              <input name="color" placeholder="#1B64AE" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Enlace (opcional)</label>
              <input name="link_url" class="form-control" placeholder="https://...">
            </div>
<div class="col-md-4">
  <label class="form-label">Imagen (opcional)</label>
  <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp">
</div>
<div class="col-12">
              <label class="form-label">Descripción</label>
              <textarea name="descripcion" rows="2" class="form-control"></textarea>
            </div>
<div class="col-md-4">
  <label class="form-label">Imagen (opcional)</label>
  <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp">
</div>
<div class="col-12">
              <button class="btn btn-primary mt-2" type="submit">Crear evento</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="col-12">
      <div class="card p-3">
        <div class="fw-bold mb-2">Eventos existentes</div>
        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead><tr><th>Título</th><th>Tipo</th><th>Audiencia</th><th>Curso</th><th>Inicio</th><th>Fin</th><th></th></tr></thead>
            <tbody>
              <?php foreach($events as $e): ?>
              <tr>
                <td><?= h($e['titulo']) ?></td>
                <td><?= h($e['tipo']) ?></td>
                <td><?= h($e['audience']) ?></td>
                <td><?= h($e['course'] ?? '—') ?></td>
                <td><?= h($e['start_at']) ?></td>
                <td><?= h($e['end_at'] ?? '—') ?></td>
                <td>
                  <a class="btn btn-sm btn-outline-danger" href="<?= h(url_to('teacher/events_manager')) . '&delete=' . (int)$e['id'] . '&_csrf=' . h(csrf_token()) ?>" onclick="return confirm('¿Eliminar evento?')">Eliminar</a>
                </td>
              </tr>
              <?php endforeach; if (empty($events)): ?>
                <tr><td colspan="7" class="text-center text-muted">Sin eventos</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
