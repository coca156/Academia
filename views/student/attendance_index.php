
<h3 class="mb-3">Mi asistencia</h3>
<p class="text-muted">Registro de asistencia.</p>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>Fecha</th><th>Curso</th><th>Estado</th></tr></thead>
    <tbody>
      <?php foreach(($rows ?? []) as $r): ?>
        <tr>
          <td><?= h($r['fecha'] ?? '') ?></td>
          <td><?= h($r['curso'] ?? '') ?></td>
          <td><?= h($r['estado'] ?? '') ?></td>
        </tr>
      <?php endforeach; if (empty($rows)): ?>
        <tr><td colspan="3" class="text-muted text-center">Sin registros por ahora.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
