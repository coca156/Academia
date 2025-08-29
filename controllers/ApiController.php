<?php
// controllers/ApiController.php
class ApiController extends Controller
{
    /** Endpoint JSON FullCalendar */
    public function calendar_events()
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');

        try {
            $user = current_user();
            if (!$user) {
                http_response_code(401);
                echo json_encode(['error' => 'No autorizado']);
                return;
            }

            $start = isset($_GET['start']) ? substr($_GET['start'], 0, 10) : date('Y-m-d', strtotime('-30 days'));
            $end   = isset($_GET['end'])   ? substr($_GET['end'],   0, 10) : date('Y-m-d', strtotime('+60 days'));
            $rangeStart = "$start 00:00:00";
            $rangeEnd   = "$end 23:59:59";

            $role = $user['rol'] ?? ($user['role'] ?? 'student');
            $pdo  = $this->pdo;

            // Cursos del usuario (solo estudiantes)
            $courseIds = [];
            if ($role === 'student') {
                $stm = $pdo->prepare("SELECT course_id FROM course_user WHERE user_id = ?");
                $stm->execute([$user['id']]);
                $courseIds = array_column($stm->fetchAll(), 'course_id') ?: [-1];
            }

            /* ================= Eventos manuales ================= */
            if ($role === 'admin' || $role === 'teacher') {
                $sqlEvents = "SELECT * FROM calendar_events
                              WHERE start_at <= :rEnd AND (end_at IS NULL OR end_at >= :rStart)";
                $args = [':rEnd' => $rangeEnd, ':rStart' => $rangeStart];
            } else {
                $placeholders = implode(',', array_fill(0, count($courseIds), '?'));
                $sqlEvents = "SELECT * FROM calendar_events
                              WHERE start_at <= :rEnd
                                AND (end_at IS NULL OR end_at >= :rStart)
                                AND (audience IN ('todos','estudiantes')
                                     OR course_id IS NULL
                                     OR course_id IN ($placeholders))";
                $args = array_merge([':rEnd' => $rangeEnd, ':rStart' => $rangeStart], $courseIds);
            }
            $stm = $pdo->prepare($sqlEvents);
            $stm->execute($args);

            $events = [];
            while ($e = $stm->fetch(PDO::FETCH_ASSOC)) {
                $events[] = [
                    'id'    => 'ev-'.$e['id'],
                    'title' => $e['titulo'],
                    'start' => str_replace(' ', 'T', $e['start_at']),
                    'end'   => $e['end_at'] ? str_replace(' ', 'T', $e['end_at']) : null,
                    'allDay'=> (bool)$e['all_day'],
                    'color' => $e['color'] ?: null,
                    'extendedProps' => [
                        'tipo'      => $e['tipo'],
                        'audience'  => $e['audience'],
                        'course_id' => $e['course_id'],
                        'source'    => 'manual'
                    ]
                ];
            }

            /* ================= Deadlines de tareas ============== */
            $sqlTasks = "SELECT t.id, t.titulo, t.fecha_limite, t.course_id
                         FROM tasks t
                         INNER JOIN course_user cu ON cu.course_id = t.course_id
                         WHERE cu.user_id = ?
                           AND t.fecha_limite BETWEEN :rStart AND :rEnd";
            $stm = $pdo->prepare($sqlTasks);
            $stm->execute([$user['id'], ':rStart' => $rangeStart, ':rEnd' => $rangeEnd]);

            while ($t = $stm->fetch(PDO::FETCH_ASSOC)) {
                $events[] = [
                    'id'    => 'task-'.$t['id'],
                    'title' => 'Entrega: '.$t['titulo'],
                    'start' => str_replace(' ', 'T', $t['fecha_limite']),
                    'allDay'=> false,
                    'color' => '#F59E0B',
                    'extendedProps' => [
                        'tipo'      => 'tarea',
                        'course_id' => $t['course_id'],
                        'source'    => 'tasks'
                    ]
                ];
            }

            echo json_encode($events, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
        } catch (\Throwable $ex) {
            error_log('[API calendar_events] '.$ex->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Error interno']);
        }
    }
}
