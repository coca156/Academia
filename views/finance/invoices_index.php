<div class="container py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Cargos (invoices)</h3>
    <a class="btn btn-primary" href="<?= url_to('finance/invoices_create') ?>">Nuevo</a>
  </div>
  <?php if ($m = flash_get('s')): ?><div class="alert alert-success"><?= h($m) ?></div><?php endif; ?>
  <?php if ($m = flash_get('e')): ?><div class="alert alert-danger"><?= h($m) ?></div><?php endif; ?>
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead><tr><th>#</th><th>Alumno</th><th>Concepto</th><th>Monto</th><th>Vence</th><th>Status</th><th>Pagado</th><th>Pendiente</th><th class="text-end">Acciones</th></tr></thead>
      <tbody>
        <?php foreach(($items ?? []) as $r): $pagado = (float)($r['pagado'] ?? 0); $pend = max(0, (float)$r['amount'] - $pagado); ?>
        <tr>
          <td><?= h($r['id']) ?></td>
          <td><?= h($r['alumno']) ?></td>
          <td><?= h($r['concepto']) ?></td>
          <td>Q <?= number_format($r['amount'],2) ?></td>
          <td><?= h($r['due_date']) ?></td>
          <td><?= h($r['status']) ?></td>
          <td>Q <?= number_format($pagado,2) ?></td>
          <td>Q <?= number_format($pend,2) ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="<?= url_to('finance/invoices_edit').'?id='.$r['id'] ?>">Editar</a>
            <a class="btn btn-sm btn-outline-success" href="<?= url_to('finance/payments').'?invoice_id='.$r['id'] ?>">Pagos</a>
            <form class="d-inline" method="post" action="<?= url_to('finance/invoices_delete') ?>" onsubmit="return confirm('¿Eliminar cargo?');">
              <?= csrf_field() ?><input type="hidden" name="id" value="<?= h($r['id']) ?>"><button class="btn btn-sm btn-outline-danger">Eliminar</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($items)): ?><tr><td colspan="9" class="text-center text-muted">Sin cargos</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
