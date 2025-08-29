
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Pruebas</h3>
  <a class="btn btn-primary" href="<?= url_to('teacher/tests_create') ?>"><i class="fa-solid fa-plus me-1"></i>Nueva</a>
</div>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>Curso</th><th>Título</th><th>Preguntas</th><th>Intentos</th><th>Estado</th><th></th></tr></thead>
    <tbody>
      <?php foreach($tests as $t): ?>
      <tr>
        <td><?= h($t['curso']) ?></td>
        <td><?= h($t['titulo']) ?></td>
        <td><span class="badge bg-secondary"><?= (int)$t['preguntas'] ?></span></td>
        <td><?= (int)$t['intentos_max'] ?></td>
        <td><span class="badge <?= $t['estado']? 'bg-success':'bg-secondary' ?>"><?= $t['estado']?'activa':'inactiva' ?></span></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-primary" href="<?= url_to('teacher/tests_questions').'&id='.$t['id'] ?>"><i class="fa-regular fa-circle-question"></i> Preguntas</a>
          <a class="btn btn-sm btn-outline-secondary" href="<?= url_to('teacher/tests_edit').'&id='.$t['id'] ?>"><i class="fa-regular fa-pen-to-square"></i></a>
          <form class="d-inline" method="post" action="<?= url_to('teacher/tests_delete') ?>" onsubmit="return confirm('¿Eliminar prueba?')">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <button class="btn btn-sm btn-outline-danger"><i class="fa-regular fa-trash-can"></i></button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
