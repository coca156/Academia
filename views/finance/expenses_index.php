<div class="container py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Gastos</h3>
    <a class="btn btn-primary" href="<?= url_to('finance/expenses_create') ?>">Nuevo</a>
  </div>
  <?php if ($m = flash_get('s')): ?><div class="alert alert-success"><?= h($m) ?></div><?php endif; ?>
  <?php if ($m = flash_get('e')): ?><div class="alert alert-danger"><?= h($m) ?></div><?php endif; ?>
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead><tr><th>#</th><th>Concepto</th><th>Monto</th><th>Fecha</th><th>Categoría</th><th class="text-end">Acciones</th></tr></thead>
      <tbody>
        <?php foreach(($items ?? []) as $r): ?>
          <tr>
            <td><?= h($r['id']) ?></td>
            <td><?= h($r['concepto']) ?></td>
            <td>Q <?= number_format($r['amount'],2) ?></td>
            <td><?= h($r['paid_at']) ?></td>
            <td><?= h($r['category']) ?></td>
            <td class="text-end">
              <form class="d-inline" method="post" action="<?= url_to('finance/expenses_delete') ?>" onsubmit="return confirm('¿Eliminar gasto?');">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= h($r['id']) ?>"><button class="btn btn-sm btn-outline-danger">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(empty($items)): ?><tr><td colspan="6" class="text-center text-muted">Sin gastos</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
