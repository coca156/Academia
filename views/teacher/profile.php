<?php $u = $user ?? current_user(); $avatar = trim($u['avatar'] ?? ''); $avatarUrl = $avatar ? (strpos($avatar,'/')===0?$avatar:'uploads/avatars/'.$avatar) : ''; ?>
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12 col-md-4">
      <div class="card p-3 text-center">
        <div class="fw-bold mb-2">Mi foto</div>
        <?php if ($avatarUrl): ?>
          <img src="<?= h($avatarUrl) ?>" alt="Avatar" style="width:160px;height:160px;object-fit:cover;border-radius:999px;border:4px solid #e5e7eb;">
        <?php else: ?>
          <div class="text-muted">Sin foto</div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-12 col-md-8"><div class="card p-3 mt-3">
  <div class="fw-bold mb-2">Información del perfil</div>
  <form method="post">
    <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nombre</label>
        <input name="display_name" class="form-control" value="<?= h(($user['nombre'] ?? ($user['name'] ?? ''))) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Curso (solo para mostrar)</label>
        <select name="profile_course_id" class="form-select">
          <?php foreach (($courses ?? []) as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (isset($selectedCourseId) && (int)$selectedCourseId === (int)$c['id']) ? 'selected' : '' ?>><?= h($c['nombre'] ?? ('Curso #'.(int)$c['id'])) ?></option>
          <?php endforeach; ?>
        </select>
        <div class="form-text">Se guarda para esta sesión, no modifica la base de datos.</div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Guardar cambios</button>
      </div>
    </div>
  </form>
</div>

      <div class="card p-3">
        <div class="fw-bold mb-2">Actualizar foto</div>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
          <input type="file" name="avatar" accept="image/*" class="form-control" required>
          <button class="btn btn-primary mt-2">Guardar</button>
        </form>
      </div>
    </div>
  </div>
</div>
