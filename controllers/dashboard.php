<?php
/**
 * DashboardController
 * Panel principal con métricas y control de acceso por rol.
 * PHP 8+, sin dependencias de Composer.
 */
class DashboardController extends Controller
{

/** Ejecuta SELECT y retorna fetchAll(PDO::FETCH_ASSOC) de forma segura */
private function rows(string $sql, array $params=[]): array
{
    $st = $this->pdo->prepare($sql);
    $st->execute($params);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

    /* —————————————————— CONFIG —————————————————— */

    /** Carga rápida de permisos;
     *  ajusta la ruta si tu config vive en otro directorio.           */
    private function permisos(): array
    {
        // Ejemplo de matriz; cámbiala según tu app.
        return [
            'admin'   => ['dashboard','usuarios','alumnos','cursos','matricula','finanzas','ajustes'],
            'teacher' => ['dashboard','cursos','alumnos','materiales','tests'],
            'student' => ['dashboard','cursos','materiales','tests'],
        ];
    }

    /** Implementación local de canAccess()
     *  → Si ya tienes un helper global, elimina esta función
     *    y usa la de tu proyecto.                                   */
    private function canAccess(string $mod): bool
    {
        $role = $_SESSION['user']['rol'] ?? 'student';
        $map  = $this->permisos();
        return in_array($mod, $map[$role] ?? [], true);
    }

    /* ======  Helpers seguros  ====== */

    private function countQ(string $sql, array $p = []): int
    {
        $st = $this->pdo->prepare($sql);
        $st->execute($p);
        return (int) $st->fetchColumn();
    }

    private function sumQ(string $sql, array $p = []): float
    {
        $st = $this->pdo->prepare($sql);
        $st->execute($p);
        $val = $st->fetchColumn();
        return $val !== false ? (float)$val : 0.0;
    }

    /* ======  Endpoint  ====== */

    public function index()
    {
        require_login();

        /* —— Acceso restringido —— */
        if (!$this->canAccess('dashboard')) {
            header('Location: index.php?route=error/403');
            exit;
        }

        $role = $_SESSION['user']['rol'] ?? 'student';
        $uid  = $_SESSION['user']['id']  ?? 0;

        $kpis       = [];
        $lists      = [];
        $onboarding = ['items'=>[], 'progress'=>0];

        /* ============ ADMIN ============ */
        if ($role === 'admin') {

            $mesIni   = date('Y-m-01');
            $mesFin   = date('Y-m-t');
            $mesAntI  = date('Y-m-01', strtotime('-1 month'));
            $mesAntF  = date('Y-m-t',  strtotime('-1 month'));

            /* Conteos */
            $kpis['alumnos']    = $this->countQ("SELECT COUNT(*) FROM users WHERE rol='student'");
            $kpis['catedras']   = $this->countQ("SELECT COUNT(*) FROM users WHERE rol='teacher'");
            $kpis['cursos']     = $this->countQ("SELECT COUNT(*) FROM courses WHERE estado=1");
            $kpis['matriculas'] = $this->countQ("SELECT COUNT(*) FROM course_user WHERE role IN ('student','teacher')");

            /* Ingresos / gastos */
            $kpis['ing_cur'] = $this->sumQ("SELECT SUM(amount) FROM payments WHERE fecha BETWEEN ? AND ?", [$mesIni,$mesFin]);
            $kpis['ing_prev'] = $this->sumQ("SELECT SUM(amount) FROM payments WHERE fecha BETWEEN ? AND ?", [$mesAntI,$mesAntF]);
            $kpis['gas_cur'] = $this->sumQ("SELECT SUM(monto) FROM expenses WHERE fecha BETWEEN ? AND ?", [$mesIni,$mesFin]);
            $kpis['gas_prev'] = $this->sumQ("SELECT SUM(monto) FROM expenses WHERE fecha BETWEEN ? AND ?", [$mesAntI,$mesAntF]);

            /* Alias requerido por la vista */
            $kpis['ingresos_mes'] = $kpis['ing_cur'];

            /* Balance */
            $kpis['balance_cur']  = $kpis['ing_cur']  - $kpis['gas_cur'];
            $kpis['balance_prev'] = $kpis['ing_prev'] - $kpis['gas_prev'];

            /* Nuevos alumnos */
            $kpis['new_students_cur']  = $this->countQ(
                "SELECT COUNT(*) FROM users WHERE rol='student' AND DATE_FORMAT(created_at,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m')"
            );
            $kpis['new_students_prev'] = $this->countQ(
                "SELECT COUNT(*) FROM users WHERE rol='student' AND DATE_FORMAT(created_at,'%Y-%m') = DATE_FORMAT(DATE_SUB(CURDATE(),INTERVAL 1 MONTH),'%Y-%m')"
            );

            /* Morosidad global */
            $kpis['morosidad'] = $this->sumQ(
                "SELECT SUM(i.monto - IFNULL(p.total_pagado,0))
                 FROM invoices i
                 LEFT JOIN (
                     SELECT invoice_id, SUM(amount) AS total_pagado
                     FROM payments
                     WHERE invoice_id IS NOT NULL
                     GROUP BY invoice_id
                 ) p ON p.invoice_id = i.id
                 WHERE i.estado = 'pendiente'"
            );
        }

        /* =========== TEACHER =========== */
        elseif ($role === 'teacher') {

            $kpis['mis_cursos'] = $this->countQ(
                "SELECT COUNT(*) FROM course_user WHERE user_id=? AND role='teacher' AND estado=1", [$uid]
            );

            $kpis['tareas_pend'] = $this->countQ(
                "SELECT COUNT(*)
                 FROM tasks t
                 WHERE t.course_id IN (SELECT course_id FROM course_user WHERE user_id=? AND role='teacher' AND estado=1)
                   AND EXISTS (SELECT 1 FROM submissions s WHERE s.task_id=t.id AND s.estado='enviado')",
                [$uid]
            );
        
// Total de alumnos en cursos del maestro
$kpis['alumnos_total'] = $this->countQ(
    "SELECT COUNT(DISTINCT cu2.user_id)
     FROM course_user cu2
     WHERE cu2.course_id IN (
        SELECT course_id FROM course_user WHERE user_id=? AND role='teacher' AND estado=1
     ) AND cu2.role='student' AND cu2.estado=1", [$uid]
);

// Entregas (submissions) pendientes de calificar
$kpis['tareas_calif'] = $this->countQ(
    "SELECT COUNT(*)
     FROM submissions s
     JOIN tasks t ON t.id = s.task_id
     WHERE t.course_id IN (
        SELECT course_id FROM course_user WHERE user_id=? AND role='teacher' AND estado=1
     )
     AND s.estado='enviado' AND (s.nota IS NULL)", [$uid]
);

// Lista de pendientes para tabla inferior
$lists['pendientes'] = $this->rows(
    "SELECT s.id, u.nombre AS alumno, t.titulo, t.fecha_limite
     FROM submissions s
     JOIN users u ON u.id = s.student_id
     JOIN tasks t ON t.id = s.task_id
     WHERE t.course_id IN (
        SELECT course_id FROM course_user WHERE user_id=? AND role='teacher' AND estado=1
     )
     AND s.estado='enviado' AND (s.nota IS NULL)
     ORDER BY t.fecha_limite ASC
     LIMIT 10",
     [$uid]
);
}

        /* =========== STUDENT =========== */
        else {

            $kpis['mis_cursos'] = $this->countQ(
                "SELECT COUNT(*) FROM course_user WHERE user_id=? AND role='student' AND estado=1", [$uid]
            );

            $kpis['promedio'] = $this->sumQ(
                "SELECT AVG(nota) FROM submissions WHERE student_id=? AND nota IS NOT NULL", [$uid]
            );

            $kpis['tareas_pend'] = $this->countQ(
                "SELECT COUNT(*)
                 FROM tasks t
                 WHERE t.course_id IN (SELECT course_id FROM course_user WHERE user_id=? AND role='student' AND estado=1)
                   AND NOT EXISTS (SELECT 1 FROM submissions s WHERE s.task_id=t.id AND s.student_id=?)",
                [$uid,$uid]
            );
        }

        /* ————— Render ————— */
        $this->render('dashboard/index', [
            'role'       => $role,
            'kpis'       => $kpis,
            'lists'      => $lists,
            'onboarding' => $onboarding
        ]);
    }
}
