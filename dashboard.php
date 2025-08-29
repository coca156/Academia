<?php
class DashboardController extends Controller {
  public function __construct(PDO $pdo){
    parent::__construct($pdo);
  }

  public function index(){
    require_login();

    $kpis = null;
    if (current_role() === 'admin') {
      $kpis = [
        'usuarios'   => (int)$this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
        'cursos'     => (int)$this->pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn(),
        'matriculas' => (int)$this->pdo->query("SELECT COUNT(*) FROM course_user")->fetchColumn()
      ];
    }

    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/dashboard/index.php';
    include __DIR__.'/../views/layout/footer.php';
  }
}
