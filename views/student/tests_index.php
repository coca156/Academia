<h3 class="mb-3">Pruebas disponibles</h3>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>#</th><th>Prueba</th><th>Curso</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach (($tests ?? []) as $i => $t): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><?= h($t['titulo']) ?></td>
        <td><?= h($t['curso'] ?? '') ?></td>
        <td>
          <a class="btn btn-sm btn-primary" href="<?= url_to('student/test_take') ?>&id=<?= (int)$t['id'] ?>">Iniciar</a>
        </td>
      </tr>
    <?php endforeach; if (empty($tests)): ?>
      <tr><td colspan="4" class="text-center text-muted">No hay pruebas disponibles.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
