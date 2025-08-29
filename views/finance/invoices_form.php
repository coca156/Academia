<?php $isEdit = isset($item); ?>
<div class="container py-3">
  <h3><?= $isEdit ? 'Editar cargo' : 'Nuevo cargo' ?></h3>
  <?php if ($m = flash_get('e')): ?><div class="alert alert-danger"><?= h($m) ?></div><?php endif; ?>
  <form method="post" action="<?= $isEdit ? url_to('finance/invoices_update') : url_to('finance/invoices_store') ?>">
    <?= csrf_field() ?><?php if($isEdit): ?><input type="hidden" name="id" value="<?= h($item['id']) ?>"><?php endif; ?>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Alumno</label>
        <select name="student_id" class="form-select" required>
          <option value="">Seleccione...</option>
          <?php foreach(($alumnos ?? []) as $u): ?>
            <?php $sel = ($item['student_id'] ?? null)==$u['id'] ? 'selected' : ''; ?>
            <option value="<?= h($u['id']) ?>" <?= $sel ?>><?= h($u['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6"><label class="form-label">Concepto</label>
        <input name="concepto" class="form-control" value="<?= h($item['concepto'] ?? '') ?>" required></div>
      <div class="col-md-3"><label class="form-label">Monto</label>
        <input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="<?= h($item['amount'] ?? '0.00') ?>" required></div>
      <div class="col-md-3"><label class="form-label">Fecha vencimiento</label>
        <input type="date" name="due_date" class="form-control" value="<?= h($item['due_date'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Estado</label>
        <?php $st = $item['status'] ?? 'open'; ?>
        <select name="status" class="form-select">
          <option value="open"  <?= $st==='open'?'selected':'' ?>>Abierto</option>
          <option value="paid"  <?= $st==='paid'?'selected':'' ?>>Pagado</option>
          <option value="void"  <?= $st==='void'?'selected':'' ?>>Anulado</option>
        </select>
      </div>
    </div>
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-primary"><?= $isEdit ? 'Actualizar' : 'Crear' ?></button>
      <a class="btn btn-secondary" href="<?= url_to('finance/invoices') ?>">Cancelar</a>
    </div>
  </form>
</div>
