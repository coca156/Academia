<div class="container py-3">
  <h3>Pagos del cargo #<?= h($invoice['id'] ?? '') ?></h3>
  <div class="mb-2">
    <a class="btn btn-primary" href="<?= url_to('finance/payments_create').'?invoice_id='.intval($invoice['id']) ?>">Nuevo pago</a>
    <a class="btn btn-secondary" href="<?= url_to('finance/invoices') ?>">Volver a cargos</a>
  </div>
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead><tr><th>#</th><th>Monto</th><th>Fecha</th><th>Método</th><th>Notas</th><th class="text-end">Acciones</th></tr></thead>
      <tbody>
        <?php foreach(($items ?? []) as $p): ?>
          <tr>
            <td><?= h($p['id']) ?></td>
            <td>Q <?= number_format($p['amount'],2) ?></td>
            <td><?= h($p['paid_at']) ?></td>
            <td><?= h($p['method']) ?></td>
            <td><?= h($p['notes']) ?></td>
            <td class="text-end">
              <form class="d-inline" method="post" action="<?= url_to('finance/payments_delete') ?>" onsubmit="return confirm('¿Eliminar pago?');">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= h($p['id']) ?>">
                <input type="hidden" name="invoice_id" value="<?= h($invoice['id']) ?>">
                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?><tr><td colspan="6" class="text-center text-muted">Sin pagos</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
