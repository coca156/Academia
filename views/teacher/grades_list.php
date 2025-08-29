<h3 class="mb-3">Calificar — Mis tareas</h3>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>Curso</th><th>Tarea</th><th>Entregas</th><th>Calificadas</th><th></th></tr></thead>
    <tbody>
      <?php foreach($tasks as $t): ?>
      <tr>
        <td><?= h($t['curso']) ?></td>
        <td><?= h($t['titulo']) ?></td>
        <td><span class="badge bg-secondary"><?= (int)$t['total_entregas'] ?></span></td>
        <td><span class="badge bg-success"><?= (int)$t['calificados'] ?></span></td>
        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= url_to('teacher/grades_task').'&id='.$t['id'] ?>">Ver entregas</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>