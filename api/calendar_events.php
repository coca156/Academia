<?php
// ===== Encabezados JSON seguros =====
if (!headers_sent()) {
  header('Content-Type: application/json; charset=utf-8');
  header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
}
ini_set('display_errors','0');  // no mezclar avisos con JSON
ini_set('log_errors','1');
ob_start();                      // atrapa HTML accidental

require_once __DIR__ . '/../system/config.php';
require_once __DIR__ . '/../system/db.php';
if (ob_get_length()) { ob_clean(); }

try {
  // $pdo desde system/db.php; fallback si no existe
  if (!isset($pdo) || !($pdo instanceof PDO)) {
    $dsn = 'mysql:host='.(defined('DB_HOST')?DB_HOST:'127.0.0.1').';dbname='.(defined('DB_NAME')?DB_NAME:'academiav2').';charset=utf8mb4';
    $pdo = new PDO($dsn, defined('DB_USER')?DB_USER:'root', defined('DB_PASS')?DB_PASS:'', [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]);
  }

  // Sesión / auth (role y cursos del usuario)
  $user   = $_SESSION['user'] ?? null;
  $userId = (int)($user['id'] ?? 0);
  $role   = $user['rol'] ?? ($user['role'] ?? 'student');
  if (!in_array($role, ['admin','teacher','student'], true)) $role = 'student';

  // Rango
  $start = $_GET['start'] ?? date('Y-m-d', strtotime('-30 days'));
  $end   = $_GET['end']   ?? date('Y-m-d', strtotime('+60 days'));
  $start = substr(preg_replace('/T.*/','', (string)$start), 0, 10);
  $end   = substr(preg_replace('/T.*/','', (string)$end), 0, 10);
  $rangeStart = $start . ' 00:00:00';
  $rangeEnd   = $end   . ' 23:59:59';

  // Cursos del usuario (si hay)
  $courseIds = [];
  if ($userId > 0) {
    try {
      $st = $pdo->prepare("SELECT course_id FROM course_user WHERE user_id = :uid AND (estado = 1 OR estado IS NULL)");
      $st->execute([':uid'=>$userId]);
      $rows = $st->fetchAll(PDO::FETCH_ASSOC);
      if ($rows) { $courseIds = array_map('intval', array_column($rows, 'course_id')); }
    } catch (Throwable $e) {}
  }
  if (!$courseIds) $courseIds = [-1]; // para IN()

  // Campo de imagen opcional
  $hasImage = false;
  try { $hasImage = (bool)$pdo->query("SHOW COLUMNS FROM calendar_events LIKE 'image_url'")->fetch(); } catch (Throwable $e) {}

  // Campos base
  $fields = "id,titulo,descripcion,tipo,course_id,audience,start_at,end_at,all_day,color,link_url";
  if ($hasImage) $fields .= ",image_url";

  $events = [];

  // ====== Eventos de calendar_events ======
  if (in_array($role, ['admin','teacher'], true)) {
    // Admin/Maestro ven todos los eventos en rango
    $sql = "SELECT $fields
            FROM calendar_events
            WHERE start_at <= ? AND (end_at IS NULL OR end_at >= ?)
            ORDER BY start_at ASC";
    $st = $pdo->prepare($sql);
    $st->execute([$rangeEnd,$rangeStart]);
  } else {
    // Estudiante: filtrar por audiencia o por cursos asignados
    $inAud = "'todos','estudiantes'";
    $inCrs = implode(',', array_map('intval', $courseIds));
    $sql = "SELECT $fields
            FROM calendar_events
            WHERE start_at <= ? AND (end_at IS NULL OR end_at >= ?)
              AND (audience IN ($inAud) OR course_id IS NULL OR course_id IN ($inCrs))
            ORDER BY start_at ASC";
    $st = $pdo->prepare($sql);
    $st->execute([$rangeEnd,$rangeStart]);
  }

  foreach ($st as $r) {
    $item = [
      'id'     => 'ev-'.$r['id'],
      'title'  => $r['titulo'],
      'start'  => str_replace(' ','T', $r['start_at']),
      'end'    => $r['end_at'] ? str_replace(' ','T', $r['end_at']) : null,
      'allDay' => (bool)$r['all_day'],
      'color'  => $r['color'] ?: null,
      'extendedProps' => [
        'tipo'        => $r['tipo'],
        'descripcion' => $r['descripcion'],
        'audience'    => $r['audience'],
        'course_id'   => $r['course_id'],
        'source'      => 'events'
      ]
    ];
    if (!empty($r['link_url'])) $item['url'] = $r['link_url'];
    if ($hasImage) $item['extendedProps']['image'] = $r['image_url'] ?: null;
    $events[] = $item;
  }

  // ====== (Opcional) Tareas como eventos ======
  try {
    if ($userId > 0) {
      $st = $pdo->prepare("SELECT t.id,t.titulo,t.fecha_limite,t.course_id
               FROM tasks t
               INNER JOIN course_user cu ON cu.course_id = t.course_id
               WHERE cu.user_id = :uid
                 AND t.fecha_limite IS NOT NULL
                 AND t.fecha_limite >= :start
                 AND t.fecha_limite <= :end
               ORDER BY t.fecha_limite ASC");
      $st->execute([':uid'=>$userId, ':start'=>$rangeStart, ':end'=>$rangeEnd]);
      $tasks = $st->fetchAll(PDO::FETCH_ASSOC);
      foreach ($tasks as $t) {
        $events[] = [
          'id'     => 'task-'.$t['id'],
          'title'  => $t['titulo'],
          'start'  => str_replace(' ','T', $t['fecha_limite']),
          'allDay' => false,
          'color'  => '#F59E0B',
          'extendedProps' => [
            'tipo'      => 'tarea',
            'audience'  => $role === 'teacher' ? 'maestros' : 'estudiantes',
            'course_id' => $t['course_id'],
            'image'     => null,
            'source'    => 'tasks'
          ]
        ];
      }
    }
  } catch (Throwable $e) {
    // Si tasks no existe, ignoramos silenciosamente
  }

  echo json_encode($events, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
  http_response_code(200);
  echo json_encode([]);
}
