<?php /** @var array $kpis */ /** @var array $lists */ ?>
<?php
  $ing  = (float)($kpis['ing_cur'] ?? 0);
  $ingp = (float)($kpis['ing_prev'] ?? 0);
  $gas  = (float)($kpis['gas_cur'] ?? 0);
  $gasp = (float)($kpis['gas_prev'] ?? 0);
  $bal  = (float)($kpis['balance_cur'] ?? 0);
  $balp = (float)($kpis['balance_prev'] ?? 0);
  $aln  = (int)($kpis['new_students_cur'] ?? 0);
  $alnp = (int)($kpis['new_students_prev'] ?? 0);
  $pct = function($cur,$prev){ if($prev>0){ return (($cur-$prev)/$prev)*100; } return $cur>0?100:0; };
?>
<div class="row g-3 mb-2">
  <div class="col-6 col-xl-3"><div class="kpi">
    <div class="small text-muted">Ingresos</div>
    <div class="d-flex align-items-baseline gap-2">
      <div class="fs-3 fw-bold">Q <?= number_format($ing,2) ?></div>
      <?php $p=$pct($ing,$ingp); ?>
      <span class="badge rounded-pill <?= $p>=0?'bg-success-subtle text-success':'bg-danger-subtle text-danger' ?>"><?= $p>=0?'↑':'↓' ?> <?= number_format(abs($p),2) ?>%</span>
    </div>
    <div class="text-muted small">vs mes anterior</div>
  </div></div>
  <div class="col-6 col-xl-3"><div class="kpi">
    <div class="small text-muted">Gastos</div>
    <div class="d-flex align-items-baseline gap-2">
      <div class="fs-3 fw-bold">Q <?= number_format($gas,2) ?></div>
      <?php $p=$pct($gas,$gasp); ?>
      <span class="badge rounded-pill <?= $p<=0?'bg-success-subtle text-success':'bg-danger-subtle text-danger' ?>"><?= $p<=0?'↓':'↑' ?> <?= number_format(abs($p),2) ?>%</span>
    </div>
    <div class="text-muted small">vs mes anterior</div>
  </div></div>
  <div class="col-6 col-xl-3"><div class="kpi">
    <div class="small text-muted">Balance</div>
    <div class="d-flex align-items-baseline gap-2">
      <div class="fs-3 fw-bold">Q <?= number_format($bal,2) ?></div>
      <?php $p=$pct($bal,$balp); ?>
      <span class="badge rounded-pill <?= $p>=0?'bg-success-subtle text-success':'bg-danger-subtle text-danger' ?>"><?= $p>=0?'↑':'↓' ?> <?= number_format(abs($p),2) ?>%</span>
    </div>
    <div class="text-muted small">vs mes anterior</div>
  </div></div>
  <div class="col-6 col-xl-3"><div class="kpi">
    <div class="small text-muted">Nuevos alumnos</div>
    <div class="d-flex align-items-baseline gap-2">
      <div class="fs-3 fw-bold"><?= (int)$aln ?></div>
      <?php $p=$pct($aln,$alnp); ?>
      <span class="badge rounded-pill <?= $p>=0?'bg-success-subtle text-success':'bg-danger-subtle text-danger' ?>"><?= $p>=0?'↑':'↓' ?> <?= number_format(abs($p),2) ?>%</span>
    </div>
    <div class="text-muted small">vs mes anterior</div>
  </div></div>
</div>

