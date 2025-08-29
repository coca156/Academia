<?php
require_once __DIR__.'/../system/permissions.php';
$__MODULE = basename(__FILE__, '.php');
if (!canAccess($__MODULE)) { header('Location: /403'); exit; }

class StudentController extends Controller {

  private function hasTable(string $table): bool {
    $st = $this->pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?");
    $st->execute([$table]);
    return (bool)$st->fetchColumn();
  }


  public function __construct(PDO $pdo){
    parent::__construct($pdo);
  }
  private function ensureStudent(){ require_role(['student']); }

  /* ========= LISTA DE PRUEBAS ========= */
  public function tests(){
    $this->ensureStudent();
    $uid = (int)(current_user()['id'] ?? 0);
    $q = $this->pdo->prepare("
      SELECT t.* , c.nombre AS curso
      FROM tests t
      JOIN courses c ON c.id=t.course_id
      JOIN course_user cu ON cu.course_id=t.course_id AND cu.role='student' AND cu.estado=1
      WHERE cu.user_id=? AND (t.estado IS NULL OR t.estado=1)
      ORDER BY t.id DESC
    ");
    $q->execute([$uid]);
    $tests = $q->fetchAll(PDO::FETCH_ASSOC);
    $this->render('student/tests_index', ['tests' => $tests]);
  }

  /* ========= TOMAR PRUEBA ========= */
  public function test_take(){
    $this->ensureStudent();
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); exit('ID inválido'); }

    $t = $this->pdo->prepare("SELECT * FROM tests WHERE id=?");
    $t->execute([$id]);
    $test = $t->fetch(PDO::FETCH_ASSOC);
    if (!$test) { http_response_code(404); exit('Prueba no encontrada'); }

    $qs = $this->pdo->prepare("SELECT * FROM questions WHERE test_id=? ORDER BY id ASC");
    $qs->execute([$id]);
    $questions = $qs->fetchAll(PDO::FETCH_ASSOC);

    // Opciones por pregunta
    $opts_st = $this->pdo->prepare("SELECT * FROM options WHERE question_id=? ORDER BY id ASC");
    $optionsByQ = [];
    foreach ($questions as $q){
      $opts_st->execute([$q['id']]);
      $optionsByQ[$q['id']] = $opts_st->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear o recuperar resultado (attempt)
    $uid = (int)(current_user()['id'] ?? 0);
    $ins = $this->pdo->prepare("INSERT INTO test_results (test_id, user_id, started_at) VALUES (?,?,NOW())");
    $ins->execute([$id, $uid]);
    $result_id = (int)$this->pdo->lastInsertId();

    $this->render('student/test_take', [
      'test' => $test,
      'questions' => $questions,
      'optionsByQ' => $optionsByQ,
      'result_id' => $result_id
    ]);
  }

  /* ========= ENVIAR PRUEBA ========= */
  public function test_submit(){
    $this->ensureStudent();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método inválido'); }

    $result_id = (int)($_POST['result_id'] ?? 0);
    $test_id   = (int)($_POST['test_id'] ?? 0);
    if ($result_id<=0 || $test_id<=0) { http_response_code(400); exit('Datos incompletos'); }

    // Cargar preguntas
    $q = $this->pdo->prepare("SELECT id, tipo, puntos FROM questions WHERE test_id=?");
    $q->execute([$test_id]);
    $qrows = $q->fetchAll(PDO::FETCH_ASSOC);

    $total = 0.0; $obt = 0.0;
    foreach ($qrows as $qrow){
      $qid = (int)$qrow['id'];
      $tipo = $qrow['tipo'] ?? 'mcq';
      $puntos = (float)$qrow['puntos'];
      $total += $puntos;
      $obt_q = 0.0;

      if ($tipo === 'mcqm'){
        $sels = $_POST['ans'][$qid] ?? [];
        if (!is_array($sels)) { $sels = [$sels]; }
        $sels = array_map('intval', $sels);
        $corr = $this->pdo->prepare("SELECT id FROM options WHERE question_id=? AND es_correcta=1");
        $corr->execute([$qid]);
        $correct_ids = array_map('intval', array_column($corr->fetchAll(PDO::FETCH_ASSOC),'id'));
        sort($correct_ids); sort($sels);
        if ($correct_ids === $sels && count($correct_ids)>0){
          $obt_q = $puntos;
        } else {
          $obt_q = 0.0;
        }
        // Registrar todas las selecciones
        $insA = $this->pdo->prepare("INSERT INTO test_answers (result_id,question_id,option_id,es_correcta) VALUES (?,?,?,?)");
        foreach ($sels as $oid){
          $st = $this->pdo->prepare("SELECT es_correcta FROM options WHERE id=? AND question_id=?");
          $st->execute([$oid,$qid]);
          $row = $st->fetch(PDO::FETCH_ASSOC);
          $ok = $row ? (int)$row['es_correcta'] : 0;
          $insA->execute([$result_id,$qid,$oid,$ok]);
        }
      } else { // mcq / vf
        $sel = isset($_POST['ans'][$qid]) ? (int)$_POST['ans'][$qid] : 0;
        $ok = 0;
        if ($sel){
          $o = $this->pdo->prepare("SELECT es_correcta FROM options WHERE id=? AND question_id=?");
          $o->execute([$sel,$qid]);
          $row = $o->fetch(PDO::FETCH_ASSOC);
          $ok = $row ? (int)$row['es_correcta'] : 0;
        }
        if ($ok) { $obt_q = $puntos; }
        $ins = $this->pdo->prepare("INSERT INTO test_answers (result_id,question_id,option_id,es_correcta) VALUES (?,?,?,?)");
        $ins->execute([$result_id,$qid, ($sel?:null), ($ok?1:0)]);
      }

      $obt += $obt_q;
    }

    // Actualizar resultado
    $u = $this->pdo->prepare("UPDATE test_results SET puntaje_total=?, puntaje_obtenido=?, finalizado_at=NOW(), duracion_segundos=TIMESTAMPDIFF(SECOND,started_at,NOW()) WHERE id=?");
    $u->execute([$total,$obt,$result_id]);

    header('Location: '.url_to('student/test_result').'&id='.$result_id);
  }

