
<h3 class="mb-3">Preguntas — <?= h($test['titulo']) ?> <small class="text-muted">/ <?= h($test['curso']) ?></small></h3>

<div class="card p-3 mb-3">
  <form class="row g-3" method="post" action="<?= url_to('teacher/question_store') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="test_id" value="<?= (int)$test['id'] ?>">
    <div class="col-md-6">
      <label class="form-label">Enunciado</label>
      <input type="text" name="enunciado" class="form-control" required>
    </div>
    <div class="col-md-2">
      <label class="form-label">Tipo</label>
      <select name="tipo" class="form-select"><option value="mcq">Opción única</option><option value="mcqm">Opciones múltiples</option><option value="vf">Verdadero/Falso</option></select>
    </div>
    <div class="col-md-2">
      <label class="form-label">Puntos</label>
      <input type="number" step="0.1" name="puntos" class="form-control" value="1">
    </div>
    <div class="col-md-2">
      <label class="form-label">Orden</label>
      <input type="number" name="orden" class="form-control" value="0">
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Agregar pregunta</button>
    </div>
  </form>
</div>

<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>#</th><th>Enunciado</th><th>Tipo</th><th>Puntos</th><th>Opciones</th><th></th></tr></thead>
    <tbody>
      <?php foreach($questions as $q): ?>
      <tr>
        <td><?= (int)$q['orden'] ?></td>
        <td><?= h($q['enunciado']) ?></td>
        <td><?= h($q['tipo']) ?></td>
        <td><?= h($q['puntos']) ?></td>
        <td>
          <?php foreach(($optionsByQ[$q['id']] ?? []) as $o): ?>
            <span class="badge <?= $o['es_correcta']?'bg-success':'bg-secondary' ?>"><?= h($o['texto']) ?></span>
          <?php endforeach; ?>
          <form class="d-inline" method="post" action="<?= url_to('teacher/option_store') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="test_id" value="<?= (int)$test['id'] ?>">
            <input type="hidden" name="question_id" value="<?= (int)$q['id'] ?>">
            <input type="text" name="texto" required placeholder="Nueva opción">
            <label class="ms-1"><input type="checkbox" name="es_correcta" value="1"> correcta</label>
            <button class="btn btn-sm btn-outline-primary">+</button>
          </form>
        </td>
        <td class="text-end">
          <form class="d-inline" method="post" action="<?= url_to('teacher/question_delete') ?>" onsubmit="return confirm('¿Eliminar pregunta?')">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$q['id'] ?>">
            <input type="hidden" name="test_id" value="<?= (int)$test['id'] ?>">
            <button class="btn btn-sm btn-outline-danger"><i class="fa-regular fa-trash-can"></i></button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
