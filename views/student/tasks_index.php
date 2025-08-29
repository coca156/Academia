
<h3 class="mb-3">Tareas</h3>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>#</th><th>Tarea</th><th>Curso</th><th>Fecha límite</th><th>Estado</th><th>Nota</th></tr></thead>
    <tbody>
    <?php foreach (($rows ?? []) as $i => $r): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><?= h($r['titulo']) ?></td>
        <td><?= h($r['curso']) ?></td>
        <td><?= h($r['fecha_limite'] ?? '—') ?></td>
        <td><?= h($r['sub_estado'] ?? 'pendiente') ?></td>
        <td><?= $r['nota'] !== null ? h($r['nota']) : '—' ?></td>
      </tr>
    <?php endforeach; if (empty($rows)): ?>
      <tr><td colspan="6" class="text-center text-muted">Sin tareas asignadas.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
