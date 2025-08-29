<?php /** @var array $kpis */ /** @var array $lists */ ?>

<div class="row g-3 mb-1">
  <div class="col-12">
    <div class="d-flex align-items-center gap-3">
      <?php $uu=current_user(); $av=trim($uu['avatar']??''); $avUrl=$av?(strpos($av,'/')===0?$av:'uploads/avatars/'.$av):''; ?>
      <?php if($avUrl): ?><img src="<?= h($avUrl) ?>" alt="Foto" style="width:56px;height:56px;border-radius:999px;object-fit:cover;border:2px solid #e5e7eb;"><?php endif; ?>
      <div class="small text-muted"> </div>
    </div>
  </div>
</div>
<!-- / *avatar-card* -->
<div class="row g-3">
  <div class="col-6 col-lg-4"><div class="card p-3"><div class="small text-muted">Mis cursos</div><div class="fs-3 fw-bold"><?= (int)($kpis['mis_cursos'] ?? 0) ?></div></div></div>
  <div class="col-6 col-lg-4"><div class="card p-3"><div class="small text-muted">Tareas por calificar</div><div class="fs-3 fw-bold"><?= (int)($kpis['tareas_calif'] ?? 0) ?></div></div></div>
  <div class="col-6 col-lg-4"><div class="card p-3"><div class="small text-muted">Alumnos (total)</div><div class="fs-3 fw-bold"><?= (int)($kpis['alumnos_total'] ?? 0) ?></div></div></div>
</div>
<div class="row g-3 mt-1">
  <div class="col-12">
    <div class="card p-3">
      <div class="fw-bold mb-2">Entregas pendientes de calificar</div>
      <div class="table-responsive"><table class="table table-sm align-middle mb-0">
        <thead><tr><th>#</th><th>Alumno</th><th>Tarea</th><th>Fecha límite</th></tr></thead>
        <tbody>
        <?php foreach(($lists['pendientes'] ?? []) as $r): ?>
          <tr>
            <td class="text-muted">#<?= (int)$r['id'] ?></td>
            <td><?= h($r['alumno']) ?></td>
            <td><?= h($r['titulo']) ?></td>
            <td><?= h($r['fecha_limite']) ?></td>
          </tr>
        <?php endforeach; if (empty($lists['pendientes'])): ?>
          <tr><td colspan="4" class="text-center text-muted">Sin pendientes</td></tr>
        <?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>

<?php include __DIR__ . '/../partials/calendar_widget.php'; ?>
</div>
