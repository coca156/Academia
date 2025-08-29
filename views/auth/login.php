<?php /* Modern login page */ ?>
<div class="auth-left">
  <div>
    <div class="auth-brand">
      <i class="fa-solid fa-circle-notch"></i>
      <span><?= APP_NAME ?></span>
    </div>
    <div class="mt-4">
      <div class="display-6 fw-bold">Software de gestión todo en uno para tu academia</div>
      <div class="text-white-50 mt-2">Centraliza alumnos, clases, pagos y reportes en un solo lugar.</div>
    </div>
    <div class="auth-stats">
      <div class="stat">+1,400 <span class="fs-4 fw-semibold">entidades</span></div>
      <div class="stat-line"></div>
      <div class="stat">-80% <span class="fs-4 fw-semibold">tiempo de gestión</span></div>
      <div class="stat-line"></div>
      <div class="stat">+720,000 <span class="fs-4 fw-semibold">usuarios activos</span></div>
    </div>
  </div>
  <div class="rating">
    <div><i class="fa-brands fa-google"></i> 5/5 Google</div>
    <div><i class="fa-solid fa-paper-plane"></i> 4.8/5 Capterra</div>
  </div>
</div>

<div class="auth-right position-relative">
  <div class="lang">
    <div class="dropdown">
      <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Español</button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item active" href="#">Español</a></li>
        <li><a class="dropdown-item" href="#">English</a></li>
      </ul>
    </div>
  </div>
  <div class="auth-card">
    <div class="text-center mb-4">
      <img src="https://dummyimage.com/48x48/0d6efd/ffffff&text=L" class="rounded-circle mb-2" alt="logo" width="48" height="48">
      <div class="h3 auth-title">Iniciar sesión</div>
      <div class="text-muted">¡Nos alegra verte de nuevo!</div>
    </div>

    <form method="post" action="<?= url_to('auth/do_login') ?>" class="needs-validation" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control" placeholder="tucorreo@email.com" required>
        <div class="invalid-feedback">Ingresa un correo válido.</div>
      </div>
      <div class="mb-3">
        <label class="form-label d-flex justify-content-between align-items-center">
          <span>Contraseña</span>
        </label>
        <div class="input-group">
          <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
          <button class="btn btn-outline-secondary" type="button" data-toggle="password" data-target="password">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
        <div class="form-text"><a href="<?= url_to('auth/forgot') ?>">¿Olvidaste tu contraseña?</a></div>
      </div>

      <div class="d-grid gap-2">
        <button class="btn btn-brand btn-lg" type="submit">Iniciar sesión</button>
        <a class="btn btn-google btn-lg d-flex align-items-center justify-content-center gap-2" href="<?= url_to('auth/google') ?>">
          <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="" width="18" height="18">
          Acceder con Google
        </a>
      </div>
    </form>

    <div class="text-center mt-3">
      <small class="text-muted">¿Aún no tienes una cuenta? <a href="<?= url_to('auth/register') ?>">Regístrate ahora</a></small>
    </div>
  </div>
</div>
