<?php if (function_exists('current_role') && current_role()==='admin'): ?>
  <div class="mt-3 small opacity-75 ms-3">Admin</div>
  <a class="<?= (($_GET['route'] ?? '')==='admin/index') ? 'active' : '' ?>" href="<?= url_to('admin/index') ?>"><i class="fa-solid fa-gauge"></i><span class="ms-2">Panel</span></a>
  <a class="<?= (isset($_GET['route']) && strpos($_GET['route'],'admin/users')===0) ? 'active' : '' ?>" href="<?= url_to('admin/users') ?>"><i class="fa-solid fa-users"></i><span class="ms-2">Usuarios</span></a>
  <a class="<?= (isset($_GET['route']) && strpos($_GET['route'],'admin/students')===0) ? 'active' : '' ?>" href="<?= url_to('admin/students') ?>"><i class="fa-solid fa-user-graduate"></i><span class="ms-2">Alumnos</span></a>
  <a class="<?= (isset($_GET['route']) && strpos($_GET['route'],'admin/courses')===0) ? 'active' : '' ?>" href="<?= url_to('admin/courses') ?>"><i class="fa-solid fa-book-open"></i><span class="ms-2">Cursos</span></a>
  <a class="<?= (isset($_GET['route']) && strpos($_GET['route'],'admin/enrollments')===0) ? 'active' : '' ?>" href="<?= url_to('admin/enrollments') ?>"><i class="fa-solid fa-user-plus"></i><span class="ms-2">Matrícula</span></a>
  <a class="<?= (isset($_GET['route']) && strpos($_GET['route'],'finance/')===0) ? 'active' : '' ?>" href="<?= url_to('finance/index') ?>"><i class="fa-solid fa-receipt"></i><span class="ms-2">Finanzas</span></a>
  <a class="<?= (isset($_GET['route']) && strpos($_GET['route'],'admin/settings')===0) ? 'active' : '' ?>" href="<?= url_to('admin/settings') ?>"><i class="fa-solid fa-gear"></i><span class="ms-2">Ajustes</span></a>
<?php endif; ?>