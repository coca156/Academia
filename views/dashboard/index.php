<?php /** @var array $kpis */ /** @var array $lists */ /** @var string $role */ ?>
<div class="container-fluid py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"><i class="fa-solid fa-chart-line me-2"></i>Dashboard</h3>
  </div>

  <div class="row g-3 mb-2">
    <div class="col-md-6 col-xl-3">
      <div class="card p-3">
        <div class="small text-muted">Bienvenido</div>
        <div class="fs-5 fw-semibold"><?= h(current_user()['nombre'] ?? '') ?></div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="card p-3">
        <div class="small text-muted">Rol</div>
        <div class="fs-5 fw-semibold"><?= h(current_role() ?? '-') ?></div>
      </div>
    </div>
  </div>

  <?php if (current_role()==='admin'): ?>
    <?php include __DIR__.'/_admin.php'; ?>
  <?php elseif (current_role()==='teacher'): ?>
    <?php include __DIR__.'/_teacher.php'; ?>
  <?php else: ?>
    <?php include __DIR__.'/_student.php'; ?>
  <?php endif; ?>
</div>
