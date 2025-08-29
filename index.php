<?php
require_once __DIR__.'/system/config.php';
require_once __DIR__.'/system/db.php';
require_once __DIR__.'/system/helpers.php';
require_once __DIR__.'/system/Controller.php';

if(!isset($_GET['route'])){
  header('Location: '.url_to(current_user() ? 'dashboard/index' : 'auth/login')); exit;
}
$route = $_GET['route']; $parts = explode('/', $route);
$controller = $parts[0] ?? 'dashboard'; $action = $parts[1] ?? 'index';

$file = __DIR__.'/controllers/'.$controller.'.php';
if(!file_exists($file)){ http_response_code(404); echo "Controlador no encontrado"; exit; }
require_once $file;
$class = ucfirst($controller).'Controller';
if(!class_exists($class)){ echo "Clase $class no existe"; exit; }
$instance = new $class($pdo);
if(!method_exists($instance,$action)){ echo "Acción no encontrada"; exit; }
$instance->$action();