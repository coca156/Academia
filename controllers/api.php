<?php
// controllers/api.php  (router: index.php?route=api/...)
class ApiController extends Controller
{
    public function calendar_events()
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');

        try {
            $user = current_user();
            if (!$user) { http_response_code(401); echo json_encode(['error'=>'No autorizado']); return; }

            // Normalizar rango YYYY-MM-DD
            $start = isset($_GET['start']) ? substr($_GET['start'], 0, 10) : date('Y-m-d', strtotime('-30 days'));
            $end   = isset($_GET['end'])   ? substr($_GET['end'],   0, 10) : date('Y-m-d', strtotime('+60 days'));
            $rStart = "$start 00:00:00"; $rEnd = "$end 23:59:59";

            $pdo = $this->pdo;
            $role = $user['rol'] ?? ($user['role'] ?? 'student');

            // Cursos (solo estudiantes)
            $courseIds = [];
            if ($role === 'student') {
                $st = $pdo->prepare("SELECT course_id FROM course_user WHERE user_id=?");
                $st->execute([$user['id']]);
                $courseIds = array_column($st->fetchAll(), 'course_id') ?: [-1];
            }

            /* Eventos manuales */
            if ($role === 'admin' || $role === 'teacher') {
                $sql = "SELECT * FROM calendar_events WHERE start_at <= ? AND (end_at IS NULL OR end_at >= ?)";
                $args = [$rEnd, $rStart];
            } else {
                $place = implode(',', array_fill(0, count($courseIds), '?'));
                $sql = "SELECT * FROM calendar_events
                        WHERE start_at <= ? AND (end_at IS NULL OR end_at >= ?)
                          AND (audience IN ('todos','estudiantes') OR course_id IS NULL OR course_id IN ($place))";
                $args = array_merge([$rEnd, $rStart], $courseIds);
            }
            $evs = $pdo->prepare($sql); $evs->execute($args);

            $events = [];
            foreach ($evs as $e) {
                $events[] = [
                    'id'=>'ev-'.$e['id'],
                    'title'=>$e['titulo'],
                    'start'=>str_replace(' ','T',$e['start_at']),
                    'end'=>$e['end_at']?str_replace(' ','T',$e['end_at']):null,
                    'allDay'=> (bool)$e['all_day'],
                    'color'=> $e['color'] ?: null,
                    'extendedProps'=>[
                        'tipo'=>$e['tipo'],
                        'audience'=>$e['audience'],
                        'course_id'=>$e['course_id'],
                        'source'=>'manual'
                    ]
                ];
            }

            /* Deadlines tareas */
            $st = $pdo->prepare("SELECT t.id, t.titulo, t.fecha_limite, t.course_id
                                 FROM tasks t INNER JOIN course_user cu ON cu.course_id=t.course_id
                                 WHERE cu.user_id=? AND t.fecha_limite BETWEEN ? AND ?");
            $st->execute([$user['id'], $rStart, $rEnd]);
            foreach ($st as $t) {
                $events[] = [
                    'id'=>'task-'.$t['id'],
                    'title'=>'Entrega: '.$t['titulo'],
                    'start'=>str_replace(' ','T',$t['fecha_limite']),
                    'allDay'=>false,
                    'color'=>'#F59E0B',
                    'extendedProps'=>[
                        'tipo'=>'tarea',
                        'course_id'=>$t['course_id'],
                        'source'=>'tasks'
                    ]
                ];
            }

            echo json_encode($events, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
        } catch (\Throwable $th) {
            error_log('[Api->calendar_events] '.$th->getMessage());
            http_response_code(500);
            echo json_encode(['error'=>'Error interno']);
        }
    }
}
