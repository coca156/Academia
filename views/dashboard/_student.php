<?php /** @var array $kpis */ /** @var array $lists */ ?>
<div class="row g-3">
  <div class="col-6 col-lg-4"><div class="card p-3"><div class="small text-muted">Tareas pendientes</div><div class="fs-3 fw-bold"><?= (int)($kpis['tareas_pend']??0) ?></div></div></div>
  <div class="col-6 col-lg-4"><div class="card p-3"><div class="small text-muted">Asistencia (mes)</div><div class="fs-3 fw-bold"><?= number_format((float)($kpis['asistencia_mes']??0),1) ?>%</div></div></div>
  <div class="col-6 col-lg-4"><div class="card p-3"><div class="small text-muted">Promedio</div><div class="fs-3 fw-bold"><?= number_format((float)($kpis['promedio']??0),2) ?></div></div></div>
</div>
<div class="row g-3 mt-1">
  <div class="col-12">
    <div class="card p-3">
      <div class="fw-bold mb-2">Próximas tareas</div>
      <div class="table-responsive"><table class="table table-sm align-middle mb-0">
        <thead><tr><th>#</th><th>Tarea</th><th>Curso</th><th>Fecha límite</th></tr></thead>
        <tbody>
        <?php foreach(($lists['tareas_proximas'] ?? []) as $r): ?>
          <tr>
            <td class="text-muted">#<?= (int)$r['id'] ?></td>
            <td><?= h($r['titulo']) ?></td>
            <td><?= h($r['curso']) ?></td>
            <td><?= h($r['fecha_limite']) ?></td>
          </tr>
        <?php endforeach; if (empty($lists['tareas_proximas'])): ?>
          <tr><td colspan="4" class="text-center text-muted">Sin próximas tareas</td></tr>
        <?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>

<?php include __DIR__ . '/../partials/calendar_widget.php'; ?>
</div>
