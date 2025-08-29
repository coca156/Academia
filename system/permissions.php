
<?php
// ACL con soporte para 'guest' y acceso a 'auth' para login/logout
function acl_matrix() {
    return [
        'guest'   => ['auth'],
        'admin'   => ['auth','dashboard','admin','finance','student','teacher','users','courses','matricula','settings'],
        'teacher' => ['auth','dashboard','teacher'],
        'student' => ['auth','dashboard','student']
    ];
}

function canAccess($module) {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    $role = $_SESSION['user']['rol'] ?? 'guest';
    $acl = acl_matrix();
    return isset($acl[$role]) && in_array($module, $acl[$role], true);
}
