<div class="container py-3">
  <h3>Nuevo gasto</h3>
  <?php if ($m = flash_get('e')): ?><div class="alert alert-danger"><?= h($m) ?></div><?php endif; ?>
  <form method="post" action="<?= url_to('finance/expenses_store') ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Concepto</label><input name="concepto" class="form-control" required></div>
      <div class="col-md-3"><label class="form-label">Monto</label><input type="number" min="0.01" step="0.01" name="amount" class="form-control" required></div>
      <div class="col-md-3"><label class="form-label">Fecha</label><input type="date" name="paid_at" class="form-control" value="<?= date('Y-m-d') ?>"></div>
      <div class="col-md-4"><label class="form-label">Categoría</label><input name="category" class="form-control" placeholder="Renta, Servicios, etc."></div>
    </div>
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-primary">Guardar</button>
      <a class="btn btn-secondary" href="<?= url_to('finance/expenses') ?>">Cancelar</a>
    </div>
  </form>
</div>