  /* ========= RESULTADO ========= */
  public function test_result(){
    $this->ensureStudent();
    $uid = (int)(current_user()['id'] ?? 0);
    $id  = (int)($_GET['id'] ?? 0);
    if ($id<=0){ http_response_code(400); exit('ID inválido'); }

    $r = $this->pdo->prepare("SELECT tr.*, t.titulo FROM test_results tr JOIN tests t ON t.id=tr.test_id WHERE tr.id=? AND tr.user_id=?");
    $r->execute([$id,$uid]);
    $result = $r->fetch(PDO::FETCH_ASSOC);
    if (!$result){ http_response_code(404); exit('Resultado no encontrado'); }

    $this->render('student/test_result', ['result'=>$result]);
  }

  /* ========= MIS CURSOS ========= */
  public function courses(){
    $this->ensureStudent();
    $uid = (int)(current_user()['id'] ?? 0);
    $st = $this->pdo->prepare("
      SELECT c.* FROM courses c
      JOIN course_user cu ON cu.course_id=c.id AND cu.role='student' AND cu.estado=1
      WHERE cu.user_id=? ORDER BY c.nombre
    ");
    $st->execute([$uid]);
    $courses = $st->fetchAll(PDO::FETCH_ASSOC);
    $this->render('student/courses', ['courses' => $courses]);
  }

  /* ========= MATERIALES (placeholder mínimo) ========= */
  
public function materials(){
  $this->ensureStudent();
  $uid = (int)(current_user()['id'] ?? 0);
  $course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

  $sql = "SELECT m.*, c.nombre AS curso
          FROM materials m
          JOIN courses c ON c.id=m.course_id
          JOIN course_user cu ON cu.course_id=m.course_id AND cu.role='student' AND cu.estado=1
          WHERE cu.user_id=?";
  $params = [$uid];
  if ($course_id>0){ $sql .= " AND m.course_id=?"; $params[] = $course_id; }
  $sql .= " ORDER BY m.created_at DESC";
  $st = $this->pdo->prepare($sql);
  $st->execute($params);
  $rows = $st->fetchAll(PDO::FETCH_ASSOC);

  $this->render('student/materials_index', ['rows'=>$rows]);
}


  /* ========= TAREAS (placeholder mínimo) ========= */
  
public function tasks(){
  $this->ensureStudent();
  $uid = (int)(current_user()['id'] ?? 0);
  $course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

  $sql = "SELECT t.*, c.nombre AS curso,
                 s.id AS submission_id, s.estado AS sub_estado, s.nota
          FROM tasks t
          JOIN courses c ON c.id=t.course_id
          JOIN course_user cu ON cu.course_id=t.course_id AND cu.role='student' AND cu.estado=1
          LEFT JOIN submissions s ON s.task_id=t.id AND s.student_id=cu.user_id
          WHERE cu.user_id=?";
  $params = [$uid];
  if ($course_id>0){ $sql .= " AND t.course_id=?"; $params[] = $course_id; }
  $sql .= " ORDER BY t.fecha_limite IS NULL, t.fecha_limite ASC, t.id DESC";
  $st = $this->pdo->prepare($sql);
  $st->execute($params);
  $rows = $st->fetchAll(PDO::FETCH_ASSOC);

  $this->render('student/tasks_index', ['rows'=>$rows]);
}


  /* ========= ASISTENCIA (placeholder mínimo) ========= */
  
public function attendance(){
  $this->ensureStudent();
  $uid = (int)(current_user()['id'] ?? 0);
  $rows = [];

  if ($this->hasTable('attendance')){
    $st = $this->pdo->prepare("SELECT a.fecha, a.estado, c.nombre AS curso
                               FROM attendance a
                               LEFT JOIN courses c ON c.id=a.course_id
                               WHERE a.user_id=?
                               ORDER BY a.fecha DESC");
    $st->execute([$uid]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
  } elseif ($this->hasTable('asistencias')) {
    $st = $this->pdo->prepare("SELECT a.fecha, a.estado, c.nombre AS curso
                               FROM asistencias a
                               LEFT JOIN courses c ON c.id=a.course_id
                               WHERE a.user_id=?
                               ORDER BY a.fecha DESC");
    $st->execute([$uid]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
  }

  $this->render('student/attendance_index', ['rows'=>$rows]);
}

}
