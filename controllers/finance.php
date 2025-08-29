<?php
require_once __DIR__.'/../system/permissions.php';
$__MODULE = basename(__FILE__, '.php');
if (!canAccess($__MODULE)) {
    header('Location: /403');
    exit;
}

class FinanceController extends Controller {

  public function __construct(PDO $pdo){
    parent::__construct($pdo);
    require_login();
    if (current_role() !== 'admin') { http_response_code(403); die('Acceso denegado'); }
  }

  /* ===================== helpers ===================== */
  private function safeSum(string $sql): float {
    try { return (float)($this->pdo->query($sql)->fetchColumn() ?? 0); }
    catch (\Throwable $e) { return 0.0; }
  }
  private function q(string $sql, array $p = []) {
    $st = $this->pdo->prepare($sql); $st->execute($p); return $st;
  }

  /* ===================== Dashboard finanzas ===================== */
  public function index(){
    // Compatibles con amount/monto y paid_at/fecha
    $ingresos = $this->safeSum("SELECT IFNULL(SUM(COALESCE(amount,monto)),0) FROM payments WHERE IFNULL(estado,'confirmado')='confirmado'");
    $gastos   = $this->safeSum("SELECT IFNULL(SUM(COALESCE(amount,monto)),0) FROM expenses");

    // Pendiente por cobrar (status en inglés o español)
    $pendiente = 0.0;
    try {
      $sql = "
        SELECT IFNULL(SUM(t.amount - IFNULL(t.paid_total,0)),0)
        FROM (
          SELECT
            i.id,
            COALESCE(i.amount,i.monto) AS amount,
            COALESCE(i.status,i.estado,'open') AS st,
            (
              SELECT IFNULL(SUM(COALESCE(p.amount,p.monto)),0)
              FROM payments p
              WHERE p.invoice_id = i.id
            ) AS paid_total
          FROM invoices i
        ) t
        WHERE t.st IN ('open','pendiente') AND (t.amount - IFNULL(t.paid_total,0)) > 0
      ";
      $pendiente = (float)$this->pdo->query($sql)->fetchColumn();
    } catch (\Throwable $e) {
      $pendiente = 0.0;
    }

    // VISTA
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/finance/index.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  /* ===================== Invoices (cargos a alumnos) ===================== */
  public function invoices(){
    $sql = "
      SELECT i.*,
             u.nombre AS alumno,
             (SELECT IFNULL(SUM(COALESCE(p.amount,p.monto)),0) FROM payments p WHERE p.invoice_id=i.id) AS pagado
      FROM invoices i
      LEFT JOIN users u ON u.id=i.user_id OR u.id=i.student_id
      ORDER BY i.id DESC
    ";
    $items = $this->pdo->query($sql)->fetchAll();

    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/finance/invoices_index.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function invoices_create(){
    $alumnos = $this->pdo->query("SELECT id,nombre FROM users WHERE rol='student' ORDER BY nombre")->fetchAll();
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/finance/invoices_form.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function invoices_store(){
    if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
    $student_id = intval($_POST['student_id'] ?? ($_POST['user_id'] ?? 0));
    $concepto   = trim($_POST['concepto'] ?? '');
    $amount     = (float)($_POST['amount'] ?? $_POST['monto'] ?? 0);
    $due_date   = $_POST['due_date'] ?? $_POST['fecha'] ?? null;
    $status     = $_POST['status'] ?? 'open';

    if ($student_id<=0 || $concepto==='' || $amount<=0) {
      flash_set('e','Datos incompletos'); header('Location: '.url_to('finance/invoices_create')); return;
    }

    // Soporta ambos esquemas (student_id o user_id / amount o monto / due_date o fecha)
    try {
      $this->q("INSERT INTO invoices(student_id,concepto,amount,due_date,status,created_at) VALUES(?,?,?,?,?,NOW())",
               [$student_id,$concepto,$amount,$due_date,$status]);
    } catch (\Throwable $e) {
      $this->q("INSERT INTO invoices(user_id,concepto,monto,fecha,estado,created_at) VALUES(?,?,?,?,?,NOW())",
               [$student_id,$concepto,$amount,$due_date,$status==='open'?'pendiente':($status==='paid'?'pagado':'anulado')]);
    }

    flash_set('s','Cargo creado'); header('Location: '.url_to('finance/invoices'));
  }

  public function invoices_edit(){
    $id = intval($_GET['id'] ?? 0);
    $st = $this->q("SELECT * FROM invoices WHERE id=?",[$id]); $item = $st->fetch();
    $alumnos = $this->pdo->query("SELECT id,nombre FROM users WHERE rol='student' ORDER BY nombre")->fetchAll();

    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/finance/invoices_form.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function invoices_update(){
    if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
    $id         = intval($_POST['id'] ?? 0);
    $student_id = intval($_POST['student_id'] ?? ($_POST['user_id'] ?? 0));
    $concepto   = trim($_POST['concepto'] ?? '');
    $amount     = (float)($_POST['amount'] ?? $_POST['monto'] ?? 0);
    $due_date   = $_POST['due_date'] ?? $_POST['fecha'] ?? null;
    $status     = $_POST['status'] ?? $_POST['estado'] ?? 'open';

    // intenta actualizar esquema estándar
    try {
      $this->q("UPDATE invoices SET student_id=?, concepto=?, amount=?, due_date=?, status=? WHERE id=?",
               [$student_id,$concepto,$amount,$due_date,$status,$id]);
    } catch (\Throwable $e) {
      $status_es = ($status==='open'?'pendiente':($status==='paid'?'pagado':'anulado'));
      $this->q("UPDATE invoices SET user_id=?, concepto=?, monto=?, fecha=?, estado=? WHERE id=?",
               [$student_id,$concepto,$amount,$due_date,$status_es,$id]);
    }

    flash_set('s','Cargo actualizado'); header('Location: '.url_to('finance/invoices'));
  }

  public function invoices_delete(){
    if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
    $id = intval($_POST['id'] ?? 0);
    $this->q("DELETE FROM invoices WHERE id=?",[$id]);
    flash_set('s','Cargo eliminado'); header('Location: '.url_to('finance/invoices'));
  }

  /* ===================== Payments (abonos) ===================== */
  public function payments(){
    $invoice_id = intval($_GET['invoice_id'] ?? 0);
    $invoice = null; $items = [];

    if ($invoice_id>0){
      $invoice = $this->q("SELECT * FROM invoices WHERE id=?",[$invoice_id])->fetch();
      $items = $this->q("SELECT * FROM payments WHERE invoice_id=? ORDER BY COALESCE(paid_at,fecha) DESC, id DESC",[$invoice_id])->fetchAll();
    }

    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/finance/payments_index.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function payments_create(){
    $invoice_id = intval($_GET['invoice_id'] ?? 0);
    $invoice = $invoice_id>0 ? $this->q("SELECT * FROM invoices WHERE id=?",[$invoice_id])->fetch() : null;

    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/finance/payments_form.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function payments_store(){
    if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
    $invoice_id = intval($_POST['invoice_id'] ?? 0);
    $amount     = (float)($_POST['amount'] ?? $_POST['monto'] ?? 0);
    $paid_at    = $_POST['paid_at'] ?? $_POST['fecha'] ?? date('Y-m-d');
    $method     = trim($_POST['method'] ?? $_POST['medio'] ?? '');
    $notes      = trim($_POST['notes'] ?? $_POST['ref'] ?? '');

    if ($invoice_id<=0 || $amount<=0) {
      flash_set('e','Datos incompletos'); header('Location: '.url_to('finance/payments_create').'?invoice_id='.$invoice_id); return;
    }

    // intenta estándar
    try {
      $this->q("INSERT INTO payments(invoice_id,amount,paid_at,method,notes,created_at) VALUES(?,?,?,?,?,NOW())",
               [$invoice_id,$amount,$paid_at,$method,$notes]);
    } catch (\Throwable $e) {
      $this->q("INSERT INTO payments(invoice_id,monto,fecha,medio,ref,created_at) VALUES(?,?,?,?,?,NOW())",
               [$invoice_id,$amount,$paid_at,$method,$notes]);
    }

    // Actualiza estado si se cubrió
    try {
      $pagado = (float)$this->q("SELECT IFNULL(SUM(COALESCE(amount,monto)),0) FROM payments WHERE invoice_id=?",[$invoice_id])->fetchColumn();
      $inv    = $this->q("SELECT COALESCE(amount,monto) AS amount FROM invoices WHERE id=?",[$invoice_id])->fetch();
      if ($inv && $pagado >= (float)$inv['amount']) {
        try { $this->q("UPDATE invoices SET status='paid' WHERE id=?",[$invoice_id]); }
        catch (\Throwable $e) { $this->q("UPDATE invoices SET estado='pagado' WHERE id=?",[$invoice_id]); }
      }
    } catch (\Throwable $e) {}

    flash_set('s','Pago registrado'); header('Location: '.url_to('finance/payments').'?invoice_id='.$invoice_id);
  }

  public function payments_delete(){
    if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
    $id = intval($_POST['id'] ?? 0);
    $invoice_id = intval($_POST['invoice_id'] ?? 0);
    $this->q("DELETE FROM payments WHERE id=?",[$id]);
    flash_set('s','Pago eliminado'); header('Location: '.url_to('finance/payments').'?invoice_id='.$invoice_id);
  }

  /* ===================== Expenses (egresos) ===================== */
  public function expenses(){
    $items = $this->pdo->query("SELECT * FROM expenses ORDER BY COALESCE(paid_at,fecha) DESC, id DESC")->fetchAll();

    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/finance/expenses_index.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function expenses_create(){
    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/finance/expenses_form.php';
    include __DIR__.'/../views/layout/footer.php';
  }

  public function expenses_store(){
    if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
    $concepto = trim($_POST['concepto'] ?? $_POST['descripcion'] ?? '');
    $amount   = (float)($_POST['amount'] ?? $_POST['monto'] ?? 0);
    $paid_at  = $_POST['paid_at'] ?? $_POST['fecha'] ?? date('Y-m-d');
    $category = trim($_POST['category'] ?? $_POST['categoria'] ?? '');
    $created_by = intval(current_user()['id'] ?? 0);

    if ($concepto==='' || $amount<=0) {
      flash_set('e','Datos incompletos'); header('Location: '.url_to('finance/expenses_create')); return;
    }

    try {
      $this->q("INSERT INTO expenses(concepto,amount,paid_at,category,created_by,created_at) VALUES(?,?,?,?,?,NOW())",
               [$concepto,$amount,$paid_at,$category,$created_by]);
    } catch (\Throwable $e) {
       $this->q("INSERT INTO expenses(descripcion,monto,fecha,categoria,created_by,created_at) VALUES(?,?,?,?,?,NOW())",
                [$concepto,$amount,$paid_at,$category,$created_by]);
    }

    flash_set('s','Gasto registrado'); header('Location: '.url_to('finance/expenses'));
  }

  public function expenses_delete(){
    if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(419); die('CSRF inválido'); }
    $id = intval($_POST['id'] ?? 0);
    $this->q("DELETE FROM expenses WHERE id=?",[$id]);
    flash_set('s','Gasto eliminado'); header('Location: '.url_to('finance/expenses'));
  }

  /* ===================== Reporte Ingresos vs Gastos ===================== */
  public function report(){
    $from = $_GET['from'] ?? date('Y-m-01');
    $to   = $_GET['to']   ?? date('Y-m-t');

    $ingresos = 0.0; $egresos = 0.0;
    try {
      $ingresos = (float)$this->q("SELECT IFNULL(SUM(COALESCE(amount,monto)),0) FROM payments WHERE COALESCE(paid_at,fecha) BETWEEN ? AND ?",[$from,$to])->fetchColumn();
    } catch (\Throwable $e) {}
    try {
      $egresos  = (float)$this->q("SELECT IFNULL(SUM(COALESCE(amount,monto)),0) FROM expenses WHERE COALESCE(paid_at,fecha) BETWEEN ? AND ?",[$from,$to])->fetchColumn();
    } catch (\Throwable $e) {}

    include __DIR__.'/../views/layout/header.php';
    include __DIR__.'/../views/finance/report.php';
    include __DIR__.'/../views/layout/footer.php';
  }
}