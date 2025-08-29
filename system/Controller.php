<?php
class Controller {
  /** @var PDO */
  protected $pdo;
  public function __construct(PDO $pdo){
    $this->pdo = $pdo;
  }
  protected function render(string $view, array $data=[]): void {
    extract($data);
    include __DIR__ . '/../views/layout/header.php';
    include __DIR__ . '/../views/' . ltrim($view,'/') . '.php';
    include __DIR__ . '/../views/layout/footer.php';
  }
}
