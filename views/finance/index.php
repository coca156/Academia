<div class="container py-3">
  <h3>Finanzas</h3>
  <div class="row g-3">
    <div class="col-md-4"><div class="card p-3"><div class="small text-muted">Ingresos (pagos)</div><div class="fs-5 fw-semibold">Q <?= number_format($ingresos,2) ?></div></div></div>
    <div class="col-md-4"><div class="card p-3"><div class="small text-muted">Pendiente por cobrar</div><div class="fs-5 fw-semibold">Q <?= number_format($pendiente,2) ?></div></div></div>
    <div class="col-md-4"><div class="card p-3"><div class="small text-muted">Gastos</div><div class="fs-5 fw-semibold">Q <?= number_format($gastos,2) ?></div></div></div>
  </div>
  <div class="d-flex gap-2 mt-3">
    <a class="btn btn-outline-primary" href="<?= url_to('finance/invoices') ?>">Cargos</a>
    <a class="btn btn-outline-primary" href="<?= url_to('finance/expenses') ?>">Gastos</a>
    <a class="btn btn-outline-primary" href="<?= url_to('finance/report') ?>">Reporte</a>
  </div>
</div>
