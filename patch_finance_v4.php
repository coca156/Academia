<?php
// patch_finance_v4.php
// Objetivo:
//  - Arreglar Reporte (columnas variables amount/monto/total)
//  - Arreglar listado de Cargos (alias amount/due_date)
//  - Agregar rutas y acciones para Nuevo ingreso/Donación (incomes_create/store)
//  - Hacer expenses() tolerante (fecha/created_at)
//  - Instalar vistas robustas (invoices_index, report, incomes_create)
//
// Uso: copiar este archivo a la raíz de ACADEMIAS/V32/ y abrir en el navegador:
//   http://localhost/ACADEMIAS/V32/patch_finance_v4.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$root = __DIR__;
$log  = [];

function read_file($p){ return file_exists($p) ? file_get_contents($p) : ''; }
function write_file($p,$c){ @mkdir(dirname($p),0777,true); file_put_contents($p,$c); }

function regex_replace_method($code, $methodName, $newBody, &$replaced){
  // Reemplaza public function <name>(...) { ... } preservando otras partes
  $re = '/public\s+function\s+'.preg_quote($methodName,'/').'\s*\([^)]*\)\s*\{.*?\n\}/is';
  $new = preg_replace($re, $newBody, $code, 1, $cnt);
  $replaced = $cnt>0;
  if(!$replaced){
    // insertar antes del cierre final de la clase
    $pos = strrpos($code, "}");
    if($pos!==false){ $new = substr($code,0,$pos).$newBody."\n}\n"; $replaced=true; }
  }
  return $new;
}

//
// 1) Router: asegurar rutas de finance
//
$indexPath = $root.'/index.php';
$idx = read_file($indexPath);
if($idx){
  if(strpos($idx,"finance/report")===false){
    $idx = preg_replace('/switch\s*\(\$route\)\s*\{/',
      "switch(\$route){\n  case 'finance/report':         \$ctrl->report();         break;\n  case 'finance/expenses':       \$ctrl->expenses();       break;\n  case 'finance/invoices':       \$ctrl->invoices();       break;\n  case 'finance/incomes_create': \$ctrl->incomes_create(); break;\n  case 'finance/incomes_store':  \$ctrl->incomes_store();  break;", 
      $idx, 1, $cnt);
    if($cnt){ write_file($indexPath,$idx); $log[]='✓ index.php: rutas de finance añadidas'; }
    else { $log[]='• index.php: no se pudo inyectar rutas (ya podría estar personalizado)'; }
  } else {
    $log[]='• index.php: rutas ya presentes';
  }
} else {
  $log[]='✗ No se encontró index.php';
}

