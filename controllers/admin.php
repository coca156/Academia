<?php
require_once __DIR__.'/../system/permissions.php';
$__MODULE = basename(__FILE__, '.php');
if (!canAccess($__MODULE)) {
    header('Location: /403');
    exit;
}

class AdminController extends Controller {

    public function __construct(PDO $pdo){
        parent::__construct($pdo);
        require_login();
        if (current_role() !== 'admin') {
            http_response_code(403);
            die('Acceso denegado');
        }
    }

    /* ===================== PANEL ===================== */
    public function index(){
        $users = $this->pdo->query("SELECT COUNT(*) c FROM users")->fetch();
        $courses = $this->pdo->query("SELECT COUNT(*) c FROM courses")->fetch();
        $enrollments = $this->pdo->query("SELECT COUNT(*) c FROM course_user")->fetch();
        include __DIR__."/../views/layout/header.php";
        include __DIR__."/../views/admin/index.php";
        include __DIR__."/../views/layout/footer.php";
    }

    /* ===================== USUARIOS (staff/docentes) ===================== */
    public function users(){
        $items = $this->pdo->query("SELECT id,nombre,email,rol,estado FROM users WHERE rol IN ('admin','teacher') ORDER BY id DESC")->fetchAll();
        include __DIR__."/../views/layout/header.php";
        include __DIR__."/../views/admin/users_index.php";
        include __DIR__."/../views/layout/footer.php";
    }
    public function users_create(){
        include __DIR__."/../views/layout/header.php";
        include __DIR__."/../views/admin/users_form.php";
        include __DIR__."/../views/layout/footer.php";
    }
    public function users_store(){
        if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
        $nombre = trim($_POST['nombre'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $rol    = $_POST['rol'] ?? 'teacher';
        if ($rol === 'student') $rol = 'teacher'; // alumnos se crean en módulo Alumnos
        $estado = intval($_POST['estado'] ?? 1);
        $pass   = (string)($_POST['password'] ?? '');
        if($nombre==='' || $email==='' || $pass===''){ flash_set('e','Nombre, email y contraseña son obligatorios'); header('Location: '.url_to('admin/users_create')); return; }
        $hash = password_hash($pass, PASSWORD_ARGON2ID);
        $stmt = $this->pdo->prepare("INSERT INTO users(nombre,email,pass_hash,rol,estado,created_at) VALUES(?,?,?,?,?,NOW())");
        $stmt->execute([$nombre,$email,$hash,$rol,$estado]);
        flash_set('s','Usuario creado'); header('Location: '.url_to('admin/users'));
    }
    public function users_edit(){
        $id = intval($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$id]); $item = $stmt->fetch();
        include __DIR__."/../views/layout/header.php";
        include __DIR__."/../views/admin/users_form.php";
        include __DIR__."/../views/layout/footer.php";
    }
    public function users_update(){
        if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
        $id = intval($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $rol    = $_POST['rol'] ?? 'teacher'; if ($rol==='student') $rol='teacher';
        $estado = intval($_POST['estado'] ?? 1);
        $pass   = (string)($_POST['password'] ?? '');
        if($pass!==''){
            $hash = password_hash($pass, PASSWORD_ARGON2ID);
            $stmt = $this->pdo->prepare("UPDATE users SET nombre=?,email=?,pass_hash=?,rol=?,estado=? WHERE id=?");
            $stmt->execute([$nombre,$email,$hash,$rol,$estado,$id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET nombre=?,email=?,rol=?,estado=? WHERE id=?");
            $stmt->execute([$nombre,$email,$rol,$estado,$id]);
        }
        flash_set('s','Usuario actualizado'); header('Location: '.url_to('admin/users'));
    }
    public function users_delete(){
        if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
        $id = intval($_POST['id'] ?? 0);
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$id]);
        flash_set('s','Usuario eliminado'); header('Location: '.url_to('admin/users'));
    }

    /* ===================== CURSOS ===================== */
    public function courses(){
        $items = $this->pdo->query("SELECT * FROM courses ORDER BY id DESC")->fetchAll();
        include __DIR__."/../views/layout/header.php";
        include __DIR__."/../views/admin/courses_index.php";
        include __DIR__."/../views/layout/footer.php";
    }
    public function courses_create(){
        include __DIR__."/../views/layout/header.php";
        include __DIR__."/../views/admin/courses_form.php";
        include __DIR__."/../views/layout/footer.php";
    }
    public function courses_store(){
        if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $enlace = trim($_POST['enlace'] ?? '');
        $estado = intval($_POST['estado'] ?? 1);
        if($nombre===''){ flash_set('e','El nombre es obligatorio'); header('Location: '.url_to('admin/courses_create')); return; }
        $stmt = $this->pdo->prepare("INSERT INTO courses(nombre,descripcion,enlace,estado,created_at) VALUES(?,?,?,?,NOW())");
        $stmt->execute([$nombre,$descripcion,$enlace,$estado]);
        flash_set('s','Curso creado'); header('Location: '.url_to('admin/courses'));
    }
    public function courses_edit(){
        $id = intval($_GET['id'] ?? 0);
        $stmt = $this->pdo->prepare("SELECT * FROM courses WHERE id=?");
        $stmt->execute([$id]); $item = $stmt->fetch();
        include __DIR__."/../views/layout/header.php";
        include __DIR__."/../views/admin/courses_form.php";
        include __DIR__."/../views/layout/footer.php";
    }
    public function courses_update(){
        if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
        $id = intval($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $enlace = trim($_POST['enlace'] ?? '');
        $estado = intval($_POST['estado'] ?? 1);
        $stmt = $this->pdo->prepare("UPDATE courses SET nombre=?,descripcion=?,enlace=?,estado=? WHERE id=?");
        $stmt->execute([$nombre,$descripcion,$enlace,$estado,$id]);
        flash_set('s','Curso actualizado'); header('Location: '.url_to('admin/courses'));
    }
    public function courses_delete(){
        if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
        $id = intval($_POST['id'] ?? 0);
        $stmt = $this->pdo->prepare("DELETE FROM courses WHERE id=?");
        $stmt->execute([$id]);
        flash_set('s','Curso eliminado'); header('Location: '.url_to('admin/courses'));
    }

    /* ===================== AJUSTES ===================== */
    public function settings(){
        $row = $this->pdo->query("SELECT * FROM settings WHERE id=1")->fetch();
        if(!$row){
            $row = ['id'=>1,'nombre'=>'Academia LMS','tema'=>'auto','moneda'=>'GTQ','upload_limit_bytes'=>20971520,'short_name'=>'LMS','base_url'=>''];
        }
        include __DIR__."/../views/layout/header.php";
        include __DIR__."/../views/admin/settings_form.php";
        include __DIR__."/../views/layout/footer.php";
    }
    public function settings_update(){
        if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
        $nombre = trim($_POST['nombre'] ?? 'Academia LMS');
        $tema   = $_POST['tema'] ?? 'auto';
        $moneda = trim($_POST['moneda'] ?? 'GTQ');
        $upload = max(1048576, intval($_POST['upload_limit_bytes'] ?? 20971520));
        $short  = trim($_POST['short_name'] ?? 'LMS');
        $base   = trim($_POST['base_url'] ?? '');
        $this->pdo->exec("INSERT IGNORE INTO settings(id,nombre,tema,moneda,upload_limit_bytes,short_name,base_url) VALUES (1,'Academia LMS','auto','GTQ',20971520,'LMS','')");
        $stmt = $this->pdo->prepare("UPDATE settings SET nombre=?,tema=?,moneda=?,upload_limit_bytes=?,short_name=?,base_url=? WHERE id=1");
        $stmt->execute([$nombre,$tema,$moneda,$upload,$short,$base]);
        flash_set('s','Ajustes guardados'); header('Location: '.url_to('admin/settings'));
    }

    /* ===================== MATRÍCULA ===================== */
    public function enrollments(){
        $courses = $this->pdo->query("SELECT id,nombre FROM courses WHERE estado=1 ORDER BY nombre ASC")->fetchAll();

        $selected_course = null; $assigned = []; $available = [];
        $cid = intval($_GET['course_id'] ?? 0);
        if ($cid > 0) {
            $stmt = $this->pdo->prepare("SELECT * FROM courses WHERE id=?");
            $stmt->execute([$cid]);
            $selected_course = $stmt->fetch();

            if ($selected_course) {
                $sql = "SELECT u.id,u.nombre,u.email,sp.carnet
                        FROM course_user cu
                        JOIN users u ON u.id=cu.user_id
                        LEFT JOIN student_profiles sp ON sp.user_id=u.id
                        WHERE cu.course_id=? AND cu.role='student'
                        ORDER BY u.nombre ASC";
                $st = $this->pdo->prepare($sql); $st->execute([$cid]); $assigned = $st->fetchAll();

                $sql = "SELECT u.id,u.nombre,u.email,sp.carnet
                        FROM users u
                        LEFT JOIN student_profiles sp ON sp.user_id=u.id
                        WHERE u.rol='student' AND u.id NOT IN (
                          SELECT user_id FROM course_user WHERE course_id=? AND role='student'
                        )
                        ORDER BY u.nombre ASC";
                $st = $this->pdo->prepare($sql); $st->execute([$cid]); $available = $st->fetchAll();
            }
        }

        include __DIR__."/../views/layout/header.php";
        include __DIR__."/../views/admin/enrollments.php";
        include __DIR__."/../views/layout/footer.php";
    }

    public function enrollments_assign(){
        if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
        $cid = intval($_POST['course_id'] ?? 0);
        $uid = intval($_POST['user_id'] ?? 0);
        $role = 'student';
        if ($cid>0 && $uid>0) {
            $sql = "INSERT INTO course_user(course_id,user_id,role,created_at)
                    VALUES(?,?,?,NOW())
                    ON DUPLICATE KEY UPDATE role=VALUES(role)";
            $st = $this->pdo->prepare($sql); $st->execute([$cid,$uid,$role]);
            flash_set('s','Alumno agregado al curso');
        } else {
            flash_set('e','Datos incompletos');
        }
        header('Location: '.url_to('admin/enrollments').'?course_id='.$cid);
    }

    public function enrollments_remove(){
        if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
        $cid = intval($_POST['course_id'] ?? 0);
        $uid = intval($_POST['user_id'] ?? 0);
        $role = 'student';
        if ($cid>0 && $uid>0) {
            $st = $this->pdo->prepare("DELETE FROM course_user WHERE course_id=? AND user_id=? AND role=?");
            $st->execute([$cid,$uid,$role]);
            flash_set('s','Alumno quitado del curso');
        } else {
            flash_set('e','Datos incompletos');
        }
        header('Location: '.url_to('admin/enrollments').'?course_id='.$cid);
    }

    /* ===================== ALUMNOS (solo rol student) ==================== */
    public function students(){
      $sql = "SELECT u.id,u.nombre,u.email,u.estado, sp.carnet, sp.photo_path
              FROM users u
              LEFT JOIN student_profiles sp ON sp.user_id=u.id
              WHERE u.rol='student' ORDER BY u.id DESC";
      $items = $this->pdo->query($sql)->fetchAll();
      include __DIR__."/../views/layout/header.php";
      include __DIR__."/../views/admin/students_index.php";
      include __DIR__."/../views/layout/footer.php";
    }
    public function students_create(){
      include __DIR__."/../views/layout/header.php";
      include __DIR__."/../views/admin/students_form.php";
      include __DIR__."/../views/layout/footer.php";
    }
    public function students_store(){
      if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
      $nombre = trim($_POST['nombre'] ?? '');
      $email  = trim($_POST['email'] ?? '');
      $pass   = (string)($_POST['password'] ?? '');
      $carnet = trim($_POST['carnet'] ?? '');
      if ($nombre==='' || $email==='' || $pass==='' || $carnet===''){
        flash_set('e','Nombre, email, contraseña y carnet son obligatorios');
        header('Location: '.url_to('admin/students_create')); return;
      }
      $hash = password_hash($pass, PASSWORD_ARGON2ID);
      $st = $this->pdo->prepare("INSERT INTO users(nombre,email,pass_hash,rol,estado,created_at) VALUES(?,?,?,?,1,NOW())");
      $st->execute([$nombre,$email,$hash,'student']);
      $userId = (int)$this->pdo->lastInsertId();
      $sp = $this->pdo->prepare("INSERT INTO student_profiles(user_id,carnet,photo_path) VALUES(?,?,NULL)");
      $sp->execute([$userId,$carnet]);
      flash_set('s','Alumno creado');
      header('Location: '.url_to('admin/students'));
    }
    public function students_edit(){
      $id = intval($_GET['id'] ?? 0);
      $st = $this->pdo->prepare("SELECT u.*, sp.carnet, sp.photo_path FROM users u LEFT JOIN student_profiles sp ON sp.user_id=u.id WHERE u.id=? AND u.rol='student'");
      $st->execute([$id]); $item = $st->fetch();
      include __DIR__."/../views/layout/header.php";
      include __DIR__."/../views/admin/students_form.php";
      include __DIR__."/../views/layout/footer.php";
    }
    public function students_update(){
      if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
      $id     = intval($_POST['id'] ?? 0);
      $nombre = trim($_POST['nombre'] ?? '');
      $email  = trim($_POST['email'] ?? '');
      $estado = intval($_POST['estado'] ?? 1);
      $pass   = (string)($_POST['password'] ?? '');
      $carnet = trim($_POST['carnet'] ?? '');
      if ($pass!==''){
        $hash = password_hash($pass, PASSWORD_ARGON2ID);
        $this->pdo->prepare("UPDATE users SET nombre=?,email=?,pass_hash=?,estado=? WHERE id=? AND rol='student'")
                  ->execute([$nombre,$email,$hash,$estado,$id]);
      } else {
        $this->pdo->prepare("UPDATE users SET nombre=?,email=?,estado=? WHERE id=? AND rol='student'")
                  ->execute([$nombre,$email,$estado,$id]);
      }
      $this->pdo->prepare("INSERT INTO student_profiles(user_id,carnet) VALUES(?,?) ON DUPLICATE KEY UPDATE carnet=VALUES(carnet)")
                ->execute([$id,$carnet]);
      flash_set('s','Alumno actualizado');
      header('Location: '.url_to('admin/students'));
    }
    public function students_delete(){
      if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
      $id = intval($_POST['id'] ?? 0);
      $this->pdo->prepare("DELETE FROM users WHERE id=? AND rol='student'")->execute([$id]);
      flash_set('s','Alumno eliminado');
      header('Location: '.url_to('admin/students'));
    }

}
