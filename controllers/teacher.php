<?php
require_once __DIR__.'/../system/permissions.php';
$__MODULE = basename(__FILE__, '.php');
if (!canAccess($__MODULE)) {
    header('Location: /403');
    exit;
}

require_once __DIR__ . '/../system/upload.php';

class TeacherController extends Controller {

/** Verifica si una columna existe en la tabla */
private function hasColumn(string $table, string $column): bool {
    $st = $this->pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?");
    
$st->execute([$table, $column]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
return (bool)$st->fetchColumn();
}

  
  public function __construct($pdo){ parent::__construct($pdo);  $this->pdo = $pdo; }
  private function ensureTeacher(){ require_role(['teacher','admin']); }

  private function myCourses(){
    $uid = (int)current_user()['id'];
    $st = $this->pdo->prepare("
      SELECT c.id, c.nombre
      FROM courses c
      JOIN course_user cu ON cu.course_id=c.id AND cu.role='teacher' AND cu.estado=1
      WHERE cu.user_id=? AND c.estado=1
      ORDER BY c.nombre
    ");
    
$st->execute([$uid]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
return $st->fetchAll();
  }

  /* ================= TAREAS ================= */
  public function tasks(){
    $this->ensureTeacher();
    $uid = (int)current_user()['id'];
    $st = $this->pdo->prepare("
      SELECT t.*, c.nombre AS curso
      FROM tasks t
      JOIN courses c ON c.id=t.course_id
      WHERE t.created_by=?
      ORDER BY t.created_at DESC
    ");
    
$st->execute([$uid]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
$tasks = $st->fetchAll();
    $courses = $this->myCourses();
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/tasks_index.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function tasks_create(){
    $this->ensureTeacher();
    $courses = $this->myCourses();
    $task = null;
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/tasks_form.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function tasks_store(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }

    $course_id   = (int)($_POST['course_id'] ?? 0);
    $titulo      = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $fecha_lim   = $_POST['fecha_limite'] ?? null;

    if ($titulo === '' || $course_id <= 0) {
      flash_set('e','Completa los campos requeridos');
      header('Location: '.url_to('teacher/tasks_create'));
      return;
    }

    $adj = null;
    if (!empty($_FILES['adjunto']['name'])) {
      try {
        $adj = safe_upload($_FILES['adjunto'], __DIR__.'/../storage/materials', ['pdf','zip','jpg','jpeg','png'], 20*1024*1024);
      } catch (Throwable $e) {
        flash_set('e', 'Upload: '.$e->getMessage());
        header('Location: '.url_to('teacher/tasks_create'));
        return;
      }
    }

    $st = $this->pdo->prepare("
      INSERT INTO tasks (course_id,titulo,descripcion,fecha_limite,adjunto,created_by)
      VALUES (?,?,?,?,?,?)
    ");
    $st->execute([$course_id,$titulo, ($descripcion!==''?$descripcion:null), ($fecha_lim?:null), $adj, (int)current_user()['id']]);
    flash_set('s','Tarea creada');
    header('Location: '.url_to('teacher/tasks'));
  }

  public function tasks_edit(){
    $this->ensureTeacher();
    $id = (int)($_GET['id'] ?? 0);
    $st = $this->pdo->prepare("SELECT * FROM tasks WHERE id=?");
    
$st->execute([$id]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
$task = $st->fetch();
    if (!$task) { http_response_code(404); echo 'No existe'; return; }
    $courses = $this->myCourses();
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/tasks_form.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function tasks_update(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $id          = (int)($_POST['id'] ?? 0);
    $course_id   = (int)($_POST['course_id'] ?? 0);
    $titulo      = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $fecha_lim   = $_POST['fecha_limite'] ?? null;

    $st = $this->pdo->prepare("UPDATE tasks SET course_id=?, titulo=?, descripcion=?, fecha_limite=? WHERE id=?");
    $st->execute([$course_id, $titulo, ($descripcion!==''?$descripcion:null), ($fecha_lim?:null), $id]);

    if (!empty($_FILES['adjunto']['name'])) {
      try {
        $adj = safe_upload($_FILES['adjunto'], __DIR__.'/../storage/materials', ['pdf','zip','jpg','jpeg','png'], 20*1024*1024);
        $u = $this->pdo->prepare("UPDATE tasks SET adjunto=? WHERE id=?");
        $u->execute([$adj, $id]);
      } catch (Throwable $e) {
        flash_set('e','Upload: '.$e->getMessage());
      }
    }
    flash_set('s','Tarea actualizada');
    header('Location: '.url_to('teacher/tasks'));
  }

  public function tasks_delete(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $id = (int)($_POST['id'] ?? 0);
    $st = $this->pdo->prepare("DELETE FROM tasks WHERE id=?");
    
$st->execute([$id]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
flash_set('s','Tarea eliminada');
    header('Location: '.url_to('teacher/tasks'));
  }

  /* ============= CALIFICAR ============= */
  public function grades_list(){
    $this->ensureTeacher();
    $uid = (int)current_user()['id'];
    $st = $this->pdo->prepare("
      SELECT t.id,t.titulo,c.nombre AS curso,
        (SELECT COUNT(*) FROM submissions s WHERE s.task_id=t.id) AS total_entregas,
        (SELECT COUNT(*) FROM submissions s WHERE s.task_id=t.id AND s.estado='calificado') AS calificados
      FROM tasks t
      JOIN courses c ON c.id=t.course_id
      WHERE t.created_by=?
      ORDER BY t.created_at DESC
    ");
    
$st->execute([$uid]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
$tasks = $st->fetchAll();
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/grades_list.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function grades_task(){
    $this->ensureTeacher();
    $id = (int)($_GET['id'] ?? 0);
    $t = $this->pdo->prepare("SELECT t.*,c.nombre AS curso FROM tasks t JOIN courses c ON c.id=t.course_id WHERE t.id=?");
    $t->execute([$id]);
    $task = $t->fetch();
    if (!$task) { http_response_code(404); echo 'Tarea no encontrada'; return; }

    $s = $this->pdo->prepare("SELECT s.*,u.nombre AS estudiante FROM submissions s JOIN users u ON u.id=s.student_id WHERE s.task_id=? ORDER BY s.created_at DESC");
    $s->execute([$id]);
    $subs = $s->fetchAll();
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/grades_task.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function grade_edit(){
    $this->ensureTeacher();
    $id = (int)($_GET['id'] ?? 0);
    $s = $this->pdo->prepare("
      SELECT s.*,u.nombre AS estudiante,t.titulo AS tarea
      FROM submissions s
      JOIN users u ON u.id=s.student_id
      JOIN tasks t ON t.id=s.task_id
      WHERE s.id=?
    ");
    $s->execute([$id]);
    $sub = $s->fetch();
    if (!$sub) { http_response_code(404); echo 'Entrega no encontrada'; return; }
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/grade_edit.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function grade_update(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $id = (int)($_POST['id'] ?? 0);
    $nota = (float)($_POST['nota'] ?? 0);
    $feedback = trim($_POST['feedback'] ?? '');

    $adj = null;
    if (!empty($_FILES['feedback_adjunto']['name'])) {
      try {
        $adj = safe_upload($_FILES['feedback_adjunto'], __DIR__.'/../storage/materials', ['pdf','zip','jpg','jpeg','png'], 20*1024*1024);
      } catch (Throwable $e) {
        flash_set('e','Upload: '.$e->getMessage());
        header('Location: '.url_to('teacher/grade_edit').'&id='.$id);
        return;
      }
    }

    $sql = "UPDATE submissions SET nota=?, feedback_text=?, estado='calificado', graded_at=NOW()";
    $args = [ $nota, ($feedback!==''?$feedback:null) ];
    if ($adj) { $sql .= ", feedback_adjunto=?"; $args[]=$adj; }
    $sql .= " WHERE id=?";
    $args[] = $id;
    $u = $this->pdo->prepare($sql);
    $u->execute($args);
    flash_set('s','Calificación guardada');
    header('Location: '.url_to('teacher/grade_edit').'&id='.$id);
  }

  /* ============= MATERIALES ============= */
  public function materials(){
    $this->ensureTeacher();
    $uid = (int)current_user()['id'];
    $st = $this->pdo->prepare("SELECT m.*,c.nombre AS curso FROM materials m JOIN courses c ON c.id=m.course_id WHERE m.created_by=? ORDER BY m.created_at DESC");
    
$st->execute([$uid]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
$materials = $st->fetchAll();
    $courses = $this->myCourses();
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/materials_index.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function materials_create(){
    $this->ensureTeacher();
    $courses = $this->myCourses();
    $material = null;
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/materials_form.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function materials_store(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $course_id = (int)($_POST['course_id'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $tipo = $_POST['tipo'] ?? 'file';
    $url = trim($_POST['url'] ?? '');

    if ($titulo === '' || $course_id <= 0) {
      flash_set('e','Campos requeridos');
      header('Location: '.url_to('teacher/materials_create'));
      return;
    }

    $archivo = null;
    if ($tipo === 'file' && !empty($_FILES['archivo']['name'])) {
      try {
        $archivo = safe_upload($_FILES['archivo'], __DIR__.'/../storage/materials', ['pdf','zip','jpg','jpeg','png'], 20*1024*1024);
      } catch (Throwable $e) {
        flash_set('e','Upload: '.$e->getMessage());
        header('Location: '.url_to('teacher/materials_create'));
        return;
      }
    }

    $st = $this->pdo->prepare("
      INSERT INTO materials (course_id,titulo,tipo,url,archivo,descripcion,created_by)
      VALUES (?,?,?,?,?,?,?)
    ");
    $st->execute([$course_id,$titulo,$tipo, ($url!==''?$url:null), $archivo, null, (int)current_user()['id']]);
    flash_set('s','Material creado');
    header('Location: '.url_to('teacher/materials'));
  }

  public function materials_edit(){
    $this->ensureTeacher();
    $id = (int)($_GET['id'] ?? 0);
    $st = $this->pdo->prepare("SELECT * FROM materials WHERE id=?");
    
$st->execute([$id]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
$material = $st->fetch();
    if (!$material) { http_response_code(404); echo 'No existe'; return; }
    $courses = $this->myCourses();
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/materials_form.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function materials_update(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $id = (int)($_POST['id'] ?? 0);
    $course_id = (int)($_POST['course_id'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $tipo = $_POST['tipo'] ?? 'file';
    $url = trim($_POST['url'] ?? '');

    $st = $this->pdo->prepare("UPDATE materials SET course_id=?, titulo=?, tipo=?, url=? WHERE id=?");
    $st->execute([$course_id,$titulo,$tipo, ($url!==''?$url:null), $id]);

    if ($tipo === 'file' && !empty($_FILES['archivo']['name'])) {
      try {
        $archivo = safe_upload($_FILES['archivo'], __DIR__.'/../storage/materials', ['pdf','zip','jpg','jpeg','png'], 20*1024*1024);
        $u = $this->pdo->prepare("UPDATE materials SET archivo=? WHERE id=?");
        $u->execute([$archivo,$id]);
      } catch (Throwable $e) {
        flash_set('e','Upload: '.$e->getMessage());
      }
    }
    flash_set('s','Material actualizado');
    header('Location: '.url_to('teacher/materials'));
  }

  public function materials_delete(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $id = (int)($_POST['id'] ?? 0);
    $st = $this->pdo->prepare("DELETE FROM materials WHERE id=?");
    
$st->execute([$id]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
flash_set('s','Material eliminado');
    header('Location: '.url_to('teacher/materials'));
  }

  /* ============= ASISTENCIA ============= */
  public function attendance(){
    $this->ensureTeacher();
    $courses = $this->myCourses();
    $course_id = (int)($_GET['course_id'] ?? ($courses ? $courses[0]['id'] : 0));
    $fecha = $_GET['fecha'] ?? date('Y-m-d');

    $al = $this->pdo->prepare("
      SELECT u.id,u.nombre
      FROM users u
      JOIN course_user cu ON cu.user_id=u.id AND cu.role='student' AND cu.estado=1
      WHERE cu.course_id=?
      ORDER BY u.nombre
    ");
    $al->execute([$course_id]);
    $students = $al->fetchAll();

    $st = $this->pdo->prepare("SELECT * FROM attendance WHERE course_id=? AND fecha=?");
    
$st->execute([$course_id,$fecha]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
$rows = $st->fetchAll();
    $map = [];
    foreach ($rows as $r) { $map[$r['user_id']] = $r; }

    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/attendance_index.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function attendance_update(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $course_id = (int)($_POST['course_id'] ?? 0);
    $fecha = $_POST['fecha'] ?? date('Y-m-d');

    $estado_arr = isset($_POST['estado']) && is_array($_POST['estado']) ? $_POST['estado'] : [];
    foreach ($estado_arr as $user_id => $estado) {
      $user_id = (int)$user_id;
      $estado = in_array($estado, ['presente','tarde','ausente'], true) ? $estado : 'presente';

      $sel = $this->pdo->prepare("SELECT id FROM attendance WHERE course_id=? AND user_id=? AND fecha=?");
      $sel->execute([$course_id,$user_id,$fecha]);
      $id = $sel->fetchColumn();

      if ($id) {
        $u = $this->pdo->prepare("UPDATE attendance SET estado=?, origen='maestro' WHERE id=?");
        $u->execute([$estado,$id]);
      } else {
        $ins = $this->pdo->prepare("INSERT INTO attendance (course_id,user_id,fecha,hora,ip,estado,origen) VALUES (?,?,?,?,?,?, 'maestro')");
        $ins->execute([$course_id,$user_id,$fecha,date('H:i:s'),null,$estado]);
      }
    }
    flash_set('s','Asistencia actualizada');
    header('Location: '.url_to('teacher/attendance')."&course_id=".$course_id."&fecha=".$fecha);
  }

  /* ============= PRUEBAS ============= */
  public function tests(){
    $this->ensureTeacher();
    $uid = (int)current_user()['id'];
    $st = $this->pdo->prepare("
      SELECT t.*, c.nombre AS curso,
        (SELECT COUNT(*) FROM questions q WHERE q.test_id=t.id) AS preguntas
      FROM tests t
      JOIN courses c ON c.id=t.course_id
      WHERE t.created_by=?
      ORDER BY t.created_at DESC
    ");
    
$st->execute([$uid]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
$tests = $st->fetchAll();
    $courses = $this->myCourses();
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/tests_index.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function tests_create(){
    $this->ensureTeacher();
    $courses = $this->myCourses();
    $test = null;
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/tests_form.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function tests_store(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }

    $course_id = (int)($_POST['course_id'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $tiempo = (int)($_POST['tiempo_minutos'] ?? 0);
    $intentos = (int)($_POST['intentos_max'] ?? 1);
    $estado = (int)($_POST['estado'] ?? 1);

    if ($titulo === '' || $course_id <= 0) {
      flash_set('e','Campos requeridos');
      header('Location: '.url_to('teacher/tests_create'));
      return;
    }

    
if ($this->hasColumn('tests','descripcion')) {
    $sql = "INSERT INTO tests (course_id,titulo,descripcion,tiempo_minutos,intentos_max,estado,created_by) VALUES (?,?,?,?,?,?,?)";
    $params = [$course_id,$titulo,($descripcion!==''?$descripcion:null),($tiempo>0?$tiempo:null),($intentos>0?$intentos:1),$estado,(int)current_user()['id']];
} else {
    $sql = "INSERT INTO tests (course_id,titulo,tiempo_minutos,intentos_max,estado,created_by) VALUES (?,?,?,?,?,?)";
    $params = [$course_id,$titulo,($tiempo>0?$tiempo:null),($intentos>0?$intentos:1),$estado,(int)current_user()['id']];
}
$st = $this->pdo->prepare($sql);
$st->execute($params);
flash_set('s','Prueba creada');
    header('Location: '.url_to('teacher/tests'));
  }

  public function tests_edit(){
    $this->ensureTeacher();
    $id = (int)($_GET['id'] ?? 0);
    $st = $this->pdo->prepare("SELECT * FROM tests WHERE id=?");
    
$st->execute([$id]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
$test = $st->fetch();
    if (!$test) { http_response_code(404); echo 'No existe'; return; }
    $courses = $this->myCourses();
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/tests_form.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function tests_update(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }

    $id = (int)($_POST['id'] ?? 0);
    $course_id = (int)($_POST['course_id'] ?? 0);
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $tiempo = (int)($_POST['tiempo_minutos'] ?? 0);
    $intentos = (int)($_POST['intentos_max'] ?? 1);
    $estado = (int)($_POST['estado'] ?? 1);

    
if ($this->hasColumn('tests','descripcion')) {
    $sql = "UPDATE tests SET course_id=?, titulo=?, descripcion=?, tiempo_minutos=?, intentos_max=?, estado=? WHERE id=?";
    $params = [$course_id,$titulo,($descripcion!==''?$descripcion:null),($tiempo>0?$tiempo:null),($intentos>0?$intentos:1),$estado,$id];
} else {
    $sql = "UPDATE tests SET course_id=?, titulo=?, tiempo_minutos=?, intentos_max=?, estado=? WHERE id=?";
    $params = [$course_id,$titulo,($tiempo>0?$tiempo:null),($intentos>0?$intentos:1),$estado,$id];
}
$st = $this->pdo->prepare($sql);
$st->execute($params);
flash_set('s','Prueba actualizada');
    header('Location: '.url_to('teacher/tests'));
  }

  public function tests_delete(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $id = (int)($_POST['id'] ?? 0);
    $d = $this->pdo->prepare("DELETE FROM tests WHERE id=?");
    $d->execute([$id]);
    flash_set('s','Prueba eliminada');
    header('Location: '.url_to('teacher/tests'));
  }

  public function tests_questions(){
    $this->ensureTeacher();
    $id = (int)($_GET['id'] ?? 0);
    $t = $this->pdo->prepare("SELECT t.*, c.nombre AS curso FROM tests t JOIN courses c ON c.id=t.course_id WHERE t.id=?");
    $t->execute([$id]);
    $test = $t->fetch();
    if (!$test) { http_response_code(404); echo 'No existe'; return; }

    $q = $this->pdo->prepare("SELECT * FROM questions WHERE test_id=? ORDER BY orden,id");
    $q->execute([$id]);
    $questions = $q->fetchAll();

    $opt = $this->pdo->prepare("SELECT * FROM options WHERE question_id=?");
    $optionsByQ = [];
    foreach ($questions as $qq) {
      $opt->execute([$qq['id']]);
      $optionsByQ[$qq['id']] = $opt->fetchAll();
    }

    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/tests_questions.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function question_store(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $test_id = (int)($_POST['test_id'] ?? 0);
    $enun = trim($_POST['enunciado'] ?? '');
    $tipo = $_POST['tipo'] ?? 'mcq';
    $puntos = (float)($_POST['puntos'] ?? 1);
    $orden = (int)($_POST['orden'] ?? 0);

    if ($enun === '') {
      flash_set('e','Enunciado requerido');
      header('Location: '.url_to('teacher/tests_questions').'&id='.$test_id);
      return;
    }

    $q = $this->pdo->prepare("INSERT INTO questions(test_id,enunciado,tipo,puntos,orden) VALUES (?,?,?,?,?)");
    $q->execute([$test_id,$enun,$tipo,$puntos,$orden]);
    $qid = (int)$this->pdo->lastInsertId();

    if ($tipo === 'vf') {
      $o = $this->pdo->prepare("INSERT INTO options(question_id,texto,es_correcta) VALUES (?,?,?)");
      $o->execute([$qid,'Verdadero',1]);
      $o->execute([$qid,'Falso',0]);
    }

    flash_set('s','Pregunta creada');
    header('Location: '.url_to('teacher/tests_questions').'&id='.$test_id);
  }

  public function question_delete(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $id = (int)($_POST['id'] ?? 0);
    $test_id = (int)($_POST['test_id'] ?? 0);
    $d = $this->pdo->prepare("DELETE FROM questions WHERE id=?");
    $d->execute([$id]);
    flash_set('s','Pregunta eliminada');
    header('Location: '.url_to('teacher/tests_questions').'&id='.$test_id);
  }

  public function option_store(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $qid = (int)($_POST['question_id'] ?? 0);
    $test_id = (int)($_POST['test_id'] ?? 0);
    $texto = trim($_POST['texto'] ?? '');
    $correcta = (int)($_POST['es_correcta'] ?? 0);
    if ($texto === '') { flash_set('e','Texto requerido'); header('Location: '.url_to('teacher/tests_questions').'&id='.$test_id); return; }
    $o = $this->pdo->prepare("INSERT INTO options(question_id,texto,es_correcta) VALUES (?,?,?)");
    $o->execute([$qid,$texto, ($correcta?1:0)]);
    flash_set('s','Opción agregada');
    header('Location: '.url_to('teacher/tests_questions').'&id='.$test_id);
  }

  public function option_toggle(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $id = (int)($_POST['id'] ?? 0);
    $test_id = (int)($_POST['test_id'] ?? 0);
    $t = $this->pdo->prepare("SELECT * FROM options WHERE id=?");
    $t->execute([$id]);
    $o = $t->fetch();
    if (!$o) { die('no'); }
    $u = $this->pdo->prepare("UPDATE options SET es_correcta=? WHERE id=?");
    $u->execute([ ($o['es_correcta']?0:1), $id ]);
    flash_set('s','Opción actualizada');
    header('Location: '.url_to('teacher/tests_questions').'&id='.$test_id);
  }

  public function option_delete(){
    $this->ensureTeacher();
    if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
    $id = (int)($_POST['id'] ?? 0);
    $test_id = (int)($_POST['test_id'] ?? 0);
    $d = $this->pdo->prepare("DELETE FROM options WHERE id=?");
    $d->execute([$id]);
    flash_set('s','Opción eliminada');
    header('Location: '.url_to('teacher/tests_questions').'&id='.$test_id);
  }

public function meeting(){
  header('Location: '.url_to('teacher/meet_schedules'));
  exit;
}


public function meeting_update(){
  header('Location: '.url_to('teacher/meet_schedules'));
  exit;
}



  /** Calendario - gestor de eventos (lista + crear + eliminar) */
  public function events_manager(){
    $this->ensureTeacher();
    // Crear evento via POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
      $titulo      = trim($_POST['titulo'] ?? '');
      $tipo        = $_POST['tipo'] ?? 'evento';
      $course_id   = ($_POST['course_id'] ?? '') !== '' ? (int)$_POST['course_id'] : null;
      $audience    = $_POST['audience'] ?? 'todos';
      $start_at    = $_POST['start_at'] ?? null;
      $end_at      = ($_POST['end_at'] ?? '') ?: null;
      $all_day     = isset($_POST['all_day']) ? 1 : 0;
      $color       = ($_POST['color'] ?? '') ?: null;
      $link_url    = ($_POST['link_url'] ?? '') ?: null;
      if ($titulo && $start_at) {
        $st = $this->pdo->prepare("INSERT INTO calendar_events (titulo,descripcion,tipo,course_id,audience,start_at,end_at,all_day,color,link_url,created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $st->execute([$titulo, trim($_POST['descripcion'] ?? ''), $tipo, $course_id, $audience, $start_at, $end_at, $all_day, $color, $link_url, (int)current_user()['id']]);
        flash_set('s','Evento creado');
        header('Location: '.url_to('teacher/events_manager')); return;
      } else {
        flash_set('e','Título e inicio son requeridos');
      }
    }

    // Eliminar via GET id
    if (isset($_GET['delete'])) {
      if (!csrf_check($_GET['_csrf'] ?? '')) { http_response_code(419); die('CSRF'); }
      $id = (int)$_GET['delete'];
      $st = $this->pdo->prepare("DELETE FROM calendar_events WHERE id=?");
      
$st->execute([$id]);
      // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
flash_set('s','Evento eliminado');
      header('Location: '.url_to('teacher/events_manager')); return;
    }

    $courses = $this->myCourses();
    $events = $this->pdo->query("SELECT e.*, c.nombre AS course FROM calendar_events e LEFT JOIN courses c ON c.id=e.course_id ORDER BY start_at DESC")->fetchAll();
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/teacher/events_manager.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  /* ====================== ASISTENCIA ======================= */
  /** Marcar asistencia por curso y fecha */
// Duplicated attendance() removed

  /** Detección flexible de columnas de attendance */
  private function detectAttendanceColumns(): array {
    $cols = ['course'=>'course_id','user'=>'user_id','date'=>'date','present'=>'present'];
    $cands = [
      'course' => ['course_id','curso_id','id_course'],
      'user'   => ['user_id','alumno_id','student_id'],
      'date'   => ['date','fecha','day'],
      'present'=> ['present','asistio','status','attendance']
    ];
    foreach ($cands as $k=>$options) {
      foreach ($options as $c) {
        if ($this->hasColumn('attendance',$c)) { $cols[$k]=$c; break; }
      }
    }
    return $cols;
  }

  /** Inserta o actualiza asistencia */
  private function attendanceUpsert(int $course_id, int $user_id, string $date, int $present, array $cols){
    $sqlSel = "SELECT 1 FROM attendance WHERE {$cols['course']}=? AND {$cols['user']}=? AND {$cols['date']}=?";
    $st = $this->pdo->prepare($sqlSel); 
$st->execute([$course_id,$user_id,$date]);
    // --- PATCH: upload de imagen opcional ---
if (!empty($_FILES['image']['name'])) {
    require_once __DIR__ . '/../system/upload.php';
    $eventId = (int)$this->pdo->lastInsertId();
    if ($eventId > 0) {
        $dir = __DIR__ . '/../uploads/events';
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $saved = safe_upload($_FILES['image'], $dir, ['jpg','jpeg','png','gif','webp'], 5*1024*1024);
        try { $this->pdo->query("ALTER TABLE calendar_events ADD COLUMN image_path VARCHAR(255) NULL"); } catch (Throwable $e) {}
        $this->pdo->prepare("UPDATE calendar_events SET image_path=? WHERE id=?")->execute([$saved, $eventId]);
    }
}
// --- FIN PATCH ---
if ($st->fetch()) {
      $sql = "UPDATE attendance SET {$cols['present']}=? WHERE {$cols['course']}=? AND {$cols['user']}=? AND {$cols['date']}=?";
      $this->pdo->prepare($sql)->execute([$present,$course_id,$user_id,$date]);
    } else {
      $sql = "INSERT INTO attendance ({$cols['course']},{$cols['user']},{$cols['date']},{$cols['present']}) VALUES (?,?,?,?)";
      $this->pdo->prepare($sql)->execute([$course_id,$user_id,$date,$present]);
    }
  }

  /* =================== PROGRAMAR SESIONES =================== */
  public function meet_schedules()
{

    $pdo  = $this->pdo ?? ($GLOBALS['pdo'] ?? null);
    $user = $_SESSION['user'] ?? null;
    $role = $user['rol'] ?? ($user['role'] ?? 'student');

    if (!$user || !in_array($role, ['admin','teacher'], true)) {
        http_response_code(403);
        echo 'No autorizado';
        return;
    }

    // Detectar la tabla de sesiones disponible
    $candidates = ['course_meetings','meet_schedules','meetings','class_links'];
    $table = null;
    foreach ($candidates as $t) {
        try { $pdo->query("SELECT 1 FROM `$t` LIMIT 1"); $table = $t; break; }
        catch (Throwable $e) {}
    }
    if (!$table) { echo 'No existe tabla de sesiones.'; return; }

    // Columnas y preferencias para fecha/orden
    $cols = $pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll(PDO::FETCH_COLUMN);
    $preferDate  = ['scheduled_at','start_at','meeting_at','fecha_programada','fecha_inicio','start_time','date','created_at'];
    $preferOrder = ['scheduled_at','start_at','meeting_at','fecha_programada','fecha_inicio','start_time','date','created_at','id'];

    $dateCol  = null; foreach ($preferDate  as $c) if (in_array($c, $cols, true)) { $dateCol = $c; break; }
    $orderCol = 'id';  foreach ($preferOrder as $c) if (in_array($c, $cols, true)) { $orderCol = $c; break; }

    // Parser dd/mm/yyyy [HH:MM] -> Y-m-d H:i:s
    $parse_dt = function (?string $s): ?string {
        $s = trim((string)$s);
        if ($s === '') return null;
        if (preg_match('~^(\\d{2})/(\\d{2})/(\\d{4})(?:\\s+(\\d{2}):(\\d{2}))?~', $s, $m)) {
            $y=$m[3]; $mo=$m[2]; $d=$m[1]; $hh=$m[4]??'00'; $mm=$m[5]??'00';
            return sprintf('%04d-%02d-%02d %02d:%02d:00', $y,$mo,$d,$hh,$mm);
        }
        $t = strtotime($s);
        return $t ? date('Y-m-d H:i:00', $t) : null;
    };

    // Eliminar
    if (!empty($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        $pdo->prepare("DELETE FROM `$table` WHERE id=:id")->execute([':id'=>$id]);
        header('Location: index.php?route=teacher/meet_schedules'); return;
    }

    // Crear
    if ($_SERVER['REQUEST_METHOD']==='POST' && (isset($_POST['when']) || isset($_POST['link_url']))) {
        $data = [];

        if (in_array('course_id', $cols, true) && isset($_POST['course_id']) && $_POST['course_id']!=='') {
            $data['course_id'] = (int)$_POST['course_id'];
        }

        if ($dateCol) {
            $when = $parse_dt($_POST['when'] ?? '');
            if ($when) $data[$dateCol] = $when;
        }

        if (in_array('duration', $cols, true) && isset($_POST['duration']) && $_POST['duration']!=='') {
            $data['duration'] = (int)$_POST['duration'];
        }

        if (in_array('link_url', $cols, true) && isset($_POST['link_url']) && $_POST['link_url']!=='') {
            $data['link_url'] = trim($_POST['link_url']);
        } elseif (in_array('url', $cols, true) && !empty($_POST['link_url'])) {
            $data['url'] = trim($_POST['link_url']);
        }

        if (in_array('notes', $cols, true) && isset($_POST['notes'])) {
            $data['notes'] = trim($_POST['notes']);
        } elseif (in_array('descripcion', $cols, true) && isset($_POST['notes'])) {
            $data['descripcion'] = trim($_POST['notes']);
        }

        if ($data) {
            $fields = array_keys($data);
            $place  = array_map(function($k){ return ":$k"; }, $fields);
            $sqlIns = "INSERT INTO `$table` (".implode(',', $fields).") VALUES (".implode(',', $place).")";
            $stmt   = $pdo->prepare($sqlIns);
            foreach ($data as $k=>$v) $stmt->bindValue(":".$k, $v);
            $stmt->execute();
        }

        header('Location: index.php?route=teacher/meet_schedules'); return;
    }

    // Listar
    $sql  = "SELECT * FROM `$table` ORDER BY `$orderCol` DESC";
    $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as &$r) { $r['_when'] = $dateCol ? ($r[$dateCol] ?? null) : null; }
    unset($r);

    $courses = [];
    try {
        $courses = $pdo->query("SELECT id, nombre AS name FROM courses ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {}

    include __DIR__ . '/../views/layout/header.php';
    include __DIR__ . '/../views/teacher/meet_schedules.php';
    include __DIR__ . '/../views/layout/footer.php';

}


  /* =================== PERFIL / AVATAR ====================== */
  public function profile(){
    $this->ensureTeacher();
    $u = current_user();
    if ($_SERVER['REQUEST_METHOD']==='POST') {
      if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { /* aviso opcional */ } }
      if (!empty($_FILES['avatar']['name'])) {
        require_once __DIR__ . '/../system/upload.php';
        try {
          $path = __DIR__ . '/../uploads/avatars';
          if (!is_dir($path)) { mkdir($path, 0775, true); }
          $file = safe_upload($_FILES['avatar'], $path, ['jpg','jpeg','png','webp'], 4*1024*1024);
          // Asegurar columna avatar en users
          try { $this->pdo->query("ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL"); } catch(Throwable $e){}
          $this->pdo->prepare("UPDATE users SET avatar=? WHERE id=?")->execute([$file, (int)$u['id']]);
          flash_set('s','Foto actualizada');
          header('Location: '.url_to('teacher/profile')); return;
        } catch (Throwable $e) {
          flash_set('e','Error subiendo imagen: '.$e->getMessage());
        }
      }
    }
    
// --- PATCH: editar nombre + curso (sin tocar esquema) ---
if (session_status() === PHP_SESSION_NONE) { @session_start(); }
if (isset($_POST['display_name']) || isset($_POST['profile_course_id'])) {
  if (function_exists('csrf_check')) { if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF'); } }
  // Actualizar nombre si la columna existe (nombre o name)
  if (isset($_POST['display_name'])) {
    $display = trim($_POST['display_name']);
    if ($display !== '') {
      try {
        if (method_exists($this,'hasColumn') && $this->hasColumn('users','nombre')) {
          $this->pdo->prepare("UPDATE users SET nombre=? WHERE id=?")->execute([$display, (int)$u['id']]);
        } elseif (method_exists($this,'hasColumn') && $this->hasColumn('users','name')) {
          $this->pdo->prepare("UPDATE users SET name=? WHERE id=?")->execute([$display, (int)$u['id']]);
        }
      } catch (Throwable $e) { /* no romper */ }
    }
  }
  // Guardar selección de curso solo en sesión (sin DB)
  if (isset($_POST['profile_course_id'])) {
    $_SESSION['profile_course_id'] = (int)$_POST['profile_course_id'];
  }
  flash_set('s','Perfil actualizado');
  header('Location: '.url_to('teacher/profile')); return;
}
// --- FIN PATCH ---

// --- PATCH: lectura de perfil tolerante a columna avatar ---
$hasAvatar = false;
try { if (method_exists($this,'hasColumn')) { $hasAvatar = $this->hasColumn('users','avatar'); } } catch (Throwable $e) { $hasAvatar = false; }
if ($hasAvatar) {
    $st = $this->pdo->prepare("SELECT *, COALESCE(avatar,'') AS avatar FROM users WHERE id=?");
    $st->execute([(int)$u['id']]);
    $user = $st->fetch() ?: $u;
} else {
    $st = $this->pdo->prepare("SELECT * FROM users WHERE id=?");
    $st->execute([(int)$u['id']]);
    $user = $st->fetch() ?: $u;
    if (!isset($user['avatar'])) { $user['avatar'] = ''; }
}
// --- FIN PATCH ---
// Datos para la vista
$courses = $this->myCourses();
if (session_status() === PHP_SESSION_NONE) { @session_start(); }
$selectedCourseId = isset($_SESSION['profile_course_id']) ? (int)$_SESSION['profile_course_id'] : (isset($courses[0]['id']) ? (int)$courses[0]['id'] : 0);

include __DIR__.'/../views/layout/header.php';
include __DIR__.'/../views/teacher/profile.php';

    include __DIR__.'/../views/layout/footer.php';
  }
}