//
// 2) Controller: métodos robustos
//
$ctrlPath = $root.'/controllers/finance.php';
$ctrl = read_file($ctrlPath);
if(!$ctrl){ $log[]='✗ No se encontró controllers/finance.php'; }
else {
  // Helpers: add pickCol() and amountExpr()/dateExpr()
  if(stripos($ctrl,'function pickCol(')===false){
    $helper = <<<PHP

  // Devuelve el primer nombre de columna que exista en la tabla
  private function pickCol(\$table, \$candidates){
      try{
          \$cols = \$this->q("DESCRIBE {\$table}")->fetchAll(PDO::FETCH_COLUMN);
      }catch(Exception \$e){ \$cols = []; }
      foreach(\$candidates as \$c){ if(in_array(\$c,\$cols)) return \$c; }
      return null;
  }

  private function amountExpr(\$alias){
      // COALESCE de nombres comunes
      return "COALESCE({\$alias}.amount, {\$alias}.monto, {\$alias}.total, 0)";
  }

  private function dateExpr(\$alias){
      return "COALESCE({\$alias}.fecha, {\$alias}.created_at, {\$alias}.date, {\$alias}.paid_at)";
  }

PHP;
    // insertar después de class header (primer '{')
    $pos = strpos($ctrl, '{');
    if($pos!==false){
      $ctrl = substr($ctrl,0,$pos+1).$helper.substr($ctrl,$pos+1);
      $log[]='✓ finance.php: helpers añadidos';
    }
  }

  // report()
  $newReport = <<<PHP

  public function report() {
      // Suma de ingresos por tipo y gastos, tolerante a nombres de columnas
      // payments: amount/monto/total, tipo/type/concepto, estado/status
      \$sum = function(\$cond){
          \$sql = "SELECT IFNULL(SUM(" . \$this->amountExpr('p') . "),0)
                  FROM payments p
                  WHERE (COALESCE(p.estado,p.status,'confirmado')='confirmado')
                    AND (COALESCE(p.tipo,p.type,p.concepto,'') LIKE :cond)";
          \$st = \$this->db->prepare(\$sql);
          \$st->execute([':cond'=>\$cond]);
          return (float)\$st->fetchColumn();
      };
      \$colegiaturas   = \$sum('%colegiatura%');
      \$tutorias       = \$sum('%tutoria%');
      \$donaciones     = \$sum('%donacion%');
      \$otros_ingresos = max(0.0, (float)\$this->q("SELECT IFNULL(SUM(" . \$this->amountExpr('p') . "),0) FROM payments p WHERE COALESCE(p.estado,p.status,'confirmado')='confirmado'")->fetchColumn()
                                     - (\$colegiaturas+\$tutorias+\$donaciones));

      \$ingresos = \$colegiaturas + \$tutorias + \$donaciones + \$otros_ingresos;

      // gastos: amount/monto/total
      \$gastos = (float)\$this->q("SELECT IFNULL(SUM(" . \$this->amountExpr('e') . "),0) FROM expenses e")->fetchColumn();

      \$det = [
        'colegiaturas'=>\$colegiaturas,
        'tutorias'=>\$tutorias,
        'donaciones'=>\$donaciones,
        'otros_ingresos'=>\$otros_ingresos
      ];

      \$this->render('finance/report', ['det'=>\$det,'ingresos'=>\$ingresos,'gastos'=>\$gastos]);
  }
PHP;

  $ctrl = regex_replace_method($ctrl, 'report', $newReport, $rep1);
  $log[] = $rep1 ? '✓ finance.php: report() actualizado' : '• finance.php: no se pudo reemplazar report() (quizá nombre distinto)';

  // expenses()
  $newExpenses = <<<PHP

  public function expenses() {
      \$sql = "SELECT e.*, " . \$this->dateExpr('e') . " AS fecha_orden
              FROM expenses e
              ORDER BY fecha_orden DESC, id DESC";
      \$rows = \$this->q(\$sql)->fetchAll();
      \$this->render('finance/expenses_index', compact('rows'));
  }
PHP;
  $ctrl = regex_replace_method($ctrl, 'expenses', $newExpenses, $rep2);
  $log[] = $rep2 ? '✓ finance.php: expenses() actualizado' : '• finance.php: no se pudo reemplazar expenses()';

  // incomes_create()
  $newCreate = <<<PHP

  public function incomes_create(){
      // Simple formulario para registrar ingreso/donación
      \$this->render('finance/incomes_create');
  }
PHP;
  $ctrl = regex_replace_method($ctrl, 'incomes_create', $newCreate, $rep3);
  $log[] = $rep3 ? '✓ finance.php: incomes_create() añadido/actualizado' : '• finance.php: incomes_create() no insertado';

  // incomes_store()
  $newStore = <<<PHP

  public function incomes_store(){
      // Inserta en payments con detección de columnas
      // Campos esperados del form: amount, concept, notes
      \$amount = (float)(\$_POST['amount'] ?? 0);
      \$concept= trim(\$_POST['concept'] ?? '');
      \$notes  = trim(\$_POST['notes'] ?? '');
      if(\$amount<=0 || !\$concept){ \$this->redirect('finance/incomes_create'); return; }

      // Detectar columnas reales
      \$amountCol = \$this->pickCol('payments',['amount','monto','total']);
      \$typeCol   = \$this->pickCol('payments',['tipo','type','concepto']);
      \$statusCol = \$this->pickCol('payments',['estado','status']);
      \$notesCol  = \$this->pickCol('payments',['notas','notes','observacion']);
      \$dateCol   = \$this->pickCol('payments',['fecha','created_at','date','paid_at']);

      \$cols = [];
      \$vals = [];

      if(\$amountCol){ \$cols[]=\$amountCol; \$vals[':amount']=\$amount; }
      if(\$typeCol){   \$cols[]=\$typeCol;   \$vals[':type']=\$concept; }
      if(\$statusCol){ \$cols[]=\$statusCol; \$vals[':status']='confirmado'; }
      if(\$notesCol){  \$cols[]=\$notesCol;  \$vals[':notes']=\$notes; }
      if(\$dateCol){   \$cols[]=\$dateCol;   \$vals[':d']=date('Y-m-d H:i:s'); }

      if(empty(\$cols)){ die('No se pudieron detectar columnas en payments.'); }

      \$fields = implode(',', \$cols);
      \$params = implode(',', array_keys(\$vals));
      // reordenar vals según campos
      \$ordered = [];
      foreach(\$cols as \$c){
          if(\$c==\$amountCol) \$ordered[':amount']=\$amount;
          elseif(\$c==\$typeCol) \$ordered[':type']=\$concept;
          elseif(\$c==\$statusCol) \$ordered[':status']='confirmado';
          elseif(\$c==\$notesCol) \$ordered[':notes']=\$notes;
          elseif(\$c==\$dateCol) \$ordered[':d']=date('Y-m-d H:i:s');
      }

      \$sql = "INSERT INTO payments ({$fields}) VALUES ({$params})";
      \$st = \$this->db->prepare(\$sql);
      \$st->execute(\$ordered);

      \$this->redirect('finance/index');
  }
PHP;
  $ctrl = regex_replace_method($ctrl, 'incomes_store', $newStore, $rep4);
  $log[] = $rep4 ? '✓ finance.php: incomes_store() añadido/actualizado' : '• finance.php: incomes_store() no insertado';

  write_file($ctrlPath, $ctrl);
}

