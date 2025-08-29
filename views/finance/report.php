<div class="container py-3">
  <h3>Reporte: Ingresos vs Gastos</h3>
  <form class="row g-2 align-items-end mb-3" method="get" action="">
    <input type="hidden" name="route" value="finance/report">
    <div class="col-md-3"><label class="form-label">Desde</label><input type="date" name="from" class="form-control" value="<?= h($from) ?>"></div>
    <div class="col-md-3"><label class="form-label">Hasta</label><input type="date" name="to" class="form-control" value="<?= h($to) ?>"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Filtrar</button></div>
  </form>
  <div class="row g-3">
    <div class="col-md-6"><div class="card p-3"><div class="small text-muted">Ingresos</div><div class="fs-5 fw-semibold">Q <?= number_format($ingresos,2) ?></div></div></div>
    <div class="col-md-6"><div class="card p-3"><div class="small text-muted">Gastos</div><div class="fs-5 fw-semibold">Q <?= number_format($egresos,2) ?></div></div></div>
  </div>
</div>