<div class="row g-3">
  <div class="col-6 col-lg-2"><div class="card p-3"><div class="small text-muted">Alumnos</div><div class="fs-3 fw-bold"><?= (int)$kpis['alumnos'] ?></div></div></div>
  <div class="col-6 col-lg-2"><div class="card p-3"><div class="small text-muted">Catedráticos</div><div class="fs-3 fw-bold"><?= (int)$kpis['catedras'] ?></div></div></div>
  <div class="col-6 col-lg-2"><div class="card p-3"><div class="small text-muted">Cursos activos</div><div class="fs-3 fw-bold"><?= (int)$kpis['cursos'] ?></div></div></div>
  <div class="col-6 col-lg-2"><div class="card p-3"><div class="small text-muted">Matrículas</div><div class="fs-3 fw-bold"><?= (int)$kpis['matriculas'] ?></div></div></div>
  <div class="col-6 col-lg-2"><div class="card p-3"><div class="small text-muted">Ingresos (mes)</div><div class="fs-3 fw-bold">Q <?= number_format((float)(isset($kpis['ingresos_mes']) ? $kpis['ingresos_mes'] : 0),2) ?></div></div></div>
  <div class="col-6 col-lg-2"><div class="card p-3"><div class="small text-muted">Morosidad</div><div class="fs-3 fw-bold">Q <?= number_format((float)$kpis['morosidad'],2) ?></div></div></div>
</div>

<div class="row g-3 mt-1">
  <div class="col-lg-7">
    <div class="card p-3 h-100">
      <div class="d-flex align-items-center justify-content-between mb-2"><div class="fw-bold">Alumnos recientes</div></div>
      <div class="table-responsive"><table class="table table-sm align-middle mb-0">
        <thead><tr><th>#</th><th>Nombre</th><th>Correo</th><th>Alta</th></tr></thead>
        <tbody>
        <?php foreach(($lists['alumnos_recientes'] ?? []) as $r): ?>
          <tr>
            <td class="text-muted">#<?= (int)$r['id'] ?></td>
            <td><?= h($r['nombre']) ?></td>
            <td><?= h($r['email']) ?></td>
            <td><?= h($r['created_at']) ?></td>
          </tr>
        <?php endforeach; if (empty($lists['alumnos_recientes'])): ?>
          <tr><td colspan="4" class="text-center text-muted">Sin registros</td></tr>
        <?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card p-3 h-100">
      <div class="fw-bold mb-2">Facturas por vencer (15 días)</div>
      <ul class="list-group list-group-flush">
      <?php foreach(($lists['facturas_pend'] ?? []) as $f): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <div>
            <div class="fw-semibold"><?= h($f['concepto']) ?></div>
            <div class="small text-muted">Alumno #<?= (int)$f['user_id'] ?> • <?= h($f['fecha']) ?></div>
          </div>
          <div class="badge bg-warning text-dark">Q <?= number_format((float)$f['monto'],2) ?></div>
        </li>
      <?php endforeach; if(empty($lists['facturas_pend'])): ?>
        <li class="list-group-item text-center text-muted">Sin facturas próximas</li>
      <?php endif; ?>
      </ul>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-12">
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="fw-bold">Ingresos vs Gastos (12 meses)</div>
      </div>
      <canvas id="chart_ie12m"></canvas>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(() => {
  const ctx = document.getElementById('chart_ie12m');
  if(!ctx) return;
  const data = {
    labels: <?= json_encode($chart['labels'] ?? []) ?>,
    datasets: [
      { label: 'Ingresos', data: <?= json_encode($chart['ingresos'] ?? []) ?>, tension: .35 },
      { label: 'Gastos',   data: <?= json_encode($chart['gastos'] ?? []) ?>,   tension: .35 }
    ]
  };
  new Chart(ctx, { type: 'line', data, options: { responsive: true, plugins: { legend: { display: true } }, scales: { y: { beginAtZero: true } } } });
})();
</script>


<!-- start: finance quick link -->
<div class="row g-3 mb-2">
  <div class="col-12 col-xl-3">
    <a href="?route=finance/index" class="text-decoration-none">
      <div class="card p-3 bg-primary text-white h-100">
        <div class="d-flex align-items-center">
          <i class="fa-solid fa-receipt fa-2x me-3"></i>
          <div>
            <div class="small">Finanzas</div>
            <div class="fs-5 fw-semibold">Ir al módulo</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>
<!-- end: finance quick link -->

<?php include __DIR__ . '/../partials/calendar_widget.php'; ?>