//
// 3) Vistas
//
write_file($root.'/views/finance/report.php', <<<'PHP'
<?php /* views/finance/report.php (robusto) */ ?>
<div class="container py-3">
  <h2>Reporte financiero</h2>
  <table class="table">
    <thead><tr><th>Concepto</th><th>Monto (Q)</th></tr></thead>
    <tbody>
      <tr><td>Colegiaturas</td><td><?= number_format((float)($det['colegiaturas'] ?? 0), 2) ?></td></tr>
      <tr><td>Tutorías</td><td><?= number_format((float)($det['tutorias'] ?? 0), 2) ?></td></tr>
      <tr><td>Donaciones</td><td><?= number_format((float)($det['donaciones'] ?? 0), 2) ?></td></tr>
      <tr><td>Otros ingresos</td><td><?= number_format((float)($det['otros_ingresos'] ?? 0), 2) ?></td></tr>
      <tr class="table-secondary fw-bold">
        <td>Total ingresos</td><td><?= number_format((float)($ingresos ?? 0), 2) ?></td>
      </tr>
      <tr><td>Gastos</td><td><?= number_format((float)($gastos ?? 0), 2) ?></td></tr>
      <tr class="table-primary fw-bold">
        <td>Saldo</td><td><?= number_format((float)(($ingresos ?? 0) - ($gastos ?? 0)), 2) ?></td>
      </tr>
    </tbody>
  </table>
</div>
PHP
);

write_file($root.'/views/finance/invoices_index.php', <<<'PHP'
<?php /* views/finance/invoices_index.php (tolerante) */ ?>
<div class="container py-3">
  <h2>Cargos (invoices)</h2>
  <a class="btn btn-primary btn-sm mb-2" href="<?= url_to('finance/invoices_create') ?>">Nuevo</a>
  <table class="table">
    <thead><tr>
      <th>#</th>
      <th>Alumno</th>
      <th>Concepto</th>
      <th>Monto</th>
      <th>Vence</th>
    </tr></thead>
    <tbody>
    <?php if(!empty($rows)): $i=1; foreach($rows as $r): 
      $amount = $r['amount'] ?? $r['total'] ?? $r['monto'] ?? 0;
      $due    = $r['due_date'] ?? $r['vence'] ?? $r['fecha_vencimiento'] ?? '';
      $concept= $r['concept'] ?? $r['title'] ?? $r['concepto'] ?? $r['descripcion'] ?? '—';
      $alumno = $r['student_name'] ?? $r['alumno'] ?? '—';
    ?>
      <tr>
        <td><?= $i++ ?></td>
        <td><?= htmlspecialchars($alumno) ?></td>
        <td><?= htmlspecialchars($concept) ?></td>
        <td>Q <?= number_format((float)$amount,2) ?></td>
        <td><?= htmlspecialchars($due) ?></td>
      </tr>
    <?php endforeach; else: ?>
      <tr><td colspan="5" class="text-muted">Sin registros.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
PHP
);

write_file($root.'/views/finance/incomes_create.php', <<<'PHP'
<?php /* views/finance/incomes_create.php (form simple) */ ?>
<div class="container py-3">
  <h2>Nuevo ingreso / Donación</h2>

  <form method="post" action="<?= url_to('finance/incomes_store') ?>" class="mt-3" autocomplete="off">
    <div class="mb-3">
      <label class="form-label">Concepto</label>
      <input type="text" name="concept" class="form-control" placeholder="colegiatura, donación, etc." required>
    </div>
    <div class="mb-3">
      <label class="form-label">Monto (Q)</label>
      <input type="number" name="amount" step="0.01" min="0.01" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Notas</label>
      <textarea name="notes" class="form-control" rows="2" placeholder="opcional"></textarea>
    </div>
    <button class="btn btn-primary">Guardar</button>
    <a class="btn btn-link" href="<?= url_to('finance/index') ?>">Cancelar</a>
  </form>
</div>
PHP
);

header('Content-Type: text/plain; charset=utf-8');
foreach($log as $l) echo $l,"\n";
echo "Listo. Refresca con Ctrl+F5 y prueba: finance/report, finance/invoices, finance/incomes_create\n";
?>
