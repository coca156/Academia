<div class="container py-3">
  <h3>Nuevo pago para cargo #<?= h($invoice['id'] ?? '') ?></h3>
  <?php if ($m = flash_get('e')): ?><div class="alert alert-danger"><?= h($m) ?></div><?php endif; ?>
  <form method="post" action="<?= url_to('finance/payments_store') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="invoice_id" value="<?= h($invoice['id']) ?>">
    <div class="row g-3">
      <div class="col-md-4"><label class="form-label">Monto</label><input type="number" min="0.01" step="0.01" name="amount" class="form-control" required></div>
      <div class="col-md-4"><label class="form-label">Fecha de pago</label><input type="date" name="paid_at" class="form-control" value="<?= date('Y-m-d') ?>"></div>
      <div class="col-md-4"><label class="form-label">Método</label><input name="method" class="form-control" placeholder="Efectivo/Transferencia/Tarjeta"></div>
      <div class="col-12"><label class="form-label">Notas</label><input name="notes" class="form-control"></div>
    </div>
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-primary">Registrar</button>
      <a class="btn btn-secondary" href="<?= url_to('finance/payments').'?invoice_id='.intval($invoice['id']) ?>">Cancelar</a>
    </div>
  </form>
</div>
