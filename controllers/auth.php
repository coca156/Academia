<?php
require_once __DIR__.'/../system/permissions.php';
$__MODULE = basename(__FILE__, '.php');
if (!canAccess($__MODULE)) {
    header('Location: /403');
    exit;
}

class AuthController extends Controller {
  
  public function __construct($pdo){ parent::__construct($pdo);  $this->pdo = $pdo; }

  public function login(){
    if (current_user()) { header('Location: '.url_to('dashboard/index')); return; }
    include __DIR__.'/../views/layout/auth_header.php';
    include __DIR__.'/../views/auth/login.php';
    include __DIR__.'/../views/layout/auth_footer.php';
  }

  public function do_login(){
    if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
    $email = trim($_POST['email'] ?? '');
    $pass  = (string)($_POST['password'] ?? '');

    $st = $this->pdo->prepare("SELECT id, nombre, email, pass_hash, rol, estado FROM users WHERE email=? LIMIT 1");
    $st->execute([$email]);
    $u = $st->fetch();
    if(!$u || (int)$u['estado'] !== 1 || !password_verify($pass, $u['pass_hash'])){
      header('Location: '.url_to('auth/login').'&e=1'); return;
    }
    $_SESSION['user'] = [
      'id'    => (int)$u['id'],
      'nombre'=> $u['nombre'],
      'email' => $u['email'],
      'rol'   => $u['rol'],
    ];
    header('Location: '.url_to('dashboard/index'));
  }

  public function logout(){
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
      $params = session_get_cookie_params();
      setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"], $params["secure"], $params["httponly"]
      );
    }
    session_destroy();
    header('Location: '.url_to('auth/login'));
  }
}
